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
    categories: Array<{
        id: number
        name: string
        description: string | null
    }>
}>()

const deleteCategory = (id: number) => {
    if (confirm('Are you sure you want to delete this category?')) {
        router.delete(`/admin/categories/${id}`)
    }
}
</script>

<template>
    <Head title="Categories" />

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
        <main class="max-w-7xl mx-auto px-6 py-10">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <!-- Page Header -->
                <div class="flex items-center justify-between mb-6">

                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">
                            Categories
                        </h2>

                        <p class="text-gray-500 mt-2">
                            Manage the categories used to organize library books.
                        </p>
                    </div>

                    <Link
                        href="/admin/categories/create"
                        class="bg-blue-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-blue-700"
                    >
                        + Add Category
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
                    v-if="categories.length === 0"
                    class="text-center py-12"
                >

                    <h3 class="text-xl font-semibold text-gray-700">
                        No categories yet
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Start by adding your first book category.
                    </p>

                </div>

                <!-- Categories Table -->
                <div
                    v-else
                    class="overflow-x-auto"
                >

                    <table class="w-full border-collapse">

                        <thead>
                            <tr class="bg-gray-100">

                                <th class="text-left px-4 py-3 border">
                                    ID
                                </th>

                                <th class="text-left px-4 py-3 border">
                                    Category Name
                                </th>

                                <th class="text-left px-4 py-3 border">
                                    Description
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">
                                    Actions
                                </th>

                            </tr>
                        </thead>

                        <tbody>

                            <tr
                                v-for="category in categories"
                                :key="category.id"
                            >

                                <td class="px-4 py-3 border">
                                    {{ category.id }}
                                </td>

                                <td class="px-4 py-3 border font-semibold">
                                    {{ category.name }}
                                </td>

                                <td class="px-4 py-3 border text-gray-600">
                                    {{ category.description || 'No description' }}
                                </td>

                                <td class="px-6 py-4 border">

                                    <div class="flex items-center gap-2">

                                        <!-- Edit Button -->
                                        <Link
                                            :href="`/admin/categories/${category.id}/edit`"
                                            class="bg-yellow-500 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-600"
                                        >
                                            Edit
                                        </Link>

                                        <!-- Delete Button -->
                                        <button
                                            type="button"
                                            @click="deleteCategory(category.id)"
                                            class="bg-red-600 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-red-700"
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