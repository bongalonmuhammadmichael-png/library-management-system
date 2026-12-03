<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps<{
    books: Array<{
        id: number
        title: string
        isbn: string | null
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
        } | null
    }>
    filters: {
        search?: string
    }
}>()

const search = ref(props.filters.search ?? '')

const applySearch = () => {
    router.get(
        '/employee/books',
        {
            search: search.value,
        },
        {
            preserveState: true,
            replace: true,
        }
    )
}

const clearSearch = () => {
    search.value = ''

    router.get(
        '/employee/books',
        {},
        {
            preserveState: true,
            replace: true,
        }
    )
}
</script>

<template>
    <Head title="Search Books" />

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
                            Employee — Search Books
                        </p>
                    </div>

                    <Link
                        href="/dashboard"
                        class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800"
                    >
                        Back to Dashboard
                    </Link>

                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-6 py-8">

            <div class="rounded-xl bg-white p-8 shadow">

                <!-- Title -->
                <div class="mb-6">
                    <h2 class="text-3xl font-bold text-gray-800">
                        Search Books
                    </h2>

                    <p class="mt-1 text-gray-500">
                        Find books and check their availability.
                    </p>
                </div>

                <!-- Search -->
                <div class="mb-8 rounded-lg border border-gray-200 bg-gray-50 p-5">

                    <div class="flex flex-col gap-3 md:flex-row">

                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search by title, ISBN, publisher, or shelf..."
                            class="flex-1 rounded-lg border border-gray-300 bg-white px-4 py-3 focus:border-blue-500 focus:outline-none"
                            @keyup.enter="applySearch"
                        />

                        <button
                            type="button"
                            @click="applySearch"
                            class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700"
                        >
                            Search
                        </button>

                        <button
                            type="button"
                            @click="clearSearch"
                            class="rounded-lg bg-gray-200 px-6 py-3 font-semibold text-gray-700 transition hover:bg-gray-300"
                        >
                            Clear
                        </button>

                    </div>

                </div>

                <!-- Books -->
                <div class="overflow-x-auto">

                    <table class="w-full border-collapse">

                        <thead>
                            <tr class="border-b bg-gray-50 text-left">

                                <th class="px-4 py-4 font-semibold text-gray-700">
                                    Title
                                </th>

                                <th class="px-4 py-4 font-semibold text-gray-700">
                                    Author
                                </th>

                                <th class="px-4 py-4 font-semibold text-gray-700">
                                    Category
                                </th>

                                <th class="px-4 py-4 font-semibold text-gray-700">
                                    Shelf
                                </th>

                                <th class="px-4 py-4 font-semibold text-gray-700">
                                    Available
                                </th>

                                <th class="px-4 py-4 font-semibold text-gray-700">
                                    Status
                                </th>

                                <th class="px-4 py-4 font-semibold text-gray-700">
                                    Action
                                </th>

                            </tr>
                        </thead>

                        <tbody>

                            <tr
                                v-for="book in props.books"
                                :key="book.id"
                                class="border-b transition hover:bg-gray-50"
                            >

                                <!-- Title -->
                                <td class="px-4 py-4 font-medium text-gray-800">
                                    {{ book.title }}
                                </td>

                                <!-- Author -->
                                <td class="px-4 py-4 text-gray-600">
                                    {{
                                        book.author
                                            ? `${book.author.first_name} ${book.author.last_name}`
                                            : '—'
                                    }}
                                </td>

                                <!-- Category -->
                                <td class="px-4 py-4 text-gray-600">
                                    {{ book.category?.name ?? 'Uncategorized' }}
                                </td>

                                <!-- Shelf -->
                                <td class="px-4 py-4 text-gray-600">
                                    {{
                                        book.shelf
                                            ? `${book.shelf.shelf_code} — ${book.shelf.name}`
                                            : '—'
                                    }}
                                </td>

                                <!-- Available -->
                                <td class="px-4 py-4 text-gray-600">
                                    {{ book.available_copies }}
                                    /
                                    {{ book.total_copies }}
                                </td>

                                <!-- Status -->
                                <td class="px-4 py-4">

                                    <span
                                        v-if="book.available_copies === 0"
                                        class="inline-flex rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-red-700"
                                    >
                                        Unavailable
                                    </span>

                                    <span
                                        v-else-if="book.available_copies < book.total_copies"
                                        class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-700"
                                    >
                                        Partially Available
                                    </span>

                                    <span
                                        v-else
                                        class="inline-flex rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700"
                                    >
                                        Available
                                    </span>

                                </td>

                                <!-- Action -->
                                <td class="px-4 py-4">

                                    <Link
                                        :href="`/employee/books/${book.id}`"
                                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700"
                                    >
                                        View
                                    </Link>

                                </td>

                            </tr>

                            <!-- No Results -->
                            <tr v-if="props.books.length === 0">

                                <td
                                    colspan="7"
                                    class="px-4 py-10 text-center text-gray-500"
                                >
                                    No books found.
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </main>

    </div>
</template>