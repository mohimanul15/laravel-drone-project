<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Features | AeroSky X1</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; bg-color: #0f172a; }
        .feature-gradient { background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%); }
        .glass-card { background: rgba(255, 255, 255, 0.02); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body class="bg-[#0f172a] text-white">

    <header class="pt-32 pb-16 px-6 text-center">
        <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-4">Engineered for <span class="text-cyan-400">Excellence.</span></h1>
        <p class="text-gray-400 text-lg max-w-2xl mx-auto">Every component of the AeroSky X1 is designed to push the boundaries of what's possible in the sky.</p>
    </header>

    <section class="max-w-7xl mx-auto px-6 space-y-32 pb-24">

        <div class="flex flex-col lg:flex-row items-center gap-16">
            <div class="lg:w-1/2">
                <span class="text-cyan-400 font-bold tracking-widest uppercase text-sm">Imaging System</span>
                <h2 class="text-4xl font-bold mt-4 mb-6">8K Hasselblad Sensor</h2>
                <p class="text-gray-400 leading-relaxed mb-6">
                    Capture the world in breathtaking detail. The X1 features a 1-inch CMOS sensor capable of 8K/60fps video and 48MP RAW photos. With a dynamic range of 14 stops, shadows and highlights are preserved with clinical precision.
                </p>
                <ul class="space-y-3 text-sm text-gray-300">
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"></path></svg>
                        10-bit D-Log M Color Profile
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"></path></svg>
                        Adjustable Aperture (f/2.8 - f/11)
                    </li>
                </ul>
            </div>
            <div class="lg:w-1/2 rounded-3xl overflow-hidden shadow-2xl shadow-cyan-500/10">
                <img src="https://images.unsplash.com/photo-1508614589041-895b88991e3e?auto=format&fit=crop&q=80&w=1000" alt="Camera Lens Detail" class="w-full">
            </div>
        </div>

        <div class="flex flex-col lg:flex-row-reverse items-center gap-16">
            <div class="lg:w-1/2">
                <span class="text-indigo-400 font-bold tracking-widest uppercase text-sm">Propulsion</span>
                <h2 class="text-4xl font-bold mt-4 mb-6">Stealth Drive Motors</h2>
                <p class="text-gray-400 leading-relaxed mb-6">
                    Our proprietary brushless motors are 30% quieter than the competition. The aerodynamic carbon-fiber propellers allow for a top speed of 75mph while maintaining rock-solid stability in winds up to 40mph.
                </p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="glass-card p-4 rounded-xl">
                        <p class="text-2xl font-bold text-white">45min</p>
                        <p class="text-xs text-gray-500 uppercase">Max Flight Time</p>
                    </div>
                    <div class="glass-card p-4 rounded-xl">
                        <p class="text-2xl font-bold text-white">Level 7</p>
                        <p class="text-xs text-gray-500 uppercase">Wind Resistance</p>
                    </div>
                </div>
            </div>
            <div class="lg:w-1/2 rounded-3xl overflow-hidden shadow-2xl shadow-indigo-500/10">
                <img src="https://images.unsplash.com/photo-1527977966376-1c8408f9f108?auto=format&fit=crop&q=80&w=1000" alt="Drone in flight" class="w-full">
            </div>
        </div>

        <div class="pt-16">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold">Smart Intelligence Features</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="glass-card p-10 rounded-[2rem] hover:bg-white/5 transition duration-500">
                    <div class="text-cyan-400 mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M9 20l-5.447-2.724A2 2 0 013 15.488V5.512a2 2 0 011.553-1.943L9 2l6 3 5.447-2.724A2 2 0 0121 4.224v9.976a2 2 0 01-1.553 1.943L15 22l-6-2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Precision Waypoints 3.0</h3>
                    <p class="text-gray-400 text-sm">Plan complex flight paths with centimeter-level accuracy using the integrated RTK module.</p>
                </div>

                <div class="glass-card p-10 rounded-[2rem] hover:bg-white/5 transition duration-500">
                    <div class="text-cyan-400 mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">ActiveTrack AI</h3>
                    <p class="text-gray-400 text-sm">The X1 can lock onto subjects and follow them autonomously, even through dense forests.</p>
                </div>

                <div class="glass-card p-10 rounded-[2rem] hover:bg-white/5 transition duration-500">
                    <div class="text-cyan-400 mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">OcuSync 4.0</h3>
                    <p class="text-gray-400 text-sm">Enjoy a crystal clear 1080p/60fps live feed from up to 15km away with zero interference.</p>
                </div>
            </div>
        </div>

    </section>

    <section class="bg-black/40 py-24">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-12 text-center">Technical Specifications</h2>
            <div class="space-y-4">
                <div class="flex justify-between py-4 border-b border-white/10">
                    <span class="text-gray-500 uppercase text-xs tracking-widest font-bold">Takeoff Weight</span>
                    <span class="text-white font-medium">890g</span>
                </div>
                <div class="flex justify-between py-4 border-b border-white/10">
                    <span class="text-gray-500 uppercase text-xs tracking-widest font-bold">Max Ascent Speed</span>
                    <span class="text-white font-medium">8 m/s</span>
                </div>
                <div class="flex justify-between py-4 border-b border-white/10">
                    <span class="text-gray-500 uppercase text-xs tracking-widest font-bold">Internal Storage</span>
                    <span class="text-white font-medium">1TB SSD Built-in</span>
                </div>
                <div class="flex justify-between py-4 border-b border-white/10">
                    <span class="text-gray-500 uppercase text-xs tracking-widest font-bold">Battery Capacity</span>
                    <span class="text-white font-medium">5000 mAh LiPo 4S</span>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 text-center">
        <div class="max-w-xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-6">Choose Your Kit</h2>
            <p class="text-gray-400 mb-10">Whether you're a hobbyist or a professional filmmaker, we have the right package for you.</p>
            <div class="flex justify-center gap-4">
                <button class="bg-cyan-500 text-black font-bold px-8 py-4 rounded-xl hover:bg-cyan-400 transition">View Pricing</button>
                <button class="border border-white/20 font-bold px-8 py-4 rounded-xl hover:bg-white/5 transition">Compare Models</button>
            </div>
        </div>
    </section>

</body>
</html>