@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">All Movies</h1>

    {{-- Search & Filter Form --}}
    <form method="GET" action="{{ route('movies.index') }}" class="mb-4">
        <div class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" 
                    placeholder="Search by title or director..." 
                    value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="genre_id" class="form-select">
                    <option value="">All Genres</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}" 
                            {{ request('genre_id') == $genre->id ? 'selected' : '' }}>
                            {{ $genre->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="is_featured" class="form-select">
                    <option value="">All Movies</option>
                    <option value="1" {{ request('is_featured') === '1' ? 'selected' : '' }}>Featured Only</option>
                    <option value="0" {{ request('is_featured') === '0' ? 'selected' : '' }}>Not Featured</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </div>
    </form>

    {{-- Movies Table --}}
    @if($movies->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Director</th>
                        <th>Year</th>
                        <th>Genre</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($movies as $movie)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $movie->title }}</strong></td>
                            <td>{{ $movie->director }}</td>
                            <td>{{ $movie->year }}</td>
                            <td>{{ $movie->genre->name ?? 'N/A' }}</td>
                            <td>
                                @if($movie->is_featured)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('movies.show', $movie->id) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('movies.edit', $movie->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('movies.destroy', $movie->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Delete this movie?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination Info --}}
        <div class="mt-3">
            <div>
                Showing {{ $movies->firstItem() ?: 0 }} to {{ $movies->lastItem() ?: 0 }} of {{ $movies->total() }} results
            </div>
            
            {{-- Pagination Links --}}
            <div class="mt-2">
                @if ($movies->onFirstPage())
                    <span class="text-muted">« Previous</span>
                @else
                    <a href="{{ $movies->previousPageUrl() }}" class="text-decoration-none">« Previous</a>
                @endif

                @for ($i = 1; $i <= $movies->lastPage(); $i++)
                    @if ($i == $movies->currentPage())
                        <strong class="mx-2">{{ $i }}</strong>
                    @else
                        <a href="{{ $movies->url($i) }}" class="mx-2">{{ $i }}</a>
                    @endif
                @endfor

                @if ($movies->hasMorePages())
                    <a href="{{ $movies->nextPageUrl() }}" class="text-decoration-none">Next »</a>
                @else
                    <span class="text-muted">Next »</span>
                @endif
            </div>
        </div>
    @else
        <div class="alert alert-info text-center py-4">
            <h4>No movies found.</h4>
            <p>Click "Add New Movie" to create your first movie.</p>
        </div>
    @endif

    {{-- Add New Button --}}
    <div class="mt-4">
        <a href="{{ route('movies.create') }}" class="btn btn-success">Add New Movie</a>
    </div>
</div>
@endsection
