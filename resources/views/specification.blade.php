<x-layout-normal>

<div class="font-sans bg-onyx text-platinum overflow-x-hidden py-20">
    <!-- Background elements -->
    <div class="fixed inset-0 bg-grid-pattern opacity-10 pointer-events-none"></div>
    <div class="scan-line fixed top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-electric to-transparent z-40 pointer-events-none"></div>

    <!-- Navigation -->
    <!-- <nav class="sticky top-0 bg-charcoal/90 backdrop-blur-md border-b border-gunmetal z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <a href="/" class="flex items-center space-x-3 group">
                    <div class="w-10 h-10 bg-gradient-to-r from-electric to-neon rounded-full flex items-center justify-center">
                        <i class="fas fa-drone text-black text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xl font-heading font-bold tracking-wider group-hover:text-electric transition-colors">NIGHTWING X1</span>
                        <span class="block text-xs font-tech text-silver">SPECIFICATIONS</span>
                    </div>
                </a>

                <div class="hidden md:flex space-x-8">
                    <a href="#overview" class="font-medium hover:text-electric transition-colors">Overview</a>
                    <a href="#camera" class="font-medium hover:text-electric transition-colors">Camera</a>
                    <a href="#flight" class="font-medium hover:text-electric transition-colors">Flight</a>
                    <a href="#battery" class="font-medium hover:text-electric transition-colors">Battery</a>
                    <a href="#transmission" class="font-medium hover:text-electric transition-colors">Transmission</a>
                </div>

                <a href="/drone" class="px-6 py-2 bg-gradient-to-r from-electric to-neon text-black font-bold rounded-full hover:opacity-90 transition-all duration-300">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Main
                </a>
            </div>
        </div>
    </nav> -->

    <!-- Hero Section -->
    <section class="pt-16 pb-12 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-electric/5 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-neon/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-12 animate-slide-up">
                <h1 class="text-5xl md:text-6xl font-heading font-bold mb-6">
                    <span class="text-platinum">TECHNICAL</span>
                    <span class="block text-electric">SPECIFICATIONS</span>
                </h1>
                <p class="text-xl text-silver max-w-3xl mx-auto">
                    Complete technical documentation of the NIGHTWING X1 drone. Every detail engineered for peak performance.
                </p>
            </div>

            <!-- Quick Stats Banner -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-16 animate-slide-up" style="animation-delay: 0.2s">
                <div class="bg-gradient-to-br from-charcoal to-gunmetal p-6 rounded-xl border border-gunmetal">
                    <div class="text-3xl font-tech font-bold text-electric mb-2">50<span class="text-lg">min</span></div>
                    <p class="text-silver text-sm">Max Flight Time</p>
                </div>
                <div class="bg-gradient-to-br from-charcoal to-gunmetal p-6 rounded-xl border border-gunmetal">
                    <div class="text-3xl font-tech font-bold text-electric mb-2">8<span class="text-lg">K</span></div>
                    <p class="text-silver text-sm">Video Resolution</p>
                </div>
                <div class="bg-gradient-to-br from-charcoal to-gunmetal p-6 rounded-xl border border-gunmetal">
                    <div class="text-3xl font-tech font-bold text-electric mb-2">12<span class="text-lg">km</span></div>
                    <p class="text-silver text-sm">Transmission Range</p>
                </div>
                <div class="bg-gradient-to-br from-charcoal to-gunmetal p-6 rounded-xl border border-gunmetal">
                    <div class="text-3xl font-tech font-bold text-electric mb-2">72<span class="text-lg">mph</span></div>
                    <p class="text-silver text-sm">Max Speed</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Specification Overview -->
    <section id="overview" class="py-12 bg-gradient-to-b from-onyx to-charcoal">
        <div class="container mx-auto px-6">
            <div class="flex items-center mb-10 animate-slide-up">
                <div class="w-3 h-12 bg-electric mr-4"></div>
                <h2 class="text-3xl font-heading font-bold">Overview</h2>
                <span class="ml-auto text-electric font-tech text-sm">NIGHTWING X1 v2.1</span>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 animate-slide-up" style="animation-delay: 0.2s">
                <div class="bg-charcoal/50 backdrop-blur-sm border border-gunmetal rounded-2xl p-8">
                    <h3 class="text-xl font-heading font-bold text-platinum mb-6">Physical Specifications</h3>
                    <div class="space-y-6">
                        <div class="flex justify-between items-center pb-4 border-b border-gunmetal">
                            <span class="text-silver">Dimensions (Folded)</span>
                            <span class="text-electric font-tech">220×150×90 mm</span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-gunmetal">
                            <span class="text-silver">Dimensions (Unfolded)</span>
                            <span class="text-electric font-tech">430×420×180 mm</span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-gunmetal">
                            <span class="text-silver">Weight (with battery)</span>
                            <span class="text-electric font-tech">895 g</span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-gunmetal">
                            <span class="text-silver">Max Takeoff Weight</span>
                            <span class="text-electric font-tech">1.2 kg</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Construction Material</span>
                            <span class="text-electric font-tech">Carbon Fiber + Magnesium</span>
                        </div>
                    </div>
                </div>

                <div class="bg-charcoal/50 backdrop-blur-sm border border-gunmetal rounded-2xl p-8">
                    <h3 class="text-xl font-heading font-bold text-platinum mb-6">Environmental Specifications</h3>
                    <div class="space-y-6">
                        <div class="flex justify-between items-center pb-4 border-b border-gunmetal">
                            <span class="text-silver">Operating Temperature</span>
                            <span class="text-electric font-tech">-30° to 60° C</span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-gunmetal">
                            <span class="text-silver">Max Service Ceiling</span>
                            <span class="text-electric font-tech">7,000 m</span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-gunmetal">
                            <span class="text-silver">Max Wind Resistance</span>
                            <span class="text-electric font-tech">15 m/s</span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-gunmetal">
                            <span class="text-silver">Water Resistance</span>
                            <div class="flex items-center">
                                <span class="text-electric font-tech mr-2">IP54</span>
                                <span class="text-silver text-sm">(Splash Proof)</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Storage Temperature</span>
                            <span class="text-electric font-tech">-40° to 80° C</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Camera Specifications -->
    <section id="camera" class="py-12 bg-onyx">
        <div class="container mx-auto px-6">
            <div class="flex items-center mb-10 animate-slide-up">
                <div class="w-3 h-12 bg-neon mr-4"></div>
                <h2 class="text-3xl font-heading font-bold">Camera System</h2>
                <span class="ml-auto text-neon font-tech text-sm">HASSELBLAD L1D-20c</span>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 mb-12 animate-slide-up" style="animation-delay: 0.2s">
                <div class="bg-gradient-to-br from-gunmetal to-charcoal border border-gunmetal rounded-2xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-neon to-purple-600 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-camera text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-heading font-bold text-platinum">Image Sensor</h3>
                    </div>

                    <div class="space-y-5">
                        <div class="flex justify-between">
                            <span class="text-silver">Sensor Type</span>
                            <span class="text-platinum font-medium">1-inch CMOS</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Effective Pixels</span>
                            <span class="text-platinum font-medium">20 MP (5472×3648)</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Pixel Size</span>
                            <span class="text-platinum font-medium">2.4 μm</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Lens FOV</span>
                            <span class="text-platinum font-medium">84°</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Aperture</span>
                            <span class="text-platinum font-medium">f/2.8 - f/11</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Focus Range</span>
                            <span class="text-platinum font-medium">1 m to ∞</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-gunmetal to-charcoal border border-gunmetal rounded-2xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-electric to-blue-600 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-video text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-heading font-bold text-platinum">Video Capabilities</h3>
                    </div>

                    <div class="space-y-5">
                        <div class="flex justify-between">
                            <span class="text-silver">Max Resolution</span>
                            <span class="text-platinum font-medium">8K at 30fps</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">4K Resolution</span>
                            <span class="text-platinum font-medium">4K at 120fps</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Video Format</span>
                            <span class="text-platinum font-medium">H.265/H.264/ProRes</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Color Profile</span>
                            <span class="text-platinum font-medium">D-Log, HLG, Normal</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Max Bitrate</span>
                            <span class="text-platinum font-medium">200 Mbps</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Photo Format</span>
                            <span class="text-platinum font-medium">RAW (DNG), JPEG</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ISO & Shutter -->
            <div class="grid md:grid-cols-2 gap-8 animate-slide-up" style="animation-delay: 0.4s">
                <div class="bg-charcoal border border-gunmetal rounded-xl p-6">
                    <h4 class="text-lg font-heading font-bold text-platinum mb-4">ISO Range</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-silver">Video (Auto)</span>
                            <span class="text-electric font-tech">100-6400</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Video (Manual)</span>
                            <span class="text-electric font-tech">100-25600</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Photo (Auto)</span>
                            <span class="text-electric font-tech">100-3200</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Photo (Manual)</span>
                            <span class="text-electric font-tech">100-12800</span>
                        </div>
                    </div>
                </div>

                <div class="bg-charcoal border border-gunmetal rounded-xl p-6">
                    <h4 class="text-lg font-heading font-bold text-platinum mb-4">Shutter Speed</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-silver">Electronic Shutter</span>
                            <span class="text-electric font-tech">8-1/8000 s</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Photo Mode</span>
                            <span class="text-electric font-tech">Auto/Manual</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">Video Mode</span>
                            <span class="text-electric font-tech">Auto/Manual</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-silver">ND Filter</span>
                            <span class="text-electric font-tech">Built-in (ND4-ND512)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Flight Performance -->
    <section id="flight" class="py-12 bg-gradient-to-b from-charcoal to-onyx">
        <div class="container mx-auto px-6">
            <div class="flex items-center mb-10 animate-slide-up">
                <div class="w-3 h-12 bg-electric mr-4"></div>
                <h2 class="text-3xl font-heading font-bold">Flight Performance</h2>
                <span class="ml-auto text-electric font-tech text-sm">FLIGHT DYNAMICS v3.2</span>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12 animate-slide-up" style="animation-delay: 0.2s">
                <div class="bg-gradient-to-br from-gunmetal to-charcoal p-6 rounded-xl border border-gunmetal text-center">
                    <div class="text-4xl font-tech font-bold text-electric mb-2">72</div>
                    <p class="text-silver mb-2">mph</p>
                    <p class="text-platinum text-sm">Max Speed (Sport Mode)</p>
                </div>

                <div class="bg-gradient-to-br from-gunmetal to-charcoal p-6 rounded-xl border border-gunmetal text-center">
                    <div class="text-4xl font-tech font-bold text-electric mb-2">8</div>
                    <p class="text-silver mb-2">m/s</p>
                    <p class="text-platinum text-sm">Max Ascent Speed</p>
                </div>

                <div class="bg-gradient-to-br from-gunmetal to-charcoal p-6 rounded-xl border border-gunmetal text-center">
                    <div class="text-4xl font-tech font-bold text-electric mb-2">6</div>
                    <p class="text-silver mb-2">m/s</p>
                    <p class="text-platinum text-sm">Max Descent Speed</p>
                </div>

                <div class="bg-gradient-to-br from-gunmetal to-charcoal p-6 rounded-xl border border-gunmetal text-center">
                    <div class="text-4xl font-tech font-bold text-electric mb-2">±0.1</div>
                    <p class="text-silver mb-2">m</p>
                    <p class="text-platinum text-sm">Hovering Accuracy</p>
                </div>
            </div>

            <!-- Flight Modes -->
            <div class="mb-12 animate-slide-up" style="animation-delay: 0.4s">
                <h3 class="text-2xl font-heading font-bold text-platinum mb-6">Flight Modes</h3>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-charcoal border border-gunmetal p-6 rounded-xl hover:border-electric transition-colors duration-300">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-electric/20 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-robot text-electric"></i>
                            </div>
                            <h4 class="text-lg font-heading font-bold">Intelligent Flight</h4>
                        </div>
                        <p class="text-silver text-sm">ActiveTrack 5.0, Point of Interest, Waypoints, Hyperlapse</p>
                    </div>

                    <div class="bg-charcoal border border-gunmetal p-6 rounded-xl hover:border-electric transition-colors duration-300">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-electric/20 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-user text-electric"></i>
                            </div>
                            <h4 class="text-lg font-heading font-bold">Manual Modes</h4>
                        </div>
                        <p class="text-silver text-sm">Normal, Sport, Cinematic, Tripod, Custom Profiles</p>
                    </div>

                    <div class="bg-charcoal border border-gunmetal p-6 rounded-xl hover:border-electric transition-colors duration-300">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-electric/20 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-shield-alt text-electric"></i>
                            </div>
                            <h4 class="text-lg font-heading font-bold">Safety Features</h4>
                        </div>
                        <p class="text-silver text-sm">Return to Home, Low Battery RTH, Obstacle Avoidance</p>
                    </div>
                </div>
            </div>

            <!-- Obstacle Avoidance -->
            <div class="animate-slide-up" style="animation-delay: 0.6s">
                <h3 class="text-2xl font-heading font-bold text-platinum mb-6">Omni-Directional Obstacle Sensing</h3>
                <div class="bg-gradient-to-r from-charcoal to-gunmetal border border-gunmetal rounded-2xl p-8">
                    <div class="grid md:grid-cols-2 gap-8">
                        <div>
                            <h4 class="text-lg font-heading font-bold text-platinum mb-4">Sensor Configuration</h4>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-silver">Forward/Backward</span>
                                    <span class="text-electric font-tech">Wide-angle Vision + TOF</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-silver">Left/Right</span>
                                    <span class="text-electric font-tech">Wide-angle Vision</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-silver">Upward/Downward</span>
                                    <span class="text-electric font-tech">TOF Sensors</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-silver">Detection Range</span>
                                    <span class="text-electric font-tech">0.2-200 m</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-lg font-heading font-bold text-platinum mb-4">AI Features</h4>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-silver">Object Recognition</span>
                                    <span class="text-electric font-tech">Yes</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-silver">Trajectory Prediction</span>
                                    <span class="text-electric font-tech">Yes</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-silver">Advanced RTH</span>
                                    <span class="text-electric font-tech">Dynamic Path Planning</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-silver">Operating Speed</span>
                                    <span class="text-electric font-tech">Up to 15 m/s</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Battery System -->
    <section id="battery" class="py-12 bg-onyx">
        <div class="container mx-auto px-6">
            <div class="flex items-center mb-10 animate-slide-up">
                <div class="w-3 h-12 bg-gold mr-4"></div>
                <h2 class="text-3xl font-heading font-bold">Battery System</h2>
                <span class="ml-auto text-gold font-tech text-sm">QUANTUMCELL v2.0</span>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 animate-slide-up" style="animation-delay: 0.2s">
                <div class="bg-gradient-to-br from-gunmetal to-charcoal border border-gunmetal rounded-2xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-gold to-yellow-600 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-battery-full text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-heading font-bold text-platinum">Battery Specifications</h3>
                    </div>

                    <div class="space-y-5">
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Battery Type</span>
                            <span class="text-platinum font-medium">LiPo 6S</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Capacity</span>
                            <span class="text-platinum font-medium">5,950 mAh</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Voltage</span>
                            <span class="text-platinum font-medium">22.2 V</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Energy</span>
                            <span class="text-platinum font-medium">132 Wh</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Weight</span>
                            <span class="text-platinum font-medium">495 g</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Charge Time</span>
                            <span class="text-platinum font-medium">90 min (with fast charger)</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-gunmetal to-charcoal border border-gunmetal rounded-2xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-electric to-blue-600 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-charging-station text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-heading font-bold text-platinum">Flight Performance</h3>
                    </div>

                    <div class="space-y-5">
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Max Flight Time</span>
                            <span class="text-platinum font-medium">50 minutes</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Hover Time</span>
                            <span class="text-platinum font-medium">42 minutes</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Operating Temp Range</span>
                            <span class="text-platinum font-medium">-20° to 50° C</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Charging Temp Range</span>
                            <span class="text-platinum font-medium">5° to 40° C</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Cycle Life</span>
                            <span class="text-platinum font-medium">200 cycles (to 80% capacity)</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Battery Management</span>
                            <span class="text-platinum font-medium">Smart self-heating/cooling</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Transmission System -->
    <section id="transmission" class="py-12 bg-gradient-to-b from-charcoal to-onyx">
        <div class="container mx-auto px-6">
            <div class="flex items-center mb-10 animate-slide-up">
                <div class="w-3 h-12 bg-neon mr-4"></div>
                <h2 class="text-3xl font-heading font-bold">Transmission System</h2>
                <span class="ml-auto text-neon font-tech text-sm">QUANTUMTX v4.0</span>
            </div>

            <div class="grid md:grid-cols-2 gap-12 animate-slide-up" style="animation-delay: 0.2s">
                <div class="bg-gradient-to-br from-gunmetal to-charcoal border border-gunmetal rounded-2xl p-8">
                    <h3 class="text-2xl font-heading font-bold text-platinum mb-6">Transmission Specifications</h3>

                    <div class="space-y-6">
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Transmission System</span>
                            <span class="text-platinum font-medium">OcuSync 4.0+</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Max Range</span>
                            <span class="text-platinum font-medium">12 km (FCC)</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Frequency</span>
                            <span class="text-platinum font-medium">2.4 GHz & 5.8 GHz</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Live View Quality</span>
                            <span class="text-platinum font-medium">1080p/60fps</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Latency</span>
                            <span class="text-platinum font-medium">120 ms (average)</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Encryption</span>
                            <span class="text-platinum font-medium">AES-256</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-gunmetal to-charcoal border border-gunmetal rounded-2xl p-8">
                    <h3 class="text-2xl font-heading font-bold text-platinum mb-6">Remote Controller</h3>

                    <div class="space-y-6">
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Operating Frequency</span>
                            <span class="text-platinum font-medium">2.4/5.8 GHz (Auto-switching)</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Max Transmission Power</span>
                            <span class="text-platinum font-medium">26 dBm (FCC)</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Battery</span>
                            <span class="text-platinum font-medium">6,000 mAh Li-ion</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Charging</span>
                            <span class="text-platinum font-medium">USB-C PD 45W</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Operating Time</span>
                            <span class="text-platinum font-medium">4 hours</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-silver">Display</span>
                            <span class="text-platinum font-medium">5.5" 1080p OLED</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Download Section -->
    <section class="py-12 bg-onyx border-t border-gunmetal">
        <div class="container mx-auto px-6">
            <div class="text-center mb-10 animate-slide-up">
                <h2 class="text-3xl font-heading font-bold mb-6">Technical Documentation</h2>
                <p class="text-silver max-w-2xl mx-auto">Download detailed technical manuals, SDK documentation, and compliance certificates.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6 max-w-4xl mx-auto animate-slide-up" style="animation-delay: 0.2s">
                <a href="#" class="bg-charcoal border border-gunmetal p-6 rounded-xl hover:border-electric transition-all duration-300 group">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-electric/20 rounded-lg flex items-center justify-center mr-4 group-hover:bg-electric/30 transition-colors">
                            <i class="fas fa-book text-electric"></i>
                        </div>
                        <h3 class="text-lg font-heading font-bold">User Manual</h3>
                    </div>
                    <p class="text-silver text-sm">Complete operating instructions and safety guidelines (PDF, 45 pages)</p>
                    <div class="mt-4 text-electric text-sm flex items-center">
                        <span>Download</span>
                        <i class="fas fa-arrow-down ml-2"></i>
                    </div>
                </a>

                <a href="#" class="bg-charcoal border border-gunmetal p-6 rounded-xl hover:border-electric transition-all duration-300 group">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-electric/20 rounded-lg flex items-center justify-center mr-4 group-hover:bg-electric/30 transition-colors">
                            <i class="fas fa-code text-electric"></i>
                        </div>
                        <h3 class="text-lg font-heading font-bold">SDK & API</h3>
                    </div>
                    <p class="text-silver text-sm">Developer documentation for custom applications and integrations</p>
                    <div class="mt-4 text-electric text-sm flex items-center">
                        <span>View Docs</span>
                        <i class="fas fa-external-link-alt ml-2"></i>
                    </div>
                </a>

                <a href="#" class="bg-charcoal border border-gunmetal p-6 rounded-xl hover:border-electric transition-all duration-300 group">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-electric/20 rounded-lg flex items-center justify-center mr-4 group-hover:bg-electric/30 transition-colors">
                            <i class="fas fa-certificate text-electric"></i>
                        </div>
                        <h3 class="text-lg font-heading font-bold">Certifications</h3>
                    </div>
                    <p class="text-silver text-sm">FCC, CE, and other regulatory compliance certificates</p>
                    <div class="mt-4 text-electric text-sm flex items-center">
                        <span>View Certificates</span>
                        <i class="fas fa-external-link-alt ml-2"></i>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <!-- <footer class="bg-charcoal border-t border-gunmetal py-8">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-6 md:mb-0">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-gradient-to-r from-electric to-neon rounded-full flex items-center justify-center">
                            <i class="fas fa-drone text-black"></i>
                        </div>
                        <span class="text-lg font-heading font-bold">NIGHTWING X1</span>
                    </div>
                    <p class="text-silver text-sm mt-2">© 2023 Nightwing Technologies. All specifications subject to change.</p>
                </div>

                <div class="text-center md:text-right">
                    <p class="text-silver text-sm mb-2">Specification Version: 2.1.3 | Updated: Nov 2023</p>
                    <p class="text-silver text-sm">For technical support: <span class="text-electric">support@nightwingx1.com</span></p>
                </div>
            </div>
        </div>
    </footer> -->

    <!-- JavaScript -->
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Animation on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.animate-slide-up');

            elements.forEach((element, index) => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.2;

                if (elementPosition < screenPosition) {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }
            });
        }

        // Set initial state for animated elements
        document.querySelectorAll('.animate-slide-up').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        });

        // Highlight active section in navigation
        function highlightActiveSection() {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('nav a[href^="#"]');

            let currentSection = '';

            sections.forEach(section => {
                const sectionTop = section.offsetTop - 150;
                const sectionHeight = section.clientHeight;

                if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
                    currentSection = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('text-electric');
                link.classList.add('text-silver');

                if (link.getAttribute('href') === `#${currentSection}`) {
                    link.classList.remove('text-silver');
                    link.classList.add('text-electric');
                }
            });
        }

        // Initialize
        window.addEventListener('load', () => {
            animateOnScroll();
            highlightActiveSection();
        });

        window.addEventListener('scroll', () => {
            animateOnScroll();
            highlightActiveSection();
        });

        // Add hover effects to specification cards
        document.querySelectorAll('.bg-gradient-to-br').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.transition = 'transform 0.3s ease';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Create animated floating numbers in background
        function createFloatingNumbers() {
            const numbers = ['8K', '50', '12', '72', '20MP', '120fps', '6S', '95%'];
            const container = document.body;

            for (let i = 0; i < 8; i++) {
                const element = document.createElement('div');
                element.className = 'fixed pointer-events-none text-electric/10 font-tech text-2xl z-0';
                element.textContent = numbers[i];
                element.style.left = `${Math.random() * 90 + 5}%`;
                element.style.top = `${Math.random() * 90 + 5}%`;
                element.style.animation = `float ${Math.random() * 10 + 10}s ease-in-out infinite`;
                element.style.animationDelay = `${Math.random() * 5}s`;

                container.appendChild(element);
            }
        }

        // Initialize floating numbers
        document.addEventListener('DOMContentLoaded', createFloatingNumbers);
    </script>
</div>

</x-layout-normal>