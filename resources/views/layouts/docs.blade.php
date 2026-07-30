<!DOCTYPE html>
<html class="scroll-smooth" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Installation - Laravel Docs Clone</title>

    <!-- Vite Assets (Pastikan Tailwind CSS sudah terinstall) -->
    @vite(['resources/css/app.css', 'resources/js/public.ts'])
</head>

<body class="bg-white text-zinc-600 antialiased font-sans">
    <!-- ================= NAVBAR ================= -->
    <x-navbar />

    <!-- ================= MAIN LAYOUT ================= -->
    <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="flex flex-col lg:flex-row">

            <!-- ====== LEFT SIDEBAR (Navigation with Dropdown & Loop) ====== -->
            <aside
                class="hidden lg:block fixed z-20 inset-0 top-[4rem] left-[max(0px,calc(50%-45rem))] right-auto w-[19.5rem] pb-10 px-8 overflow-y-auto">

                <nav class="mt-8 space-y-6 text-sm">
                    @foreach ($sidebar as $section)
                        <div x-data="{ open: {{ $section['open'] ? 'true' : 'false' }} }">

                            <!-- Header Section / Tombol Dropdown -->
                            <button @click="open = !open"
                                class="flex items-center justify-between w-full text-left font-semibold text-zinc-900 mb-2 group cursor-pointer">
                                {{ $section['title'] }}
                            </button>

                            <!-- List Menu -->
                            <ul x-show="open" x-collapse x-transition.opacity duration.200ms
                                class="space-y-3 pl-4 pt-1 border-l border-zinc-100 relative" x-cloak>
                                @foreach ($section['children'] as $link)
                                    <li>
                                        @if ($page === $link['slug'])
                                            <!-- Active Indikator -->
                                            <div class="absolute w-1 h-6 bg-primary -left-px"></div>
                                            <a href="/docs/{{ $version }}/{{ $link['slug'] }}"
                                                class="block font-medium transition-colors">
                                                {{ $link['title'] }}
                                            </a>
                                        @else
                                            <!-- Menu Normal -->
                                            <a href="/docs/{{ $version }}/{{ $link['slug'] }}"
                                                class="block text-zinc-600 hover:text-zinc-900 transition-colors">
                                                {{ $link['title'] }}
                                            </a>
                                        @endif
                                        <!-- Menu Normal -->

                                    </li>
                                @endforeach
                            </ul>

                        </div>
                    @endforeach
                </nav>
            </aside>

            <!-- ====== MAIN CONTENT ====== -->
            <main class="lg:pl-[19.5rem] xl:pr-[19.5rem] pt-10 pb-24 w-full">
                @yield('content')
            </main>

            <!-- ====== RIGHT SIDEBAR (Table of Contents) ====== -->
            <aside x-data="toc('{{ $tableOfContents[0]['id'] ?? '' }}')"
                class="hidden xl:block fixed z-20 inset-0 top-[4rem] left-auto right-[max(0px,calc(50%-45rem))] w-[19.5rem] pb-10 px-8 overflow-y-auto">
                <div class="mt-8">
                    <button class="flex items-center text-sm text-zinc-500 hover:text-zinc-900 transition-colors mb-8">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3">
                            </path>
                        </svg>
                        Copy as markdown
                    </button>

                    <h5 class="text-sm font-semibold text-zinc-900 mb-4 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7"></path>
                        </svg>
                        On this page
                    </h5>

                    <ul class="text-sm space-y-3 pl-4 border-l border-zinc-100 relative">
                        @foreach ($tableOfContents as $toc)
                            <li class="">

                                <!-- Tidak aktif, periksa apakah heading atau bukan -->

                                <!-- Aktif -->

                                <!-- Indikator Merah (Tampil jika activeId dari Alpine sama dengan ID toc saat ini) -->
                                <div x-show="activeId === '{{ $toc['id'] }}'" x-cloak
                                    class="absolute w-1 h-6 bg-primary -left-px"></div>

                                <!-- Link TOC yang class-nya di-binding secara dinamis dengan Alpine -->
                                <a href="#{{ $toc['id'] }}" @click="activeId = '{{ $toc['id'] }}'">
                                    {{ $toc['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
        {{-- Footer --}}
        <x-footer />

    </div>

</body>

</html>
