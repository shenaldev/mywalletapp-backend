type FilterParam = { key: string; value: string | string[] };
type GetFilterParams = FilterParam[];
type FilterParams = { url: string; searchParams: { [k: string]: string } };
/**
 * Update or add query parameters to the current page URL and return the
 * updated pathname and search parameters as an object.
 *
 * Example:
 *   getFilterParams([{ key: 'page', value: '2' }])
 */
export function getFilterParams(params: GetFilterParams, noReset = false): FilterParams {
    const currentParams = new URLSearchParams(window.location.search);

    params.forEach((param) => {
        const { key, value } = param;

        currentParams.delete(key);
        if (isEmpty(value)) {
            currentParams.delete(key);
        } else if (Array.isArray(value)) {
            currentParams.append(key, value.join(","));
        } else {
            currentParams.set(key, value);
        }
    });

    // RESET THE PAGE ON FILTER CHANGE
    if (!noReset && currentParams.has("page")) {
        currentParams.set("page", "1");
    }

    return {
        url: window.location.pathname,
        searchParams: Object.fromEntries(currentParams),
    };
}

function isEmpty(value: FilterParam["value"]): boolean {
    return (
        value === "" || value === null || value === undefined || (Array.isArray(value) && value.length === 0)
    );
}
