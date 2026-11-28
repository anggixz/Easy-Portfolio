@extends('layouts.app')

@section('title', $project->title . ' - Case Study')
@section('meta_description', $project->summary)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 md:py-20 space-y-8 sm:space-y-12 animate-fade-in-up">

    <!-- Breadcrumb & Back Link (No admin link) -->
    <div class="flex items-center justify-between">
        <a href="{{ route('portfolio.home') }}#projects" class="group inline-flex items-center gap-2 text-xs font-mono text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white transition-colors">
            <x-lucide-arrow-left class="w-3.5 h-3.5 group-hover:-translate-x-1 transition-transform duration-200" />
            <span>Return to Portfolio</span>
        </a>
    </div>

    <!-- Header Meta & Title -->
    <header class="space-y-4">
        <div class="flex flex-wrap items-center gap-2 text-xs font-mono">
            <span class="px-2.5 py-1 rounded-md bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 font-medium border border-zinc-200 dark:border-zinc-700/50">
                {{ $project->category?->name ?? 'General' }}
            </span>
            @if($project->published_at)
                <span class="text-zinc-500">&bull; {{ $project->published_at->format('F Y') }}</span>
            @endif
            @if($project->is_featured)
                <span class="text-emerald-400 font-medium">&bull; Featured System</span>
            @endif
        </div>

        <h1 class="text-2xl sm:text-4xl md:text-5xl font-extrabold tracking-tight text-zinc-900 dark:text-white leading-tight">
            {{ $project->title }}
        </h1>

        <p class="text-base sm:text-lg text-zinc-700 dark:text-zinc-300 leading-relaxed pt-2">
            {{ $project->summary }}
        </p>

        <!-- Project External Links -->
        <div class="flex flex-wrap items-center gap-3 pt-4">
            @if($project->live_url)
                <a href="{{ $project->live_url }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-950 font-semibold text-xs hover:bg-zinc-800 dark:hover:bg-white hover:shadow-md hover:shadow-zinc-900/10 dark:hover:shadow-white/10 active:scale-95 transition-all duration-200">
                    <span>Visit Live Environment</span>
                    <x-lucide-external-link class="w-3.5 h-3.5" />
                </a>
            @endif
            @if($project->repository_url)
                <a href="{{ $project->repository_url }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-zinc-300 dark:border-zinc-800 bg-[#f2f3f5] dark:bg-zinc-900 text-zinc-800 dark:text-zinc-200 font-medium text-xs hover:border-zinc-400 dark:hover:border-zinc-700 hover:bg-zinc-200/80 dark:hover:bg-zinc-800/80 active:scale-95 transition-all duration-200">
                    <x-lucide-github class="w-3.5 h-3.5 text-zinc-500 dark:text-zinc-400" />
                    <span>View Repository Source</span>
                </a>
            @endif
        </div>
    </header>

    <!-- Project Visual Preview Banner -->
    <div class="relative w-full aspect-video rounded-2xl overflow-hidden border border-zinc-300/80 dark:border-zinc-800/80 bg-zinc-200 dark:bg-zinc-900/60 shadow-2xl">
        <img 
            src="{{ $project->thumbnail ? (Str::startsWith($project->thumbnail, 'http') ? $project->thumbnail : (file_exists(public_path($project->thumbnail)) ? asset($project->thumbnail) : asset('storage/' . $project->thumbnail))) : asset('images/contoh.png') }}" 
            alt="{{ $project->title }}" 
            onerror="this.onerror=null; this.src='{{ asset('images/contoh.png') }}';"
            class="w-full h-full object-cover object-center"
        />
        <div class="absolute inset-0 ring-1 ring-inset ring-zinc-950/5 dark:ring-white/10 rounded-2xl pointer-events-none"></div>
    </div>

    <!-- Technologies Employed -->
    <div class="p-4 sm:p-6 rounded-2xl border border-zinc-300/80 dark:border-zinc-800/80 bg-[#f2f3f5]/90 dark:bg-zinc-900/40 backdrop-blur-sm space-y-3">
        <div class="text-xs font-mono uppercase tracking-wider text-zinc-600 dark:text-zinc-400 font-semibold">Technologies & Infrastructure</div>
        <div class="flex flex-wrap gap-2">
            @forelse($project->skills as $skill)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-[#e8e9ed] dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-800 text-xs font-mono text-zinc-800 dark:text-zinc-200 hover:border-zinc-400 dark:hover:border-zinc-700 transition-colors">
                    {!! $skill->getIconHtml('w-3 h-3 text-emerald-400') !!}
                    <span>{{ $skill->name }}</span>
                </span>
            @empty
                <span class="text-xs text-zinc-500 font-mono">No specific technologies mapped.</span>
            @endforelse
        </div>
    </div>

    <!-- Case Study Body -->
    <article class="prose prose-invert max-w-none prose-zinc pt-2 space-y-6 text-zinc-700 dark:text-zinc-300 leading-relaxed text-sm sm:text-base break-words [&_img]:max-h-[520px] [&_img]:w-auto [&_img]:max-w-full [&_img]:mx-auto [&_img]:rounded-xl [&_img]:border [&_img]:border-zinc-200 dark:[&_img]:border-zinc-800/80 [&_img]:shadow-lg">
        @if($project->case_study)
            {!! Str::markdown($project->case_study, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
        @else
            <p class="text-zinc-500 italic">Detailed case study analysis currently being finalized.</p>
        @endif
    </article>

    <!-- Bottom Navigation -->
    <div class="pt-8 sm:pt-12 border-t border-zinc-200 dark:border-zinc-900 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <a href="{{ route('portfolio.home') }}#projects" class="group inline-flex items-center gap-2 text-sm font-semibold text-zinc-700 dark:text-zinc-300 hover:text-zinc-950 dark:hover:text-white transition-colors">
            <x-lucide-arrow-left class="w-4 h-4 group-hover:-translate-x-1 transition-transform duration-200" />
            <span>Back to All Projects</span>
        </a>
        <a href="{{ route('portfolio.home') }}#contact" class="group inline-flex items-center gap-2 text-sm font-semibold text-emerald-400 hover:text-emerald-300 transition-colors">
            <span>Inquire About Similar Architecture</span>
            <x-lucide-arrow-right class="w-4 h-4 group-hover:translate-x-1 transition-transform duration-200" />
        </a>
    </div>

</div>
@endsection
