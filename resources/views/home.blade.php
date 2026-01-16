@extends('layouts.app')

@section('title', 'World Travel Guide - Your Ultimate Travel Companion')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section position-relative overflow-hidden">
        <div class="container position-relative z-1">
            <div class="row align-items-center min-vh-80">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-white mb-4">Discover Your Next Adventure</h1>
                    <p class="lead text-white mb-4">Explore thousands of destinations, read travel guides, and plan your perfect trip with the world's most comprehensive travel resource.</p>
                    
                    <form action="{{ route('destinations.search') }}" method="GET" class="search-form">
                        <div class="input-group input-group-lg">
                            <input type="text" class="form-control" placeholder="Where do you want to go?" name="q">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search me-2"></i> Search
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-4">
                        <span class="text-white">Popular searches:</span>
                        <a href="#" class="badge bg-light text-dark ms-2 text-decoration-none">Bali</a>
                        <a href="#" class="badge bg-light text-dark ms-2 text-decoration-none">Paris</a>
                        <a href="#" class="badge bg-light text-dark ms-2 text-decoration-none">Tokyo</a>
                        <a href="#" class="badge bg-light text-dark ms-2 text-decoration-none">New York</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-overlay"></div>
    </section>

    <!-- Featured Destinations -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col">
                    <h2 class="fw-bold">Featured Destinations</h2>
                    <p class="text-muted">Explore our most popular travel destinations</p>
                </div>
                <div class="col-auto">
                    <a href="{{ route('destinations.index') }}" class="btn btn-outline-primary">View All</a>
                </div>
            </div>
            
            <div class="row g-4">
                @foreach($featuredDestinations as $destination)
                <div class="col-md-6 col-lg-3">
                    <div class="card destination-card h-100 border-0 shadow-sm">
                        <img src="{{ $destination->image_url }}" class="card-img-top destination-img" alt="{{ $destination->name }}">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="card-title mb-1">{{ $destination->name }}</h5>
                                    <p class="card-text text-muted small mb-2">{{ $destination->country }}</p>
                                </div>
                                <span class="badge bg-primary">{{ $destination->continent }}</span>
                            </div>
                            <p class="card-text small text-truncate">{{ Str::limit($destination->description, 100) }}</p>
                            <a href="{{ route('destinations.show', $destination->slug) }}" class="btn btn-sm btn-outline-primary">Explore</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Travel Guides -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-4">
                <div class="col">
                    <h2 class="fw-bold">Latest Travel Guides</h2>
                    <p class="text-muted">Expert advice and tips for your next trip</p>
                </div>
                <div class="col-auto">
                    <a href="{{ route('articles.index') }}" class="btn btn-outline-primary">View All Guides</a>
                </div>
            </div>
            
            <div class="row g-4">
                @foreach($latestArticles as $article)
                <div class="col-md-4">
                    <div class="card article-card h-100 border-0 shadow-sm">
                        <img src="{{ $article->image_url ?? 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}" 
                             class="card-img-top article-img" alt="{{ $article->title }}">
                        <div class="card-body">
                            <span class="badge bg-secondary mb-2">{{ $article->category }}</span>
                            <h5 class="card-title">{{ $article->title }}</h5>
                            <p class="card-text text-muted small">{{ Str::limit($article->excerpt, 150) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="far fa-clock"></i> {{ $article->read_time }} min read
                                </small>
                                <small class="text-muted">
                                    {{ $article->published_date->format('M d, Y') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Popular Continents -->
    <section class="py-5">
        <div class="container">
            <h2 class="fw-bold text-center mb-5">Explore by Continent</h2>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="continent-card position-relative overflow-hidden rounded-3">
                        <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             class="continent-img" alt="Asia">
                        <div class="continent-overlay p-4">
                            <h3 class="text-white fw-bold">Asia</h3>
                            <p class="text-white">Ancient cultures and modern marvels</p>
                            <a href="#" class="btn btn-light">Explore Asia</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="continent-card position-relative overflow-hidden rounded-3">
                        <img src="https://images.unsplash.com/photo-1499856871958-5b9627545d1a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             class="continent-img" alt="Europe">
                        <div class="continent-overlay p-4">
                            <h3 class="text-white fw-bold">Europe</h3>
                            <p class="text-white">Historic cities and scenic landscapes</p>
                            <a href="#" class="btn btn-light">Explore Europe</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="continent-card position-relative overflow-hidden rounded-3">
                        <img src="https://images.unsplash.com/photo-1548013146-72479768bada?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             class="continent-img" alt="Africa">
                        <div class="continent-overlay p-4">
                            <h3 class="text-white fw-bold">Africa</h3>
                            <p class="text-white">Wildlife safaris and stunning landscapes</p>
                            <a href="#" class="btn btn-light">Explore Africa</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                    url('https://images.unsplash.com/photo-1469474968028-56623f02e42e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 100px 0;
        position: relative;
    }
    
    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.4);
    }
    
    .min-vh-80 {
        min-height: 80vh;
    }
    
    .search-form .form-control {
        border-radius: 50px 0 0 50px;
        padding-left: 25px;
        border: none;
    }
    
    .search-form .btn {
        border-radius: 0 50px 50px 0;
        padding: 0.5rem 2rem;
    }
    
    .destination-card {
        transition: transform 0.3s ease;
    }
    
    .destination-card:hover {
        transform: translateY(-5px);
    }
    
    .destination-img {
        height: 200px;
        object-fit: cover;
    }
    
    .article-card {
        transition: transform 0.3s ease;
    }
    
    .article-card:hover {
        transform: translateY(-5px);
    }
    
    .article-img {
        height: 200px;
        object-fit: cover;
    }
    
    .continent-card {
        height: 300px;
        overflow: hidden;
    }
    
    .continent-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .continent-card:hover .continent-img {
        transform: scale(1.1);
    }
    
    .continent-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
        color: white;
    }
</style>
@endpush

@push('scripts')
<script>
    // Search form enhancement
    document.querySelector('.search-form input').addEventListener('focus', function() {
        this.parentElement.parentElement.style.boxShadow = '0 0 0 0.25rem rgba(13, 110, 253, 0.25)';
    });
    
    document.querySelector('.search-form input').addEventListener('blur', function() {
        this.parentElement.parentElement.style.boxShadow = 'none';
    });
</script>
@endpush