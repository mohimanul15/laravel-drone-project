<x-layout-normal>

    <div class="font-sans bg-onyx text-platinum overflow-x-hidden py-40">
        <!-- Background elements -->
        <div class="fixed inset-0 bg-grid-pattern opacity-10 pointer-events-none"></div>
        <div class="fixed top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-electric to-transparent animate-scan z-40 pointer-events-none"></div>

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
                            <span class="block text-xs font-tech text-silver">PRICING</span>
                        </div>
                    </a>

                    <div class="hidden md:flex space-x-8">
                        <a href="#bundles" class="font-medium hover:text-electric transition-colors">Bundles</a>
                        <a href="#accessories" class="font-medium hover:text-electric transition-colors">Accessories</a>
                        <a href="#enterprise" class="font-medium hover:text-electric transition-colors">Enterprise</a>
                        <a href="#faq" class="font-medium hover:text-electric transition-colors">FAQ</a>
                        <a href="#compare" class="font-medium hover:text-electric transition-colors">Compare</a>
                    </div>

                    <div class="flex items-center space-x-4">
                        <span class="hidden md:inline text-electric font-tech">LIMITED STOCK</span>
                        <a href="/drone" class="px-6 py-2 bg-gradient-to-r from-electric to-neon text-black font-bold rounded-full hover:opacity-90 transition-all duration-300">
                            Back to Main
                        </a>
                    </div>
                </div>
            </div>
        </nav> -->

        <!-- Hero Pricing Section -->
        <section class="pt-16 pb-12 relative overflow-hidden">
            <div class="absolute top-1/4 left-10 w-96 h-96 bg-electric/5 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-1/4 right-10 w-96 h-96 bg-neon/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s"></div>

            <div class="container mx-auto px-6 relative z-10">
                <div class="text-center mb-12 animate-slide-up">
                    <h1 class="text-5xl md:text-6xl font-heading font-bold mb-6">
                        <span class="text-platinum">CHOOSE YOUR</span>
                        <span class="block text-electric">CONFIGURATION</span>
                    </h1>
                    <p class="text-xl text-silver max-w-3xl mx-auto">
                        Select the perfect NIGHTWING X1 package for your needs. Every bundle includes our industry-leading
                        3-year warranty and premium support.
                    </p>

                    <!-- Toggle Annual/Monthly -->
                    <div class="inline-flex items-center bg-charcoal border border-gunmetal rounded-full p-1 mt-8">
                        <button id="toggle-monthly" class="px-6 py-2 rounded-full font-medium transition-all duration-300">Monthly</button>
                        <button id="toggle-annual" class="px-6 py-2 bg-electric text-black rounded-full font-medium transition-all duration-300">One-time</button>
                    </div>
                </div>

                <!-- Pricing Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-16 animate-slide-up" style="animation-delay: 0.2s">
                    <div class="bg-charcoal/50 backdrop-blur-sm border border-gunmetal p-4 rounded-xl text-center">
                        <div class="text-2xl font-tech font-bold text-electric mb-1">3-Year</div>
                        <div class="text-sm text-silver">Warranty</div>
                    </div>
                    <div class="bg-charcoal/50 backdrop-blur-sm border border-gunmetal p-4 rounded-xl text-center">
                        <div class="text-2xl font-tech font-bold text-electric mb-1">24/7</div>
                        <div class="text-sm text-silver">Premium Support</div>
                    </div>
                    <div class="bg-charcoal/50 backdrop-blur-sm border border-gunmetal p-4 rounded-xl text-center">
                        <div class="text-2xl font-tech font-bold text-electric mb-1">Free</div>
                        <div class="text-sm text-silver">Global Shipping</div>
                    </div>
                    <div class="bg-charcoal/50 backdrop-blur-sm border border-gunmetal p-4 rounded-xl text-center">
                        <div class="text-2xl font-tech font-bold text-electric mb-1">30-Day</div>
                        <div class="text-sm text-silver">Returns</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing Bundles -->
        <section id="bundles" class="py-12">
            <div class="container mx-auto px-6">
                <div class="flex items-center mb-10">
                    <div class="w-3 h-12 bg-electric mr-4"></div>
                    <h2 class="text-3xl font-heading font-bold">Complete Bundles</h2>
                    <span class="ml-auto text-electric font-tech text-sm">SAVE UP TO 25%</span>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Standard Bundle -->
                    <div class="bg-gradient-to-b from-charcoal to-gunmetal border border-gunmetal rounded-2xl p-8 hover:border-electric transition-all duration-500 group relative overflow-hidden">
                        <div class="absolute top-4 right-4">
                            <span class="text-xs px-3 py-1 bg-gunmetal text-silver rounded-full">MOST POPULAR</span>
                        </div>

                        <div class="mb-8">
                            <h3 class="text-2xl font-heading font-bold mb-2">Standard</h3>
                            <p class="text-silver mb-6">Perfect for enthusiasts and professional photographers</p>

                            <div class="mb-6">
                                <div class="text-5xl font-tech font-bold text-platinum mb-2">
                                    <span class="annual-price">$2,999</span>
                                    <span class="monthly-price hidden">$299<span class="text-xl">/mo</span></span>
                                </div>
                                <p class="text-silver text-sm">One-time payment</p>
                            </div>

                            <button class="w-full py-4 bg-gunmetal hover:bg-electric hover:text-black rounded-xl font-bold transition-all duration-300 group-hover:scale-[1.02]">
                                <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                            </button>
                        </div>

                        <div class="border-t border-gunmetal pt-8">
                            <h4 class="font-heading font-bold mb-4 text-lg">Includes:</h4>
                            <ul class="space-y-3">
                                <li class="flex items-center">
                                    <i class="fas fa-check text-electric mr-3"></i>
                                    <span>NIGHTWING X1 Drone</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-check text-electric mr-3"></i>
                                    <span>Smart Controller</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-check text-electric mr-3"></i>
                                    <span>2x Intelligent Batteries</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-check text-electric mr-3"></i>
                                    <span>Basic Charging Hub</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-check text-electric mr-3"></i>
                                    <span>Carrying Case</span>
                                </li>
                                <li class="flex items-center opacity-60">
                                    <i class="fas fa-times text-silver mr-3"></i>
                                    <span class="text-silver">ND Filters Set</span>
                                </li>
                                <li class="flex items-center opacity-60">
                                    <i class="fas fa-times text-silver mr-3"></i>
                                    <span class="text-silver">Extended Warranty</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Shine effect -->
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-electric/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                    </div>

                    <!-- Pro Bundle -->
                    <div class="bg-gradient-to-b from-gunmetal to-charcoal border-2 border-electric rounded-2xl p-8 hover:border-neon transition-all duration-500 group relative transform scale-[1.02]">
                        <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                            <span class="px-4 py-2 bg-electric text-black font-bold rounded-full text-sm">BEST VALUE</span>
                        </div>

                        <div class="mb-8">
                            <h3 class="text-2xl font-heading font-bold mb-2">Professional</h3>
                            <p class="text-silver mb-6">Everything a professional cinematographer needs</p>

                            <div class="mb-6">
                                <div class="text-5xl font-tech font-bold text-electric mb-2">
                                    <span class="annual-price">$3,999</span>
                                    <span class="monthly-price hidden">$399<span class="text-xl">/mo</span></span>
                                </div>
                                <div class="flex items-center">
                                    <span class="text-sm text-silver line-through mr-3">$4,498</span>
                                    <span class="text-sm px-2 py-1 bg-electric/20 text-electric rounded">Save $499</span>
                                </div>
                            </div>

                            <button class="w-full py-4 bg-electric text-black font-bold rounded-xl hover:opacity-90 transition-all duration-300 group-hover:scale-[1.02]">
                                <i class="fas fa-bolt mr-2"></i> Buy Now
                            </button>
                        </div>

                        <div class="border-t border-gunmetal pt-8">
                            <h4 class="font-heading font-bold mb-4 text-lg">Includes everything in Standard, plus:</h4>
                            <ul class="space-y-3">
                                <li class="flex items-center">
                                    <i class="fas fa-plus text-neon mr-3"></i>
                                    <span>3x Intelligent Batteries</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-plus text-neon mr-3"></i>
                                    <span>Advanced Charging Hub</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-plus text-neon mr-3"></i>
                                    <span>Complete ND Filters Set (6-512)</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-plus text-neon mr-3"></i>
                                    <span>Propeller Guards</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-plus text-neon mr-3"></i>
                                    <span>Hard Travel Case</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-plus text-neon mr-3"></i>
                                    <span>1-Year Refresh Program</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Enterprise Bundle -->
                    <div class="bg-gradient-to-b from-charcoal to-gunmetal border border-gunmetal rounded-2xl p-8 hover:border-gold transition-all duration-500 group relative overflow-hidden">
                        <div class="absolute top-4 right-4">
                            <span class="text-xs px-3 py-1 bg-gold/20 text-gold rounded-full">ENTERPRISE</span>
                        </div>

                        <div class="mb-8">
                            <h3 class="text-2xl font-heading font-bold mb-2">Enterprise</h3>
                            <p class="text-silver mb-6">For commercial operations and industrial applications</p>

                            <div class="mb-6">
                                <div class="text-5xl font-tech font-bold text-platinum mb-2">
                                    <span class="annual-price">$5,999</span>
                                    <span class="monthly-price hidden">$599<span class="text-xl">/mo</span></span>
                                </div>
                                <div class="flex items-center">
                                    <span class="text-sm text-silver line-through mr-3">$7,197</span>
                                    <span class="text-sm px-2 py-1 bg-gold/20 text-gold rounded">Save $1,198</span>
                                </div>
                            </div>

                            <button class="w-full py-4 bg-gunmetal hover:bg-gold hover:text-black rounded-xl font-bold transition-all duration-300 group-hover:scale-[1.02]">
                                <i class="fas fa-building mr-2"></i> Contact Sales
                            </button>
                        </div>

                        <div class="border-t border-gunmetal pt-8">
                            <h4 class="font-heading font-bold mb-4 text-lg">Includes everything in Pro, plus:</h4>
                            <ul class="space-y-3">
                                <li class="flex items-center">
                                    <i class="fas fa-star text-gold mr-3"></i>
                                    <span>Dual Controller Setup</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-star text-gold mr-3"></i>
                                    <span>5x Intelligent Batteries</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-star text-gold mr-3"></i>
                                    <span>Enterprise Charging Station</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-star text-gold mr-3"></i>
                                    <span>RTK Module for Centimeter Accuracy</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-star text-gold mr-3"></i>
                                    <span>DJI FlightHub Enterprise</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-star text-gold mr-3"></i>
                                    <span>Priority 24/7 Support</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Bundle Comparison -->
                <div class="mt-16 text-center">
                    <p class="text-silver mb-6">Not sure which bundle is right for you?</p>
                    <a href="#compare" class="inline-flex items-center text-electric hover:text-neon transition-colors">
                        <span>Compare all bundles</span>
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Accessories -->
        <section id="accessories" class="py-12 bg-gradient-to-b from-onyx to-charcoal">
            <div class="container mx-auto px-6">
                <div class="flex items-center mb-10">
                    <div class="w-3 h-12 bg-neon mr-4"></div>
                    <h2 class="text-3xl font-heading font-bold">Accessories & Add-ons</h2>
                    <span class="ml-auto text-neon font-tech text-sm">ENHANCE YOUR EXPERIENCE</span>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Accessory 1 -->
                    <div class="bg-charcoal border border-gunmetal rounded-xl p-6 hover:border-neon transition-all duration-300 group">
                        <div class="w-16 h-16 bg-gradient-to-br from-neon to-purple-600 rounded-xl flex items-center justify-center mb-4">
                            <i class="fas fa-battery-full text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-heading font-bold mb-2">Intelligent Battery</h3>
                        <p class="text-silver text-sm mb-4">Extra 50-minute flight battery with self-heating</p>
                        <div class="flex justify-between items-center">
                            <div class="text-xl font-tech font-bold text-platinum">$199</div>
                            <button class="add-to-cart-btn px-4 py-2 bg-gunmetal hover:bg-neon hover:text-black rounded-lg text-sm transition-colors">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Accessory 2 -->
                    <div class="bg-charcoal border border-gunmetal rounded-xl p-6 hover:border-neon transition-all duration-300 group">
                        <div class="w-16 h-16 bg-gradient-to-br from-electric to-blue-600 rounded-xl flex items-center justify-center mb-4">
                            <i class="fas fa-filter text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-heading font-bold mb-2">ND Filters Set</h3>
                        <p class="text-silver text-sm mb-4">6-piece professional ND filter set (ND4-ND512)</p>
                        <div class="flex justify-between items-center">
                            <div class="text-xl font-tech font-bold text-platinum">$149</div>
                            <button class="add-to-cart-btn px-4 py-2 bg-gunmetal hover:bg-neon hover:text-black rounded-lg text-sm transition-colors">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Accessory 3 -->
                    <div class="bg-charcoal border border-gunmetal rounded-xl p-6 hover:border-neon transition-all duration-300 group">
                        <div class="w-16 h-16 bg-gradient-to-br from-gold to-yellow-600 rounded-xl flex items-center justify-center mb-4">
                            <i class="fas fa-suitcase text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-heading font-bold mb-2">Hard Travel Case</h3>
                        <p class="text-silver text-sm mb-4">Waterproof hard case with custom foam inserts</p>
                        <div class="flex justify-between items-center">
                            <div class="text-xl font-tech font-bold text-platinum">$299</div>
                            <button class="add-to-cart-btn px-4 py-2 bg-gunmetal hover:bg-neon hover:text-black rounded-lg text-sm transition-colors">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Accessory 4 -->
                    <div class="bg-charcoal border border-gunmetal rounded-xl p-6 hover:border-neon transition-all duration-300 group">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center mb-4">
                            <i class="fas fa-satellite-dish text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-heading font-bold mb-2">RTK Module</h3>
                        <p class="text-silver text-sm mb-4">Centimeter-level positioning for surveying</p>
                        <div class="flex justify-between items-center">
                            <div class="text-xl font-tech font-bold text-platinum">$599</div>
                            <button class="add-to-cart-btn px-4 py-2 bg-gunmetal hover:bg-neon hover:text-black rounded-lg text-sm transition-colors">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- More accessories button -->
                <div class="text-center mt-10">
                    <button id="show-more-accessories" class="px-6 py-3 bg-gunmetal hover:bg-electric hover:text-black rounded-xl font-medium transition-colors">
                        <i class="fas fa-chevron-down mr-2"></i> Show All Accessories (12+)
                    </button>
                </div>

                <!-- Hidden accessories -->
                <div id="more-accessories" class="hidden mt-8">
                    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Additional accessories would go here -->
                    </div>
                </div>
            </div>
        </section>

        <!-- Financing Options -->
        <section class="py-12">
            <div class="container mx-auto px-6">
                <div class="bg-gradient-to-r from-charcoal to-gunmetal border border-gunmetal rounded-2xl p-10">
                    <div class="grid lg:grid-cols-2 gap-10 items-center">
                        <div>
                            <h2 class="text-3xl font-heading font-bold mb-6">
                                <span class="text-platinum">Flexible</span>
                                <span class="block text-electric">Financing Options</span>
                            </h2>
                            <p class="text-silver mb-8">
                                Get your NIGHTWING X1 today with our flexible payment plans.
                                0% APR financing available for qualified customers.
                            </p>

                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-electric mr-3"></i>
                                    <span>0% APR for 12 months</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-electric mr-3"></i>
                                    <span>No credit check for leases over $5,000</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-electric mr-3"></i>
                                    <span>Quick approval in under 2 hours</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-electric mr-3"></i>
                                    <span>Business and personal plans available</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-onyx border border-gunmetal rounded-xl p-8">
                            <h3 class="text-xl font-heading font-bold mb-6">Monthly Payment Calculator</h3>

                            <div class="mb-6">
                                <label class="block text-silver mb-2">Select Bundle</label>
                                <select id="bundle-select" class="w-full bg-gunmetal border border-charcoal rounded-lg px-4 py-3 text-platinum focus:outline-none focus:ring-2 focus:ring-electric">
                                    <option value="2999">Standard Bundle - $2,999</option>
                                    <option value="3999">Professional Bundle - $3,999</option>
                                    <option value="5999">Enterprise Bundle - $5,999</option>
                                </select>
                            </div>

                            <div class="mb-6">
                                <label class="block text-silver mb-2">Term Length</label>
                                <div class="flex space-x-2">
                                    <button class="term-btn active flex-1 py-3 bg-electric text-black rounded-lg font-medium">12 months</button>
                                    <button class="term-btn flex-1 py-3 bg-gunmetal hover:bg-electric/20 rounded-lg font-medium transition-colors">24 months</button>
                                    <button class="term-btn flex-1 py-3 bg-gunmetal hover:bg-electric/20 rounded-lg font-medium transition-colors">36 months</button>
                                </div>
                            </div>

                            <div class="border-t border-gunmetal pt-6">
                                <div class="flex justify-between mb-2">
                                    <span class="text-silver">Monthly Payment</span>
                                    <span id="monthly-payment" class="text-3xl font-tech font-bold text-electric">$250</span>
                                </div>
                                <div class="flex justify-between text-sm text-silver">
                                    <span>Total Cost</span>
                                    <span id="total-cost">$2,999</span>
                                </div>
                                <div class="flex justify-between text-sm text-silver">
                                    <span>Interest</span>
                                    <span class="text-electric">$0 (0% APR)</span>
                                </div>
                            </div>

                            <button class="w-full py-4 bg-electric text-black font-bold rounded-xl mt-8 hover:opacity-90 transition-opacity">
                                <i class="fas fa-file-signature mr-2"></i> Apply for Financing
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Compare Bundles -->
        <section id="compare" class="py-12 bg-gradient-to-b from-charcoal to-onyx">
            <div class="container mx-auto px-6">
                <div class="flex items-center mb-10">
                    <div class="w-3 h-12 bg-gold mr-4"></div>
                    <h2 class="text-3xl font-heading font-bold">Bundle Comparison</h2>
                    <span class="ml-auto text-gold font-tech text-sm">SIDE-BY-SIDE</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="border-b border-gunmetal">
                                <th class="text-left py-6 pr-8"></th>
                                <th class="text-center py-6 px-8">
                                    <div class="font-heading font-bold text-lg">Standard</div>
                                    <div class="text-electric font-tech text-2xl">$2,999</div>
                                </th>
                                <th class="text-center py-6 px-8 border-x border-gunmetal bg-charcoal/50">
                                    <div class="font-heading font-bold text-lg">Professional</div>
                                    <div class="text-electric font-tech text-2xl">$3,999</div>
                                    <div class="text-xs text-electric mt-1">BEST VALUE</div>
                                </th>
                                <th class="text-center py-6 px-8">
                                    <div class="font-heading font-bold text-lg">Enterprise</div>
                                    <div class="text-electric font-tech text-2xl">$5,999</div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-gunmetal">
                                <td class="py-4 pr-8 font-medium">NIGHTWING X1 Drone</td>
                                <td class="text-center py-4 px-8"><i class="fas fa-check text-electric"></i></td>
                                <td class="text-center py-4 px-8 border-x border-gunmetal bg-charcoal/50"><i class="fas fa-check text-electric"></i></td>
                                <td class="text-center py-4 px-8"><i class="fas fa-check text-electric"></i></td>
                            </tr>
                            <tr class="border-b border-gunmetal">
                                <td class="py-4 pr-8 font-medium">Smart Controller</td>
                                <td class="text-center py-4 px-8"><i class="fas fa-check text-electric"></i></td>
                                <td class="text-center py-4 px-8 border-x border-gunmetal bg-charcoal/50"><i class="fas fa-check text-electric"></i></td>
                                <td class="text-center py-4 px-8"><i class="fas fa-check text-electric"></i></td>
                            </tr>
                            <tr class="border-b border-gunmetal">
                                <td class="py-4 pr-8 font-medium">Batteries</td>
                                <td class="text-center py-4 px-8">2</td>
                                <td class="text-center py-4 px-8 border-x border-gunmetal bg-charcoal/50">3</td>
                                <td class="text-center py-4 px-8">5</td>
                            </tr>
                            <tr class="border-b border-gunmetal">
                                <td class="py-4 pr-8 font-medium">Charging Hub</td>
                                <td class="text-center py-4 px-8">Basic</td>
                                <td class="text-center py-4 px-8 border-x border-gunmetal bg-charcoal/50">Advanced</td>
                                <td class="text-center py-4 px-8">Enterprise</td>
                            </tr>
                            <tr class="border-b border-gunmetal">
                                <td class="py-4 pr-8 font-medium">ND Filters Set</td>
                                <td class="text-center py-4 px-8"><i class="fas fa-times text-silver"></i></td>
                                <td class="text-center py-4 px-8 border-x border-gunmetal bg-charcoal/50"><i class="fas fa-check text-electric"></i></td>
                                <td class="text-center py-4 px-8"><i class="fas fa-check text-electric"></i></td>
                            </tr>
                            <tr class="border-b border-gunmetal">
                                <td class="py-4 pr-8 font-medium">Carrying Case</td>
                                <td class="text-center py-4 px-8">Soft Case</td>
                                <td class="text-center py-4 px-8 border-x border-gunmetal bg-charcoal/50">Hard Case</td>
                                <td class="text-center py-4 px-8">Hard Case + Pelican</td>
                            </tr>
                            <tr class="border-b border-gunmetal">
                                <td class="py-4 pr-8 font-medium">Warranty</td>
                                <td class="text-center py-4 px-8">3 Years</td>
                                <td class="text-center py-4 px-8 border-x border-gunmetal bg-charcoal/50">3 Years + Refresh</td>
                                <td class="text-center py-4 px-8">3 Years + Priority</td>
                            </tr>
                            <tr class="border-b border-gunmetal">
                                <td class="py-4 pr-8 font-medium">RTK Module</td>
                                <td class="text-center py-4 px-8"><i class="fas fa-times text-silver"></i></td>
                                <td class="text-center py-4 px-8 border-x border-gunmetal bg-charcoal/50"><i class="fas fa-times text-silver"></i></td>
                                <td class="text-center py-4 px-8"><i class="fas fa-check text-electric"></i></td>
                            </tr>
                            <tr class="border-b border-gunmetal">
                                <td class="py-4 pr-8 font-medium">Support</td>
                                <td class="text-center py-4 px-8">Standard</td>
                                <td class="text-center py-4 px-8 border-x border-gunmetal bg-charcoal/50">Priority</td>
                                <td class="text-center py-4 px-8">24/7 Enterprise</td>
                            </tr>
                            <tr>
                                <td class="py-6 pr-8"></td>
                                <td class="text-center py-6 px-8">
                                    <button class="px-6 py-3 bg-gunmetal hover:bg-electric hover:text-black rounded-xl font-medium transition-colors w-full">
                                        Select Standard
                                    </button>
                                </td>
                                <td class="text-center py-6 px-8 border-x border-gunmetal bg-charcoal/50">
                                    <button class="px-6 py-3 bg-electric text-black font-bold rounded-xl hover:opacity-90 transition-opacity w-full">
                                        Select Professional
                                    </button>
                                </td>
                                <td class="text-center py-6 px-8">
                                    <button class="px-6 py-3 bg-gunmetal hover:bg-gold hover:text-black rounded-xl font-medium transition-colors w-full">
                                        Contact Sales
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section id="faq" class="py-12">
            <div class="container mx-auto px-6">
                <div class="flex items-center mb-10">
                    <div class="w-3 h-12 bg-electric mr-4"></div>
                    <h2 class="text-3xl font-heading font-bold">Frequently Asked Questions</h2>
                    <span class="ml-auto text-electric font-tech text-sm">GOT QUESTIONS?</span>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <div class="faq-item bg-charcoal border border-gunmetal rounded-xl p-6 mb-6">
                            <div class="flex justify-between items-center cursor-pointer">
                                <h3 class="text-lg font-heading font-bold">What's included in the warranty?</h3>
                                <i class="fas fa-chevron-down text-electric transition-transform"></i>
                            </div>
                            <div class="faq-answer mt-4 hidden">
                                <p class="text-silver">All NIGHTWING X1 bundles include a 3-year comprehensive warranty covering manufacturing defects, battery cells, and electronic components. Accidental damage coverage is available as an add-on.</p>
                            </div>
                        </div>

                        <div class="faq-item bg-charcoal border border-gunmetal rounded-xl p-6 mb-6">
                            <div class="flex justify-between items-center cursor-pointer">
                                <h3 class="text-lg font-heading font-bold">Do you offer educational discounts?</h3>
                                <i class="fas fa-chevron-down text-electric transition-transform"></i>
                            </div>
                            <div class="faq-answer mt-4 hidden">
                                <p class="text-silver">Yes, we offer a 15% educational discount for students, teachers, and educational institutions. Contact our sales team with proof of educational status to receive your discount code.</p>
                            </div>
                        </div>

                        <div class="faq-item bg-charcoal border border-gunmetal rounded-xl p-6">
                            <div class="flex justify-between items-center cursor-pointer">
                                <h3 class="text-lg font-heading font-bold">What is the Refresh Program?</h3>
                                <i class="fas fa-chevron-down text-electric transition-transform"></i>
                            </div>
                            <div class="faq-answer mt-4 hidden">
                                <p class="text-silver">The Refresh Program allows you to replace your NIGHTWING X1 within one year if it's damaged beyond repair for a small service fee. Available with Professional and Enterprise bundles.</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="faq-item bg-charcoal border border-gunmetal rounded-xl p-6 mb-6">
                            <div class="flex justify-between items-center cursor-pointer">
                                <h3 class="text-lg font-heading font-bold">How long does shipping take?</h3>
                                <i class="fas fa-chevron-down text-electric transition-transform"></i>
                            </div>
                            <div class="faq-answer mt-4 hidden">
                                <p class="text-silver">Orders ship within 24 hours. Free express shipping delivers in 2-3 business days domestically and 5-7 days internationally. Enterprise orders include priority shipping (1-2 days).</p>
                            </div>
                        </div>

                        <div class="faq-item bg-charcoal border border-gunmetal rounded-xl p-6 mb-6">
                            <div class="flex justify-between items-center cursor-pointer">
                                <h3 class="text-lg font-heading font-bold">Can I upgrade my bundle later?</h3>
                                <i class="fas fa-chevron-down text-electric transition-transform"></i>
                            </div>
                            <div class="faq-answer mt-4 hidden">
                                <p class="text-silver">Yes, you can upgrade within 90 days of purchase by paying the difference plus a 10% upgrade fee. Contact support to initiate a bundle upgrade.</p>
                            </div>
                        </div>

                        <div class="faq-item bg-charcoal border border-gunmetal rounded-xl p-6">
                            <div class="flex justify-between items-center cursor-pointer">
                                <h3 class="text-lg font-heading font-bold">What payment methods do you accept?</h3>
                                <i class="fas fa-chevron-down text-electric transition-transform"></i>
                            </div>
                            <div class="faq-answer mt-4 hidden">
                                <p class="text-silver">We accept all major credit cards (Visa, MasterCard, Amex), PayPal, Apple Pay, Google Pay, bank transfers, and offer financing through our partners.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-10">
                    <p class="text-silver mb-4">Still have questions?</p>
                    <a href="mailto:sales@nightwingx1.com" class="inline-flex items-center px-6 py-3 bg-electric text-black font-bold rounded-xl hover:opacity-90 transition-opacity">
                        <i class="fas fa-envelope mr-2"></i> Contact Sales Team
                    </a>
                </div>
            </div>
        </section>

        <!-- Shopping Cart Sidebar -->
        <div id="cart-sidebar" class="fixed top-0 right-0 h-full w-96 bg-charcoal border-l border-gunmetal transform translate-x-full transition-transform duration-500 z-50">
            <div class="p-6 h-full flex flex-col">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-heading font-bold">Your Cart</h2>
                    <button id="close-cart" class="w-10 h-10 bg-gunmetal rounded-full flex items-center justify-center hover:bg-electric hover:text-black transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div id="cart-items" class="flex-grow overflow-y-auto mb-6">
                    <!-- Cart items will be added here dynamically -->
                    <div class="text-center py-12 text-silver">
                        <i class="fas fa-shopping-cart text-4xl mb-4 opacity-30"></i>
                        <p>Your cart is empty</p>
                    </div>
                </div>

                <div class="border-t border-gunmetal pt-6">
                    <div class="flex justify-between mb-4">
                        <span class="text-silver">Subtotal</span>
                        <span id="cart-subtotal" class="text-xl font-tech font-bold text-electric">$0</span>
                    </div>
                    <div class="flex justify-between mb-6 text-sm text-silver">
                        <span>Shipping</span>
                        <span class="text-electric">FREE</span>
                    </div>

                    <button id="checkout-btn" class="w-full py-4 bg-gradient-to-r from-electric to-neon text-black font-bold rounded-xl hover:opacity-90 transition-opacity mb-4">
                        Proceed to Checkout
                    </button>

                    <p class="text-xs text-center text-silver">
                        <i class="fas fa-lock mr-1"></i> Secure checkout • 256-bit encryption
                    </p>
                </div>
            </div>
        </div>

        <!-- Cart Overlay -->
        <div id="cart-overlay" class="fixed inset-0 bg-black/50 z-40 hidden"></div>

        <!-- Cart Button -->
        <button id="cart-button" class="fixed bottom-6 right-6 w-16 h-16 bg-gradient-to-r from-electric to-neon rounded-full flex items-center justify-center text-black font-bold shadow-2xl z-40 hover:scale-110 transition-transform duration-300">
            <i class="fas fa-shopping-cart text-xl"></i>
            <span id="cart-count" class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 rounded-full text-xs flex items-center justify-center">0</span>
        </button>

        <!-- CTA Section -->
        <section class="py-12 bg-gradient-to-b from-onyx to-charcoal">
            <div class="container mx-auto px-6">
                <div class="bg-gradient-to-r from-charcoal to-gunmetal border border-electric rounded-2xl p-10 text-center">
                    <h2 class="text-3xl font-heading font-bold mb-6">
                        <span class="text-platinum">Ready to Elevate Your</span>
                        <span class="block text-electric">Aerial Capabilities?</span>
                    </h2>
                    <p class="text-xl text-silver max-w-2xl mx-auto mb-8">
                        Join thousands of professionals who trust NIGHTWING X1 for their most demanding aerial projects.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center gap-6">
                        <button class="px-8 py-4 bg-electric text-black font-bold rounded-xl hover:opacity-90 transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-shopping-cart mr-3"></i> Buy Professional Bundle
                        </button>
                        <a href="/specs" class="px-8 py-4 bg-gunmetal hover:bg-electric/20 rounded-xl font-bold transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-file-alt mr-3"></i> View Full Specifications
                        </a>
                    </div>
                    <p class="text-silver text-sm mt-8">
                        <i class="fas fa-shield-alt mr-2"></i> 3-year warranty • 30-day money-back guarantee • Free global shipping
                    </p>
                </div>
            </div>
        </section>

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
                            Professional aerial solutions with cutting-edge technology and uncompromising quality.
                        </p>
                    </div>

                    <div>
                        <h4 class="font-heading font-bold mb-4">Pricing & Plans</h4>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="#bundles" class="text-silver hover:text-electric text-sm transition-colors">Bundles</a>
                            <a href="#accessories" class="text-silver hover:text-electric text-sm transition-colors">Accessories</a>
                            <a href="#compare" class="text-silver hover:text-electric text-sm transition-colors">Compare</a>
                            <a href="#faq" class="text-silver hover:text-electric text-sm transition-colors">FAQ</a>
                            <a href="/specs" class="text-silver hover:text-electric text-sm transition-colors">Specifications</a>
                            <a href="/gallery" class="text-silver hover:text-electric text-sm transition-colors">Gallery</a>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-heading font-bold mb-4">Need Help?</h4>
                        <div class="space-y-2">
                            <div class="flex items-center text-sm text-silver">
                                <i class="fas fa-phone text-electric mr-3"></i>
                                <span>1-800-NIGHTWING</span>
                            </div>
                            <div class="flex items-center text-sm text-silver">
                                <i class="fas fa-envelope text-electric mr-3"></i>
                                <span>sales@nightwingx1.com</span>
                            </div>
                            <div class="flex items-center text-sm text-silver">
                                <i class="fas fa-clock text-electric mr-3"></i>
                                <span>24/7 Support Available</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gunmetal mt-8 pt-8 text-center text-silver text-sm">
                    <p>© 2023 Nightwing Technologies. Prices subject to change. All specifications subject to change without notice.</p>
                    <p class="mt-2">Financing available through Nightwing Financial Services. 0% APR for qualified customers.</p>
                </div>
            </div>
        </footer> -->

        <!-- JavaScript -->
        <script>
            // Toggle annual/monthly pricing
            const toggleMonthly = document.getElementById('toggle-monthly');
            const toggleAnnual = document.getElementById('toggle-annual');
            const annualPrices = document.querySelectorAll('.annual-price');
            const monthlyPrices = document.querySelectorAll('.monthly-price');

            toggleMonthly.addEventListener('click', function() {
                toggleMonthly.classList.remove('bg-gunmetal', 'text-silver');
                toggleMonthly.classList.add('bg-electric', 'text-black');
                toggleAnnual.classList.remove('bg-electric', 'text-black');
                toggleAnnual.classList.add('bg-gunmetal', 'text-silver');

                annualPrices.forEach(price => price.classList.add('hidden'));
                monthlyPrices.forEach(price => price.classList.remove('hidden'));
            });

            toggleAnnual.addEventListener('click', function() {
                toggleAnnual.classList.remove('bg-gunmetal', 'text-silver');
                toggleAnnual.classList.add('bg-electric', 'text-black');
                toggleMonthly.classList.remove('bg-electric', 'text-black');
                toggleMonthly.classList.add('bg-gunmetal', 'text-silver');

                annualPrices.forEach(price => price.classList.remove('hidden'));
                monthlyPrices.forEach(price => price.classList.add('hidden'));
            });

            // Shopping cart functionality
            const cartButton = document.getElementById('cart-button');
            const cartSidebar = document.getElementById('cart-sidebar');
            const cartOverlay = document.getElementById('cart-overlay');
            const closeCart = document.getElementById('close-cart');
            const cartCount = document.getElementById('cart-count');
            const cartSubtotal = document.getElementById('cart-subtotal');
            const cartItems = document.getElementById('cart-items');
            const checkoutBtn = document.getElementById('checkout-btn');

            let cart = [];

            // Open/close cart
            cartButton.addEventListener('click', () => {
                cartSidebar.classList.remove('translate-x-full');
                cartOverlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });

            closeCart.addEventListener('click', closeCartSidebar);
            cartOverlay.addEventListener('click', closeCartSidebar);

            function closeCartSidebar() {
                cartSidebar.classList.add('translate-x-full');
                cartOverlay.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            // Add to cart buttons
            document.querySelectorAll('button:not(.add-to-cart-btn)').forEach(button => {
                if (button.textContent.includes('Add to Cart') || button.textContent.includes('Buy Now') || button.textContent.includes('Select')) {
                    button.addEventListener('click', function() {
                        const bundleCard = this.closest('.bg-gradient-to-b');
                        if (bundleCard) {
                            const title = bundleCard.querySelector('h3').textContent;
                            const priceText = bundleCard.querySelector('.annual-price').textContent;
                            const price = parseInt(priceText.replace('$', '').replace(',', ''));

                            addToCart(title, price, 'bundle');

                            // Animation feedback
                            this.style.transform = 'scale(0.95)';
                            setTimeout(() => {
                                this.style.transform = '';
                            }, 200);
                        }
                    });
                }
            });

            // Add accessory to cart
            document.querySelectorAll('.add-to-cart-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const card = this.closest('.bg-charcoal');
                    const title = card.querySelector('h3').textContent;
                    const priceText = card.querySelector('.font-tech').textContent;
                    const price = parseInt(priceText.replace('$', '').replace(',', ''));

                    addToCart(title, price, 'accessory');

                    // Animation feedback
                    this.innerHTML = '<i class="fas fa-check"></i>';
                    this.classList.remove('bg-gunmetal', 'hover:bg-neon');
                    this.classList.add('bg-electric', 'text-black');

                    setTimeout(() => {
                        this.innerHTML = '<i class="fas fa-plus"></i>';
                        this.classList.remove('bg-electric', 'text-black');
                        this.classList.add('bg-gunmetal', 'hover:bg-neon');
                    }, 1000);
                });
            });

            function addToCart(title, price, type) {
                cart.push({
                    title,
                    price,
                    type
                });
                updateCartUI();

                // Show notification
                showNotification(`Added ${title} to cart`);
            }

            function updateCartUI() {
                // Update count
                cartCount.textContent = cart.length;

                // Update subtotal
                const subtotal = cart.reduce((sum, item) => sum + item.price, 0);
                cartSubtotal.textContent = `$${subtotal.toLocaleString()}`;

                // Update cart items
                if (cart.length === 0) {
                    cartItems.innerHTML = `
                    <div class="text-center py-12 text-silver">
                        <i class="fas fa-shopping-cart text-4xl mb-4 opacity-30"></i>
                        <p>Your cart is empty</p>
                    </div>
                `;
                    checkoutBtn.disabled = true;
                    checkoutBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    return;
                }

                checkoutBtn.disabled = false;
                checkoutBtn.classList.remove('opacity-50', 'cursor-not-allowed');

                cartItems.innerHTML = cart.map((item, index) => `
                <div class="flex items-center justify-between mb-4 p-4 bg-gunmetal rounded-lg">
                    <div>
                        <h4 class="font-medium mb-1">${item.title}</h4>
                        <p class="text-sm text-silver">${item.type === 'bundle' ? 'Complete Bundle' : 'Accessory'}</p>
                    </div>
                    <div class="text-right">
                        <div class="font-tech font-bold text-electric">$${item.price.toLocaleString()}</div>
                        <button class="remove-item text-xs text-silver hover:text-red-400 mt-1" data-index="${index}">
                            Remove
                        </button>
                    </div>
                </div>
            `).join('');

                // Add event listeners to remove buttons
                document.querySelectorAll('.remove-item').forEach(button => {
                    button.addEventListener('click', function() {
                        const index = parseInt(this.getAttribute('data-index'));
                        cart.splice(index, 1);
                        updateCartUI();
                    });
                });
            }

            // Checkout button
            checkoutBtn.addEventListener('click', function() {
                if (cart.length === 0) return;

                const total = cart.reduce((sum, item) => sum + item.price, 0);
                alert(`Proceeding to checkout\n\nItems: ${cart.length}\nTotal: $${total.toLocaleString()}\n\nIn a real application, this would redirect to a checkout page.`);
                cart = [];
                updateCartUI();
                closeCartSidebar();
            });

            // Show more accessories
            const showMoreBtn = document.getElementById('show-more-accessories');
            const moreAccessories = document.getElementById('more-accessories');

            showMoreBtn.addEventListener('click', function() {
                moreAccessories.classList.toggle('hidden');

                if (moreAccessories.classList.contains('hidden')) {
                    this.innerHTML = '<i class="fas fa-chevron-down mr-2"></i> Show All Accessories (12+)';
                } else {
                    this.innerHTML = '<i class="fas fa-chevron-up mr-2"></i> Show Less';
                }
            });

            // Financing calculator
            const bundleSelect = document.getElementById('bundle-select');
            const termButtons = document.querySelectorAll('.term-btn');
            const monthlyPayment = document.getElementById('monthly-payment');
            const totalCost = document.getElementById('total-cost');

            function updateFinancing() {
                const price = parseInt(bundleSelect.value);
                const activeTerm = document.querySelector('.term-btn.active');
                const term = activeTerm.textContent.includes('12') ? 12 :
                    activeTerm.textContent.includes('24') ? 24 : 36;

                const monthly = Math.round(price / term);
                monthlyPayment.textContent = `$${monthly}`;
                totalCost.textContent = `$${price.toLocaleString()}`;
            }

            bundleSelect.addEventListener('change', updateFinancing);

            termButtons.forEach(button => {
                button.addEventListener('click', function() {
                    termButtons.forEach(btn => {
                        btn.classList.remove('active', 'bg-electric', 'text-black');
                        btn.classList.add('bg-gunmetal', 'hover:bg-electric/20');
                    });

                    this.classList.remove('bg-gunmetal', 'hover:bg-electric/20');
                    this.classList.add('active', 'bg-electric', 'text-black');

                    updateFinancing();
                });
            });

            // FAQ accordion
            document.querySelectorAll('.faq-item').forEach(item => {
                const question = item.querySelector('.flex');
                const answer = item.querySelector('.faq-answer');
                const icon = item.querySelector('.fa-chevron-down');

                question.addEventListener('click', function() {
                    const isOpen = !answer.classList.contains('hidden');

                    // Close all other FAQs
                    document.querySelectorAll('.faq-answer').forEach(ans => {
                        ans.classList.add('hidden');
                    });
                    document.querySelectorAll('.faq-item .fa-chevron-down').forEach(ic => {
                        ic.style.transform = 'rotate(0deg)';
                    });

                    // Toggle current
                    if (isOpen) {
                        answer.classList.add('hidden');
                        icon.style.transform = 'rotate(0deg)';
                    } else {
                        answer.classList.remove('hidden');
                        icon.style.transform = 'rotate(180deg)';
                    }
                });
            });

            // Notification function
            function showNotification(message) {
                const notification = document.createElement('div');
                notification.className = 'fixed top-24 right-6 bg-electric text-black px-6 py-3 rounded-xl font-medium shadow-2xl z-50 transform translate-x-full transition-transform duration-500';
                notification.textContent = message;

                document.body.appendChild(notification);

                setTimeout(() => {
                    notification.classList.remove('translate-x-full');
                }, 10);

                setTimeout(() => {
                    notification.classList.add('translate-x-full');
                    setTimeout(() => {
                        document.body.removeChild(notification);
                    }, 500);
                }, 3000);
            }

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

            // Animate elements on scroll
            function animateOnScroll() {
                const elements = document.querySelectorAll('.bg-gradient-to-b');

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
            document.querySelectorAll('.bg-gradient-to-b').forEach((el, index) => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                el.style.transition = `opacity 0.8s ease ${index * 0.1}s, transform 0.8s ease ${index * 0.1}s`;
            });

            // Initialize
            window.addEventListener('load', animateOnScroll);
            window.addEventListener('scroll', animateOnScroll);

            // Create floating price tags
            function createFloatingPrices() {
                const prices = ['$2,999', '$3,999', '$199', '$149', '$599'];
                const container = document.body;

                for (let i = 0; i < 5; i++) {
                    const element = document.createElement('div');
                    element.className = 'fixed pointer-events-none text-electric/10 font-tech text-2xl z-0';
                    element.textContent = prices[i];
                    element.style.left = `${Math.random() * 90 + 5}%`;
                    element.style.top = `${Math.random() * 90 + 5}%`;
                    element.style.animation = `float ${Math.random() * 20 + 20}s ease-in-out infinite`;
                    element.style.animationDelay = `${Math.random() * 5}s`;

                    container.appendChild(element);
                }
            }

            // Initialize floating prices
            document.addEventListener('DOMContentLoaded', createFloatingPrices);
        </script>
        </div>
</x-layout-normal>