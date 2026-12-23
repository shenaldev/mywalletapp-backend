import type { UrlMethodPair } from "@inertiajs/core";
import { Link } from "@inertiajs/react";

import { Button } from "../ui/button";

type Props = Omit<React.ComponentProps<typeof Button>, "render" | "nativeButton" | "children"> & {
    title: string;
    href?: string | UrlMethodPair;
};

export default function LinkButton({ title, href, ...props }: Props) {
    return (
        <Button {...props} nativeButton={false} render={<Link href={href} />}>
            {title}
        </Button>
    );
}
