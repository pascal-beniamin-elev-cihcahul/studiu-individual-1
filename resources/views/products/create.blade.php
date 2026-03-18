@extends('layouts.app')
 
@section('title', 'Add Product')
 
@section('content')
    <h1 class="fw-bold">Add New Product</h1>
 
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
 
        <div>
            <label class="form-label fw-bold" for="name">Product</label>
            <br>
            <input class="form-control text-center" type="text" name="name" id="name"  placeholder="Product Name" value="{{ old('name') }}">
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <br>
 
        <div>
            <label class="form-label fw-bold" for="price">Price</label>
            <br>
            <input class="form-control text-center" type="number" step="0.01" name="price" id="price" placeholder="Product Price" value="{{ old('price') }}">
            @error('price')
                <span class="badge bg-danger"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</span>
            @enderror
        </div>

        <br>
 
        <div>
            <label class="form-label fw-bold" for="stock">Stock</label>
            <br>
            <input class="form-control text-center" type="number" name="stock" id="stock" placeholder="Product Stock" value="{{ old('stock') }}">
            @error('stock')
                <span class="badge bg-danger"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</span>
            @enderror
        </div>

        <br>
 
        <div>
            <label class="form-label fw-bold" for="category">Category</label>
            <br>
            <input class="form-control text-center" type="text" name="category" id="category" placeholder="Product Category" value="{{ old('category') }}">
        </div>

        <br>
 
        <div>
            <label class="form-label fw-bold" for="description">Description</label>
            <br>
            <textarea class="form-control text-center" name="description" id="description" placeholder="Product Description">{{ old('description') }}</textarea>
        </div>

        <br>
 
        <button class="btn btn-success fw-bold text-white" type="submit"><i class="bi bi-floppy-fill"></i> Save Product</button>

        <br>

        <br>

        <a class="btn btn-dark fw-bold text-white" href="{{ route('products.index') }}"><i class="bi bi-x-circle-fill"></i> Cancel</a>
    </form>
@endsection