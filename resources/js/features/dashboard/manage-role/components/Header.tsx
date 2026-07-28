import { Button } from "@/components/ui/button";
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle, DialogTrigger } from "@/components/ui/dialog";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { useForm } from "@inertiajs/react";
import { Plus } from "lucide-react";
import { FormEvent, useState } from "react";

export default function Header() {
    const [isAddDialogOpen, setIsAddDialogOpen] = useState(false);


    const { data, setData, post, processing, errors, reset } = useForm({
        name: "",
    });

    const submit = (e: FormEvent<HTMLFormElement>) => {
        e.preventDefault();

        post(route("manage-role.store"), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
            },
        });
    };

    return (
        <div className="flex items-center justify-between">
            <div>
                <h2 className="text-2xl font-bold">Manage Role</h2>
                <p className="text-muted-foreground">Manage role users and permissions</p>
            </div>
            <Dialog open={isAddDialogOpen} onOpenChange={setIsAddDialogOpen}>
                <DialogTrigger className="p-5" asChild>
                    <Button className="cursor-pointer">
                        <Plus className="h-4 w-4 mr-2" />
                        Create New Role
                    </Button>
                </DialogTrigger>
                <DialogContent className="max-w-3xl max-h-[90vh] overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Create New Role</DialogTitle>
                        <DialogDescription>Add a new role program to your application.</DialogDescription>
                    </DialogHeader>
                    <form onSubmit={submit} className="space-y-6">
                        <div className="space-y-2">
                            <Label htmlFor="name">Role Name</Label>

                            <Input
                                id="name"
                                value={data.name}
                                onChange={(e) => setData("name", e.target.value)}
                                placeholder="Administrator"
                                required
                            />

                            {errors.name && (
                                <p className="text-sm text-destructive">
                                    {errors.name}
                                </p>
                            )}
                        </div>
                        <div className="flex justify-end gap-2">
                            <Button disabled={processing} className="cursor-pointer p-5" variant="outline" onClick={() => { setIsAddDialogOpen(false); }}>Cancel</Button>
                            <Button disabled={processing} className="cursor-pointer p-5">
                                {processing ? "Saving..." : "Create Role"}
                            </Button>
                        </div>
                    </form>

                </DialogContent>
            </Dialog>
        </div>
    )
}