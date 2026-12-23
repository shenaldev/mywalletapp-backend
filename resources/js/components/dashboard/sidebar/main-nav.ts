import type { Page } from "@inertiajs/core";
import { LayoutDashboard } from "lucide-react";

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
];
