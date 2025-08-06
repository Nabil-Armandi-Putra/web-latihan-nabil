@extends('layouts.app')

@section('title', 'Our Trainers - Master Gym')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-primary to-secondary text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold mb-6">Meet Our Expert Trainers</h1>
            <p class="text-xl text-gray-200">Learn from certified professionals who are passionate about helping you achieve your fitness goals</p>
        </div>
    </section>

    <!-- Trainers Grid -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Trainer 1 - Yoga & Pilates -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="relative">
                        <div class="bg-gradient-to-br from-blue-400 to-blue-600 h-48 flex items-center justify-center">
                            <i class='bx bx-user-circle text-8xl text-white'></i>
                        </div>
                        <div class="absolute top-4 right-4 bg-accent text-black px-3 py-1 rounded-full text-sm font-bold">
                            Expert
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2">Sarah Johnson</h3>
                        <p class="text-gray-600 mb-4">Yoga & Pilates Specialist</p>
                        <p class="text-gray-600 mb-4">Certified yoga instructor with 8+ years of experience. Specializes in Vinyasa, Hatha, and Power Yoga.</p>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold mb-2">Specializations:</h4>
                            <div class="flex flex-wrap gap-2">
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Yoga</span>
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Pilates</span>
                                <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">Meditation</span>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold mb-2">Certifications:</h4>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li>• RYT-500 Yoga Alliance</li>
                                <li>• Pilates Mat & Reformer</li>
                                <li>• Mindfulness Meditation</li>
                            </ul>
                        </div>
                        
                        <div class="flex justify-between items-center mb-4">
                            <div class="flex items-center">
                                <i class='bx bx-star text-yellow-400'></i>
                                <span class="ml-1 text-sm">4.9 (127 reviews)</span>
                            </div>
                            <span class="text-2xl font-bold text-primary">$60/hr</span>
                        </div>
                        
                        <button class="w-full bg-primary hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Session
                        </button>
                    </div>
                </div>

                <!-- Trainer 2 - Boxing & Muay Thai -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="relative">
                        <div class="bg-gradient-to-br from-red-400 to-red-600 h-48 flex items-center justify-center">
                            <i class='bx bx-user-circle text-8xl text-white'></i>
                        </div>
                        <div class="absolute top-4 right-4 bg-accent text-black px-3 py-1 rounded-full text-sm font-bold">
                            Pro
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2">Mike Rodriguez</h3>
                        <p class="text-gray-600 mb-4">Combat Sports Trainer</p>
                        <p class="text-gray-600 mb-4">Former professional boxer with 15+ years of training experience. Expert in boxing and Muay Thai techniques.</p>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold mb-2">Specializations:</h4>
                            <div class="flex flex-wrap gap-2">
                                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">Boxing</span>
                                <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">Muay Thai</span>
                                <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm">Self Defense</span>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold mb-2">Certifications:</h4>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li>• Professional Boxing License</li>
                                <li>• Muay Thai Instructor</li>
                                <li>• Strength & Conditioning</li>
                            </ul>
                        </div>
                        
                        <div class="flex justify-between items-center mb-4">
                            <div class="flex items-center">
                                <i class='bx bx-star text-yellow-400'></i>
                                <span class="ml-1 text-sm">4.8 (89 reviews)</span>
                            </div>
                            <span class="text-2xl font-bold text-primary">$75/hr</span>
                        </div>
                        
                        <button class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Session
                        </button>
                    </div>
                </div>

                <!-- Trainer 3 - CrossFit & HIIT -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="relative">
                        <div class="bg-gradient-to-br from-gray-600 to-gray-800 h-48 flex items-center justify-center">
                            <i class='bx bx-user-circle text-8xl text-white'></i>
                        </div>
                        <div class="absolute top-4 right-4 bg-accent text-black px-3 py-1 rounded-full text-sm font-bold">
                            Elite
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2">Alex Thompson</h3>
                        <p class="text-gray-600 mb-4">CrossFit & HIIT Specialist</p>
                        <p class="text-gray-600 mb-4">CrossFit Level 2 trainer with expertise in high-intensity functional training and strength development.</p>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold mb-2">Specializations:</h4>
                            <div class="flex flex-wrap gap-2">
                                <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm">CrossFit</span>
                                <span class="bg-teal-100 text-teal-800 px-3 py-1 rounded-full text-sm">HIIT</span>
                                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">Strength</span>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold mb-2">Certifications:</h4>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li>• CrossFit Level 2</li>
                                <li>• USA Weightlifting</li>
                                <li>• Nutrition Coach</li>
                            </ul>
                        </div>
                        
                        <div class="flex justify-between items-center mb-4">
                            <div class="flex items-center">
                                <i class='bx bx-star text-yellow-400'></i>
                                <span class="ml-1 text-sm">4.9 (156 reviews)</span>
                            </div>
                            <span class="text-2xl font-bold text-primary">$70/hr</span>
                        </div>
                        
                        <button class="w-full bg-gray-700 hover:bg-gray-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Session
                        </button>
                    </div>
                </div>

                <!-- Trainer 4 - Zumba & Dance -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="relative">
                        <div class="bg-gradient-to-br from-pink-400 to-pink-600 h-48 flex items-center justify-center">
                            <i class='bx bx-user-circle text-8xl text-white'></i>
                        </div>
                        <div class="absolute top-4 right-4 bg-accent text-black px-3 py-1 rounded-full text-sm font-bold">
                            Expert
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2">Maria Garcia</h3>
                        <p class="text-gray-600 mb-4">Dance Fitness Instructor</p>
                        <p class="text-gray-600 mb-4">Professional dancer turned fitness instructor. Creates energetic and fun dance fitness experiences.</p>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold mb-2">Specializations:</h4>
                            <div class="flex flex-wrap gap-2">
                                <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm">Zumba</span>
                                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">Dance Fitness</span>
                                <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">Cardio Dance</span>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold mb-2">Certifications:</h4>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li>• Zumba Fitness Instructor</li>
                                <li>• Latin Dance Specialist</li>
                                <li>• Group Fitness</li>
                            </ul>
                        </div>
                        
                        <div class="flex justify-between items-center mb-4">
                            <div class="flex items-center">
                                <i class='bx bx-star text-yellow-400'></i>
                                <span class="ml-1 text-sm">4.7 (94 reviews)</span>
                            </div>
                            <span class="text-2xl font-bold text-primary">$55/hr</span>
                        </div>
                        
                        <button class="w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Session
                        </button>
                    </div>
                </div>

                <!-- Trainer 5 - Strength & Bodybuilding -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="relative">
                        <div class="bg-gradient-to-br from-indigo-400 to-indigo-600 h-48 flex items-center justify-center">
                            <i class='bx bx-user-circle text-8xl text-white'></i>
                        </div>
                        <div class="absolute top-4 right-4 bg-accent text-black px-3 py-1 rounded-full text-sm font-bold">
                            Pro
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2">David Chen</h3>
                        <p class="text-gray-600 mb-4">Strength & Bodybuilding Coach</p>
                        <p class="text-gray-600 mb-4">Certified strength coach with expertise in bodybuilding, powerlifting, and functional strength training.</p>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold mb-2">Specializations:</h4>
                            <div class="flex flex-wrap gap-2">
                                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">Strength</span>
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Bodybuilding</span>
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Powerlifting</span>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold mb-2">Certifications:</h4>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li>• NSCA Certified Strength Coach</li>
                                <li>• ISSA Master Trainer</li>
                                <li>• Sports Nutrition</li>
                            </ul>
                        </div>
                        
                        <div class="flex justify-between items-center mb-4">
                            <div class="flex items-center">
                                <i class='bx bx-star text-yellow-400'></i>
                                <span class="ml-1 text-sm">4.8 (112 reviews)</span>
                            </div>
                            <span class="text-2xl font-bold text-primary">$65/hr</span>
                        </div>
                        
                        <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Session
                        </button>
                    </div>
                </div>

                <!-- Trainer 6 - Spinning & Cardio -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="relative">
                        <div class="bg-gradient-to-br from-cyan-400 to-cyan-600 h-48 flex items-center justify-center">
                            <i class='bx bx-user-circle text-8xl text-white'></i>
                        </div>
                        <div class="absolute top-4 right-4 bg-accent text-black px-3 py-1 rounded-full text-sm font-bold">
                            Expert
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2">Lisa Park</h3>
                        <p class="text-gray-600 mb-4">Cardio & Cycling Specialist</p>
                        <p class="text-gray-600 mb-4">Certified cycling instructor with passion for cardiovascular fitness and endurance training.</p>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold mb-2">Specializations:</h4>
                            <div class="flex flex-wrap gap-2">
                                <span class="bg-cyan-100 text-cyan-800 px-3 py-1 rounded-full text-sm">Spinning</span>
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Cardio</span>
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Endurance</span>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold mb-2">Certifications:</h4>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li>• Schwinn Cycling Instructor</li>
                                <li>• ACE Group Fitness</li>
                                <li>• Endurance Training</li>
                            </ul>
                        </div>
                        
                        <div class="flex justify-between items-center mb-4">
                            <div class="flex items-center">
                                <i class='bx bx-star text-yellow-400'></i>
                                <span class="ml-1 text-sm">4.6 (78 reviews)</span>
                            </div>
                            <span class="text-2xl font-bold text-primary">$50/hr</span>
                        </div>
                        
                        <button class="w-full bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Book Session
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Training Categories -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Training Categories</h2>
                <p class="text-xl text-gray-600">Find the perfect trainer for your specific fitness goals</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gradient-to-br from-blue-400 to-blue-600 p-6 rounded-lg text-white text-center">
                    <i class='bx bx-yoga text-4xl mb-4'></i>
                    <h3 class="text-xl font-bold mb-2">Mind & Body</h3>
                    <p class="text-blue-100 mb-4">Yoga, Pilates, Meditation</p>
                    <p class="text-2xl font-bold">3 Trainers</p>
                </div>
                
                <div class="bg-gradient-to-br from-red-400 to-red-600 p-6 rounded-lg text-white text-center">
                    <i class='bx bx-fist text-4xl mb-4'></i>
                    <h3 class="text-xl font-bold mb-2">Combat Sports</h3>
                    <p class="text-red-100 mb-4">Boxing, Muay Thai, Self Defense</p>
                    <p class="text-2xl font-bold">2 Trainers</p>
                </div>
                
                <div class="bg-gradient-to-br from-gray-600 to-gray-800 p-6 rounded-lg text-white text-center">
                    <i class='bx bx-dumbbell text-4xl mb-4'></i>
                    <h3 class="text-xl font-bold mb-2">Strength & Fitness</h3>
                    <p class="text-gray-200 mb-4">CrossFit, HIIT, Strength Training</p>
                    <p class="text-2xl font-bold">4 Trainers</p>
                </div>
                
                <div class="bg-gradient-to-br from-pink-400 to-pink-600 p-6 rounded-lg text-white text-center">
                    <i class='bx bx-music text-4xl mb-4'></i>
                    <h3 class="text-xl font-bold mb-2">Dance & Cardio</h3>
                    <p class="text-pink-100 mb-4">Zumba, Spinning, Dance Fitness</p>
                    <p class="text-2xl font-bold">2 Trainers</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-primary to-secondary text-white">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold mb-6">Ready to Train with Our Experts?</h2>
            <p class="text-xl mb-8 text-gray-200">
                Book a session with one of our certified trainers and take your fitness journey to the next level. 
                Personalized training plans tailored to your goals.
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