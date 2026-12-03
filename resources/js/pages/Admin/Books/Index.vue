<script setup lang="ts">
import AdminBackButton from '@/Components/AdminBackButton.vue'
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

        category: {
            id: number
            name: string
        } | null

        shelf: {
            id: number
            shelf_code: string
            name: string
            location: string
        } | null
    }>

    categories: Array<{
        id: number
        name: string
    }>

    shelves: Array<{
    id: number
    shelf_code: string
    name: string
    location: string
    }>

    filters: {
        search: string | null
        category_id: number | string | null
        shelf_id: number | string | null
    }
}>()

console.log('Shelves received:', props.shelves)

const search = ref(props.filters.search ?? '')
const categoryId = ref(props.filters.category_id ?? '')
const shelfId = ref(props.filters.shelf_id ?? '')

const applyFilters = () => {
    router.get(
        '/admin/books',
        {
            search: search.value,
            category_id: categoryId.value,
            shelf_id: shelfId.value,
        },
        {
            preserveState: true,
            replace: true,
        }
    )
}

const clearFilters = () => {
    search.value = ''
    categoryId.value = ''
    shelfId.value = ''

    router.get(
        '/admin/books',
        {},
        {
            preserveState: true,
            replace: true,
        }
    )
}

const deleteBook = (id: number) => {
    if (confirm('Are you sure you want to delete this book?')) {
        router.delete(`/admin/books/${id}`)
    }
}
</script>

