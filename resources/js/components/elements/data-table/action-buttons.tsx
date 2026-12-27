import { Link } from "@inertiajs/react";
import { ArrowDownIcon, ArrowUpIcon, EyeIcon, PenIcon, TrashIcon } from "lucide-react";

import { Button } from "@/components/ui/button";

type Props = {
    onClick?: () => void;
    href?: string;
};

export function ViewButton({ onClick, href }: Props) {
    return (
        <Button
            variant="outline"
            size="icon-xs"
            className="bg-blue-50 dark:bg-blue-800/20"
            onClick={onClick}
            nativeButton={!href}
            render={href ? <Link href={href} /> : undefined}
        >
            <EyeIcon className="text-blue-600 dark:text-blue-400" />
        </Button>
    );
}

export function EditButton({ onClick, href }: Props) {
    return (
        <Button
            variant="outline"
            size="icon-xs"
            className="bg-yellow-50 dark:bg-yellow-800/20"
            onClick={onClick}
            nativeButton={!href}
            render={href ? <Link href={href} /> : undefined}
        >
            <PenIcon className="text-yellow-600 dark:text-yellow-400" />
        </Button>
    );
}

export function DeleteButton({ onClick }: Props) {
    return (
        <Button variant="outline" size="icon-xs" className="bg-red-50 dark:bg-red-700/20" onClick={onClick}>
            <TrashIcon className="text-red-600 dark:text-red-400" />
        </Button>
    );
}

type MoveButtonProps = {
    direction: "up" | "down";
    onClick: () => void;
    disabled?: boolean;
};

export function MoveButton({ direction, onClick, disabled }: MoveButtonProps) {
    return (
        <Button
            variant="outline"
            size="icon-xs"
            aria-label={`Move ${direction}`}
            onClick={onClick}
            disabled={disabled}
        >
            {direction === "up" ? <ArrowUpIcon /> : <ArrowDownIcon />}
        </Button>
    );
}
