import CTASection from '@/features/home/components/CTASection';
import FeaturesSection from '@/features/home/components/FeaturesSection';
import HeroSection from '@/features/home/components/HeroSection';
import WhySection from '@/features/home/components/WhySection';
import PublicLayout from '@/Layouts/PublicLayout';
import { PageProps } from '@/types';

export default function Welcome({
    auth,
    laravelVersion,
    phpVersion,
}: PageProps<{ laravelVersion: string; phpVersion: string }>) {

    return (
        <PublicLayout>
            {/* -- Hero Section -- */}
            <HeroSection />

            {/* -- Features Section -- */}
            <FeaturesSection />

            {/* -- Why Section */}
            <WhySection />

            {/* -- CTA Section -- */}
            <CTASection />

        </PublicLayout>
    );
}
