<?php include 'data.php'; ?>

<section id="menu" class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-pink-100 border border-pink-200 text-gray-700 px-4 py-2 rounded-full mb-6">
                <i data-lucide="utensils" class="w-4 h-4 text-red-600"></i>
                <span class="text-sm font-medium">Our Menu</span>
            </div>
            <h2 class="text-3xl lg:text-4xl font-bold mb-4 text-gray-900">
                Discover Our <span class="text-red-600">Delicious</span> Menu
            </h2>
            <p class="text-lg text-gray-700 max-w-2xl mx-auto">
                From traditional Nigerian dishes to fresh bakery items and refreshing drinks, we have something for everyone
            </p>
        </div>

        <!-- Menu Categories -->
        <?php
        $menuCategories = [
            [
                'title' => 'Local Dishes',
                'description' => 'Authentic Nigerian cuisine prepared with traditional recipes and fresh ingredients',
                'icon' => 'utensils',
                'image' => 'https://images.unsplash.com/photo-1664993101841-036f189719b6?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxqb2xsb2YlMjByaWNlJTIwbmlnZXJpYW4lMjBmb29kfGVufDF8fHx8MTc1NTYzODg5M3ww&ixlib=rb-4.1.0&q=80&w=1080',
                'items' => $MENU_CATEGORIES['localDishes'],
                'color' => 'primary',
                'href' => 'local-dishes.php'
            ],
            [
                'title' => 'Bakery',
                'description' => 'Fresh baked goods, custom cakes, and delicious pastries made daily',
                'icon' => 'cake',
                'image' => 'https://images.unsplash.com/photo-1727921317281-c83cc0d5b9d0?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhZnJpY2FuJTIwY2FrZSUyMGJpcnRoZGF5JTIwY2VsZWJyYXRpb258ZW58MXx8fHwxNzU1NzAwMzAxfDA&ixlib=rb-4.1.0&q=80&w=1080',
                'items' => $MENU_CATEGORIES['bakery'],
                'color' => 'secondary',
                'href' => 'bakery.php'
            ],
            [
                'title' => 'Drinks',
                'description' => 'Refreshing beverages including traditional and modern favorites',
                'icon' => 'coffee',
                'image' => 'https://images.unsplash.com/photo-1699800378529-77a4875f9f63?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHN0cmFkaXRpb25hbCUyMGFmcmljYW4lMjBkcmlua3MlMjB6b2JvfGVufDF8fHx8MTc1NTcwMDMwMXww&ixlib=rb-4.1.0&q=80&w=1080',
                'items' => $MENU_CATEGORIES['drinks'],
                'color' => 'tertiary',
                'href' => 'drinks.php'
            ]
        ];
        ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
            <?php foreach ($menuCategories as $index => $category): ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden group hover:shadow-xl transition-all duration-300">
                    <div class="relative h-48 overflow-hidden">
                        <img
                            src="<?php echo $category['image']; ?>"
                            alt="<?php echo $category['title']; ?>"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                            onerror="this.style.display='none'"
                        />
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition-colors"></div>
                        <div class="absolute top-4 left-4">
                            <?php 
                            $badgeColors = [
                                'primary' => 'bg-red-600',
                                'secondary' => 'bg-purple-600', 
                                'tertiary' => 'bg-pink-500'
                            ];
                            $badgeColor = $badgeColors[$category['color']] ?? 'bg-red-600';
                            ?>
                            <span class="<?php echo $badgeColor; ?> text-white px-3 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1">
                                <i data-lucide="<?php echo $category['icon']; ?>" class="w-3 h-3"></i>
                                <?php echo $category['title']; ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2 text-gray-900"><?php echo $category['title']; ?></h3>
                        <p class="text-gray-700 mb-4"><?php echo $category['description']; ?></p>
                        
                        <!-- Sample Items -->
                        <div class="space-y-2 mb-6">
                            <?php 
                            $sampleItems = array_slice($category['items'], 0, 2);
                            foreach ($sampleItems as $item): 
                            ?>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-900"><?php echo $item['name']; ?></span>
                                    <span class="text-sm text-red-600 font-semibold"><?php echo $item['price']; ?></span>
                                </div>
                            <?php endforeach; ?>
                            <p class="text-xs text-gray-500">+<?php echo count($category['items']) - 2; ?> more items</p>
                        </div>
                        
                        <a href="<?php echo $category['href']; ?>" 
                            class="w-full border border-gray-300 hover:bg-red-600 hover:text-white hover:border-red-600 transition-all duration-200 px-4 py-2 rounded-md font-medium text-gray-700 group-hover:bg-red-600 group-hover:text-white group-hover:border-red-600 inline-flex items-center justify-center"
                        >
                            View Full Menu
                            <i data-lucide="arrow-right" class="w-4 h-4 ml-2"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- CTA -->
        <div class="text-center">
            <a href="index.php#contact" class="bg-gradient-to-r from-red-600 to-pink-500 text-white px-8 py-4 text-lg rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl inline-block">
                Place Your Order Now
            </a>
        </div>
    </div>
</section>
