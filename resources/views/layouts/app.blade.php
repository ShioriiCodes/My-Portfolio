<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Kent Daniel Dulman — Laravel Developer. SaaS platforms, AI tools, and business web applications.">
    <title>Kent Daniel Dulman — Laravel Developer</title>
    <link rel="icon" href="{{ asset('kent_logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-100 font-sans antialiased min-h-screen">
    {{-- Navigation --}}
    <nav id="nav" class="fixed top-0 left-0 right-0 z-50 bg-zinc-950/80 backdrop-blur-md border-b border-zinc-800/50 transition-all duration-300">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                @php
                    $logoUrl = null;
                    if (file_exists(public_path('kent_logo_white.png'))) { $logoUrl = asset('kent_logo_white.png'); }
                    elseif (file_exists(public_path('kent_logo.jpg'))) { $logoUrl = asset('kent_logo.jpg'); }
                @endphp
                <a href="#hero" class="flex items-center gap-2 hover:opacity-90 transition-opacity">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="Kent Daniel Dulman" class="h-8 w-auto max-w-[180px] object-contain" />
                    @else
                        <span class="text-lg font-semibold text-white hover:text-purple-400 transition-colors duration-200">Kent Dulman</span>
                    @endif
                </a>
                <div class="hidden md:flex items-center gap-8">
                    <a href="#hero" class="nav-link text-sm text-zinc-400 hover:text-purple-400 transition-colors duration-200 pb-0.5 border-b-2 border-transparent data-[active]:text-purple-400 data-[active]:border-purple-500 data-[active]:font-medium" data-section="hero">Home</a>
                    <a href="#about" class="nav-link text-sm text-zinc-400 hover:text-purple-400 transition-colors duration-200 pb-0.5 border-b-2 border-transparent data-[active]:text-purple-400 data-[active]:border-purple-500 data-[active]:font-medium" data-section="about">About</a>
                    <a href="#tech-stack" class="nav-link text-sm text-zinc-400 hover:text-purple-400 transition-colors duration-200 pb-0.5 border-b-2 border-transparent data-[active]:text-purple-400 data-[active]:border-purple-500 data-[active]:font-medium" data-section="tech-stack">Tech Stack</a>
                    <a href="#projects" class="nav-link text-sm text-zinc-400 hover:text-purple-400 transition-colors duration-200 pb-0.5 border-b-2 border-transparent data-[active]:text-purple-400 data-[active]:border-purple-500 data-[active]:font-medium" data-section="projects">Projects</a>
                    <a href="#services" class="nav-link text-sm text-zinc-400 hover:text-purple-400 transition-colors duration-200 pb-0.5 border-b-2 border-transparent data-[active]:text-purple-400 data-[active]:border-purple-500 data-[active]:font-medium" data-section="services">Services</a>
                    <a href="#contact" class="nav-link text-sm text-zinc-400 hover:text-purple-400 transition-colors duration-200 pb-0.5 border-b-2 border-transparent data-[active]:text-purple-400 data-[active]:border-purple-500 data-[active]:font-medium" data-section="contact">Contact</a>
                </div>
                <button type="button" id="mobile-menu-btn" class="md:hidden p-2 rounded-lg text-zinc-400 hover:text-white hover:bg-zinc-800 transition-colors" aria-label="Toggle menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden border-t border-zinc-800/50 bg-zinc-950/95">
            <div class="px-4 py-4 space-y-2">
                <a href="#hero" class="nav-link block py-2 text-zinc-400 hover:text-purple-400 transition-colors data-[active]:text-purple-400 data-[active]:font-medium data-[active]:border-l-2 data-[active]:border-purple-500 data-[active]:pl-3" data-section="hero">Home</a>
                <a href="#about" class="nav-link block py-2 text-zinc-400 hover:text-purple-400 transition-colors data-[active]:text-purple-400 data-[active]:font-medium data-[active]:border-l-2 data-[active]:border-purple-500 data-[active]:pl-3" data-section="about">About</a>
                <a href="#tech-stack" class="nav-link block py-2 text-zinc-400 hover:text-purple-400 transition-colors data-[active]:text-purple-400 data-[active]:font-medium data-[active]:border-l-2 data-[active]:border-purple-500 data-[active]:pl-3" data-section="tech-stack">Tech Stack</a>
                <a href="#projects" class="nav-link block py-2 text-zinc-400 hover:text-purple-400 transition-colors data-[active]:text-purple-400 data-[active]:font-medium data-[active]:border-l-2 data-[active]:border-purple-500 data-[active]:pl-3" data-section="projects">Projects</a>
                <a href="#services" class="nav-link block py-2 text-zinc-400 hover:text-purple-400 transition-colors data-[active]:text-purple-400 data-[active]:font-medium data-[active]:border-l-2 data-[active]:border-purple-500 data-[active]:pl-3" data-section="services">Services</a>
                <a href="#contact" class="nav-link block py-2 text-zinc-400 hover:text-purple-400 transition-colors data-[active]:text-purple-400 data-[active]:font-medium data-[active]:border-l-2 data-[active]:border-purple-500 data-[active]:pl-3" data-section="contact">Contact</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => document.getElementById('mobile-menu').classList.add('hidden'));
        });

        // Highlight current section in navigation
        (function() {
            var sections = document.querySelectorAll('section[id]');
            var navLinks = document.querySelectorAll('.nav-link');
            if (!sections.length || !navLinks.length) return;

            function setActive(sectionId) {
                navLinks.forEach(function(link) {
                    if (link.getAttribute('data-section') === sectionId) {
                        link.setAttribute('data-active', '');
                    } else {
                        link.removeAttribute('data-active');
                    }
                });
            }

            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        setActive(entry.target.id);
                    }
                });
            }, { rootMargin: '-20% 0px -70% 0px', threshold: 0 });

            sections.forEach(function(section) {
                if (section.id) observer.observe(section);
            });

            // Set initial state (hero)
            var first = document.getElementById('hero');
            if (first) setActive('hero');
        })();
    </script>
</body>
</html>
