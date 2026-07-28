import { Button } from "@/components/ui/button";
import { Link } from "@inertiajs/react";

export default function QuickAction() {
    return (
        <div className="flex gap-3">
            <Button asChild>
                <Link href="/users">
                    Manage Users
                </Link>
            </Button>

            <Button variant="secondary" asChild>
                <Link href="/roles">
                    Manage Roles
                </Link>
            </Button>
        </div>
    );
}