import { useCallback } from "react";

/** Get a function that turns a full name into its first and last initials. */
export function useInitials() {
    return useCallback((fullName: string): string => {
        const names = fullName.trim().split(/\s+/);
        const first = names[0].charAt(0);
        const last = names.length > 1 ? names[names.length - 1].charAt(0) : "";

        return `${first}${last}`.toUpperCase();
    }, []);
}
