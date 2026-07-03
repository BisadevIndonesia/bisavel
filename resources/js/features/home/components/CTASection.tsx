import { Reveal } from "@/components/motion/Reveal";
import { ArrowRight, GitBranch } from "lucide-react";

export default function CTASection() {
    return (
        <section className="border-t border-black/[0.06] bg-[#fafafa]">
            <Reveal direction="down">
                <div className="max-w-7xl mx-auto px-6 py-20 text-center">
                    <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FFF085]/20 border border-[#FFF085]/40 text-xs font-medium text-zinc-700 mb-6">
                        <span className="w-1.5 h-1.5 rounded-full bg-[#c8a800]" />
                        Open source &amp; free
                    </div>
                    <h2 className="text-4xl font-semibold tracking-tight text-zinc-900 mb-4">
                        Start your next Laravel project today
                    </h2>
                    <p className="text-zinc-500 mb-8 max-w-lg mx-auto">
                        Clone the repo, read the docs, and have a production-grade application scaffolded in minutes — not days.
                    </p>
                    <div className="flex flex-wrap gap-3 justify-center">
                        <a
                            href="#"
                            className="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-[#FFF085] text-zinc-900 hover:bg-[#ffe84d] transition-colors shadow-sm"
                        >
                            Read the Documentation
                            <ArrowRight size={15} />
                        </a>
                        <a
                            href="#"
                            className="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-medium text-zinc-600 border border-zinc-200 hover:border-zinc-300 hover:text-zinc-900 bg-white transition-colors"
                        >
                            <GitBranch size={15} />
                            View on GitHub
                        </a>
                    </div>
                </div>
            </Reveal>
        </section>
    );
}