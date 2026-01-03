<x-layout-normal>
    <!-- Hero Section -->
    <section id="home" class="min-h-screen pt-32 pb-20 relative overflow-hidden">
        <!-- Background grid pattern -->
        <div class="absolute inset-0 bg-grid-pattern opacity-20"></div>
        
        <!-- Animated background elements -->
        <div class="absolute top-1/4 left-10 w-96 h-96 bg-electric opacity-5 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-1/4 right-10 w-96 h-96 bg-neon opacity-5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="animate-slide-in-left">
                    <div class="mb-6">
                        <span class="inline-block px-4 py-2 bg-gunmetal rounded-full text-electric font-tech text-sm tracking-widest">LIMITED EDITION</span>
                    </div>
                    
                    <h1 class="text-5xl md:text-7xl font-display font-bold mb-6 leading-tight">
                        <span class="text-platinum">REDEFINE</span>
                        <span class="block text-electric animate-neon-glow">THE SKY</span>
                    </h1>
                    
                    <p class="text-xl text-silver mb-10 max-w-2xl">
                        Introducing <span class="font-bold text-electric">NIGHTWING X1</span> - The pinnacle of aerial technology. Engineered for professionals who demand uncompromising performance and stealth design.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row space-y-6 sm:space-y-0 sm:space-x-8">
                        <button class="px-10 py-5 bg-gradient-to-r from-electric to-neon text-electric font-bold text-xl rounded-xl hover:opacity-90 transition-all duration-300 transform hover:scale-105 flex items-center justify-center">
                            <i class="fas fa-gem mr-3 text-electric"></i> PRE-ORDER - $2,999
                        </button>
                        <button class="px-10 py-5 glass-card border border-electric/30 text-electric font-bold text-xl rounded-xl hover:bg-electric/10 transition-all duration-300 flex items-center justify-center">
                            <i class="fas fa-play-circle mr-3"></i> WATCH TRAILER
                        </button>
                    </div>
                    
                    <div class="mt-16 grid grid-cols-3 gap-8">
                        <div class="text-center">
                            <div class="text-4xl font-tech font-bold text-electric mb-2">50<span class="text-2xl">min</span></div>
                            <p class="text-silver text-sm tracking-wider">FLIGHT TIME</p>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-tech font-bold text-electric mb-2">8<span class="text-2xl">K</span></div>
                            <p class="text-silver text-sm tracking-wider">CINEMA CAMERA</p>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-tech font-bold text-electric mb-2">12<span class="text-2xl">km</span></div>
                            <p class="text-silver text-sm tracking-wider">RANGE</p>
                        </div>
                    </div>
                </div>
                
                <div class="animate-slide-in-right">
                    <div class="relative">
                        <div class="gradient-border shine-overlay">
                            <img src="https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                 alt="NIGHTWING X1 Drone" 
                                 class="w-full rounded-xl">
                        </div>
                        
                        <!-- Floating tech specs -->
                        <div class="absolute -top-6 -left-6 glass-card p-4 rounded-xl">
                            <div class="text-electric font-tech text-sm">CARBON FIBER</div>
                            <div class="text-platinum text-xs">CONSTRUCTION</div>
                        </div>
                        
                        <div class="absolute -bottom-6 -right-6 glass-card p-4 rounded-xl">
                            <div class="text-electric font-tech text-sm">360°</div>
                            <div class="text-platinum text-xs">OBSTACLE SENSING</div>
                        </div>
                        
                        <!-- Animated glow effect -->
                        <div class="absolute -inset-4 bg-radial-gradient rounded-3xl -z-10 animate-pulse-glow"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Scroll indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
            <div class="text-electric text-center">
                <span class="block text-sm mb-2 tracking-widest">EXPLORE</span>
                <i class="fas fa-chevron-down text-xl"></i>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-onyx relative">
        <div class="container mx-auto px-6">
            <div class="text-center mb-20 animate-slide-up">
                <h2 class="text-4xl md:text-5xl font-display font-bold mb-6">
                    <span class="text-platinum">CUTTING-EDGE</span>
                    <span class="block text-electric">TECHNOLOGY</span>
                </h2>
                <p class="text-xl text-silver max-w-3xl mx-auto">
                    Engineered with proprietary technology that redefines what's possible in aerial cinematography.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Feature 1 -->
                <div class="product-card glass-card p-8 rounded-2xl animate-slide-up" style="animation-delay: 0.1s">
                    <div class="w-20 h-20 bg-gradient-to-br from-electric to-transparent rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-eye text-3xl text-electric"></i>
                    </div>
                    <h3 class="text-2xl font-display font-bold text-platinum mb-4">OMNIVISION SENSING</h3>
                    <p class="text-silver mb-6">
                        8-directional obstacle sensing with AI-powered prediction for flawless autonomous flight in complex environments.
                    </p>
                    <div class="pt-6 border-t border-gunmetal">
                        <div class="flex justify-between text-sm">
                            <span class="text-silver">Detection Range</span>
                            <span class="text-electric font-tech">200m</span>
                        </div>
                    </div>
                </div>
                
                <!-- Feature 2 -->
                <div class="product-card glass-card p-8 rounded-2xl animate-slide-up" style="animation-delay: 0.2s">
                    <div class="w-20 h-20 bg-gradient-to-br from-neon to-transparent rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-camera text-3xl text-neon"></i>
                    </div>
                    <h3 class="text-2xl font-display font-bold text-platinum mb-4">8K HASSELBLAD CAMERA</h3>
                    <p class="text-silver mb-6">
                        Professional-grade 1-inch CMOS sensor with Hasselblad Natural Colour Solution for cinema-quality aerial footage.
                    </p>
                    <div class="pt-6 border-t border-gunmetal">
                        <div class="flex justify-between text-sm">
                            <span class="text-silver">Aperture</span>
                            <span class="text-neon font-tech">f/2.8 - f/11</span>
                        </div>
                    </div>
                </div>
                
                <!-- Feature 3 -->
                <div class="product-card glass-card p-8 rounded-2xl animate-slide-up" style="animation-delay: 0.3s">
                    <div class="w-20 h-20 bg-gradient-to-br from-gold to-transparent rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-bolt text-3xl text-gold"></i>
                    </div>
                    <h3 class="text-2xl font-display font-bold text-platinum mb-4">QUANTUM TRANSMISSION</h3>
                    <p class="text-silver mb-6">
                        Proprietary transmission system delivers zero-latency 1080p live feed up to 12km with military-grade encryption.
                    </p>
                    <div class="pt-6 border-t border-gunmetal">
                        <div class="flex justify-between text-sm">
                            <span class="text-silver">Latency</span>
                            <span class="text-gold font-tech">28ms</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Drone Showcase -->
    <section class="py-20 relative overflow-hidden">
        <!-- Background elements -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-electric to-transparent"></div>
        <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-neon to-transparent"></div>
        
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-slide-up">
                <h2 class="text-4xl md:text-5xl font-display font-bold mb-6">
                    <span class="text-electric">STEALTH</span>
                    <span class="text-platinum"> DESIGN</span>
                </h2>
                <p class="text-xl text-silver max-w-3xl mx-auto">
                    Aesthetic meets function with our matte black carbon fiber construction and integrated LED navigation system.
                </p>
            </div>
            
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="animate-slide-in-left">
                    <div class="glass-card p-8 rounded-2xl mb-8">
                        <h3 class="text-2xl font-display font-bold text-platinum mb-4">CARBON FIBER MONOCOQUE</h3>
                        <p class="text-silver mb-6">
                            Lightweight yet incredibly durable carbon fiber unibody construction reduces weight by 30% while increasing structural integrity.
                        </p>
                        <div class="flex items-center text-electric">
                            <span class="mr-2 font-tech">Weight: 890g</span>
                            <div class="h-1 flex-grow bg-gunmetal rounded-full overflow-hidden">
                                <div class="h-full bg-electric w-3/4"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="glass-card p-8 rounded-2xl">
                        <h3 class="text-2xl font-display font-bold text-platinum mb-4">INTELLIGENT LED SYSTEM</h3>
                        <p class="text-silver mb-6">
                            Customizable RGB LEDs provide orientation awareness and create stunning visual effects for night operations.
                        </p>
                        <div class="flex space-x-4">
                            <div class="w-10 h-10 rounded-full bg-electric"></div>
                            <div class="w-10 h-10 rounded-full bg-neon"></div>
                            <div class="w-10 h-10 rounded-full bg-gold"></div>
                            <div class="w-10 h-10 rounded-full bg-silver"></div>
                        </div>
                    </div>
                </div>
                
                <div class="animate-slide-in-right">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1506947411486-9e2a3c8f2e2c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                             alt="NIGHTWING X1 Drone Closeup" 
                             class="w-full rounded-2xl shadow-2xl">
                        
                        <!-- Floating element -->
                        <div class="absolute -bottom-6 -right-6 glass-card p-6 rounded-xl">
                            <div class="text-center">
                                <div class="text-3xl font-tech font-bold text-electric">0.68</div>
                                <div class="text-platinum text-sm tracking-wider">DRAG COEFFICIENT</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Specifications Table -->
    <section id="specs" class="py-20 bg-onyx">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-slide-up">
                <h2 class="text-4xl md:text-5xl font-display font-bold mb-6">
                    <span class="text-platinum">TECHNICAL</span>
                    <span class="block text-electric">SPECIFICATIONS</span>
                </h2>
                <p class="text-xl text-silver max-w-3xl mx-auto">
                    Every component engineered for maximum performance and reliability.
                </p>
            </div>
            
            <div class="glass-card rounded-2xl overflow-hidden animate-slide-up">
                <div class="grid md:grid-cols-2 lg:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-gunmetal">
                    <div class="p-10 text-center hover:bg-charcoal transition-colors duration-300">
                        <div class="text-5xl font-tech font-bold text-electric mb-2">50</div>
                        <p class="text-platinum text-lg mb-2">MINUTES</p>
                        <p class="text-silver text-sm">Max Flight Time</p>
                    </div>
                    
                    <div class="p-10 text-center hover:bg-charcoal transition-colors duration-300">
                        <div class="text-5xl font-tech font-bold text-electric mb-2">72</div>
                        <p class="text-platinum text-lg mb-2">MPH</p>
                        <p class="text-silver text-sm">Max Speed (Sport)</p>
                    </div>
                    
                    <div class="p-10 text-center hover:bg-charcoal transition-colors duration-300">
                        <div class="text-5xl font-tech font-bold text-electric mb-2">8</div>
                        <p class="text-platinum text-lg mb-2">K VIDEO</p>
                        <p class="text-silver text-sm">Max Resolution</p>
                    </div>
                    
                    <div class="p-10 text-center hover:bg-charcoal transition-colors duration-300">
                        <div class="text-5xl font-tech font-bold text-electric mb-2">-30°</div>
                        <p class="text-platinum text-lg mb-2">TO 60°C</p>
                        <p class="text-silver text-sm">Operating Temperature</p>
                    </div>
                </div>
                
                <!-- Detailed specs -->
                <div class="border-t border-gunmetal p-10">
                    <div class="grid md:grid-cols-2 gap-10">
                        <div>
                            <h3 class="text-2xl font-display font-bold text-platinum mb-6">CAMERA SYSTEM</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between border-b border-gunmetal pb-3">
                                    <span class="text-silver">Sensor Size</span>
                                    <span class="text-electric font-tech">1-inch CMOS</span>
                                </div>
                                <div class="flex justify-between border-b border-gunmetal pb-3">
                                    <span class="text-silver">Effective Pixels</span>
                                    <span class="text-electric font-tech">48 MP</span>
                                </div>
                                <div class="flex justify-between border-b border-gunmetal pb-3">
                                    <span class="text-silver">ISO Range</span>
                                    <span class="text-electric font-tech">100-25600</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-silver">Video Formats</span>
                                    <span class="text-electric font-tech">H.265, ProRes</span>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="text-2xl font-display font-bold text-platinum mb-6">FLIGHT PERFORMANCE</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between border-b border-gunmetal pb-3">
                                    <span class="text-silver">Max Ascent Speed</span>
                                    <span class="text-electric font-tech">8 m/s</span>
                                </div>
                                <div class="flex justify-between border-b border-gunmetal pb-3">
                                    <span class="text-silver">Max Descent Speed</span>
                                    <span class="text-electric font-tech">6 m/s</span>
                                </div>
                                <div class="flex justify-between border-b border-gunmetal pb-3">
                                    <span class="text-silver">Max Wind Resistance</span>
                                    <span class="text-electric font-tech">15 m/s</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-silver">Hovering Accuracy</span>
                                    <span class="text-electric font-tech">±0.1 m</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 relative overflow-hidden">
        <!-- Background gradient -->
        <div class="absolute inset-0 bg-gradient-to-br from-electric/10 via-transparent to-neon/10"></div>
        
        <div class="container mx-auto px-6 text-center relative z-10">
            <div class="max-w-4xl mx-auto animate-slide-up">
                <h2 class="text-4xl md:text-5xl font-display font-bold mb-8">
                    <span class="text-platinum">LIMITED PRODUCTION.</span>
                    <span class="block text-electric">UNLIMITED POTENTIAL.</span>
                </h2>
                <p class="text-xl text-silver mb-12 max-w-3xl mx-auto">
                    Only 500 NIGHTWING X1 units will be produced in the inaugural series. Each includes a numbered titanium plaque and lifetime premium support.
                </p>
                
                <div class="glass-card p-10 rounded-2xl max-w-2xl mx-auto mb-12">
                    <div class="flex flex-col md:flex-row items-center justify-between mb-8">
                        <div class="text-left mb-6 md:mb-0">
                            <h3 class="text-2xl font-display font-bold text-platinum mb-2">NIGHTWING X1</h3>
                            <p class="text-silver">Limited Edition Carbon Fiber</p>
                        </div>
                        <div class="text-right">
                            <div class="text-4xl font-tech font-bold text-electric">$2,999</div>
                            <div class="text-silver text-sm">+ worldwide shipping</div>
                        </div>
                    </div>
                    
                    <div class="mb-8">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-silver">Units Reserved</span>
                            <span class="text-electric font-tech">427/500</span>
                        </div>
                        <div class="h-2 bg-gunmetal rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-electric to-neon" style="width: 85%"></div>
                        </div>
                    </div>
                    
                    <button class="w-full py-5 bg-gradient-to-r from-electric to-neon text-black font-bold text-xl rounded-xl hover:opacity-90 transition-all duration-300 transform hover:scale-[1.02]">
                        <i class="fas fa-lock mr-3"></i> SECURE YOUR NIGHTWING X1
                    </button>
                </div>
                
                <div class="flex flex-wrap justify-center gap-8 text-silver text-sm">
                    <div class="flex items-center">
                        <i class="fas fa-shield-alt text-electric mr-3"></i>
                        <span>3-Year Warranty</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-shipping-fast text-electric mr-3"></i>
                        <span>Free Worldwide Shipping</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-exchange-alt text-electric mr-3"></i>
                        <span>30-Day Return Policy</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- JavaScript -->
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
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Animate elements on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.animate-slide-up, .animate-slide-in-left, .animate-slide-in-right');
            
            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.2;
                
                if(elementPosition < screenPosition) {
                    element.style.opacity = '1';
                    element.style.transform = 'translate(0)';
                }
            });
        }
        
        // Set initial state for animated elements
        document.querySelectorAll('.animate-slide-up').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        });
        
        document.querySelectorAll('.animate-slide-in-left').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateX(-30px)';
            el.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        });
        
        document.querySelectorAll('.animate-slide-in-right').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateX(30px)';
            el.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        });
        
        // Run on load and scroll
        window.addEventListener('load', animateOnScroll);
        window.addEventListener('scroll', animateOnScroll);
        
        // Pre-order button interaction
        document.querySelectorAll('button').forEach(button => {
            if(button.textContent.includes('PRE-ORDER')) {
                button.addEventListener('click', function() {
                    // Animation effect
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                    
                    // In a real app, this would open a checkout modal
                    alert('NIGHTWING X1 Pre-order\n\nIn a real application, this would open a checkout process.\n\nLimited Edition: $2,999');
                });
            }
        });
        
        // Create floating tech specs for background
        function createFloatingElements() {
            const container = document.body;
            const specs = ['8K', '50min', '12km', '48MP', '72mph', '360°'];
            
            for(let i = 0; i < 15; i++) {
                const element = document.createElement('div');
                element.className = 'absolute text-sm font-tech text-electric/20 pointer-events-none';
                element.textContent = specs[Math.floor(Math.random() * specs.length)];
                
                // Random position
                const left = Math.random() * 100;
                const top = Math.random() * 100;
                const size = Math.random() * 20 + 10;
                const duration = Math.random() * 20 + 20;
                const delay = Math.random() * 5;
                
                element.style.left = `${left}%`;
                element.style.top = `${top}%`;
                element.style.fontSize = `${size}px`;
                element.style.animation = `float ${duration}s ease-in-out infinite`;
                element.style.animationDelay = `${delay}s`;
                
                container.appendChild(element);
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            createFloatingElements();
            animateOnScroll();
        });
    </script>
</x-layout-normal>