@php
    $whyItems = [
        [
            'icon' => 'box',
            'title' => 'Clean Architecture',
            'desc' =>
                'Every file has a home. Actions, DTOs, Services, and Repositories keep business logic decoupled from HTTP layer — so your codebase stays readable at scale.',
        ],
        [
            'icon' => 'layers',
            'title' => 'Developer Experience',
            'desc' =>
                'TypeScript-typed Inertia props, auto-imported React components, Vite HMR, and Prettier + ESLint preconfigured so you ship faster from day one.',
        ],
        [
            'icon' => 'rocket',
            'title' => 'Production Ready',
            'desc' =>
                'Forge & Envoyer ready. Queue monitoring, error tracking, caching strategies, and CI/CD templates so you deploy with confidence.',
        ],
    ];
@endphp

<section class="border-t border-black/[0.06]">
    <div class="max-w-7xl mx-auto px-6 py-20">
        <!-- Section Header -->
        <div class="mb-14">
            <p class="text-xs font-semibold tracking-widest text-zinc-400 uppercase mb-3">Why Bisavel</p>
            <h2 class="text-3xl font-semibold tracking-tight text-zinc-900">
                Built the way Laravel was meant to be used
            </h2>
        </div>

        <!-- Why Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            @foreach ($whyItems as $item)
                <div class="flex flex-col gap-4">
                    <div
                        class="w-11 h-11 rounded-xl border border-black/[0.08] flex items-center justify-center bg-white shadow-sm text-zinc-700">
                        @if ($item['icon'] === 'box')
                            <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        @elseif ($item['icon'] === 'layers')
                            <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                        @elseif ($item['icon'] === 'rocket')
                            <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.636 2.41m5.954 11.96l-5.954 5.954m0 0V12m0 5.954H3.682">
                                </path>
                            </svg>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-zinc-900 mb-2">{{ $item['title'] }}</h3>
                        <p class="text-sm text-zinc-500 leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
