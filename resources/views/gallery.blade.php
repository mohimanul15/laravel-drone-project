<x-Layout-normal>
    <div class="font-sans bg-onyx text-platinum overflow-x-hidden py-40">
    <!-- Background elements -->
    <div class="fixed inset-0 bg-grid-pattern opacity-10 pointer-events-none"></div>
    
    <!-- Navigation -->
    <!-- <nav class="sticky top-0 bg-charcoal/95 backdrop-blur-lg border-b border-gunmetal z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <a href="/" class="flex items-center space-x-3 group">
                    <div class="w-10 h-10 bg-gradient-to-r from-electric to-neon rounded-full flex items-center justify-center">
                        <i class="fas fa-drone text-black text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xl font-heading font-bold tracking-wider group-hover:text-electric transition-colors">NIGHTWING X1</span>
                        <span class="block text-xs font-tech text-silver">GALLERY</span>
                    </div>
                </a>
                
                <div class="hidden md:flex space-x-8">
                    <a href="#photos" class="font-medium hover:text-electric transition-colors">Photos</a>
                    <a href="#videos" class="font-medium hover:text-electric transition-colors">Videos</a>
                    <a href="#panoramas" class="font-medium hover:text-electric transition-colors">Panoramas</a>
                    <a href="#aerial" class="font-medium hover:text-electric transition-colors">Aerial</a>
                    <a href="#night" class="font-medium hover:text-electric transition-colors">Night</a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <button id="toggle-grid" class="hidden md:block w-10 h-10 bg-gunmetal hover:bg-electric/20 rounded-lg flex items-center justify-center transition-colors" title="Toggle Grid View">
                        <i class="fas fa-th-large"></i>
                    </button>
                    <a href="/drone" class="px-6 py-2 bg-gradient-to-r from-electric to-neon text-black font-bold rounded-full hover:opacity-90 transition-all duration-300">
                        Back to Main
                    </a>
                </div>
            </div>
        </div>
    </nav> -->

    <!-- Hero Gallery Section -->
    <section class="pt-12 pb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-electric/5 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-neon/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-10 animate-slide-up">
                <h1 class="text-5xl md:text-6xl font-heading font-bold mb-6">
                    <span class="text-platinum">CAPTURE THE</span>
                    <span class="block text-electric">IMPOSSIBLE</span>
                </h1>
                <p class="text-xl text-silver max-w-3xl mx-auto">
                    Explore breathtaking aerial photography and videography captured with the NIGHTWING X1. 
                    Each image tells a story of precision, technology, and artistry.
                </p>
            </div>
            
            <!-- Gallery Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12 animate-slide-up" style="animation-delay: 0.2s">
                <div class="bg-charcoal/50 backdrop-blur-sm border border-gunmetal p-4 rounded-xl text-center">
                    <div class="text-2xl font-tech font-bold text-electric mb-1">8K</div>
                    <div class="text-sm text-silver">Resolution</div>
                </div>
                <div class="bg-charcoal/50 backdrop-blur-sm border border-gunmetal p-4 rounded-xl text-center">
                    <div class="text-2xl font-tech font-bold text-electric mb-1">48MP</div>
                    <div class="text-sm text-silver">Photo Quality</div>
                </div>
                <div class="bg-charcoal/50 backdrop-blur-sm border border-gunmetal p-4 rounded-xl text-center">
                    <div class="text-2xl font-tech font-bold text-electric mb-1">HDR</div>
                    <div class="text-sm text-silver">Dynamic Range</div>
                </div>
                <div class="bg-charcoal/50 backdrop-blur-sm border border-gunmetal p-4 rounded-xl text-center">
                    <div class="text-2xl font-tech font-bold text-electric mb-1">RAW</div>
                    <div class="text-sm text-silver">File Format</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Gallery Grid -->
    <main class="pb-16">
        <!-- Gallery Filter -->
        <div class="sticky top-20 bg-charcoal/80 backdrop-blur-md z-40 py-4 mb-8">
            <div class="container mx-auto px-6">
                <div class="flex flex-wrap justify-center gap-3">
                    <button class="filter-btn active px-4 py-2 bg-electric text-black font-medium rounded-full transition-all duration-300" data-filter="all">
                        All Media
                    </button>
                    <button class="filter-btn px-4 py-2 bg-gunmetal hover:bg-electric/20 text-silver rounded-full transition-all duration-300" data-filter="photos">
                        <i class="fas fa-camera mr-2"></i> Photos
                    </button>
                    <button class="filter-btn px-4 py-2 bg-gunmetal hover:bg-electric/20 text-silver rounded-full transition-all duration-300" data-filter="videos">
                        <i class="fas fa-video mr-2"></i> Videos
                    </button>
                    <button class="filter-btn px-4 py-2 bg-gunmetal hover:bg-electric/20 text-silver rounded-full transition-all duration-300" data-filter="panoramas">
                        <i class="fas fa-expand-alt mr-2"></i> Panoramas
                    </button>
                    <button class="filter-btn px-4 py-2 bg-gunmetal hover:bg-electric/20 text-silver rounded-full transition-all duration-300" data-filter="night">
                        <i class="fas fa-moon mr-2"></i> Night Shots
                    </button>
                    <button class="filter-btn px-4 py-2 bg-gunmetal hover:bg-electric/20 text-silver rounded-full transition-all duration-300" data-filter="aerial">
                        <i class="fas fa-mountain mr-2"></i> Aerial
                    </button>
                </div>
            </div>
        </div>

        <!-- Photos Section -->
        <section id="photos" class="mb-16">
            <div class="container mx-auto px-6">
                <div class="flex items-center mb-8">
                    <div class="w-3 h-10 bg-electric mr-4"></div>
                    <h2 class="text-3xl font-heading font-bold">Aerial Photography</h2>
                    <span class="ml-auto text-electric font-tech text-sm">8K RESOLUTION</span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 gallery-grid">
                    <!-- Photo 1 -->
                    <div class="gallery-item group photos" data-category="photos">
                        <div class="relative overflow-hidden rounded-2xl border border-gunmetal group-hover:border-electric transition-all duration-500">
                            <div class="aspect-w-16 aspect-h-9 overflow-hidden">
                                <img 
                                    src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                    alt="Mountain Range" 
                                    class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700"
                                >
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                <div class="absolute bottom-0 left-0 right-0 p-6">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-xs px-3 py-1 bg-electric/80 text-black rounded-full">PHOTO</span>
                                        <span class="text-xs text-silver">48MP • f/4.0</span>
                                    </div>
                                    <h3 class="text-lg font-heading font-bold mb-2">Alpine Peaks</h3>
                                    <p class="text-sm text-silver mb-3">Swiss Alps at sunrise, 4,500m altitude</p>
                                    <button class="download-btn w-full py-2 bg-charcoal/80 backdrop-blur-sm border border-gunmetal rounded-lg text-sm hover:bg-electric hover:text-black transition-colors">
                                        <i class="fas fa-download mr-2"></i> Download (24MB)
                                    </button>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-black/60 backdrop-blur-sm rounded-full w-10 h-10 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <i class="fas fa-expand text-white"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Photo 2 -->
                    <div class="gallery-item group photos" data-category="photos">
                        <div class="relative overflow-hidden rounded-2xl border border-gunmetal group-hover:border-electric transition-all duration-500">
                            <div class="aspect-w-16 aspect-h-9 overflow-hidden">
                                <img 
                                    src="https://images.unsplash.com/photo-1519681393784-d120267933ba?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                    alt="Coastline" 
                                    class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700"
                                >
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                <div class="absolute bottom-0 left-0 right-0 p-6">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-xs px-3 py-1 bg-electric/80 text-black rounded-full">PHOTO</span>
                                        <span class="text-xs text-silver">48MP • f/2.8</span>
                                    </div>
                                    <h3 class="text-lg font-heading font-bold mb-2">Coastal Majesty</h3>
                                    <p class="text-sm text-silver mb-3">Norwegian fjords at golden hour</p>
                                    <button class="download-btn w-full py-2 bg-charcoal/80 backdrop-blur-sm border border-gunmetal rounded-lg text-sm hover:bg-electric hover:text-black transition-colors">
                                        <i class="fas fa-download mr-2"></i> Download (32MB)
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Photo 3 -->
                    <div class="gallery-item group photos" data-category="photos">
                        <div class="relative overflow-hidden rounded-2xl border border-gunmetal group-hover:border-electric transition-all duration-500">
                            <div class="aspect-w-16 aspect-h-9 overflow-hidden">
                                <img 
                                    src="https://images.unsplash.com/photo-1518837695005-2083093ee35b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                    alt="Cityscape" 
                                    class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700"
                                >
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                <div class="absolute bottom-0 left-0 right-0 p-6">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-xs px-3 py-1 bg-electric/80 text-black rounded-full">PHOTO</span>
                                        <span class="text-xs text-silver">48MP • f/5.6</span>
                                    </div>
                                    <h3 class="text-lg font-heading font-bold mb-2">Urban Symphony</h3>
                                    <p class="text-sm text-silver mb-3">Tokyo cityscape from 300m altitude</p>
                                    <button class="download-btn w-full py-2 bg-charcoal/80 backdrop-blur-sm border border-gunmetal rounded-lg text-sm hover:bg-electric hover:text-black transition-colors">
                                        <i class="fas fa-download mr-2"></i> Download (28MB)
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Videos Section -->
        <section id="videos" class="mb-16">
            <div class="container mx-auto px-6">
                <div class="flex items-center mb-8">
                    <div class="w-3 h-10 bg-neon mr-4"></div>
                    <h2 class="text-3xl font-heading font-bold">Cinematic Videos</h2>
                    <span class="ml-auto text-neon font-tech text-sm">8K • 120FPS</span>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 gallery-grid">
                    <!-- Video 1 -->
                    <div class="gallery-item group videos" data-category="videos">
                        <div class="relative overflow-hidden rounded-2xl border border-gunmetal group-hover:border-neon transition-all duration-500">
                            <div class="aspect-w-16 aspect-h-9 overflow-hidden">
                                <div class="relative">
                                    <img 
                                        src="https://images.unsplash.com/photo-1536939459926-301728717817?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                        alt="Waterfall" 
                                        class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-700"
                                    >
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-20 h-20 bg-neon/80 backdrop-blur-sm rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                            <i class="fas fa-play text-3xl text-black"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 bg-charcoal/50 backdrop-blur-sm">
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-xs px-3 py-1 bg-neon/80 text-black rounded-full">VIDEO</span>
                                    <div class="flex items-center space-x-4">
                                        <span class="text-xs text-silver">8K • 30fps</span>
                                        <span class="text-xs text-silver">3:45 min</span>
                                    </div>
                                </div>
                                <h3 class="text-xl font-heading font-bold mb-2">Icelandic Falls</h3>
                                <p class="text-silver mb-4">Dynamic tracking shot of Skógafoss waterfall with smooth cinematic motion</p>
                                <div class="flex space-x-3">
                                    <button class="play-btn flex-1 py-3 bg-gunmetal hover:bg-neon hover:text-black rounded-lg transition-colors duration-300">
                                        <i class="fas fa-play mr-2"></i> Play Preview
                                    </button>
                                    <button class="download-btn flex-1 py-3 bg-gunmetal hover:bg-neon hover:text-black rounded-lg transition-colors duration-300">
                                        <i class="fas fa-download mr-2"></i> Download
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Video 2 -->
                    <div class="gallery-item group videos" data-category="videos">
                        <div class="relative overflow-hidden rounded-2xl border border-gunmetal group-hover:border-neon transition-all duration-500">
                            <div class="aspect-w-16 aspect-h-9 overflow-hidden">
                                <div class="relative">
                                    <img 
                                        src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                        alt="Mountain Flight" 
                                        class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-700"
                                    >
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-20 h-20 bg-neon/80 backdrop-blur-sm rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                            <i class="fas fa-play text-3xl text-black"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 bg-charcoal/50 backdrop-blur-sm">
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-xs px-3 py-1 bg-neon/80 text-black rounded-full">VIDEO</span>
                                    <div class="flex items-center space-x-4">
                                        <span class="text-xs text-silver">4K • 120fps</span>
                                        <span class="text-xs text-silver">2:15 min</span>
                                    </div>
                                </div>
                                <h3 class="text-xl font-heading font-bold mb-2">Alpine Chase</h3>
                                <p class="text-silver mb-4">High-speed follow shot through Swiss Alps at 60mph, slow-motion capable</p>
                                <div class="flex space-x-3">
                                    <button class="play-btn flex-1 py-3 bg-gunmetal hover:bg-neon hover:text-black rounded-lg transition-colors duration-300">
                                        <i class="fas fa-play mr-2"></i> Play Preview
                                    </button>
                                    <button class="download-btn flex-1 py-3 bg-gunmetal hover:bg-neon hover:text-black rounded-lg transition-colors duration-300">
                                        <i class="fas fa-download mr-2"></i> Download
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Panoramas Section -->
        <section id="panoramas" class="mb-16">
            <div class="container mx-auto px-6">
                <div class="flex items-center mb-8">
                    <div class="w-3 h-10 bg-gold mr-4"></div>
                    <h2 class="text-3xl font-heading font-bold">360° Panoramas</h2>
                    <span class="ml-auto text-gold font-tech text-sm">SPHERICAL • 200MP</span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 gallery-grid">
                    <!-- Panorama 1 -->
                    <div class="gallery-item group panoramas" data-category="panoramas">
                        <div class="relative overflow-hidden rounded-2xl border border-gunmetal group-hover:border-gold transition-all duration-500 h-80">
                            <div class="absolute inset-0">
                                <img 
                                    src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                    alt="Mountain Panorama" 
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                >
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-transparent to-transparent">
                                <div class="absolute bottom-0 left-0 right-0 p-6">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-xs px-3 py-1 bg-gold/80 text-black rounded-full">PANORAMA</span>
                                        <span class="text-xs text-silver">200MP • 360°</span>
                                    </div>
                                    <h3 class="text-lg font-heading font-bold mb-1">Peak Horizon</h3>
                                    <p class="text-sm text-silver">Full spherical capture at 5,000m</p>
                                </div>
                            </div>
                            <div class="absolute top-4 left-4 bg-black/60 backdrop-blur-sm rounded-full w-12 h-12 flex items-center justify-center">
                                <i class="fas fa-360-degrees text-gold"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Panorama 2 -->
                    <div class="gallery-item group panoramas md:col-span-2" data-category="panoramas">
                        <div class="relative overflow-hidden rounded-2xl border border-gunmetal group-hover:border-gold transition-all duration-500 h-80">
                            <div class="absolute inset-0">
                                <img 
                                    src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                    alt="City Panorama" 
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                >
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-transparent to-transparent">
                                <div class="absolute bottom-0 left-0 right-0 p-6">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-xs px-3 py-1 bg-gold/80 text-black rounded-full">PANORAMA</span>
                                        <span class="text-xs text-silver">200MP • 360°</span>
                                    </div>
                                    <h3 class="text-lg font-heading font-bold mb-1">Metropolis Sphere</h3>
                                    <p class="text-sm text-silver">Complete city capture at dusk</p>
                                </div>
                            </div>
                            <div class="absolute top-4 left-4 bg-black/60 backdrop-blur-sm rounded-full w-12 h-12 flex items-center justify-center">
                                <i class="fas fa-expand-alt text-gold"></i>
                            </div>
                            <div class="absolute top-4 right-4">
                                <span class="text-xs px-3 py-1 bg-black/60 backdrop-blur-sm rounded-full text-gold">Interactive</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Night Photography Section -->
        <section id="night" class="mb-16">
            <div class="container mx-auto px-6">
                <div class="flex items-center mb-8">
                    <div class="w-3 h-10 bg-purple-500 mr-4"></div>
                    <h2 class="text-3xl font-heading font-bold">Night & Low Light</h2>
                    <span class="ml-auto text-purple-400 font-tech text-sm">STARLIGHT MODE • ISO 25600</span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 gallery-grid">
                    <!-- Night 1 -->
                    <div class="gallery-item group night" data-category="night">
                        <div class="relative overflow-hidden rounded-2xl border border-gunmetal group-hover:border-purple-500 transition-all duration-500 h-64">
                            <img 
                                src="https://images.unsplash.com/photo-1532601224476-15c79f2f7a51?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                alt="Northern Lights" 
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                <div class="absolute bottom-0 left-0 right-0 p-4">
                                    <span class="text-xs px-2 py-1 bg-purple-500/80 text-black rounded-full">NIGHT</span>
                                    <p class="text-xs text-silver mt-1">ISO 12800 • 30s exposure</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Night 2 -->
                    <div class="gallery-item group night" data-category="night">
                        <div class="relative overflow-hidden rounded-2xl border border-gunmetal group-hover:border-purple-500 transition-all duration-500 h-64">
                            <img 
                                src="https://images.unsplash.com/photo-1519681393784-d120267933ba?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                alt="City Night" 
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                <div class="absolute bottom-0 left-0 right-0 p-4">
                                    <span class="text-xs px-2 py-1 bg-purple-500/80 text-black rounded-full">NIGHT</span>
                                    <p class="text-xs text-silver mt-1">ISO 6400 • f/2.8</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Night 3 -->
                    <div class="gallery-item group night" data-category="night">
                        <div class="relative overflow-hidden rounded-2xl border border-gunmetal group-hover:border-purple-500 transition-all duration-500 h-64">
                            <img 
                                src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                alt="Milky Way" 
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                <div class="absolute bottom-0 left-0 right-0 p-4">
                                    <span class="text-xs px-2 py-1 bg-purple-500/80 text-black rounded-full">NIGHT</span>
                                    <p class="text-xs text-silver mt-1">Starlight Mode • ISO 25600</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Night 4 -->
                    <div class="gallery-item group night" data-category="night">
                        <div class="relative overflow-hidden rounded-2xl border border-gunmetal group-hover:border-purple-500 transition-all duration-500 h-64">
                            <img 
                                src="https://images.unsplash.com/photo-1518837695005-2083093ee35b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                alt="Light Trails" 
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                <div class="absolute bottom-0 left-0 right-0 p-4">
                                    <span class="text-xs px-2 py-1 bg-purple-500/80 text-black rounded-full">NIGHT</span>
                                    <p class="text-xs text-silver mt-1">Long Exposure • 20s</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Lightbox Modal -->
        <div id="lightbox" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center p-4">
            <div class="relative max-w-6xl max-h-[90vh] w-full">
                <button id="close-lightbox" class="absolute top-4 right-4 z-10 w-12 h-12 bg-black/60 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-electric hover:text-black transition-colors">
                    <i class="fas fa-times text-2xl"></i>
                </button>
                <button id="prev-btn" class="absolute left-4 top-1/2 transform -translate-y-1/2 z-10 w-12 h-12 bg-black/60 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-electric hover:text-black transition-colors">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button id="next-btn" class="absolute right-4 top-1/2 transform -translate-y-1/2 z-10 w-12 h-12 bg-black/60 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-electric hover:text-black transition-colors">
                    <i class="fas fa-chevron-right"></i>
                </button>
                
                <div id="lightbox-content" class="w-full h-full flex items-center justify-center">
                    <img id="lightbox-image" src="" alt="" class="max-w-full max-h-[80vh] object-contain rounded-lg">
                </div>
                
                <div id="lightbox-info" class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6">
                    <h3 id="lightbox-title" class="text-2xl font-heading font-bold mb-2"></h3>
                    <p id="lightbox-description" class="text-silver"></p>
                    <div class="flex justify-between items-center mt-4">
                        <div id="lightbox-meta" class="text-sm text-silver"></div>
                        <button id="lightbox-download" class="px-6 py-2 bg-electric text-black font-medium rounded-lg hover:opacity-90 transition-opacity">
                            <i class="fas fa-download mr-2"></i> Download
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <section class="mt-16 mb-8">
            <div class="container mx-auto px-6">
                <div class="bg-gradient-to-r from-charcoal to-gunmetal border border-gunmetal rounded-2xl p-10 text-center">
                    <h2 class="text-3xl font-heading font-bold mb-6">Create Your Own Masterpieces</h2>
                    <p class="text-xl text-silver max-w-2xl mx-auto mb-8">
                        Every image in this gallery was captured with the NIGHTWING X1. Experience the same cutting-edge technology and create your own aerial art.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center gap-6">
                        <a href="/specs" class="px-8 py-4 bg-gunmetal hover:bg-electric hover:text-black rounded-xl font-bold transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-cogs mr-3"></i> View Full Specifications
                        </a>
                        <a href="/drone" class="px-8 py-4 bg-gradient-to-r from-electric to-neon text-black rounded-xl font-bold hover:opacity-90 transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-shopping-cart mr-3"></i> Order NIGHTWING X1
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <!-- <footer class="bg-charcoal border-t border-gunmetal py-8">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-gradient-to-r from-electric to-neon rounded-full flex items-center justify-center">
                            <i class="fas fa-drone text-black"></i>
                        </div>
                        <span class="text-lg font-heading font-bold">NIGHTWING X1</span>
                    </div>
                    <p class="text-silver text-sm">
                        Redefining aerial photography with cutting-edge technology and uncompromising quality.
                    </p>
                </div>
                
                <div>
                    <h4 class="font-heading font-bold mb-4">Gallery Categories</h4>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="#photos" class="text-silver hover:text-electric text-sm transition-colors">Aerial Photos</a>
                        <a href="#videos" class="text-silver hover:text-electric text-sm transition-colors">Cinematic Videos</a>
                        <a href="#panoramas" class="text-silver hover:text-electric text-sm transition-colors">360° Panoramas</a>
                        <a href="#night" class="text-silver hover:text-electric text-sm transition-colors">Night Photography</a>
                        <a href="#aerial" class="text-silver hover:text-electric text-sm transition-colors">Aerial Mapping</a>
                        <a href="/specs" class="text-silver hover:text-electric text-sm transition-colors">Technical Specs</a>
                    </div>
                </div>
                
                <div>
                    <h4 class="font-heading font-bold mb-4">Share Gallery</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gunmetal hover:bg-electric rounded-full flex items-center justify-center transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gunmetal hover:bg-electric rounded-full flex items-center justify-center transition-colors">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gunmetal hover:bg-electric rounded-full flex items-center justify-center transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gunmetal hover:bg-electric rounded-full flex items-center justify-center transition-colors">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                    <p class="text-silver text-sm mt-4">All images captured with NIGHTWING X1</p>
                </div>
            </div>
            
            <div class="border-t border-gunmetal mt-8 pt-8 text-center text-silver text-sm">
                <p>© 2023 Nightwing Technologies. Gallery images from Unsplash for demonstration.</p>
            </div>
        </div>
    </footer> -->

    <!-- JavaScript -->
    <script>
        // Gallery Filtering
        const filterButtons = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');
        
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Update active button
                filterButtons.forEach(btn => {
                    btn.classList.remove('active', 'bg-electric', 'text-black');
                    btn.classList.add('bg-gunmetal', 'text-silver');
                });
                
                this.classList.remove('bg-gunmetal', 'text-silver');
                this.classList.add('active', 'bg-electric', 'text-black');
                
                // Filter items
                const filterValue = this.getAttribute('data-filter');
                
                galleryItems.forEach(item => {
                    if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'translateY(0)';
                        }, 10);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
        
        // Lightbox functionality
        const lightbox = document.getElementById('lightbox');
        const lightboxImage = document.getElementById('lightbox-image');
        const lightboxTitle = document.getElementById('lightbox-title');
        const lightboxDescription = document.getElementById('lightbox-description');
        const lightboxMeta = document.getElementById('lightbox-meta');
        const closeLightbox = document.getElementById('close-lightbox');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        
        const galleryImages = [
            {
                src: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80',
                title: 'Alpine Peaks',
                description: 'Swiss Alps at sunrise, 4,500m altitude',
                meta: '48MP • f/4.0 • ISO 100 • RAW Format'
            },
            {
                src: 'https://images.unsplash.com/photo-1519681393784-d120267933ba?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80',
                title: 'Coastal Majesty',
                description: 'Norwegian fjords at golden hour',
                meta: '48MP • f/2.8 • ISO 200 • RAW Format'
            },
            {
                src: 'https://images.unsplash.com/photo-1518837695005-2083093ee35b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80',
                title: 'Urban Symphony',
                description: 'Tokyo cityscape from 300m altitude',
                meta: '48MP • f/5.6 • ISO 400 • RAW Format'
            }
        ];
        
        let currentImageIndex = 0;
        
        // Open image in lightbox
        document.querySelectorAll('.gallery-item img').forEach((img, index) => {
            img.addEventListener('click', function() {
                currentImageIndex = index;
                openLightbox(currentImageIndex);
            });
        });
        
        function openLightbox(index) {
            const image = galleryImages[index];
            lightboxImage.src = image.src;
            lightboxTitle.textContent = image.title;
            lightboxDescription.textContent = image.description;
            lightboxMeta.textContent = image.meta;
            lightbox.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeLightboxFunc() {
            lightbox.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        
        function showPrevImage() {
            currentImageIndex = (currentImageIndex - 1 + galleryImages.length) % galleryImages.length;
            openLightbox(currentImageIndex);
        }
        
        function showNextImage() {
            currentImageIndex = (currentImageIndex + 1) % galleryImages.length;
            openLightbox(currentImageIndex);
        }
        
        closeLightbox.addEventListener('click', closeLightboxFunc);
        prevBtn.addEventListener('click', showPrevImage);
        nextBtn.addEventListener('click', showNextImage);
        
        // Close lightbox on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightboxFunc();
            } else if (e.key === 'ArrowLeft') {
                showPrevImage();
            } else if (e.key === 'ArrowRight') {
                showNextImage();
            }
        });
        
        // Close lightbox when clicking outside image
        lightbox.addEventListener('click', function(e) {
            if (e.target === lightbox) {
                closeLightboxFunc();
            }
        });
        
        // Play video preview
        document.querySelectorAll('.play-btn').forEach(button => {
            button.addEventListener('click', function() {
                alert('In a real application, this would play a video preview.\n\nVideo: ' + this.closest('.gallery-item').querySelector('h3').textContent);
            });
        });
        
        // Download buttons
        document.querySelectorAll('.download-btn').forEach(button => {
            button.addEventListener('click', function() {
                const item = this.closest('.gallery-item');
                const title = item.querySelector('h3').textContent;
                alert('Downloading: ' + title + '\n\nIn a real application, this would initiate a download.');
            });
        });
        
        // Toggle grid view
        const toggleGridBtn = document.getElementById('toggle-grid');
        const galleryGrids = document.querySelectorAll('.gallery-grid');
        
        toggleGridBtn.addEventListener('click', function() {
            galleryGrids.forEach(grid => {
                grid.classList.toggle('grid-cols-1');
                grid.classList.toggle('md:grid-cols-2');
                grid.classList.toggle('lg:grid-cols-3');
                grid.classList.toggle('lg:grid-cols-4');
                
                // Toggle icon
                const icon = this.querySelector('i');
                if (icon.classList.contains('fa-th-large')) {
                    icon.classList.remove('fa-th-large');
                    icon.classList.add('fa-th');
                } else {
                    icon.classList.remove('fa-th');
                    icon.classList.add('fa-th-large');
                }
            });
        });
        
        // Animate elements on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.gallery-item');
            
            elements.forEach((element, index) => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.2;
                
                if(elementPosition < screenPosition) {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }
            });
        }
        
        // Set initial state for animated elements
        document.querySelectorAll('.gallery-item').forEach((el, index) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = `opacity 0.8s ease ${index * 0.1}s, transform 0.8s ease ${index * 0.1}s`;
        });
        
        // Initialize
        window.addEventListener('load', animateOnScroll);
        window.addEventListener('scroll', animateOnScroll);
        
        // Create floating gallery indicators
        function createFloatingIndicators() {
            const indicators = ['8K', '48MP', 'RAW', 'HDR', '4K/120', '360°', 'LOG'];
            const container = document.body;
            
            for(let i = 0; i < 6; i++) {
                const element = document.createElement('div');
                element.className = 'fixed pointer-events-none text-electric/10 font-tech text-xl z-0';
                element.textContent = indicators[i];
                element.style.left = `${Math.random() * 90 + 5}%`;
                element.style.top = `${Math.random() * 90 + 5}%`;
                element.style.animation = `float ${Math.random() * 15 + 15}s ease-in-out infinite`;
                element.style.animationDelay = `${Math.random() * 5}s`;
                
                container.appendChild(element);
            }
        }
        
        // Initialize floating indicators
        document.addEventListener('DOMContentLoaded', createFloatingIndicators);
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 120,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>

    </div>
</x-Layout-normal>