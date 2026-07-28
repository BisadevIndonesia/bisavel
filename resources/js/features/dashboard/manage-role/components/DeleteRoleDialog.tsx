import { useForm } from "@inertiajs/react";
import { Trash2 } from "lucide-react";
import { useState } from "react";

import { Button } from "@/components/ui/button";

import TooltipWrapper from "@/components/tooltip-wrapper";
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogTrigger,
} from "@/components/ui/alert-dialog";
import { RoleResponse } from "../types/RoleResponse";



export default function DeleteRoleDialog({ role }: { role: RoleResponse }) {
    const [open, setOpen] = useState(false);

    const { delete: destroy, processing } = useForm();

    const handleDelete = () => {
        destroy(route("manage-role.destroy", role.uuid), {
            preserveScroll: true,
            onSuccess: () => setOpen(false),
        });
    };

    return (
        <AlertDialog open={open} onOpenChange={setOpen}>
            <TooltipWrapper title="Delete Role">
                <AlertDialogTrigger asChild>
                    <Button
                        variant="destructive"
                        size="icon"
                        className="cursor-pointer"
                    >
                        <Trash2 className="h-4 w-4" />
                    </Button>
                </AlertDialogTrigger>
            </TooltipWrapper>

            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle>
                        Delete Role
                    </AlertDialogTitle>

                    <AlertDialogDescription>
                        Are you sure you want to delete{" "}
                        <span className="font-semibold">
                            "{role.name}"
                        </span>
                        ? This action cannot be undone.
                    </AlertDialogDescription>
                </AlertDialogHeader>

                <AlertDialogFooter>
                    <AlertDialogCancel className="p-5 cursor-pointer" disabled={processing}>
                        Cancel
                    </AlertDialogCancel>

                    <AlertDialogAction
                        className="p-5 cursor-pointer"
                        onClick={(e) => {
                            e.preventDefault();
                            handleDelete();
                        }}
                        disabled={processing}
                    >
                        {processing ? "Deleting..." : "Delete"}
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    );
}