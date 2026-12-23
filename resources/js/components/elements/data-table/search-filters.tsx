import { router, usePage } from "@inertiajs/react";
import { XCircle } from "lucide-react";
import { useState } from "react";
import { useDebouncedCallback } from "use-debounce";

import { InputGroup, InputGroupAddon, InputGroupButton, InputGroupInput } from "@/components/ui/input-group";

type Props = {
    currentPage: number;
    path: string;
    placeholder?: string;
};

export default function DataTableSearchFilter({ currentPage, path, placeholder }: Props) {
    const { queryParams } = usePage<{ queryParams: { query?: string } }>().props;
    const [query, setQuery] = useState(queryParams.query ?? "");

    const handleQuery = useDebouncedCallback((value) => {
        router.get(
            "",
            {
                page: currentPage,
                query: value,
            },
            { preserveState: true, replace: true },
        );
    }, 300);

    return (
        <InputGroup className="max-w-sm">
            <InputGroupInput
                placeholder={`${placeholder ? placeholder : "Search"}`}
                value={query}
                onChange={(e) => {
                    const value = e.target.value;
                    setQuery(value);
                    handleQuery(value);
                }}
            />
            <InputGroupAddon align="inline-end">
                <InputGroupButton title="Reset" aria-label="reset" onClick={() => router.visit(path)}>
                    <XCircle />
                </InputGroupButton>
            </InputGroupAddon>
        </InputGroup>
    );
}
