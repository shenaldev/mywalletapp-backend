import type { ColumnDef, RowData } from "@tanstack/react-table";
import { useTable } from "@tanstack/react-table";
import type { ReactElement } from "react";

import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from "@/components/ui/table";
import { isPaginatedResponse } from "@/lib/utils";
import type { PaginatedData } from "@/types";

import type { DataTableFeatures } from "./features";
import { features } from "./features";
import { DataTablePagination } from "./pagination";
import RowsPerPage from "./rows-per-page";
import DataTableSearchFilter from "./search-filters";

export interface DataTableProps<TData extends RowData> {
    columns: ColumnDef<DataTableFeatures, TData>[];
    data: PaginatedData<TData> | TData[];
    noFilter?: boolean;
    noPagination?: boolean;
    showPageSize?: boolean;
    action?: ReactElement;
    rowSelectDelete?: () => void;
}

export default function DataTable<TData extends RowData>({
    columns,
    data,
    action,
    noFilter = false,
    noPagination = false,
    showPageSize = true,
}: DataTableProps<TData>) {
    const isPaginated = isPaginatedResponse(data);
    const rows: TData[] = isPaginated ? data.data : data;

    const table = useTable({
        features,
        data: rows,
        columns,
    });

    return (
        <div>
            <div className="mb-2 flex items-center gap-2">
                {!noFilter && isPaginated && (
                    <DataTableSearchFilter currentPage={data.current_page} path={data.path} />
                )}

                {/* ACTION ELEMENT SLOT */}
                {action}
            </div>

            <div className="rounded-md border">
                <Table>
                    <TableHeader>
                        {table.getHeaderGroups().map((headerGroup) => (
                            <TableRow key={headerGroup.id}>
                                {headerGroup.headers.map((header) => {
                                    return (
                                        <TableHead key={header.id}>
                                            {header.isPlaceholder ? null : (
                                                <table.FlexRender header={header} />
                                            )}
                                        </TableHead>
                                    );
                                })}
                            </TableRow>
                        ))}
                    </TableHeader>

                    <TableBody>
                        {table.getRowModel().rows.length ? (
                            table.getRowModel().rows.map((row) => (
                                <TableRow key={row.id} data-state={row.getIsSelected() && "selected"}>
                                    {row.getVisibleCells().map((cell) => (
                                        <TableCell key={cell.id}>
                                            <table.FlexRender cell={cell} />
                                        </TableCell>
                                    ))}
                                </TableRow>
                            ))
                        ) : (
                            <TableRow>
                                <TableCell colSpan={columns.length} className="text-center">
                                    No results
                                </TableCell>
                            </TableRow>
                        )}
                    </TableBody>
                </Table>
            </div>

            {/* PAGINATION AND STATS */}
            <div className="mt-4 flex items-center justify-between">
                <div>
                    {showPageSize && isPaginated && (
                        <>
                            {data.total > 0 && (
                                <span className="text-muted-foreground text-sm">{`Showing ${data.from ?? 0} to ${data.to ?? 0} of ${data.total} rows`}</span>
                            )}
                        </>
                    )}
                </div>
                <div className="flex gap-4">
                    <div className="flex items-center gap-1 text-sm">
                        <p>Rows per page</p>
                        <RowsPerPage />
                    </div>
                    {!noPagination && isPaginated && (
                        <div>
                            <DataTablePagination links={data.links} />
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}
