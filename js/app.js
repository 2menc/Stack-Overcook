import { router } from "./router.js";

export const App = Vue.createApp({});

App.use(router);
App.mount('#app');