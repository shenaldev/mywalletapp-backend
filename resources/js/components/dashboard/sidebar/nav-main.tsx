import { Link } from "@inertiajs/react";
import { ChevronRight } from "lucide-react";

import { Collapsible, CollapsibleContent, CollapsibleTrigger } from "@/components/ui/collapsible";
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarMenuSub,
    SidebarMenuSubButton,
    SidebarMenuSubItem,
} from "@/components/ui/sidebar";
import type { SidebarNavItems } from "@/types";

type Props = {
    items: SidebarNavItems;
};

export function NavMain({ items }: Props) {
    return (
        <SidebarGroup>
            <SidebarGroupLabel>App Features</SidebarGroupLabel>
            <SidebarMenu>
                {items.map((item) => {
                    const isSingle = !item.items || item.items.length === 0;
                    if (!item.hasPermissions) return null; // RETURN IF NO PERMISSIONS

                    if (isSingle) {
                        return (
                            <SidebarMenuItem key={item.title}>
                                <SidebarMenuButton
                                    render={<Link href={item.url} />}
                                    tooltip={item.title}
                                    isActive={item.isActive}
                                >
                                    {item.icon && <item.icon />}
                                    <span>{item.title}</span>
                                </SidebarMenuButton>
                            </SidebarMenuItem>
                        );
                    }

                    return (
                        <Collapsible
                            key={item.title}
                            render={<SidebarMenuItem />}
                            defaultOpen={item.isActive}
                            className="group/collapsible"
                        >
                            <CollapsibleTrigger
                                render={<SidebarMenuButton tooltip={item.title} isActive={item.isActive} />}
                            >
                                {item.icon && <item.icon />}
                                <span>{item.title}</span>
                                <ChevronRight className="ml-auto transition-transform duration-200 group-data-open/collapsible:rotate-90" />
                            </CollapsibleTrigger>
                            <CollapsibleContent>
                                <SidebarMenuSub>
                                    {item.items?.map((subItem) => {
                                        if (!subItem.hasPermissions) return null; // RETURN IF NO PERMISSIONS

                                        return (
                                            <SidebarMenuSubItem key={subItem.title}>
                                                <SidebarMenuSubButton
                                                    render={<Link href={subItem.url} />}
                                                    isActive={subItem.isActive}
                                                >
                                                    <span>{subItem.title}</span>
                                                </SidebarMenuSubButton>
                                            </SidebarMenuSubItem>
                                        );
                                    })}
                                </SidebarMenuSub>
                            </CollapsibleContent>
                        </Collapsible>
                    );
                })}
            </SidebarMenu>
        </SidebarGroup>
    );
}
