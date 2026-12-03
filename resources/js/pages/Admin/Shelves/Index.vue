<script setup lang="ts">
import AdminBackButton from '@/Components/AdminBackButton.vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'

const page = usePage<{
    flash: {
        success?: string
        error?: string
    }
}>()

defineProps<{
    shelves: Array<{
        id: number
        shelf_code: string
        name: string
        location: string
        description: string | null
        books_count: number
    }>
}>()

const deleteShelf = (id: number) => {
    if (confirm('Are you sure you want to delete this shelf?')) {
        router.delete(`/admin/shelves/${id}`)
    }
}
</script>

<template>
    <Head title="Shelves" />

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
        <main class="max-w-7xl mx-auto px-6 py-10">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <!-- Page Header -->
                <div class="flex items-center justify-between mb-6">

                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">
                            Shelves
                        </h2>

                        <p class="text-gray-500 mt-2">
                            Manage the physical shelves used to organize library books.
                        </p>
                    </div>

                    <Link
                        href="/admin/shelves/create"
                        class="bg-blue-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-blue-700"
                    >
                        + Add Shelf
                    </Link>

                </div>

                <!-- Success Message -->
                <div
                    v-if="page.props.flash?.success"
                    class="mb-6 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg"
                >
                    {{ page.props.flash.success }}
                </div>

                <!-- Error Message -->
                <div
                    v-if="page.props.flash?.error"
                    class="mb-6 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg"
                >
                    {{ page.props.flash.error }}
                </div>

                <!-- Empty State -->
                <div
                    v-if="shelves.length === 0"
                    class="text-center py-12"
                >

                    <h3 class="text-xl font-semibold text-gray-700">
                        No shelves yet
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Start by adding your first library shelf.
                    </p>

                </div>

                <!-- Shelves Table -->
                <div
                    v-else
                    class="overflow-x-auto"
                >

                    <table class="w-full border-collapse">

                        <!-- Table Header -->
                        <thead>
                            <tr class="bg-gray-100">

                                <th
                                    class="border border-gray-300 px-4 py-4 text-left font-semibold text-gray-700"
                                >
                                    ID
                                </th>

                                <th
                                    class="border border-gray-300 px-4 py-4 text-left font-semibold text-gray-700"
                                >
                                    Shelf Code
                                </th>

                                <th
                                    class="border border-gray-300 px-4 py-4 text-left font-semibold text-gray-700"
                                >
                                    Shelf Name
                                </th>

                                <th
                                    class="border border-gray-300 px-4 py-4 text-left font-semibold text-gray-700"
                                >
                                    Location
                                </th>

                                <th
                                    class="border border-gray-300 px-4 py-4 text-left font-semibold text-gray-700"
                                >
                                    Description
                                </th>

                                <th
                                    class="border border-gray-300 px-4 py-4 text-center font-semibold text-gray-700"
                                >
                                    Books
                                </th>

                                <th
                                    class="border border-gray-300 px-4 py-4 text-center font-semibold text-gray-700"
                                >
                                    Actions
                                </th>

                            </tr>
                        </thead>

                        <!-- Table Body -->
                        <tbody>

                            <tr
                                v-for="shelf in shelves"
                                :key="shelf.id"
                                class="hover:bg-gray-50"
                            >

                                <!-- ID -->
                                <td
                                    class="border border-gray-300 px-4 py-4 text-gray-700 align-middle"
                                >
                                    {{ shelf.id }}
                                </td>

                                <!-- Shelf Code -->
                                <td
                                    class="border border-gray-300 px-4 py-4 font-semibold text-gray-800 align-middle"
                                >
                                    {{ shelf.shelf_code }}
                                </td>

                                <!-- Shelf Name -->
                                <td
                                    class="border border-gray-300 px-4 py-4 font-semibold text-gray-800 align-middle"
                                >
                                    {{ shelf.name }}
                                </td>

                                <!-- Location -->
                                <td
                                    class="border border-gray-300 px-4 py-4 text-gray-600 align-middle"
                                >
                                    {{ shelf.location }}
                                </td>

                                <!-- Description -->
                                <td
                                    class="border border-gray-300 px-4 py-4 text-gray-600 align-middle"
                                >
                                    {{ shelf.description || 'No description' }}
                                </td>

                                <!-- Books -->
                                <td
                                    class="border border-gray-300 px-4 py-4 text-center align-middle"
                                >
                                    <span
                                        class="inline-flex items-center justify-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-700"
                                    >
                                        {{ shelf.books_count }}
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td
                                    class="border border-gray-300 px-4 py-4 align-middle"
                                >
                                    <div class="flex flex-col items-center gap-2">

                                        <Link
                                            :href="`/admin/shelves/${shelf.id}/edit`"
                                            class="w-24 text-center bg-yellow-500 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-600"
                                        >
                                            Edit
                                        </Link>

                                        <button
                                            type="button"
                                            @click="deleteShelf(shelf.id)"
                                            class="w-24 text-center bg-red-600 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-red-700"
                                        >
                                            Delete
                                        </button>

                                    </div>
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </main>

    </div>
</template>