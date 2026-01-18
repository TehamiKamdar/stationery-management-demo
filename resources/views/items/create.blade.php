@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-3">
        <h4>
            <i class="fa-solid fa-plus"></i> Add Item
        </h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('items.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Item Name</label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Model</label>
                    <input type="text" name="model"
                           class="form-control"
                           value="{{ old('model') }}">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" name="price"
                               class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Opening Stock</label>
                        <input type="number" name="quantity"
                               class="form-control @error('quantity') is-invalid @enderror"
                               value="{{ old('quantity') }}" required>
                    </div>
                </div>

                <button class="btn btn-success">
                    <i class="fa-solid fa-save"></i> Save
                </button>
                <a href="{{ route('items.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
