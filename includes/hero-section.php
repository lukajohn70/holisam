<section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img
            src="https://images.unsplash.com/photo-1639432047673-91ea142f9cf5?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhZnJpY2FuJTIwdHJhZGl0aW9uYWwlMjBmb29kJTIwZmVhc3R8ZW58MXx8fHwxNzU1NzAwMjUxfDA&ixlib=rb-4.1.0&q=80&w=1080"
            alt="Holisam's Food Haven - Delicious Nigerian Cuisine"
            class="w-full h-full object-cover"
            onerror="this.style.display='none'"
        />
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-4 relative z-10 text-center text-white">
        <div class="max-w-4xl mx-auto">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 bg-primary/20 backdrop-blur-sm border border-primary/30 rounded-full px-4 py-2 mb-6">
                <i data-lucide="star" class="w-4 h-4 text-yellow-400 fill-current"></i>
                <span class="text-sm">Fresh • Flavorful • Inviting • Community</span>
            </div>

            <!-- Main Headline -->
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold mb-6 bg-gradient-to-r from-white via-secondary to-tertiary bg-clip-text text-transparent">
                Holisam's Food Haven
            </h1>
            
            <p class="text-xl md:text-2xl mb-8 text-gray-200 max-w-2xl mx-auto">
                Experience the authentic taste of Nigeria with our fresh, flavorful dishes made with love for our community
            </p>

            <!-- Info Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8 max-w-2xl mx-auto">
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 border border-white/20">
                    <i data-lucide="map-pin" class="w-6 h-6 text-tertiary mx-auto mb-2"></i>
                    <p class="text-sm">Gumel Junction, Kachia</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 border border-white/20">
                    <i data-lucide="clock" class="w-6 h-6 text-secondary mx-auto mb-2"></i>
                    <p class="text-sm">Open Daily 7AM - 10PM</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 border border-white/20">
                    <i data-lucide="star" class="w-6 h-6 text-yellow-400 mx-auto mb-2"></i>
                    <p class="text-sm">5-Star Local Favorite</p>
                </div>
            </div>

            <!-- Call to Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="index.php#contact" class="bg-gradient-to-r from-red-600 to-pink-500 text-white px-8 py-4 text-lg rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl inline-block">
                    Order Now
                </a>
                <a href="index.php#menu" class="border-white text-white hover:bg-white hover:text-primary px-8 py-4 text-lg rounded-full font-bold transition-all duration-200 border-2 inline-block">
                    View Menu
                </a>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-10">
        <div class="w-6 h-10 border-2 border-white/50 rounded-full flex justify-center">
            <div class="w-1 h-3 bg-white/70 rounded-full mt-2 animate-bounce"></div>
        </div>
    </div>
</section>
