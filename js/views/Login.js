import {login} from '../api/auth.js';

export const Login = {
    data(){
      return{
        email: "",
        password: "",
        error: null,
        submitting: false
      };
    },

    methods: {
      async submitLogin(){
        const identifier = this.email.trim();

        if(!identifier || !this.password){
          this.error = "Inserisci email e password";
          return;
        }

        try{
          await login(identifier, thispassword);
          const redirect = this.$route.query.redirect || "/";
          this.$router.push(redirect);
        }catch(e){
          this.error = e.message ||"Errore durante l'accesso";
        }finally{
          this.submitting = false;
        }
      }
    },

    template: `
    <!-- main content -->
    <section class="w-full max-w-sm pt-2 mx-auto md:max-w-md md:pt-8">
      <h2 class="font-jersey-20 text-3xl md:text-4xl text-brand-950 mb-2">Accedi</h2>
      <p class="text-sm text-brand-950/80 leading-relaxed mb-5">
        I profili sono la pronti: usa la tua email e la password che hai ricevuto. Non serve registrarsi.
      </p>

      <!-- error message -->
      <div v-if="error" role="alert" class="mb-4 p-3 rounded-xl border border-red-600 bg-red-50 text-red-700 text-sm font-semibold flex items-start gap-2.5">
        <svg class="w-5 h-5 shrink-0 mt-0.5" viewbox="0 0 24 24" fill="none" aria-hidden="true">
          <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" />
                <path d="M12 8v5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                <circle cx="12" cy="16.5" r="1" fill="currentColor" />
            </svg>
            <span>{{ error }}</span>
        </div>

      <!-- login form -->
        <form @submit.prevent="handleSubmit" class="flex flex-col gap-4">
            <div>
                <label for="login-username" class="block text-sm font-bold text-brand-950 mb-1.5">
                    Nome utente
                </label>
                <input
                    id="login-username"
                    v-model="username"
                    type="text"
                    autocomplete="username"
                    placeholder="Es. mario.rossi"
                    required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-brand-500 bg-brand-50 text-sm text-brand-950 placeholder:text-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-600"
                />
            </div>

            <div>
                <label for="login-password" class="block text-sm font-bold text-brand-950 mb-1.5">
                    Password
                </label>
                <input
                    id="login-password"
                    v-model="password"
                    type="password"
                    autocomplete="current-password"
                    placeholder="La tua password"
                    required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-brand-500 bg-brand-50 text-sm text-brand-950 placeholder:text-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-600"
                />
            </div>

            <button
                type="submit"
                :disabled="submitting"
                class="w-full py-2.5 px-4 rounded-xl bg-brand-900 text-white text-sm font-semibold hover:opacity-90 active:scale-[0.99] disabled:opacity-60 transition cursor-pointer"
            >
                {{ submitting ? "Accesso in corso..." : "Accedi" }}
            </button>

            <router-link
                to="/"
                class="w-full py-2.5 px-4 rounded-xl bg-brand-100 text-brand-950 text-sm font-semibold text-center hover:opacity-90 transition"
            >
                Continua senza accedere
            </router-link>
        </form>
    </section>
    `
}
