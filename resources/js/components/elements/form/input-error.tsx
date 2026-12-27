import type { HTMLAttributes } from "react";

import { cn } from "@/lib/utils";

export default function InputError({
    message,
    className = "",
    ...props
}: HTMLAttributes<HTMLParagraphElement> & { message?: string }) {
    return message ? (
        <p {...props} className={cn("pt-1 text-xs text-red-500 dark:text-red-400", className)}>
            {message}
        </p>
    ) : null;
}
