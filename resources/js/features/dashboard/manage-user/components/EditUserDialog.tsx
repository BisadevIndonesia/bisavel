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

import InputError from "@/components/InputError";
import TooltipWrapper from "@/components/tooltip-wrapper";
import { Button } from "@/components/ui/button";
import { Field, FieldGroup, FieldLabel } from "@/components/ui/field";
import { Input } from "@/components/ui/input";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { Roles } from "@/enums/Roles";
import { PaginatedResponse } from "@/types/paginated-response";
import { UserResponse } from "@/types/user-response";
import { RoleResponse } from "../../manage-role/types/RoleResponse";


export default function EditUserDialog({ user, roles }: { user: UserResponse, roles: PaginatedResponse<RoleResponse> }) {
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
        name: user.name,
        email: user.email,
        password: "",
        password_confirmation: "",
        role_id: user.roles[0].uuid,
    });

    useEffect(() => {
        if (open) {
            setData({
                name: user.name,
                email: user.email,
                password: "",
                password_confirmation: "",
                role_id: user.roles[0].uuid,
            });

            clearErrors();
        }
    }, [open]);

    const submit = (e: FormEvent<HTMLFormElement>) => {
        e.preventDefault();

        patch(route("manage-user.update", user.id), {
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
                    <DialogTitle>Edit User</DialogTitle>

                    <DialogDescription>
                        Update the role information.
                    </DialogDescription>
                </DialogHeader>

                <form
                    onSubmit={submit}
                    className="space-y-6"
                >
                    {/* -- Name -- */}
                    <FieldGroup>
                        <Field>
                            <FieldLabel htmlFor="name">Name</FieldLabel>
                            <Input
                                id="name"
                                value={data.name}
                                onChange={(e) => setData("name", e.target.value)}
                                placeholder="John Chen"
                                required

                            />
                            <InputError message={errors.name} className="mt-2" />
                        </Field>
                    </FieldGroup>

                    {/* -- Email -- */}
                    <Field>
                        <FieldLabel htmlFor="email">Email</FieldLabel>
                        <Input
                            id="email"
                            value={data.email}
                            onChange={(e) => setData("email", e.target.value)}
                            placeholder="user@example.com"
                            required

                            type="email"
                        />
                        <InputError message={errors.email} className="mt-2" />
                    </Field>

                    <Field>
                        <FieldLabel htmlFor="confirm-password">Role</FieldLabel>
                        <Select disabled={data.name === Roles.SUPER_ADMIN} value={data.role_id} onValueChange={(value: string) => setData("role_id", value)}>
                            <SelectTrigger className="cursor-pointer">
                                <SelectValue placeholder={"Pilih Role"} />
                            </SelectTrigger>

                            <SelectContent>
                                {roles.data.map((role) =>
                                    role.name !== Roles.SUPER_ADMIN ? <SelectItem className="cursor-pointer" key={role.uuid} value={role.uuid}>{role.name}</SelectItem> : "",
                                )}
                                {data.name === Roles.SUPER_ADMIN ? <SelectItem className="cursor-pointer" value={data.role_id}>{data.name}</SelectItem> : ""}
                            </SelectContent>
                        </Select>

                        <InputError message={errors.role_id} className="mt-2" />
                    </Field>

                    {/* -- Password -- */}
                    <Field>
                        <FieldLabel htmlFor="password">Password</FieldLabel>
                        <Input
                            id="password"
                            value={data.password}
                            onChange={(e) => setData("password", e.target.value)}
                            placeholder="********"
                            type="password"

                        />
                        <InputError message={errors.password} className="mt-2" />
                    </Field>

                    {/* -- Password Confirmation-- */}
                    <Field>
                        <FieldLabel htmlFor="confirm-password">Confirm Password</FieldLabel>
                        <Input
                            id="confirm-password"
                            value={data.password_confirmation}
                            onChange={(e) => setData("password_confirmation", e.target.value)}
                            placeholder="********"
                            type="password"

                        />
                        <InputError message={errors.password_confirmation} className="mt-2" />
                    </Field>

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