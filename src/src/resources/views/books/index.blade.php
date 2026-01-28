@extends('layouts.app')

@section('content')

@if(session('success'))
    <div class="success">
        {{ session('success') }}
    </div>
@endif

<h3>Add a new book</h3>

<form method="POST" action="/books">
    @csrf
    <input type="text" name="title" placeholder="Title" required>
    <input type="text" name="author" placeholder="Author" required>
    <input type="number" name="year" placeholder="Year">
    <button type="submit">Add</button>
</form>

<h3 style="margin-top:2rem;">Books list</h3>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Year</th>
        </tr>
    </thead>
    <tbody>
        @forelse($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->year ?? '—' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3">No books yet</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
