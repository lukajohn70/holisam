<?php include 'data.php'; ?>

<footer class="bg-gray-900 text-white">
    <div class="container mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Logo and Description -->
            <div class="lg:col-span-1">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-red-600 to-pink-500 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-lg">H</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">Holisam's</h3>
                        <p class="text-sm text-gray-300 -mt-1">Food Haven</p>
                    </div>
                </div>
                <p class="text-gray-300 mb-6 leading-relaxed">
                    Experience the authentic taste of Nigeria with our fresh, flavorful dishes made with love for our community.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-red-500 transition-colors">
                        <i data-lucide="facebook" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-red-500 transition-colors">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-red-500 transition-colors">
                        <i data-lucide="twitter" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-red-500 transition-colors">
                        <i data-lucide="phone" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Quick Links</h4>
                <ul class="space-y-2">
                    <?php foreach (array_slice($NAVIGATION_ITEMS, 0, 6) as $item): ?>
                        <li>
                            <a href="<?php echo $item['href']; ?>" class="text-gray-300 hover:text-red-500 transition-colors">
                                <?php echo $item['label']; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Contact Information -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Contact Info</h4>
                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 text-red-500 mt-0.5"></i>
                        <div>
                            <p class="text-gray-300 text-sm"><?php echo $CONTACT_INFO['address']; ?></p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="phone" class="w-5 h-5 text-red-500"></i>
                        <div>
                            <p class="text-gray-300 text-sm"><?php echo $CONTACT_INFO['phones'][0]; ?></p>
                            <p class="text-gray-300 text-sm"><?php echo $CONTACT_INFO['phones'][1]; ?></p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-5 h-5 text-red-500"></i>
                        <p class="text-gray-300 text-sm"><?php echo $CONTACT_INFO['email']; ?></p>
                    </div>
                </div>
            </div>

            <!-- Business Hours -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Business Hours</h4>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-300 text-sm">Monday - Friday</span>
                        <span class="text-gray-300 text-sm">7:00 AM - 10:00 PM</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-300 text-sm">Saturday</span>
                        <span class="text-gray-300 text-sm">7:00 AM - 11:00 PM</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-300 text-sm">Sunday</span>
                        <span class="text-gray-300 text-sm">8:00 AM - 9:00 PM</span>
                    </div>
                </div>
                
                <div class="mt-6">
                    <button class="bg-gradient-to-r from-red-600 to-pink-500 text-white px-6 py-3 rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                        Order Now
                    </button>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-gray-800 mt-12 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex flex-col items-center md:items-start">
                    <p class="text-gray-400 text-sm">
                        © 2024 Holisam's Food Haven. All rights reserved.
                    </p>
                    <p class="text-gray-500 text-xs mt-1">
                        Created by <a href="https://www.jlm.com.ng" target="_blank" class="hover:text-red-500 transition-colors">JLM</a>
                    </p>
                </div>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="privacy-policy.php" class="text-gray-400 hover:text-red-500 text-sm transition-colors">Privacy Policy</a>
                    <a href="terms-of-service.php" class="text-gray-400 hover:text-red-500 text-sm transition-colors">Terms of Service</a>
                    <a href="cookie-policy.php" class="text-gray-400 hover:text-red-500 text-sm transition-colors">Cookie Policy</a>
                </div>
            </div>
        </div>
    </div>
</footer>
