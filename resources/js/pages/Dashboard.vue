<script setup lang="ts">
    import { Head, Link, router } from '@inertiajs/vue3'

    const logout = () => {
        router.post('/logout')
    }
</script>

<template>
    <Head title="Employee Dashboard" />

    <div class="min-h-screen bg-gray-100">

        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Library Management System
                    </h1>

                    <p class="text-gray-500 text-sm">
                        Employee Dashboard
                    </p>
                </div>

                <button
                    @click="logout"
                    class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700"
                >
                    Logout
                </button>

            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-6 py-10">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <h2 class="text-3xl font-bold text-gray-800 mb-3">
                    Welcome to the Library Management System
                </h2>

                <p class="text-gray-600 mb-8">
                    You are logged in as an employee.
                </p>

                <!-- Dashboard Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- Search Books -->
                    <Link
                        href="/employee/books"
                        class="group block rounded-xl border border-gray-300 p-6 transition hover:bg-gray-50 cursor-pointer"
                    >
                        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100 text-blue-700 transition group-hover:bg-blue-200">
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
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.197 5.197a7.5 7.5 0 0 0 10.606 10.606Z"
                                />
                            </svg>
                        </div>

                        <h2 class="text-xl font-semibold text-gray-800">
                            Search Books
                        </h2>

                        <p class="mt-2 text-gray-500">
                            Find books and check their availability.
                        </p>
                    </Link>


                    <!-- Borrow Books -->
                    <Link
                        href="/employee/borrowings/create"
                        class="group block rounded-xl border border-gray-300 p-6 transition hover:bg-gray-50 cursor-pointer"
                    >
                        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-lg bg-green-100 text-green-700 transition group-hover:bg-green-200">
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
                                    d="M12 6.75v10.5m-5.25-5.25h10.5"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M19.5 4.5h-15A1.5 1.5 0 0 0 3 6v12a1.5 1.5 0 0 0 1.5 1.5h15A1.5 1.5 0 0 0 21 18V6a1.5 1.5 0 0 0-1.5-1.5Z"
                                />
                            </svg>
                        </div>

                        <h2 class="text-xl font-semibold text-gray-800">
                            Borrow Books
                        </h2>

                        <p class="mt-2 text-gray-500">
                            Manage permitted borrowing transactions.
                        </p>
                    </Link>


                    <!-- Return Books -->
                    <Link
                        href="/employee/borrowings"
                        class="group block rounded-xl border border-gray-300 p-6 transition hover:bg-gray-50 cursor-pointer"
                    >
                        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-lg bg-orange-100 text-orange-700 transition group-hover:bg-orange-200">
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
                                    d="M9 15 6 12m0 0 3-3m-3 3h8.25A3.75 3.75 0 0 0 18 8.25V6"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15 9 18 12m0 0-3 3m3-3H9.75A3.75 3.75 0 0 0 6 15.75V18"
                                />
                            </svg>
                        </div>

                        <h2 class="text-xl font-semibold text-gray-800">
                            Return Books
                        </h2>

                        <p class="mt-2 text-gray-500">
                            Process returned library books.
                        </p>
                    </Link>

                </div>

            </div>

        </main>

    </div>
</template>