import { router } from "./router"
//*import { Sidebar } from "components/Sidebar.js"

export const App = Vue.createApp({
    components: { Sidebar, Navbar, Footer },

    template:
    `
    <Navbar></Navbar>
    <div class="flex">
        <Sidebar></Sidebar>

        <main class="flex-1">
            <router-view />
        </main>
    </div>

    <Footer />
    `
});

App.use(router);
App.mount('#app');