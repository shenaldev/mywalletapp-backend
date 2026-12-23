import { AlertCircleIcon } from "lucide-react";

import { Alert, AlertDescription, AlertTitle } from "../ui/alert";

type Props = {
    errors: string[];
    title?: string;
    description?: string;
    className?: string;
};

export function ErrorListAlert({ errors, title = "Validation Error", description, className }: Props) {
    return (
        <Alert variant="destructive" className={className}>
            <AlertCircleIcon />
            <AlertTitle>{title}</AlertTitle>
            <AlertDescription>
                {description && <p>{description}</p>}
                <ul className="list-inside list-disc text-sm">
                    {errors.map((error, index) => (
                        <li key={index}>{error}</li>
                    ))}
                </ul>
            </AlertDescription>
        </Alert>
    );
}

export function ErrorAlert({ error, className }: { error: string; className?: string }) {
    return (
        <Alert variant="destructive" className={className}>
            <AlertCircleIcon className="size-4" />
            <AlertTitle>{error}</AlertTitle>
        </Alert>
    );
}
