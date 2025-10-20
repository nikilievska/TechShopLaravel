<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Custom CSS -->
        <style>
            /* Adjust font size of the first line */
            #footer h5 {
                font-size: 2rem; /* Adjust size as needed */
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 d-flex flex-column">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="flex-grow">
                @yield('content')
            </main>

            <!-- Contact Info Card -->
            <div class="container-fluid my-5" style="background-color: #e5e5e5; padding: 0;">
                <div class="card bg-light text-dark w-75 mx-auto" style="padding: 40px; min-height: 200px; border-radius: 15px; box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);">
                    <div class="card-body text-center">
                        <h6 class="fw-bold" style="font-size: 1.2rem;">About Us</h6>
                        <p style="font-size: 1rem; color: #555;">Contact us or visit our shops!</p>
                        <p><strong style="font-size: 1.1rem; color: #333;">+389 70 306 415</strong></p>
                        <p><strong style="font-size: 1.1rem; color: #333;">@customersupport@techshop.com</strong></p>
                        <p class="small" style="color: #777;">Have a question or need assistance? Don’t hesitate to reach out!</p>
                    </div>
                </div>
            </div>

            <!-- Footer Section -->
            <footer id="footer" class="bg-dark text-white py-5" style="padding: 60px 0; min-height: 400px; background-color: #2d2d2d; text-align: center;">
                <div class="container">
                    <h5 style="font-size: 2rem;">@techshop</h5>
                    <p style="font-size: 1.1rem;">&copy; 2025 Tech Shop</p>
                    <p><a href="#" class="text-white" style="text-decoration: none; font-size: 1rem;">Terms and Conditions</a></p>
                </div>
            </footer>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>