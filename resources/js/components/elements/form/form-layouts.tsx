import type { ComponentProps } from "react";

import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card";
import { cn } from "@/lib/utils";

type FormProps = ComponentProps<"div"> & {
    children: React.ReactNode;
};

const FormRow = ({ children, ...props }: FormProps) => {
    return (
        <div className={cn("flex flex-col gap-2", props.className)} {...props}>
            {children}
        </div>
    );
};

const FormGroup = ({ children, ...props }: FormProps) => {
    return (
        <div className={cn("grid grid-cols-1 gap-x-8 gap-y-7 lg:grid-cols-2", props.className)}>
            {children}
        </div>
    );
};

type FormCardProp = {
    children: React.ReactNode;
    title: string;
    description?: string;
};

const FormCard = ({ children, title, description }: FormCardProp) => {
    return (
        <Card className="rounded-sm">
            <CardHeader>
                <CardTitle>{title}</CardTitle>
                <CardDescription>{description}</CardDescription>
            </CardHeader>
            <CardContent>{children}</CardContent>
        </Card>
    );
};

export { FormGroup, FormRow, FormCard };
