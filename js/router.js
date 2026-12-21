import { Home } from "./views/Home.js";

const { createRouter, createWebHashHistory } = VueRouter;
export const router = createRouter({
  history: createWebHashHistory(),
  routes: [
    { path: "/", component: Home },
  ]

})

// require login
// TODO adjustment: not every view should require a login
router.beforeEach(to => {
    if (to.meta.requiresAuth && !auth.utente) {
        return "/login";
    }
});
