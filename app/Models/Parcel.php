<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parcel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'area_ha',
        'tree_count',
    ];

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'area_ha' => 'decimal:2',
        ];
    }

    public function harvests(): HasMany
    {
        return $this->hasMany(Harvest::class);
    }

    public function workLogs(): HasMany
    {
        return $this->hasMany(WorkLog::class);
    }

    // ukupna ubrana količina na parceli podeljena brojem stabala
    public function yieldPerTree(): float
    {
        if ($this->tree_count == 0) {
            return 0;
        }

        return round($this->harvests()->sum('quantity_kg') / $this->tree_count, 2);
    }
}
