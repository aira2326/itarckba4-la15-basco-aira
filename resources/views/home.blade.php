@extends('layouts.app')

@section('content')
<div class="container">

    {{-- ✅ Welcome message — lalabas pag naka-login --}}
    @auth
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Welcome, Aira!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endauth

    {{-- ✅ Title at intro --}}
    <h2 class="mb-2">Movie Collection Dashboard</h2>
    <p class="text-muted mb-4">Here's an overview of your movie library.</p>

    {{-- ✅ Counts --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <h3>{{ $movieCount }}</h3>
                    <p class="text-muted">Total Movies</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <h3>{{ $genreCount }}</h3>
                    <p class="text-muted">Genres</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-4">
        <a href="{{ route('movies.index') }}" class="btn btn-primary">View All Movies</a>
    </div>
</div>
@endsection
