<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettlementController extends Controller
{
    public function index(Request $request): View
    {
        // obračun vidi samo vlasnik
        if ($request->user()->role != 'vlasnik') {
            abort(403);
        }

        $from = $request->query('from');
        $to = $request->query('to');
        $rows = [];
        $debts = [];
        $message = null;

        if ($from && $to) {
            // troškovi iz perioda koji imaju status unet
            $expenses = Expense::where('status', 'unet')
                ->whereBetween('expense_date', [$from, $to])
                ->get();

            if ($expenses->count() == 0) {
                $message = 'Nema troškova za obračun u izabranom periodu.';
            } else {
                $owners = User::where('role', 'vlasnik')->get();
                $total = $expenses->sum('amount');
                $share = round($total / $owners->count(), 2);

                // za svakog vlasnika: koliko je uplatio i koliko treba da plati
                foreach ($owners as $owner) {
                    $paid = $expenses->where('user_id', $owner->id)->sum('amount');
                    $rows[] = [
                        'name' => $owner->name,
                        'paid' => $paid,
                        'share' => $share,
                        'diff' => round($paid - $share, 2),
                    ];
                }

                // ko kome duguje
                $owe = [];
                $get = [];
                foreach ($rows as $row) {
                    if ($row['diff'] < 0) {
                        $owe[$row['name']] = -$row['diff'];
                    }
                    if ($row['diff'] > 0) {
                        $get[$row['name']] = $row['diff'];
                    }
                }

                foreach ($owe as $debtor => $oweAmount) {
                    foreach ($get as $creditor => $getAmount) {
                        if ($oweAmount <= 0) {
                            break;
                        }
                        $amount = min($oweAmount, $getAmount);
                        if ($amount > 0) {
                            $debts[] = [
                                'debtor' => $debtor,
                                'creditor' => $creditor,
                                'amount' => $amount,
                            ];
                            $oweAmount = $oweAmount - $amount;
                            $get[$creditor] = $get[$creditor] - $amount;
                        }
                    }
                }
            }
        }

        return view('settlement.index', [
            'from' => $from,
            'to' => $to,
            'rows' => $rows,
            'debts' => $debts,
            'message' => $message,
        ]);
    }

    // vlasnik potvrđuje obračun, troškovi dobijaju status obracunat
    public function confirm(Request $request): RedirectResponse
    {
        if ($request->user()->role != 'vlasnik') {
            abort(403);
        }

        Expense::where('status', 'unet')
            ->whereBetween('expense_date', [$request->from, $request->to])
            ->update(['status' => 'obracunat']);

        return redirect()->route('settlement.index')
            ->with('success', 'Obračun je potvrđen.');
    }
}
