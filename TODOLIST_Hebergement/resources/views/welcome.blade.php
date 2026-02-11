<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'TaskMaster') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Instrument Sans', sans-serif; }
            </style>
        @endif
    </head>
    <body class="bg-white dark:bg-slate-900 text-gray-900 dark:text-gray-100">
        <!-- Header Navigation -->
        <header class="border-b border-gray-200 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="text-center">
                        <div class="text-4xl font-black mb-1" style="font-family: 'Courier New', monospace; letter-spacing: -2px;">
                            <span class="text-blue-600">TO</span> <span class="text-gray-900 dark:text-white">DO</span> <span class="text-blue-600">LIST</span>
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 tracking-widest">EPF</p>
                    </div>
                </div>

                @if (Route::has('login'))
                    <nav class="flex items-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-4 py-2 text-gray-700 dark:text-gray-300 font-medium hover:text-blue-600 dark:hover:text-blue-400 transition">Dashboard</a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 text-gray-700 dark:text-gray-300 font-medium hover:text-red-600 dark:hover:text-red-400 transition">Déconnexion</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="px-6 py-2 text-gray-700 dark:text-gray-300 font-medium hover:text-blue-600 dark:hover:text-blue-400 transition">Se connecter</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">S'inscrire</a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>
        </header>

        <!-- Hero Section -->
        <section class="min-h-[calc(100vh-80px)] flex items-center justify-center px-6 py-20">
            <div class="max-w-4xl mx-auto text-center">
                <!-- Logo -->
                <div class="mb-12">
                    <svg class="w-48 h-48 mx-auto mb-8" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                        <!-- Stylized "EPF" Logo -->
                        <circle cx="100" cy="100" r="95" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-300 dark:text-gray-700"/>
                        
                        <!-- Simple geometric TO DO LIST representation -->
                        <line x1="40" y1="60" x2="160" y2="60" stroke="currentColor" stroke-width="3" class="text-blue-600"/>
                        <line x1="40" y1="100" x2="160" y2="100" stroke="currentColor" stroke-width="3" class="text-gray-900 dark:text-white"/>
                        <line x1="40" y1="140" x2="160" y2="140" stroke="currentColor" stroke-width="3" class="text-gray-900 dark:text-white"/>
                        
                        <!-- Checkmarks -->
                        <path d="M 50 100 L 60 110 L 75 95" stroke="currentColor" stroke-width="3" fill="none" class="text-green-500" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M 50 140 L 60 150 L 75 135" stroke="currentColor" stroke-width="3" fill="none" class="text-green-500" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                <!-- Title and Description -->
                <h1 class="text-6xl md:text-7xl font-black mb-6 tracking-tight">
                    TO DO LIST
                    <br>
                    <span class="text-blue-600">EPF</span>
                </h1>

                <p class="text-xl md:text-2xl text-gray-600 dark:text-gray-400 mb-4 font-light">
                    Votre compagnon de productivité
                </p>

                <p class="text-lg text-gray-500 dark:text-gray-500 mb-12 max-w-2xl mx-auto leading-relaxed">
                    Organisé, simple et efficace. Gère tes tâches, priorise tes objectifs et atteins tes buts avec facilité.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-blue-600 text-white text-lg font-semibold rounded-lg hover:bg-blue-700 transition transform hover:scale-105">
                            Commencer gratuitement
                        </a>
                    @endif
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="px-8 py-4 border-2 border-gray-900 dark:border-white text-gray-900 dark:text-white text-lg font-semibold rounded-lg hover:bg-gray-100 dark:hover:bg-slate-800 transition">
                            Se connecter
                        </a>
                    @endif
                </div>

                <!-- Features Preview -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-20">
                    <!-- Feature 1 -->
                    <div class="p-6 rounded-lg bg-gray-50 dark:bg-slate-800">
                        <div class="text-4xl mb-4">✓</div>
                        <h3 class="text-xl font-bold mb-2">Simple & Rapide</h3>
                        <p class="text-gray-600 dark:text-gray-400">Ajoute tes tâches en une seconde et reste organisé</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="p-6 rounded-lg bg-gray-50 dark:bg-slate-800">
                        <div class="text-4xl mb-4">📊</div>
                        <h3 class="text-xl font-bold mb-2">Suivi Détaillé</h3>
                        <p class="text-gray-600 dark:text-gray-400">Visualise ta progression et tes statistiques</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="p-6 rounded-lg bg-gray-50 dark:bg-slate-800">
                        <div class="text-4xl mb-4">🎯</div>
                        <h3 class="text-xl font-bold mb-2">Priorisation</h3>
                        <p class="text-gray-600 dark:text-gray-400">Focus sur ce qui compte vraiment</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-gray-200 dark:border-slate-800 mt-20 py-12">
            <div class="max-w-7xl mx-auto px-6 text-center text-gray-600 dark:text-gray-400">
                <p class="mb-4">&copy; 2026 TO DO LIST EPF. Tous droits réservés.</p>
                <div class="flex justify-center gap-6 mb-6">
                    <a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition">À propos</a>
                    <a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Contact</a>
                    <a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Confidentialité</a>
                </div>
            </div>
        </footer>
    </body>
</html>
                                <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                    <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                </span>
                            </span>

                        </li>
                   
                </div>
              
            </main>
        </div>

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif
    </body>
</html>
