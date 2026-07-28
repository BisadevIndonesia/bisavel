import Header from "@/features/dashboard/manage-role/components/Header";
import RoleManagementTable from "@/features/dashboard/manage-role/components/RoleManagementTable";
import { RoleResponse } from "@/features/dashboard/manage-role/types/RoleResponse";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { PaginatedResponse } from "@/types/paginated-response";
import { SearchFilterResponse } from "@/types/search-filter-response";

export default function Page({ pagination, filters, permissions }: { pagination: PaginatedResponse<RoleResponse>, filters: SearchFilterResponse, permissions: PaginatedResponse<PermissionResponse> }) {
    return (
        <AuthenticatedLayout>
            <div className="space-y-6">
                {/* ── Header ── */}
                <Header />

                {/* ── Role Management Table ── */}
                <RoleManagementTable permissions={permissions} filters={filters} pagination={pagination} />
            </div>
        </AuthenticatedLayout>
    )
}
