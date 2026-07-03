import { Reveal } from "@/components/motion/Reveal";
import { ArrowRight, CheckCircle, ChevronRight } from "lucide-react";

export default function HeroSection({ laravelVersion, reactVersion }: { laravelVersion: string, reactVersion: string }) {
    return (
        <section className="max-w-7xl mx-auto px-6 pt-20 pb-24 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <Reveal direction="left" duration={1.2}>
                <div>
                    {/* Badge */}
                    <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FFF085]/20 border border-[#FFF085]/40 text-xs font-medium text-zinc-700 mb-7">
                        <span className="w-1.5 h-1.5 rounded-full bg-[#c8a800]" />
                        Laravel · Inertia.js · React
                    </div>

                    <h1 className="text-4xl lg:text-[52px] font-semibold tracking-tight leading-[1.12] text-zinc-900 mb-6">
                        Build Production-Ready{" "}
                        <span className="relative inline-block">
                            <span className="relative z-10">Laravel Applications</span>
                            <span className="absolute bottom-1 left-0 right-0 h-3 bg-[#FFF085]/50 -z-0 rounded" />
                        </span>{" "}
                        Faster
                    </h1>

                    <p className="text-lg text-zinc-500 leading-relaxed mb-10 max-w-[500px]">
                        A modern Laravel Starter Kit with authentication, role &amp; permission, settings, payment gateway, queue, notifications, reusable components, and production best practices.
                    </p>

                    <div className="flex flex-wrap gap-3">
                        <a
                            href="#"
                            className="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-[#FFF085] text-zinc-900 hover:bg-[#ffe84d] transition-colors shadow-sm"
                        >
                            Get Started
                            <ArrowRight size={15} />
                        </a>
                        <a
                            href="#"
                            className="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-medium text-zinc-600 border border-zinc-200 hover:border-zinc-300 hover:text-zinc-900 bg-white transition-colors"
                        >
                            Read Documentation
                            <ChevronRight size={15} className="text-zinc-400" />
                        </a>
                    </div>

                    {/* Social proof */}
                    <div className="mt-10 flex items-center gap-6 text-sm text-zinc-400">
                        <span className="flex items-center gap-1.5">
                            <CheckCircle size={14} className="text-emerald-500" />
                            MIT Licensed
                        </span>
                        <span className="flex items-center gap-1.5">
                            <CheckCircle size={14} className="text-emerald-500" />
                            Laravel {laravelVersion}
                        </span>
                        <span className="flex items-center gap-1.5">
                            <CheckCircle size={14} className="text-emerald-500" />
                            React {reactVersion.slice(1, reactVersion.length)}
                        </span>
                    </div>
                </div>
            </Reveal>

            {/* Code editor */}
            <Reveal direction="right" duration={1.2}>
                <div className="relative">
                    <div className="absolute -inset-4 bg-gradient-to-br from-[#FFF085]/10 to-transparent rounded-3xl blur-2xl pointer-events-none" />
                    <CodeEditor />
                </div>
            </Reveal>
        </section>
    )
}


