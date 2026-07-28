import { RoleResponse } from "@/features/dashboard/manage-role/types/RoleResponse";

export interface UserResponse {
    id: string;
    name: string;
    email: string;
    email_verified_at?: string;
    status: string;
    roles: RoleResponse[],
    created_at: string;
    avatar_url?: string;
    role: string
}