import { Category, User } from "./models";

/*
|--------------------------------------------------
| Laravel Types
|--------------------------------------------------
*/
export type PaginatedLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export type PaginatedData<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
    path: string;
    links: PaginatedLink[];
};

/*
|--------------------------------------------------
| CUSTOM TYPES
|--------------------------------------------------
*/
export type Auth = {
    user: User | null;
};

/*
|--------------------------------------------------
| RESPONSE TYPES
|--------------------------------------------------
*/
export type CategoryTableData = Category & {
    user: Pick<User, "id" | "name"> | null;
};
