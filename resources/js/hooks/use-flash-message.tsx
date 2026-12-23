import { router } from "@inertiajs/react";
import { useEffect } from "react";
import { toast } from "sonner";

export default function useFlashMessage() {
    useEffect(() => {
        const flashEvent = router.on("flash", (event) => {
            if (event.detail.flash) {
                const flash = event.detail.flash;

                if (!flash) return;

                if (flash.success) {
                    toast.success(flash.success as string);
                }

                if (flash.error) {
                    toast.error(flash.error as string);
                }
            }
        });

        return () => {
            flashEvent();
        };
    }, []);
}