function CodeEditor() {
    const CODE_LINES = [
        { indent: 0, tokens: [{ t: "comment", v: "// routes/web.php" }] },
        { indent: 0, tokens: [] },
        {
            indent: 0,
            tokens: [
                { t: "keyword", v: "Route" },
                { t: "punctuation", v: "::" },
                { t: "fn", v: "middleware" },
                { t: "punctuation", v: "([" },
                { t: "string", v: "'auth'" },
                { t: "punctuation", v: ", " },
                { t: "string", v: "'verified'" },
                { t: "punctuation", v: "])->" },
                { t: "fn", v: "group" },
                { t: "punctuation", v: "(" },
                { t: "keyword", v: "function" },
                { t: "punctuation", v: " () {" },
            ],
        },
        {
            indent: 1,
            tokens: [
                { t: "keyword", v: "Route" },
                { t: "punctuation", v: "::" },
                { t: "fn", v: "get" },
                { t: "punctuation", v: "(" },
                { t: "string", v: "'/dashboard'" },
                { t: "punctuation", v: ", " },
                { t: "normal", v: "Dashboard" },
                { t: "punctuation", v: "::" },
                { t: "keyword", v: "class" },
                { t: "punctuation", v: ");" },
            ],
        },
        {
            indent: 1,
            tokens: [
                { t: "keyword", v: "Route" },
                { t: "punctuation", v: "::" },
                { t: "fn", v: "resource" },
                { t: "punctuation", v: "(" },
                { t: "string", v: "'users'" },
                { t: "punctuation", v: ", UserController::" },
                { t: "keyword", v: "class" },
                { t: "punctuation", v: ");" },
            ],
        },
        { indent: 0, tokens: [{ t: "punctuation", v: "});" }] },
        { indent: 0, tokens: [] },
        { indent: 0, tokens: [{ t: "comment", v: "// resources/js/Pages/Dashboard.tsx" }] },
        { indent: 0, tokens: [] },
        {
            indent: 0,
            tokens: [
                { t: "keyword", v: "export default function" },
                { t: "fn", v: " Dashboard" },
                { t: "punctuation", v: "() {" },
            ],
        },
        {
            indent: 1,
            tokens: [
                { t: "keyword", v: "return" },
                { t: "punctuation", v: " <" },
                { t: "component", v: "AppLayout" },
                { t: "punctuation", v: ">" },
            ],
        },
        {
            indent: 2,
            tokens: [
                { t: "punctuation", v: "<" },
                { t: "component", v: "StatsGrid" },
                { t: "punctuation", v: " " },
                { t: "attr", v: "metrics" },
                { t: "punctuation", v: "={" },
                { t: "normal", v: "stats" },
                { t: "punctuation", v: "} />" },
            ],
        },
        {
            indent: 2,
            tokens: [
                { t: "punctuation", v: "<" },
                { t: "component", v: "RecentActivity" },
                { t: "punctuation", v: " />" },
            ],
        },
        {
            indent: 1,
            tokens: [{ t: "punctuation", v: "</AppLayout>;" }],
        },
        { indent: 0, tokens: [{ t: "punctuation", v: "}" }] },
    ];

    const tokenColor = (type: string): string => {
        switch (type) {
            case "keyword": return "text-violet-400";
            case "string": return "text-emerald-400";
            case "fn": return "text-sky-400";
            case "comment": return "text-zinc-500";
            case "component": return "text-amber-300";
            case "attr": return "text-sky-300";
            case "punctuation": return "text-zinc-300";
            default: return "text-zinc-200";
        }
    }

    return (
        <div className="relative rounded-2xl overflow-hidden shadow-2xl border border-white/10 bg-[#0d1117]">
            {/* Window chrome */}
            <div className="flex items-center gap-2 px-4 py-3 bg-[#161b22] border-b border-white/5">
                <span className="w-3 h-3 rounded-full bg-[#ff5f57]" />
                <span className="w-3 h-3 rounded-full bg-[#febc2e]" />
                <span className="w-3 h-3 rounded-full bg-[#28c840]" />
                <div className="ml-3 flex-1 flex gap-3">
                    <span className="px-3 py-0.5 rounded-md bg-[#0d1117] text-xs text-zinc-400 font-mono border border-white/5">routes/web.php</span>
                    <span className="px-3 py-0.5 rounded-md text-xs text-zinc-600 font-mono">Dashboard.tsx</span>
                </div>
            </div>
            {/* Code body */}
            <div className="px-5 py-4 font-mono text-[13px] leading-[1.85] overflow-hidden select-none">
                {CODE_LINES.map((line, i) => (
                    <div key={i} className="flex">
                        <span className="w-7 text-right mr-5 text-zinc-600 shrink-0 select-none">{i + 1}</span>
                        <span style={{ paddingLeft: `${line.indent * 20}px` }}>
                            {line.tokens.length === 0 ? (
                                <span className="invisible">·</span>
                            ) : (
                                line.tokens.map((tok, j) => (
                                    <span key={j} className={tokenColor(tok.t)}>{tok.v}</span>
                                ))
                            )}
                        </span>
                    </div>
                ))}
            </div>
            {/* Glow accent */}
            <div className="absolute top-0 right-0 w-40 h-40 bg-[#FFF085]/5 rounded-full blur-3xl pointer-events-none" />
        </div>
    );
}
