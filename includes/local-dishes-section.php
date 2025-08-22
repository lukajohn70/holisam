<?php include 'data.php'; ?>

<section id="local-dishes" class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-pink-100 border border-pink-200 text-gray-700 px-4 py-2 rounded-full mb-6">
                <i data-lucide="utensils" class="w-4 h-4 text-red-600"></i>
                <span class="text-sm font-medium">Traditional Cuisine</span>
            </div>
            <h2 class="text-3xl lg:text-4xl font-bold mb-4 text-gray-900">
                Authentic <span class="text-red-600">Local Dishes</span>
            </h2>
            <p class="text-lg text-gray-700 max-w-2xl mx-auto">
                Experience the rich flavors and traditional recipes that make Nigerian cuisine so special. 
                Each dish is prepared with love and authentic ingredients.
            </p>
        </div>

        <!-- Local Dishes Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($MENU_CATEGORIES['localDishes'] as $dish): ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden group hover:shadow-xl transition-all duration-300">
                <div class="relative h-48 bg-gradient-to-br from-red-100 to-pink-100 flex items-center justify-center">
                    <i data-lucide="chef-hat" class="w-16 h-16 text-red-600 opacity-60"></i>
                    <div class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                        <?php echo $dish['price']; ?>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo $dish['name']; ?></h3>
                    <p class="text-gray-700 mb-4"><?php echo $dish['description']; ?></p>
                    <button class="w-full bg-gradient-to-r from-red-600 to-pink-500 text-white px-4 py-2 rounded-full font-medium transition-all duration-200 shadow-md hover:shadow-lg">
                        Order Now
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Additional Local Dishes -->
        <div class="mt-16">
            <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">More Traditional Favorites</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="fish" class="w-8 h-8 text-red-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Banga Soup</h4>
                    <p class="text-gray-600 text-sm">Palm nut soup with fish</p>
                    <p class="text-red-600 font-medium mt-2">₦1,800</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="egg" class="w-8 h-8 text-red-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Efo Riro</h4>
                    <p class="text-gray-600 text-sm">Spinach stew with meat</p>
                    <p class="text-red-600 font-medium mt-2">₦1,200</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="drumstick" class="w-8 h-8 text-red-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Amala & Ewedu</h4>
                    <p class="text-gray-600 text-sm">Yam flour with jute leaves</p>
                    <p class="text-red-600 font-medium mt-2">₦1,500</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="flame" class="w-8 h-8 text-red-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Nkwobi</h4>
                    <p class="text-gray-600 text-sm">Spicy cow foot delicacy</p>
                    <p class="text-red-600 font-medium mt-2">₦2,200</p>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center mt-16">
            <p class="text-gray-700 mb-6">Want to try our full selection of local dishes?</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="index.php#menu" class="bg-gradient-to-r from-red-600 to-pink-500 text-white px-8 py-4 text-lg rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                    Back to Menu
                </a>
                <button class="bg-gradient-to-r from-gray-600 to-gray-700 text-white px-8 py-4 text-lg rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                    Place Order
                </button>
            </div>
        </div>
    </div>
</section>
