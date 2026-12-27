export type User = {
    id: number;
    name: string;
    email: string;
    created_at: string;
    updated_at: string;
};

export type Category = {
    id: number;
    name: string;
    slug: string;
    icon: string | null;
    primary: boolean;
    sort_order: number;
    user_id: number | null;
    created_at: string;
    updated_at: string;
};
