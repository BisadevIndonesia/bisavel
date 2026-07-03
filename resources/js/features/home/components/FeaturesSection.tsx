import { CheckCircle, CreditCard, LayoutDashboard, Shield, Users, Zap } from "lucide-react";

export default function FeaturesSection() {
    const FEATURES = [
        {
            icon: <Shield size={20} />,
            title: "Authentication",
            desc: "Fully scaffolded login, registration, password reset, email verification, and two-factor auth out of the box.",
        },
        {
            icon: <Users size={20} />,
            title: "Role & Permission",
            desc: "Granular role-based access control powered by Spatie with UI components to manage permissions seamlessly.",
        },
        {
            icon: <LayoutDashboard size={20} />,
            title: "Dashboard",
            desc: "A clean, data-rich admin dashboard with pre-built layouts, sidebar navigation, and responsive components.",
        },
        {
            icon: <CreditCard size={20} />,
            title: "Payment Gateway",
            desc: "First-class Stripe integration with subscription plans, one-time payments, billing portal, and webhooks.",
        },
        {
            icon: <Zap size={20} />,
            title: "API Ready",
            desc: "RESTful API scaffolding with Sanctum authentication, versioning conventions, and JSON resource transformers.",
        },
        {
            icon: <CheckCircle size={20} />,
            title: "Production Best Practices",
            desc: "Horizon queues, Telescope debugging, health checks, rate limiting, and full deployment documentation included.",
        },
    ];

    return (
        <section className="border-t border-black/[0.06] bg-[#fafafa]">
            <div className="max-w-7xl mx-auto px-6 py-20">
                <div className="mb-14">
                    <p className="text-xs font-semibold tracking-widest text-zinc-400 uppercase mb-3">What&apos;s included</p>
                    <h2 className="text-3xl font-semibold tracking-tight text-zinc-900">
                        Everything you need to ship
                    </h2>
                    <p className="mt-3 text-zinc-500 max-w-lg">
                        No more assembling packages and wiring authentication flows. Bisavel ships with production-grade features preconfigured.
                    </p>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    {FEATURES.map((f) => (
                        <div
                            key={f.title}
                            className="group p-6 rounded-2xl bg-white border border-black/[0.06] hover:border-[#FFF085]/60 hover:shadow-md transition-all duration-200"
                        >
                            <div className="w-10 h-10 rounded-xl bg-zinc-100 group-hover:bg-[#FFF085]/20 flex items-center justify-center mb-4 transition-colors text-zinc-600 group-hover:text-zinc-900">
                                {f.icon}
                            </div>
                            <h3 className="text-[15px] font-semibold text-zinc-900 mb-2">{f.title}</h3>
                            <p className="text-sm text-zinc-500 leading-relaxed">{f.desc}</p>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}