import { ChevronLeftIcon, ChevronRightIcon } from "lucide-react";

import { Button } from "@/components/ui/button";
import {
    Pagination,
    PaginationContent,
    PaginationItem,
    PaginationLink,
    PaginationNext,
    PaginationPrevious,
} from "@/components/ui/pagination";
import type { PaginatedLink } from "@/types";

type PaginationProps = {
    links: PaginatedLink[];
};
export function DataTablePagination({ links }: PaginationProps) {
    const prevLink = links.find((link) => link.label.toLowerCase().includes("previous"));
    const nextLink = links.find((link) => link.label.toLowerCase().includes("next"));

    return (
        <Pagination>
            <PaginationContent>
                <PaginationItem>
                    {prevLink?.url == null ? (
                        <Button variant="secondary" disabled size="icon">
                            <ChevronLeftIcon data-icon="inline-start" />
                        </Button>
                    ) : (
                        <PaginationPrevious href={prevLink.url} text="" />
                    )}
                </PaginationItem>
                {links.map((link, index) => {
                    if (link.label.match(/previous|next/i)) {
                        return null; // Skip rendering "Previous" and "Next" links as they are handled separately
                    }

                    return (
                        <PaginationItem key={index}>
                            <PaginationLink href={link.url ?? "#"} isActive={link.active}>
                                {link.label}
                            </PaginationLink>
                        </PaginationItem>
                    );
                })}
                <PaginationItem>
                    {nextLink?.url == null ? (
                        <Button variant="secondary" disabled size="icon">
                            <ChevronRightIcon data-icon="inline-end" />
                        </Button>
                    ) : (
                        <PaginationNext href={nextLink.url} text="" />
                    )}
                </PaginationItem>
            </PaginationContent>
        </Pagination>
    );
}
