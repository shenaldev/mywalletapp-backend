import { Form } from "@inertiajs/react";

import { store } from "@/actions/App/Http/Controllers/Dashboard/CategoriesController";
import { ActionDialog } from "@/components/elements/dialogs";

import CategoryFormFields from "./category-form-fields";

type Props = {
    open: boolean;
    onClose: () => void;
};

export default function CreateCategoryForm({ open, onClose }: Props) {
    return (
        <ActionDialog title="Create category" open={open} onOpenChange={(isOpen) => !isOpen && onClose()}>
            <Form action={store()} options={{ preserveScroll: true }} onSuccess={onClose}>
                {({ processing, errors }) => (
                    <CategoryFormFields
                        errors={errors}
                        processing={processing}
                        submitLabel="Create"
                        onCancel={onClose}
                    />
                )}
            </Form>
        </ActionDialog>
    );
}
