import { Eye, EyeOff } from "lucide-react";
import { useState } from "react";

import { Field, FieldError, FieldLabel } from "@/components/ui/field";
import { InputGroup, InputGroupAddon, InputGroupButton, InputGroupInput } from "@/components/ui/input-group";

type Props = React.InputHTMLAttributes<HTMLInputElement> & {
    label?: string;
    className?: string;
    error?: string;
};

export default function FormPassword({ className, error, label, ...props }: Props) {
    const [showPassword, setShowPassword] = useState(false);

    return (
        <Field>
            {label && <FieldLabel>{label}</FieldLabel>}
            <InputGroup className={className}>
                <InputGroupInput type={showPassword ? "text" : "password"} {...props} />
                <InputGroupAddon align="inline-end">
                    <InputGroupButton onClick={() => setShowPassword((prev) => !prev)}>
                        {showPassword ? <Eye /> : <EyeOff />}
                    </InputGroupButton>
                </InputGroupAddon>
            </InputGroup>
            {error && <FieldError errors={[{ message: error }]} />}
        </Field>
    );
}
