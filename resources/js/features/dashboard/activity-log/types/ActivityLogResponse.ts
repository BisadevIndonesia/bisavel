export interface ActivityLogUser {
    id: string;
    name: string;
}

export interface ActivityLogResponse {
    id: string;
    user?: ActivityLogUser | null;
    module: string;
    action: string;
    model?: string | null;
    record_id?: string | null;
    description: string;
    ip_address?: string | null;
    method: string;
    url: string;
    created_at: string;
}

export interface ActivityLogDetailResponse extends ActivityLogResponse {
    before?: Record<string, unknown> | null;
    after?: Record<string, unknown> | null;
    properties?: Record<string, unknown> | null;
    user_agent?: string | null;
    route?: string | null;
}
