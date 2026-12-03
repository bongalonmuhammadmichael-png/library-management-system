<script setup lang="ts">
import AdminBackButton from '@/Components/AdminBackButton.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps<{
    category: {
        id: number
        name: string
        description: string | null
    }
}>()

const form = useForm({
    name: props.category.name,
    description: props.category.description ?? '',
})

const submit = () => {
    form.put(`/admin/categories/${props.category.id}`)
}
</script>

<template>
    <Head title="Edit Category" />

    <div class="min-h-screen bg-gray-100">

        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <h1 class="text-2xl font-bold text-gray-800">
                    Library Management System
                </h1>

                <p class="text-gray-500 text-sm">
                    Category Management
                </p>

                <div class="mt-4">
                    <AdminBackButton />
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-4xl mx-auto px-6 py-10">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <!-- Page Title -->
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800">
                        Edit Category
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Update the category information below.
                    </p>
                </div>

                <!-- Form -->
                <form @submit.prevent="submit">

                    <!-- Category Name -->
                    <div class="mb-6">
                        <label
                            for="name"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Category Name
                        </label>

                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            placeholder="e.g. Programming"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        <p
                            v-if="form.errors.name"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.name }}
                        </p>
                    </div>

                    <!-- Description -->
                    <div class="mb-8">
                        <label
                            for="description"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Description
                        </label>

                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="5"
                            placeholder="Describe this category..."
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        ></textarea>

                        <p
                            v-if="form.errors.description"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.description }}
                        </p>
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-4">

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Updating...' : 'Update Category' }}
                        </button>

                        <Link
                            href="/admin/categories"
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