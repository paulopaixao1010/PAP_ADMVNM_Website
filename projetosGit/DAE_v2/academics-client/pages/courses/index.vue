<template>
  <div v-if="error">Error: {{ error.message }}</div>
  <div v-else>
    <nuxt-link to="/courses/create">Create a New Course</nuxt-link>
    <h2>Courses</h2>
    <table>
      <thead>
        <tr>
          <th>Code</th>
          <th>Name</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="course in courses" :key="course.code">
          <td>{{ course.code }}</td>
          <td>{{ course.name }}</td>
          <!--<td><nuxt-link :to="`/students/${student.username}`">Details</nuxt-link></td> -- Link para detalhes -->
        </tr>
      </tbody>
    </table>
  </div>
  <button @click.prevent="refresh">Refresh Data</button>
</template>

<script setup>
const config = useRuntimeConfig()
const api = config.public.API_URL
const { data: courses, error, refresh } = await useFetch(`${api}/course`)
</script>
