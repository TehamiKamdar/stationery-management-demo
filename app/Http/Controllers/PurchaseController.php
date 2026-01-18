<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function create() {
        $items = Item::all();
        $suppliers = Supplier::all();
        return view('purchases.create', compact('items', 'suppliers'));
    }

    public function store(Request $request) {
        // dd($request->all());
        try{
            $validated = $request->validate([
                'supplier_id' => 'required|exists:suppliers,id',
                'item_id' => 'required|exists:items,id',
                'quantity' => 'required|integer|min:1',
                'price' => 'required|numeric',
                'is_credit' => 'boolean',
                'date' => 'required|date',
            ]);

            Purchase::create($validated);  // This triggers the booted() method for ledger and inventory

            return redirect()->back()->with('success', 'Purchase added!');
        }
        catch(\Exception $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
