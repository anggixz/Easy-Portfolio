@extends('layouts.app')

@section('title', $settings['site_name'] ?? 'Portfolio')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20 sm:space-y-28 md:space-y-32 py-10 sm:py-16 md:py-24">

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="rounded-xl border border-emerald-500/30 bg-emerald-50 dark:bg-emerald-950/60 p-4 text-sm text-emerald-900 dark:text-emerald-200 flex items-center gap-3 animate-fade-in-up">
            <x-lucide-check-circle class="w-5 h-5 text-emerald-400 shrink-0" />
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-xl border border-red-500/30 bg-red-50 dark:bg-red-950/60 p-4 text-sm text-red-800 dark:text-red-200 flex items-center gap-3 animate-fade-in-up">
            <x-lucide-alert-triangle class="w-5 h-5 text-red-500 dark:text-red-400 shrink-0" />
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- 1. Hero & Profile Section (Immediate Entrance Animations) -->
    <section class="space-y-10 pt-4">
        <div class="flex flex-col-reverse lg:flex-row items-center justify-between gap-10 lg:gap-14">
            <!-- Left Column: Identity, Bio, CTAs & Social Links -->
            <div class="space-y-6 flex-1 max-w-2xl animate-fade-in-up animation-delay-100">
                <div class="space-y-3">
                    <h1 class="text-3xl sm:text-5xl md:text-6xl font-extrabold tracking-tight text-zinc-900 dark:text-white leading-[1.1]">
                        {{ $settings['site_tagline'] ?? 'Anggi Setia Anggara' }}
                    </h1>
                    <p class="text-xs sm:text-sm font-mono text-zinc-600 dark:text-zinc-400 flex items-start sm:items-center gap-2">
                        <x-lucide-map-pin class="w-3.5 h-3.5 text-zinc-500 shrink-0 mt-0.5 sm:mt-0" />
                        <span>{{ $settings['site_location'] ?? 'Indonesia • Available for selective contracts & opportunities' }}</span>
                    </p>
                </div>

                <p class="text-base sm:text-lg text-zinc-700 dark:text-zinc-300 leading-relaxed">
                    {{ $settings['site_bio'] ?? 'Full Stack Software Engineer yang berfokus pada arsitektur sistem yang skalabel, performa tinggi, dan pengalaman antarmuka yang presisi. Berpengalaman dalam ekosistem Laravel, Tailwind CSS, dan database relasional modern tanpa kompromi kualitas.' }}
                </p>

                <!-- CTAs & Social Links -->
                <div class="flex flex-wrap items-center gap-3 sm:gap-4 pt-2">
                    <a href="#projects" class="group inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 sm:py-3 rounded-lg bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-950 font-semibold text-sm hover:bg-zinc-800 dark:hover:bg-white hover:shadow-lg hover:shadow-zinc-900/15 dark:hover:shadow-white/10 active:scale-95 transition-all duration-200">
                        <span>View Projects</span>
                        <x-lucide-arrow-down class="w-4 h-4 group-hover:translate-y-0.5 transition-transform duration-200" />
                    </a>

                    <a href="#contact" class="group inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 sm:py-3 rounded-lg border border-zinc-300 dark:border-zinc-800 bg-[#f2f3f5]/90 dark:bg-zinc-900/60 text-zinc-800 dark:text-zinc-200 font-medium text-sm hover:border-zinc-400 dark:hover:border-zinc-700 hover:bg-zinc-200/80 dark:hover:bg-zinc-800/80 active:scale-95 transition-all duration-200">
                        <x-lucide-mail class="w-4 h-4 text-zinc-500 dark:text-zinc-400 group-hover:text-emerald-400 transition-colors" />
                        <span>Get In Touch</span>
                    </a>

                    @if(isset($socialLinks) && $socialLinks->isNotEmpty())
                        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto sm:pl-2 pt-1 sm:pt-0">
                            @foreach($socialLinks as $link)
                                <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 inline-flex items-center justify-center rounded-lg border border-zinc-300 dark:border-zinc-800 bg-[#f2f3f5]/80 dark:bg-zinc-900/40 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white hover:border-zinc-400 dark:hover:border-zinc-700 hover:-translate-y-0.5 transition-all duration-200" title="{{ $link->platform }}">
                                    {!! $link->getIconHtml('w-5 h-5') !!}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Profile Photo (Bigger, Right Aligned) -->
            <div class="shrink-0 mx-auto lg:mx-0 group animate-fade-in-up animation-delay-200">
                <div class="w-56 h-56 sm:w-64 sm:h-64 md:w-72 md:h-72 lg:w-80 lg:h-80 rounded-3xl overflow-hidden border border-zinc-300 dark:border-zinc-800 bg-zinc-200 dark:bg-zinc-900/90 shadow-2xl ring-1 ring-zinc-300/80 dark:ring-zinc-700/50 transition-all duration-300 group-hover:border-zinc-400 dark:group-hover:border-zinc-700 group-hover:shadow-emerald-500/10">
                    <img 
                        src="{{ !empty($settings['profile_photo']) ? (Str::startsWith($settings['profile_photo'], 'http') ? $settings['profile_photo'] : (file_exists(public_path($settings['profile_photo'])) ? asset($settings['profile_photo']) : asset('storage/' . $settings['profile_photo']))) : asset('images/contoh.png') }}" 
                        alt="{{ $settings['site_tagline'] ?? 'Anggi Setia Anggara' }}" 
                        onerror="this.onerror=null; this.src='{{ asset('images/contoh.png') }}';"
                        class="profile-photo-img w-full h-full object-cover object-top"
                    />
                </div>
            </div>
        </div>

        <!-- Metric Counter Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 pt-2 animate-fade-in-up animation-delay-400">
            <div class="p-3.5 sm:p-4 rounded-xl border border-zinc-300/80 dark:border-zinc-800/80 bg-[#f2f3f5]/85 dark:bg-zinc-900/40 backdrop-blur-sm hover:border-zinc-400 dark:hover:border-zinc-700 transition-colors">
                <div class="text-xl sm:text-2xl font-bold font-mono text-zinc-900 dark:text-zinc-100">4+ Years</div>
                <div class="text-[11px] sm:text-xs text-zinc-600 dark:text-zinc-400 mt-1 uppercase tracking-wider font-mono">Production Experience</div>
            </div>
            <div class="p-3.5 sm:p-4 rounded-xl border border-zinc-300/80 dark:border-zinc-800/80 bg-[#f2f3f5]/85 dark:bg-zinc-900/40 backdrop-blur-sm hover:border-zinc-400 dark:hover:border-zinc-700 transition-colors">
                <div class="text-xl sm:text-2xl font-bold font-mono text-zinc-900 dark:text-zinc-100">{{ $allProjects->count() }}+</div>
                <div class="text-[11px] sm:text-xs text-zinc-600 dark:text-zinc-400 mt-1 uppercase tracking-wider font-mono">Projects Completed</div>
            </div>
            <div class="p-3.5 sm:p-4 rounded-xl border border-zinc-300/80 dark:border-zinc-800/80 bg-[#f2f3f5]/85 dark:bg-zinc-900/40 backdrop-blur-sm hover:border-zinc-400 dark:hover:border-zinc-700 transition-colors">
                <div class="text-xl sm:text-2xl font-bold font-mono text-zinc-900 dark:text-zinc-100">99.9%</div>
                <div class="text-[11px] sm:text-xs text-zinc-600 dark:text-zinc-400 mt-1 uppercase tracking-wider font-mono">Uptime Mindset</div>
            </div>
            <div class="p-3.5 sm:p-4 rounded-xl border border-zinc-300/80 dark:border-zinc-800/80 bg-[#f2f3f5]/85 dark:bg-zinc-900/40 backdrop-blur-sm hover:border-zinc-400 dark:hover:border-zinc-700 transition-colors">
                <div class="text-xl sm:text-2xl font-bold font-mono text-emerald-400">100%</div>
                <div class="text-[11px] sm:text-xs text-zinc-600 dark:text-zinc-400 mt-1 uppercase tracking-wider font-mono">Performance Driven</div>
            </div>
        </div>
    </section>

    <!-- 2. Featured Projects (Bento Grid with Staggered Scroll Reveal) -->
    <section id="projects" class="space-y-8 scroll-mt-24">
        <div class="reveal-on-scroll">
            <div class="text-xs font-mono uppercase tracking-widest text-emerald-400">Featured Showcase</div>
            <h2 class="text-2xl sm:text-3xl font-bold text-zinc-900 dark:text-white mt-1">Key Systems & Projects</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
            @foreach($featuredProjects as $index => $project)
                <div class="interactive-card reveal-on-scroll reveal-delay-{{ min(($index + 1) * 100, 300) }} group relative rounded-2xl border border-zinc-300/80 dark:border-zinc-800/80 bg-[#f2f3f5]/90 dark:bg-zinc-900/50 backdrop-blur-sm p-4 sm:p-6 flex flex-col justify-between">
                    <div class="space-y-4">
                        <!-- Top Metadata & Category -->
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-mono">
                            <span class="px-2.5 py-1 rounded-md bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 font-medium border border-zinc-200 dark:border-zinc-700/60">
                                {{ $project->category?->name ?? 'Project' }}
                            </span>
                            @if($project->published_at)
                                <span class="text-zinc-500">{{ $project->published_at->format('Y') }}</span>
                            @endif
                        </div>

                        <!-- Project Thumbnail Image -->
                        <a href="{{ route('portfolio.project.show', $project->slug) }}" class="block relative w-full h-44 sm:h-48 rounded-xl overflow-hidden border border-zinc-200/80 dark:border-zinc-800/80 bg-zinc-100 dark:bg-zinc-950/80 group/img">
                            <img 
                                src="{{ $project->thumbnail ? (Str::startsWith($project->thumbnail, 'http') ? $project->thumbnail : (file_exists(public_path($project->thumbnail)) ? asset($project->thumbnail) : asset('storage/' . $project->thumbnail))) : asset('images/contoh.png') }}" 
                                alt="{{ $project->title }}" 
                                onerror="this.onerror=null; this.src='{{ asset('images/contoh.png') }}';"
                                class="w-full h-full object-cover object-center group-hover/img:scale-105 transition-transform duration-500"
                                loading="lazy"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-zinc-950/50 dark:from-zinc-950/70 via-transparent to-transparent opacity-40 dark:opacity-60 group-hover/img:opacity-20 transition-opacity"></div>
                        </a>

                        <!-- Title -->
                        <h3 class="text-lg font-bold text-zinc-900 dark:text-white group-hover:text-emerald-400 transition-colors duration-200 leading-snug">
                            <a href="{{ route('portfolio.project.show', $project->slug) }}">
                                {{ $project->title }}
                            </a>
                        </h3>

                        <!-- Summary -->
                        <p class="text-sm text-zinc-600 dark:text-zinc-400 line-clamp-3 leading-relaxed">
                            {{ $project->summary }}
                        </p>

                        <!-- Tech Badges -->
                        <div class="flex flex-wrap gap-1.5 pt-2">
                            @foreach($project->skills->take(4) as $skill)
                                <span class="text-[11px] font-mono px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-800/70 border border-zinc-200 dark:border-zinc-700/60 text-zinc-700 dark:text-zinc-300">
                                    {{ $skill->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Bottom Action Links -->
                    <div class="flex items-center justify-between pt-6 mt-4 border-t border-zinc-200/80 dark:border-zinc-800/60 text-xs font-mono">
                        <a href="{{ route('portfolio.project.show', $project->slug) }}" class="inline-flex items-center gap-1.5 text-zinc-700 dark:text-zinc-300 group-hover:text-emerald-400 font-medium transition-colors py-2">
                            <span>Read Case Study</span>
                            <x-lucide-arrow-right class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform duration-200" />
                        </a>

                        <div class="flex items-center gap-2">
                            @if($project->repository_url)
                                <a href="{{ $project->repository_url }}" target="_blank" class="w-9 h-9 flex items-center justify-center rounded-lg text-zinc-500 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-all" title="Source Repository">
                                    <x-lucide-github class="w-4 h-4" />
                                </a>
                            @endif
                            @if($project->live_url)
                                <a href="{{ $project->live_url }}" target="_blank" class="w-9 h-9 flex items-center justify-center rounded-lg text-zinc-500 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-all" title="Live Preview">
                                    <x-lucide-external-link class="w-4 h-4" />
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 3. Career Timeline (Experience with Scroll Reveal) -->
    <section id="experience" class="space-y-8 scroll-mt-24">
        <div class="reveal-on-scroll">
            <div class="text-xs font-mono uppercase tracking-widest text-emerald-400">Career History</div>
            <h2 class="text-2xl sm:text-3xl font-bold text-zinc-900 dark:text-white mt-1">Work Experience</h2>
        </div>

        <div class="relative pl-6 sm:pl-8 border-l border-zinc-300 dark:border-zinc-800 space-y-10">
            @foreach($experiences as $index => $exp)
                <div class="relative group reveal-on-scroll reveal-delay-{{ min(($index + 1) * 100, 300) }}">
                    <!-- Timeline Node with glowing pulse -->
                    <span class="absolute -left-[31px] sm:-left-[39px] top-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-[#e6e7eb] dark:bg-zinc-950 border-2 {{ $exp->is_current ? 'border-emerald-400 shadow-sm shadow-emerald-500/50' : 'border-zinc-400 dark:border-zinc-700' }} group-hover:scale-125 transition-transform duration-200">
                        @if($exp->is_current)
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                        @endif
                    </span>

                    <div class="space-y-2 p-4 sm:p-5 rounded-xl border border-zinc-300/80 dark:border-zinc-800/50 bg-[#f2f3f5]/85 dark:bg-zinc-900/30 backdrop-blur-sm hover:border-zinc-400 dark:hover:border-zinc-700/80 hover:bg-[#f6f7f9] dark:hover:bg-zinc-900/50 transition-all duration-200">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-2">
                            <h3 class="text-base sm:text-lg font-bold text-zinc-900 dark:text-white">
                                {{ $exp->role }} <span class="text-zinc-500 font-normal">at</span> <span class="text-emerald-400">{{ $exp->company }}</span>
                            </h3>
                            <span class="text-xs font-mono text-zinc-500 shrink-0">
                                {{ $exp->start_date->format('M Y') }} &mdash; {{ $exp->is_current ? 'Present' : $exp->end_date?->format('M Y') }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-zinc-500 font-mono">
                            <span class="flex items-center gap-1">
                                <x-lucide-map-pin class="w-3.5 h-3.5" />
                                {{ $exp->location }}
                            </span>
                            <span>&bull;</span>
                            <span>{{ $exp->employment_type }}</span>
                        </div>

                        @if($exp->description)
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed whitespace-pre-line pt-2">
                                {{ $exp->description }}
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 4. Skills & Architecture Matrix (Scroll Reveal) -->
    <section id="skills" class="space-y-8 scroll-mt-24">
        <div class="reveal-on-scroll">
            <div class="text-xs font-mono uppercase tracking-widest text-emerald-400">Capabilities</div>
            <h2 class="text-2xl sm:text-3xl font-bold text-zinc-900 dark:text-white mt-1">Skills & Tools</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
            @foreach($skillCategories as $index => $cat)
                <div class="interactive-card reveal-on-scroll reveal-delay-{{ min(($index + 1) * 100, 300) }} rounded-2xl border border-zinc-300/80 dark:border-zinc-800/80 bg-[#f2f3f5]/90 dark:bg-zinc-900/40 backdrop-blur-sm p-4 sm:p-6 space-y-4">
                    <h3 class="text-sm font-mono uppercase tracking-wider text-zinc-700 dark:text-zinc-300 font-semibold flex items-center gap-2">
                        <x-lucide-layers class="w-4 h-4 text-emerald-400" />
                        <span>{{ $cat->name }}</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($cat->skills as $skill)
                            <div class="flex items-center gap-2.5 p-3 rounded-lg border border-zinc-300/80 dark:border-zinc-800/80 bg-[#e8e9ed]/90 dark:bg-zinc-950/70 hover:border-emerald-500/40 hover:bg-[#f6f7f9] dark:hover:bg-zinc-900/60 hover:translate-x-1 transition-all duration-200">
                                <span class="p-1 rounded bg-zinc-200/90 dark:bg-zinc-800/60 text-zinc-700 dark:text-zinc-300">
                                    {!! $skill->getIconHtml('w-3.5 h-3.5 text-emerald-400') !!}
                                </span>
                                <span class="text-sm font-medium text-zinc-800 dark:text-zinc-200">{{ $skill->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 5. Interactive Contact Form (Scroll Reveal) -->
    <section id="contact" class="space-y-8 scroll-mt-24">
        <div class="max-w-xl reveal-on-scroll">
            <div class="text-xs font-mono uppercase tracking-widest text-emerald-400">Get In Touch</div>
            <h2 class="text-2xl sm:text-3xl font-bold text-zinc-900 dark:text-white mt-1">Contact Me</h2>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-2">
                Have a project in mind, an opportunity, or want to discuss a collaboration? Feel free to reach out and I will get back to you promptly.
            </p>
        </div>

        <div class="max-w-2xl rounded-2xl border border-zinc-300/80 dark:border-zinc-800/80 bg-[#f2f3f5]/90 dark:bg-zinc-900/50 backdrop-blur-sm p-5 sm:p-8 hover:border-zinc-400 dark:hover:border-zinc-700/80 transition-colors reveal-on-scroll reveal-delay-100">
            <form action="{{ route('portfolio.contact') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Honeypot anti-spam (hidden) -->
                <div class="hidden">
                    <label for="website_url">Leave empty</label>
                    <input type="text" name="website_url" id="website_url" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="space-y-1.5">
                        <label for="name" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 dark:text-zinc-300">Your Name</label>
                        <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Your Name"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-zinc-300 dark:border-zinc-800 bg-[#e8e9ed]/90 dark:bg-zinc-950/80 text-sm text-zinc-900 dark:text-zinc-100 placeholder-zinc-500 dark:placeholder-zinc-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500/50 transition-all">
                        @error('name')
                            <p class="text-xs text-red-500 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 dark:text-zinc-300">Email Address</label>
                        <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="your.email@example.com"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-zinc-300 dark:border-zinc-800 bg-[#e8e9ed]/90 dark:bg-zinc-950/80 text-sm text-zinc-900 dark:text-zinc-100 placeholder-zinc-500 dark:placeholder-zinc-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500/50 transition-all">
                        @error('email')
                            <p class="text-xs text-red-500 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="subject" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 dark:text-zinc-300">Subject</label>
                    <input type="text" name="subject" id="subject" required value="{{ old('subject') }}" placeholder="Project Inquiry / Opportunity"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-zinc-300 dark:border-zinc-800 bg-[#e8e9ed]/90 dark:bg-zinc-950/80 text-sm text-zinc-900 dark:text-zinc-100 placeholder-zinc-500 dark:placeholder-zinc-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500/50 transition-all">
                    @error('subject')
                        <p class="text-xs text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="message" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 dark:text-zinc-300">Message</label>
                    <textarea name="message" id="message" rows="5" required placeholder="Tell me about your project, goals, or questions..."
                        class="w-full px-3.5 py-2.5 rounded-lg border border-zinc-300 dark:border-zinc-800 bg-[#e8e9ed]/90 dark:bg-zinc-950/80 text-sm text-zinc-900 dark:text-zinc-100 placeholder-zinc-500 dark:placeholder-zinc-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500/50 transition-all">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-xs text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-emerald-500 text-zinc-950 font-semibold text-sm hover:bg-emerald-400 hover:shadow-lg hover:shadow-emerald-500/20 active:scale-95 transition-all duration-200 cursor-pointer">
                    <span>Send Message</span>
                    <x-lucide-send class="w-4 h-4" />
                </button>
            </form>
        </div>
    </section>

</div>
@endsection
