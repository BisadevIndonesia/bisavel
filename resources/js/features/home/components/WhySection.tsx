import { Reveal } from "@/components/motion/Reveal";
import { Box, Layers, Rocket } from "lucide-react";

export default function WhySection() {
    const WHY = [
        {
            icon: <Box size={22} />,
            title: "Clean Architecture",
            desc: "Every file has a home. Actions, DTOs, Services, and Repositories keep business logic decoupled from HTTP layer — so your codebase stays readable at scale.",
        },
        {
            icon: <Layers size={22} />,
            title: "Developer Experience",
            desc: "TypeScript-typed Inertia props, auto-imported React components, Vite HMR, and Prettier + ESLint preconfigured so you ship faster from day one.",
        },
        {
            icon: <Rocket size={22} />,
            title: "Production Ready",
            desc: "Forge & Envoyer ready. Queue monitoring, error tracking, caching strategies, and CI/CD templates so you deploy with confidence.",
        },
    ];

    return (
        <section className="border-t border-black/[0.06]">
            <div className="max-w-7xl mx-auto px-6 py-20">
                <Reveal direction="down">
                    <div className="mb-14">
                        <p className="text-xs font-semibold tracking-widest text-zinc-400 uppercase mb-3">Why Bisavel</p>
                        <h2 className="text-3xl font-semibold tracking-tight text-zinc-900">
                            Built the way Laravel was meant to be used
                        </h2>
                    </div>
                </Reveal>

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    {WHY.map((w, idx) => (
                        <Reveal key={w.title} direction="down" delay={idx * 0.1}>
                            <div className="flex flex-col gap-4">
                                <div className="w-11 h-11 rounded-xl border border-black/[0.08] flex items-center justify-center bg-white shadow-sm text-zinc-700">
                                    {w.icon}
                                </div>
                                <div>
                                    <h3 className="text-lg font-semibold text-zinc-900 mb-2">{w.title}</h3>
                                    <p className="text-sm text-zinc-500 leading-relaxed">{w.desc}</p>
                                </div>
                            </div>
                        </Reveal>
                    ))}
                </div>
            </div>
        </section>
    );
}