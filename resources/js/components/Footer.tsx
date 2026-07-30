export default function Footer() {
    return (
        <footer className="border-t border-black/[0.06]">
            <div className="max-w-7xl mx-auto px-6 py-10 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div className="flex items-center gap-2">
                    <a href="#" className="flex items-center">
                        <img className="w-16" src="/logo-laravel-react-inertia.png" />
                        <span className="text-lg font-bold tracking-tight text-zinc-900">Bisavel</span>
                    </a>
                </div>

                <nav className="flex items-center gap-6">
                    {["Documentation", "GitHub", "License"].map((item) => (
                        <a key={item} href="#" className="text-sm text-zinc-400 hover:text-zinc-700 transition-colors">
                            {item}
                        </a>
                    ))}
                </nav>

                <p className="text-sm text-zinc-400">© 2026 Bisavel</p>
            </div>
        </footer>
    );
}