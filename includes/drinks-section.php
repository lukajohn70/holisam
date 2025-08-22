<?php include 'data.php'; ?>

<section id="drinks" class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-pink-100 border border-pink-200 text-gray-700 px-4 py-2 rounded-full mb-6">
                <i data-lucide="coffee" class="w-4 h-4 text-red-600"></i>
                <span class="text-sm font-medium">Refreshing Drinks</span>
            </div>
            <h2 class="text-3xl lg:text-4xl font-bold mb-4 text-gray-900">
                Fresh <span class="text-red-600">Beverages</span>
            </h2>
            <p class="text-lg text-gray-700 max-w-2xl mx-auto">
                Quench your thirst with our selection of traditional Nigerian drinks and modern beverages. 
                From refreshing zobo to classic soft drinks, we have something for everyone.
            </p>
        </div>

        <!-- Drinks Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($MENU_CATEGORIES['drinks'] as $drink): ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden group hover:shadow-xl transition-all duration-300">
                <div class="relative h-48 bg-gradient-to-br from-blue-100 to-cyan-100 flex items-center justify-center">
                    <i data-lucide="coffee" class="w-16 h-16 text-blue-600 opacity-60"></i>
                    <div class="absolute top-4 right-4 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                        <?php echo $drink['price']; ?>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo $drink['name']; ?></h3>
                    <p class="text-gray-700 mb-4"><?php echo $drink['description']; ?></p>
                    <button class="w-full bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-4 py-2 rounded-full font-medium transition-all duration-200 shadow-md hover:shadow-lg">
                        Order Now
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Traditional Drinks -->
        <div class="mt-16">
            <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">Traditional Nigerian Drinks</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="leaf" class="w-8 h-8 text-red-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Kunu</h4>
                    <p class="text-gray-600 text-sm">Millet drink with spices</p>
                    <p class="text-red-600 font-medium mt-2">₦300</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="droplets" class="w-8 h-8 text-yellow-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Tigernut Milk</h4>
                    <p class="text-gray-600 text-sm">Nutritious traditional drink</p>
                    <p class="text-red-600 font-medium mt-2">₦400</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="sprout" class="w-8 h-8 text-green-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Sobolo</h4>
                    <p class="text-gray-600 text-sm">Hibiscus tea with ginger</p>
                    <p class="text-red-600 font-medium mt-2">₦350</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="wine" class="w-8 h-8 text-purple-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Burukutu</h4>
                    <p class="text-gray-600 text-sm">Traditional sorghum beer</p>
                    <p class="text-red-600 font-medium mt-2">₦500</p>
                </div>
            </div>
        </div>

        <!-- Hot Beverages -->
        <div class="mt-16 bg-gray-50 rounded-lg p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">Hot Beverages</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="coffee" class="w-8 h-8 text-orange-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Coffee</h4>
                    <p class="text-gray-600 text-sm">Freshly brewed</p>
                    <p class="text-red-600 font-medium mt-2">₦250</p>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="leaf" class="w-8 h-8 text-green-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Tea</h4>
                    <p class="text-gray-600 text-sm">Black, green & herbal</p>
                    <p class="text-red-600 font-medium mt-2">₦200</p>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="milk" class="w-8 h-8 text-yellow-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Hot Chocolate</h4>
                    <p class="text-gray-600 text-sm">Rich & creamy</p>
                    <p class="text-red-600 font-medium mt-2">₦300</p>
                </div>
            </div>
        </div>

        <!-- Special Drinks -->
        <div class="mt-16">
            <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">Specialty Drinks</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-gradient-to-br from-pink-100 to-purple-100 rounded-lg p-8">
                    <h4 class="text-xl font-bold text-gray-900 mb-4">Fresh Chapman</h4>
                    <p class="text-gray-700 mb-4">Our signature mixed fruit cocktail with a blend of tropical flavors and a hint of mint.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-pink-600 font-bold text-lg">₦600</span>
                        <button class="bg-gradient-to-r from-pink-600 to-purple-600 text-white px-6 py-2 rounded-full font-medium">
                            Order Now
                        </button>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-blue-100 to-cyan-100 rounded-lg p-8">
                    <h4 class="text-xl font-bold text-gray-900 mb-4">Virgin Mojito</h4>
                    <p class="text-gray-700 mb-4">Refreshing mint and lime mocktail perfect for hot days and special occasions.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-blue-600 font-bold text-lg">₦500</span>
                        <button class="bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-6 py-2 rounded-full font-medium">
                            Order Now
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center mt-16">
            <p class="text-gray-700 mb-6">Thirsty? Order your favorite drink now!</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="index.php#menu" class="bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-8 py-4 text-lg rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                    Back to Menu
                </a>
                <button class="bg-gradient-to-r from-gray-600 to-gray-700 text-white px-8 py-4 text-lg rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                    Order Drinks
                </button>
            </div>
        </div>
    </div>
</section>
