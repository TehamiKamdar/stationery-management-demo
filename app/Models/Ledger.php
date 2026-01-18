<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ledger extends Model
{
    use HasFactory;
    protected $fillable = ['supplier_id', 'amount', 'type', 'balance', 'date'];
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
