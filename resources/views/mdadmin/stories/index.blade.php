@extends('mdadmin.layout')

@section('content')
<div class="top">
    <h1>Stories</h1>
    <a class="btn" href="{{ route('mdadmin.stories.create') }}">+ დამატება</a>
</div>

@if(session('success')) <div class="alert">{{ session('success') }}</div> @endif

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>სათაური</th>
            <th>აქტიური</th>
            <th>მართვა</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->title ?? '—' }}</td>
                <td>{{ isset($item->is_active) && $item->is_active ? 'კი' : 'არა' }}</td>
                <td>
                    <a class="btn ghost" href="{{ route('mdadmin.stories.edit', $item->id) }}">Edit</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">ჩანაწერები ჯერ არ არის</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
