<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Master Gym')</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Boxicons CDN -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    <!-- Custom Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#dc2626',
                        accent: '#f59e0b'
                    }
                }
            }
        }
    </script>
    
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-bold text-primary">
                            <i class='bx bx-dumbbell'></i>
                            Master Gym
                        </h1>
                    </div>
                </div>
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary px-3 py-2 rounded-md text-sm font-medium">Home</a>
                    <a href="{{ route('packages') }}" class="text-gray-700 hover:text-primary px-3 py-2 rounded-md text-sm font-medium">Packages</a>
                    <a href="{{ route('activities') }}" class="text-gray-700 hover:text-primary px-3 py-2 rounded-md text-sm font-medium">Activities</a>
                    <a href="{{ route('trainers') }}" class="text-gray-700 hover:text-primary px-3 py-2 rounded-md text-sm font-medium">Trainers</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-primary px-3 py-2 rounded-md text-sm font-medium">Contact</a>
                    
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-primary text-white px-4 py-2 rounded-md text-sm font-medium">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="bg-primary text-white px-4 py-2 rounded-md text-sm font-medium">Login</a>
                        <a href="{{ route('register') }}" class="bg-secondary text-white px-4 py-2 rounded-md text-sm font-medium">Register</a>
                    @endauth
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button x-data="{ open: false }" @click="open = !open" class="text-gray-700 hover:text-primary">
                        <i class='bx bx-menu text-2xl'></i>
                    </button>
                </div>
            </div>
            
            <!-- Mobile menu -->
            <div x-data="{ open: false }" x-show="open" class="md:hidden">
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">Home</a>
                    <a href="{{ route('packages') }}" class="text-gray-700 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">Packages</a>
                    <a href="{{ route('activities') }}" class="text-gray-700 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">Activities</a>
                    <a href="{{ route('trainers') }}" class="text-gray-700 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">Trainers</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">Contact</a>
                    
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-primary text-white block px-3 py-2 rounded-md text-base font-medium">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="bg-primary text-white block px-3 py-2 rounded-md text-base font-medium">Login</a>
                        <a href="{{ route('register') }}" class="bg-secondary text-white block px-3 py-2 rounded-md text-base font-medium">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Master Gym</h3>
                    <p class="text-gray-300">Transform your body and mind with our world-class fitness facilities and expert trainers.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white">Home</a></li>
                        <li><a href="{{ route('packages') }}" class="text-gray-300 hover:text-white">Packages</a></li>
                        <li><a href="{{ route('activities') }}" class="text-gray-300 hover:text-white">Activities</a></li>
                        <li><a href="{{ route('trainers') }}" class="text-gray-300 hover:text-white">Trainers</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact Info</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><i class='bx bx-map'></i> 123 Fitness Street, Gym City</li>
                        <li><i class='bx bx-phone'></i> +1 234 567 890</li>
                        <li><i class='bx bx-envelope'></i> info@mastergym.com</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-white"><i class='bx bxl-facebook text-2xl'></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class='bx bxl-instagram text-2xl'></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class='bx bxl-twitter text-2xl'></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class='bx bxl-youtube text-2xl'></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; 2024 Master Gym. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html> 