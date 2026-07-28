import TableSkeleton from "@/components/table-skeleton";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from "@/components/ui/table";
import { PaginatedResponse } from "@/types/paginated-response";
import { SearchFilterResponse } from "@/types/search-filter-response";
import { router } from "@inertiajs/react";
import { Search } from "lucide-react";
import { FormEvent, useState } from "react";
import { RoleResponse } from "../types/RoleResponse";
import DeleteRoleDialog from "./DeleteRoleDialog";
import EditRoleDialog from "./EditRoleDialog";
import SyncPermissionDialog from "./SyncPermissionDialog";
import { Pagination } from "@/components/pagination";

export default function RoleManagementTable({ pagination, filters, permissions }: {
    pagination: PaginatedResponse<RoleResponse>,
    filters: SearchFilterResponse,
    permissions: PaginatedResponse<PermissionResponse>
}) {
    const { data: permissionData } = permissions;
    const { data: roles } = pagination;
    const [query, setQuery] = useState(filters.query ?? "");

    const onPageChange = (page: number) => {
        router.get('manage-role', {
            page,
            query,
        },
            {
                preserveState: true,
            })
    }

    const handleSearch = (e: FormEvent<HTMLFormElement>) => {
        e.preventDefault();

        router.get('manage-role', {
            query,
            page: 1,
        },
            {
                preserveState: true
            })
    }

    return (
        pagination ?
            <Card>
                <CardHeader>
                    <div className="flex items-center justify-between">
                        <CardTitle>All Roles</CardTitle>
                        <div className="flex items-center gap-2">
                            <form onSubmit={(e) => handleSearch(e)} className="relative space-x-2">
                                <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                <Input
                                    placeholder="Search roles..."
                                    value={query}
                                    onChange={(e) => setQuery(e.target.value)}
                                    className="pl-9 w-64"
                                />
                                <Button type="submit" className="cursor-pointer">
                                    Search
                                </Button>
                            </form>
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Role</TableHead>
                                <TableHead className="text-center">Users</TableHead>
                                <TableHead className="text-center">Permissions</TableHead>
                                <TableHead className="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {roles.length === 0 ? (
                                <TableRow>
                                    <TableCell
                                        colSpan={4}
                                        className="py-8 text-center text-muted-foreground"
                                    >
                                        No roles found
                                    </TableCell>
                                </TableRow>
                            ) : (
                                roles.map((role) => (
                                    <TableRow key={role.uuid}>
                                        <TableCell>
                                            <div className="font-medium">
                                                {role.name}
                                            </div>
                                        </TableCell>

                                        <TableCell className="text-center">
                                            <Badge variant="secondary">
                                                {role.users_count}
                                            </Badge>
                                        </TableCell>

                                        <TableCell className="text-center">
                                            <Badge variant="outline">
                                                {role.permissions_count}
                                            </Badge>
                                        </TableCell>

                                        <TableCell>
                                            <div className="flex justify-end gap-2">
                                                <SyncPermissionDialog
                                                    role={role}
                                                    permissions={permissionData}
                                                />
                                                <EditRoleDialog
                                                    role={role}
                                                />

                                                <DeleteRoleDialog
                                                    role={role}
                                                />
                                            </div>
                                        </TableCell>
                                    </TableRow>
                                ))
                            )}
                        </TableBody>
                    </Table>
                    {pagination &&
                        <Pagination<RoleResponse>
                            data={pagination?.data}
                            handlePageChange={(page: number) => { onPageChange(page) }}
                            meta={{
                                currentPage: pagination.current_page,
                                lastPage: pagination.last_page,
                                perPage: pagination.per_page,
                                total: pagination.total
                            }} />
                    }
                </CardContent>
            </Card> :
            <TableSkeleton />
    )
}