import { RoleResponse } from "@/features/dashboard/manage-role/types/RoleResponse";
import Header from "@/features/dashboard/manage-user/components/Header";
import UserManagementTable from "@/features/dashboard/manage-user/components/UserManagementTable";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { PaginatedResponse } from "@/types/paginated-response";
import { SearchFilterResponse } from "@/types/search-filter-response";
import { UserResponse } from "@/types/user-response";

export default function ManageUser({ users, roles, filters }: { users: PaginatedResponse<UserResponse>, roles: PaginatedResponse<RoleResponse>, filters: SearchFilterResponse }) {
    return (
        <AuthenticatedLayout>
            <div className="space-y-6">
                {/* ── Header ── */}
                <Header roles={roles} />

                {/* ── Manage User ── */}
                <UserManagementTable users={users} roles={roles} filters={filters} />
            </div>
        </AuthenticatedLayout>
    )
}
