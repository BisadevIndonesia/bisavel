import { Card, CardContent } from "@/components/ui/card";
import { User } from "@/types";

export default function WelcomeCard({ name }: { name: string }) {
    return (
        <Card>
            <CardContent className="py-6">
                <h1 className="text-2xl font-bold">
                    Welcome back, {name} 👋
                </h1>

                <p className="text-muted-foreground mt-2 font-medium">
                    Here's what's happening in your application today.
                </p>
            </CardContent>
        </Card>
    )
}