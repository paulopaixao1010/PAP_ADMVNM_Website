<template>
  <h2>Create Course</h2>
  <form @submit.prevent="create">
    <div>
      Code:
      <input v-model.number="courseForm.code" type="text">
      <span v-if="codeError" class="error">
        ERROR: {{ codeError }}
      </span>
    </div>
    <div>
      Name:
      <input v-model.trim="courseForm.name" type="text">
      <span v-if="nameError" class="error">
        ERROR: {{ nameError }}
      </span>
    </div>
    <button type="reset">RESET</button>
    <button type="submit" :disabled="isFormInvalid">CREATE</button>
  </form>
  <hr>
  <pre>{{ messages }}</pre>
</template>

<script setup>
import { reactive, computed, ref } from 'vue'

// Formulário de criação de curso
const courseForm = reactive({
  code: null,
  name: ''
})

const messages = ref([])
const config = useRuntimeConfig()
const api = config.public.API_URL

// Validação dos campos
const codeError = computed(() => {
  if (courseForm.code === null) return null
  if (!courseForm.code) return 'Code is required'
  if (typeof courseForm.code !== 'number' || courseForm.code <= 0)
    return 'Code must be a positive number'
  return null
})

const nameError = computed(() => {
  if (courseForm.name === null) return null
  if (!courseForm.name) return 'Name is required'
  if (courseForm.name.length < 2) return 'Name must be at least 2 characters'
  return null
})

const isFormInvalid = computed(() => {
  return codeError.value || nameError.value
})

// Função para criar o curso
async function create() {
  try {
    await $fetch(`${api}/course`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: {
        code: courseForm.code,
        name: courseForm.name
      },
      onResponse({ request, response, options }) {
        messages.value.push({
          method: options.method,
          request: request,
          status: response.status,
          statusText: response.statusText,
          payload: response._data
        })
      }
    })
  } catch (e) {
    console.log(e)
  }
}
</script>

<style scoped>
.error {
  color: red;
}
</style>
