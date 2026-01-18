@extends('layouts.app')

@section('content')
<table class="table">
    <!-- resources/views/ledgers/show.blade.php -->

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                Ledger Account: {{ $supplier->name }}
                <small class="float-end">Contact: {{ $supplier->contact ?? 'N/A' }}</small>
            </h4>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Date</th>
                            <th>Particulars / Description</th>
                            <th>Debit (Rs.)</th>
                            <th>Credit (Rs.)</th>
                            <th>Balance (Rs.)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $runningBalance = 0;
                        @endphp

                        @forelse($ledgers as $entry)
                            @php
                                if($entry->type === 'debit') {
                                    $runningBalance += $entry->amount;
                                    $debit = number_format($entry->amount, 2);
                                    $credit = '';
                                } else {
                                    $runningBalance -= $entry->amount;
                                    $debit = '';
                                    $credit = number_format($entry->amount, 2);
                                }
                            @endphp

                            <tr>
                                <td>{{ \Carbon\Carbon::parse($entry->date)->format('d-M-Y') }}</td>
                                <td>
                                    <strong>
                                        {{ $entry->type === 'debit' ? 'Purchase (Credit)' : 'Payment Received' }}
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        Ref: Purchase #{{ $entry->purchase_id ?? 'N/A' }}
                                    </small>
                                </td>
                                <td class="text-end text-danger fw-bold">{{ $debit }}</td>
                                <td class="text-end text-success fw-bold">{{ $credit }}</td>
                                <td class="text-end fw-bold {{ $runningBalance >= 0 ? 'text-dark' : 'text-danger' }}">
                                    {{ number_format($runningBalance, 2) }}
                                    <small>({{ $runningBalance >= 0 ? 'Dr' : 'Cr' }})</small>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No transactions found for this supplier yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    <!-- Total Balance Row -->
                    <tfoot class="table-active">
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Closing Balance:</td>
                            <td class="text-end fw-bold fs-5 {{ $runningBalance >= 0 ? 'text-primary' : 'text-danger' }}">
                                {{ number_format($runningBalance, 2) }}
                                <span class="badge {{ $runningBalance >= 0 ? 'bg-primary' : 'bg-danger' }}">
                                    {{ $runningBalance >= 0 ? 'Debit' : 'Credit' }}
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card-footer text-muted text-center">
            Ledger as on: {{ now()->format('d M Y h:i A') }}
        </div>
    </div>

    {{-- <div class="mt-4 text-center">
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Back to Suppliers</a>
    </div> --}}
</div>
</table>
@endsection