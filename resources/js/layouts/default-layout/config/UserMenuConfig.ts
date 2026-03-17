// resources/js/layouts/default-layout/config/UserMenuConfig.ts

import type { MenuItem } from "@/layouts/default-layout/config/types";

const UserMenuConfig: Array<MenuItem> = [
  {
    pages: [
      {
        heading: "dashboard",
        route: "/user/dashboard",
        keenthemesIcon: "element-11",
        bootstrapIcon: "bi-app-indicator",
      },
    ],
  },
  {
    heading: "account",
    route: "/user",
    pages: [
      {
        heading: "My Profile",
        route: "/user/profile",
        keenthemesIcon: "profile-circle",
        bootstrapIcon: "bi-person",
      },
    ],
  },

  // ✅ TAMBAHAN BARU — Menu Arsip User
  {
    heading: "Dokumen",
    route: "/user/arsip",
    pages: [
      {
        heading: "Arsip Saya",
        route: "/user/arsip",
        keenthemesIcon: "folder",
        bootstrapIcon: "bi-folder",
      },
    ],
  },
];

export default UserMenuConfig;