<script setup lang="ts">
import AdminBackButton from '@/Components/AdminBackButton.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps<{
    categories: Array<{
        id: number
        name: string
    }>

    authors: Array<{
        id: number
        first_name: string
        last_name: string
    }>

    shelves: Array<{
        id: number
        shelf_code: string
        name: string
        location: string
    }>
}>()

const form = useForm({
    category_id: '',
    author_id: '',
    shelf_id: '',
    title: '',
    isbn: '',
    description: '',
    publisher: '',
    publication_year: '',
    total_copies: 1,
    available_copies: 1,
})

const submit = () => {
    form.post('/admin/books')
}
</script>

<template>
    <Head title="Add Book" />

    <div class="min-h-screen bg-gray-100">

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

        <main class="max-w-4xl mx-auto px-6 py-10">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800">
                        Add Book
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Add a new book to the library collection.
                    </p>
                </div>

                <form @submit.prevent="submit">

                    <!-- Category -->
                    <div class="mb-6">
                        <label
                            for="category_id"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Category
                        </label>

                        <select
                            id="category_id"
                            v-model="form.category_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="">
                                Select a category
                            </option>

                            <option
                                v-for="category in categories"
                                :key="category.id"
                                :value="category.id"
                            >
                                {{ category.name }}
                            </option>
                        </select>

                        <p
                            v-if="form.errors.category_id"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.category_id }}
                        </p>
                    </div>

                    <!-- Author -->
                    <div class="mb-6">

                        <label
                            for="author_id"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Author
                        </label>

                        <select
                            id="author_id"
                            v-model="form.author_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >

                            <option value="">
                                Select an author
                            </option>

                            <option
                                v-for="author in authors"
                                :key="author.id"
                                :value="author.id"
                            >
                                {{ author.first_name }} {{ author.last_name }}
                            </option>

                        </select>

                        <p
                            v-if="form.errors.author_id"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.author_id }}
                        </p>

                    </div>

                    <!-- Shelf -->
                    <div>
                        <label
                            for="shelf_id"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Shelf
                        </label>

                        <select
                            id="shelf_id"
                            v-model="form.shelf_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                            <option value="">No shelf assigned</option>

                            <option
                                v-for="shelf in shelves"
                                :key="shelf.id"
                                :value="shelf.id"
                            >
                                {{ shelf.shelf_code }} — {{ shelf.name }} ({{ shelf.location }})
                            </option>
                        </select>

                        <p
                            v-if="form.errors.shelf_id"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ form.errors.shelf_id }}
                        </p>
                    </div>

                    <br>

                    <!-- Title -->
                    <div class="mb-6">
                        <label
                            for="title"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Book Title
                        </label>

                        <input
                            id="title"
                            v-model="form.title"
                            type="text"
                            placeholder="e.g. PHP for Beginners"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        <p
                            v-if="form.errors.title"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.title }}
                        </p>
                    </div>

                    <!-- ISBN -->
                    <div class="mb-6">
                        <label
                            for="isbn"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            ISBN
                        </label>

                        <input
                            id="isbn"
                            v-model="form.isbn"
                            type="text"
                            placeholder="e.g. 9780132350884"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        <p
                            v-if="form.errors.isbn"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.isbn }}
                        </p>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <label
                            for="description"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Description
                        </label>

                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="4"
                            placeholder="Describe the book..."
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        ></textarea>

                        <p
                            v-if="form.errors.description"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.description }}
                        </p>
                    </div>

                    <!-- Publisher -->
                    <div class="mb-6">
                        <label
                            for="publisher"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Publisher
                        </label>

                        <input
                            id="publisher"
                            v-model="form.publisher"
                            type="text"
                            placeholder="e.g. O'Reilly Media"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        <p
                            v-if="form.errors.publisher"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.publisher }}
                        </p>
                    </div>

                    <!-- Publication Year -->
                    <div class="mb-6">
                        <label
                            for="publication_year"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Publication Year
                        </label>

                        <input
                            id="publication_year"
                            v-model="form.publication_year"
                            type="number"
                            min="1000"
                            max="2100"
                            placeholder="e.g. 2025"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        <p
                            v-if="form.errors.publication_year"
                            class="text-red-600 text-sm mt-2"
                        >
                            {{ form.errors.publication_year }}
                        </p>
                    </div>

                    <!-- Copies -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                        <div>
                            <label
                                for="total_copies"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Total Copies
                            </label>

                            <input
                                id="total_copies"
                                v-model="form.total_copies"
                                type="number"
                                min="1"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            />

                            <p
                                v-if="form.errors.total_copies"
                                class="text-red-600 text-sm mt-2"
                            >
                                {{ form.errors.total_copies }}
                            </p>
                        </div>

                        <div>
                            <label
                                for="available_copies"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Available Copies
                            </label>

                            <input
                                id="available_copies"
                                v-model="form.available_copies"
                                type="number"
                                min="0"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            />

                            <p
                                v-if="form.errors.available_copies"
                                class="text-red-600 text-sm mt-2"
                            >
                                {{ form.errors.available_copies }}
                            </p>
                        </div>

                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-4">

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Saving...' : 'Save Book' }}
                        </button>

                        <Link
                            href="/admin/books"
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