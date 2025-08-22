<section id="about" class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Content -->
            <div>
                <div class="inline-flex items-center gap-2 bg-pink-100 border border-pink-300 text-gray-900 px-4 py-2 rounded-full mb-6">
                    <i data-lucide="heart" class="w-4 h-4 text-red-600"></i>
                    <span class="text-sm font-medium">Our Story</span>
                </div>
                
                <h2 class="text-3xl lg:text-4xl font-bold mb-6 text-gray-900">
                    Welcome to <span class="text-red-600">Holisam's</span> Food Haven
                </h2>
                
                <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                    Located at the heart of Gumel Junction in Kachia, Kaduna State, Holisam's Food Haven has been serving the community with authentic Nigerian cuisine, fresh bakery items, and refreshing beverages.
                </p>
                
                <p class="text-lg text-gray-700 mb-8 leading-relaxed">
                    Our mission is simple: to bring people together through the universal language of good food. Whether you're a student looking for an affordable meal, a business professional needing a quick lunch, or a family celebrating a special occasion, we have something special for everyone.
                </p>

                <!-- Stats -->
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-red-600 mb-2">5+</div>
                        <div class="text-sm text-gray-700">Years Serving</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-red-600 mb-2">1000+</div>
                        <div class="text-sm text-gray-700">Happy Customers</div>
                    </div>
                </div>
            </div>

            <!-- Image -->
            <div class="relative">
                <div class="aspect-square rounded-2xl overflow-hidden shadow-lg">
                    <img
                        src="https://images.unsplash.com/photo-1717838206417-c4fe2b9fb043?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyZXN0YXVyYW50JTIwa2l0Y2hlbiUyMGNoZWYlMjBjb29raW5nfGVufDF8fHx8MTc1NTU5NjgwNnww&ixlib=rb-4.1.0&q=80&w=1080"
                        alt="Holisam's Food Haven Kitchen"
                        class="w-full h-full object-cover"
                        onerror="this.style.display='none'"
                    />
                </div>
                <div class="absolute -bottom-6 -right-6 bg-white p-6 rounded-xl shadow-lg border border-gray-100 max-w-xs">
                    <p class="text-sm text-gray-500 mb-2">Our Promise</p>
                    <p class="font-semibold text-gray-900">Fresh, Flavorful, Inviting food that brings our community together</p>
                </div>
            </div>
        </div>

        <!-- Values -->
        <div class="mt-16">
            <div class="text-center mb-12">
                <h3 class="text-2xl lg:text-3xl font-bold mb-4 text-gray-900">Our Values</h3>
                <p class="text-gray-700 max-w-2xl mx-auto">
                    These core values guide everything we do at Holisam's Food Haven
                </p>
            </div>
            
            <?php
            $values = [
                [
                    'icon' => 'heart',
                    'title' => 'Made with Love',
                    'description' => 'Every dish is prepared with passion and care, using traditional recipes passed down through generations.'
                ],
                [
                    'icon' => 'users',
                    'title' => 'Community First',
                    'description' => 'We serve all classes of people - students, professionals, families, and children with equal warmth and respect.'
                ],
                [
                    'icon' => 'award',
                    'title' => 'Quality Assured',
                    'description' => 'We use only the freshest ingredients sourced locally to ensure authentic flavors in every bite.'
                ],
                [
                    'icon' => 'clock',
                    'title' => 'Always Fresh',
                    'description' => 'Our food is prepared daily with no compromises on freshness, taste, or quality.'
                ]
            ];
            ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($values as $value): ?>
                    <div class="bg-white rounded-lg shadow-md p-6 text-center">
                        <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="<?php echo $value['icon']; ?>" class="w-6 h-6 text-red-600"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-2"><?php echo $value['title']; ?></h4>
                        <p class="text-sm text-gray-700"><?php echo $value['description']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
