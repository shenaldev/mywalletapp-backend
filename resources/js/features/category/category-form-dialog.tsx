import { Form } from "@inertiajs/react";

import { store, update } from "@/actions/App/Http/Controllers/Dashboard/CategoriesController";
import { ActionDialog, DialogFooter } from "@/components/elements/dialogs";
import FormInput, { FromCheckbox } from "@/components/elements/form/form-inputs";
import InputError from "@/components/elements/form/input-error";
import { Button } from "@/components/ui/button";
import { FieldGroup } from "@/components/ui/field";
import { Spinner } from "@/components/ui/spinner";
import type { Category } from "@/types";

type Props = {
    open: boolean;
    category: Category | null;
    onClose: () => void;
};

export default function CategoryFormDialog({ open, category, onClose }: Props) {
    return (
        <ActionDialog
            title={category ? "Edit category" : "Create category"}
            open={open}
            onOpenChange={(isOpen) => !isOpen && onClose()}
        >
            <Form
                key={category?.id ?? "create"}
                {...(category ? update(category.id) : store())}
                options={{ preserveScroll: true }}
                onSuccess={onClose}
            >
                {({ processing, errors }) => (
                    <FieldGroup>
                        <FormInput
                            name="name"
                            label="Name"
                            maxLength={200}
                            defaultValue={category?.name}
                            error={errors.name}
                        />
                        <FormInput
                            name="icon"
                            label="Icon"
                            required={false}
                            maxLength={200}
                            defaultValue={category?.icon ?? ""}
                            error={errors.icon}
                        />
                        <div>
                            <FromCheckbox
                                id="primary"
                                name="primary"
                                label="Primary (available to all users)"
                                value="1"
                                uncheckedValue="0"
                                defaultChecked={category ? Boolean(category.primary) : true}
                            />
                            <InputError message={errors.primary} />
                        </div>
                        <DialogFooter>
                            <Button type="button" variant="outline" onClick={onClose}>
                                Cancel
                            </Button>
                            <Button type="submit" disabled={processing}>
                                {processing && <Spinner />}
                                {category ? "Save changes" : "Create"}
                            </Button>
                        </DialogFooter>
                    </FieldGroup>
                )}
            </Form>
        </ActionDialog>
    );
}