<template>
    <Head title="Books" />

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
                            Book Management
                        </p>

                        <div class="mt-4">
                            <AdminBackButton />
                        </div>
                    </div>

                    <Link
                        href="/admin/books/create"
                        class="bg-blue-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-blue-700"
                    >
                        + Add Book
                    </Link>

                </div>
            </div>
        </header>

        <!-- Main -->
        <main class="max-w-7xl mx-auto px-6 py-10">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <!-- Page title -->
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800">
                        Books
                    </h2>

                    <!-- Search and Filter -->
                    <div class="mt-6 p-5 bg-gray-50 rounded-lg border">

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                            <!-- Search -->
                            <div>
                                <label
                                    for="search"
                                    class="block text-sm font-semibold text-gray-700 mb-2"
                                >
                                    Search Books
                                </label>

                                <input
                                    id="search"
                                    v-model="search"
                                    type="text"
                                    placeholder="Title, ISBN, or publisher..."
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    @keyup.enter="applyFilters"
                                />
                            </div>

                            <!-- Category -->
                            <div>
                                <label
                                    for="filter_category"
                                    class="block text-sm font-semibold text-gray-700 mb-2"
                                >
                                    Category
                                </label>

                                <select
                                    id="filter_category"
                                    v-model="categoryId"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                >
                                    <option value="">
                                        All Categories
                                    </option>

                                    <option
                                        v-for="category in categories"
                                        :key="category.id"
                                        :value="category.id"
                                    >
                                        {{ category.name }}
                                    </option>
                                </select>
                            </div>

                            <!-- Shelf -->
                            <div>
                                <label
                                    for="filter_shelf"
                                    class="block text-sm font-semibold text-gray-700 mb-2"
                                >
                                    Shelf
                                </label>

                                <select
                                    id="filter_shelf"
                                    v-model="shelfId"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                >
                                    <option value="">
                                        All Shelves
                                    </option>

                                    <option
                                        v-for="shelf in shelves"
                                        :key="shelf.id"
                                        :value="shelf.id"
                                    >
                                        {{ shelf.shelf_code }} — {{ shelf.name }}
                                    </option>
                                </select>
                            </div>

                            <!-- Buttons -->
                            <div class="flex items-end gap-2">

                                <button
                                    type="button"
                                    @click="applyFilters"
                                    class="bg-blue-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-blue-700"
                                >
                                    Search
                                </button>

                                <button
                                    type="button"
                                    @click="clearFilters"
                                    class="bg-gray-200 text-gray-700 px-5 py-3 rounded-lg font-semibold hover:bg-gray-300"
                                >
                                    Clear
                                </button>

                            </div>

                        </div>

                    </div>
                </div>

                <!-- Success message -->
                <div
                    v-if="$page.props.flash?.success"
                    class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg"
                >
                    {{ $page.props.flash.success }}
                </div>

                <!-- Empty state -->
                <div
                    v-if="books.length === 0"
                    class="text-center py-12"
                >
                    <h3 class="text-xl font-semibold text-gray-700">
                        No books found
                    </h3>

                    <p class="text-gray-500 mt-2 mb-6">
                        There are currently no books in the library.
                    </p>

                    <Link
                        href="/admin/books/create"
                        class="inline-block bg-blue-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-blue-700"
                    >
                        + Add Your First Book
                    </Link>
                </div>

                <!-- Books table -->
                <div
                    v-else
                    class="overflow-x-auto"
                >
                    <table class="w-full border-collapse">

                        <thead>
                            <tr class="bg-gray-50 border-b">

                                <th class="text-left px-4 py-3 font-semibold text-gray-700">
                                    Title
                                </th>

                                <th class="text-left px-4 py-3 font-semibold text-gray-700">
                                    ISBN
                                </th>

                                <th class="text-left px-4 py-3 font-semibold text-gray-700">
                                    Category
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">
                                    Shelf
                                </th>

                                <th class="text-left px-4 py-3 font-semibold text-gray-700">
                                    Publisher
                                </th>

                                <th class="text-left px-4 py-3 font-semibold text-gray-700">
                                    Year
                                </th>

                                <th class="text-left px-4 py-3 font-semibold text-gray-700">
                                    Total
                                </th>

                                <th class="text-left px-4 py-3 font-semibold text-gray-700">
                                    Available
                                </th>

                                <th class="text-left px-4 py-3 font-semibold text-gray-700">
                                    Status
                                </th>

                                <th class="text-left px-4 py-3 font-semibold text-gray-700">
                                    Actions
                                </th>

                            </tr>
                        </thead>

                        <tbody>

                            <tr
                                v-for="book in books"
                                :key="book.id"
                                class="border-b hover:bg-gray-50"
                            >

                                <td class="px-4 py-4 font-medium text-gray-800">
                                    {{ book.title }}
                                </td>

                                <td class="px-4 py-4 text-gray-600">
                                    {{ book.isbn ?? '—' }}
                                </td>


                                <td class="px-4 py-4 text-gray-600">
                                    {{ book.category?.name ?? 'Uncategorized' }}
                                </td>

                                <!-- Shelf -->
                                <td class="px-4 py-4 text-gray-600">
                                    <div v-if="book.shelf">
                                        <p class="font-medium">
                                            {{ book.shelf.shelf_code }}
                                        </p>

                                        <p class="text-sm text-gray-500">
                                            {{ book.shelf.location }}
                                        </p>
                                    </div>

                                    <span v-else class="text-gray-400">
                                        No shelf assigned
                                    </span>
                                </td>

                                <td class="px-4 py-4 text-gray-600">
                                    {{ book.publisher ?? '—' }}
                                </td>


                                <td class="px-4 py-4 text-gray-600">
                                    {{ book.publication_year ?? '—' }}
                                </td>

                                <td class="px-4 py-4 text-gray-600">
                                    {{ book.total_copies }}
                                </td>

                                <td class="px-4 py-4 text-gray-600">
                                    {{ book.available_copies }}
                                </td>

                                <td class="px-4 py-4">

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

                                </td>

                                <td class="px-4 py-4">

                                    <div class="flex items-center gap-2">

                                        <Link
                                            :href="`/admin/books/${book.id}`"
                                            class="bg-blue-600 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700"
                                        >
                                            View
                                        </Link>

                                        <Link
                                            :href="`/admin/books/${book.id}/edit`"
                                            class="bg-yellow-500 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-600"
                                        >
                                            Edit
                                        </Link>

                                        <button
                                            type="button"
                                            @click="deleteBook(book.id)"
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