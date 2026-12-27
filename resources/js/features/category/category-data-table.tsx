import type { ColumnDef } from "@tanstack/react-table";
import type { ReactElement } from "react";

import DataTable from "@/components/elements/data-table";
import { DeleteButton, EditButton } from "@/components/elements/data-table/action-buttons";
import type { DataTableFeatures } from "@/components/elements/data-table/features";
import { Badge } from "@/components/ui/badge";
import type { CategoryTableData, PaginatedData } from "@/types";

type Props = {
    categories: PaginatedData<CategoryTableData>;
    action?: ReactElement;
    onEdit: (category: CategoryTableData) => void;
    onDelete: (category: CategoryTableData) => void;
};

export default function CategoryDataTable({ categories, action, onEdit, onDelete }: Props) {
    const columns: ColumnDef<DataTableFeatures, CategoryTableData>[] = [
        { accessorKey: "name", header: "Name" },
        { accessorKey: "icon", header: "Icon", cell: ({ row }) => row.original.icon ?? "-" },
        {
            accessorKey: "primary",
            header: "Type",
            cell: ({ row }) => (
                <Badge variant={row.original.primary ? "default" : "secondary"}>
                    {row.original.primary ? "Primary" : "Custom"}
                </Badge>
            ),
        },
        { id: "owner", header: "Owner", cell: ({ row }) => row.original.user?.name ?? "-" },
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
