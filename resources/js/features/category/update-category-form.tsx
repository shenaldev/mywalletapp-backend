import { Form } from "@inertiajs/react";

import { update } from "@/actions/App/Http/Controllers/Dashboard/CategoriesController";
import { ActionDialog } from "@/components/elements/dialogs";
import type { Category } from "@/types";

import CategoryFormFields from "./category-form-fields";

type Props = {
    open: boolean;
    category: Category;
    onClose: () => void;
};

export default function UpdateCategoryForm({ open, category, onClose }: Props) {
    return (
        <ActionDialog title="Edit category" open={open} onOpenChange={(isOpen) => !isOpen && onClose()}>
            <Form
                key={category.id}
                action={update(category.id)}
                options={{ preserveScroll: true }}
                onSuccess={onClose}
            >
                {({ processing, errors }) => (
                    <CategoryFormFields
                        category={category}
                        errors={errors}
                        processing={processing}
                        submitLabel="Save changes"
                        onCancel={onClose}
                    />
                )}
            </Form>
        </ActionDialog>
    );
}
