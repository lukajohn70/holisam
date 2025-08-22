<?php include 'data.php'; ?>

<section id="catering" class="py-16 lg:py-24 bg-gray-50">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-pink-100 border border-pink-200 text-gray-700 px-4 py-2 rounded-full mb-6">
                <i data-lucide="users" class="w-4 h-4 text-red-600"></i>
                <span class="text-sm font-medium">Event Catering</span>
            </div>
            <h2 class="text-3xl lg:text-4xl font-bold mb-4 text-gray-900">
                Professional <span class="text-red-600">Catering</span>
            </h2>
            <p class="text-lg text-gray-700 max-w-2xl mx-auto">
                Make your special occasions memorable with our professional catering services. 
                From intimate gatherings to large events, we deliver exceptional food and service.
            </p>
        </div>

        <!-- Catering Services -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            <!-- Wedding Catering -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden group hover:shadow-xl transition-all duration-300">
                <div class="relative h-48 bg-gradient-to-br from-pink-100 to-purple-100 flex items-center justify-center">
                    <i data-lucide="heart" class="w-16 h-16 text-pink-600 opacity-60"></i>
                    <div class="absolute top-4 right-4 bg-pink-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                        Premium
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Wedding Catering</h3>
                    <p class="text-gray-700 mb-4">Elegant wedding receptions with custom menus, professional service, and beautiful presentation.</p>
                    <ul class="text-sm text-gray-600 mb-4 space-y-1">
                        <li>• Custom menu planning</li>
                        <li>• Professional wait staff</li>
                        <li>• Beautiful table settings</li>
                        <li>• Wedding cake included</li>
                    </ul>
                    <button class="w-full bg-gradient-to-r from-pink-600 to-purple-600 text-white px-4 py-2 rounded-full font-medium transition-all duration-200 shadow-md hover:shadow-lg">
                        Get Quote
                    </button>
                </div>
            </div>

            <!-- Corporate Events -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden group hover:shadow-xl transition-all duration-300">
                <div class="relative h-48 bg-gradient-to-br from-blue-100 to-cyan-100 flex items-center justify-center">
                    <i data-lucide="briefcase" class="w-16 h-16 text-blue-600 opacity-60"></i>
                    <div class="absolute top-4 right-4 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                        Professional
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Corporate Events</h3>
                    <p class="text-gray-700 mb-4">Professional catering for business meetings, conferences, and corporate functions.</p>
                    <ul class="text-sm text-gray-600 mb-4 space-y-1">
                        <li>• Business lunch packages</li>
                        <li>• Conference catering</li>
                        <li>• Coffee & refreshments</li>
                        <li>• Dietary accommodations</li>
                    </ul>
                    <button class="w-full bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-4 py-2 rounded-full font-medium transition-all duration-200 shadow-md hover:shadow-lg">
                        Get Quote
                    </button>
                </div>
            </div>

            <!-- Private Parties -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden group hover:shadow-xl transition-all duration-300">
                <div class="relative h-48 bg-gradient-to-br from-green-100 to-emerald-100 flex items-center justify-center">
                    <i data-lucide="party-popper" class="w-16 h-16 text-green-600 opacity-60"></i>
                    <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                        Fun
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Private Parties</h3>
                    <p class="text-gray-700 mb-4">Birthday parties, anniversaries, and family celebrations with delicious food and great service.</p>
                    <ul class="text-sm text-gray-600 mb-4 space-y-1">
                        <li>• Birthday celebrations</li>
                        <li>• Anniversary parties</li>
                        <li>• Family gatherings</li>
                        <li>• Custom party themes</li>
                    </ul>
                    <button class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white px-4 py-2 rounded-full font-medium transition-all duration-200 shadow-md hover:shadow-lg">
                        Get Quote
                    </button>
                </div>
            </div>
        </div>

        <!-- Catering Packages -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-16">
            <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">Catering Packages</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Basic Package -->
                <div class="text-center border border-gray-200 rounded-lg p-6">
                    <h4 class="text-xl font-bold text-gray-900 mb-4">Basic Package</h4>
                    <p class="text-3xl font-bold text-red-600 mb-2">₦5,000</p>
                    <p class="text-gray-600 text-sm mb-6">per person</p>
                    <ul class="text-sm text-gray-700 mb-6 space-y-2">
                        <li>• 3-course meal</li>
                        <li>• Soft drinks</li>
                        <li>• Basic table setup</li>
                        <li>• 4-hour service</li>
                    </ul>
                    <button class="w-full bg-gray-600 text-white px-4 py-2 rounded-full font-medium">
                        Choose Package
                    </button>
                </div>

                <!-- Premium Package -->
                <div class="text-center border-2 border-red-600 rounded-lg p-6 relative">
                    <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 bg-red-600 text-white px-4 py-1 rounded-full text-sm font-medium">
                        Most Popular
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-4">Premium Package</h4>
                    <p class="text-3xl font-bold text-red-600 mb-2">₦8,000</p>
                    <p class="text-gray-600 text-sm mb-6">per person</p>
                    <ul class="text-sm text-gray-700 mb-6 space-y-2">
                        <li>• 4-course meal</li>
                        <li>• Alcoholic beverages</li>
                        <li>• Elegant table setup</li>
                        <li>• 6-hour service</li>
                        <li>• Professional wait staff</li>
                    </ul>
                    <button class="w-full bg-gradient-to-r from-red-600 to-pink-500 text-white px-4 py-2 rounded-full font-medium">
                        Choose Package
                    </button>
                </div>

                <!-- Luxury Package -->
                <div class="text-center border border-gray-200 rounded-lg p-6">
                    <h4 class="text-xl font-bold text-gray-900 mb-4">Luxury Package</h4>
                    <p class="text-3xl font-bold text-red-600 mb-2">₦12,000</p>
                    <p class="text-gray-600 text-sm mb-6">per person</p>
                    <ul class="text-sm text-gray-700 mb-6 space-y-2">
                        <li>• 5-course gourmet meal</li>
                        <li>• Premium beverages</li>
                        <li>• Luxury table setup</li>
                        <li>• 8-hour service</li>
                        <li>• Dedicated event coordinator</li>
                        <li>• Custom menu planning</li>
                    </ul>
                    <button class="w-full bg-gray-600 text-white px-4 py-2 rounded-full font-medium">
                        Choose Package
                    </button>
                </div>
            </div>
        </div>

        <!-- Why Choose Our Catering -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-16">
            <div>
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Why Choose Our Catering?</h3>
                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-lucide="check" class="w-4 h-4 text-red-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Fresh Ingredients</h4>
                            <p class="text-gray-600 text-sm">We use only the freshest, locally sourced ingredients for all our catering events.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-lucide="check" class="w-4 h-4 text-red-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Professional Service</h4>
                            <p class="text-gray-600 text-sm">Our experienced staff ensures your event runs smoothly from start to finish.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-lucide="check" class="w-4 h-4 text-red-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Custom Menus</h4>
                            <p class="text-gray-600 text-sm">We work with you to create the perfect menu for your special occasion.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-lucide="check" class="w-4 h-4 text-red-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Flexible Options</h4>
                            <p class="text-gray-600 text-sm">From intimate gatherings to large events, we cater to all sizes and budgets.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Request a Quote</h3>
                <form class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Event Type</label>
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            <option>Wedding</option>
                            <option>Corporate Event</option>
                            <option>Birthday Party</option>
                            <option>Anniversary</option>
                            <option>Other</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Number of Guests</label>
                        <input type="number" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="50">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Event Date</label>
                        <input type="date" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                        <textarea rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Tell us about your event..."></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-pink-500 text-white px-6 py-3 rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                        Get Free Quote
                    </button>
                </form>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center">
            <p class="text-gray-700 mb-6">Ready to make your event special? Contact us today!</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="index.php" class="bg-gradient-to-r from-red-600 to-pink-500 text-white px-8 py-4 text-lg rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                    Back to Home
                </a>
                <button class="bg-gradient-to-r from-gray-600 to-gray-700 text-white px-8 py-4 text-lg rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                    Start Planning Your Event
                </button>
            </div>
        </div>
    </div>
</section>
