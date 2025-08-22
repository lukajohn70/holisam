<?php include 'data.php'; ?>

<section id="contact" class="py-16 lg:py-24 bg-gray-50">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-pink-100 border border-pink-200 text-gray-700 px-4 py-2 rounded-full mb-6">
                <i data-lucide="phone" class="w-4 h-4 text-red-600"></i>
                <span class="text-sm font-medium">Contact Us</span>
            </div>
            <h2 class="text-3xl lg:text-4xl font-bold mb-4 text-gray-900">
                Get in <span class="text-red-600">Touch</span>
            </h2>
            <p class="text-lg text-gray-700 max-w-2xl mx-auto">
                Have questions or want to place an order? We'd love to hear from you. Reach out to us anytime!
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Information -->
            <div>
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Contact Information</h3>
                
                <div class="space-y-6">
                    <!-- Address -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-lucide="map-pin" class="w-6 h-6 text-red-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Address</h4>
                            <p class="text-gray-700"><?php echo $CONTACT_INFO['address']; ?></p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-lucide="phone" class="w-6 h-6 text-red-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Phone Numbers</h4>
                            <p class="text-gray-700 mb-1"><?php echo $CONTACT_INFO['phones'][0]; ?></p>
                            <p class="text-gray-700"><?php echo $CONTACT_INFO['phones'][1]; ?></p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-lucide="mail" class="w-6 h-6 text-red-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Email</h4>
                            <p class="text-gray-700"><?php echo $CONTACT_INFO['email']; ?></p>
                        </div>
                    </div>

                    <!-- Business Hours -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-lucide="clock" class="w-6 h-6 text-red-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Business Hours</h4>
                            <div class="space-y-1 text-gray-700">
                                <p>Monday - Friday: 7:00 AM - 10:00 PM</p>
                                <p>Saturday: 7:00 AM - 11:00 PM</p>
                                <p>Sunday: 8:00 AM - 9:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="mt-8">
                    <h4 class="font-semibold text-gray-900 mb-4">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition-colors">
                            <i data-lucide="facebook" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition-colors">
                            <i data-lucide="instagram" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition-colors">
                            <i data-lucide="twitter" class="w-5 h-5"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Send us a Message</h3>
                
                <form class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                            <input type="text" id="name" name="name" required 
                                class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" id="email" name="email" required 
                                class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors">
                        </div>
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" id="phone" name="phone" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors">
                    </div>
                    
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                        <select id="subject" name="subject" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors">
                            <option value="">Select a subject</option>
                            <option value="order">Place an Order</option>
                            <option value="catering">Catering Inquiry</option>
                            <option value="feedback">Feedback</option>
                            <option value="complaint">Complaint</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                        <textarea id="message" name="message" rows="5" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors"
                            placeholder="Tell us how we can help you..."></textarea>
                    </div>
                    
                    <button type="submit" 
                        class="w-full bg-gradient-to-r from-red-600 to-pink-500 text-white px-6 py-3 rounded-full font-bold transition-all duration-200 shadow-lg hover:shadow-xl">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
