@php
    $features = [
        [
            'icon' => 'shield',
            'title' => 'Authentication',
            'desc' => 'Fully scaffolded login, registration, password reset, email verification, and two-factor auth out of the box.',
        ],
        [
            'icon' => 'users',
            'title' => 'Role & Permission',
            'desc' => 'Granular role-based access control powered by Spatie with UI components to manage permissions seamlessly.',
        ],
        [
            'icon' => 'layout-dashboard',
            'title' => 'Dashboard',
            'desc' => 'A clean, data-rich admin dashboard with pre-built layouts, sidebar navigation, and responsive components.',
        ],
        [
            'icon' => 'credit-card',
            'title' => 'Payment Gateway',
            'desc' => 'First-class Stripe integration with subscription plans, one-time payments, billing portal, and webhooks.',
        ],
        [
            'icon' => 'zap',
            'title' => 'API Ready',
            'desc' => 'RESTful API scaffolding with Sanctum authentication, versioning conventions, and JSON resource transformers.',
        ],
        [
            'icon' => 'check-circle',
            'title' => 'Production Best Practices',
            'desc' => 'Horizon queues, Telescope debugging, health checks, rate limiting, and full deployment documentation included.',
        ],
    ];
@endphp

<section class="border-t border-black/[0.06] bg-[#fafafa]">
    <div class="max-w-7xl mx-auto px-6 py-20">
        <!-- Section Header -->
        <div class="mb-14">
            <p class="text-xs font-semibold tracking-widest text-zinc-400 uppercase mb-3">What&apos;s included</p>
            <h2 class="text-3xl font-semibold tracking-tight text-zinc-900">
                Everything you need to ship
            </h2>
            <p class="mt-3 text-zinc-500 max-w-lg">
                No more assembling packages and wiring authentication flows. Bisavel ships with production-grade features preconfigured.
            </p>
        </div>

        <!-- Features Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($features as $f)
                <div class="group p-6 rounded-2xl bg-white border border-black/[0.06] hover:border-[#FFF085]/60 hover:shadow-md transition-all duration-200">
                    <div class="w-10 h-10 rounded-xl bg-zinc-100 group-hover:bg-[#FFF085]/20 flex items-center justify-center mb-4 transition-colors text-zinc-600 group-hover:text-zinc-900">
                        @if ($f['icon'] === 'shield')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        @elseif ($f['icon'] === 'users')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        @elseif ($f['icon'] === 'layout-dashboard')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 13a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1v-7z"></path></svg>
                        @elseif ($f['icon'] === 'credit-card')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        @elseif ($f['icon'] === 'zap')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        @elseif ($f['icon'] === 'check-circle')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        @endif
                    </div>
                    <h3 class="text-[15px] font-semibold text-zinc-900 mb-2">{{ $f['title'] }}</h3>
                    <p class="text-sm text-zinc-500 leading-relaxed">{{ $f['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>