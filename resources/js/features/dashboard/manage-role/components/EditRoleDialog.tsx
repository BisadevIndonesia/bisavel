import { useForm } from "@inertiajs/react";
import { Edit } from "lucide-react";
import { FormEvent, useEffect, useState } from "react";

import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from "@/components/ui/dialog";

import TooltipWrapper from "@/components/tooltip-wrapper";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { RoleResponse } from "../types/RoleResponse";


export default function EditRoleDialog({ role }: { role: RoleResponse }) {
    const [open, setOpen] = useState(false);

    const {
        data,
        setData,
        patch,
        processing,
        errors,
        reset,
        clearErrors,
    } = useForm({
        name: role.name,
    });

    useEffect(() => {
        if (open) {
            setData({
                name: role.name,
            });

            clearErrors();
        }
    }, [open]);

    const submit = (e: FormEvent<HTMLFormElement>) => {
        e.preventDefault();

        patch(route("manage-role.update", role.uuid), {
            preserveScroll: true,
            onSuccess: () => {
                setOpen(false);
                reset();
            },
        });
    };

    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <TooltipWrapper title="Edit Role" >
                <DialogTrigger asChild>
                    <Button
                        className="cursor-pointer"
                        variant="outline"
                        size="icon"
                    >
                        <Edit className="h-4 w-4" />
                    </Button>
                </DialogTrigger>
            </TooltipWrapper>

            <DialogContent className="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Edit Role</DialogTitle>

                    <DialogDescription>
                        Update the role information.
                    </DialogDescription>
                </DialogHeader>

                <form
                    onSubmit={submit}
                    className="space-y-6"
                >
                    <div className="space-y-2">
                        <Label htmlFor="name">
                            Role Name
                        </Label>

                        <Input
                            id="name"
                            value={data.name}
                            onChange={(e) =>
                                setData("name", e.target.value)
                            }
                            placeholder="Administrator"
                        />

                        {errors.name && (
                            <p className="text-sm text-destructive">
                                {errors.name}
                            </p>
                        )}
                    </div>

                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() => setOpen(false)}
                            className="p-5 cursor-pointer"
                        >
                            Cancel
                        </Button>

                        <Button
                            type="submit"
                            disabled={processing}
                            className="p-5 cursor-pointer"
                        >
                            {processing ? "Saving..." : "Save Changes"}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    );
}