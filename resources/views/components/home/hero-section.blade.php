@props([
    'laravelVersion' => '10.x',
    'reactVersion' => 'v18.2.0',
])

@php
    $codeLines = [
        ['indent' => 0, 'tokens' => [['t' => 'comment', 'v' => '// routes/web.php']]],
        ['indent' => 0, 'tokens' => []],
        [
            'indent' => 0,
            'tokens' => [
                ['t' => 'keyword', 'v' => 'Route'],
                ['t' => 'punctuation', 'v' => '::'],
                ['t' => 'fn', 'v' => 'middleware'],
                ['t' => 'punctuation', 'v' => '(['],
                ['t' => 'string', 'v' => "'auth'"],
                ['t' => 'punctuation', 'v' => ', '],
                ['t' => 'string', 'v' => "'verified'"],
                ['t' => 'punctuation', 'v' => '])->'],
                ['t' => 'fn', 'v' => 'group'],
                ['t' => 'punctuation', 'v' => '('],
                ['t' => 'keyword', 'v' => 'function'],
                ['t' => 'punctuation', 'v' => ' () {'],
            ],
        ],
        [
            'indent' => 1,
            'tokens' => [
                ['t' => 'keyword', 'v' => 'Route'],
                ['t' => 'punctuation', 'v' => '::'],
                ['t' => 'fn', 'v' => 'get'],
                ['t' => 'punctuation', 'v' => '('],
                ['t' => 'string', 'v' => "'/dashboard'"],
                ['t' => 'punctuation', 'v' => ', '],
                ['t' => 'normal', 'v' => 'Dashboard'],
                ['t' => 'punctuation', 'v' => '::'],
                ['t' => 'keyword', 'v' => 'class'],
                ['t' => 'punctuation', 'v' => ');'],
            ],
        ],
        [
            'indent' => 1,
            'tokens' => [
                ['t' => 'keyword', 'v' => 'Route'],
                ['t' => 'punctuation', 'v' => '::'],
                ['t' => 'fn', 'v' => 'resource'],
                ['t' => 'punctuation', 'v' => '('],
                ['t' => 'string', 'v' => "'users'"],
                ['t' => 'punctuation', 'v' => ', UserController::'],
                ['t' => 'keyword', 'v' => 'class'],
                ['t' => 'punctuation', 'v' => ');'],
            ],
        ],
        ['indent' => 0, 'tokens' => [['t' => 'punctuation', 'v' => '});']]],
        ['indent' => 0, 'tokens' => []],
        ['indent' => 0, 'tokens' => [['t' => 'comment', 'v' => '// resources/js/Pages/Dashboard.tsx']]],
        ['indent' => 0, 'tokens' => []],
        [
            'indent' => 0,
            'tokens' => [
                ['t' => 'keyword', 'v' => 'export default function'],
                ['t' => 'fn', 'v' => ' Dashboard'],
                ['t' => 'punctuation', 'v' => '() {'],
            ],
        ],
        [
            'indent' => 1,
            'tokens' => [
                ['t' => 'keyword', 'v' => 'return'],
                ['t' => 'punctuation', 'v' => ' <'],
                ['t' => 'component', 'v' => 'AppLayout'],
                ['t' => 'punctuation', 'v' => '>'],
            ],
        ],
        [
            'indent' => 2,
            'tokens' => [
                ['t' => 'punctuation', 'v' => '<'],
                ['t' => 'component', 'v' => 'StatsGrid'],
                ['t' => 'punctuation', 'v' => ' '],
                ['t' => 'attr', 'v' => 'metrics'],
                ['t' => 'punctuation', 'v' => '={'],
                ['t' => 'normal', 'v' => 'stats'],
                ['t' => 'punctuation', 'v' => '} />'],
            ],
        ],
        [
            'indent' => 2,
            'tokens' => [
                ['t' => 'punctuation', 'v' => '<'],
                ['t' => 'component', 'v' => 'RecentActivity'],
                ['t' => 'punctuation', 'v' => ' />'],
            ],
        ],
        [
            'indent' => 1,
            'tokens' => [['t' => 'punctuation', 'v' => '</AppLayout>;']],
        ],
        ['indent' => 0, 'tokens' => [['t' => 'punctuation', 'v' => '}']]],
    ];

    $tokenColor = function ($type) {
        return match ($type) {
            'keyword' => 'text-violet-400',
            'string' => 'text-emerald-400',
            'fn' => 'text-sky-400',
            'comment' => 'text-zinc-500',
            'component' => 'text-amber-300',
            'attr' => 'text-sky-300',
            'punctuation' => 'text-zinc-300',
            default => 'text-zinc-200',
        };
    };

    $cleanReactVersion = ltrim($reactVersion, 'v');
