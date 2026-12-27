import { router, usePage } from "@inertiajs/react";
import type { ColumnDef } from "@tanstack/react-table";
import type { ReactElement } from "react";
import { useState } from "react";

import { move } from "@/actions/App/Http/Controllers/Dashboard/CategoriesController";
import DataTable from "@/components/elements/data-table";
import { DeleteButton, EditButton, MoveButton } from "@/components/elements/data-table/action-buttons";
import type { DataTableFeatures } from "@/components/elements/data-table/features";
import type { CategoryTableData, PaginatedData } from "@/types";

type Props = {
    categories: PaginatedData<CategoryTableData>;
    action?: ReactElement;
    onEdit: (category: CategoryTableData) => void;
    onDelete: (category: CategoryTableData) => void;
};

export default function CategoryDataTable({ categories, action, onEdit, onDelete }: Props) {
    const { queryParams } = usePage<{ queryParams: { query?: string } }>().props;
    const [moving, setMoving] = useState(false);

    // SEARCH RESULTS HIDE THE NEIGHBOURS, SO MOVING IS ONLY POSSIBLE ON THE FULL LIST
    const moveDisabled = moving || Boolean(queryParams.query);

    function moveCategory(category: CategoryTableData, direction: "up" | "down") {
        router.patch(
            move(category.id),
            { direction },
            {
                preserveScroll: true,
                preserveState: true,
                onStart: () => setMoving(true),
                onFinish: () => setMoving(false),
            },
        );
    }

    const columns: ColumnDef<DataTableFeatures, CategoryTableData>[] = [
        {
            id: "order",
            header: "Order",
            cell: ({ row }) => {
                const position = categories.from + row.index;

                return (
                    <div className="flex gap-2">
                        <MoveButton
                            direction="up"
                            disabled={moveDisabled || position === 1}
                            onClick={() => moveCategory(row.original, "up")}
                        />
                        <MoveButton
                            direction="down"
                            disabled={moveDisabled || position === categories.total}
                            onClick={() => moveCategory(row.original, "down")}
                        />
                    </div>
                );
            },
        },
        { accessorKey: "name", header: "Name" },
        { accessorKey: "icon", header: "Icon", cell: ({ row }) => row.original.icon ?? "-" },
        {
            id: "actions",
            header: "Actions",
            cell: ({ row }) => (
                <div className="flex gap-2">
                    <EditButton onClick={() => onEdit(row.original)} />
                    <DeleteButton onClick={() => onDelete(row.original)} />
                </div>
            ),
        },
    ];

    return <DataTable columns={columns} data={categories} action={action} />;
}
