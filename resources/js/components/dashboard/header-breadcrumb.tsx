import { Link } from "@inertiajs/react";
import React from "react";

import {
    Breadcrumb,
    BreadcrumbItem,
    BreadcrumbLink,
    BreadcrumbList,
    BreadcrumbPage,
    BreadcrumbSeparator,
} from "@/components/ui/breadcrumb";
import type { BreadcrumbItem as BreadcrumbItemType } from "@/types";

type Props = {
    breadcrumbItems: BreadcrumbItemType[];
};

export default function HeaderBreadcrumb({ breadcrumbItems }: Props) {
    return (
        <Breadcrumb>
            <BreadcrumbList>
                <BreadcrumbItem className="hidden md:block">
                    <BreadcrumbLink render={<Link href="/dashboard" />}>Dashboard</BreadcrumbLink>
                </BreadcrumbItem>
                {breadcrumbItems?.length > 0 && <BreadcrumbSeparator className="hidden md:block" />}
                {breadcrumbItems?.map((item, index) => (
                    <React.Fragment key={index}>
                        <BreadcrumbItem className="hidden md:block">
                            {item.href == null ? (
                                <BreadcrumbPage>{item.title}</BreadcrumbPage>
                            ) : (
                                <BreadcrumbLink render={<Link href={item.href} />}>
                                    {item.title}
                                </BreadcrumbLink>
                            )}
                        </BreadcrumbItem>
                        {breadcrumbItems.length > index + 1 && (
                            <BreadcrumbSeparator className="hidden md:block" />
                        )}
                    </React.Fragment>
                ))}
            </BreadcrumbList>
        </Breadcrumb>
    );
}
