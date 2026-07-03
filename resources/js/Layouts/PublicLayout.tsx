import Footer from "@/components/Footer";
import NavBar from "@/components/Navbar";
import { ReactNode } from "react";

export default function PublicLayout({ children }: { children: ReactNode }) {
    return (
        <div>
            {/* -- Navbar -- */}
            <NavBar />

            {/* -- Content -- */}
            {children}

            {/* -- Footer -- */}
            <Footer />
        </div>
    )
}
