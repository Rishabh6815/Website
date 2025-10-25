@extends('layouts.real-estate')

@section('content')
    <!-- Hero Section -->
    <section class="hero-bg min-h-screen flex items-center justify-center text-white relative">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-6xl font-bold font-playfair mb-6">Discover Your Dream Property</h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">Luxury properties in the world's most desirable locations. Experience unparalleled living with our exclusive real estate portfolio.</p>
            
            <!-- Search Bar -->
            <div class="bg-white rounded-lg shadow-xl p-4 max-w-4xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="relative">
                        <select class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                            <option value="">Location</option>
                            <option value="dubai">Dubai</option>
                            <option value="london">London</option>
                            <option value="new-york">New York</option>
                            <option value="paris">Paris</option>
                        </select>
                    </div>
                    <div class="relative">
                        <select class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                            <option value="">Property Type</option>
                            <option value="apartment">Apartment</option>
                            <option value="villa">Villa</option>
                            <option value="penthouse">Penthouse</option>
                            <option value="townhouse">Townhouse</option>
                        </select>
                    </div>
                    <div class="relative">
                        <select class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                            <option value="">Price Range</option>
                            <option value="0-500000">$0 - $500,000</option>
                            <option value="500000-1000000">$500,000 - $1,000,000</option>
                            <option value="1000000-5000000">$1M - $5M</option>
                            <option value="5000000">$5M+</option>
                        </select>
                    </div>
                    <button class="bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 px-6 rounded-md transition duration-300">
                        Search
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Scroll Down Indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2">
            <a href="#properties" class="text-white hover:text-amber-400 transition duration-300">
                <span class="block text-sm mb-2">Scroll Down</span>
                <i class="fas fa-chevron-down animate-bounce"></i>
            </a>
        </div>
    </section>

    <!-- Featured Properties -->
    <section id="properties" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold font-playfair mb-4">Featured Properties</h2>
                <div class="w-20 h-1 bg-amber-500 mx-auto"></div>
                <p class="mt-4 text-gray-600 max-w-2xl mx-auto">Discover our exclusive selection of premium properties in the most sought-after locations.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Property Card 1 -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg transition-transform duration-300 hover:shadow-xl hover:-translate-y-2">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                             alt="Luxury Villa" 
                             class="w-full h-64 object-cover transition-transform duration-500 hover:scale-105">
                        <div class="absolute top-4 right-4">
                            <span class="bg-amber-500 text-white text-xs font-semibold px-3 py-1 rounded-full">FOR SALE</span>
                        </div>
                        <div class="property-overlay absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-6 opacity-0">
                            <div class="text-white">
                                <h4 class="text-xl font-semibold mb-2">Luxury Villa</h4>
                                <p class="text-sm opacity-90">Palm Jumeirah, Dubai</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-semibold">Palm Jumeirah Villa</h3>
                            <p class="text-amber-600 font-bold">$4,200,000</p>
                        </div>
                        <p class="text-gray-600 mb-4">Luxury 5-bedroom villa with private beach access and stunning sea views.</p>
                        <div class="flex items-center text-sm text-gray-500 space-x-4">
                            <span><i class="fas fa-bed mr-1"></i> 5 Beds</span>
                            <span><i class="fas fa-bath mr-1"></i> 6 Baths</span>
                            <span><i class="fas fa-ruler-combined mr-1"></i> 5,200 sqft</span>
                        </div>
                    </div>
                </div>

                <!-- Property Card 2 -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg transition-transform duration-300 hover:shadow-xl hover:-translate-y-2">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                             alt="Modern Apartment" 
                             class="w-full h-64 object-cover transition-transform duration-500 hover:scale-105">
                        <div class="absolute top-4 right-4">
                            <span class="bg-green-500 text-white text-xs font-semibold px-3 py-1 rounded-full">FOR RENT</span>
                        </div>
                        <div class="property-overlay absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-6 opacity-0">
                            <div class="text-white">
                                <h4 class="text-xl font-semibold mb-2">Modern Apartment</h4>
                                <p class="text-sm opacity-90">Downtown, Dubai</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-semibold">Downtown Penthouse</h3>
                            <p class="text-amber-600 font-bold">$8,500/mo</p>
                        </div>
                        <p class="text-gray-600 mb-4">Luxurious 3-bedroom penthouse with breathtaking city and fountain views.</p>
                        <div class="flex items-center text-sm text-gray-500 space-x-4">
                            <span><i class="fas fa-bed mr-1"></i> 3 Beds</span>
                            <span><i class="fas fa-bath mr-1"></i> 3.5 Baths</span>
                            <span><i class="fas fa-ruler-combined mr-1"></i> 2,800 sqft</span>
                        </div>
                    </div>
                </div>

                <!-- Property Card 3 -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg transition-transform duration-300 hover:shadow-xl hover:-translate-y-2">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                             alt="Luxury Mansion" 
                             class="w-full h-64 object-cover transition-transform duration-500 hover:scale-105">
                        <div class="absolute top-4 right-4">
                            <span class="bg-amber-500 text-white text-xs font-semibold px-3 py-1 rounded-full">FOR SALE</span>
                        </div>
                        <div class="property-overlay absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-6 opacity-0">
                            <div class="text-white">
                                <h4 class="text-xl font-semibold mb-2">Luxury Mansion</h4>
                                <p class="text-sm opacity-90">Emirates Hills, Dubai</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-semibold">Emirates Hills Mansion</h3>
                            <p class="text-amber-600 font-bold">$12,500,000</p>
                        </div>
                        <p class="text-gray-600 mb-4">Stunning 7-bedroom mansion with private pool, spa, and golf course access.</p>
                        <div class="flex items-center text-sm text-gray-500 space-x-4">
                            <span><i class="fas fa-bed mr-1"></i> 7 Beds</span>
                            <span><i class="fas fa-bath mr-1"></i> 8 Baths</span>
                            <span><i class="fas fa-ruler-combined mr-1"></i> 12,500 sqft</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="#" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-amber-600 hover:bg-amber-700 transition duration-300">
                    View All Properties
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Developments Section -->
    <section id="developments" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold font-playfair mb-4">Our Developments</h2>
                <div class="w-20 h-1 bg-amber-500 mx-auto"></div>
                <p class="mt-4 text-gray-600 max-w-2xl mx-auto">Explore our prestigious portfolio of landmark developments that redefine luxury living.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="relative group overflow-hidden rounded-lg shadow-lg">
                    <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2071&q=80" 
                         alt="Palm Jumeirah Development" 
                         class="w-full h-96 object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-8">
                        <div class="text-white">
                            <h3 class="text-2xl font-bold mb-2">Palm Jumeirah Residences</h3>
                            <p class="mb-4">Exclusive waterfront living on the iconic Palm Jumeirah</p>
                            <a href="#" class="inline-flex items-center text-amber-300 hover:text-white font-medium">
                                Discover More
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="relative group overflow-hidden rounded-lg shadow-lg">
                    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2053&q=80" 
                         alt="Downtown Skyscrapers" 
                         class="w-full h-96 object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-8">
                        <div class="text-white">
                            <h3 class="text-2xl font-bold mb-2">Downtown Towers</h3>
                            <p class="mb-4">Iconic high-rise living in the heart of the city</p>
                            <a href="#" class="inline-flex items-center text-amber-300 hover:text-white font-medium">
                                Discover More
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold font-playfair mb-6">About LUXE ESTATE</h2>
                    <div class="w-20 h-1 bg-amber-500 mb-6"></div>
                    <p class="text-gray-600 mb-6">With over 15 years of excellence in the real estate industry, LUXE ESTATE has established itself as a premier developer of luxury properties in the most prestigious locations worldwide. Our commitment to quality, innovation, and customer satisfaction has made us a trusted name in luxury real estate.</p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <div class="flex items-center justify-center h-6 w-6 rounded-full bg-amber-100 text-amber-600">
                                    <i class="fas fa-check text-xs"></i>
                                </div>
                            </div>
                            <p class="ml-3 text-gray-700">Over 50+ luxury developments completed worldwide</p>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <div class="flex items-center justify-center h-6 w-6 rounded-full bg-amber-100 text-amber-600">
                                    <i class="fas fa-check text-xs"></i>
                                </div>
                            </div>
                            <p class="ml-3 text-gray-700">Award-winning architectural designs</p>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <div class="flex items-center justify-center h-6 w-6 rounded-full bg-amber-100 text-amber-600">
                                    <i class="fas fa-check text-xs"></i>
                                </div>
                            </div>
                            <p class="ml-3 text-gray-700">Premium locations with high investment potential</p>
                        </div>
                    </div>
                    
                    <a href="#" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-amber-600 hover:bg-amber-700 transition duration-300">
                        Learn More About Us
                    </a>
                </div>
                
                <div class="relative">
                    <div class="relative z-10 rounded-lg overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1600585154526-990dced4cf0c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                             alt="Luxury Property Development" 
                             class="w-full h-auto rounded-lg">
                    </div>
                    <div class="absolute -bottom-6 -right-6 w-1/2 h-1/2 bg-amber-500 rounded-lg -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold font-playfair mb-4">What Our Clients Say</h2>
                <div class="w-20 h-1 bg-amber-500 mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-gray-50 p-8 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="text-amber-500">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"The entire experience of purchasing our dream home with LUXE ESTATE was exceptional. Their attention to detail and customer service is unmatched in the industry."</p>
                    <div class="flex items-center">
                        <img class="h-12 w-12 rounded-full object-cover" src="https://randomuser.me/api/portraits/women/32.jpg" alt="Sarah Johnson">
                        <div class="ml-4">
                            <h4 class="font-semibold">Sarah Johnson</h4>
                            <p class="text-sm text-gray-500">Homeowner, Dubai</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-gray-50 p-8 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="text-amber-500">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"As an international investor, I was impressed by LUXE ESTATE's market knowledge and professional approach. They helped me find the perfect investment property with great returns."</p>
                    <div class="flex items-center">
                        <img class="h-12 w-12 rounded-full object-cover" src="https://randomuser.me/api/portraits/men/54.jpg" alt="Michael Chen">
                        <div class="ml-4">
                            <h4 class="font-semibold">Michael Chen</h4>
                            <p class="text-sm text-gray-500">Investor, Singapore</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-gray-50 p-8 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="text-amber-500">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"The quality of construction and finishing in our new apartment exceeded our expectations. LUXE ESTATE delivered exactly what they promised, on time and within budget."</p>
                    <div class="flex items-center">
                        <img class="h-12 w-12 rounded-full object-cover" src="https://randomuser.me/api/portraits/women/68.jpg" alt="Emma Wilson">
                        <div class="ml-4">
                            <h4 class="font-semibold">Emma Wilson</h4>
                            <p class="text-sm text-gray-500">Homeowner, London</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold font-playfair mb-4">Get In Touch</h2>
                <div class="w-20 h-1 bg-amber-500 mx-auto"></div>
                <p class="mt-4 text-gray-600 max-w-2xl mx-auto">Have questions about our properties or developments? Our team is here to help you find your dream home or investment opportunity.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-2xl font-bold mb-6">Contact Information</h3>
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-600">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold">Our Office</h4>
                                <p class="text-gray-600">123 Luxury Avenue, Downtown<br>Dubai, United Arab Emirates</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-600">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold">Phone</h4>
                                <p class="text-gray-600">+971 4 123 4567<br>+971 50 123 4567</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-600">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold">Email</h4>
                                <p class="text-gray-600">info@luxeestate.com<br>sales@luxeestate.com</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-600">
                                <i class="far fa-clock"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold">Working Hours</h4>
                                <p class="text-gray-600">Monday - Friday: 9:00 AM - 7:00 PM<br>Saturday: 10:00 AM - 5:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-lg shadow-md">
                    <h3 class="text-2xl font-bold mb-6">Send Us a Message</h3>
                    <form>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="first-name" class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                                <input type="text" id="first-name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="last-name" class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                                <input type="text" id="last-name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input type="email" id="email" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        </div>
                        <div class="mt-4">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                            <input type="tel" id="phone" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        </div>
                        <div class="mt-4">
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Your Message</label>
                            <textarea id="message" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-amber-500 focus:border-transparent"></textarea>
                        </div>
                        <div class="mt-6">
                            <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 px-6 rounded-md transition duration-300">
                                Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="bg-amber-600 text-white py-16">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold font-playfair mb-6">Ready to Find Your Dream Property?</h2>
            <p class="text-xl mb-8 max-w-3xl mx-auto">Contact our expert advisors today and take the first step towards owning your dream home or investment property.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#contact" class="bg-white text-amber-600 hover:bg-gray-100 font-bold py-3 px-8 rounded-md transition duration-300">
                    Contact Us
                </a>
                <a href="tel:+97141234567" class="border-2 border-white hover:bg-white hover:text-amber-600 font-bold py-3 px-8 rounded-md transition duration-300">
                    +971 4 123 4567
                </a>
            </div>
        </div>
    </section>
@endsection
