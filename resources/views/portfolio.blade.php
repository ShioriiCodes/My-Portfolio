@extends('layouts.app')

@section('content')
    {{-- Hero --}}
    @php
        $bannerUrl = null;
        if (file_exists(public_path('kent_banner.jpg'))) { $bannerUrl = asset('kent_banner.jpg'); }
    @endphp
    <section id="hero" class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 pt-20 pb-16 relative overflow-hidden {{ $bannerUrl ? 'bg-zinc-900' : '' }}" @if($bannerUrl) style="background-image: url('{{ $bannerUrl }}'); background-size: cover; background-position: center;" @endif>
        <div class="absolute inset-0 bg-gradient-to-b from-purple-950/20 via-transparent to-transparent pointer-events-none"></div>
        @if($bannerUrl)
            <div class="absolute inset-0 bg-zinc-950/85 pointer-events-none"></div>
        @endif
        <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-purple-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-purple-600/10 rounded-full blur-3xl"></div>
        <div class="relative max-w-4xl mx-auto text-center">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white tracking-tight mb-4 drop-shadow-md">
                Kent Daniel Dulman
            </h1>
            <p class="text-xl sm:text-2xl text-white font-medium mb-2 drop-shadow-md" style="text-shadow: 0 1px 3px rgba(0,0,0,0.9), 0 0 20px rgba(0,0,0,0.5);">Web, App & Game Developer</p>
            <p class="text-zinc-200 text-lg sm:text-xl max-w-2xl mx-auto mb-10 drop-shadow-md" style="text-shadow: 0 1px 3px rgba(0,0,0,0.9), 0 0 20px rgba(0,0,0,0.5);">
                I build SaaS platforms, AI tools, and business web applications.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="#projects" class="inline-flex items-center justify-center px-6 py-3 rounded-lg bg-purple-600 text-white font-medium hover:bg-purple-500 focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 focus:ring-offset-zinc-950 transition-all duration-200 hover:scale-105 hover:shadow-lg hover:shadow-purple-500/25">
                    View Projects
                </a>
                <a href="#contact" class="inline-flex items-center justify-center px-6 py-3 rounded-lg border border-zinc-600 text-zinc-300 font-medium hover:border-purple-500 hover:text-purple-400 hover:bg-purple-500/10 transition-all duration-200">
                    Hire Me
                </a>
            </div>
        </div>
    </section>

    {{-- About --}}
    <section id="about" class="py-20 sm:py-28 px-4 sm:px-6 lg:px-8 bg-zinc-900/50">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-6">About</h2>
            <p class="text-zinc-400 text-lg leading-relaxed mb-6">
                I specialize in <span class="text-purple-400 font-medium">Laravel</span>, <span class="text-purple-400 font-medium">Tailwind CSS</span>, <span class="text-purple-400 font-medium">MySQL</span>, <span class="text-purple-400 font-medium">JavaScript</span>, and <span class="text-purple-400 font-medium">Flutter</span>. I focus on clean architecture, readable code, and building features that users actually need - from backend APIs and databases to responsive frontends and mobile apps.
            </p>
            <p class="text-zinc-400 text-lg leading-relaxed mb-6">
                <span class="text-zinc-300 font-medium block mb-3">What I bring:</span>
                Full-stack web and mobile development (Laravel, Tailwind, MySQL, JavaScript, Flutter) and 2D game prototypes (Unity, C#). I’ve shipped SaaS dashboards, AI-powered tools, restaurant ordering systems, and fuel-delivery apps - each built to be scalable, maintainable, and a pleasure to use.
            </p>
        </div>
    </section>

    {{-- Tech Stack --}}
    <section id="tech-stack" class="py-20 sm:py-28 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-12 text-center">Tech Stack</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-3 gap-4">
                @foreach(['Laravel', 'Tailwind CSS', 'MySQL', 'JavaScript', 'Flutter', 'REST APIs', 'OpenAI', 'Supabase', 'Firebase'] as $tech)
                    <div class="group flex items-center justify-center px-6 py-4 rounded-xl bg-zinc-800/50 border border-zinc-700/50 hover:border-purple-500/50 hover:bg-purple-500/10 transition-all duration-300 hover:scale-105 hover:shadow-lg hover:shadow-purple-500/10">
                        <span class="text-zinc-300 group-hover:text-purple-400 font-medium transition-colors">{{ $tech }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Projects --}}
    <section id="projects" class="py-20 sm:py-28 px-4 sm:px-6 lg:px-8 bg-zinc-900/50">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-12 text-center">Projects</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($projects as $project)
                    <article class="group rounded-2xl bg-zinc-800/50 border border-zinc-700/50 overflow-hidden hover:border-purple-500/50 hover:shadow-xl hover:shadow-purple-500/10 transition-all duration-300 flex flex-col">
                        <div class="p-6 flex-1">
                            <h3 class="text-xl font-semibold text-white mb-2 group-hover:text-purple-400 transition-colors">{{ $project['title'] }}</h3>
                            <p class="text-sm text-purple-400/90 mb-3">{{ $project['tagline'] }}</p>
                            <p class="text-zinc-400 text-sm leading-relaxed mb-4">{{ $project['description'] }}</p>
                            <ul class="space-y-1 mb-6">
                                @foreach($project['features'] as $feature)
                                    <li class="text-zinc-500 text-sm flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                            <div class="flex flex-wrap gap-3">
                                <a href="{{ $project['demo_url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-purple-600 text-white text-sm font-medium hover:bg-purple-500 transition-colors">
                                    Demo
                                </a>
                                <a href="{{ $project['github_url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-zinc-600 text-zinc-400 text-sm font-medium hover:border-purple-500 hover:text-purple-400 transition-colors">
                                    GitHub
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section id="services" class="py-20 sm:py-28 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-12 text-center">Services</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach(['SaaS Development', 'Web Application Development', 'Mobile App Development', '2D Game Prototypes (Unity)', 'AI Integrations', 'Dashboard Systems', 'Booking Systems'] as $service)
                    <div class="flex items-center gap-4 p-6 rounded-xl bg-zinc-800/50 border border-zinc-700/50 hover:border-purple-500/50 hover:bg-purple-500/5 transition-all duration-300 group">
                        <span class="flex-shrink-0 w-10 h-10 rounded-lg bg-purple-500/20 flex items-center justify-center text-purple-400 group-hover:bg-purple-500/30 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-zinc-300 font-medium group-hover:text-purple-400 transition-colors">{{ $service }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Contact --}}
    <section id="contact" class="py-20 sm:py-28 px-4 sm:px-6 lg:px-8 bg-zinc-900/50">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Get in touch</h2>
            <p class="text-zinc-400 text-lg mb-10">Reach out for projects, collaboration, or a quick hello.</p>
            <div class="flex flex-wrap items-center justify-center gap-6">
                <a href="https://github.com/ShioriiCodes" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg border border-zinc-600 text-zinc-400 hover:border-purple-500 hover:text-purple-400 hover:bg-purple-500/10 transition-all duration-200">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/></svg>
                    GitHub
                </a>
                <a href="https://v2.onlinejobs.ph/jobseekers/info/3579127" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg border border-zinc-600 text-zinc-400 hover:border-purple-500 hover:text-purple-400 hover:bg-purple-500/10 transition-all duration-200">
                    OnlineJobs
                </a>
                <a href="mailto:kenzunknowntv@gmail.com" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg border border-zinc-600 text-zinc-400 hover:border-purple-500 hover:text-purple-400 hover:bg-purple-500/10 transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Email
                </a>
                <a href="https://www.upwork.com/freelancers/~011479066bbfcc3955?mp_source=share" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg border border-zinc-600 text-zinc-400 hover:border-purple-500 hover:text-purple-400 hover:bg-purple-500/10 transition-all duration-200">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M18.561 13.158c-1.102 0-2.135-.467-3.074-1.227l.228-1.076.008-.042c.207-1.143.027-2.069-.418-2.642-.465-.579-1.27-.875-2.324-.875-1.064 0-1.871.296-2.405.876-.544.586-.775 1.364-.775 2.339 0 .987.281 1.95.765 2.846.547.994 1.32 1.787 2.253 2.371 1.012.646 2.31 1.003 3.792 1.003 2.797 0 4.516-1.444 5.358-4.549l-.995-.024c-.004.014-.009.028-.014.042-.196.893-.564 1.647-1.104 2.261-.539.614-1.171 1.041-1.895 1.283-.723.242-1.477.364-2.259.364m-6.641-.175c-1.957 0-3.579-.726-4.865-2.164C5.639 10.677 5 8.867 5 6.955 5 5.044 5.639 3.233 7.055 1.796 8.341.357 9.963-.368 11.92-.368c1.957 0 3.579.725 4.865 2.163 1.316 1.459 1.955 3.27 1.955 5.182 0 1.911-.639 3.722-1.955 5.182-1.286 1.438-2.908 2.164-4.865 2.164zM11.918 2.38c-1.697 0-3.018.615-3.965 1.838C6.988 5.448 6.5 6.7 6.5 6.955c0 .255.488 2.507 1.453 3.737.947 1.223 2.268 1.838 3.965 1.838s3.018-.615 3.965-1.838c.965-1.23 1.453-2.482 1.453-3.737 0-.255-.488-2.507-1.453-3.737-.947-1.223-2.268-1.838-3.965-1.838z"/></svg>
                    Upwork
                </a>
            </div>
        </div>
    </section>

    <footer class="py-8 px-4 border-t border-zinc-800/50 text-center text-zinc-500 text-sm">
        &copy; {{ date('Y') }} Kent Dulman. Web, app & game development — Laravel, Unity, Flutter.
    </footer>
@endsection
