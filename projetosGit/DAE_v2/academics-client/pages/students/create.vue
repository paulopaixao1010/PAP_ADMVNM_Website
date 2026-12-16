<template>
  <h2>Create Student</h2>
  <form @submit.prevent="create">
    <div>
      Username:
      <input v-model.trim="studentForm.username" type="text">
      <span v-if="usernameError" class="error">
        ERROR: {{ usernameError }}
      </span>
    </div>
    <div>
      Password:
      <input v-model.trim="studentForm.password" type="password">
      <span v-if="passwordError" class="error">
        ERROR: {{ passwordError }}
      </span>
    </div>
    <div>
      Name:
      <input v-model.trim="studentForm.name" type="text">
      <span v-if="nameError" class="error">
        ERROR: {{ nameError }}
      </span>
    </div>
    <div>
      E-mail:
      <input v-model.trim="studentForm.email" type="text">
      <span v-if="emailError" class="error">
        ERROR: {{ emailError }}
      </span>
    </div>
    <div>
      Course:
      <select v-model="studentForm.courseCode">
        <option value="">--- Please select Course ---</option>
        <option v-for="course in courses" :value="course.code">
          {{ course.name }}
        </option>
      </select>
      <span v-if="courseCodeError" class="error">
        ERROR: {{ courseCodeError }}
      </span>
    </div>
    <button type="reset">RESET</button>
    <button type="submit" :disabled="isFormInvalid">CREATE</button>
  </form>
  <hr>
  <pre>{{ messages }}</pre>
</template>

<script setup>
const studentForm = reactive({
  username: '',
  password: '',
  email: '',
  name: '',
  courseCode: ''
})

const messages = ref([])
const config = useRuntimeConfig()
const api = config.public.API_URL
const { data: courses } = await useFetch(`${api}/course`)

// Field validation rules
const usernameError = computed(() => {
  if (studentForm.username === null) return null
  if (!studentForm.username)
    return 'Username is required'
  if (studentForm.username.length < 3)
    return 'Username must be at least 3 characters'
  if (studentForm.username.length > 15)
    return 'Username must be at most 15 characters'
  return null
})

const passwordError = computed(() => {
  if (studentForm.password === null) return null
  if (!studentForm.password)
    return 'Password is required'
  if (studentForm.password.length < 6)
    return 'Password must be at least 6 characters'
  if (!/[A-Z]/.test(studentForm.password))
    return 'Password must contain at least one uppercase letter'
  if (!/[a-z]/.test(studentForm.password))
    return 'Password must contain at least one lowercase letter'
  if (!/[0-9]/.test(studentForm.password))
    return 'Password must contain at least one number'
  return null
})

const nameError = computed(() => {
  if (studentForm.name === null) return null
  if (!studentForm.name)
    return 'Name is required'
  if (studentForm.name.length < 2)
    return 'Name must be at least 2 characters'
  return null
})

const emailError = computed(() => {
  if (studentForm.email === null) return null
  if (!studentForm.email)
    return 'Email is required'
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  if (!emailRegex.test(studentForm.email))
    return 'Invalid email format'
  return null
})

const courseCodeError = computed(() => {
  if (studentForm.courseCode === null) return null
  if (!studentForm.courseCode)
    return 'Course is required'
  return null
})

const isFormInvalid = computed(() => {
  return usernameError.value ||
         passwordError.value ||
         nameError.value ||
         emailError.value ||
         courseCodeError.value
})

async function create() {
  try {
    await $fetch(`${api}/student`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: studentForm,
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