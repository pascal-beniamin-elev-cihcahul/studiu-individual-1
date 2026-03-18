@extends('layouts.app')

@section('title', 'Show' . ' ' . ($product ? $product->name : 'No Product'))

@section('content')

<h1 class="fw-bold">
    Show
    <br>
    {{ $product ? $product->name : 'No Product' }}
</h1>

<p><strong>Name : </strong>{{ $product ? $product->name : 'No Product' }}</p>

<p><strong>Description : </strong>{{ $product ? $product->description : 'No Description' }}</p>

<p><strong>Price : </strong>{{ $product ? $product->price : 'No Price' }}</p>

<p><strong>Stock : </strong>{{ $product ? $product->stock : 'No Stock' }}</p>

<p><strong>Category : </strong>{{ $product ? $product->category : 'No Category' }}</p>

<p><strong>Active : </strong>
    @if($product)
        @if($product->stock > 0)
            <span class="badge bg-success">True</span>
        @else
            <span class="badge bg-danger">False</span>
        @endif
    @else
        <span class="badge bg-dark">No Status</span>
    @endif
</p>

<a class="btn btn-dark fw-bold text-white" href="{{ route('products.index') }}"><i class="bi bi-arrow-left-circle-fill"></i> Back</a>
    
@endsection