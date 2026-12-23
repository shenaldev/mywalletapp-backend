import {
    columnVisibilityFeature,
    coreRowModelsFeature,
    createCoreRowModel,
    createSortedRowModel,
    rowSelectionFeature,
    rowSortingFeature,
    tableFeatures,
} from "@tanstack/react-table";

export const features = tableFeatures({
    rowSelectionFeature,
    columnVisibilityFeature,
    rowSortingFeature,
    sortedRowModel: createSortedRowModel(),
    coreRowModelsFeature,
    coreRowModel: createCoreRowModel(),
});

export type DataTableFeatures = typeof features;
