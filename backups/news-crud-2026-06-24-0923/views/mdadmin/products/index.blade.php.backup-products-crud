@extends('mdadmin.layout')

@section('content')
<div class="top">
    <h1>Products</h1>
    <a class="btn" href="{{ route('mdadmin.products.create') }}">+ ახალი პროდუქტი</a>
</div>

@if(session('success'))
    <div class="alert">{{ session('success') }}</div>
@endif

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>სახელი</th>
            <th>ფასი</th>
            <th>თვეში</th>
            <th>აქტიური</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->monthly_price }}</td>
                <td>{{ $product->is_active ? 'კი' : 'არა' }}</td>
                <td><a class="btn ghost" href="{{ route('mdadmin.products.edit', $product) }}">Edit</a></td>
            </tr>
        @empty
            <tr>
                <td colspan="6">პროდუქტები ჯერ არ არის</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top:20px">
    {{ $products->links() }}
</div>
@endsection
