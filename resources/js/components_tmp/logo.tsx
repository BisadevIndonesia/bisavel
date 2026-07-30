import { cn } from "@/lib/utils";

interface LogoProps {
    size?: "sm" | "md" | "lg" | "xl" | "2xl" | "3xl";
    showText?: boolean;
    className?: string;
}

const sizes = {
    sm: "w-8",
    md: "w-10",
    lg: "w-12",
    xl: "w-16",
    "2xl": "w-20",
    "3xl": "w-24",
};

const textSizes = {
    sm: "text-sm",
    md: "text-base",
    lg: "text-lg",
    xl: "text-xl",
    "2xl": "text-2xl",
    "3xl": "text-3xl",
};

export function Logo({
    size = "lg",
    showText = true,
    className,
}: LogoProps) {
    return (
        <div className={cn("flex items-center gap-3", className)}>
            <img
                src="/logo-laravel-react-inertia.png"
                alt="Bisavel"
                className={sizes[size]}
            />

            {showText && (
                <span className={cn("font-semibold", textSizes[size])}>
                    Bisavel
                </span>
            )}
        </div>
    );
}