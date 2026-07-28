import AccountCard from "@/features/dashboard/dashboard/components/AccountCard";
import QuickAction from "@/features/dashboard/dashboard/components/QuickActionSection";
import UserStatsSection from "@/features/dashboard/dashboard/components/UserStatsSection";
import WelcomeCard from "@/features/dashboard/dashboard/components/WelcomeCard";
import { StatisticsResponse } from "@/features/dashboard/dashboard/types/statisticsResponse";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { usePage } from "@inertiajs/react";

export default function Page({ statistics }: { statistics: StatisticsResponse }) {
  const { auth: { user } } = usePage().props;

  return (
    <AuthenticatedLayout>
      <div className="space-y-6">

        {/* ── Welcome Card ── */}
        <WelcomeCard name={user.name} />

        {/* ── User Stats ── */}
        <UserStatsSection
          user={user}
          statistics={statistics}
        />

        {/* ── Account Card ── */}
        <AccountCard user={user} />

        {/* ── Quick Action ── */}
        <QuickAction />

      </div>
    </AuthenticatedLayout>
  )
}
