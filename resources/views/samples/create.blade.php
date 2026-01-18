@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Give Sample</h1>
        <form method="POST" action="/samples">
            @csrf
            <div class="mb-3">
                <label>Item Name/Model</label>
                <select name="item_id" id="item-select" class="form-control">
                    @foreach($items as $item)
                        <option value="{{ $item->id }}" data-price="{{ $item->price }}">{{ $item->name }} ({{ $item->model }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Price</label>
                <input type="text" id="price" class="form-control" readonly>
            </div>
            <div class="mb-3">
                <label>Quantity</label>
                <input type="number" name="quantity" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Given to Supplier/Customer *</label>
                <select name="supplier_id" class="form-select" required>
                    <option value="">Select...</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Submit & Generate Invoice</button>
        </form>
    </div>
    <script>
        $('#item-select').change(function() {
            var price = $(this).find('option:selected').data('price');
            $('#price').val(price);
        }).change();  // Auto-fetch on load
    </script>
@endsection