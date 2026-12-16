<template>
    <h1>Login Form</h1>
    <div>
      Username: <input v-model="loginFormData.username" />
    </div>
    <div>
      Password: <input v-model="loginFormData.password" type="password" />
    </div>
    <button @click="login">LOGIN</button>
    <button @click="reset">RESET</button>
  
    <div v-if="token">
      <div>Token: {{ token }}</div>
    </div>
  
    <div v-if="user">
      <div>User: <pre>{{ user }}</pre></div>
    </div>
  
    <div v-if="messages.length > 0">
      <h2>Messages</h2>
      <div v-for="(message, index) in messages" :key="index">
        <pre>{{ message }}</pre>
      </div>
    </div>
  </template>
  
  <script setup>
import { useAuthStore } from "~/store/auth-store";
import { storeToRefs } from "pinia";

const config = useRuntimeConfig();
const api = config.public.API_URL;

const loginFormData = reactive({
  username: "",
  password: "",
});

const authStore = useAuthStore();
const { token, user } = storeToRefs(authStore);
const messages = ref([]);

function reset() {
  authStore.resetState();
  messages.value = [];
}

async function login() {
  try {
    await $fetch(`${api}/auth/login`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: loginFormData,
      onResponse({ request, response, options }) {
        messages.value.push({
          method: options.method,
          request,
          status: response.status,
          statusText: response.statusText,
          payload: response._data,
        });
        if (response.status === 200) {
          authStore.setToken(response._data);
          getUserInfo();
        }
      },
    });
  } catch (e) {
    console.error("Login request failed:", e);
  }
}

async function getUserInfo() {
  try {
    await $fetch(`${api}/auth/user`, {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        Authorization: `Bearer ${token.value}`,
      },
      onResponse({ request, response, options }) {
        messages.value.push({
          method: options.method,
          request,
          status: response.status,
          statusText: response.statusText,
          payload: response._data,
        });
        if (response.status === 200) {
          authStore.setUser(response._data);
        }
      },
    });
  } catch (e) {
    console.error("User info request failed:", e);
  }
}
</script>
