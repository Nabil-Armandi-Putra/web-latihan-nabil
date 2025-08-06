@extends('layouts.app')

@section('title', 'Login - Master Gym')

@section('content')
    <section class="min-h-screen bg-gradient-to-br from-primary to-secondary flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div class="bg-white rounded-lg shadow-xl p-8">
                <div class="text-center mb-8">
                    <div class="mx-auto h-16 w-16 bg-primary rounded-full flex items-center justify-center mb-4">
                        <i class='bx bx-dumbbell text-white text-3xl'></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Welcome Back</h2>
                    <p class="mt-2 text-gray-600">Sign in to your Master Gym account</p>
                </div>

                <form x-data="{ 
                    email: '', 
                    password: '', 
                    remember: false,
                    loading: false,
                    submitForm() {
                        this.loading = true;
                        // Simulate form submission
                        setTimeout(() => {
                            this.loading = false;
                            // Redirect to dashboard (simulated)
                            window.location.href = '{{ route("dashboard") }}';
                        }, 2000);
                    }
                }" @submit.prevent="submitForm()" class="space-y-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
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
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input 
                            type="password" 
                            id="password" 
                            x-model="password"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                            placeholder="Enter your password"
                        >
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input 
                                id="remember" 
                                type="checkbox" 
                                x-model="remember"
                                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded"
                            >
                            <label for="remember" class="ml-2 block text-sm text-gray-700">
                                Remember me
                            </label>
                        </div>
                        <a href="#" class="text-sm text-primary hover:text-blue-700">
                            Forgot password?
                        </a>
                    </div>

                    <button 
                        type="submit" 
                        :disabled="loading"
                        class="w-full bg-primary hover:bg-blue-700 disabled:bg-gray-400 text-white font-bold py-4 px-6 rounded-lg transition duration-300"
                    >
                        <span x-show="!loading">
                            <i class='bx bx-log-in mr-2'></i>
                            Sign In
                        </span>
                        <span x-show="loading">
                            <i class='bx bx-loader-alt bx-spin mr-2'></i>
                            Signing In...
                        </span>
                    </button>
                </form>

                <div class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-white text-gray-500">Or continue with</span>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <button class="w-full inline-flex justify-center py-3 px-4 border border-gray-300 rounded-lg shadow-sm bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <i class='bx bxl-google text-xl'></i>
                            <span class="ml-2">Google</span>
                        </button>
                        <button class="w-full inline-flex justify-center py-3 px-4 border border-gray-300 rounded-lg shadow-sm bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <i class='bx bxl-facebook text-xl'></i>
                            <span class="ml-2">Facebook</span>
                        </button>
                    </div>
                </div>

                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Don't have an account? 
                        <a href="{{ route('register') }}" class="text-primary hover:text-blue-700 font-medium">Sign up here</a>
                    </p>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="bg-white rounded-lg shadow-xl p-6">
                <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                <div class="space-y-3">
                    <a href="{{ route('packages') }}" class="flex items-center text-sm text-gray-600 hover:text-primary">
                        <i class='bx bx-package mr-2'></i>
                        View Membership Packages
                    </a>
                    <a href="{{ route('activities') }}" class="flex items-center text-sm text-gray-600 hover:text-primary">
                        <i class='bx bx-dumbbell mr-2'></i>
                        Browse Activities
                    </a>
                    <a href="{{ route('trainers') }}" class="flex items-center text-sm text-gray-600 hover:text-primary">
                        <i class='bx bx-user-check mr-2'></i>
                        Meet Our Trainers
                    </a>
                    <a href="{{ route('contact') }}" class="flex items-center text-sm text-gray-600 hover:text-primary">
                        <i class='bx bx-phone mr-2'></i>
                        Contact Support
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection 