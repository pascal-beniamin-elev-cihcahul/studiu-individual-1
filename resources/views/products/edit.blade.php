@extends('layouts.app')
 
@section('title', 'Edit' . ' ' . $product->name)
 
@section('content')
    <h1 class="fw-bold">
        Edit
        <br>
        {{ $product->name }}
    </h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
 
        <div>
            <label class="form-label fw-bold" for="name">Product Name</label>
            <br>
            <input class="form-control text-center" type="text" name="name" id="name" placeholder="Product Name" value="{{ old('name', $product->name) }}">
            @error('name')
                <span class="badge bg-danger"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</span>
            @enderror
        </div>

        <br>
 
        <div>
            <label class="form-label fw-bold" for="price">Price</label>
            <br>
            <input class="form-control text-center" type="number" step="0.01" name="price" id="price" placeholder="Product Price" value="{{ old('price', $product->price) }}">
            @error('price')
                <span class="badge bg-danger"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</span>
            @enderror
        </div>

        <br>
 
        <div>
            <label class="form-label fw-bold" for="stock">Stock</label>
            <br>
            <input class="form-control text-center" type="number" name="stock" id="stock" placeholder="Product Stock" value="{{ old('stock', $product->stock) }}">
        </div>

        <br>
 
        <div>
            <label class="form-label fw-bold" for="category">Category</label>
            <br>
            <input class="form-control text-center" type="text" name="category" id="category" placeholder="Product Category" value="{{ old('category', $product->category) }}">
        </div>

        <br>
 
        <div>
            <label class="form-label fw-bold" for="description">Description</label>
            <br>
            <textarea class="form-control text-center" name="description" id="description" placeholder="Product Description">{{ old('description', $product->description) }}</textarea>
        </div>

        <br>
 
        <button class="btn btn-warning fw-bold text-white" type="submit"><i class="bi bi-floppy-fill"></i> Save Changes</button>

        <br>

        <br>

        <a class="btn btn-dark fw-bold text-white" href="{{ route('products.index') }}"><i class="bi bi-x-circle-fill"></i> Cancel</a>
    </form>
@endsection