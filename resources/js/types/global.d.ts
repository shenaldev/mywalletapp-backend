import type { Auth } from "./custom";

declare module "react" {
    // eslint-disable-next-line @typescript-eslint/no-unused-vars
    interface InputHTMLAttributes<T> {
        passwordrules?: string;
    }
}

declare module "@inertiajs/core" {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            auth: Auth;
            page: {
                error: string | null;
                success: string | null;
            };
        };
    }
}
