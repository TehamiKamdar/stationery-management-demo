<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;
    protected $fillable = ['supplier_id', 'item_id', 'quantity', 'price', 'is_credit', 'date'];
    protected static function booted() {
        static::created(function ($purchase) {
            if ($purchase->is_credit) {
                // Auto ledger entry for credit purchase
                $lastLedger = Ledger::where('supplier_id', $purchase->supplier_id)->latest()->first();
                $balance = $lastLedger ? $lastLedger->balance : 0;
                $total = $purchase->quantity * $purchase->price;
                Ledger::create([
                    'supplier_id' => $purchase->supplier_id,
                    'amount' => $total,
                    'type' => 'debit',  // Debit means owed to supplier
                    'balance' => $balance + $total,
                    'date' => $purchase->date,
                ]);
            }
            // Add to inventory
            $item = Item::find($purchase->item_id);
            $item->quantity += $purchase->quantity;
            $item->save();
        });
    }
}
