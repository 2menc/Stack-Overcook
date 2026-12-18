
const { createRouter, createWebHashHistory } = VueRouter;
export const router = createRouter({
  history: createWebHashHistory(),
  routes: [
    { path: "/", component: ""/*to replace with the right vue component*/ },
  ]

})

// require login
// TODO adjustment: not every view should require a login
router.beforeEach(to => {
    if (to.meta.requiresAuth && !auth.utente) {
        return "/login";
    }
});
