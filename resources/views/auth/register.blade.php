@extends('layouts.app')

@section('title', 'Register - Master Gym')

@section('content')
    <section class="min-h-screen bg-gradient-to-br from-primary to-secondary flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div class="bg-white rounded-lg shadow-xl p-8">
                <div class="text-center mb-8">
                    <div class="mx-auto h-16 w-16 bg-primary rounded-full flex items-center justify-center mb-4">
                        <i class='bx bx-dumbbell text-white text-3xl'></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Join Master Gym</h2>
                    <p class="mt-2 text-gray-600">Create your account and start your fitness journey</p>
                </div>

                <form x-data="{ 
                    name: '', 
                    email: '', 
                    phone: '', 
                    password: '', 
                    confirmPassword: '',
                    package: '',
                    loading: false,
                    success: false,
                    submitForm() {
                        if (this.password !== this.confirmPassword) {
                            alert('Passwords do not match!');
                            return;
                        }
                        this.loading = true;
                        // Simulate form submission
                        setTimeout(() => {
                            this.loading = false;
                            this.success = true;
                        }, 2000);
                    }
                }" @submit.prevent="submitForm()" class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input 
                            type="text" 
                            id="name" 
                            x-model="name"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                            placeholder="Enter your full name"
                        >
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                        <input 
                            type="email" 
                            id="email" 
                            x-model="email"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                            placeholder="Enter your email"
                        >
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                        <input 
                            type="tel" 
                            id="phone" 
                            x-model="phone"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                            placeholder="Enter your phone number"
                        >
                    </div>

                    <div>
                        <label for="package" class="block text-sm font-medium text-gray-700 mb-2">Select Package *</label>
                        <select 
                            id="package" 
                            x-model="package"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                        >
                            <option value="">Choose your package</option>
                            <option value="basic">Basic - $29/month</option>
                            <option value="premium">Premium - $59/month</option>
                            <option value="elite">Elite - $99/month</option>
                        </select>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                        <input 
                            type="password" 
                            id="password" 
                            x-model="password"
                            required
                            minlength="8"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                            placeholder="Create a password"
                        >
                        <p class="mt-1 text-sm text-gray-500">Must be at least 8 characters long</p>
                    </div>

                    <div>
                        <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password *</label>
                        <input 
                            type="password" 
                            id="confirmPassword" 
                            x-model="confirmPassword"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                            placeholder="Confirm your password"
                        >
                    </div>

                    <div class="flex items-center">
                        <input 
                            id="terms" 
                            type="checkbox" 
                            required
                            class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded"
                        >
                        <label for="terms" class="ml-2 block text-sm text-gray-700">
                            I agree to the 
                            <a href="#" class="text-primary hover:text-blue-700">Terms of Service</a> 
                            and 
                            <a href="#" class="text-primary hover:text-blue-700">Privacy Policy</a>
                        </label>
                    </div>

                    <div x-show="success" x-transition class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                        <i class='bx bx-check-circle mr-2'></i>
                        Registration successful! Welcome to Master Gym. You can now log in to your account.
                    </div>

                    <button 
                        type="submit" 
                        x-show="!success"
                        :disabled="loading"
                        class="w-full bg-primary hover:bg-blue-700 disabled:bg-gray-400 text-white font-bold py-4 px-6 rounded-lg transition duration-300"
                    >
                        <span x-show="!loading">
                            <i class='bx bx-user-plus mr-2'></i>
                            Create Account
                        </span>
                        <span x-show="loading">
                            <i class='bx bx-loader-alt bx-spin mr-2'></i>
                            Creating Account...
                        </span>
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="text-primary hover:text-blue-700 font-medium">Sign in here</a>
                    </p>
                </div>
            </div>

            <!-- Package Benefits -->
            <div class="bg-white rounded-lg shadow-xl p-6">
                <h3 class="text-lg font-semibold mb-4">Package Benefits</h3>
                <div class="space-y-3">
                    <div class="flex items-center">
                        <i class='bx bx-check text-green-500 mr-2'></i>
                        <span class="text-sm text-gray-600">Free 3-day trial</span>
                    </div>
                    <div class="flex items-center">
                        <i class='bx bx-check text-green-500 mr-2'></i>
                        <span class="text-sm text-gray-600">No setup fees</span>
                    </div>
                    <div class="flex items-center">
                        <i class='bx bx-check text-green-500 mr-2'></i>
                        <span class="text-sm text-gray-600">Cancel anytime</span>
                    </div>
                    <div class="flex items-center">
                        <i class='bx bx-check text-green-500 mr-2'></i>
                        <span class="text-sm text-gray-600">Access to all facilities</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection 