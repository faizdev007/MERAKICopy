<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Meraki Recording Studio')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&family=playfair-display:400,500,600,700" rel="stylesheet" />
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body class="bg-white text-gray-900 antialiased">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/98 backdrop-blur-sm border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="/" class="text-xl md:text-2xl font-bold text-gray-900 hover:text-gray-700 transition-colors" style="font-family: 'Playfair Display', serif;">MERAKI</a>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex space-x-6 lg:space-x-8">
                    <a href="/#about" class="text-gray-700 hover:text-gray-900 transition-colors text-sm font-medium">About</a>
                    <a href="/#services" class="text-gray-700 hover:text-gray-900 transition-colors text-sm font-medium">Services</a>
                    <a href="/#our-work" class="text-gray-700 hover:text-gray-900 transition-colors text-sm font-medium">Our Work</a>
                    <a href="/contact" class="text-gray-700 hover:text-gray-900 transition-colors text-sm font-medium">Contact</a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="md:hidden text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
            <div class="px-4 pt-2 pb-3 space-y-1">
                <a href="/#about" class="block px-3 py-2 text-gray-700 hover:text-gray-900">About</a>
                <a href="/#services" class="block px-3 py-2 text-gray-700 hover:text-gray-900">Services</a>
                <a href="/#our-work" class="block px-3 py-2 text-gray-700 hover:text-gray-900">Our Work</a>
                <a href="/contact" class="block px-3 py-2 text-gray-700 hover:text-gray-900">Contact</a>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="pt-20">
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
                <!-- Menu -->
                <div>
                    <h3 class="text-lg font-semibold mb-4" style="font-family: 'Playfair Display', serif;">Menu</h3>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-400 hover:text-white transition-colors">Home</a></li>
                        <li><a href="/#about" class="text-gray-400 hover:text-white transition-colors">About</a></li>
                        <li><a href="/#services" class="text-gray-400 hover:text-white transition-colors">Services</a></li>
                        <li><a href="/#team" class="text-gray-400 hover:text-white transition-colors">Team</a></li>
                        <li><a href="/#our-clients" class="text-gray-400 hover:text-white transition-colors">Our Clients</a></li>
                        <li><a href="/#our-work" class="text-gray-400 hover:text-white transition-colors">Our Work</a></li>
                        <li><a href="/#terms" class="text-gray-400 hover:text-white transition-colors">T&C</a></li>
                        <li><a href="/contact" class="text-gray-400 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Contact Us -->
                <div>
                    <h3 class="text-lg font-semibold mb-4" style="font-family: 'Playfair Display', serif;">Contact Us</h3>
                    <ul class="space-y-3 text-gray-400">
                        <li>
                            <span class="font-medium text-white">Address</span><br>
                            B98 Basement, Sarvodaya Enclave, New Delhi - 110017
                        </li>
                        <li>
                            <span class="font-medium text-white">Phone</span><br>
                            +91 9554337440<br>
                            +91 9451080021
                        </li>
                        <li>
                            <span class="font-medium text-white">Email</span><br>
                            merakistudios01@gmail.com
                        </li>
                    </ul>
                </div>
                
                <!-- Locate Us -->
                <div>
                    <h3 class="text-lg font-semibold mb-4" style="font-family: 'Playfair Display', serif;">Locate Us</h3>
                    <div class="bg-gray-800 rounded-lg h-48 flex items-center justify-center">
                        <p class="text-gray-400">Map placeholder</p>
                    </div>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; Meraki Recording Studio 2024 | Designed and Coded by Bipasha Mohanty</p>
            </div>
        </div>
    </footer>
    
    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu if open
                    document.getElementById('mobile-menu').classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>
