@extends('mdadmin.layout')

@section('content')
<div class="top">
    <h1>Landings</h1>
    <a class="btn" href="{{ route('mdadmin.landings.create') }}">+ Landing შექმნა</a>
</div>

@if(session('success')) <div class="alert">{{ session('success') }}</div> @endif

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>სათაური</th>
            <th>პროდუქტი</th>
            <th>URL</th>
            <th>აქტიური</th>
            <th>მართვა</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->title }}</td>
                <td>{{ $item->product->name ?? '—' }}</td>
                <td><a href="{{ route('landing.show', $item->slug) }}" target="_blank">/landing/{{ $item->slug }}</a></td>
                <td>{{ $item->is_active ? 'კი' : 'არა' }}</td>
                <td style="display:flex;gap:8px;">
                    <a class="btn ghost" href="{{ route('mdadmin.landings.edit', $item) }}">Edit</a>
                    <form method="POST" action="{{ route('mdadmin.landings.destroy', $item) }}" onsubmit="return confirm('წავშალო ლენდინგი?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn ghost" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">ლენდინგები ჯერ არ არის</td></tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top:18px">{{ $items->links() }}</div>
@endsection
