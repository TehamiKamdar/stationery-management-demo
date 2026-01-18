<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class LedgerController extends Controller
{
    public function show(Supplier $supplier) {
        $ledgers = $supplier->ledgers()->orderBy('date')->get();
        return view('ledgers.show', compact('supplier', 'ledgers'));
    }
}
