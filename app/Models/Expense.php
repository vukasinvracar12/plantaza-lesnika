<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_date',
        'amount',
        'description',
        'status',
        'expense_category_id',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'expense_date' => 'date',
            'amount' => 'decimal:2',
            'expense_category_id' => 'integer',
            'user_id' => 'integer',
        ];
    }

    public function expenseCategory(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // iznos troška podeljen na broj vlasnika
    public function sharePerOwner(): float
    {
        $ownerCount = User::where('role', 'vlasnik')->count();

        if ($ownerCount == 0) {
            return 0;
        }

        return round($this->amount / $ownerCount, 2);
    }
}
