<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $settings['site_name'] ?? 'Portfolio')</title>
    <meta name="description" content="@yield('meta_description', $settings['meta_description'] ?? 'Portfolio of a high-performance Full Stack Engineer.')">
    
    <!-- Favicons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $accentPalette = \App\Models\Setting::accentPalette($settings['accent_color'] ?? null);
    @endphp
    <script>
        (function () {
            try {
                const stored = localStorage.getItem('theme');
                const isDark = stored ? stored === 'dark' : true;
                document.documentElement.classList.toggle('dark', isDark);
            } catch (e) {}
        })();
    </script>
    <style>
        :root {
            --accent-color: {{ $accentPalette['500'] }};
            --accent-rgb: {{ $accentPalette['rgb'] }};
            --color-emerald-200: {{ $accentPalette['200'] }};
            --color-emerald-300: {{ $accentPalette['300'] }};
            --color-emerald-400: {{ $accentPalette['400'] }};
            --color-emerald-500: {{ $accentPalette['500'] }};
            --color-emerald-950: {{ $accentPalette['950'] }};
            --color-teal-400: {{ $accentPalette['400'] }};
        }
    </style>
</head>
<body class="bg-[#e6e7eb] dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 antialiased selection:bg-emerald-500 selection:text-zinc-950 min-h-screen flex flex-col relative overflow-x-clip transition-colors duration-300">

    <!-- Top Reading Scroll Progress Bar -->
    <div id="scroll-progress" class="fixed top-0 left-0 right-0 z-[60] h-[3px] bg-gradient-to-r from-emerald-500 via-teal-400 to-emerald-300 origin-left scale-x-0 transition-transform duration-75 ease-out shadow-sm shadow-emerald-500/50"></div>

    <!-- Active Dynamic Fluid Ambient Glowing Orbs -->
    <div class="glow-orb glow-orb-1"></div>
    <div class="glow-orb glow-orb-2"></div>
    <div class="glow-orb glow-orb-3"></div>
    
    <!-- Tuned Dot Grid Texture (Subtle & Darkened) -->
    <div class="pointer-events-none fixed inset-0 z-0 bg-dot-pattern opacity-60"></div>

    <!-- Navigation Header -->
    <header class="sticky top-0 z-50 w-full border-b border-zinc-300/80 dark:border-zinc-800/80 bg-[#ededf0]/90 dark:bg-zinc-950/85 backdrop-blur-md transition-colors duration-300">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <!-- Brand / Logo -->
            <a href="{{ route('portfolio.home') }}" class="group flex items-center gap-2.5 font-bold tracking-tight text-zinc-900 dark:text-white hover:text-zinc-700 dark:hover:text-zinc-200 transition-colors min-w-0">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-zinc-200/80 dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-800 text-zinc-700 dark:text-zinc-200 group-hover:border-emerald-500/50 group-hover:shadow-sm group-hover:shadow-emerald-500/20 transition-all duration-300">
                    {!! \App\Support\LucideIconHelper::renderSvg($settings['navbar_icon'] ?? 'terminal', 'w-4 h-4 text-emerald-400 group-hover:scale-110 transition-transform duration-300') !!}
                </span>
                <span class="text-sm sm:text-base font-semibold tracking-wide truncate">
                    {{ !empty($settings['navbar_title']) ? $settings['navbar_title'] : ($settings['site_name'] ?? 'Portfolio') }}
                </span>
            </a>

            <!-- Nav Links Desktop -->
            <nav class="hidden md:flex items-center gap-1 text-sm font-medium text-zinc-700 dark:text-zinc-400">
                <a href="{{ route('portfolio.home') }}#projects" class="px-3.5 py-1.5 rounded-lg hover:text-zinc-950 dark:hover:text-white hover:bg-zinc-200/80 dark:hover:bg-zinc-900/80 transition-all duration-200">Projects</a>
                <a href="{{ route('portfolio.home') }}#experience" class="px-3.5 py-1.5 rounded-lg hover:text-zinc-950 dark:hover:text-white hover:bg-zinc-200/80 dark:hover:bg-zinc-900/80 transition-all duration-200">Experience</a>
                <a href="{{ route('portfolio.home') }}#skills" class="px-3.5 py-1.5 rounded-lg hover:text-zinc-950 dark:hover:text-white hover:bg-zinc-200/80 dark:hover:bg-zinc-900/80 transition-all duration-200">Skills</a>
                <a href="{{ route('portfolio.home') }}#contact" class="px-3.5 py-1.5 rounded-lg hover:text-zinc-950 dark:hover:text-white hover:bg-zinc-200/80 dark:hover:bg-zinc-900/80 transition-all duration-200">Contact</a>
            </nav>

            <!-- Action CTA, Theme Toggle & Mobile Menu Toggle -->
            <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                <button type="button" id="theme-toggle" aria-label="Switch to Light Mode" aria-pressed="true" title="Switch to Light Mode"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-zinc-300 dark:border-zinc-800 bg-zinc-200/80 dark:bg-zinc-900/80 text-zinc-700 dark:text-zinc-300 hover:text-zinc-950 dark:hover:text-white hover:border-zinc-400 dark:hover:border-zinc-700 active:scale-95 transition-all duration-200 cursor-pointer">
                    <x-lucide-sun class="w-4 h-4 text-amber-400 hidden dark:block" />
                    <x-lucide-moon class="w-4 h-4 text-zinc-700 block dark:hidden" />
                </button>
                <a href="{{ route('portfolio.home') }}#contact" class="group relative inline-flex items-center gap-1.5 text-xs font-semibold px-3 sm:px-4 py-2 rounded-lg bg-zinc-900 dark:bg-zinc-100 text-zinc-100 dark:text-zinc-950 hover:bg-zinc-800 dark:hover:bg-white hover:shadow-md hover:shadow-zinc-900/10 dark:hover:shadow-white/10 active:scale-95 transition-all duration-200">
                    <span>Get In Touch</span>
                    <x-lucide-arrow-right class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform duration-200" />
                </a>
                <button type="button" id="mobile-menu-toggle" aria-label="Toggle Navigation" aria-expanded="false" aria-controls="mobile-menu"
                    class="md:hidden inline-flex h-9 w-9 items-center justify-center rounded-lg border border-zinc-300 dark:border-zinc-800 bg-zinc-200/80 dark:bg-zinc-900/80 text-zinc-700 dark:text-zinc-300 hover:text-zinc-950 dark:hover:text-white hover:border-zinc-400 dark:hover:border-zinc-700 transition-colors">
                    <x-lucide-menu class="w-4 h-4" id="mobile-menu-icon-open" />
                    <x-lucide-x class="w-4 h-4 hidden" id="mobile-menu-icon-close" />
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <nav id="mobile-menu" class="hidden md:hidden border-t border-zinc-300/80 dark:border-zinc-800/80 bg-[#ededf0]/95 dark:bg-zinc-950/95 backdrop-blur-md px-4 py-3 space-y-1 text-sm font-medium text-zinc-700 dark:text-zinc-400">
            <a href="{{ route('portfolio.home') }}#projects" class="block px-3 py-2.5 rounded-lg hover:text-zinc-950 dark:hover:text-white hover:bg-zinc-200/80 dark:hover:bg-zinc-900/80 transition-colors">Projects</a>
            <a href="{{ route('portfolio.home') }}#experience" class="block px-3 py-2.5 rounded-lg hover:text-zinc-950 dark:hover:text-white hover:bg-zinc-200/80 dark:hover:bg-zinc-900/80 transition-colors">Experience</a>
            <a href="{{ route('portfolio.home') }}#skills" class="block px-3 py-2.5 rounded-lg hover:text-zinc-950 dark:hover:text-white hover:bg-zinc-200/80 dark:hover:bg-zinc-900/80 transition-colors">Skills</a>
            <a href="{{ route('portfolio.home') }}#contact" class="block px-3 py-2.5 rounded-lg hover:text-zinc-950 dark:hover:text-white hover:bg-zinc-200/80 dark:hover:bg-zinc-900/80 transition-colors">Contact</a>
        </nav>
    </header>

    <!-- Main Content Area -->
    <main class="relative z-10 flex-grow">
        @yield('content')
    </main>

    <!-- Global High-Craft Footer -->
    <footer class="border-t border-zinc-300/80 dark:border-zinc-900 bg-[#ededf0]/85 dark:bg-zinc-950/80 backdrop-blur-md relative z-10 pt-12 pb-6 text-sm text-zinc-600 dark:text-zinc-400 transition-colors duration-300">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Top Footer Grid -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12">
                <!-- Col 1: Identity & Engineering Philosophy -->
                <div class="md:col-span-6 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-zinc-200/80 dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-800 text-emerald-400">
                            {!! \App\Support\LucideIconHelper::renderSvg($settings['navbar_icon'] ?? 'terminal', 'w-4 h-4') !!}
                        </span>
                        <span class="font-bold tracking-tight text-zinc-900 dark:text-white text-base">
                            {{ $settings['site_tagline'] ?? 'Anggi Setia Anggara' }}
                        </span>
                    </div>
                    <p class="text-zinc-600 dark:text-zinc-400 text-xs sm:text-sm leading-relaxed max-w-md">
                        {{ $settings['site_footer_bio'] ?? 'Full Stack Software Engineer committed to clean architecture, high throughput performance, and human-centered design craft.' }}
                    </p>
                </div>

                <!-- Col 2: Navigation Index -->
                <div class="md:col-span-3 space-y-3">
                    <div class="text-xs font-mono uppercase tracking-wider text-zinc-800 dark:text-zinc-300 font-semibold">Navigation</div>
                    <ul class="space-y-1 text-xs font-mono">
                        <li>
                            <a href="{{ route('portfolio.home') }}#projects" class="hover:text-emerald-400 transition-colors flex items-center gap-2 py-1.5">
                                <x-lucide-folder-git-2 class="w-3.5 h-3.5 text-zinc-500" />
                                <span>Projects Showcase</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('portfolio.home') }}#experience" class="hover:text-emerald-400 transition-colors flex items-center gap-2 py-1.5">
                                <x-lucide-briefcase class="w-3.5 h-3.5 text-zinc-500" />
                                <span>Career History</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('portfolio.home') }}#skills" class="hover:text-emerald-400 transition-colors flex items-center gap-2 py-1.5">
                                <x-lucide-cpu class="w-3.5 h-3.5 text-zinc-500" />
                                <span>Skills & Tools</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('portfolio.home') }}#contact" class="hover:text-emerald-400 transition-colors flex items-center gap-2 py-1.5">
                                <x-lucide-mail class="w-3.5 h-3.5 text-zinc-500" />
                                <span>Get In Touch</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Col 3: Network & Back to top -->
                <div class="md:col-span-3 space-y-3">
                    <div class="text-xs font-mono uppercase tracking-wider text-zinc-800 dark:text-zinc-300 font-semibold">Connect</div>
                    <div class="flex flex-col gap-2 text-xs font-mono">
                        @if(isset($socialLinks) && $socialLinks->isNotEmpty())
                            @foreach($socialLinks as $link)
                                <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="hover:text-zinc-950 dark:hover:text-white transition-colors flex items-center gap-2.5 p-2.5 rounded-lg bg-zinc-200/60 dark:bg-zinc-900/40 border border-zinc-300/80 dark:border-zinc-800/80 hover:border-zinc-400 dark:hover:border-zinc-700 min-h-[38px]">
                                    {!! $link->getIconHtml('w-4 h-4 text-zinc-600 dark:text-zinc-400') !!}
                                    <span>{{ $link->platform }}</span>
                                </a>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <!-- Bottom Sub-Footer Bar -->
            <div class="pt-5 border-t border-zinc-300/70 dark:border-zinc-900/80 flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left text-xs font-mono text-zinc-600 dark:text-zinc-500">
                <div>
                    <span>Built with Laravel &amp; Tailwind CSS by <a href="https://github.com/anggixz" target="_blank" rel="noopener noreferrer" class="text-emerald-400 hover:text-emerald-300 underline-offset-4 hover:underline transition-colors">Anggixz</a></span>
                </div>
                <div class="flex items-center gap-4 text-zinc-500 dark:text-zinc-600">
                    <span>&copy; {{ date('Y') }} All rights reserved</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Back to Top Button -->
    <a href="#top" id="back-to-top" aria-label="Back to Top" title="Back to Top"
       class="fixed bottom-5 right-5 z-50 flex h-10 w-10 items-center justify-center rounded-xl border border-zinc-300 dark:border-zinc-800 bg-[#ededf0]/90 dark:bg-zinc-900/90 backdrop-blur-md text-zinc-700 dark:text-zinc-300 shadow-lg hover:text-zinc-950 dark:hover:text-white hover:border-emerald-500/50 hover:shadow-emerald-500/15 active:scale-95 transition-all duration-300 opacity-0 pointer-events-none translate-y-3 group">
        <x-lucide-arrow-up class="w-4 h-4 text-emerald-400 group-hover:-translate-y-0.5 transition-transform" />
    </a>

</body>
</html>
