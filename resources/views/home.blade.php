@extends('layouts.app')

@section('title', 'Master Gym - Transform Your Body')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-primary to-secondary text-white">
        <div class="absolute inset-0 bg-black opacity-50"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-5xl lg:text-6xl font-bold mb-6">
                        Transform Your Body
                        <span class="text-accent">Today</span>
                    </h1>
                    <p class="text-xl mb-8 text-gray-200">
                        Join Master Gym and discover the best fitness experience with world-class facilities, 
                        expert trainers, and a variety of activities to help you achieve your fitness goals.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('register') }}" class="bg-accent hover:bg-yellow-600 text-black font-bold py-4 px-8 rounded-lg text-lg transition duration-300 inline-block text-center">
                            <i class='bx bx-user-plus mr-2'></i>
                            Join Now
                        </a>
                        <a href="{{ route('packages') }}" class="border-2 border-white hover:bg-white hover:text-primary text-white font-bold py-4 px-8 rounded-lg text-lg transition duration-300 inline-block text-center">
                            <i class='bx bx-package mr-2'></i>
                            View Packages
                        </a>
                    </div>
                </div>
                <div class="text-center">
                    <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-2xl p-8">
                        <i class='bx bx-dumbbell text-8xl text-accent mb-4'></i>
                        <h3 class="text-2xl font-bold mb-2">Premium Fitness Experience</h3>
                        <p class="text-gray-200">State-of-the-art equipment and expert guidance</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Why Choose Master Gym?</h2>
                <p class="text-xl text-gray-600">Discover what makes us the best choice for your fitness journey</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition duration-300">
                    <div class="bg-primary text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class='bx bx-dumbbell text-2xl'></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Modern Equipment</h3>
                    <p class="text-gray-600">Access to the latest fitness equipment and technology for optimal results.</p>
                </div>
                
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition duration-300">
                    <div class="bg-secondary text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class='bx bx-user-check text-2xl'></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Expert Trainers</h3>
                    <p class="text-gray-600">Certified personal trainers to guide you through your fitness journey.</p>
                </div>
                
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition duration-300">
                    <div class="bg-accent text-black w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class='bx bx-group text-2xl'></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Group Classes</h3>
                    <p class="text-gray-600">Variety of group classes including yoga, pilates, zumba, and more.</p>
                </div>
                
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition duration-300">
                    <div class="bg-green-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class='bx bx-time text-2xl'></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">24/7 Access</h3>
                    <p class="text-gray-600">Work out anytime with our 24/7 facility access for premium members.</p>
                </div>
                
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition duration-300">
                    <div class="bg-purple-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class='bx bx-spa text-2xl'></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Wellness Programs</h3>
                    <p class="text-gray-600">Comprehensive wellness programs for mind and body transformation.</p>
                </div>
                
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition duration-300">
                    <div class="bg-pink-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class='bx bx-trophy text-2xl'></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Achievement Tracking</h3>
                    <p class="text-gray-600">Track your progress and celebrate your fitness achievements.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Activities Preview Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Activities</h2>
                <p class="text-xl text-gray-600">Choose from a wide variety of fitness activities</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-br from-blue-400 to-blue-600 p-6 text-center">
                        <i class='bx bx-yoga text-4xl text-white mb-2'></i>
                        <h3 class="text-white font-semibold">Yoga</h3>
                    </div>
                    <div class="p-4">
                        <p class="text-gray-600 text-sm">Improve flexibility and mental wellness with our yoga classes.</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-br from-green-400 to-green-600 p-6 text-center">
                        <i class='bx bx-body text-4xl text-white mb-2'></i>
                        <h3 class="text-white font-semibold">Pilates</h3>
                    </div>
                    <div class="p-4">
                        <p class="text-gray-600 text-sm">Strengthen your core and improve posture with pilates.</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-br from-red-400 to-red-600 p-6 text-center">
                        <i class='bx bx-music text-4xl text-white mb-2'></i>
                        <h3 class="text-white font-semibold">Zumba</h3>
                    </div>
                    <div class="p-4">
                        <p class="text-gray-600 text-sm">Dance your way to fitness with energetic zumba sessions.</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-br from-purple-400 to-purple-600 p-6 text-center">
                        <i class='bx bx-fist text-4xl text-white mb-2'></i>
                        <h3 class="text-white font-semibold">Muay Thai</h3>
                    </div>
                    <div class="p-4">
                        <p class="text-gray-600 text-sm">Learn the art of Muay Thai for strength and discipline.</p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('activities') }}" class="bg-primary hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300 inline-block">
                    <i class='bx bx-right-arrow-alt mr-2'></i>
                    View All Activities
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-primary to-secondary text-white">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold mb-6">Ready to Start Your Fitness Journey?</h2>
            <p class="text-xl mb-8 text-gray-200">
                Join thousands of members who have transformed their lives with Master Gym. 
                Start your journey today and become the best version of yourself.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="bg-accent hover:bg-yellow-600 text-black font-bold py-4 px-8 rounded-lg text-lg transition duration-300">
                    <i class='bx bx-user-plus mr-2'></i>
                    Get Started Today
                </a>
                <a href="{{ route('contact') }}" class="border-2 border-white hover:bg-white hover:text-primary text-white font-bold py-4 px-8 rounded-lg text-lg transition duration-300">
                    <i class='bx bx-phone mr-2'></i>
                    Contact Us
                </a>
            </div>
        </div>
    </section>
@endsection 