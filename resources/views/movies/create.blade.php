@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Add New Movie</h1>

    {{-- Screenshot 2 — Validation Errors dito lalabas --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix these errors:</strong>
            <ul class="mt-2 mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('movies.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Director <span class="text-danger">*</span></label>
            <input type="text" name="director" class="form-control @error('director') is-invalid @enderror" value="{{ old('director') }}">
            @error('director') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Year <span class="text-danger">*</span></label>
            <input type="number" name="year" class="form-control @error('year') is-invalid @enderror" value="{{ old('year') }}" min="1888" max="2100">
            @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Genre <span class="text-danger">*</span></label>
            <select name="genre_id" class="form-select @error('genre_id') is-invalid @enderror">
                <option value="">-- Select Genre --</option>
                @foreach($genres as $genre)
                    <option value="{{ $genre->id }}" {{ old('genre_id') == $genre->id ? 'selected' : '' }}>
                        {{ $genre->name }}
                    </option>
                @endforeach
            </select>
            @error('genre_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Featured <span class="text-danger">*</span></label>
            <select name="is_featured" class="form-select @error('is_featured') is-invalid @enderror">
                <option value="">-- Choose --</option>
                <option value="1" {{ old('is_featured') === '1' ? 'selected' : '' }}>Yes</option>
                <option value="0" {{ old('is_featured') === '0' ? 'selected' : '' }}>No</option>
            </select>
            @error('is_featured') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Add Movie</button>
        <a href="{{ route('movies.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
