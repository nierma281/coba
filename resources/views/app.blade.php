<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'World Travel Guide')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    @include('layouts.navigation')
    
    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-4">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold">World Travel Guide</h5>
                    <p>Your comprehensive guide to travel destinations worldwide. Discover, plan, and book your next adventure with us.</p>
                    <div class="social-icons mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
                
                <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold">Destinations</h5>
                    <p><a href="#" class="text-white text-decoration-none">Africa</a></p>
                    <p><a href="#" class="text-white text-decoration-none">Asia</a></p>
                    <p><a href="#" class="text-white text-decoration-none">Europe</a></p>
                    <p><a href="#" class="text-white text-decoration-none">North America</a></p>
                    <p><a href="#" class="text-white text-decoration-none">South America</a></p>
                </div>
                
                <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold">Travel Info</h5>
                    <p><a href="#" class="text-white text-decoration-none">Travel Guides</a></p>
                    <p><a href="#" class="text-white text-decoration-none">Hotels</a></p>
                    <p><a href="#" class="text-white text-decoration-none">Flights</a></p>
                    <p><a href="#" class="text-white text-decoration-none">Car Rental</a></p>
                    <p><a href="#" class="text-white text-decoration-none">Travel Insurance</a></p>
                </div>
                
                <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold">Contact</h5>
                    <p><i class="fas fa-home me-3"></i> 123 Travel Street, London, UK</p>
                    <p><i class="fas fa-envelope me-3"></i> info@worldtravelguide.com</p>
                    <p><i class="fas fa-phone me-3"></i> +44 20 1234 5678</p>
                </div>
            </div>
            
            <hr class="mb-4">
            
            <div class="row align-items-center">
                <div class="col-md-7 col-lg-8">
                    <p>© 2024 World Travel Guide. All rights reserved.</p>
                </div>
                <div class="col-md-5 col-lg-4">
                    <div class="text-center text-md-end">
                        <ul class="list-unstyled list-inline">
                            <li class="list-inline-item">
                                <a href="#" class="text-white text-decoration-none">Privacy Policy</a>
                            </li>
                            <li class="list-inline-item">
                                <a href="#" class="text-white text-decoration-none">Terms of Use</a>
                            </li>
                            <li class="list-inline-item">
                                <a href="#" class="text-white text-decoration-none">Cookie Policy</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>