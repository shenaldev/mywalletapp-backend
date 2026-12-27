import type { ReactNode } from "react";

type DataItemProps = {
    label: string;
    className?: string;
} & (
    | {
          value?: string | number | null;
          children?: never;
      }
    | {
          value?: never;
          children: ReactNode;
      }
);

export function DataItem({ label, value, className, children }: DataItemProps) {
    return (
        <div className={className}>
            <p className="text-xs text-slate-600 dark:text-slate-300">{label}</p>
            {children}
            {typeof value != "undefined" && (
                <p className="mt-1 text-sm font-medium text-gray-900 dark:text-white">
                    {value !== undefined && value !== null ? value : "N/A"}
                </p>
            )}
        </div>
    );
}
