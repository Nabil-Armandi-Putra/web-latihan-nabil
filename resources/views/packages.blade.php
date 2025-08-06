@extends('layouts.app')

@section('title', 'Fitness Packages - Master Gym')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-primary to-secondary text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold mb-6">Choose Your Fitness Package</h1>
            <p class="text-xl text-gray-200">Select the perfect package that fits your fitness goals and lifestyle</p>
        </div>
    </section>

    <!-- Packages Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Basic Package -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gray-800 text-white p-6 text-center">
                        <h3 class="text-2xl font-bold mb-2">Basic</h3>
                        <div class="text-4xl font-bold mb-2">$29<span class="text-lg">/month</span></div>
                        <p class="text-gray-300">Perfect for beginners</p>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                Access to gym equipment
                            </li>
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                Basic group classes (2x/week)
                            </li>
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                Locker room access
                            </li>
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                Free parking
                            </li>
                            <li class="flex items-center text-gray-400">
                                <i class='bx bx-x text-red-500 mr-3'></i>
                                Personal training sessions
                            </li>
                            <li class="flex items-center text-gray-400">
                                <i class='bx bx-x text-red-500 mr-3'></i>
                                24/7 access
                            </li>
                        </ul>
                        <button class="w-full bg-gray-800 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Choose Basic
                        </button>
                    </div>
                </div>

                <!-- Premium Package -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform scale-105 border-2 border-primary">
                    <div class="bg-primary text-white p-6 text-center relative">
                        <div class="absolute top-0 right-0 bg-accent text-black px-3 py-1 text-sm font-bold rounded-bl-lg">
                            POPULAR
                        </div>
                        <h3 class="text-2xl font-bold mb-2">Premium</h3>
                        <div class="text-4xl font-bold mb-2">$59<span class="text-lg">/month</span></div>
                        <p class="text-gray-200">Most popular choice</p>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                All Basic features
                            </li>
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                Unlimited group classes
                            </li>
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                2 Personal training sessions/month
                            </li>
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                Access to swimming pool
                            </li>
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                Sauna & steam room
                            </li>
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                Fitness assessment
                            </li>
                        </ul>
                        <button class="w-full bg-primary hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Choose Premium
                        </button>
                    </div>
                </div>

                <!-- Elite Package -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-secondary text-white p-6 text-center">
                        <h3 class="text-2xl font-bold mb-2">Elite</h3>
                        <div class="text-4xl font-bold mb-2">$99<span class="text-lg">/month</span></div>
                        <p class="text-gray-200">Ultimate fitness experience</p>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                All Premium features
                            </li>
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                24/7 facility access
                            </li>
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                4 Personal training sessions/month
                            </li>
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                Nutrition consultation
                            </li>
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                Priority booking for classes
                            </li>
                            <li class="flex items-center">
                                <i class='bx bx-check text-green-500 mr-3'></i>
                                Guest passes (2/month)
                            </li>
                        </ul>
                        <button class="w-full bg-secondary hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Choose Elite
                        </button>
                    </div>
                </div>
            </div>

            <!-- Additional Services -->
            <div class="mt-20">
                <h2 class="text-3xl font-bold text-center mb-12">Additional Services</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white p-6 rounded-lg shadow-md text-center">
                        <i class='bx bx-user-check text-4xl text-primary mb-4'></i>
                        <h3 class="text-xl font-semibold mb-2">Personal Training</h3>
                        <p class="text-gray-600 mb-4">One-on-one sessions with expert trainers</p>
                        <p class="text-2xl font-bold text-primary">$50/session</p>
                    </div>
                    
                    <div class="bg-white p-6 rounded-lg shadow-md text-center">
                        <i class='bx bx-spa text-4xl text-green-600 mb-4'></i>
                        <h3 class="text-xl font-semibold mb-2">Spa Services</h3>
                        <p class="text-gray-600 mb-4">Relaxation and recovery treatments</p>
                        <p class="text-2xl font-bold text-green-600">$80/session</p>
                    </div>
                    
                    <div class="bg-white p-6 rounded-lg shadow-md text-center">
                        <i class='bx bx-food-menu text-4xl text-accent mb-4'></i>
                        <h3 class="text-xl font-semibold mb-2">Nutrition Plan</h3>
                        <p class="text-gray-600 mb-4">Customized meal plans and guidance</p>
                        <p class="text-2xl font-bold text-accent">$120/month</p>
                    </div>
                    
                    <div class="bg-white p-6 rounded-lg shadow-md text-center">
                        <i class='bx bx-group text-4xl text-purple-600 mb-4'></i>
                        <h3 class="text-xl font-semibold mb-2">Group Training</h3>
                        <p class="text-gray-600 mb-4">Small group sessions (max 6 people)</p>
                        <p class="text-2xl font-bold text-purple-600">$30/session</p>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="mt-20">
                <h2 class="text-3xl font-bold text-center mb-12">Frequently Asked Questions</h2>
                <div class="max-w-4xl mx-auto space-y-6">
                    <div x-data="{ open: false }" class="bg-white rounded-lg shadow-md">
                        <button @click="open = !open" class="w-full px-6 py-4 text-left flex justify-between items-center">
                            <span class="font-semibold">Can I change my package anytime?</span>
                            <i class='bx bx-chevron-down' :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="px-6 pb-4">
                            <p class="text-gray-600">Yes, you can upgrade or downgrade your package at any time. Changes will be effective from the next billing cycle.</p>
                        </div>
                    </div>
                    
                    <div x-data="{ open: false }" class="bg-white rounded-lg shadow-md">
                        <button @click="open = !open" class="w-full px-6 py-4 text-left flex justify-between items-center">
                            <span class="font-semibold">Is there a cancellation fee?</span>
                            <i class='bx bx-chevron-down' :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="px-6 pb-4">
                            <p class="text-gray-600">No cancellation fees. You can cancel your membership at any time with 30 days notice.</p>
                        </div>
                    </div>
                    
                    <div x-data="{ open: false }" class="bg-white rounded-lg shadow-md">
                        <button @click="open = !open" class="w-full px-6 py-4 text-left flex justify-between items-center">
                            <span class="font-semibold">Do you offer family packages?</span>
                            <i class='bx bx-chevron-down' :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="px-6 pb-4">
                            <p class="text-gray-600">Yes, we offer special family packages with discounted rates for multiple family members.</p>
                        </div>
                    </div>
                    
                    <div x-data="{ open: false }" class="bg-white rounded-lg shadow-md">
                        <button @click="open = !open" class="w-full px-6 py-4 text-left flex justify-between items-center">
                            <span class="font-semibold">What's included in personal training?</span>
                            <i class='bx bx-chevron-down' :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="px-6 pb-4">
                            <p class="text-gray-600">Personal training includes customized workout plans, progress tracking, form correction, and motivation support.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-primary to-secondary text-white">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold mb-6">Ready to Choose Your Package?</h2>
            <p class="text-xl mb-8 text-gray-200">
                Start your fitness journey today with the perfect package for your goals. 
                Our team is here to help you make the right choice.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="bg-accent hover:bg-yellow-600 text-black font-bold py-4 px-8 rounded-lg text-lg transition duration-300">
                    <i class='bx bx-user-plus mr-2'></i>
                    Join Now
                </a>
                <a href="{{ route('contact') }}" class="border-2 border-white hover:bg-white hover:text-primary text-white font-bold py-4 px-8 rounded-lg text-lg transition duration-300">
                    <i class='bx bx-phone mr-2'></i>
                    Contact Us
                </a>
            </div>
        </div>
    </section>
@endsection 