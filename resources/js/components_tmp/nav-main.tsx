import {
  SidebarGroup,
  SidebarGroupContent,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
} from "@/components/ui/sidebar"
import { Link, usePage } from "@inertiajs/react"
import { CirclePlusIcon } from "lucide-react"

export function NavMain({
  items,
}: {
  items: {
    title: string
    url: string
    icon?: React.ReactNode,
    roles: string[]
  }[]
}) {
  const { url: currentUrl } = usePage();
  const { auth } = usePage().props;

  const isItemActive = (url: string) => {
    return currentUrl === url;
  };

  const isVisible = (roles: string[]) => {
    return roles.some((role) => role === auth.user.role);
  }

  return (
    <SidebarGroup>
      <SidebarGroupContent className="flex flex-col gap-2">
        <SidebarMenu>
          <SidebarMenuItem className="flex items-center gap-2">
            <SidebarMenuButton
              tooltip="Quick Create"
              className="min-w-8 bg-primary cursor-pointer text-primary-foreground duration-200 ease-linear hover:bg-primary/90 hover:text-primary-foreground active:bg-primary/90 active:text-primary-foreground"
            >
              <CirclePlusIcon
              />
              <span>Quick Create</span>
            </SidebarMenuButton>
          </SidebarMenuItem>
        </SidebarMenu>
        <SidebarMenu>
          {items.map((item, i) => <div key={i}>
            {isVisible(item.roles) &&
              <SidebarMenuItem>
                <SidebarMenuButton className="cursor-pointer" tooltip={item.title} isActive={isItemActive(item.url)} asChild>
                  <Link prefetch={true} href={item.url}>
                    {item.icon && item.icon}
                    <span>{item.title}</span>
                  </Link>
                </SidebarMenuButton>
              </SidebarMenuItem>
            }
          </div>
          )}
        </SidebarMenu>
      </SidebarGroupContent>
    </SidebarGroup>
  )
}
