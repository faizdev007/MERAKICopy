@extends('layouts.app')

@section('title', 'Thank You - Meraki Recording Studio')

@section('content')
    <!-- Thank You Hero Section -->
    <section class="bg-black text-white py-24 md:py-32">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="mb-8">
                <!-- Success Icon -->
                <div class="mx-auto w-20 h-20 md:w-24 md:h-24 bg-white rounded-full flex items-center justify-center mb-8">
                    <svg class="w-12 h-12 md:w-16 md:h-16 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">Thank You!</h1>
                <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
                    We've received your message and will get back to you as soon as possible.
                </p>
            </div>
        </div>
    </section>

    <!-- Thank You Content Section -->
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center space-y-8">
                <!-- Main Message -->
                <div class="max-w-2xl mx-auto">
                    <p class="text-lg md:text-xl text-gray-700 leading-relaxed mb-8">
                        Your email client should have opened with your message pre-filled. If it didn't, please send us an email directly at 
                        <a href="mailto:merakistudios01@gmail.com" class="text-black font-semibold hover:underline">merakistudios01@gmail.com</a>
                    </p>
                </div>

                <!-- What's Next -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-8 md:p-10 max-w-2xl mx-auto">
                    <h2 class="text-2xl md:text-3xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">What's Next?</h2>
                    <div class="space-y-4 text-left">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-6 h-6 bg-black rounded-full flex items-center justify-center mr-4 mt-1">
                                <span class="text-white text-sm font-bold">1</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Check Your Email</h3>
                                <p class="text-gray-700 text-sm md:text-base">We'll review your message and respond within 24-48 hours.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-6 h-6 bg-black rounded-full flex items-center justify-center mr-4 mt-1">
                                <span class="text-white text-sm font-bold">2</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Prepare Your Details</h3>
                                <p class="text-gray-700 text-sm md:text-base">Have your project details, preferred dates, and any questions ready for our discussion.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-6 h-6 bg-black rounded-full flex items-center justify-center mr-4 mt-1">
                                <span class="text-white text-sm font-bold">3</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">We'll Get In Touch</h3>
                                <p class="text-gray-700 text-sm md:text-base">Our team will contact you to confirm your booking or answer your inquiries.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="bg-white border border-gray-200 rounded-lg p-6 md:p-8 max-w-2xl mx-auto">
                    <h3 class="text-xl md:text-2xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">Need Immediate Assistance?</h3>
                    <div class="grid md:grid-cols-2 gap-6 text-left">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                Call Us
                            </h4>
                            <p class="text-gray-700 mb-1">
                                <a href="tel:+919554337440" class="hover:text-black transition-colors">+91 9554337440</a>
                            </p>
                            <p class="text-gray-700">
                                <a href="tel:+919451080021" class="hover:text-black transition-colors">+91 9451080021</a>
                            </p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                Email Us
                            </h4>
                            <p class="text-gray-700">
                                <a href="mailto:merakistudios01@gmail.com" class="hover:text-black transition-colors">merakistudios01@gmail.com</a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center pt-8">
                    <a href="/" class="inline-block bg-black text-white px-8 py-3 rounded font-semibold hover:bg-gray-800 transition-colors text-base">
                        Return to Home
                    </a>
                    <a href="/contact" class="inline-block bg-white text-black border-2 border-black px-8 py-3 rounded font-semibold hover:bg-gray-50 transition-colors text-base">
                        Contact Us Again
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Quote Section -->
    <section class="py-12 md:py-16 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-lg md:text-xl italic text-gray-600">
                "If music be the <strong>food of love,</strong> play on" - William Shakespeare
            </p>
        </div>
    </section>
@endsection
