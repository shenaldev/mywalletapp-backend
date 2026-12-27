import type { Page } from "@inertiajs/core";
import { LayoutDashboard, Tags } from "lucide-react";

import { isActive } from "@/lib/utils";
import type { SidebarNavItems } from "@/types";

export const navMain = (page: Page): SidebarNavItems => [
    {
        title: "Dashboard",
        url: "/dashboard",
        icon: LayoutDashboard,
        isActive: isActive("dashboard", page),
        hasPermissions: true,
    },
    {
        title: "Categories",
        url: "/dashboard/categories",
        icon: Tags,
        isActive: isActive("categories/*", page),
        hasPermissions: true,
    },
];
