import { router } from "@inertiajs/core";
import { usePage } from "@inertiajs/react";
import { Check } from "lucide-react";
import type { ReactElement } from "react";
import { useState } from "react";
import { useDebouncedCallback } from "use-debounce";

import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Popover, PopoverContent, PopoverTrigger } from "@/components/ui/popover";
import { Separator } from "@/components/ui/separator";
import { cn, formatEnum, getFilterParams } from "@/lib/utils";
import type { SelectItems } from "@/types";

type TableFilterProps = {
    label: string;
    items: SelectItems;
    filterKey: string;
    className?: string;
    width: string;
};

export function TableFilter({ label, items, filterKey, className, width }: TableFilterProps) {
    const { queryParams } = usePage<{ queryParams: { [filterKey]?: string } }>().props;
    const [open, setOpen] = useState(false);
    const [selected, setSelected] = useState<string[]>(queryParams[filterKey]?.split(",") ?? []);

    const setParams = useDebouncedCallback(() => {
        const { url, searchParams } = getFilterParams([{ key: filterKey, value: selected }]);
        router.get(url, searchParams, { preserveState: true, preserveScroll: true });
    }, 350);

    function toggleOption(value: string) {
        setSelected((prev) => (prev.includes(value) ? prev.filter((i) => i !== value) : [...prev, value]));
        setParams();
    }

    function reset() {
        setSelected([]);
        setParams();
    }

    function getSelectedBadges(): ReactElement[] {
        if (selected.length < 3) {
            return selected.map((item) => (
                <Badge variant="secondary" key={item}>
                    {formatEnum(item)}
                </Badge>
            ));
        }

        return [
            <Badge variant="secondary" key="count">
                {selected.length} selected
            </Badge>,
        ];
    }

    return (
        <div className={cn("flex items-center gap-2", className)}>
            <Popover open={open} onOpenChange={setOpen}>
                <PopoverTrigger render={<Button variant="outline" />}>
                    {label}
                    {selected.length > 0 && (
                        <>
                            <Separator orientation="vertical" />
                            {getSelectedBadges()}
                        </>
                    )}
                </PopoverTrigger>

                <PopoverContent className={cn("p-1", width)} align="start">
                    <div className="max-h-72 overflow-y-auto py-1">
                        {items.map((items) => {
                            const isChecked = selected.includes(items.value);
                            return (
                                <Button
                                    key={items.value}
                                    onClick={() => toggleOption(items.value)}
                                    variant="ghost"
                                    className="flex w-full justify-start gap-2 font-normal"
                                >
                                    <div
                                        className={`flex size-4 items-center justify-center rounded border ${isChecked ? "bg-primary" : ""}`}
                                    >
                                        {isChecked && <Check className="text-primary-foreground size-3.5" />}
                                    </div>
                                    <span>{items.name}</span>
                                </Button>
                            );
                        })}
                        {selected.length > 0 && (
                            <>
                                <Separator className="mt-1" />
                                <Button
                                    variant="ghost"
                                    className="w-full justify-start font-normal"
                                    onClick={reset}
                                >
                                    Clear filters
                                </Button>
                            </>
                        )}
                    </div>
                </PopoverContent>
            </Popover>
        </div>
    );
}
