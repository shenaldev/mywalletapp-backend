import { DialogFooter } from "@/components/elements/dialogs";
import FormInput from "@/components/elements/form/form-inputs";
import { Button } from "@/components/ui/button";
import { FieldGroup } from "@/components/ui/field";
import { Spinner } from "@/components/ui/spinner";
import type { Category } from "@/types";

type Props = {
    category?: Category;
    errors: Partial<Record<string, string>>;
    processing: boolean;
    submitLabel: string;
    onCancel: () => void;
};

export default function CategoryFormFields({ category, errors, processing, submitLabel, onCancel }: Props) {
    return (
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
            <DialogFooter>
                <Button type="button" variant="outline" onClick={onCancel}>
                    Cancel
                </Button>
                <Button type="submit" disabled={processing}>
                    {processing && <Spinner />}
                    {submitLabel}
                </Button>
            </DialogFooter>
        </FieldGroup>
    );
}
