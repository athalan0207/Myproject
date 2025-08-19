<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berkah Berbagi | Modern Donation Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-100">
    <!-- Header/Navigation -->
    <header class="sticky top-0 z-50 bg-white/80 dark:bg-gray-800/80 backdrop-blur-md shadow-sm">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 rounded-full bg-primary-500 flex items-center justify-center text-white font-bold text-xl"></div>
                    <span class="text-xl font-bold text-primary-600 dark:text-primary-400">Bagkah - Berbagi Berkah</span>
                </div>
                
                <div class="hidden md:flex items-center space-x-6">
                    <a href="#home" class="font-medium hover:text-primary-600 dark:hover:text-primary-400 transition">Home</a>
                    <a href="tambah_donasi.php" class="font-medium hover:text-primary-600 dark:hover:text-primary-400 transition">Donate Now</a>
                    <a href="#how-it-works" class="font-medium hover:text-primary-600 dark:hover:text-primary-400 transition">How it works</a>
                    <a href="#about" class="font-medium hover:text-primary-600 dark:hover:text-primary-400 transition">About</a>
                </div>
                
                <div class="hidden md:flex items-center space-x-4">
                    <button id="theme-toggle" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                        <i class="fas fa-moon dark:hidden"></i>
                        <i class="fas fa-sun hidden dark:block"></i>
                    </button>
                    <button onclick="openModal('login-modal')" class="px-4 py-2 rounded-lg font-medium hover:bg-gray-100 dark:hover:bg-gray-700 transition">Log in</button>
                    <button onclick="openModal('register-modal')" class="px-4 py-2 bg-primary-500 text-white rounded-lg font-medium hover:bg-primary-600 transition">Sign up</button>
                </div>
                
                <button id="mobile-menu-button" class="md:hidden p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <div id="mobile-menu" class="mobile-menu md:hidden">
                <div class="flex flex-col space-y-3 py-4">
                    <a href="#home" class="font-medium hover:text-primary-600 dark:hover:text-primary-400 transition">Home</a>
                    <a href="#campaigns" class="font-medium hover:text-primary-600 dark:hover:text-primary-400 transition">Campaigns</a>
                    <a href="#how-it-works" class="font-medium hover:text-primary-600 dark:hover:text-primary-400 transition">How it works</a>
                    <a href="#about" class="font-medium hover:text-primary-600 dark:hover:text-primary-400 transition">About</a>
                    <div class="flex items-center space-x-4 pt-2">
                        <button id="mobile-theme-toggle" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                            <i class="fas fa-moon dark:hidden"></i>
                            <i class="fas fa-sun hidden dark:block"></i>
                        </button>
                        <button onclick="openModal('login-modal')" class="px-4 py-2 rounded-lg font-medium hover:bg-gray-100 dark:hover:bg-gray-700 transition">Log in</button>
                        <button onclick="openModal('register-modal')" class="px-4 py-2 bg-primary-500 text-white rounded-lg font-medium hover:bg-primary-600 transition">Sign up</button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="py-16 md:py-24 bg-gradient-to-br from-primary-50 to-primary-100 dark:from-gray-800 dark:to-gray-900">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-10 md:mb-0">
                    <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-4">Sudahkah Berbagi Berkah <span class="text-primary-600 dark:text-primary-400">Hari ini?</span></h1>
                    <p class="text-lg text-gray-600 dark:text-gray-300 mb-8">Gabung bersama jutaan ribu orang lainnya. Salurkan donasi terbaik anda. Donasi anda sangat berarti bagi mereka yang membutuhkan.</p>
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                        <button onclick="window.location.href='donasi.html'" class="px-6 py-3 border border-primary-500 text-primary-500 rounded-lg font-medium hover:bg-primary-50 dark:hover:bg-gray-800 transition">Donate Now</button>
                    </div>
                </div>
                <div class="md:w-1/2">
                    <div class="relative">
                        <div class="w-full h-80 md:h-96 bg-primary-200 dark:bg-gray-700 rounded-2xl overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80" alt="People helping each other" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-6 -right-6 bg-white dark:bg-gray-800 p-4 rounded-xl shadow-lg w-2/3">
                            <div class="flex items-center space-x-2 mb-2">
                                <div class="w-8 h-8 rounded-full bg-primary-100 dark:bg-gray-700 flex items-center justify-center">
                                    <i class="fas fa-heart text-primary-500"></i>
                                </div>
                                <span class="font-medium">Donasi</span>
                            </div>
                            <h3 class="font-bold mb-1">Bantu anak - anak bangsa untuk mendapatkan pendidikan yang layak.</h3>
                            <div class="progress-bar w-full mb-2">
                                <div class="progress-fill" style="width: 75%"></div>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500 dark:text-gray-400">
                                <span>Rp. 15.000.000 di raih</span>
                                <span>75% tercapai</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12 bg-white dark:bg-gray-800">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="p-6 rounded-xl bg-gray-50 dark:bg-gray-700">
                    <div class="text-3xl font-bold text-primary-600 dark:text-primary-400 mb-2">25K+</div>
                    <div class="text-gray-500 dark:text-gray-400">Campaigns</div>
                </div>
                <div class="p-6 rounded-xl bg-gray-50 dark:bg-gray-700">
                    <div class="text-3xl font-bold text-primary-600 dark:text-primary-400 mb-2">$50M+</div>
                    <div class="text-gray-500 dark:text-gray-400">Raised</div>
                </div>
                <div class="p-6 rounded-xl bg-gray-50 dark:bg-gray-700">
                    <div class="text-3xl font-bold text-primary-600 dark:text-primary-400 mb-2">500K+</div>
                    <div class="text-gray-500 dark:text-gray-400">Donors</div>
                </div>
                <div class="p-6 rounded-xl bg-gray-50 dark:bg-gray-700">
                    <div class="text-3xl font-bold text-primary-600 dark:text-primary-400 mb-2">100+</div>
                    <div class="text-gray-500 dark:text-gray-400">Countries</div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-16 bg-white dark:bg-gray-800">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">How <span class="text-primary-600 dark:text-primary-400">It Works</span></h2>
                <p class="text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">Our platform makes it easy to create or support a campaign in just a few simple steps.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6 rounded-xl bg-gray-50 dark:bg-gray-700">
                    <div class="w-16 h-16 bg-primary-500 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-lightbulb text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-3">1. Create or Find</h3>
                    <p class="text-gray-600 dark:text-gray-300">Start your own campaign or browse existing ones that resonate with you.</p>
                </div>
                
                <div class="text-center p-6 rounded-xl bg-gray-50 dark:bg-gray-700">
                    <div class="w-16 h-16 bg-primary-500 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-share-alt text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-3">2. Share Widely</h3>
                    <p class="text-gray-600 dark:text-gray-300">Spread the word through social media, email, and personal networks.</p>
                </div>
                
                <div class="text-center p-6 rounded-xl bg-gray-50 dark:bg-gray-700">
                    <div class="w-16 h-16 bg-primary-500 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-hands-helping text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-3">3. Make an Impact</h3>
                    <p class="text-gray-600 dark:text-gray-300">See your contributions make a real difference in people's lives.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-16 bg-gray-50 dark:bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">Success <span class="text-primary-600 dark:text-primary-400">Stories</span></h2>
                <p class="text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">Hear from people who have made a difference through our platform.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 rounded-full overflow-hidden mr-4">
                            <img src="https://randomuser.me/api/portraits/women/43.jpg" alt="Testimonial" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-bold">Maria Rodriguez</h4>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Campaign Organizer</span>
                        </div>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 mb-4">"Thanks to GiveHope, we raised enough funds to build a community center in our village. The platform was easy to use and the support team was incredibly helpful."</p>
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 rounded-full overflow-hidden mr-4">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Testimonial" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-bold">James Wilson</h4>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Donor</span>
                        </div>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 mb-4">"I've donated to several campaigns on GiveHope and always feel confident that my money is going directly to those in need. The transparency is excellent."</p>
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 rounded-full overflow-hidden mr-4">
                            <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Testimonial" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-bold">Sarah Johnson</h4>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Beneficiary</span>
                        </div>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 mb-4">"When I was diagnosed with a rare illness, my friends started a campaign on GiveHope. The funds raised helped cover my treatment and saved my life."</p>
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 bg-white dark:bg-gray-800">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">About <span class="text-primary-600 dark:text-primary-400">Us</span></h2>
                <p class="text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">Berkah Berbagi is a modern donation platform dedicated to making a positive impact in the world. Our mission is to connect generous donors with those in need, making giving easy, transparent, and impactful. We believe that together, we can create meaningful change and bring hope to communities everywhere.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6 rounded-xl bg-gray-50 dark:bg-gray-700">
                    <div class="w-16 h-16 bg-primary-500 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-hands-holding-heart text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-3">Our Mission</h3>
                    <p class="text-gray-600 dark:text-gray-300">To empower individuals and organizations to make a difference through seamless and secure donations.</p>
                </div>
                <div class="text-center p-6 rounded-xl bg-gray-50 dark:bg-gray-700">
                    <div class="w-16 h-16 bg-primary-500 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-3">Our Community</h3>
                    <p class="text-gray-600 dark:text-gray-300">We are a growing network of donors, volunteers, and partners committed to spreading kindness and hope.</p>
                </div>
                <div class="text-center p-6 rounded-xl bg-gray-50 dark:bg-gray-700">
                    <div class="w-16 h-16 bg-primary-500 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-globe-asia text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-3">Our Impact</h3>
                    <p class="text-gray-600 dark:text-gray-300">Every donation helps fund vital campaigns, support communities, and change lives for the better.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-primary-500 text-white dark:bg-gray-900 dark:text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Ready to Make a Difference?</h2>
            <p class="text-primary-100 max-w-2xl mx-auto mb-8">Join our community of changemakers today. Whether you want to start a campaign or support one, your actions create real impact.</p>
            <div class="flex flex-col sm:flex-row justify-center space-y-3 sm:space-y-0 sm:space-x-4">
                <button onclick="window.location.href='donasi.html'" class="px-6 py-3 border border-white text-white rounded-lg font-medium hover:bg-primary-600 transition">Donate Now</button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-12 dark:bg-gray-900 dark:text-gray-300">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 rounded-full bg-primary-500 flex items-center justify-center text-white font-bold text-xl">G</div>
                        <span class="text-xl font-bold text-white">GiveHope</span>
                    </div>
                    <p class="mb-4">Making the world a better place through the power of collective giving.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-500 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-500 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-500 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-500 transition">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-white font-bold text-lg mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-primary-400 transition">Home</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">About Us</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">Campaigns</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">How It Works</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">Contact</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-white font-bold text-lg mb-4">Support</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-primary-400 transition">Help Center</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">FAQs</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">Trust & Safety</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-white font-bold text-lg mb-4">Contact Us</h3>
                    <ul class="space-y-2">
                        <li class="flex items-start space-x-2">
                            <i class="fas fa-map-marker-alt mt-1"></i>
                            <span>123 Charity St, Hope City, HC 12345</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fas fa-phone-alt"></i>
                            <span>(123) 456-7890</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fas fa-envelope"></i>
                            <span>support@givehope.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                <p>&copy; 2023 GiveHope. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div id="login-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden dark:bg-black dark:bg-opacity-70">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl w-full max-w-md mx-4">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold">Log in</h3>
                    <button onclick="closeModal('login-modal')" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form>
                    <div class="mb-4">
                        <label for="login-email" class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" id="login-email" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700">
                    </div>
                    
                    <div class="mb-6">
                        <label for="login-password" class="block text-sm font-medium mb-1">Password</label>
                        <input type="password" id="login-password" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700">
                        <div class="flex justify-end mt-1">
                            <a href="#" class="text-sm text-primary-600 dark:text-primary-400 hover:underline">Forgot password?</a>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full py-2 bg-primary-500 text-white rounded-lg font-medium hover:bg-primary-600 transition mb-4">Log in</button>
                    
                    <div class="flex items-center mb-6">
                        <div class="flex-1 border-t border-gray-300 dark:border-gray-600"></div>
                        <span class="px-4 text-gray-500 dark:text-gray-400">or</span>
                        <div class="flex-1 border-t border-gray-300 dark:border-gray-600"></div>
                    </div>
                    
                    <button type="button" class="w-full py-2 border border-gray-300 dark:border-gray-600 rounded-lg font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition mb-4 flex items-center justify-center">
                        <i class="fab fa-google mr-2 text-red-500"></i>
                        Continue with Google
                    </button>
                    
                    <div class="text-center text-sm">
                        <span class="text-gray-600 dark:text-gray-300">Don't have an account?</span>
                        <a href="#" onclick="closeModal('login-modal'); openModal('register-modal')" class="text-primary-600 dark:text-primary-400 hover:underline ml-1">Sign up</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div id="register-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden dark:bg-black dark:bg-opacity-70">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl w-full max-w-md mx-4">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold">Create an account</h3>
                    <button onclick="closeModal('register-modal')" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form>
                    <div class="mb-4">
                        <label for="register-name" class="block text-sm font-medium mb-1">Full Name</label>
                        <input type="text" id="register-name" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700">
                    </div>
                    
                    <div class="mb-4">
                        <label for="register-email" class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" id="register-email" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700">
                    </div>
                    
                    <div class="mb-6">
                        <label for="register-password" class="block text-sm font-medium mb-1">Password</label>
                        <input type="password" id="register-password" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700">
                    </div>
                    
                    <div class="flex items-center mb-6">
                        <input type="checkbox" id="register-terms" class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 rounded focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="register-terms" class="ml-2 text-sm text-gray-600 dark:text-gray-300">
                            I agree to the <a href="#" class="text-primary-600 dark:text-primary-400 hover:underline">Terms and Conditions</a>
                        </label>
                    </div>
                    
                    <button type="submit" class="w-full py-2 bg-primary-500 text-white rounded-lg font-medium hover:bg-primary-600 transition mb-4">Create account</button>
                    
                    <div class="flex items-center mb-6">
                        <div class="flex-1 border-t border-gray-300 dark:border-gray-600"></div>
                        <span class="px-4 text-gray-500 dark:text-gray-400">or</span>
                        <div class="flex-1 border-t border-gray-300 dark:border-gray-600"></div>
                    </div>
                    
                    <button type="button" class="w-full py-2 border border-gray-300 dark:border-gray-600 rounded-lg font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition mb-4 flex items-center justify-center">
                        <i class="fab fa-google mr-2 text-red-500"></i>
                        Continue with Google
                    </button>
                    
                    <div class="text-center text-sm">
                        <span class="text-gray-600 dark:text-gray-300">Already have an account?</span>
                        <a href="#" onclick="closeModal('register-modal'); openModal('login-modal')" class="text-primary-600 dark:text-primary-400 hover:underline ml-1">Log in</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Donate Modal -->
    <div id="donate-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden dark:bg-black dark:bg-opacity-70">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl w-full max-w-md mx-4">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold">Make a Donation</h3>
                    <button onclick="closeModal('donate-modal')" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="mb-6">
                    <h4 class="font-bold text-lg mb-2">Help Sarah Beat Cancer</h4>
                    <div class="progress-bar w-full mb-2">
                        <div class="progress-fill" style="width: 45%"></div>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="font-medium">$9,000 raised</span>
                        <span class="text-gray-500 dark:text-gray-400">of $20,000</span>
                    </div>
                </div>
                
                <form>
                    <div class="mb-6">
                        <h5 class="font-medium mb-3">Select donation amount</h5>
                        <div class="grid grid-cols-3 gap-3">
                            <button type="button" class="donation-amount py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 transition" data-amount="10">$10</button>
                            <button type="button" class="donation-amount py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 transition" data-amount="25">$25</button>
                            <button type="button" class="donation-amount py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 transition" data-amount="50">$50</button>
                            <button type="button" class="donation-amount py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 transition" data-amount="100">$100</button>
                            <button type="button" class="donation-amount py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 transition" data-amount="250">$250</button>
                            <button type="button" class="donation-amount py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 transition" data-amount="500">$500</button>
                        </div>
                    </div>
                    
                    <div class="mb-4 relative">
                        <input type="number" id="donation-custom" class="donation-input w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700" placeholder=" ">
                        <label for="donation-custom" class="donation-label absolute left-4 top-3 text-gray-500 dark:text-gray-400 transition-all duration-200">Custom amount ($)</label>
                    </div>
                    
                    <div class="mb-4">
                        <label for="donation-name" class="block text-sm font-medium mb-1">Name (optional)</label>
                        <input type="text" id="donation-name" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700" placeholder="Your name">
                    </div>
                    
                    <div class="mb-6">
                        <label for="donation-message" class="block text-sm font-medium mb-1">Message (optional)</label>
                        <textarea id="donation-message" rows="3" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700" placeholder="Words of encouragement"></textarea>
                    </div>
                    
                    <div class="mb-6">
                        <h5 class="font-medium mb-3">Payment method</h5>
                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" class="payment-method py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 transition flex items-center justify-center">
                                <i class="fab fa-cc-visa text-xl text-blue-500 mr-2"></i>
                                Card
                            </button>
                            <button type="button" class="payment-method py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 transition flex items-center justify-center">
                                <i class="fab fa-paypal text-xl text-blue-400 mr-2"></i>
                                PayPal
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full py-3 bg-primary-500 text-white rounded-lg font-medium hover:bg-primary-600 transition flex items-center justify-center">
                        <i class="fas fa-lock mr-2"></i>
                        Donate Securely
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Campaign Detail Modal -->
    <div id="campaign-modal" class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 hidden dark:bg-black dark:bg-opacity-70">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl w-full max-w-4xl">
                <div class="relative">
                    <div class="h-64 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1573497491208-6b1acb260507?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Campaign" class="w-full h-full object-cover">
                    </div>
                    <button onclick="closeModal('campaign-modal')" class="absolute top-4 right-4 p-2 rounded-full bg-white/80 dark:bg-gray-700/80 backdrop-blur-md hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="p-6">
                    <div class="flex items-center space-x-2 mb-3">
                        <span class="px-3 py-1 bg-primary-100 dark:bg-gray-700 text-primary-600 dark:text-primary-400 text-sm rounded-full">Medical</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">3 days left</span>
                    </div>
                    
                    <h2 class="text-3xl font-bold mb-4">Help Sarah Beat Cancer</h2>
                    
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 rounded-full overflow-hidden mr-3">
                            <img src="https://randomuser.me/api/portraits/women/12.jpg" alt="Organizer" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <div class="font-medium">Organized by Emily Johnson</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Friend of Sarah</div>
                        </div>
                    </div>
                    
                    <div class="progress-bar w-full mb-4">
                        <div class="progress-fill" style="width: 45%"></div>
                    </div>
                    
                    <div class="flex justify-between mb-8">
                        <div>
                            <div class="text-2xl font-bold">$9,000</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">raised</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold">45%</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">of $20,000 goal</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold">127</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">donations</div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="md:col-span-2">
                            <h3 class="font-bold text-xl mb-3">Story</h3>
                            <div class="prose dark:prose-invert max-w-none">
                                <p>Sarah is a 32-year-old mother of two beautiful children, ages 4 and 6. Earlier this year, she was diagnosed with stage 4 breast cancer that has metastasized to her liver and bones.</p>
                                <p>Despite the devastating diagnosis, Sarah remains hopeful and determined to fight for her life. She's undergoing an aggressive treatment plan that includes chemotherapy, radiation, and immunotherapy.</p>
                                <p>The medical bills are piling up quickly, and Sarah's insurance only covers a portion of the costs. Her husband has taken on extra work, but it's not enough to cover the mounting expenses.</p>
                                <p>Your donation will help cover:</p>
                                <ul>
                                    <li>Chemotherapy treatments ($8,000 per session)</li>
                                    <li>Immunotherapy drugs ($12,000 per month)</li>
                                    <li>Radiation therapy ($5,000 per session)</li>
                                    <li>Pain management medications ($1,200 per month)</li>
                                    <li>Travel expenses to the cancer center ($500 per week)</li>
                                </ul>
                                <p>Every dollar brings Sarah one step closer to beating this disease and being there for her children as they grow up. Thank you for your generosity and support during this difficult time.</p>
                            </div>
                        </div>
                        
                        <div>
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6 sticky top-6">
                                <h3 class="font-bold text-xl mb-4">Support this campaign</h3>
                                <button onclick="closeModal('campaign-modal'); openModal('donate-modal')" class="w-full py-3 bg-primary-500 text-white rounded-lg font-medium hover:bg-primary-600 transition mb-4">Donate Now</button>
                                
                                <div class="mb-6">
                                    <h4 class="font-medium mb-2">Share this campaign</h4>
                                    <div class="flex space-x-2">
                                        <a href="#" class="w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center hover:bg-primary-500 hover:text-white transition">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="#" class="w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center hover:bg-primary-500 hover:text-white transition">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                        <a href="#" class="w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center hover:bg-primary-500 hover:text-white transition">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                        <a href="#" class="w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center hover:bg-primary-500 hover:text-white transition">
                                            <i class="fas fa-link"></i>
                                        </a>
                                    </div>
                                </div>
                                
                                <div>
                                    <h4 class="font-medium mb-2">QR Code</h4>
                                    <div class="bg-white dark:bg-gray-600 p-3 rounded-lg inline-block">
                                        <div class="w-32 h-32 bg-gray-200 flex items-center justify-center">
                                            <i class="fas fa-qrcode text-4xl text-gray-400"></i>
                                        </div>
                                    </div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Scan to share this campaign</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-8">
                        <h3 class="font-bold text-xl mb-4">Updates (3)</h3>
                        <div class="space-y-4">
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-5">
                                <div class="flex items-center mb-3">
                                    <div class="w-8 h-8 rounded-full bg-primary-500 text-white flex items-center justify-center mr-3">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium">Emily Johnson</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">2 days ago</div>
                                    </div>
                                </div>
                                <p class="text-gray-700 dark:text-gray-300">Thank you everyone for your incredible support! We've reached 45% of our goal in just one week. Sarah is overwhelmed by your generosity and sends her deepest thanks.</p>
                            </div>
                            
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-5">
                                <div class="flex items-center mb-3">
                                    <div class="w-8 h-8 rounded-full bg-primary-500 text-white flex items-center justify-center mr-3">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium">Sarah Thompson</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">5 days ago</div>
                                    </div>
                                </div>
                                <p class="text-gray-700 dark:text-gray-300">I started my first round of chemotherapy yesterday. It was tough, but knowing so many people are supporting me gives me strength. Thank you from the bottom of my heart.</p>
                            </div>
                            
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-5">
                                <div class="flex items-center mb-3">
                                    <div class="w-8 h-8 rounded-full bg-primary-500 text-white flex items-center justify-center mr-3">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium">Emily Johnson</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">1 week ago</div>
                                    </div>
                                </div>
                                <p class="text-gray-700 dark:text-gray-300">We've just launched this campaign to help my dear friend Sarah in her fight against cancer. Please share widely and consider donating if you can. Every little bit helps!</p>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="font-bold text-xl mb-4">Supporters (127)</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                                <div class="flex items-center mb-2">
                                    <div class="w-8 h-8 rounded-full bg-primary-100 dark:bg-gray-600 text-primary-600 dark:text-primary-400 flex items-center justify-center mr-2">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="font-medium">Anonymous</div>
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Donated $500</div>
                                <p class="text-sm text-gray-700 dark:text-gray-300">"Stay strong Sarah! You've got this!"</p>
                            </div>
                            
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                                <div class="flex items-center mb-2">
                                    <div class="w-8 h-8 rounded-full bg-primary-100 dark:bg-gray-600 text-primary-600 dark:text-primary-400 flex items-center justify-center mr-2">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="font-medium">Michael R.</div>
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Donated $250</div>
                                <p class="text-sm text-gray-700 dark:text-gray-300">"Praying for your recovery."</p>
                            </div>
                            
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                                <div class="flex items-center mb-2">
                                    <div class="w-8 h-8 rounded-full bg-primary-100 dark:bg-gray-600 text-primary-600 dark:text-primary-400 flex items-center justify-center mr-2">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="font-medium">Lisa M.</div>
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Donated $100</div>
                                <p class="text-sm text-gray-700 dark:text-gray-300">"From one mom to another - you're an inspiration!"</p>
                            </div>
                        </div>
                        
                        <button class="w-full py-2 border border-gray-300 dark:border-gray-600 rounded-lg font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition mt-6">
                            See all supporters
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>