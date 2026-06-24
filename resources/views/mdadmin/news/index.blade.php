@extends('mdadmin.layout')

@section('content')
<div class="top">
    <h1>News</h1>
    <a class="btn" href="{{ route('mdadmin.news.create') }}">+ დამატება</a>
</div>

@if(session('success')) <div class="alert">{{ session('success') }}</div> @endif

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>ფოტო</th>
            <th>სათაური</th>
            <th>Featured</th>
            <th>აქტიური</th>
            <th>თარიღი</th>
            <th>მართვა</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>
                    @if($item->image)
                        <img src="{{ str_starts_with($item->image, 'http') ? $item->image : asset('storage/'.$item->image) }}" style="width:74px;height:48px;object-fit:cover;border-radius:10px">
                    @else
                        —
                    @endif
                </td>
                <td>{{ $item->title ?? '—' }}</td>
                <td>{{ $item->is_featured ? 'კი' : 'არა' }}</td>
                <td>{{ $item->is_active ? 'კი' : 'არა' }}</td>
                <td>{{ optional($item->published_at)->format('d.m.Y H:i') }}</td>
                <td style="display:flex;gap:8px;align-items:center;">
                    <a class="btn ghost" href="{{ route('mdadmin.news.edit', $item->id) }}">Edit</a>
                    <form method="POST" action="{{ route('mdadmin.news.destroy', $item->id) }}" onsubmit="return confirm('წავშალო ნიუსი?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn ghost" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">ჩანაწერები ჯერ არ არის</td></tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top:18px">
    {{ $items->links() }}
</div>
@endsection
