import { createInertiaApp } from "@inertiajs/react";
import { Toaster } from "sonner";

import { initializeTheme } from "@/hooks/use-appearance";

const appName = import.meta.env.VITE_APP_NAME || "Laravel";

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    withApp: (app) => (
        <>
            {app}
            <Toaster richColors />
        </>
    ),
    progress: {
        color: "#4B5563",
    },
});

// This will set light / dark mode on load...
initializeTheme();
