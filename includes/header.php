<?php include 'data.php'; ?>

<header class="sticky top-0 z-50 w-full border-b bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60">
    <!-- Top Bar -->
    <div class="bg-red-600 text-white py-2">
        <div class="container mx-auto px-4">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-2 text-sm">
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-1">
                        <i data-lucide="phone" class="w-4 h-4 text-white"></i>
                        <span class="text-white"><?php echo $CONTACT_INFO['phones'][0]; ?></span>
                    </div>
                    <div class="flex items-center gap-1">
                        <i data-lucide="mail" class="w-4 h-4 text-white"></i>
                        <span class="text-white"><?php echo $CONTACT_INFO['email']; ?></span>
                    </div>
                </div>
                <div class="flex items-center gap-1">
                    <i data-lucide="map-pin" class="w-4 h-4 text-white"></i>
                    <span class="text-white"><?php echo $CONTACT_INFO['address']; ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <div class="container mx-auto px-4">
        <div class="flex h-16 items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-gradient-to-br from-pink-500 to-purple-600 rounded-full flex items-center justify-center">
                    <span class="text-white font-bold text-lg">H</span>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-red-600">Holisam's</h1>
                    <p class="text-sm text-gray-500 -mt-1">Food Haven</p>
                </div>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-6">
                <!-- Homepage Sections -->
                <div class="flex items-center gap-6">
                    <?php foreach ($HOMEPAGE_NAV_ITEMS as $item): ?>
                        <a
                            href="<?php echo $item['href']; ?>"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-red-600"
                        >
                            <?php echo $item['label']; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                
                <!-- Separator -->
                <div class="w-px h-6 bg-gray-300"></div>
                
                <!-- Separate Pages -->
                <div class="flex items-center gap-6">
                    <?php foreach ($PAGE_NAV_ITEMS as $item): ?>
                        <a
                            href="<?php echo $item['href']; ?>"
                            class="text-sm font-medium text-gray-600 transition-colors hover:text-red-600 px-3 py-1 rounded-full bg-gray-100 hover:bg-red-50"
                        >
                            <?php echo $item['label']; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </nav>

            <!-- CTA Button -->
            <div class="hidden sm:flex items-center gap-4">
                <a href="index.php#contact" class="bg-gradient-to-r from-red-600 to-pink-500 text-white px-6 py-3 rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                    Order Now
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-md hover:bg-muted transition-colors">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="lg:hidden hidden fixed inset-0 z-50 bg-black/50">
        <div class="fixed right-0 top-0 h-full w-[300px] bg-background shadow-lg">
            <div class="flex justify-end p-4">
                <button id="close-mobile-menu" class="p-2 rounded-md hover:bg-muted transition-colors">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            <nav class="flex flex-col gap-4 px-6 pb-6">
                <!-- Homepage Sections -->
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-gray-500 mb-3 uppercase tracking-wide">Main Sections</h3>
                    <?php foreach ($HOMEPAGE_NAV_ITEMS as $item): ?>
                        <a
                            href="<?php echo $item['href']; ?>"
                            class="block text-lg font-medium text-gray-800 transition-colors hover:text-red-600 border-b border-gray-100 pb-2 mobile-menu-link"
                        >
                            <?php echo $item['label']; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                
                <!-- Separate Pages -->
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-gray-500 mb-3 uppercase tracking-wide">Services</h3>
                    <?php foreach ($PAGE_NAV_ITEMS as $item): ?>
                        <a
                            href="<?php echo $item['href']; ?>"
                            class="block text-lg font-medium text-gray-700 transition-colors hover:text-red-600 border-b border-gray-100 pb-2 mobile-menu-link bg-gray-50 px-3 py-2 rounded-lg"
                        >
                            <?php echo $item['label']; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                
                <a href="index.php#contact" class="mt-4 bg-gradient-to-r from-red-600 to-pink-500 text-white px-6 py-3 rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl inline-block text-center">
                    Order Now
                </a>
            </nav>
        </div>
    </div>
</header>
