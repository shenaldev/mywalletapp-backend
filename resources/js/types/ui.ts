import type { InertiaLinkProps } from "@inertiajs/react";

export type BreadcrumbItem = {
    title: string;
    href: InertiaLinkProps["href"] | null;
};

export type SidebarNavItems = Array<{
    title: string;
    url: string;
    icon?: React.ElementType;
    isActive: boolean;
    hasPermissions: boolean;
    items?: Array<{
        title: string;
        url: string;
        isActive: boolean;
        hasPermissions: boolean;
    }>;
}>;

export type SelectItems = Array<{ value: string; name: string }>;
export type ComboboxItems = Array<{ label: string; value: string }>;