@endphp

<section class="max-w-7xl mx-auto px-6 pt-20 pb-24 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
    <!-- Left Column: Hero Content -->
    <div>
        <!-- Badge -->
        <div
            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FFF085]/25 border border-[#FFF085]/40 text-xs font-medium text-zinc-700 mb-7">
            <span class="w-1.5 h-1.5 rounded-full bg-[#c8a800]"></span>
            Laravel &middot; Inertia.js &middot; React
        </div>

        <h1 class="text-4xl lg:text-[52px] font-semibold tracking-tight leading-[1.12] text-zinc-900 mb-6">
            Build Production-Ready
            <span class="relative inline-block">
                <span class="relative z-10">Laravel Applications</span>
                <span class="absolute bottom-1 left-0 right-0 h-3 bg-[#FFF085]/50 -z-0 rounded"></span>
            </span>
            Faster
        </h1>

        <p class="text-lg text-zinc-500 leading-relaxed mb-10 max-w-[500px]">
            A modern Laravel Starter Kit with authentication, role &amp; permission, settings, payment gateway, queue,
            notifications, reusable components, and production best practices.
        </p>

        <div class="flex flex-wrap gap-3">
            <a href="/docs/v1.0/installation"
                class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-[#FFF085] text-zinc-900 hover:bg-[#ffe84d] transition-colors shadow-sm">
                Get Started
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
            <a href="/docs/v1.0/installation"
                class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-medium text-zinc-600 border border-zinc-200 hover:border-zinc-300 hover:text-zinc-900 bg-white transition-colors">
                Read Documentation
                <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <!-- Social proof -->
        <div class="mt-10 flex items-center gap-6 text-sm text-zinc-400">
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
                MIT Licensed
            </span>
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
                Laravel {{ $laravelVersion }}
            </span>
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
                React {{ $cleanReactVersion }}
            </span>
        </div>
    </div>

    <!-- Right Column: Code Editor Component -->
    <div class="relative">
        <div
            class="absolute -inset-4 bg-gradient-to-br from-[#FFF085]/10 to-transparent rounded-3xl blur-2xl pointer-events-none">
        </div>

        <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-white/10 bg-[#0d1117]">
            <!-- Window chrome -->
            <div class="flex items-center gap-2 px-4 py-3 bg-[#161b22] border-b border-white/5">
                <span class="w-3 h-3 rounded-full bg-[#ff5f57]"></span>
                <span class="w-3 h-3 rounded-full bg-[#febc2e]"></span>
                <span class="w-3 h-3 rounded-full bg-[#28c840]"></span>
                <div class="ml-3 flex-1 flex gap-3">
                    <span
                        class="px-3 py-0.5 rounded-md bg-[#0d1117] text-xs text-zinc-400 font-mono border border-white/5">routes/web.php</span>
                    <span class="px-3 py-0.5 rounded-md text-xs text-zinc-600 font-mono">Dashboard.tsx</span>
                </div>
            </div>

            <!-- Code body -->
            <div class="px-5 py-4 font-mono text-[13px] leading-[1.85] overflow-hidden select-none">
                @foreach ($codeLines as $i => $line)
                    <div class="flex">
                        <span class="w-7 text-right mr-5 text-zinc-600 shrink-0 select-none">{{ $i + 1 }}</span>
                        <span style="padding-left: {{ $line['indent'] * 20 }}px">
                            @if (empty($line['tokens']))
                                <span class="invisible">&middot;</span>
                            @else
                                @foreach ($line['tokens'] as $tok)
                                    <span class="{{ $tokenColor($tok['t']) }}">{{ $tok['v'] }}</span>
                                @endforeach
                            @endif
                        </span>
                    </div>
                @endforeach
            </div>

            <!-- Glow accent -->
            <div class="absolute top-0 right-0 w-40 h-40 bg-[#FFF085]/5 rounded-full blur-3xl pointer-events-none">
            </div>
        </div>
    </div>
</section>
