@extends('layouts.app')
 
@section('title', 'Product List')
 
@section('content')
    <h1 class="fw-bold">Products</h1>
 
    <a class="btn btn-success fw-bold text-white" href="{{ route('products.create') }}">
        <i class="bi bi-plus-circle-fill"></i> Create Product
    </a>

    <br>

    <br>
 
    <table class="container table table-striped table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <a class="btn btn btn-info fw-bold text-white" href="{{ route('products.show', $product->id) }}"><i class="bi bi-eye-fill"></i> Show Product</a>

                        <a class="btn btn-warning fw-bold text-white" href="{{ route('products.edit', $product->id) }}"><i class="bi bi-pencil-fill"></i> Edit Product</a>

                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete Product')" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger fw-bold text-white" type="submit"><i class="bi bi-trash-fill"></i> Delete Product</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5"><i class="bi bi-info-circle-fill"></i> No Products</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection