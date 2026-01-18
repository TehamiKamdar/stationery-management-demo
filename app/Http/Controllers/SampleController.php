<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Sample;
use App\Models\Invoice;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Storage;

class SampleController extends Controller
{
    public function create()
    {
        $items = Item::all();
        $suppliers = Supplier::all();
        return view('samples.create', compact('items', 'suppliers'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $item = Item::find($request->item_id);
        if ($item->quantity < $request->quantity) {
            return back()->withErrors(['quantity' => 'Insufficient stock!']);
        }

        $total = $item->price * $request->quantity;

        // dd($request->supplier_id);
        $sample = Sample::create([
            'item_id' => $request->item_id,
            'quantity' => $request->quantity,
            'total_price' => $total,
            'supplier_id' => $request->supplier_id,
            'date' => now()
        ]);

        // Deduct from inventory
        $item->quantity -= $request->quantity;
        $item->save();

        // Generate invoice
        $pdf = PDF::loadView('invoices.sample', compact('sample'));
        // Folder banane ka best tareeka
        $folder = 'invoices';
        Storage::disk('public')->makeDirectory($folder);

        $filename = "sample_{$sample->id}.pdf";
        $relativePath = "$folder/$filename";

        // Save file
        Storage::disk('public')->put($relativePath, $pdf->output());

        // Save path in database
        Invoice::create([
            'sample_id' => $sample->id,
            'pdf_path'  => $relativePath   // ← Recommended to save this
            // or 'storage/' . $relativePath
        ]); 

        return redirect()->back()->with('success', 'Sample added, inventory updated, invoice generated!');
    }
}
