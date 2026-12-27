import { router } from "@inertiajs/react";
import { useState } from "react";

import { destroy } from "@/actions/App/Http/Controllers/Dashboard/CategoriesController";
import DeleteConfirmDialog from "@/components/elements/dialogs/delete-confirmation-dialog";
import { Button } from "@/components/ui/button";
import CategoryDataTable from "@/features/category/category-data-table";
import CreateCategoryForm from "@/features/category/create-category-form";
import UpdateCategoryForm from "@/features/category/update-category-form";
import AppLayout from "@/layouts/dashboard/app_layout";
import type { CategoryTableData, PaginatedData } from "@/types";

type Props = {
    categories: PaginatedData<CategoryTableData>;
};

export default function CategoriesPage({ categories }: Props) {
    const [createOpen, setCreateOpen] = useState(false);
    const [editOpen, setEditOpen] = useState(false);
    const [editing, setEditing] = useState<CategoryTableData | null>(null);
    const [deleting, setDeleting] = useState<CategoryTableData | null>(null);

    function openEdit(category: CategoryTableData) {
        setEditing(category);
        setEditOpen(true);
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
                onEdit={openEdit}
                onDelete={setDeleting}
                action={
                    <Button className="ml-auto" onClick={() => setCreateOpen(true)}>
                        Create category
                    </Button>
                }
            />

            <CreateCategoryForm open={createOpen} onClose={() => setCreateOpen(false)} />

            {editing && (
                <UpdateCategoryForm open={editOpen} category={editing} onClose={() => setEditOpen(false)} />
            )}

            <DeleteConfirmDialog
                open={deleting !== null}
                title={`Delete ${deleting?.name ?? "category"}?`}
                onConfirm={confirmDelete}
                onClose={() => setDeleting(null)}
            />
        </AppLayout>
    );
}
