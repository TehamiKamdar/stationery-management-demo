<?php
use App\Http\Controllers\{
    ItemController,
    SupplierController,
    SampleController,
    PurchaseController,
    LedgerController
};

// Items & Suppliers CRUD
Route::resource('items', ItemController::class)->only(['index', 'store', 'create']);
Route::resource('suppliers', SupplierController::class);

// Samples (Give sample)
Route::get('/samples/create', [SampleController::class, 'create'])->name('samples.create');
Route::post('/samples', [SampleController::class, 'store'])->name('samples.store');

// Purchases
Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');

// Ledgers (Supplier ke hisaab se)
Route::get('/ledgers/{supplier}', [LedgerController::class, 'show'])->name('ledgers.show');

// Optional: Agar supplier list se direct ledger kholna chahte ho
Route::get('/suppliers/{supplier}/ledger', [LedgerController::class, 'show'])->name('suppliers.ledger');