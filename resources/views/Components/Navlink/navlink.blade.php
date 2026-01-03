<!-- Navigation -->
<nav class="fixed top-0 w-full glass-card z-50">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 bg-linear-to-r from-electric to-neon rounded-full flex items-center justify-center">
                <i class="fas fa-drone text-black text-2xl"></i>
            </div>
            <div>
                <a href="/" class="block">
                    <span class="text-2xl font-display font-bold tracking-wider">NIGHTWING</span>
                    <span class="block text-xs font-tech tracking-widest text-electric">X1</span>
                </a>
            </div>
        </div>

        <div class="hidden lg:flex space-x-10">
            <a href="/" class="font-medium hover:text-electric transition-colors duration-300 flex items-center">
                <span class="glowing-dot mr-2"></span> HOME
            </a>
            <a href="/features" class="font-medium hover:text-electric transition-colors duration-300">FEATURES</a>
            <a href="/specs" class="font-medium hover:text-electric transition-colors duration-300">SPECS</a>
            <a href="/gallery" class="font-medium hover:text-electric transition-colors duration-300">GALLERY</a>
            <a href="/pricing" class="font-medium hover:text-electric transition-colors duration-300">PRICING</a>
        </div>

        <div class="flex items-center space-x-4">
            <button class="px-8 py-3 bg-linear-to-r from-electric to-neon text-black font-bold rounded-full hover:opacity-90 transition-all duration-300 transform hover:scale-105">
                PRE-ORDER NOW
            </button>
            <button id="mobile-menu-button" class="lg:hidden text-platinum">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="lg:hidden hidden glass-card border-t border-gunmetal">
        <div class="container mx-auto px-6 py-4 flex flex-col space-y-6">
            <a href="#home" class="font-medium hover:text-electric transition-colors py-2 flex items-center">
                <span class="glowing-dot mr-3"></span> HOME
            </a>
            <a href="#features" class="font-medium hover:text-electric transition-colors py-2">FEATURES</a>
            <a href="#specs" class="font-medium hover:text-electric transition-colors py-2">SPECS</a>
            <a href="#gallery" class="font-medium hover:text-electric transition-colors py-2">GALLERY</a>
            <a href="#pricing" class="font-medium hover:text-electric transition-colors py-2">PRICING</a>
        </div>
    </div>

    <!-- Scan line effect -->
    <div class="scan-line"></div>
</nav>