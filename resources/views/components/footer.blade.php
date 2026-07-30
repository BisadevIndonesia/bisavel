<footer class="border-t border-black/10">
    <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col sm:flex-row items-center justify-between gap-4">

        <!-- Logo -->
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="flex items-center">
                <img class="w-16" src="{{ asset('logo-laravel-react-inertia.png') }}" alt="Bisavel Logo">

                <span class="text-lg font-bold tracking-tight text-zinc-900">
                    Bisavel
                </span>
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex items-center gap-6">
            <a href="/docs/v1.0/installation" class="text-sm text-zinc-400 hover:text-zinc-700 transition-colors">
                Documentation
            </a>

            <a href="https://github.com/BisadevIndonesia/bisavel" target="_blank"
                class="text-sm text-zinc-400 hover:text-zinc-700 transition-colors">
                GitHub
            </a>

            <a href="https://github.com/BisadevIndonesia/bisavel/blob/main/LICENSE" target="_blank"
                class="text-sm text-zinc-400 hover:text-zinc-700 transition-colors">
                License
            </a>
        </nav>

        <!-- Copyright -->
        <p class="text-sm text-zinc-400">
            © {{ date('Y') }} Bisavel
        </p>

    </div>
</footer>
