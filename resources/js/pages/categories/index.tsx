import { router } from "@inertiajs/react";
import { useState } from "react";

import { destroy } from "@/actions/App/Http/Controllers/Dashboard/CategoriesController";
import DeleteConfirmDialog from "@/components/elements/dialogs/delete-confirmation-dialog";
import { Button } from "@/components/ui/button";
import CategoryDataTable from "@/features/category/category-data-table";
import CategoryFormDialog from "@/features/category/category-form-dialog";
import AppLayout from "@/layouts/dashboard/app_layout";
import type { CategoryTableData, PaginatedData } from "@/types";

type Props = {
    categories: PaginatedData<CategoryTableData>;
};

export default function CategoriesPage({ categories }: Props) {
    const [formOpen, setFormOpen] = useState(false);
    const [editing, setEditing] = useState<CategoryTableData | null>(null);
    const [deleting, setDeleting] = useState<CategoryTableData | null>(null);

    function openForm(category: CategoryTableData | null) {
        setEditing(category);
        setFormOpen(true);
    }

    function confirmDelete() {
        if (!deleting) return;

        router.delete(destroy(deleting.id), {
            preserveScroll: true,
            onFinish: () => setDeleting(null),
        });
    }

    return (
        <AppLayout title="Categories" breadcrumb={[{ title: "Categories", href: null }]}>
            <CategoryDataTable
                categories={categories}
                onEdit={openForm}
                onDelete={setDeleting}
                action={
                    <Button className="ml-auto" onClick={() => openForm(null)}>
                        Create category
                    </Button>
                }
            />

            <CategoryFormDialog open={formOpen} category={editing} onClose={() => setFormOpen(false)} />

            <DeleteConfirmDialog
                open={deleting !== null}
                title={`Delete ${deleting?.name ?? "category"}?`}
                onConfirm={confirmDelete}
                onClose={() => setDeleting(null)}
            />
        </AppLayout>
    );
}
