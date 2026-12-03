<script setup lang="ts">
import AdminBackButton from '@/Components/AdminBackButton.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps<{
    shelf: {
        id: number
        shelf_code: string
        name: string
        location: string
        description: string | null
    }
}>()

const form = useForm({
    shelf_code: props.shelf.shelf_code,
    name: props.shelf.name,
    location: props.shelf.location,
    description: props.shelf.description ?? '',
})

const submit = () => {
    form.put(`/admin/shelves/${props.shelf.id}`)
}
</script>

<template>
    <Head title="Edit Shelf" />

    <div class="min-h-screen bg-gray-100">

        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-6 py-4">

                <h1 class="text-2xl font-bold text-gray-800">
                    Library Management System
                </h1>

                <p class="text-gray-500 text-sm">
                    Shelf Management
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
                        Edit Shelf
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Update the shelf information below.
                    </p>

                </div>

                <!-- Form -->
                <form @submit.prevent="submit">

                    <!-- Shelf Code -->
                    <div class="mb-6">

                        <label
                            for="shelf_code"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Shelf Code
                        </label>

                        <input
                            id="shelf_code"
                            v-model="form.shelf_code"
                            type="text"
                            placeholder="e.g. CS-01"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        <p
                            v-if="form.errors.shelf_code"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.shelf_code }}
                        </p>

                    </div>

                    <!-- Shelf Name -->
                    <div class="mb-6">

                        <label
                            for="name"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Shelf Name
                        </label>

                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            placeholder="e.g. Computer Science"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        <p
                            v-if="form.errors.name"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.name }}
                        </p>

                    </div>

                    <!-- Location -->
                    <div class="mb-6">

                        <label
                            for="location"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Location
                        </label>

                        <input
                            id="location"
                            v-model="form.location"
                            type="text"
                            placeholder="e.g. 2nd Floor - Section A"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        <p
                            v-if="form.errors.location"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.location }}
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
                            placeholder="Describe this shelf..."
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
                            {{ form.processing ? 'Updating...' : 'Update Shelf' }}
                        </button>

                        <Link
                            href="/admin/shelves"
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