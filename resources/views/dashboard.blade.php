@extends('layouts.app')

@section('title', 'Dashboard - Master Gym')

@section('content')
    <!-- Dashboard Header -->
    <section class="bg-gradient-to-r from-primary to-secondary text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Welcome back, John!</h1>
                    <p class="text-gray-200 mt-2">Here's your fitness dashboard</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-200">Membership Status</p>
                    <p class="text-lg font-semibold">Premium Member</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Dashboard Content -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Quick Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <div class="flex items-center">
                                <div class="bg-blue-100 p-3 rounded-lg mr-4">
                                    <i class='bx bx-calendar text-blue-600 text-xl'></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">This Week</p>
                                    <p class="text-2xl font-bold text-gray-900">4</p>
                                    <p class="text-sm text-green-600">Workouts</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <div class="flex items-center">
                                <div class="bg-green-100 p-3 rounded-lg mr-4">
                                    <i class='bx bx-time text-green-600 text-xl'></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Total Time</p>
                                    <p class="text-2xl font-bold text-gray-900">6.5h</p>
                                    <p class="text-sm text-green-600">This Month</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <div class="flex items-center">
                                <div class="bg-purple-100 p-3 rounded-lg mr-4">
                                    <i class='bx bx-trophy text-purple-600 text-xl'></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Streak</p>
                                    <p class="text-2xl font-bold text-gray-900">12</p>
                                    <p class="text-sm text-green-600">Days</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Today's Schedule -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-bold text-gray-900">Today's Schedule</h2>
                            <a href="{{ route('activities') }}" class="text-primary hover:text-blue-700 text-sm font-medium">View All</a>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="bg-blue-600 text-white p-2 rounded-lg mr-4">
                                        <i class='bx bx-yoga'></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">Yoga Class</h3>
                                        <p class="text-sm text-gray-600">with Sarah Johnson</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">06:00 AM</p>
                                    <p class="text-sm text-gray-600">60 min</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="bg-gray-600 text-white p-2 rounded-lg mr-4">
                                        <i class='bx bx-dumbbell'></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">Strength Training</h3>
                                        <p class="text-sm text-gray-600">Personal Session</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">05:00 PM</p>
                                    <p class="text-sm text-gray-600">60 min</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activities -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Recent Activities</h2>
                        
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    <div class="bg-red-100 p-2 rounded-lg mr-4">
                                        <i class='bx bx-music text-red-600'></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">Zumba Class</h3>
                                        <p class="text-sm text-gray-600">Yesterday at 06:00 PM</p>
                                    </div>
                                </div>
                                <span class="text-sm text-green-600 font-medium">Completed</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    <div class="bg-purple-100 p-2 rounded-lg mr-4">
                                        <i class='bx bx-fist text-purple-600'></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">Muay Thai Training</h3>
                                        <p class="text-sm text-gray-600">2 days ago at 07:30 AM</p>
                                    </div>
                                </div>
                                <span class="text-sm text-green-600 font-medium">Completed</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    <div class="bg-teal-100 p-2 rounded-lg mr-4">
                                        <i class='bx bx-timer text-teal-600'></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">HIIT Workout</h3>
                                        <p class="text-sm text-gray-600">3 days ago at 06:00 AM</p>
                                    </div>
                                </div>
                                <span class="text-sm text-green-600 font-medium">Completed</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-8">
                    <!-- Membership Info -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Membership Details</h2>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Plan:</span>
                                <span class="font-semibold">Premium</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status:</span>
                                <span class="text-green-600 font-semibold">Active</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Next Payment:</span>
                                <span class="font-semibold">Dec 15, 2024</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Amount:</span>
                                <span class="font-semibold">$59.00</span>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <h3 class="font-semibold text-gray-900 mb-2">Your Benefits:</h3>
                            <ul class="space-y-2 text-sm text-gray-600">
                                <li class="flex items-center">
                                    <i class='bx bx-check text-green-500 mr-2'></i>
                                    Unlimited group classes
                                </li>
                                <li class="flex items-center">
                                    <i class='bx bx-check text-green-500 mr-2'></i>
                                    2 Personal training sessions/month
                                </li>
                                <li class="flex items-center">
                                    <i class='bx bx-check text-green-500 mr-2'></i>
                                    Access to swimming pool
                                </li>
                                <li class="flex items-center">
                                    <i class='bx bx-check text-green-500 mr-2'></i>
                                    Sauna & steam room
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h2>
                        
                        <div class="space-y-3">
                            <button class="w-full bg-primary hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center">
                                <i class='bx bx-calendar-plus mr-2'></i>
                                Book a Class
                            </button>
                            <button class="w-full bg-secondary hover:bg-red-700 text-white font-medium py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center">
                                <i class='bx bx-user-check mr-2'></i>
                                Book Trainer
                            </button>
                            <button class="w-full bg-accent hover:bg-yellow-600 text-black font-medium py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center">
                                <i class='bx bx-time mr-2'></i>
                                View Schedule
                            </button>
                            <button class="w-full border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center">
                                <i class='bx bx-cog mr-2'></i>
                                Account Settings
                            </button>
                        </div>
                    </div>

                    <!-- Progress Chart -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">This Month's Progress</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-600">Workout Goal</span>
                                    <span class="text-gray-900">16/20</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-primary h-2 rounded-full" style="width: 80%"></div>
                                </div>
                            </div>
                            
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-600">Hours Goal</span>
                                    <span class="text-gray-900">6.5/8h</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: 81%"></div>
                                </div>
                            </div>
                            
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-600">Classes Goal</span>
                                    <span class="text-gray-900">8/10</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-purple-500 h-2 rounded-full" style="width: 80%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upcoming Events -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Upcoming Events</h2>
                        
                        <div class="space-y-4">
                            <div class="p-4 bg-blue-50 rounded-lg">
                                <h3 class="font-semibold text-gray-900">Fitness Challenge</h3>
                                <p class="text-sm text-gray-600">Dec 10, 2024</p>
                                <p class="text-sm text-blue-600">Join our monthly challenge!</p>
                            </div>
                            
                            <div class="p-4 bg-green-50 rounded-lg">
                                <h3 class="font-semibold text-gray-900">Nutrition Workshop</h3>
                                <p class="text-sm text-gray-600">Dec 15, 2024</p>
                                <p class="text-sm text-green-600">Learn about healthy eating</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection 