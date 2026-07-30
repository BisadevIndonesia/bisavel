import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from "@/components/ui/card";
import { UserResponse } from "@/types/user-response";

export default function AccountCard({
    user
}: { user: UserResponse }) {
    return (
        <Card>
            <CardHeader>
                <CardTitle>Account Information</CardTitle>
            </CardHeader>

            <CardContent className="space-y-3">
                <div>
                    <p className="text-muted-foreground font-medium text-sm">
                        Name
                    </p>
                    <p>{user.name}</p>
                </div>

                <div>
                    <p className="text-muted-foreground font-medium text-sm">
                        Email
                    </p>
                    <p>{user.email}</p>
                </div>

                <div>
                    <p className="text-muted-foreground font-medium text-sm">
                        Role
                    </p>
                    <p>{user.role}</p>
                </div>
            </CardContent>
        </Card>
    );
}