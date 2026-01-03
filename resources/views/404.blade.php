<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found | 404 Error</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#8B5CF6',
                        'primary-dark': '#7C3AED',
                        'secondary': '#1F2937',
                        'accent': '#F59E0B',
                        'error': '#EF4444',
                    },
                    fontFamily: {
                        'heading': ['Montserrat', 'sans-serif'],
                        'body': ['Poppins', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-slow': 'float 8s ease-in-out infinite',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'bounce-slow': 'bounce 2s infinite',
                        'spin-slow': 'spin 20s linear infinite',
                        'fade-in': 'fadeIn 1s ease-out',
                        'fade-in-up': 'fadeInUp 1s ease-out',
                        'glitch': 'glitch 2s infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        fadeIn: {
                            '0%': { opacity: 0 },
                            '100%': { opacity: 1 },
                        },
                        fadeInUp: {
                            '0%': { transform: 'translateY(20px)', opacity: 0 },
                            '100%': { transform: 'translateY(0)', opacity: 1 },
                        },
                        glitch: {
                            '0%, 100%': { transform: 'translate(0)' },
                            '10%': { transform: 'translate(-2px, 2px)' },
                            '20%': { transform: 'translate(-2px, -2px)' },
                            '30%': { transform: 'translate(2px, 2px)' },
                            '40%': { transform: 'translate(2px, -2px)' },
                            '50%': { transform: 'translate(-2px, 2px)' },
                            '60%': { transform: 'translate(-2px, -2px)' },
                            '70%': { transform: 'translate(2px, 2px)' },
                            '80%': { transform: 'translate(2px, -2px)' },
                            '90%': { transform: 'translate(0)' },
                        },
                    },
                }
            }
        }
    </script>
    <style>
        body {
            overflow-x: hidden;
        }
        
        .bg-grid-pattern {
            background-image: 
                linear-gradient(to right, rgba(139, 92, 246, 0.1) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(139, 92, 246, 0.1) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        
        .glitch-text {
            position: relative;
            display: inline-block;
        }
        
        .glitch-text::before,
        .glitch-text::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        
        .glitch-text::before {
            left: 2px;
            text-shadow: -2px 0 #ff00ff;
            clip: rect(44px, 450px, 56px, 0);
            animation: glitch-anim 5s infinite linear alternate-reverse;
        }
        
        .glitch-text::after {
            left: -2px;
            text-shadow: -2px 0 #00ffff;
            clip: rect(44px, 450px, 56px, 0);
            animation: glitch-anim2 5s infinite linear alternate-reverse;
        }
        
        @keyframes glitch-anim {
            0% { clip: rect(31px, 9999px, 94px, 0); }
            5% { clip: rect(112px, 9999px, 76px, 0); }
            10% { clip: rect(85px, 9999px, 77px, 0); }
            15% { clip: rect(27px, 9999px, 97px, 0); }
            20% { clip: rect(64px, 9999px, 98px, 0); }
            25% { clip: rect(61px, 9999px, 85px, 0); }
            30% { clip: rect(99px, 9999px, 74px, 0); }
            35% { clip: rect(34px, 9999px, 115px, 0); }
            40% { clip: rect(98px, 9999px, 129px, 0); }
            45% { clip: rect(43px, 9999px, 106px, 0); }
            50% { clip: rect(22px, 9999px, 117px, 0); }
            55% { clip: rect(67px, 9999px, 93px, 0); }
            60% { clip: rect(71px, 9999px, 122px, 0); }
            65% { clip: rect(1px, 9999px, 115px, 0); }
            70% { clip: rect(47px, 9999px, 88px, 0); }
            75% { clip: rect(50px, 9999px, 102px, 0); }
            80% { clip: rect(35px, 9999px, 83px, 0); }
            85% { clip: rect(73px, 9999px, 95px, 0); }
            90% { clip: rect(100px, 9999px, 111px, 0); }
            95% { clip: rect(58px, 9999px, 98px, 0); }
            100% { clip: rect(29px, 9999px, 113px, 0); }
        }
        
        @keyframes glitch-anim2 {
            0% { clip: rect(129px, 9999px, 166px, 0); }
            5% { clip: rect(17px, 9999px, 66px, 0); }
            10% { clip: rect(76px, 9999px, 139px, 0); }
            15% { clip: rect(75px, 9999px, 154px, 0); }
            20% { clip: rect(99px, 9999px, 182px, 0); }
            25% { clip: rect(69px, 9999px, 103px, 0); }
            30% { clip: rect(26px, 9999px, 92px, 0); }
            35% { clip: rect(90px, 9999px, 159px, 0); }
            40% { clip: rect(86px, 9999px, 132px, 0); }
            45% { clip: rect(4px, 9999px, 87px, 0); }
            50% { clip: rect(97px, 9999px, 148px, 0); }
            55% { clip: rect(147px, 9999px, 137px, 0); }
            60% { clip: rect(166px, 9999px, 198px, 0); }
            65% { clip: rect(124px, 9999px, 188px, 0); }
            70% { clip: rect(133px, 9999px, 188px, 0); }
            75% { clip: rect(41px, 9999px, 91px, 0); }
            80% { clip: rect(91px, 9999px, 123px, 0); }
            85% { clip: rect(60px, 9999px, 72px, 0); }
            90% { clip: rect(113px, 9999px, 149px, 0); }
            95% { clip: rect(6px, 9999px, 56px, 0); }
            100% { clip: rect(145px, 9999px, 189px, 0); }
        }
        
        .search-bar {
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.2);
        }
        
        .particle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }
        
        .broken-link {
            position: relative;
            display: inline-block;
        }
        
        .broken-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #EF4444, transparent);
            animation: broken-line 2s ease-in-out infinite;
        }
        
        @keyframes broken-line {
            0%, 100% { transform: scaleX(0); opacity: 0; }
            50% { transform: scaleX(1); opacity: 1; }
        }
    </style>
