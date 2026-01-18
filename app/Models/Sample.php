<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sample extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'supplier_id',
        'quantity',
        'total_price',
        'date'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    protected static function booted()
    {
        static::created(function ($sample) {

            /* =========================
            SUPPLIER LEDGER (CREDIT)
            ========================== */

            // Last ledger entry check karo
            $lastLedger = Ledger::where('supplier_id', $sample->supplier_id)
                ->latest()
                ->first();

            $previousBalance = $lastLedger ? $lastLedger->balance : 0;
            $creditAmount    = $sample->total_price;

            // New balance: 0 se start, phir subtract
            $newBalance = $previousBalance - $creditAmount;

            // Ledger entry hamesha create karo
            Ledger::create([
                'supplier_id' => $sample->supplier_id,
                'sample_id'   => $sample->id,
                'amount'      => $creditAmount,
                'type'        => 'credit', // CREDIT = supplier ka payable kam
                'balance'     => $newBalance,
                'date'        => $sample->date ?? now(),
            ]);

            /* =========================
            INVENTORY DEDUCTION
            ========================== */

            $item = Item::find($sample->item_id);
            if ($item) {
                $item->quantity -= $sample->quantity;
                $item->save();
            }
        });
    }
    
}
