<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'contact',
        'address'
    ];

    /**
     * Get all ledger entries for this supplier
     */
    public function ledgers()
    {
        return $this->hasMany(Ledger::class);
    }

    // Optional: Agar purchases bhi relationship mein chahiye
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
}
