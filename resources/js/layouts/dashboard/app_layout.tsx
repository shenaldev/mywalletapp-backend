import { Head, usePage } from "@inertiajs/react";

import HeaderBreadcrumb from "@/components/dashboard/header-breadcrumb";
import { AppSidebar } from "@/components/dashboard/sidebar/app-sidebar";
import ThemeToggle from "@/components/elements/theme-toggle";
import { Separator } from "@/components/ui/separator";
import { SidebarInset, SidebarProvider, SidebarTrigger } from "@/components/ui/sidebar";
import useFlashMessage from "@/hooks/use-flash-message";
import type { BreadcrumbItem } from "@/types";

type Props = {
    title: string;
    children: React.ReactNode;
    breadcrumb?: BreadcrumbItem[];
};

export default function AppLayout({ title, children, breadcrumb }: Props) {
    const { name } = usePage().props;
    useFlashMessage();

    return (
        <>
            <Head title={`${name} ${title}`} />
            <SidebarProvider>
                <AppSidebar />
                <SidebarInset>
                    <header className="bg-sidebar grid h-12 w-full shrink-0 items-center gap-2 border-b transition-[width,height] ease-linear">
                        <div className="flex items-center justify-between gap-2 px-4">
                            <div className="flex items-center gap-2">
                                <SidebarTrigger className="-ml-1" />
                                <Separator orientation="vertical" className="mr-2 h-4" />
                                {breadcrumb && <HeaderBreadcrumb breadcrumbItems={breadcrumb} />}
                            </div>
                            <ThemeToggle />
                        </div>
                    </header>
                    <div className="flex flex-1 flex-col gap-4 p-4 lg:px-6">{children}</div>
                </SidebarInset>
            </SidebarProvider>
        </>
    );
}
