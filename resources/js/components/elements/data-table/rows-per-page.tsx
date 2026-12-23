import { router, usePage } from "@inertiajs/react";

import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { getFilterParams } from "@/lib/utils";

export default function RowsPerPage() {
    const { queryParams } = usePage<{ queryParams: { page_size?: string } }>().props;

    function handlePageSizeChange(val: string | null) {
        if (val === null) return;

        const { url, searchParams } = getFilterParams([{ key: "page_size", value: val }]);
        router.get(url, searchParams, {
            preserveState: true,
            preserveScroll: true,
        });
    }

    return (
        <Select onValueChange={handlePageSizeChange} defaultValue={queryParams.page_size ?? "15"}>
            <SelectTrigger className="w-16.25">
                <SelectValue placeholder="Rows" />
            </SelectTrigger>
            <SelectContent>
                <SelectItem value="15">15</SelectItem>
                <SelectItem value="30">30</SelectItem>
                <SelectItem value="50">50</SelectItem>
                <SelectItem value="100">100</SelectItem>
            </SelectContent>
        </Select>
    );
}