</head>
<body class="font-body bg-gradient-to-br from-gray-900 to-secondary text-gray-100 min-h-screen bg-grid-pattern overflow-hidden">
    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-purple-500/10 rounded-full blur-3xl animate-pulse-slow"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-blue-500/5 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 1s"></div>
        
        <!-- Floating numbers -->
        <div class="absolute top-10 left-10 text-6xl text-purple-300/20 font-bold animate-float">404</div>
        <div class="absolute top-1/3 right-20 text-5xl text-blue-300/15 font-bold animate-float-slow" style="animation-delay: 0.5s">404</div>
        <div class="absolute bottom-1/4 left-1/3 text-4xl text-red-300/10 font-bold animate-float" style="animation-delay: 1s">404</div>
        <div class="absolute bottom-20 right-1/4 text-7xl text-green-300/10 font-bold animate-float-slow" style="animation-delay: 1.5s">404</div>
    </div>
    
    <!-- Main Content -->
    <main class="relative min-h-screen flex flex-col items-center justify-center px-4 py-12 z-10">
        <div class="container max-w-6xl mx-auto text-center">
            <!-- Animated 404 Display -->
            <div class="mb-8 animate-fade-in">
                <div class="relative inline-block">
                    <div class="text-9xl md:text-[12rem] font-heading font-black text-white leading-none">
                        <span class="glitch-text" data-text="404">404</span>
                    </div>
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-accent rounded-full flex items-center justify-center animate-bounce-slow">
                        <i class="fas fa-exclamation text-3xl text-gray-900"></i>
                    </div>
                </div>
            </div>
            
            <!-- Error Message -->
            <div class="mb-10 animate-fade-in-up" style="animation-delay: 0.3s">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">
                    <span class="text-error">Oops!</span> Page Not Found
                </h1>
                <p class="text-xl text-gray-300 max-w-2xl mx-auto mb-8">
                    It looks like you've followed a 
                    <span class="broken-link">broken link</span> 
                    or entered a URL that doesn't exist on our site.
                </p>
                <div class="inline-flex items-center space-x-2 bg-red-900/30 border border-red-700/50 rounded-lg px-4 py-3 mb-8">
                    <i class="fas fa-link-slash text-red-400"></i>
                    <span class="text-red-200" id="current-url">{{ request()->url() }}</span>
                </div>
            </div>
            
            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto mb-12 animate-fade-in-up" style="animation-delay: 0.5s">
                <div class="relative search-bar">
                    <input 
                        type="text" 
                        id="search-input" 
                        placeholder="Search for pages, products, or documentation..." 
                        class="w-full py-4 pl-14 pr-6 bg-gray-800/70 backdrop-blur-sm border border-gray-700 rounded-2xl text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-lg"
                    >
                    <div class="absolute left-5 top-1/2 transform -translate-y-1/2">
                        <i class="fas fa-search text-gray-400 text-xl"></i>
                    </div>
                    <button id="search-button" class="absolute right-3 top-1/2 transform -translate-y-1/2 bg-primary hover:bg-primary-dark text-white font-medium py-2 px-6 rounded-xl transition-colors duration-300">
                        Search
                    </button>
                </div>
                <div id="search-suggestions" class="mt-4 hidden">
                    <p class="text-gray-400 mb-2">Try searching for:</p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <button class="search-suggestion-btn px-4 py-2 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-300">Homepage</button>
                        <button class="search-suggestion-btn px-4 py-2 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-300">Products</button>
                        <button class="search-suggestion-btn px-4 py-2 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-300">Blog</button>
                        <button class="search-suggestion-btn px-4 py-2 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-300">Contact</button>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-center gap-6 mb-16 animate-fade-in-up" style="animation-delay: 0.7s">
                <a href="/" class="inline-flex items-center justify-center px-8 py-4 bg-primary hover:bg-primary-dark text-white font-bold rounded-xl text-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <i class="fas fa-home mr-3"></i> Back to Homepage
                </a>
                <button id="go-back" class="inline-flex items-center justify-center px-8 py-4 bg-gray-800 hover:bg-gray-700 border border-gray-700 text-white font-bold rounded-xl text-lg transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-arrow-left mr-3"></i> Go Back
                </button>
                <a href="/contact" class="inline-flex items-center justify-center px-8 py-4 bg-gray-800/50 hover:bg-gray-800 border border-gray-700 text-white font-bold rounded-xl text-lg transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-envelope mr-3"></i> Contact Support
                </a>
            </div>
            
            <!-- Helpful Links -->
            <div class="animate-fade-in-up" style="animation-delay: 0.9s">
                <h3 class="text-2xl font-bold mb-8">Popular Pages</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                    <a href="/" class="group p-6 bg-gray-800/40 hover:bg-gray-800/70 border border-gray-700 rounded-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="w-14 h-14 bg-primary/20 rounded-xl flex items-center justify-center mb-4 group-hover:bg-primary/30 transition-colors">
                            <i class="fas fa-house text-primary text-2xl"></i>
                        </div>
                        <h4 class="text-xl font-bold mb-2">Home</h4>
                        <p class="text-gray-400">Return to our main page</p>
                    </a>
                    
                    <a href="/products" class="group p-6 bg-gray-800/40 hover:bg-gray-800/70 border border-gray-700 rounded-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="w-14 h-14 bg-blue-500/20 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-500/30 transition-colors">
                            <i class="fas fa-box text-blue-400 text-2xl"></i>
                        </div>
                        <h4 class="text-xl font-bold mb-2">Products</h4>
                        <p class="text-gray-400">Browse our product catalog</p>
                    </a>
                    
                    <a href="/support" class="group p-6 bg-gray-800/40 hover:bg-gray-800/70 border border-gray-700 rounded-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="w-14 h-14 bg-accent/20 rounded-xl flex items-center justify-center mb-4 group-hover:bg-accent/30 transition-colors">
                            <i class="fas fa-question-circle text-accent text-2xl"></i>
                        </div>
                        <h4 class="text-xl font-bold mb-2">Support</h4>
                        <p class="text-gray-400">Get help and documentation</p>
                    </a>
                </div>
            </div>
            
            <!-- Fun Element - Lost Astronaut -->
            <div class="mt-16 animate-fade-in-up" style="animation-delay: 1.1s">
                <div class="inline-flex items-center space-x-4 bg-gray-800/30 border border-gray-700 rounded-2xl px-6 py-4">
                    <div class="w-16 h-16 bg-gradient-to-r from-primary to-purple-600 rounded-full flex items-center justify-center animate-spin-slow">
                        <i class="fas fa-user-astronaut text-2xl"></i>
                    </div>
                    <div class="text-left">
                        <p class="font-medium">Lost in space? Don't worry, we'll help you find your way!</p>
                        <p class="text-sm text-gray-400">Error code: 404-{{ substr(md5(uniqid()), 0, 8) }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <footer class="mt-16 text-center text-gray-500 text-sm animate-fade-in" style="animation-delay: 1.3s">
            <p>&copy; {{ date('Y') }} Your Company Name. If you believe this is an error, please 
                <a href="/contact" class="text-primary hover:underline">contact us</a>.
            </p>
            <p class="mt-2">HTTP 404 - Not Found</p>
        </footer>
    </main>
    
    <!-- JavaScript for Interactive Elements -->
    <script>
        // Set current URL in the error message
        document.getElementById('current-url').textContent = window.location.href;
        
        // Go back button functionality
        document.getElementById('go-back').addEventListener('click', function() {
            if (document.referrer) {
                window.location.href = document.referrer;
            } else {
                window.location.href = '/';
            }
        });
        
        // Search functionality
        const searchInput = document.getElementById('search-input');
        const searchButton = document.getElementById('search-button');
        const searchSuggestions = document.getElementById('search-suggestions');
        const suggestionButtons = document.querySelectorAll('.search-suggestion-btn');
        
        searchInput.addEventListener('focus', function() {
            searchSuggestions.classList.remove('hidden');
        });
        
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchSuggestions.contains(e.target)) {
                searchSuggestions.classList.add('hidden');
            }
        });
        
        searchButton.addEventListener('click', function() {
            performSearch();
        });
        
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
        
        suggestionButtons.forEach(button => {
            button.addEventListener('click', function() {
                searchInput.value = this.textContent;
                performSearch();
            });
        });
        
        function performSearch() {
            const query = searchInput.value.trim();
            if (query) {
                // In a real application, you would redirect to search results
                // For demo, we'll show an alert
                alert(`Searching for: "${query}"\n\nIn a real application, this would redirect to search results.`);
            } else {
                searchInput.focus();
            }
        }
        
        // Create floating particles
        function createParticles() {
            const colors = ['#8B5CF6', '#EF4444', '#F59E0B', '#3B82F6', '#10B981'];
            const container = document.body;
            
            for (let i = 0; i < 20; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                // Random properties
                const size = Math.random() * 10 + 5;
                const color = colors[Math.floor(Math.random() * colors.length)];
                const left = Math.random() * 100;
                const top = Math.random() * 100;
                const duration = Math.random() * 10 + 10;
                const delay = Math.random() * 5;
                
                // Apply styles
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.backgroundColor = color;
                particle.style.opacity = '0.2';
                particle.style.left = `${left}%`;
                particle.style.top = `${top}%`;
                particle.style.animation = `float ${duration}s ease-in-out infinite`;
                particle.style.animationDelay = `${delay}s`;
                
                container.appendChild(particle);
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            
            // Add a fun typing effect to the search placeholder
            const placeholderText = "Search for pages, products, or documentation...";
            let i = 0;
            searchInput.placeholder = "";
            
            function typeWriter() {
                if (i < placeholderText.length) {
                    searchInput.placeholder += placeholderText.charAt(i);
                    i++;
                    setTimeout(typeWriter, 50);
                }
            }
            
            // Start typing effect after a delay
            setTimeout(typeWriter, 1000);
            
            // Random glitch effect on the 404 text
            setInterval(() => {
                const glitchText = document.querySelector('.glitch-text');
                glitchText.style.animation = 'none';
                setTimeout(() => {
                    glitchText.style.animation = 'glitch 2s infinite';
                }, 10);
            }, 8000);
        });
        
        // Add page transition effect
        document.addEventListener('click', function(e) {
            if (e.target.tagName === 'A' || e.target.closest('a')) {
                e.preventDefault();
                const link = e.target.tagName === 'A' ? e.target.href : e.target.closest('a').href;
                
                // Add fade out effect
                document.body.style.opacity = '0.7';
                document.body.style.transition = 'opacity 0.3s';
                
                setTimeout(() => {
                    window.location.href = link;
                }, 300);
            }
        });
        
        // Easter egg: secret code
        let keySequence = '';
        const secretCode = '404';
        
        document.addEventListener('keydown', function(e) {
            keySequence += e.key;
            if (keySequence.length > 3) {
                keySequence = keySequence.substring(1);
            }
            
            if (keySequence === secretCode) {
                // Trigger fun effect
                document.body.style.animation = 'glitch 0.5s';
                setTimeout(() => {
                    document.body.style.animation = '';
                }, 500);
                
                // Show hidden message
                const message = document.createElement('div');
                message.innerHTML = `
                    <div class="fixed inset-0 flex items-center justify-center z-50">
                        <div class="bg-gray-900 border-2 border-primary rounded-2xl p-8 max-w-md mx-4 text-center">
                            <div class="text-6xl mb-4">👨‍🚀</div>
                            <h3 class="text-2xl font-bold mb-4">You found the secret!</h3>
                            <p class="text-gray-300 mb-6">The page might be lost, but you're not!</p>
                            <button onclick="this.parentElement.parentElement.remove()" class="px-6 py-3 bg-primary hover:bg-primary-dark rounded-lg font-medium">
                                Close
                            </button>
                        </div>
                    </div>
                `;
                document.body.appendChild(message);
            }
        });
    </script>
</body>
</html>