 {{-- $navLinks = [
        ['label' => 'Home', 'href' => url('/'), 'active' => true, 'disabled' => false],
        ['label' => 'Docs', 'href' => url('/docs/1.0/installation'), 'active' => false, 'disabled' => false],
        ['label' => 'Components', 'href' => '#', 'disabled' => true],
        ['label' => 'Templates', 'href' => '#', 'disabled' => true],
        ['label' => 'Changelog', 'href' => '#', 'disabled' => true],
        ['label' => 'GitHub', 'href' => '#', 'disabled' => true, 'icon' => 'git-branch'],
    ]; --}}
 @php
     $navLinks = [
         ['label' => 'Home', 'href' => url('/'), 'active' => true, 'disabled' => false],
         ['label' => 'Docs', 'href' => url('/docs/v1.0/installation'), 'active' => false, 'disabled' => false],
         [
             'label' => 'GitHub',
             'href' => 'https://github.com/BisadevIndonesia/bisavel',
             'disabled' => false,
             'icon' => 'fa-brands fa-github',
         ],
     ];
 @endphp

 <header class="sticky top-0 z-50 w-full bg-white/90 backdrop-blur-sm border-b border-black/[0.06]"
     x-data="{ menuOpen: false }">
     <div class="max-w-7xl mx-auto px-6 h-[60px] flex items-center justify-between">
         <!-- Logo -->
         <a href="#" class="flex items-center">
             <img class="w-16" src="/logo-laravel-react-inertia.png" alt="Logo" />
             <span class="text-lg font-bold tracking-tight text-zinc-900">Bisavel</span>
         </a>

         <!-- Desktop nav -->
         <nav class="hidden md:flex items-center gap-1">
             @foreach ($navLinks as $link)
                 @php
                     $isActive =
                         request()->is(ltrim(parse_url($link['href'], PHP_URL_PATH), '/')) ||
                         (isset($link['href']) && $link['href'] === url('/') && request()->is('/'));
                 @endphp
                 <a href="{{ $link['disabled'] ? '#' : $link['href'] }}"
                     @if ($link['disabled']) aria-disabled="true" @endif
                     class="flex items-center gap-1.5 px-3 py-1.5 rounded-md text-sm transition-colors 
                        {{ $link['disabled'] ? 'text-zinc-300 cursor-not-allowed' : ($isActive ? 'text-zinc-900 font-medium bg-zinc-100' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50') }}">

                     <i class="{{ isset($link['icon']) ? $link['icon'] : '' }}"></i>
                     {{ $link['label'] }}
                 </a>
             @endforeach
         </nav>

         <!-- CTA -->
         <div class="flex items-center gap-3">
             <a href="/docs/v1.0/installation"
                 class="hidden md:inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold bg-primary text-zinc-900 hover:bg-[#ffe84d] transition-colors shadow-sm">
                 Get Started
                 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                 </svg>
             </a>
             <button class="md:hidden p-2 rounded-lg hover:bg-zinc-100 transition-colors" @click="menuOpen = !menuOpen"
                 aria-label="Toggle menu">
                 <div class="w-5 flex flex-col gap-[5px]">
                     <span class="block h-0.5 bg-zinc-700 rounded transition-all"
                         :class="menuOpen ? 'rotate-45 translate-y-[7px]' : ''"></span>
                     <span class="block h-0.5 bg-zinc-700 rounded transition-all"
                         :class="menuOpen ? 'opacity-0' : ''"></span>
                     <span class="block h-0.5 bg-zinc-700 rounded transition-all"
                         :class="menuOpen ? '-rotate-45 -translate-y-[7px]' : ''"></span>
                 </div>
             </button>
         </div>
     </div>

     <!-- Mobile menu -->
     <div class="md:hidden border-t border-black/[0.06] bg-white px-6 py-4 flex flex-col gap-1" x-show="menuOpen"
         x-cloak>
         @foreach ($navLinks as $link)
             <a href="{{ $link['disabled'] ? '#' : $link['href'] }}"
                 class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm {{ $link['disabled'] ? 'text-zinc-300 cursor-not-allowed' : 'text-zinc-700 hover:bg-zinc-50' }}">
                 @if (isset($link['icon']) && $link['icon'] === 'git-branch')
                     <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round"
                             d="M6 3v12m0 0a3 3 0 1 0 3 3m-3-3a3 3 0 1 1 3 3m6-3V7a3 3 0 0 0-3-3h-1m0 0v10m0 0a3 3 0 1 0 3 3m-3-3a3 3 0 1 1 3 3">
                         </path>
                     </svg>
                 @endif
                 {{ $link['label'] }}
             </a>
         @endforeach
         <a href="/docs/v1.0/installation"
             class="mt-2 flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold bg-primary text-zinc-900">
             Get Started
             <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
             </svg>
         </a>
     </div>
 </header>
