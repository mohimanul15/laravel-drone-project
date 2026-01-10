<!-- Navigation -->
<nav class="fixed top-0 w-full glass-card z-50">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 bg-linear-to-r from-electric to-neon rounded-full flex items-center justify-center">
                <i class="fas fa-drone text-black text-2xl"></i>
            </div>
            <div>
                <a href="/" class="block">
                    <img src="{{asset('image/logo1.png')}}" alt="NIGHTWING X1 Logo" class="h-16 w-auto">
                </a>
            </div>
        </div>

        <div class="hidden lg:flex space-x-10">
            <x-single-nav href="/" class="font-medium hover:text-electric transition-colors duration-300 flex items-center"> <span class="glowing-dot mr-2"></span> HOME </x-single-nav>
            <x-single-nav href="/features" class="font-medium hover:text-electric transition-colors duration-300">FEATURES</x-single-nav>
            <x-single-nav href="/specs" class="font-medium hover:text-electric transition-colors duration-300">SPECS</x-single-nav>
            <x-single-nav href="/gallery" class="font-medium hover:text-electric transition-colors duration-300">GALLERY</x-single-nav>
            <x-single-nav href="/pricing" class="font-medium hover:text-electric transition-colors duration-300">PRICING</x-single-nav>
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
            <x-single-nav href="/" class="font-medium hover:text-electric transition-colors py-2 flex items-center">
                <span class="glowing-dot mr-3"></span> HOME
            </x-single-nav>
            <x-single-nav href="/features" class="font-medium hover:text-electric transition-colors py-2">FEATURES</x-single-nav>
            <x-single-nav href="/specs" class="font-medium hover:text-electric transition-colors py-2">SPECS</x-single-nav>
            <x-single-nav href="/gallery" class="font-medium hover:text-electric transition-colors py-2">GALLERY</x-single-nav>
            <x-single-nav href="/pricing" class="font-medium hover:text-electric transition-colors py-2">PRICING</x-single-nav>
       </div>
    </div>

    <!-- Scan line effect -->
    <div class="scan-line"></div>
</nav>