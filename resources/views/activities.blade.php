@extends('layouts.app')

@section('title', 'Fitness Activities - Master Gym')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-primary to-secondary text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold mb-6">Our Fitness Activities</h1>
            <p class="text-xl text-gray-200">Discover a wide variety of activities to keep you motivated and achieve your fitness goals</p>
        </div>
    </section>

    <!-- Activities Grid -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Yoga -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-br from-blue-400 to-blue-600 p-8 text-center text-white">
                        <i class='bx bx-yoga text-6xl mb-4'></i>
                        <h3 class="text-2xl font-bold mb-2">Yoga</h3>
                        <p class="text-blue-100">Mind & Body Harmony</p>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-4">Improve flexibility, strength, and mental wellness with our yoga classes. Perfect for all skill levels.</p>
                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-semibold">60 minutes</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Difficulty:</span>
                                <span class="font-semibold">All Levels</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Schedule:</span>
                                <span class="font-semibold">Mon, Wed, Fri</span>
                            </div>
                        </div>
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Class
                        </button>
                    </div>
                </div>

                <!-- Pilates -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-br from-green-400 to-green-600 p-8 text-center text-white">
                        <i class='bx bx-body text-6xl mb-4'></i>
                        <h3 class="text-2xl font-bold mb-2">Pilates</h3>
                        <p class="text-green-100">Core Strength & Control</p>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-4">Strengthen your core, improve posture, and enhance body awareness with pilates exercises.</p>
                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-semibold">45 minutes</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Difficulty:</span>
                                <span class="font-semibold">Beginner - Advanced</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Schedule:</span>
                                <span class="font-semibold">Tue, Thu, Sat</span>
                            </div>
                        </div>
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Class
                        </button>
                    </div>
                </div>

                <!-- Zumba -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-br from-red-400 to-red-600 p-8 text-center text-white">
                        <i class='bx bx-music text-6xl mb-4'></i>
                        <h3 class="text-2xl font-bold mb-2">Zumba</h3>
                        <p class="text-red-100">Dance Fitness</p>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-4">Dance your way to fitness with energetic Latin-inspired moves and upbeat music.</p>
                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-semibold">50 minutes</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Difficulty:</span>
                                <span class="font-semibold">All Levels</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Schedule:</span>
                                <span class="font-semibold">Mon, Wed, Fri</span>
                            </div>
                        </div>
                        <button class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Class
                        </button>
                    </div>
                </div>

                <!-- Muay Thai -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-br from-purple-400 to-purple-600 p-8 text-center text-white">
                        <i class='bx bx-fist text-6xl mb-4'></i>
                        <h3 class="text-2xl font-bold mb-2">Muay Thai</h3>
                        <p class="text-purple-100">Thai Boxing</p>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-4">Learn the art of Muay Thai for strength, discipline, and self-defense skills.</p>
                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-semibold">90 minutes</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Difficulty:</span>
                                <span class="font-semibold">Intermediate - Advanced</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Schedule:</span>
                                <span class="font-semibold">Tue, Thu, Sat</span>
                            </div>
                        </div>
                        <button class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Class
                        </button>
                    </div>
                </div>

                <!-- Boxing -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-br from-orange-400 to-orange-600 p-8 text-center text-white">
                        <i class='bx bx-box text-6xl mb-4'></i>
                        <h3 class="text-2xl font-bold mb-2">Boxing</h3>
                        <p class="text-orange-100">Classic Boxing</p>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-4">Master the fundamentals of boxing with technique training and conditioning workouts.</p>
                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-semibold">75 minutes</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Difficulty:</span>
                                <span class="font-semibold">All Levels</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Schedule:</span>
                                <span class="font-semibold">Mon, Wed, Fri</span>
                            </div>
                        </div>
                        <button class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Class
                        </button>
                    </div>
                </div>

                <!-- CrossFit -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-br from-gray-600 to-gray-800 p-8 text-center text-white">
                        <i class='bx bx-dumbbell text-6xl mb-4'></i>
                        <h3 class="text-2xl font-bold mb-2">CrossFit</h3>
                        <p class="text-gray-200">Functional Fitness</p>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-4">High-intensity functional movements to build strength, endurance, and overall fitness.</p>
                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-semibold">60 minutes</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Difficulty:</span>
                                <span class="font-semibold">Intermediate - Advanced</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Schedule:</span>
                                <span class="font-semibold">Daily</span>
                            </div>
                        </div>
                        <button class="w-full bg-gray-700 hover:bg-gray-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Class
                        </button>
                    </div>
                </div>

                <!-- Spinning -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-br from-pink-400 to-pink-600 p-8 text-center text-white">
                        <i class='bx bx-cycling text-6xl mb-4'></i>
                        <h3 class="text-2xl font-bold mb-2">Spinning</h3>
                        <p class="text-pink-100">Indoor Cycling</p>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-4">High-energy indoor cycling classes to burn calories and improve cardiovascular fitness.</p>
                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-semibold">45 minutes</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Difficulty:</span>
                                <span class="font-semibold">All Levels</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Schedule:</span>
                                <span class="font-semibold">Tue, Thu, Sat</span>
                            </div>
                        </div>
                        <button class="w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Class
                        </button>
                    </div>
                </div>

                <!-- HIIT -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-br from-teal-400 to-teal-600 p-8 text-center text-white">
                        <i class='bx bx-timer text-6xl mb-4'></i>
                        <h3 class="text-2xl font-bold mb-2">HIIT</h3>
                        <p class="text-teal-100">High Intensity Training</p>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-4">Maximum results in minimum time with high-intensity interval training workouts.</p>
                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-semibold">30 minutes</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Difficulty:</span>
                                <span class="font-semibold">Advanced</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Schedule:</span>
                                <span class="font-semibold">Mon, Wed, Fri</span>
                            </div>
                        </div>
                        <button class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Class
                        </button>
                    </div>
                </div>

                <!-- Strength Training -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-br from-indigo-400 to-indigo-600 p-8 text-center text-white">
                        <i class='bx bx-barbell text-6xl mb-4'></i>
                        <h3 class="text-2xl font-bold mb-2">Strength Training</h3>
                        <p class="text-indigo-100">Build Muscle & Power</p>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-4">Build strength and muscle mass with structured weight training programs.</p>
                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-semibold">60 minutes</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Difficulty:</span>
                                <span class="font-semibold">All Levels</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Schedule:</span>
                                <span class="font-semibold">Daily</span>
                            </div>
                        </div>
                        <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Class
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Class Schedule -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Weekly Class Schedule</h2>
                <p class="text-xl text-gray-600">Plan your workouts with our comprehensive class schedule</p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full bg-white rounded-lg shadow-lg">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th class="px-6 py-4 text-left">Time</th>
                            <th class="px-6 py-4 text-left">Monday</th>
                            <th class="px-6 py-4 text-left">Tuesday</th>
                            <th class="px-6 py-4 text-left">Wednesday</th>
                            <th class="px-6 py-4 text-left">Thursday</th>
                            <th class="px-6 py-4 text-left">Friday</th>
                            <th class="px-6 py-4 text-left">Saturday</th>
                            <th class="px-6 py-4 text-left">Sunday</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 font-semibold">06:00</td>
                            <td class="px-6 py-4">Yoga</td>
                            <td class="px-6 py-4">Pilates</td>
                            <td class="px-6 py-4">Zumba</td>
                            <td class="px-6 py-4">Boxing</td>
                            <td class="px-6 py-4">HIIT</td>
                            <td class="px-6 py-4">CrossFit</td>
                            <td class="px-6 py-4">Yoga</td>
                        </tr>
                        <tr class="bg-gray-50">
                            <td class="px-6 py-4 font-semibold">07:30</td>
                            <td class="px-6 py-4">Spinning</td>
                            <td class="px-6 py-4">Muay Thai</td>
                            <td class="px-6 py-4">Strength</td>
                            <td class="px-6 py-4">Pilates</td>
                            <td class="px-6 py-4">Boxing</td>
                            <td class="px-6 py-4">Zumba</td>
                            <td class="px-6 py-4">Pilates</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 font-semibold">09:00</td>
                            <td class="px-6 py-4">CrossFit</td>
                            <td class="px-6 py-4">Yoga</td>
                            <td class="px-6 py-4">HIIT</td>
                            <td class="px-6 py-4">Spinning</td>
                            <td class="px-6 py-4">Muay Thai</td>
                            <td class="px-6 py-4">Strength</td>
                            <td class="px-6 py-4">CrossFit</td>
                        </tr>
                        <tr class="bg-gray-50">
                            <td class="px-6 py-4 font-semibold">17:00</td>
                            <td class="px-6 py-4">Boxing</td>
                            <td class="px-6 py-4">Strength</td>
                            <td class="px-6 py-4">Yoga</td>
                            <td class="px-6 py-4">CrossFit</td>
                            <td class="px-6 py-4">Pilates</td>
                            <td class="px-6 py-4">Muay Thai</td>
                            <td class="px-6 py-4">-</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 font-semibold">18:30</td>
                            <td class="px-6 py-4">Zumba</td>
                            <td class="px-6 py-4">HIIT</td>
                            <td class="px-6 py-4">Spinning</td>
                            <td class="px-6 py-4">Boxing</td>
                            <td class="px-6 py-4">Yoga</td>
                            <td class="px-6 py-4">-</td>
                            <td class="px-6 py-4">-</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-primary to-secondary text-white">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold mb-6">Ready to Try Our Classes?</h2>
            <p class="text-xl mb-8 text-gray-200">
                Book your first class today and experience the Master Gym difference. 
                Our expert instructors are ready to guide you on your fitness journey.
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