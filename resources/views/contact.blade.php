@extends('layouts.app')

@section('title', 'Contact Us - Meraki Recording Studio')

@section('content')
    <!-- Contact Hero Section -->
    <section class="bg-black text-white py-16 md:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Contact Us</h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto">
                Get in touch with us for bookings, inquiries, or collaborations
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 md:gap-16">
                <!-- Contact Information -->
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-8" style="font-family: 'Playfair Display', serif;">Get In Touch</h2>
                    <div class="space-y-8">
                        <!-- Address -->
                        <div>
                            <h3 class="text-xl font-semibold mb-3 text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Address
                            </h3>
                            <p class="text-gray-700 text-base md:text-lg">B98 Basement, Sarvodaya Enclave, New Delhi - 110017</p>
                        </div>
                        
                        <!-- Phone -->
                        <div>
                            <h3 class="text-xl font-semibold mb-3 text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                Phone
                            </h3>
                            <p class="text-gray-700 text-base md:text-lg mb-1">
                                <a href="tel:+919554337440" class="hover:text-black transition-colors">+91 9554337440</a>
                            </p>
                            <p class="text-gray-700 text-base md:text-lg">
                                <a href="tel:+919451080021" class="hover:text-black transition-colors">+91 9451080021</a>
                            </p>
                        </div>
                        
                        <!-- Email -->
                        <div>
                            <h3 class="text-xl font-semibold mb-3 text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                Email
                            </h3>
                            <p class="text-gray-700 text-base md:text-lg">
                                <a href="mailto:merakistudios01@gmail.com" class="hover:text-black transition-colors">merakistudios01@gmail.com</a>
                            </p>
                        </div>
                        
                        <!-- Business Hours (Optional - can be added if needed) -->
                        <div class="pt-4">
                            <h3 class="text-xl font-semibold mb-3 text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Connect With Us
                            </h3>
                            <p class="text-gray-700 text-base">Feel free to reach out to us via phone or email for bookings and inquiries. We're here to help you create amazing music!</p>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-8" style="font-family: 'Playfair Display', serif;">Send Us a Message</h2>
                    <form id="contact-form" method="POST" action="{{ route('contact.submit') }}" class="space-y-6">
                        @csrf
                        @if ($errors->any())
                            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                                <ul class="list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div>
                            <label for="contact-name" class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
                            <input type="text" id="contact-name" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-black focus:border-black outline-none transition-colors">
                        </div>
                        
                        <div>
                            <label for="contact-email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                            <input type="email" id="contact-email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-black focus:border-black outline-none transition-colors">
                        </div>
                        
                        <div>
                            <label for="contact-phone" class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                            <input type="tel" id="contact-phone" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-black focus:border-black outline-none transition-colors">
                        </div>
                        
                        <div>
                            <label for="contact-subject" class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                            <input type="text" id="contact-subject" name="subject" value="{{ old('subject') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-black focus:border-black outline-none transition-colors">
                        </div>
                        
                        <div>
                            <label for="contact-message" class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                            <textarea id="contact-message" name="message" rows="6" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-black focus:border-black outline-none transition-colors resize-none">{{ old('message') }}</textarea>
                        </div>
                        
                        <div class="pt-2">
                            <button type="submit" class="w-full bg-black text-white px-6 py-3 rounded font-semibold hover:bg-gray-800 transition-colors text-base">
                                Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Map Section -->
    <section class="py-12 md:py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold mb-8 text-center" style="font-family: 'Playfair Display', serif;">Locate Us</h2>
            <div class="bg-gray-200 rounded-lg h-64 md:h-96 flex items-center justify-center">
                <p class="text-gray-500">Map placeholder - Add Google Maps or other map integration here</p>
            </div>
        </div>
    </section>

@endsection
