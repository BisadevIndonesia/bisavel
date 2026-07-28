import TableSkeleton from "@/components/table-skeleton";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from "@/components/ui/table";
import { PaginatedResponse } from "@/types/paginated-response";
import { SearchFilterResponse } from "@/types/search-filter-response";
import { UserResponse } from "@/types/user-response";
import { formatDate } from "@/utils/format-date.util";
import { router } from "@inertiajs/react";
import { Search } from "lucide-react";
import { FormEvent, useState } from "react";
import { RoleResponse } from "../../manage-role/types/RoleResponse";
import DeleteUserDialog from "./DeleteUserDialog";
import EditUserDialog from "./EditUserDialog";
import { Pagination } from "@/components/pagination";

export default function UserManagementTable({ users, roles, filters }: {
    users: PaginatedResponse<UserResponse>,
    roles: PaginatedResponse<RoleResponse>,
    filters: SearchFilterResponse,
}) {
    const { data: usersData } = users;
    const [query, setQuery] = useState(filters.query ?? "");
    const [role, setRole] = useState(filters.role ?? "");

    const onPageChange = (page: number) => {
        router.get('manage-user', {
            page,
            query,
        },
            {
                preserveState: true,
            })
    }

    const handleSearch = (e: FormEvent<HTMLFormElement>) => {
        e.preventDefault();

        router.get('manage-user', {
            query,
            role,
            page: 1,
        },
            {
                preserveState: true
            })
    }

    return (
        users ?
            <Card>
                <CardHeader>
                    <div className="flex items-center justify-between">
                        <CardTitle>All Roles</CardTitle>
                        <div className="flex items-center gap-2">
                            <form onSubmit={(e) => handleSearch(e)} className="relative flex space-x-2">
                                <div className="relative">
                                    <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                    <Input
                                        placeholder="Search users..."
                                        value={query}
                                        onChange={(e) => setQuery(e.target.value)}
                                        className="pl-9 w-64 py-4"
                                    />
                                </div>
                                <Select
                                    value={role}
                                    onValueChange={setRole}
                                >
                                    <SelectTrigger className="w-48 p-4 cursor-pointer">
                                        <SelectValue placeholder="Role" />
                                    </SelectTrigger>

                                    <SelectContent>
                                        <SelectItem value="all">
                                            All Roles
                                        </SelectItem>

                                        {roles.data.map((role) => (
                                            <SelectItem
                                                className="p-1 cursor-pointer"
                                                key={role.uuid}
                                                value={role.uuid.toString()}
                                            >
                                                {role.name}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                                <Button type="submit" className="cursor-pointer p-4">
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
                                <TableHead>Name</TableHead>
                                <TableHead>Email</TableHead>
                                <TableHead>Role</TableHead>
                                <TableHead>Created</TableHead>
                                <TableHead className="text-right">
                                    Actions
                                </TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {usersData.length === 0 ? (
                                <TableRow>
                                    <TableCell
                                        colSpan={5}
                                        className="py-8 text-center text-muted-foreground"
                                    >
                                        No users found
                                    </TableCell>
                                </TableRow>
                            ) : (
                                usersData.map((user) => (
                                    <TableRow key={user.id}>
                                        <TableCell>
                                            <div className="font-medium">
                                                {user.name}
                                            </div>
                                        </TableCell>

                                        <TableCell>
                                            {user.email}
                                        </TableCell>

                                        <TableCell>
                                            <div className="flex flex-wrap gap-1">
                                                {user.roles.map((role) => (
                                                    <Badge
                                                        key={role.uuid}
                                                        variant="secondary"
                                                    >
                                                        {role.name}
                                                    </Badge>
                                                ))}
                                            </div>
                                        </TableCell>

                                        <TableCell>
                                            {formatDate({
                                                value: user.created_at,
                                            })}
                                        </TableCell>

                                        <TableCell>
                                            <div className="flex justify-end gap-2">
                                                <EditUserDialog
                                                    user={user}
                                                    roles={roles}
                                                />

                                                <DeleteUserDialog
                                                    user={user}
                                                />
                                            </div>
                                        </TableCell>
                                    </TableRow>
                                ))
                            )}
                        </TableBody>
                    </Table>
                    {users &&
                        <Pagination<UserResponse>
                            data={users?.data}
                            handlePageChange={(page: number) => { onPageChange(page) }}
                            meta={{
                                currentPage: users.current_page,
                                lastPage: users.last_page,
                                perPage: users.per_page,
                                total: users.total
                            }} />
                    }
                </CardContent>
            </Card> :
            <TableSkeleton />
    )
}