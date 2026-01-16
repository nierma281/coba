@extends('layouts.app')

@section('title', 'Destinations - World Travel Guide')

@section('content')
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">Travel Destinations</h1>
                <p class="lead text-muted">Explore thousands of destinations around the world</p>
            </div>
            <div class="col-lg-4">
                <form action="{{ route('destinations.search') }}" method="GET" class="mb-4">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-lg" 
                               placeholder="Search destinations..." 
                               name="q" 
                               value="{{ request('q') }}">
                        <button class="btn btn-primary btn-lg" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Continent Filter -->
        <div class="row mb-5">
            <div class="col">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('destinations.index') }}" 
                       class="btn btn-outline-primary {{ !request('continent') ? 'active' : '' }}">
                        All Continents
                    </a>
                    @foreach($continents as $continentItem)
                    <a href="{{ route('destinations.index', ['continent' => $continentItem->continent]) }}" 
                       class="btn btn-outline-primary {{ request('continent') == $continentItem->continent ? 'active' : '' }}">
                        {{ $continentItem->continent }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- Destinations Grid -->
        <div class="row g-4">
            @foreach($destinations as $destination)
            <div class="col-md-6 col-lg-4">
                <div class="card destination-card h-100 border-0 shadow-sm">
                    <div class="position-relative">
                        <img src="{{ $destination->image_url }}" 
                             class="card-img-top destination-img" 
                             alt="{{ $destination->name }}">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-primary">{{ $destination->continent }}</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $destination->name }}</h5>
                        <p class="card-text text-muted mb-3">
                            <i class="fas fa-map-marker-alt me-1"></i> {{ $destination->country }}
                        </p>
                        <p class="card-text">{{ Str::limit($destination->description, 120) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i> Best time: {{ $destination->best_time_to_visit }}
                            </small>
                            <a href="{{ route('destinations.show', $destination->slug) }}" 
                               class="btn btn-sm btn-primary">
                                Explore <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($destinations->hasPages())
        <div class="row mt-5">
            <div class="col">
                <nav aria-label="Page navigation">
                    {{ $destinations->links() }}
                </nav>
            </div>
        </div>
        @endif
        
        <!-- No Results -->
        @if($destinations->count() == 0)
        <div class="row mt-5">
            <div class="col text-center py-5">
                <i class="fas fa-globe-americas fa-4x text-muted mb-3"></i>
                <h3 class="text-muted">No destinations found</h3>
                <p class="text-muted">Try a different search term or browse all destinations</p>
                <a href="{{ route('destinations.index') }}" class="btn btn-primary">View All Destinations</a>
            </div>
        </div>
        @endif
    </div>
@endsection

@push('styles')
<style>
    .destination-card {
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
    }
    
    .destination-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border-color: #0d6efd;
    }
    
    .destination-img {
        height: 200px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .destination-card:hover .destination-img {
        transform: scale(1.05);
    }
    
    .btn-outline-primary.active {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }
</style>
@endpush