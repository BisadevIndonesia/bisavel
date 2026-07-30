import * as React from "react"

import { NavMain } from "@/components/nav-main"
import { NavUser } from "@/components/nav-user"
import {
  Sidebar,
  SidebarContent,
  SidebarFooter,
  SidebarHeader,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
} from "@/components/ui/sidebar"
import { Roles } from "@/enums/Roles"
import { usePage } from "@inertiajs/react"
import { LayoutDashboardIcon, UserCog, Users } from "lucide-react"
import { Logo } from "./logo"

const data = {
  navMain: [
    {
      title: "Dashboard",
      url: "/dashboard",
      icon: (
        <LayoutDashboardIcon
        />
      ),
      roles: [Roles.ADMIN, Roles.SUPER_ADMIN, Roles.USER],

    },
    {
      title: "Manage Roles",
      url: "/dashboard/manage-role",
      icon: (
        <UserCog
        />
      ),
      roles: [Roles.SUPER_ADMIN],
    },
    {
      title: "Manage User",
      url: "/dashboard/manage-user",
      icon: (
        <Users
        />
      ),
      roles: [Roles.ADMIN, Roles.SUPER_ADMIN],
    },
  ]
}

export function AppSidebar({ ...props }: React.ComponentProps<typeof Sidebar>) {
  const { auth } = usePage().props;
  return (
    <Sidebar collapsible="offcanvas" {...props}>
      <SidebarHeader>
        <SidebarMenu>
          <SidebarMenuItem>
            <SidebarMenuButton
              asChild
              className="data-[slot=sidebar-menu-button]:p-1.5!"
            >
              <Logo />
            </SidebarMenuButton>
          </SidebarMenuItem>
        </SidebarMenu>
      </SidebarHeader>
      <SidebarContent>
        <NavMain items={data.navMain} />
        {/* <NavDocuments items={data.documents} /> */}
        {/* <NavSecondary items={data.navSecondary} className="mt-auto" /> */}
      </SidebarContent>
      <SidebarFooter>
        <NavUser user={auth.user} />
      </SidebarFooter>
    </Sidebar>
  )
}
