<?php include 'data.php'; ?>

<section id="gallery" class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-pink-100 border border-pink-200 text-gray-700 px-4 py-2 rounded-full mb-6">
                <i data-lucide="image" class="w-4 h-4 text-red-600"></i>
                <span class="text-sm font-medium">Food Gallery</span>
            </div>
            <h2 class="text-3xl lg:text-4xl font-bold mb-4 text-gray-900">
                Our <span class="text-red-600">Gallery</span>
            </h2>
            <p class="text-lg text-gray-700 max-w-2xl mx-auto">
                Take a visual journey through our delicious dishes, beautiful restaurant, and memorable events. 
                Every photo tells a story of passion, quality, and community.
            </p>
        </div>

        <!-- Gallery Filter -->
        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <button class="px-6 py-2 bg-red-600 text-white rounded-full font-medium transition-all duration-200">
                All Photos
            </button>
            <button class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full font-medium hover:bg-red-600 hover:text-white transition-all duration-200">
                Food Dishes
            </button>
            <button class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full font-medium hover:bg-red-600 hover:text-white transition-all duration-200">
                Restaurant
            </button>
            <button class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full font-medium hover:bg-red-600 hover:text-white transition-all duration-200">
                Events
            </button>
            <button class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full font-medium hover:bg-red-600 hover:text-white transition-all duration-200">
                Team
            </button>
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-16">
            <!-- Food Dishes -->
            <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                <img src="https://images.unsplash.com/photo-1664993101841-036f189719b6?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxqb2xsb2YlMjByaWNlJTIwbmlnZXJpYW4lMjBmb29kfGVufDF8fHx8MTc1NTYzODg5M3ww&ixlib=rb-4.1.0&q=80&w=1080" 
                     alt="Jollof Rice" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                     onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent group-hover:from-black/80 group-hover:via-black/40 transition-all duration-300 flex items-end justify-center pb-4">
                    <div class="text-white text-center">
                        <h4 class="font-bold text-lg mb-1 drop-shadow-lg">Jollof Rice</h4>
                        <p class="text-sm drop-shadow-lg">Our signature dish</p>
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx3ZWRkaW5nJTIwY2FrZXxlbnwxfHx8MTc1NTcwMDMwMXww&ixlib=rb-4.1.0&q=80&w=1080" 
                     alt="Wedding Cake" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                     onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent group-hover:from-black/80 group-hover:via-black/40 transition-all duration-300 flex items-end justify-center pb-4">
                    <div class="text-white text-center">
                        <h4 class="font-bold text-lg mb-1 drop-shadow-lg">Wedding Cake</h4>
                        <p class="text-sm drop-shadow-lg">Custom celebration cake</p>
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                <img src="https://images.unsplash.com/photo-1546173159-315724a31696?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxmcnVpdCUyMGRyaW5rfGVufDF8fHx8MTc1NTcwMDMwMXww&ixlib=rb-4.1.0&q=80&w=1080" 
                     alt="Fresh Chapman" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                     onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent group-hover:from-black/80 group-hover:via-black/40 transition-all duration-300 flex items-end justify-center pb-4">
                    <div class="text-white text-center">
                        <h4 class="font-bold text-lg mb-1 drop-shadow-lg">Fresh Chapman</h4>
                        <p class="text-sm drop-shadow-lg">Refreshing signature drink</p>
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                <img src="https://images.unsplash.com/photo-1544025162-d76694265947?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxncmlsbGVkJTIwbWVhdHxlbnwxfHx8MTc1NTcwMDMwMXww&ixlib=rb-4.1.0&q=80&w=1080" 
                     alt="Suya" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                     onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent group-hover:from-black/80 group-hover:via-black/40 transition-all duration-300 flex items-end justify-center pb-4">
                    <div class="text-white text-center">
                        <h4 class="font-bold text-lg mb-1 drop-shadow-lg">Suya</h4>
                        <p class="text-sm drop-shadow-lg">Grilled spiced meat</p>
                    </div>
                </div>
            </div>

            <!-- Restaurant Ambiance -->
            <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyZXN0YXVyYW50JTIwaW50ZXJpb3J8ZW58MXx8fHwxNzU1NzAwMzAxfDA&ixlib=rb-4.1.0&q=80&w=1080" 
                     alt="Restaurant Interior" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                     onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent group-hover:from-black/80 group-hover:via-black/40 transition-all duration-300 flex items-end justify-center pb-4">
                    <div class="text-white text-center">
                        <h4 class="font-bold text-lg mb-1 drop-shadow-lg">Restaurant Interior</h4>
                        <p class="text-sm drop-shadow-lg">Warm & welcoming atmosphere</p>
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyZXN0YXVyYW50JTIwdGFibGV8ZW58MXx8fHwxNzU1NzAwMzAxfDA&ixlib=rb-4.1.0&q=80&w=1080" 
                     alt="Dining Area" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                     onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent group-hover:from-black/80 group-hover:via-black/40 transition-all duration-300 flex items-end justify-center pb-4">
                    <div class="text-white text-center">
                        <h4 class="font-bold text-lg mb-1 drop-shadow-lg">Dining Area</h4>
                        <p class="text-sm drop-shadow-lg">Comfortable seating</p>
                    </div>
                </div>
            </div>

            <!-- Events -->
            <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx3ZWRkaW5nJTIwcmVjZXB0aW9ufGVufDF8fHx8MTc1NTcwMDMwMXww&ixlib=rb-4.1.0&q=80&w=1080" 
                     alt="Wedding Reception" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                     onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent group-hover:from-black/80 group-hover:via-black/40 transition-all duration-300 flex items-end justify-center pb-4">
                    <div class="text-white text-center">
                        <h4 class="font-bold text-lg mb-1 drop-shadow-lg">Wedding Reception</h4>
                        <p class="text-sm drop-shadow-lg">Beautiful celebration</p>
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjb3Jwb3JhdGUlMjBldmVudHxlbnwxfHx8MTc1NTcwMDMwMXww&ixlib=rb-4.1.0&q=80&w=1080" 
                     alt="Corporate Event" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                     onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent group-hover:from-black/80 group-hover:via-black/40 transition-all duration-300 flex items-end justify-center pb-4">
                    <div class="text-white text-center">
                        <h4 class="font-bold text-lg mb-1 drop-shadow-lg">Corporate Event</h4>
                        <p class="text-sm drop-shadow-lg">Professional catering</p>
                    </div>
                </div>
            </div>

            <!-- Team -->
            <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyZXN0YXVyYW50JTIwc3RhZmZ8ZW58MXwxfHx8MTc1NTcwMDMwMXww&ixlib=rb-4.1.0&q=80&w=1080" 
                     alt="Our Team" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                     onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent group-hover:from-black/80 group-hover:via-black/40 transition-all duration-300 flex items-end justify-center pb-4">
                    <div class="text-white text-center">
                        <h4 class="font-bold text-lg mb-1 drop-shadow-lg">Our Team</h4>
                        <p class="text-sm drop-shadow-lg">Dedicated professionals</p>
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjaGVmJTIwa2l0Y2hlbnxlbnwxfHx8MTc1NTcwMDMwMXww&ixlib=rb-4.1.0&q=80&w=1080" 
                     alt="Kitchen Team" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                     onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent group-hover:from-black/80 group-hover:via-black/40 transition-all duration-300 flex items-end justify-center pb-4">
                    <div class="text-white text-center">
                        <h4 class="font-bold text-lg mb-1 drop-shadow-lg">Kitchen Team</h4>
                        <p class="text-sm drop-shadow-lg">Expert chefs at work</p>
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxoYXBweSUyMGN1c3RvbWVyc3xlbnwxfHx8MTc1NTcwMDMwMXww&ixlib=rb-4.1.0&q=80&w=1080" 
                     alt="Happy Customers" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                     onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent group-hover:from-black/80 group-hover:via-black/40 transition-all duration-300 flex items-end justify-center pb-4">
                    <div class="text-white text-center">
                        <h4 class="font-bold text-lg mb-1 drop-shadow-lg">Happy Customers</h4>
                        <p class="text-sm drop-shadow-lg">Satisfied guests</p>
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhdyZhbXA7cmVjb2duaXRpb258ZW58MXx8fHwxNzU1NzAwMzAxfDA&ixlib=rb-4.1.0&q=80&w=1080" 
                     alt="Awards & Recognition" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                     onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center">
                    <div class="text-white text-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                        <h4 class="font-bold text-lg mb-2">Awards & Recognition</h4>
                        <p class="text-sm">Excellence in service</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Event -->
        <div class="bg-gradient-to-br from-red-50 to-pink-50 rounded-lg p-8 mb-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Featured Event: Community Celebration</h3>
                    <p class="text-gray-700 mb-6">
                        Join us for our annual community celebration where we showcase the best of Nigerian cuisine 
                        and bring together our wonderful community. It's a day filled with delicious food, 
                        live music, and great company.
                    </p>
                    <div class="flex items-center gap-6 mb-6">
                        <div class="flex items-center gap-2">
                            <i data-lucide="calendar" class="w-5 h-5 text-red-600"></i>
                            <span class="text-gray-700">December 15, 2024</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="clock" class="w-5 h-5 text-red-600"></i>
                            <span class="text-gray-700">2:00 PM - 8:00 PM</span>
                        </div>
                    </div>
                    <button class="bg-gradient-to-r from-red-600 to-pink-500 text-white px-6 py-3 rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                        RSVP Now
                    </button>
                </div>
                <div class="bg-gradient-to-br from-red-100 to-pink-100 rounded-lg h-64 flex items-center justify-center">
                    <i data-lucide="party-popper" class="w-24 h-24 text-red-600 opacity-60"></i>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center">
            <p class="text-gray-700 mb-6">Want to see more? Follow us on social media for daily updates!</p>
            <div class="flex justify-center space-x-4 mb-8">
                <a href="#" class="w-12 h-12 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition-colors">
                    <i data-lucide="facebook" class="w-6 h-6"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition-colors">
                    <i data-lucide="instagram" class="w-6 h-6"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition-colors">
                    <i data-lucide="twitter" class="w-6 h-6"></i>
                </a>
            </div>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="index.php" class="bg-gradient-to-r from-red-600 to-pink-500 text-white px-8 py-4 text-lg rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                    Back to Home
                </a>
                <a href="catering.php" class="bg-gradient-to-r from-gray-600 to-gray-700 text-white px-8 py-4 text-lg rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                    Book Your Event
                </a>
            </div>
        </div>
    </div>
</section>
