import { useForm } from "@inertiajs/react";

import { Button } from "@/components/ui/button";

import TooltipWrapper from "@/components/tooltip-wrapper";
import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from "@/components/ui/accordion";
import { Checkbox } from "@/components/ui/checkbox";
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle, DialogTrigger } from "@/components/ui/dialog";
import { Label } from "@/components/ui/label";
import { UserKey } from "lucide-react";
import { useEffect, useMemo, useState } from "react";
import { RoleResponse } from "../types/RoleResponse";



export default function SyncPermissionDialog({ role, permissions }: { role: RoleResponse, permissions: PermissionResponse[] }) {
    const [open, setOpen] = useState(false);

    const { data, setData, patch, processing } = useForm({
        permission_ids: role.permissions.map((p) => p.uuid),
    });

    const groupedPermissions = useMemo(() => {
        return permissions.reduce((acc, permission) => {
            const [group = "Lainnya"] = permission.name.split(".");

            if (!acc[group]) {
                acc[group] = [];
            }

            acc[group].push(permission);

            return acc;
        }, {} as Record<string, typeof permissions>);
    }, [permissions]);

    useEffect(() => {
        if (open) {
            setData(
                "permission_ids",
                role.permissions.map((p) => p.uuid)
            );
        }
    }, [open]);

    const groups = Object.entries(groupedPermissions);

    const togglePermission = (permissionId: string, checked: boolean) => {
        if (checked) {
            setData("permission_ids", [
                ...data.permission_ids,
                permissionId,
            ]);
        } else {
            setData(
                "permission_ids",
                data.permission_ids.filter(
                    (id) => id !== permissionId
                )
            );
        }
    };

    const submit = () => {
        patch(route("manage-role.sync-permissions", role.uuid), {
            preserveScroll: true,
            onSuccess: () => setOpen(false),
        });
    };
    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <TooltipWrapper title="Manage Permission" >
                <DialogTrigger asChild>
                    <Button className="cursor-pointer" variant="outline">
                        <UserKey />
                    </Button>
                </DialogTrigger>
            </TooltipWrapper>

            <DialogContent className="sm:max-w-xl">
                <DialogHeader>
                    <DialogTitle>
                        Manage Permissions
                    </DialogTitle>

                    <DialogDescription>
                        Assign permissions to
                        <strong> {role.name}</strong>.
                    </DialogDescription>
                </DialogHeader>


                <Accordion defaultValue={groups.length ? [groups[0][0]] : []} type="multiple" className="w-full">
                    {Object.entries(groupedPermissions).map(([group, items]) => (
                        <AccordionItem key={group} value={group}>
                            <AccordionTrigger className="flex capitalize items-center cursor-pointer">
                                <div>
                                    {group}
                                </div>
                                <span className="ml-2 text-xs text-muted-foreground">
                                    ({items.length})
                                </span>
                            </AccordionTrigger>

                            <AccordionContent>
                                <div className="space-y-3 pt-2">
                                    {items.map((permission) => (
                                        <div
                                            key={permission.uuid}
                                            className="flex items-center space-x-3"
                                        >
                                            <Checkbox
                                                id={permission.uuid}
                                                checked={data.permission_ids.includes(permission.uuid)}
                                                onCheckedChange={(checked) =>
                                                    togglePermission(
                                                        permission.uuid,
                                                        checked === true
                                                    )
                                                }
                                            />

                                            <Label
                                                htmlFor={permission.uuid}
                                                className="cursor-pointer"
                                            >
                                                {permission.name.split(".")[1]}
                                            </Label>
                                        </div>
                                    ))}
                                </div>
                            </AccordionContent>
                        </AccordionItem>
                    ))}
                </Accordion>

                <DialogFooter>
                    <Button
                        variant="outline"
                        onClick={() => setOpen(false)}
                    >
                        Cancel
                    </Button>

                    <Button
                        onClick={submit}
                        disabled={processing}
                    >
                        Save
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}