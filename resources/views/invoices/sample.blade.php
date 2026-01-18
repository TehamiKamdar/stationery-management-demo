@extends('layouts.app')

@section('content')
    <h1>Invoice for Sample</h1>
    <p>Item: {{ $sample->item->name }}</p>
    <p>Quantity: {{ $sample->quantity }}</p>
    <p>Total: Rs. {{ $sample->total_price }}</p>
    <p>Date: {{ $sample->date }}</p>
@endsection