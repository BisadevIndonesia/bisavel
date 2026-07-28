import { Card, CardContent } from "@/components/ui/card";

interface Props {
    title: string;
    value: string | number;
}

export default function StatsCard({
    title,
    value,
}: Props) {
    return (
        <Card>
            <CardContent className="py-5">
                <p className="text-muted-foreground text-sm font-medium">
                    {title}
                </p>

                <h2 className="mt-2 text-3xl font-bold">
                    {value}
                </h2>
            </CardContent>
        </Card>
    );
}