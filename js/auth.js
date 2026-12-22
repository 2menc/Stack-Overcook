import { apiRequest, jsonOptions } from "./data.js";

const STORAGE_KEY = 'stack_overcook_user';

function loadStoredUser() {
  try {
    const raw = sessionStorage.getItem(STORAGE_KEY);
    return raw ? JSON.parse(raw) : null;
  } catch{
    return null;
  }
}

/**
 * reactive authentication state and store it in sessionStorage
*/

export const auth = Vue.reactive({
  user: loadStoredUser(),

  get isAuthenticated() {
    return this.user !== null;
  },

  get isAdmin() {
    return this.user?.userType === 'A';
  }

});

/**
 * authenticates  user with email and password
 * updates the reactivbve auth state and returns the user data.
 */
export async function login(email, password) {
  const user = await apiRequest('login', jsonOptions('POST', { email, password }));
  auth.user = user;
  sessionStorage.setItem(STORAGE_KEY, JSON.stringify(user));
  return user;
}

/**
 * logs out the user and clears the reactive auth state
 */
export async function logout() {
  try {
    await apiRequest('logout', { method: 'POST' });
  } finally {
    auth.user = null;
    sessionStorage.removeItem(STORAGE_KEY);
  }
}
