import InputError from "@/components/InputError";
import { Button } from "@/components/ui/button";
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle, DialogTrigger } from "@/components/ui/dialog";
import { Field, FieldGroup, FieldLabel } from "@/components/ui/field";
import { Input } from "@/components/ui/input";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { Roles } from "@/enums/Roles";
import { PaginatedResponse } from "@/types/paginated-response";
import { useForm } from "@inertiajs/react";
import { Plus } from "lucide-react";
import { FormEvent, useState } from "react";
import { RoleResponse } from "../../manage-role/types/RoleResponse";

export default function Header({ roles }: { roles: PaginatedResponse<RoleResponse> }) {
    const [isAddDialogOpen, setIsAddDialogOpen] = useState(false);


    const { data, setData, post, processing, errors, reset } = useForm({
        name: "",
        email: "",
        password: "",
        password_confirmation: '',
        role_id: "",
    });

    const submit = (e: FormEvent<HTMLFormElement>) => {
        e.preventDefault();

        post(route("manage-user.store"), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                setIsAddDialogOpen(false);
            },
        });
    };


    return (
        <div className="flex items-center justify-between">
            <div>
                <h2 className="text-2xl font-bold">Manage User</h2>
                <p className="text-muted-foreground">Manage role users and permissions</p>
            </div>
            <Dialog open={isAddDialogOpen} onOpenChange={setIsAddDialogOpen}>
                <DialogTrigger className="p-4" asChild>
                    <Button className="cursor-pointer">
                        <Plus className="h-4 w-4 mr-2" />
                        Create New User
                    </Button>
                </DialogTrigger>
                <DialogContent className="max-w-3xl max-h-[90vh] overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Create New User</DialogTitle>
                        <DialogDescription>Add a new user to your application.</DialogDescription>
                    </DialogHeader>
                    <form onSubmit={submit} className="space-y-6">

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
                            <Select value={data.role_id} onValueChange={(value: string) => setData("role_id", value)}>
                                <SelectTrigger className="cursor-pointer">
                                    <SelectValue placeholder={"Pilih Role"} />
                                </SelectTrigger>

                                <SelectContent>
                                    {roles.data.map((role) =>
                                        role.name !== Roles.SUPER_ADMIN ? <SelectItem className="cursor-pointer" key={role.uuid} value={role.uuid}>{role.name}</SelectItem> : "",
                                    )}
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
                                required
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
                                required
                                type="password"

                            />
                            <InputError message={errors.password_confirmation} className="mt-2" />
                        </Field>

                        <div className="flex justify-end gap-2">
                            <Button disabled={processing} className="cursor-pointer p-4" variant="outline" onClick={() => { setIsAddDialogOpen(false); }}>Cancel</Button>
                            <Button disabled={processing} className="cursor-pointer p-4">
                                {processing ? "Saving..." : "Create User"}
                            </Button>
                        </div>
                    </form>

                </DialogContent>
            </Dialog>
        </div>
    )
}