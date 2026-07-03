import { ArrowRight, GitBranch } from "lucide-react";
import { useState } from "react";

export default function NavBar() {
    const NAV_LINKS = [
        { label: "Home", href: "#", active: true },
        { label: "Docs", href: "#", active: false },
        { label: "Components", href: "#", disabled: true },
        { label: "Templates", href: "#", disabled: true },
        { label: "Changelog", href: "#", disabled: true },
        { label: "GitHub", href: "#", disabled: true, icon: <GitBranch size={16} /> },
    ];

    const [menuOpen, setMenuOpen] = useState(false);

    return (
        <header className="sticky top-0 z-50 w-full bg-white/90 backdrop-blur-sm border-b border-black/[0.06]">
            <div className="max-w-7xl mx-auto px-6 h-[60px] flex items-center justify-between">
                {/* Logo */}
                <a href="#" className="flex items-center gap-2">
                    <div className="w-7 h-7 rounded-lg bg-[#FFF085] flex items-center justify-center shadow-sm">
                        <span className="text-[11px] font-bold text-black">B</span>
                    </div>
                    <span className="text-[15px] font-semibold tracking-tight text-zinc-900">Bisavel</span>
                </a>

                {/* Desktop nav */}
                <nav className="hidden md:flex items-center gap-1">
                    {NAV_LINKS.map((link) => (
                        <a
                            key={link.label}
                            href={link.disabled ? undefined : link.href}
                            className={[
                                "flex items-center gap-1.5 px-3 py-1.5 rounded-md text-sm transition-colors",
                                link.active
                                    ? "text-zinc-900 font-medium bg-zinc-100"
                                    : link.disabled
                                        ? "text-zinc-300 cursor-not-allowed"
                                        : "text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50",
                            ].join(" ")}
                            aria-disabled={link.disabled}
                        >
                            {link.icon && link.icon}
                            {link.label}
                        </a>
                    ))}
                </nav>

                {/* CTA */}
                <div className="flex items-center gap-3">
                    <a
                        href="#"
                        className="hidden md:inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold bg-[#FFF085] text-zinc-900 hover:bg-[#ffe84d] transition-colors shadow-sm"
                    >
                        Get Started
                        <ArrowRight size={14} />
                    </a>
                    <button
                        className="md:hidden p-2 rounded-lg hover:bg-zinc-100 transition-colors"
                        onClick={() => setMenuOpen(!menuOpen)}
                        aria-label="Toggle menu"
                    >
                        <div className="w-5 flex flex-col gap-[5px]">
                            <span className={`block h-0.5 bg-zinc-700 rounded transition-all ${menuOpen ? "rotate-45 translate-y-[7px]" : ""}`} />
                            <span className={`block h-0.5 bg-zinc-700 rounded transition-all ${menuOpen ? "opacity-0" : ""}`} />
                            <span className={`block h-0.5 bg-zinc-700 rounded transition-all ${menuOpen ? "-rotate-45 -translate-y-[7px]" : ""}`} />
                        </div>
                    </button>
                </div>
            </div>

            {/* Mobile menu */}
            {menuOpen && (
                <div className="md:hidden border-t border-black/[0.06] bg-white px-6 py-4 flex flex-col gap-1">
                    {NAV_LINKS.map((link) => (
                        <a
                            key={link.label}
                            href={link.disabled ? undefined : link.href}
                            className={[
                                "flex items-center gap-2 px-3 py-2 rounded-lg text-sm",
                                link.disabled ? "text-zinc-300 cursor-not-allowed" : "text-zinc-700 hover:bg-zinc-50",
                            ].join(" ")}
                        >
                            {link.icon && link.icon}
                            {link.label}
                        </a>
                    ))}
                    <a
                        href="#"
                        className="mt-2 flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold bg-[#FFF085] text-zinc-900"
                    >
                        Get Started <ArrowRight size={14} />
                    </a>
                </div>
            )}
        </header>
    );
}