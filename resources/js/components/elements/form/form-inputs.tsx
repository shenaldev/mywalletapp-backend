import type { Select as SelectPrimitive } from "@base-ui/react/select";
import type { ComponentProps, HTMLInputTypeAttribute, ReactNode } from "react";

import { Checkbox } from "@/components/ui/checkbox";
import { Field, FieldError, FieldLabel } from "@/components/ui/field";
import { Input } from "@/components/ui/input";
import { InputGroup } from "@/components/ui/input-group";
import { RadioGroupItem } from "@/components/ui/radio-group";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { Textarea } from "@/components/ui/textarea";

type FormInputProps = ComponentProps<"input"> & {
    label?: string;
    name: string;
    type?: HTMLInputTypeAttribute;
    required?: boolean;
    error?: string;
};

export default function FormInput({
    label,
    name,
    type = "text",
    required = true,
    error,
    ...props
}: FormInputProps) {
    return (
        <Field data-invalid={!!error}>
            {label && (
                <FieldLabel htmlFor={name}>
                    {label} {required && <span className="text-destructive">*</span>}
                </FieldLabel>
            )}
            <Input
                type={type}
                id={name}
                name={name}
                required={required}
                {...props}
                aria-invalid={error ? true : false}
            />
            {error && <FieldError errors={[{ message: error }]} />}
        </Field>
    );
}

type FormSelectProps = Omit<SelectPrimitive.Root.Props<string>, "items"> & {
    items: Array<{ value: string | number; name: string }>;
    label: string;
    placeholder?: string;
    error?: string;
    className?: string;
    required?: boolean;
};

export function FormSelect({
    items,
    label,
    placeholder,
    error,
    className,
    required = true,
    defaultValue,
    ...props
}: FormSelectProps) {
    // Base UI needs these to show the selected item's name instead of its raw value
    const options = items.map((item) => ({ value: String(item.value), label: item.name }));

    return (
        <Field data-invalid={!!error}>
            <FieldLabel htmlFor={props.name}>
                {label}
                {required && <span className="text-destructive">*</span>}
            </FieldLabel>
            <Select {...props} items={options} defaultValue={defaultValue} required={required}>
                <SelectTrigger id={props.name} className={className} aria-invalid={!!error}>
                    <SelectValue placeholder={placeholder} />
                </SelectTrigger>
                <SelectContent>
                    {options.map((option) => (
                        <SelectItem value={option.value} key={option.value}>
                            {option.label}
                        </SelectItem>
                    ))}
                </SelectContent>
            </Select>
            {error && <FieldError errors={[{ message: error }]} />}
        </Field>
    );
}

type CheckProps = React.ComponentProps<typeof Checkbox> & {
    label: string;
    name: string;
    id: string;
    children?: ReactNode;
};

export function FromCheckbox({ label, id, name, children, ...props }: CheckProps) {
    return (
        <Field orientation="horizontal" className="max-w-max">
            <Checkbox id={id} name={name} {...props} />
            <FieldLabel htmlFor={id} className="font-normal">
                {label}
            </FieldLabel>
            {children}
        </Field>
    );
}

type RadioProps = Omit<React.ComponentProps<typeof RadioGroupItem>, "value"> & {
    label: string;
    value: string;
    orientation?: "vertical" | "horizontal" | "responsive" | null | undefined;
};

export function FormRadio({ label, value, orientation = "horizontal", ...props }: RadioProps) {
    return (
        <Field orientation={orientation}>
            <RadioGroupItem {...props} value={value} id={value} />
            <FieldLabel htmlFor={value} className="font-normal">
                {label}
            </FieldLabel>
        </Field>
    );
}

type InputFieldGroupProps = {
    label: string;
    error: string;
    children: ReactNode;
};

export function InputFieldGroup({ label, error, children }: InputFieldGroupProps) {
    return (
        <Field data-invalid={!!error}>
            {label && <FieldLabel htmlFor="phone">{label}</FieldLabel>}
            <InputGroup className="h-10 rounded-full">{children}</InputGroup>
            {error && <FieldError errors={[{ message: error }]} />}
        </Field>
    );
}

type FormTextAreaProps = React.ComponentProps<"textarea"> & {
    label: string;
    name: string;
    error?: string;
    required?: boolean;
};

export function FormTextArea({ label, name, error, required = true, ...props }: FormTextAreaProps) {
    return (
        <Field data-invalid={!!error}>
            <FieldLabel htmlFor={name}>{label}</FieldLabel>
            <Textarea
                id={name}
                name={name}
                required={required}
                {...props}
                aria-invalid={error ? true : false}
            />
            {error && <FieldError errors={[{ message: error }]} />}
        </Field>
    );
}
