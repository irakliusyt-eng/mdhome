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
            <th>ფოტო</th>
            <th>სახელი</th>
            <th>ფასი</th>
            <th>თვეში</th>
            <th>Featured</th>
            <th>აქტიური</th>
            <th>მართვა</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" style="width:70px;height:50px;object-fit:cover;border-radius:10px;">
                    @else
                        —
                    @endif
                </td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->monthly_price }}</td>
                <td>{{ $product->is_featured ? 'კი' : 'არა' }}</td>
                <td>{{ $product->is_active ? 'კი' : 'არა' }}</td>
                <td style="display:flex;gap:8px;align-items:center;">
                    <a class="btn ghost" href="{{ route('mdadmin.products.edit', $product) }}">Edit</a>

                    <form method="POST" action="{{ route('mdadmin.products.destroy', $product) }}" onsubmit="return confirm('ნამდვილად წავშალოთ პროდუქტი?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">პროდუქტები ჯერ არ არის</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top:20px">
    {{ $products->links() }}
</div>
@endsection
