<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'

const props = defineProps<{
    book: {
        id: number
        title: string
        isbn: string | null
        description: string | null
        publisher: string | null
        publication_year: number | null
        total_copies: number
        available_copies: number

        category?: {
            name: string
        } | null

        author?: {
            first_name: string
            last_name: string
        } | null

        shelf?: {
            shelf_code: string
            name: string
            location: string
        } | null
    }
}>()
</script>

<template>
    <Head :title="props.book.title" />

    <div class="min-h-screen bg-gray-100">

        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-6 py-4">

                <div class="flex items-center justify-between">

                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">
                            Library Management System
                        </h1>

                        <p class="text-gray-500 text-sm">
                            Employee — Book Details
                        </p>
                    </div>

                    <Link
                        href="/employee/books"
                        class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800"
                    >
                        Back to Books
                    </Link>

                </div>

            </div>
        </header>


        <!-- Main Content -->
        <main class="max-w-5xl mx-auto px-6 py-8">

            <div class="rounded-xl bg-white p-8 shadow">

                <!-- Book Title -->
                <div class="mb-8 border-b border-gray-200 pb-6">

                    <h2 class="text-3xl font-bold text-gray-800">
                        {{ props.book.title }}
                    </h2>

                    <p class="mt-2 text-gray-500">
                        Book Details
                    </p>

                </div>


                <!-- Book Information -->
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    <!-- Author -->
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Author
                        </p>

                        <p class="mt-1 text-lg text-gray-800">
                            {{
                                props.book.author
                                    ? `${props.book.author.first_name} ${props.book.author.last_name}`
                                    : '—'
                            }}
                        </p>
                    </div>


                    <!-- Category -->
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Category
                        </p>

                        <p class="mt-1 text-lg text-gray-800">
                            {{ props.book.category?.name ?? 'Uncategorized' }}
                        </p>
                    </div>


                    <!-- ISBN -->
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            ISBN
                        </p>

                        <p class="mt-1 text-lg text-gray-800">
                            {{ props.book.isbn ?? '—' }}
                        </p>
                    </div>


                    <!-- Publisher -->
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Publisher
                        </p>

                        <p class="mt-1 text-lg text-gray-800">
                            {{ props.book.publisher ?? '—' }}
                        </p>
                    </div>


                    <!-- Publication Year -->
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Publication Year
                        </p>

                        <p class="mt-1 text-lg text-gray-800">
                            {{ props.book.publication_year ?? '—' }}
                        </p>
                    </div>


                    <!-- Shelf -->
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Shelf
                        </p>

                        <p class="mt-1 text-lg text-gray-800">
                            {{
                                props.book.shelf
                                    ? `${props.book.shelf.shelf_code} — ${props.book.shelf.name}`
                                    : '—'
                            }}
                        </p>
                    </div>


                    <!-- Shelf Location -->
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Shelf Location
                        </p>

                        <p class="mt-1 text-lg text-gray-800">
                            {{ props.book.shelf?.location ?? '—' }}
                        </p>
                    </div>


                    <!-- Copies -->
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Copies
                        </p>

                        <p class="mt-1 text-lg text-gray-800">
                            {{ props.book.available_copies }}
                            /
                            {{ props.book.total_copies }}
                            available
                        </p>
                    </div>

                </div>


                <!-- Availability -->
                <div class="mt-8 border-t border-gray-200 pt-6">

                    <p class="text-sm font-medium text-gray-500">
                        Availability
                    </p>

                    <div class="mt-2">

                        <span
                            v-if="props.book.available_copies === 0"
                            class="inline-flex rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-700"
                        >
                            Unavailable
                        </span>

                        <span
                            v-else-if="props.book.available_copies < props.book.total_copies"
                            class="inline-flex rounded-full bg-yellow-100 px-4 py-2 text-sm font-semibold text-yellow-700"
                        >
                            Partially Available
                        </span>

                        <span
                            v-else
                            class="inline-flex rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700"
                        >
                            Available
                        </span>

                    </div>

                </div>


                <!-- Description -->
                <div class="mt-8 border-t border-gray-200 pt-6">

                    <p class="text-sm font-medium text-gray-500">
                        Description
                    </p>

                    <p class="mt-2 whitespace-pre-line text-gray-700">
                        {{ props.book.description ?? 'No description available.' }}
                    </p>

                </div>


                <!-- Actions -->
                <div class="mt-8 border-t border-gray-200 pt-6">

                    <Link
                        href="/employee/books"
                        class="inline-flex rounded-lg bg-gray-200 px-5 py-3 font-medium text-gray-700 transition hover:bg-gray-300"
                    >
                        ← Back to Books
                    </Link>

                </div>

            </div>

        </main>

    </div>
</template>