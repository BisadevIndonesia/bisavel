export interface RoleResponse {
    uuid: string,
    name: string,
    guard_name: string,
    users_count: number,
    permissions_count: number,
    created_at: string,
    updated_at: string
    permissions: PermissionResponse[]
}