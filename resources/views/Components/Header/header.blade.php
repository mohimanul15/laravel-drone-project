    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NIGHTWING X1 | Premium Drone Technology</title>
    <link rel="icon" href="{{asset('image/logo1.png')}}" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Cinzel:wght@400;500;600;700;800&family=Orbitron:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'onyx': '#0a0a0a',
                        'charcoal': '#1a1a1a',
                        'gunmetal': '#2a2a2a',
                        'platinum': '#E5E5E5',
                        'electric': '#00F5FF',
                        'neon': '#FF00FF',
                        'gold': '#FFD700',
                        'silver': '#C0C0C0',
                    },
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                        'display': ['Cinzel', 'serif'],
                        'tech': ['Orbitron', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-glow': 'pulse-glow 2s ease-in-out infinite',
                        'neon-glow': 'neon-glow 1.5s ease-in-out infinite alternate',
                        'slide-up': 'slideUp 0.8s ease-out',
                        'slide-in-left': 'slideInLeft 0.8s ease-out',
                        'slide-in-right': 'slideInRight 0.8s ease-out',
                        'shine': 'shine 3s ease-in-out infinite',
                        'scan': 'scan 10s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-20px)'
                            },
                        },
                        'pulse-glow': {
                            '0%, 100%': {
                                opacity: 1
                            },
                            '50%': {
                                opacity: 0.5
                            },
                        },
                        'neon-glow': {
                            '0%': {
                                textShadow: '0 0 5px #fff, 0 0 10px #fff, 0 0 15px #00F5FF, 0 0 20px #00F5FF'
                            },
                            '100%': {
                                textShadow: '0 0 10px #fff, 0 0 20px #fff, 0 0 30px #00F5FF, 0 0 40px #00F5FF'
                            },
                        },
                        slideUp: {
                            '0%': {
                                transform: 'translateY(30px)',
                                opacity: 0
                            },
                            '100%': {
                                transform: 'translateY(0)',
                                opacity: 1
                            },
                        },
                        slideInLeft: {
                            '0%': {
                                transform: 'translateX(-30px)',
                                opacity: 0
                            },
                            '100%': {
                                transform: 'translateX(0)',
                                opacity: 1
                            },
                        },
                        slideInRight: {
                            '0%': {
                                transform: 'translateX(30px)',
                                opacity: 0
                            },
                            '100%': {
                                transform: 'translateX(0)',
                                opacity: 1
                            },
                        },
                        shine: {
                            '0%': {
                                transform: 'translateX(-100%) rotate(45deg)'
                            },
                            '100%': {
                                transform: 'translateX(200%) rotate(45deg)'
                            },
                        },
                        scan: {
                            '0%': {
                                transform: 'translateY(-100%)'
                            },
                            '100%': {
                                transform: 'translateY(100vh)'
                            },
                        },
                    },
                    backgroundImage: {
                        'grid-pattern': "url(\"data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E\")",
                        'radial-gradient': 'radial-gradient(circle at center, rgba(0,245,255,0.1) 0%, rgba(0,0,0,0) 70%)',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #0a0a0a;
            color: #E5E5E5;
            overflow-x: hidden;
        }

        .glass-card {
            background: rgba(26, 26, 26, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .gradient-border {
            position: relative;
            border-radius: 12px;
        }

        .gradient-border::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #00F5FF, #FF00FF, #00F5FF);
            border-radius: 14px;
            z-index: -1;
            opacity: 0.5;
        }

        .neon-text {
            text-shadow: 0 0 10px #00F5FF, 0 0 20px #00F5FF, 0 0 30px #00F5FF;
        }

        .glowing-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #00F5FF;
            box-shadow: 0 0 15px 5px rgba(0, 245, 255, 0.7);
            animation: pulse-glow 2s infinite;
        }

        .product-card {
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px -12px rgba(0, 245, 255, 0.25);
        }

        .shine-overlay {
            position: relative;
            overflow: hidden;
        }

        .shine-overlay::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 50%;
            height: 200%;
            background: linear-gradient(to right,
                    rgba(255, 255, 255, 0) 0%,
                    rgba(255, 255, 255, 0.1) 50%,
                    rgba(255, 255, 255, 0) 100%);
            transform: rotate(45deg);
            animation: shine 3s ease-in-out infinite;
        }

        .scan-line {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(to right, transparent, #00F5FF, transparent);
            animation: scan 10s linear infinite;
            z-index: 10;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #1a1a1a;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #00F5FF, #FF00FF);
            border-radius: 4px;
        }
    </style>