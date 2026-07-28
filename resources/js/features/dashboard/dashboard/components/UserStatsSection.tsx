import { UserResponse } from "@/types/user-response";
import { toTitleCase } from "@/utils/to-title-case";
import { StatisticsResponse } from "../types/statisticsResponse";
import StatsCard from "./StatsCard";

export default function UserStatsSection({ statistics, user }: { statistics: StatisticsResponse, user: UserResponse }) {
    return (
        <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <StatsCard
                title="Total Users"
                value={statistics.total_users}
            />

            <StatsCard
                title="Total Roles"
                value={statistics.total_roles}
            />

            <StatsCard
                title="My Role"
                value={user.role}
            />

            <StatsCard
                title="Status"
                value={toTitleCase(user.status)}
            />
        </div>
    )
}