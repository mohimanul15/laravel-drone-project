<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyVue Pro - Revolutionary Drone Technology</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#3b82f6',
                        'primary-dark': '#1d4ed8',
                        'secondary': '#0f172a',
                        'accent': '#f59e0b',
                    },
                    fontFamily: {
                        'heading': ['Montserrat', 'sans-serif'],
                        'body': ['Roboto', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'slide-up': 'slideUp 0.8s ease-out',
                        'slide-in-left': 'slideInLeft 0.8s ease-out',
                        'slide-in-right': 'slideInRight 0.8s ease-out',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(30px)', opacity: 0 },
                            '100%': { transform: 'translateY(0)', opacity: 1 },
                        },
                        slideInLeft: {
                            '0%': { transform: 'translateX(-30px)', opacity: 0 },
                            '100%': { transform: 'translateX(0)', opacity: 1 },
                        },
                        slideInRight: {
                            '0%': { transform: 'translateX(30px)', opacity: 0 },
                            '100%': { transform: 'translateX(0)', opacity: 1 },
                        },
                    },
                }
            }
        }
    </script>
    <style>
        html {
            scroll-behavior: smooth;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
        }
        
        .drone-shadow {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            transition: transform 0.3s ease;
        }
        
        .parallax {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
    </style>
</head>
<body class="font-body text-gray-800 bg-gray-50">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-white/90 backdrop-blur-sm z-50 shadow-sm">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center">
                    <i class="fas fa-drone text-white text-xl"></i>
                </div>
                <span class="text-2xl font-heading font-bold text-secondary">SkyVue <span class="text-primary">Pro</span></span>
            </div>
            
            <div class="hidden md:flex space-x-8">
                <a href="#home" class="font-medium hover:text-primary transition-colors">Home</a>
                <a href="#features" class="font-medium hover:text-primary transition-colors">Features</a>
                <a href="#specs" class="font-medium hover:text-primary transition-colors">Specifications</a>
                <a href="#gallery" class="font-medium hover:text-primary transition-colors">Gallery</a>
                <a href="#testimonials" class="font-medium hover:text-primary transition-colors">Reviews</a>
            </div>
            
            <div class="flex items-center space-x-4">
                <button class="hidden md:inline-block px-6 py-2 bg-primary hover:bg-primary-dark text-white font-medium rounded-full transition-colors duration-300">
                    Pre-order Now
                </button>
                <button id="mobile-menu-button" class="md:hidden text-secondary">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile menu -->
        <div id="mobile-menu" class="md:hidden hidden bg-white border-t">
            <div class="container mx-auto px-6 py-4 flex flex-col space-y-4">
                <a href="#home" class="font-medium hover:text-primary transition-colors py-2">Home</a>
                <a href="#features" class="font-medium hover:text-primary transition-colors py-2">Features</a>
                <a href="#specs" class="font-medium hover:text-primary transition-colors py-2">Specifications</a>
                <a href="#gallery" class="font-medium hover:text-primary transition-colors py-2">Gallery</a>
                <a href="#testimonials" class="font-medium hover:text-primary transition-colors py-2">Reviews</a>
                <button class="px-6 py-3 bg-primary hover:bg-primary-dark text-white font-medium rounded-full transition-colors duration-300 w-full">
                    Pre-order Now
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-gradient pt-24 overflow-hidden">
        <div class="container mx-auto px-6 py-12 md:py-24">
            <div class="flex flex-col lg:flex-row items-center">
                <div class="lg:w-1/2 mb-12 lg:mb-0 animate-slide-in-left">
                    <h1 class="text-4xl md:text-6xl font-heading font-bold text-white leading-tight mb-6">
                        Experience the Sky Like <span class="text-accent">Never Before</span>
                    </h1>
                    <p class="text-xl text-gray-300 mb-8">
                        SkyVue Pro combines cutting-edge technology with intuitive controls to deliver the ultimate drone experience for professionals and enthusiasts alike.
                    </p>
                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-6">
                        <button class="px-8 py-4 bg-accent hover:bg-yellow-500 text-secondary font-bold rounded-full text-lg transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-shopping-cart mr-2"></i> Order Now - $1,299
                        </button>
                        <button class="px-8 py-4 bg-transparent border-2 border-white hover:bg-white/10 text-white font-bold rounded-full text-lg transition-colors duration-300">
                            <i class="fas fa-play-circle mr-2"></i> Watch Demo
                        </button>
                    </div>
                    
                    <div class="mt-12 grid grid-cols-3 gap-6">
                        <div class="text-center">
                            <p class="text-3xl font-bold text-white">45<span class="text-accent">min</span></p>
                            <p class="text-gray-400">Flight Time</p>
                        </div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-white">8<span class="text-accent">K</span></p>
                            <p class="text-gray-400">Video Resolution</p>
                        </div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-white">10<span class="text-accent">km</span></p>
                            <p class="text-gray-400">Transmission Range</p>
                        </div>
                    </div>
                </div>
                
                <div class="lg:w-1/2 flex justify-center animate-slide-in-right">
                    <div class="relative">
                        <div class="animate-float">
                            <img src="https://images.unsplash.com/photo-1473968512647-3e447244af8f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                 alt="SkyVue Pro Drone" 
                                 class="w-full max-w-lg drone-shadow rounded-2xl">
                        </div>
                        <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-primary/20 animate-pulse-slow"></div>
                        <div class="absolute -bottom-6 -left-6 w-32 h-32 rounded-full bg-accent/20 animate-pulse-slow animation-delay-1000"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Animated background elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
            <div class="absolute top-1/4 left-10 w-4 h-4 rounded-full bg-primary animate-pulse"></div>
            <div class="absolute top-1/3 right-20 w-6 h-6 rounded-full bg-accent animate-pulse animation-delay-500"></div>
            <div class="absolute bottom-1/4 left-1/4 w-3 h-3 rounded-full bg-white animate-pulse animation-delay-700"></div>
            <div class="absolute bottom-1/3 right-1/3 w-5 h-5 rounded-full bg-primary animate-pulse animation-delay-300"></div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-slide-up">
                <h2 class="text-4xl md:text-5xl font-heading font-bold text-secondary mb-6">
                    Revolutionary <span class="text-primary">Features</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    SkyVue Pro is packed with innovative features designed to elevate your aerial photography and videography to new heights.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Feature 1 -->
                <div class="feature-card bg-gray-50 p-8 rounded-2xl shadow-lg border border-gray-100 transition-all duration-300 animate-slide-up" style="animation-delay: 0.1s">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-camera text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-2xl font-heading font-bold text-secondary mb-4">8K Cinema Camera</h3>
                    <p class="text-gray-600 mb-4">
                        Capture stunning 8K video and 48MP photos with the Hasselblad camera. Professional-grade color accuracy and dynamic range.
                    </p>
                    <div class="flex items-center text-primary font-medium">
                        <span>Learn more</span>
                        <i class="fas fa-arrow-right ml-2"></i>
                    </div>
                </div>
                
                <!-- Feature 2 -->
                <div class="feature-card bg-gray-50 p-8 rounded-2xl shadow-lg border border-gray-100 transition-all duration-300 animate-slide-up" style="animation-delay: 0.2s">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-brain text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-2xl font-heading font-bold text-secondary mb-4">AI Obstacle Avoidance</h3>
                    <p class="text-gray-600 mb-4">
                        Advanced omnidirectional obstacle sensing with AI-powered flight assistance for worry-free operation in complex environments.
                    </p>
                    <div class="flex items-center text-primary font-medium">
                        <span>Learn more</span>
                        <i class="fas fa-arrow-right ml-2"></i>
                    </div>
                </div>
                
                <!-- Feature 3 -->
                <div class="feature-card bg-gray-50 p-8 rounded-2xl shadow-lg border border-gray-100 transition-all duration-300 animate-slide-up" style="animation-delay: 0.3s">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-satellite-dish text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-2xl font-heading font-bold text-secondary mb-4">O4 Transmission</h3>
                    <p class="text-gray-600 mb-4">
                        Experience ultra-smooth 1080p/60fps live feed up to 10km away with the new O4 transmission technology.
                    </p>
                    <div class="flex items-center text-primary font-medium">
                        <span>Learn more</span>
                        <i class="fas fa-arrow-right ml-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Specifications Section -->
    <section id="specs" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-slide-up">
                <h2 class="text-4xl md:text-5xl font-heading font-bold text-secondary mb-6">
                    Technical <span class="text-primary">Specifications</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Engineered for performance, reliability, and precision in every flight.
                </p>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden animate-slide-up">
                <div class="grid md:grid-cols-2 lg:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-gray-200">
                    <div class="p-8 text-center">
                        <div class="text-4xl font-bold text-secondary mb-2">45 <span class="text-lg text-primary">min</span></div>
                        <p class="text-gray-600">Max Flight Time</p>
                        <div class="mt-4 text-sm text-gray-500">With intelligent battery management</div>
                    </div>
                    
                    <div class="p-8 text-center">
                        <div class="text-4xl font-bold text-secondary mb-2">68 <span class="text-lg text-primary">mph</span></div>
                        <p class="text-gray-600">Max Speed</p>
                        <div class="mt-4 text-sm text-gray-500">Sport mode enabled</div>
                    </div>
                    
                    <div class="p-8 text-center">
                        <div class="text-4xl font-bold text-secondary mb-2">10 <span class="text-lg text-primary">km</span></div>
                        <p class="text-gray-600">Max Transmission Range</p>
                        <div class="mt-4 text-sm text-gray-500">O4 transmission technology</div>
                    </div>
                    
                    <div class="p-8 text-center">
                        <div class="text-4xl font-bold text-secondary mb-2">-20°C</div>
                        <p class="text-gray-600">Operating Temperature</p>
                        <div class="mt-4 text-sm text-gray-500">To 40°C for extreme conditions</div>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 p-8 grid md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-xl font-heading font-bold text-secondary mb-4">Camera Specifications</h3>
                        <ul class="space-y-3 text-gray-600">
                            <li class="flex justify-between"><span>Sensor</span><span class="font-medium">1-inch CMOS</span></li>
                            <li class="flex justify-between"><span>Effective Pixels</span><span class="font-medium">48 MP</span></li>
                            <li class="flex justify-between"><span>Video Resolution</span><span class="font-medium">8K/30fps, 4K/120fps</span></li>
                            <li class="flex justify-between"><span>Photo Format</span><span class="font-medium">RAW/JPEG</span></li>
                        </ul>
                    </div>
                    
                    <div>
                        <h3 class="text-xl font-heading font-bold text-secondary mb-4">Flight Specifications</h3>
                        <ul class="space-y-3 text-gray-600">
                            <li class="flex justify-between"><span>Max Ascent Speed</span><span class="font-medium">6 m/s</span></li>
                            <li class="flex justify-between"><span>Max Descent Speed</span><span class="font-medium">4 m/s</span></li>
                            <li class="flex justify-between"><span>Max Wind Resistance</span><span class="font-medium">12 m/s</span></li>
                            <li class="flex justify-between"><span>GNSS</span><span class="font-medium">GPS+GLONASS+GALILEO</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-slide-up">
                <h2 class="text-4xl md:text-5xl font-heading font-bold text-secondary mb-6">
                    SkyVue Pro <span class="text-primary">Gallery</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    See the world from a new perspective with breathtaking aerial footage.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="rounded-2xl overflow-hidden shadow-lg group animate-slide-up" style="animation-delay: 0.1s">
                    <div class="h-64 bg-linear-to-r from-primary to-primary-dark relative overflow-hidden">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-play text-white text-5xl opacity-80 group-hover:opacity-100 transition-opacity"></i>
                        </div>
                    </div>
                    <div class="p-6 bg-gray-50">
                        <h3 class="text-xl font-heading font-bold text-secondary mb-2">Mountain Exploration</h3>
                        <p class="text-gray-600">8K footage captured at 4,000m altitude</p>
                    </div>
                </div>
                
                <div class="rounded-2xl overflow-hidden shadow-lg group animate-slide-up" style="animation-delay: 0.2s">
                    <div class="h-64 bg-linear-to-r from-secondary to-gray-800 relative overflow-hidden">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-play text-white text-5xl opacity-80 group-hover:opacity-100 transition-opacity"></i>
                        </div>
                    </div>
                    <div class="p-6 bg-gray-50">
                        <h3 class="text-xl font-heading font-bold text-secondary mb-2">Cityscapes at Dusk</h3>
                        <p class="text-gray-600">Low-light performance showcase</p>
                    </div>
                </div>
                
                <div class="rounded-2xl overflow-hidden shadow-lg group animate-slide-up" style="animation-delay: 0.3s">
                    <div class="h-64 bg-linear-to-r from-accent to-yellow-500 relative overflow-hidden">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-play text-white text-5xl opacity-80 group-hover:opacity-100 transition-opacity"></i>
                        </div>
                    </div>
                    <div class="p-6 bg-gray-50">
                        <h3 class="text-xl font-heading font-bold text-secondary mb-2">Coastal Aerials</h3>
                        <p class="text-gray-600">Dynamic tracking over water surfaces</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 hero-gradient">
        <div class="container mx-auto px-6 text-center">
            <div class="max-w-3xl mx-auto animate-slide-up">
                <h2 class="text-4xl md:text-5xl font-heading font-bold text-white mb-6">
                    Ready to Elevate Your Perspective?
                </h2>
                <p class="text-xl text-gray-300 mb-10">
                    Join thousands of professionals who have chosen SkyVue Pro for their aerial photography and videography needs.
                </p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                    <button class="px-10 py-5 bg-accent hover:bg-yellow-500 text-secondary font-bold rounded-full text-xl transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-shopping-cart mr-3"></i> Order Now - $1,299
                    </button>
                    <button class="px-10 py-5 bg-transparent border-2 border-white hover:bg-white/10 text-white font-bold rounded-full text-xl transition-colors duration-300">
                        <i class="fas fa-question-circle mr-3"></i> Contact Sales
                    </button>
                </div>
                <p class="text-gray-400 mt-8 text-sm">
                    <i class="fas fa-shield-alt mr-2"></i> 2-year warranty included • 30-day money-back guarantee
                </p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-secondary text-white py-12">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-8 md:mb-0">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center">
                            <i class="fas fa-drone text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-heading font-bold">SkyVue <span class="text-primary">Pro</span></span>
                    </div>
                    <p class="text-gray-400">Revolutionizing aerial photography since 2023</p>
                </div>
                
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <i class="fab fa-youtube text-xl"></i>
                    </a>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-10 pt-8 text-center text-gray-500 text-sm">
                <p>&copy; 2023 SkyVue Pro. All rights reserved. | Designed for Laravel Blade + Tailwind CSS</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript for animations and interactions -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
        
        // Close mobile menu when clicking a link
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', function() {
                document.getElementById('mobile-menu').classList.add('hidden');
            });
        });
        
        // Add scroll animation to elements
        function checkScroll() {
            const elements = document.querySelectorAll('.animate-on-scroll');
            
            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.2;
                
                if (elementPosition < screenPosition) {
                    element.classList.add('animated');
                }
            });
        }
        
        // Initialize scroll animation
        window.addEventListener('scroll', checkScroll);
        window.addEventListener('load', checkScroll);
        
        // Add hover effect to feature cards
        document.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Simple counter animation for statistics
        function animateCounters() {
            const counters = document.querySelectorAll('.counter');
            
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const increment = target / 100;
                let current = 0;
                
                const updateCounter = () => {
                    if (current < target) {
                        current += increment;
                        counter.innerText = Math.ceil(current);
                        setTimeout(updateCounter, 20);
                    } else {
                        counter.innerText = target;
                    }
                };
                
                updateCounter();
            });
        }
        
        // Trigger counter animation when in view
        const observerOptions = {
            threshold: 0.5
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                }
            });
        }, observerOptions);
        
        // Observe the stats section if it exists
        const statsSection = document.getElementById('stats');
        if (statsSection) {
            observer.observe(statsSection);
        }
    </script>
</body>
</html>