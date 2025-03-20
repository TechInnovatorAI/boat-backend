<template>
  <div>
    <!-- Header -->
    <div>
      <a href="/users" class="">< Back</a>
      <h2 class="">Create User</h2>
    </div>

    <!-- Form -->
    <form @submit.prevent="submitForm">
      <div class="border border-gray-200 p-4">
        <!-- First Name -->
        <div class="flex mb-3">
          <label class="mr-2 w-36" for="first_name">First name: </label>
          <input
              v-model="form.first_name"
              type="text"
              name="first_name"
              class="flex-grow rounded-s"
              required
          />
        </div>

        <!-- Last Name -->
        <div class="flex mb-3">
          <label class="mr-2 w-36" for="last_name">Last name: </label>
          <input
              v-model="form.last_name"
              type="text"
              name="last_name"
              class="flex-grow rounded-s"
              required
          />
        </div>

        <!-- Email -->
        <div class="flex mb-3">
          <label class="mr-2 w-36" for="email">Email: </label>
          <input
              v-model="form.email"
              type="email"
              name="email"
              class="flex-grow rounded-s"
              required
          />
        </div>

        <!-- Password -->
        <div class="flex mb-3">
          <label class="mr-2 w-36" for="password">Password: </label>
          <input
              v-model="form.password"
              type="password"
              name="password"
              class="flex-grow rounded-s"
              required
          />
        </div>

        <!-- Select Country -->
        <div class="flex">
          <label class="mr-2 w-36" for="country_id">Country: </label>
          <select v-model="form.country_id" class="flex-grow rounded-s" required>
            <option value="" disabled>Select a country</option>
            <option v-for="country in countries" :key="country.id" :value="country.id">
              {{ country.name }}
            </option>
          </select>
        </div>

        <!-- Select Language -->
        <div class="flex mt-3">
          <label class="mr-2 w-36" for="language_id">Language: </label>
          <select v-model="form.language_id" class="flex-grow rounded-s" required>
            <option value="" disabled>Select a language</option>
            <option v-for="language in languages" :key="language.id" :value="language.id">
              {{ language.name }}
            </option>
          </select>
        </div>

        <!-- Select Team -->
        <div class="mb-3 mt-3">
          <label class="h-fit" for="team">Team Membership: </label>
          <select v-model="form.current_team_id" class="h-fit">
            <option v-for="team in teams" :key="team.id" :value="team.id">
              {{ team.name }} ({{ team.id }})
            </option>
          </select>
        </div>

        <!-- Select Role (Filtered by Team) -->
        <div class="mb-3" v-show="filteredRoles.length">
          <label class="" for="role">Team Role: </label>
          <select v-model="form.roles" class="" multiple>
            <option v-for="role in filteredRoles" :key="role.id" :value="role.id">
              {{ role.name }}
            </option>
          </select>
        </div>

        <!-- Submit Button -->
        <div class="mb-3">
          <button type="submit" class="btn" :disabled="this.isSubmitting">Save</button>
        </div>

        <!-- Validation Errors -->
        <ul v-if="errors.length" class="px-4 py-2 bg-red-100">
          <li v-for="(error, index) in errors" :key="index" class="text-red-500">
            {{ error }}
          </li>
        </ul>
      </div>
    </form>
  </div>
</template>

<script>
import axios from 'axios'
import { useToast } from 'vue-toast-notification'
import 'vue-toast-notification/dist/theme-sugar.css'

export default {
  props: {
    teams: Array,
    roles: Array,
    countries: Array,
    languages: Array,
  },
  data () {
    return {
      form: {
        first_name: '',
        last_name: '',
        email: '',
        password: '',
        country_id: '',
        language_id: '',
        current_team_id: '',
        roles: [],
      },
      errors: [],
    }
  },
  computed: {
    filteredRoles () {
      if (!this.form.current_team_id) {
        return []
      }
      return this.roles.filter(role => this.form.current_team_id === role.team_id)
    },
  },
  methods: {
    async submitForm () {
      this.isSubmitting = true
      this.errors = []

      await axios.post('/users', this.form, {
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Content-Type': 'application/json',
        },
      }).then(() => {
        useToast().success('User Created Successfully!', {
          position: 'top-right'
        })

        setTimeout(() => {
          window.location.href = '/users'
        }, 1500)
      }).catch(err => {
        alert('Something went wrong')
      }).finally(() => {
        this.isSubmitting = false
      })

    },
  },
}
</script>
