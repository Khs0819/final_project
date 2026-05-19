@extends('dashboard.layout.app')
@section('title', 'All Products | ' . env('APP_NAME'))
@section('content')
    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-4 text-gray-800">All Products</h1>
        <a class="btn btn-dark" href="{{ route('dashboard.products.create') }}">Add new Product </a>

    </div>
    <div class="container my-3">
        @if (session('msg'))
            <div class="alert alert-{{ session('type') ?? 'success' }}  alert-dismissible fade show" role="alert">
                {{ session('msg') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
    </div>
    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr class="bg-dark text-white">
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Variants</th>
                        <th>Type</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td><img width="70" class="img-thumbnail" src="{{ $product->image_url }}" alt="">
                            </td>
                            <td>{{ $product->trans_name }}</td>
                            <td>{{ $product->price }}</td>
                            <td>
                                @php $stock = (int) ($product->stock ?? 0); @endphp
                                @if ($stock <= 0)
                                    <span class="badge badge-danger">Out</span>
                                @elseif ($stock < 5)
                                    <span class="badge badge-warning">{{ $stock }} (Low)</span>
                                @else
                                    <span class="badge badge-success">{{ $stock }}</span>
                                @endif
                            </td>
                            <td style="font-size:12px;">
                                @php
                                    $colors = is_array($product->colors) ? $product->colors : [];
                                    $sizes  = is_array($product->sizes)  ? $product->sizes  : [];
                                @endphp
                                @if (count($colors))
                                    <div style="display:inline-flex;gap:3px;vertical-align:middle;">
                                        @foreach (array_slice($colors, 0, 5) as $c)
                                            <span title="{{ $c['name'] ?? ($c['value'] ?? '') }}"
                                                style="display:inline-block;width:14px;height:14px;border-radius:50%;border:1px solid #ccc;background:{{ $c['value'] ?? '#ccc' }};"></span>
                                        @endforeach
                                    </div>
                                @endif
                                @if (count($sizes))
                                    <div style="margin-top:3px;color:#555;">{{ implode(', ', array_slice($sizes, 0, 6)) }}</div>
                                @endif
                                @if (!count($colors) && !count($sizes))
                                    <span style="color:#bbb;">&mdash;</span>
                                @endif
                            </td>
                            <td>{{ $product->type->trans_name }}</td>
                            <td>{{ $product->created_at->toDateString() }}</td>
                            <td>
                                <a class="btn btn-sm btn-primary"
                                    href="{{ route('dashboard.products.edit', $product->id) }}"><i
                                        class="fas fa-edit"></i></a>
                                <form class="d-inline" action="{{ route('dashboard.products.destroy', $product->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('delete')
                                    <button onclick="return confirm('Are You Sure?!')" class="btn btn-sm btn-danger"><i
                                            class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No Data Found</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
            {{ $products->links() }}
        </div>
    </div>
@endsection
