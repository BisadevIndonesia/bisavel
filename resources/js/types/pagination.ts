import { PaginationMeta } from "./pagination-meta";

export interface Pagination<T> {
    meta: PaginationMeta;
    data: T[];
    handlePageChange: (page: number) => void;
}
