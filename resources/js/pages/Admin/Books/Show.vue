<script setup lang="ts">
import AdminBackButton from '@/Components/AdminBackButton.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps<{
    book: {
        id: number
        category_id: number
        author_id: number | null
        shelf_id: number | null
        title: string
        isbn: string | null
        description: string | null
        publisher: string | null
        publication_year: number | null
        total_copies: number
        available_copies: number
        category: {
            id: number
            name: string
        } | null
        author: {
            id: number
            first_name: string
            last_name: string
            email: string | null
            bio: string | null
        } | null
        shelf: {
            id: number
            shelf_code: string
            name: string
            location: string
            description: string | null
        } | null
    }
}>()
</script>

<template>
    <Head title="Book Details" />

    <div class="min-h-screen bg-gray-100">

        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-6 py-4">

                <h1 class="text-2xl font-bold text-gray-800">
                    Library Management System
                </h1>

                <p class="text-gray-500 text-sm">
                    Book Management
                </p>

                <div class="mt-4">
                    <AdminBackButton />
                </div>

            </div>
        </header>

        <!-- Main -->
        <main class="max-w-4xl mx-auto px-6 py-10">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <!-- Title -->
                <div class="flex items-center justify-between mb-8">

                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">
                            Book Details
                        </h2>

                        <p class="text-gray-500 mt-2">
                            View complete information about this book.
                        </p>
                    </div>

                    <Link
                        href="/admin/books"
                        class="bg-gray-200 text-gray-700 px-5 py-3 rounded-lg font-semibold hover:bg-gray-300"
                    >
                        Back to Books
                    </Link>

                </div>

                <!-- Book information -->
                <div class="space-y-6">

                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Book Title
                        </p>

                        <p class="text-xl font-bold text-gray-800 mt-1">
                            {{ book.title }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <p class="text-sm font-semibold text-gray-500">
                                ISBN
                            </p>

                            <p class="text-gray-800 mt-1">
                                {{ book.isbn ?? 'Not provided' }}
                            </p>
                        </div>

                        <!-- Author -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500">
                                Author
                            </h3>

                            <p class="text-lg text-gray-800 mt-1">
                                {{
                                    book.author
                                        ? `${book.author.first_name} ${book.author.last_name}`
                                        : 'No author assigned'
                                }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-gray-500">
                                Category
                            </p>

                            <p class="text-gray-800 mt-1">
                                {{ book.category?.name ?? 'Uncategorized' }}
                            </p>
                        </div>

                        <!-- Shelf -->
                        <div>
                            <p class="text-sm font-semibold text-gray-500">
                                Shelf
                            </p>

                            <div v-if="book.shelf" class="mt-1">
                                <p class="text-gray-800">
                                    {{ book.shelf.shelf_code }} — {{ book.shelf.name }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    {{ book.shelf.location }}
                                </p>
                            </div>

                            <p v-else class="text-gray-800 mt-1">
                                No shelf assigned
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-gray-500">
                                Publisher
                            </p>

                            <p class="text-gray-800 mt-1">
                                {{ book.publisher ?? 'Not provided' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-gray-500">
                                Publication Year
                            </p>

                            <p class="text-gray-800 mt-1">
                                {{ book.publication_year ?? 'Not provided' }}
                            </p>
                        </div>

                    </div>

                    <!-- Description -->
                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Description
                        </p>

                        <p class="text-gray-700 mt-2 leading-relaxed">
                            {{ book.description ?? 'No description provided.' }}
                        </p>
                    </div>

                    <!-- Copies -->
                    <div class="border-t pt-6">

                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            Copy Information
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                            <div class="border rounded-lg p-5">
                                <p class="text-sm text-gray-500">
                                    Total Copies
                                </p>

                                <p class="text-3xl font-bold text-gray-800 mt-2">
                                    {{ book.total_copies }}
                                </p>
                            </div>

                            <div class="border rounded-lg p-5">
                                <p class="text-sm text-gray-500">
                                    Available Copies
                                </p>

                                <p class="text-3xl font-bold text-gray-800 mt-2">
                                    {{ book.available_copies }}
                                </p>
                            </div>

                            <div class="border rounded-lg p-5">
                                <p class="text-sm text-gray-500">
                                    Status
                                </p>

                                <div class="mt-2">

                                    <span
                                        v-if="book.available_copies === 0"
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700"
                                    >
                                        Unavailable
                                    </span>

                                    <span
                                        v-else-if="book.available_copies < book.total_copies"
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700"
                                    >
                                        Partially Available
                                    </span>

                                    <span
                                        v-else
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700"
                                    >
                                        Available
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- Actions -->
                    <div class="border-t pt-6 flex items-center gap-4">

                        <Link
                            :href="`/admin/books/${book.id}/edit`"
                            class="bg-yellow-500 text-white px-5 py-3 rounded-lg font-semibold hover:bg-yellow-600"
                        >
                            Edit Book
                        </Link>

                        <Link
                            href="/admin/books"
                            class="bg-gray-200 text-gray-700 px-5 py-3 rounded-lg font-semibold hover:bg-gray-300"
                        >
                            Back to Books
                        </Link>

                    </div>

                </div>

            </div>

        </main>

    </div>
</template>