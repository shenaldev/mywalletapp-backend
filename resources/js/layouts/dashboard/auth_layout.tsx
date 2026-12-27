import { Head, Link, usePage } from "@inertiajs/react";

type Props = {
    title: string;
    children: React.ReactNode;
};

export default function AuthLayout({ title, children }: Props) {
    const { name } = usePage().props;

    return (
        <>
            <Head title={`${title}`} />
            <div className="flex min-h-svh w-full items-center justify-center p-6 md:p-10">
                <div className="flex w-full max-w-sm flex-col gap-6">
                    <Link href="/" className="flex items-center gap-2 self-center font-semibold">
                        <div className="bg-primary text-primary-foreground flex h-6 w-6 items-center justify-center rounded-md">
                            {name.charAt(0)}
                        </div>
                        {name}
                    </Link>
                    {children}
                </div>
            </div>
        </>
    );
}
