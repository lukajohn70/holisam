<?php include 'data.php'; ?>

<section id="bakery" class="py-16 lg:py-24 bg-gray-50">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-pink-100 border border-pink-200 text-gray-700 px-4 py-2 rounded-full mb-6">
                <i data-lucide="cake" class="w-4 h-4 text-red-600"></i>
                <span class="text-sm font-medium">Fresh Baked</span>
            </div>
            <h2 class="text-3xl lg:text-4xl font-bold mb-4 text-gray-900">
                Delicious <span class="text-red-600">Bakery</span>
            </h2>
            <p class="text-lg text-gray-700 max-w-2xl mx-auto">
                From celebration cakes to daily bread, our bakery offers fresh, homemade treats 
                that will satisfy your sweet tooth and comfort food cravings.
            </p>
        </div>

        <!-- Bakery Items Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($MENU_CATEGORIES['bakery'] as $item): ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden group hover:shadow-xl transition-all duration-300">
                <div class="relative h-48 bg-gradient-to-br from-pink-100 to-purple-100 flex items-center justify-center">
                    <i data-lucide="cake" class="w-16 h-16 text-pink-600 opacity-60"></i>
                    <div class="absolute top-4 right-4 bg-pink-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                        <?php echo $item['price']; ?>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo $item['name']; ?></h3>
                    <p class="text-gray-700 mb-4"><?php echo $item['description']; ?></p>
                    <button class="w-full bg-gradient-to-r from-pink-600 to-purple-600 text-white px-4 py-2 rounded-full font-medium transition-all duration-200 shadow-md hover:shadow-lg">
                        Order Now
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Special Cakes Section -->
        <div class="mt-16 bg-white rounded-lg shadow-md p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">Special Celebration Cakes</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-pink-400 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="gift" class="w-10 h-10 text-white"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Birthday Cakes</h4>
                    <p class="text-gray-600 text-sm">Custom decorated cakes</p>
                    <p class="text-pink-600 font-medium mt-2">From ₦5,000</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-400 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="heart" class="w-10 h-10 text-white"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Wedding Cakes</h4>
                    <p class="text-gray-600 text-sm">Elegant multi-tier designs</p>
                    <p class="text-pink-600 font-medium mt-2">From ₦25,000</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-red-400 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="star" class="w-10 h-10 text-white"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Anniversary Cakes</h4>
                    <p class="text-gray-600 text-sm">Romantic celebration cakes</p>
                    <p class="text-pink-600 font-medium mt-2">From ₦8,000</p>
                </div>
            </div>
        </div>

        <!-- Daily Fresh Items -->
        <div class="mt-16">
            <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">Daily Fresh Items</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="bread" class="w-8 h-8 text-yellow-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Fresh Bread</h4>
                    <p class="text-gray-600 text-sm">Baked daily</p>
                    <p class="text-red-600 font-medium mt-2">₦200</p>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="cookie" class="w-8 h-8 text-orange-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Cookies</h4>
                    <p class="text-gray-600 text-sm">Chocolate chip & more</p>
                    <p class="text-red-600 font-medium mt-2">₦150</p>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="muffin" class="w-8 h-8 text-green-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Muffins</h4>
                    <p class="text-gray-600 text-sm">Blueberry & chocolate</p>
                    <p class="text-red-600 font-medium mt-2">₦300</p>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="croissant" class="w-8 h-8 text-purple-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Pastries</h4>
                    <p class="text-gray-600 text-sm">Croissants & danishes</p>
                    <p class="text-red-600 font-medium mt-2">₦400</p>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center mt-16">
            <p class="text-gray-700 mb-6">Need a custom cake for your special occasion?</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="index.php#menu" class="bg-gradient-to-r from-pink-600 to-purple-600 text-white px-8 py-4 text-lg rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                    Back to Menu
                </a>
                <button class="bg-gradient-to-r from-gray-600 to-gray-700 text-white px-8 py-4 text-lg rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                    Order Custom Cake
                </button>
            </div>
        </div>
    </div>
</section>
