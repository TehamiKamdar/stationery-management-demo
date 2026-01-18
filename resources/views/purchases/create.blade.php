@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <h1>New Purchase from Supplier</h1>

    <form method="POST" action="{{ route('purchases.store') }}" class="mt-4">
        @csrf

        <!-- Supplier Select -->
        <div class="mb-3">
            <label class="form-label">Select Supplier</label>
            <select name="supplier_id" class="form-select" required>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Item Select with auto price -->
        <div class="mb-3">
            <label class="form-label">Select Item</label>
            <select name="item_id" id="item-select" class="form-select" required>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" data-price="{{ $item->price }}">
                        {{ $item->name }} {{ $item->model ? '('.$item->model.')' : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Auto-filled Price -->
        <div class="mb-3">
            <label class="form-label">Price (per unit)</label>
            <input type="number" name="price" id="price" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" min="1" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Purchase Date</label>
            <input type="date" name="date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
        </div>

        <!-- Most important part - Credit Checkbox -->
        <div class="mb-4 form-check">
            <input type="checkbox" name="is_credit" class="form-check-input" id="is_credit" value="1">
            <label class="form-check-label" for="is_credit">
                This purchase is on **Credit** (Ledger entry banegi)
            </label>
        </div>

        <button type="submit" class="btn btn-success">Save Purchase</button>
    </form>
</div>

<script>
    $('#item-select').change(function() {
        var price = $(this).find('option:selected').data('price');
        $('#price').val(price);
        $('#price').attr("value", price);
    }).trigger('change');  // Page load pe bhi price dikhe
</script>

@endsection