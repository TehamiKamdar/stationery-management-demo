@extends('layouts.app')

@section('title', 'Add New Supplier')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-truck me-2"></i>
                        Add New Supplier
                    </h4>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('suppliers.store') }}">
                        @csrf

                        <!-- Supplier Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">Supplier Name <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                name="name" 
                                id="name" 
                                class="form-control @error('name') is-invalid @enderror" 
                                value="{{ old('name') }}" 
                                placeholder="e.g. ABC Stationery Traders" 
                                required 
                                autofocus
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Contact Number -->
                        <div class="mb-4">
                            <label for="contact" class="form-label fw-bold">Contact Number</label>
                            <div class="input-group">
                                <span class="input-group-text">+92</span>
                                <input 
                                    type="tel" 
                                    name="contact" 
                                    id="contact" 
                                    class="form-control @error('contact') is-invalid @enderror" 
                                    value="{{ old('contact') }}" 
                                    placeholder="321 1234567"
                                    pattern="[0-9]{10,11}"
                                    title="Enter 10-11 digit mobile number"
                                >
                            </div>
                            @error('contact')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-muted">
                                Without 0 or +92 (just 10-11 digits)
                            </div>
                        </div>
                        
                        <!-- Buttons -->
                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-save me-2"></i>
                                Save Supplier
                            </button>

                            <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary btn-lg px-5">
                                <i class="fas fa-arrow-left me-2"></i>
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>

                <div class="card-footer text-muted text-center">
                    All fields with <span class="text-danger">*</span> are required
                </div>
            </div>

        </div>
    </div>
</div>
@endsection