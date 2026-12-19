export const App = {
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
}