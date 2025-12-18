<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bookshelf Apps - Perpustakaan Digital Anda')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                        'serif': ['Playfair Display', 'serif'],
                    },
                    colors: {
                        'brand': {
                            'light': '#f0f2ff',
                            'DEFAULT': '#6366f1',
                            'dark': '#4f46e5',
                        }
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                        'fade-in-down': 'fadeInDown 0.6s ease-out forwards',
                        'background-pan': 'backgroundPan 10s ease-in-out infinite alternate',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        fadeInDown: {
                            '0%': { opacity: '0', transform: 'translateY(-10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        backgroundPan: {
                            '0%': { background-position: '0% 50%' },
                            '100%': { background-position: '100% 50%' },
                        }
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .fade-in {
            opacity: 0;
            animation: fadeInUp 0.8s ease-out forwards;
        }
        .fade-in-fast {
            opacity: 0;
            animation: fadeInUp 0.5s ease-out forwards;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            background-size: 200% 200%;
            animation: backgroundPan 10s ease-in-out infinite alternate;
        }

        .nav-blur {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .book-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .book-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        .gradient-text {
            background: linear-gradient(135deg, #4f46e5 0%, #a259ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>

    @yield('meta')
</head>
<body class="bg-slate-50 font-sans antialiased">
    <header class="nav-blur fixed top-0 w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-violet-500 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform duration-300">
                        <i class="fa-solid fa-book-sparkles text-white text-xl"></i>
                    </div>
                    <span class="text-3xl font-bold gradient-text font-serif">
                        Bookshelf
                    </span>
                </a>

                <nav class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition-colors duration-300 group">
                        Beranda
                        <span class="block max-w-0 group-hover:max-w-full transition-all duration-500 h-0.5 bg-indigo-500"></span>
                    </a>
                    <a href="/admin" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition-all duration-300 shadow-md hover:shadow-lg hover:translate-y-[-2px] font-semibold flex items-center space-x-2">
                        <i class="fa-solid fa-grid-2"></i>
                        <span>Panel Admin</span>
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <main class="min-h-screen pt-20">
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-300">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="md:col-span-1">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-violet-500 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-book-sparkles text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold font-serif text-white">Bookshelf</span>
                    </a>
                    <p class="text-slate-400 leading-relaxed max-w-md">
                        Platform untuk menemukan inspirasi bacaan dan melacak setiap halaman perjalanan literasi Anda.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-white tracking-wider">Navigasi</h3>
                        <ul class="space-y-3">
                            <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                            <li><a href="/admin" class="hover:text-white transition-colors">Panel Admin</a></li>
                            <li><a href="#buku" class="hover:text-white transition-colors">Koleksi Buku</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-white tracking-wider">Sosial Media</h3>
                        <ul class="space-y-3">
                           <li><a href="#" class="hover:text-white transition-colors">GitHub</a></li>
                           <li><a href="#" class="hover:text-white transition-colors">Twitter</a></li>
                           <li><a href="#" class="hover:text-white transition-colors">Instagram</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-slate-500">
                <p>&copy; {{ date('Y') }} Bookshelf Apps. All rights reserved.</p>
                <p>Dibuat dengan <i class="fa-solid fa-heart text-red-500"></i> di Indonesia</p>
            </div>
        </div>
    </footer>

    <button id="scrollToTopBtn" class="fixed bottom-6 right-6 z-50 w-12 h-12 bg-indigo-600 text-white rounded-full shadow-lg hover:bg-indigo-700 transition-all duration-300 opacity-0 invisible flex items-center justify-center">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Scroll to top button
            const scrollToTopBtn = document.getElementById('scrollToTopBtn');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    scrollToTopBtn.classList.remove('opacity-0', 'invisible');
                } else {
                    scrollToTopBtn.classList.add('opacity-0', 'invisible');
                }
            });
            scrollToTopBtn.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
