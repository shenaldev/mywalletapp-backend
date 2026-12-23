import type { ComponentProps } from "react";

type Props = Omit<ComponentProps<"img">, "src"> & {
    src?: string | null;
    fallbackSrc?: string;
};

export default function Image({
    src,
    fallbackSrc = "/img/placeholder-image.png",
    alt = "",
    onError,
    ...props
}: Props) {
    return (
        <img
            {...props}
            src={src ?? fallbackSrc}
            alt={alt}
            onError={(event) => {
                onError?.(event);

                if (!event.currentTarget.dataset.fallbackApplied) {
                    event.currentTarget.dataset.fallbackApplied = "true";
                    event.currentTarget.src = fallbackSrc;
                }
            }}
        />
    );
}
