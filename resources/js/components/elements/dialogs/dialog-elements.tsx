import type { ReactNode } from "react";

import { cn } from "@/lib/utils";

type DialogScrollContentProps = {
    children: ReactNode;
    className?: string;
};

export function DialogScrollContent({ children, className }: DialogScrollContentProps) {
    return (
        <div className={cn("no-scrollbar -mx-4 max-h-[60vh] overflow-y-auto px-4 pb-4", className)}>
            {children}
        </div>
    );
}
