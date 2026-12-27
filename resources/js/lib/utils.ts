import { PaginatedData } from "@/types";

export { cn } from "cn";
export * from "./get-filter-params";

export function isPaginatedResponse<T>(data: T[] | PaginatedData<T>): data is PaginatedData<T> {
    return data != null && typeof data === "object" && !Array.isArray(data);
}

/**
 * Check current page is the active page
 * @param component string
 * @param page string
 * @returns boolean
 */
export const isActive = (component: string, page: { component: string }): boolean => {
    if (component.endsWith("/*")) {
        const basePath = component.slice(0, -2); // Remove "/*"

        return page.component.startsWith(basePath);
    }

    // Exact match
    return component === page.component;
};

export const isActiveByUrl = (url: string, componentUrl: string): boolean => {
    return url === componentUrl;
};

/**
 * Format enum to displayable string
 * @param string enum value
 * @returns string
 */
export function formatEnum(string: string) {
    if (!string) return "";

    return string
        .toLowerCase()
        .split("_")
        .map((word: string, index: number) => {
            if (index === 0) {
                return word.charAt(0).toUpperCase() + word.slice(1);
            }

            return word;
        })
        .join(" ");
}
