@extends('layouts.app')

@section('title', 'Contact Us - Master Gym')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-primary to-secondary text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold mb-6">Contact Us</h1>
            <p class="text-xl text-gray-200">Get in touch with us for any questions about our services or to schedule a visit</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-3xl font-bold mb-6">Send us a Message</h2>
                    
                    <form x-data="{ 
                        name: '', 
                        email: '', 
                        phone: '', 
                        subject: '', 
                        message: '',
                        loading: false,
                        success: false,
                        submitForm() {
                            this.loading = true;
                            // Simulate form submission
                            setTimeout(() => {
                                this.loading = false;
                                this.success = true;
                                this.name = '';
                                this.email = '';
                                this.phone = '';
                                this.subject = '';
                                this.message = '';
                            }, 2000);
                        }
                    }" @submit.prevent="submitForm()">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    x-model="name"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                    placeholder="Your full name"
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
                                    placeholder="your@email.com"
                                >
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    x-model="phone"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                    placeholder="+1 (234) 567-8900"
                                >
                            </div>
                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                                <select 
                                    id="subject" 
                                    x-model="subject"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                >
                                    <option value="">Select a subject</option>
                                    <option value="membership">Membership Inquiry</option>
                                    <option value="training">Personal Training</option>
                                    <option value="classes">Group Classes</option>
                                    <option value="schedule">Schedule Information</option>
                                    <option value="general">General Question</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                            <textarea 
                                id="message" 
                                x-model="message"
                                required
                                rows="6"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                placeholder="Tell us how we can help you..."
                            ></textarea>
                        </div>
                        
                        <div x-show="success" x-transition class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                            <i class='bx bx-check-circle mr-2'></i>
                            Thank you! Your message has been sent successfully. We'll get back to you soon.
                        </div>
                        
                        <button 
                            type="submit" 
                            x-show="!success"
                            :disabled="loading"
                            class="w-full bg-primary hover:bg-blue-700 disabled:bg-gray-400 text-white font-bold py-4 px-6 rounded-lg transition duration-300"
                        >
                            <span x-show="!loading">
                                <i class='bx bx-send mr-2'></i>
                                Send Message
                            </span>
                            <span x-show="loading">
                                <i class='bx bx-loader-alt bx-spin mr-2'></i>
                                Sending...
                            </span>
                        </button>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="space-y-8">
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h2 class="text-3xl font-bold mb-6">Get in Touch</h2>
                        
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="bg-primary text-white p-3 rounded-lg mr-4">
                                    <i class='bx bx-map text-xl'></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold mb-2">Visit Us</h3>
                                    <p class="text-gray-600">123 Fitness Street<br>Gym City, GC 12345<br>United States</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-secondary text-white p-3 rounded-lg mr-4">
                                    <i class='bx bx-phone text-xl'></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold mb-2">Call Us</h3>
                                    <p class="text-gray-600">+1 (234) 567-8900<br>+1 (234) 567-8901</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-accent text-black p-3 rounded-lg mr-4">
                                    <i class='bx bx-envelope text-xl'></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold mb-2">Email Us</h3>
                                    <p class="text-gray-600">info@mastergym.com<br>support@mastergym.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-green-600 text-white p-3 rounded-lg mr-4">
                                    <i class='bx bx-time text-xl'></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold mb-2">Opening Hours</h3>
                                    <p class="text-gray-600">
                                        Monday - Friday: 5:00 AM - 11:00 PM<br>
                                        Saturday: 6:00 AM - 10:00 PM<br>
                                        Sunday: 7:00 AM - 9:00 PM
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h3 class="text-2xl font-bold mb-6">Follow Us</h3>
                        <div class="flex space-x-4">
                            <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-lg transition duration-300">
                                <i class='bx bxl-facebook text-xl'></i>
                            </a>
                            <a href="#" class="bg-pink-600 hover:bg-pink-700 text-white p-3 rounded-lg transition duration-300">
                                <i class='bx bxl-instagram text-xl'></i>
                            </a>
                            <a href="#" class="bg-blue-400 hover:bg-blue-500 text-white p-3 rounded-lg transition duration-300">
                                <i class='bx bxl-twitter text-xl'></i>
                            </a>
                            <a href="#" class="bg-red-600 hover:bg-red-700 text-white p-3 rounded-lg transition duration-300">
                                <i class='bx bxl-youtube text-xl'></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Find Us</h2>
                <p class="text-xl text-gray-600">Visit our state-of-the-art facility</p>
            </div>
            
            <div class="bg-gray-200 rounded-lg h-96 flex items-center justify-center">
                <div class="text-center">
                    <i class='bx bx-map text-6xl text-gray-400 mb-4'></i>
                    <p class="text-gray-600 text-lg">Interactive Map Coming Soon</p>
                    <p class="text-gray-500">123 Fitness Street, Gym City, GC 12345</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
                <p class="text-xl text-gray-600">Find answers to common questions about Master Gym</p>
            </div>
            
            <div class="space-y-6">
                <div x-data="{ open: false }" class="bg-white rounded-lg shadow-md">
                    <button @click="open = !open" class="w-full px-6 py-4 text-left flex justify-between items-center">
                        <span class="font-semibold">What are your operating hours?</span>
                        <i class='bx bx-chevron-down' :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="px-6 pb-4">
                        <p class="text-gray-600">We're open Monday-Friday from 5:00 AM to 11:00 PM, Saturday from 6:00 AM to 10:00 PM, and Sunday from 7:00 AM to 9:00 PM. Elite members have 24/7 access.</p>
                    </div>
                </div>
                
                <div x-data="{ open: false }" class="bg-white rounded-lg shadow-md">
                    <button @click="open = !open" class="w-full px-6 py-4 text-left flex justify-between items-center">
                        <span class="font-semibold">Do you offer free trial sessions?</span>
                        <i class='bx bx-chevron-down' :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="px-6 pb-4">
                        <p class="text-gray-600">Yes! We offer a free 3-day trial for new members. You can try our facilities and classes before committing to a membership.</p>
                    </div>
                </div>
                
                <div x-data="{ open: false }" class="bg-white rounded-lg shadow-md">
                    <button @click="open = !open" class="w-full px-6 py-4 text-left flex justify-between items-center">
                        <span class="font-semibold">How do I book a personal training session?</span>
                        <i class='bx bx-chevron-down' :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="px-6 pb-4">
                        <p class="text-gray-600">You can book personal training sessions through our website, by calling us, or by speaking with our front desk staff. We recommend booking at least 24 hours in advance.</p>
                    </div>
                </div>
                
                <div x-data="{ open: false }" class="bg-white rounded-lg shadow-md">
                    <button @click="open = !open" class="w-full px-6 py-4 text-left flex justify-between items-center">
                        <span class="font-semibold">What should I bring for my first visit?</span>
                        <i class='bx bx-chevron-down' :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="px-6 pb-4">
                        <p class="text-gray-600">Bring comfortable workout clothes, athletic shoes, a water bottle, and a towel. We provide lockers and showers, so you may also want to bring toiletries and a change of clothes.</p>
                    </div>
                </div>
                
                <div x-data="{ open: false }" class="bg-white rounded-lg shadow-md">
                    <button @click="open = !open" class="w-full px-6 py-4 text-left flex justify-between items-center">
                        <span class="font-semibold">Can I cancel my membership anytime?</span>
                        <i class='bx bx-chevron-down' :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="px-6 pb-4">
                        <p class="text-gray-600">Yes, you can cancel your membership at any time with 30 days written notice. There are no cancellation fees or penalties.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection 