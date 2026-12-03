<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'

defineProps<{
    stats: {
        total_books: number
        total_members: number
        borrowed_books: number
        overdue_books: number
    }
}>()

const logout = () => {
    router.post('/logout')
}

</script>

<template>
    <Head title="Admin Dashboard" />

    <div class="min-h-screen bg-gray-100">

        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <h1 class="text-2xl font-bold text-gray-800">
                    Library Management System
                </h1>

                <div class="flex items-center justify-between">
                    <p class="text-gray-500 text-sm">
                        Admin Dashboard
                    </p>

                    <button
                        type="button"
                        @click="logout"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700"
                    >
                        Logout
                    </button>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-10">

            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800">
                    Dashboard
                </h2>

                <p class="text-gray-500 mt-2">
                    Overview of your library.
                </p>
            </div>

            <!-- Statistics -->

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                <!-- Total Books -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-500">
                                Total Books
                            </p>

                            <p class="text-4xl font-bold text-gray-800 mt-2">
                                {{ stats.total_books }}
                            </p>
                        </div>

                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="h-7 w-7"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4.5 5.25A2.25 2.25 0 0 1 6.75 3h10.5A2.25 2.25 0 0 1 19.5 5.25v13.5A2.25 2.25 0 0 1 17.25 21H6.75A2.25 2.25 0 0 1 4.5 18.75V5.25Z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8.25 7.5h7.5m-7.5 4.5h7.5m-7.5 4.5h4.5"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Members -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-500">
                                Total Members
                            </p>

                            <p class="text-4xl font-bold text-gray-800 mt-2">
                                {{ stats.total_members }}
                            </p>
                        </div>

                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 text-purple-600"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="h-7 w-7"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15 19.125a6.375 6.375 0 0 0-12 0"
                                />
                                <circle
                                    cx="9"
                                    cy="7.5"
                                    r="3"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15.75 11.25a3 3 0 1 0 0-6"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M18.75 18a5.25 5.25 0 0 0-4.5-5.19"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Currently Borrowed -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-500">
                                Currently Borrowed
                            </p>

                            <p class="text-4xl font-bold text-gray-800 mt-2">
                                {{ stats.borrowed_books }}
                            </p>
                        </div>

                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-green-600"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="h-7 w-7"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 4.5h9.75A2.25 2.25 0 0 1 18 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 17.25V6.75A2.25 2.25 0 0 1 6 4.5Z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8.25 8.25h6m-6 3.75h6m-6 3.75h3.75"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Overdue -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-500">
                                Overdue
                            </p>

                            <p class="text-4xl font-bold text-gray-800 mt-2">
                                {{ stats.overdue_books }}
                            </p>
                        </div>

                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-100 text-red-600"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="h-7 w-7"
                            >
                                <circle
                                    cx="12"
                                    cy="12"
                                    r="8.25"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 7.5v5.25l3 1.75"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Quick Actions -->

            <div class="bg-white rounded-xl shadow-sm p-8">

                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    Quick Actions
                </h3>

                <div class="flex flex-wrap gap-4">

                    <Link
                        href="/admin/books"
                        class="bg-blue-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-blue-700"
                    >
                        Manage Books
                    </Link>

                    <Link
                        href="/admin/members"
                        class="bg-purple-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-purple-700"
                    >
                        Manage Members
                    </Link>

                    <Link
                        href="/admin/borrowings/create"
                        class="bg-green-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-green-700"
                    >
                        Borrow Book
                    </Link>

                    <Link
                        href="/admin/borrowings"
                        class="bg-orange-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-orange-700"
                    >
                        View Borrowings
                    </Link>

                    <!-- Categories -->
                    <Link
                        href="/admin/categories"
                        class="bg-cyan-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-cyan-700"
                    >
                        Categories
                    </Link>

                    <!-- Authors -->
                    <Link
                        href="/admin/authors"
                        class="bg-indigo-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-indigo-700"
                    >
                        Authors
                    </Link>

                    <!-- Shelves -->
                    <Link
                        href="/admin/shelves"
                        class="bg-amber-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-amber-700"
                    >
                        Shelves
                    </Link>

                    <!-- Employees -->
                    <Link
                        href="/admin/employees"
                        class="bg-red-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-red-700"
                    >
                        Employees
                    </Link>

                </div>

            </div>

        </main>

    </div>
</template>