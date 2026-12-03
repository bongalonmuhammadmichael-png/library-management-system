<script setup lang="ts">
import AdminBackButton from '@/Components/AdminBackButton.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    bio: '',
})

const submit = () => {
    form.post('/admin/authors')
}
</script>

<template>
    <Head title="Add Author" />

    <div class="min-h-screen bg-gray-100">

        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-6 py-4">

                <h1 class="text-2xl font-bold text-gray-800">
                    Library Management System
                </h1>

                <p class="text-gray-500 text-sm">
                    Author Management
                </p>

                <div class="mt-4">
                    <AdminBackButton />
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-4xl mx-auto px-6 py-10">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <!-- Page Header -->
                <div class="mb-8">

                    <h2 class="text-3xl font-bold text-gray-800">
                        Add Author
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Add a new author to the library system.
                    </p>

                </div>

                <!-- Form -->
                <form @submit.prevent="submit">

                    <!-- First Name -->
                    <div class="mb-6">

                        <label
                            for="first_name"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            First Name
                        </label>

                        <input
                            id="first_name"
                            v-model="form.first_name"
                            type="text"
                            placeholder="e.g. Robert"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        <p
                            v-if="form.errors.first_name"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.first_name }}
                        </p>

                    </div>

                    <!-- Last Name -->
                    <div class="mb-6">

                        <label
                            for="last_name"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Last Name
                        </label>

                        <input
                            id="last_name"
                            v-model="form.last_name"
                            type="text"
                            placeholder="e.g. Martin"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        <p
                            v-if="form.errors.last_name"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.last_name }}
                        </p>

                    </div>

                    <!-- Email -->
                    <div class="mb-6">

                        <label
                            for="email"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Email
                        </label>

                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            placeholder="e.g. author@example.com"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        <p
                            v-if="form.errors.email"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.email }}
                        </p>

                    </div>

                    <!-- Biography -->
                    <div class="mb-8">

                        <label
                            for="bio"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Biography
                        </label>

                        <textarea
                            id="bio"
                            v-model="form.bio"
                            rows="6"
                            placeholder="Write a short biography of the author..."
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        ></textarea>

                        <p
                            v-if="form.errors.bio"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.bio }}
                        </p>

                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-4">

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Saving...' : 'Save Author' }}
                        </button>

                        <Link
                            href="/admin/authors"
                            class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300"
                        >
                            Cancel
                        </Link>

                    </div>

                </form>

            </div>

        </main>

    </div>
</template>