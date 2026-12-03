<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3'

const page = usePage<{
    flash?: {
        success?: string
        error?: string
    }
}>()

const props = defineProps<{
    borrowings: Array<{
        id: number
        borrowed_at: string
        due_at: string
        status: string
        member: {
            member_number: string
            full_name: string
        }
        book: {
            id: number
            title: string
            isbn: string | null
        }
    }>
}>()

const returnBook = (id: number) => {
    if (confirm('Are you sure you want to return this book?')) {
        router.put(`/employee/borrowings/${id}/return`)
    }
}
</script>

<template>
    <Head title="Return Books" />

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
                            Employee — Return Books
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
                        Return Books
                    </h2>

                    <p class="mt-1 text-gray-500">
                        Process returned library books.
                    </p>

                </div>

                <!-- Success Message -->
                <div
                    v-if="page.props.flash?.success"
                    class="mb-6 rounded-lg border border-green-200 bg-green-50 px-5 py-4 text-green-700"
                >
                    {{ page.props.flash.success }}
                </div>

                <!-- Error Message -->
                <div
                    v-if="page.props.flash?.error"
                    class="mb-6 rounded-lg border border-red-200 bg-red-50 px-5 py-4 text-red-700"
                >
                    {{ page.props.flash.error }}
                </div>


                <!-- Borrowings Table -->
                <div class="overflow-x-auto">

                    <table class="w-full border-collapse">

                        <thead>
                            <tr class="border-b bg-gray-50 text-left">

                                <th class="px-4 py-4 font-semibold text-gray-700">
                                    Member
                                </th>

                                <th class="px-4 py-4 font-semibold text-gray-700">
                                    Book
                                </th>

                                <th class="px-4 py-4 font-semibold text-gray-700">
                                    Borrowed Date
                                </th>

                                <th class="px-4 py-4 font-semibold text-gray-700">
                                    Due Date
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
                                v-for="borrowing in props.borrowings"
                                :key="borrowing.id"
                                class="border-b transition hover:bg-gray-50"
                            >

                                <!-- Member -->
                                <td class="px-4 py-4">

                                    <p class="font-medium text-gray-800">
                                        {{ borrowing.member.full_name }}
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        {{ borrowing.member.member_number }}
                                    </p>

                                </td>


                                <!-- Book -->
                                <td class="px-4 py-4">

                                    <p class="font-medium text-gray-800">
                                        {{ borrowing.book.title }}
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        ISBN:
                                        {{ borrowing.book.isbn ?? '—' }}
                                    </p>

                                </td>


                                <!-- Borrowed Date -->
                                <td class="px-4 py-4 text-gray-600">
                                    {{ borrowing.borrowed_at }}
                                </td>


                                <!-- Due Date -->
                                <td class="px-4 py-4 text-gray-600">
                                    {{ borrowing.due_at }}
                                </td>


                                <!-- Status -->
                                <td class="px-4 py-4">

                                    <span
                                        class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-700"
                                    >
                                        Borrowed
                                    </span>

                                </td>


                                <!-- Action -->
                                <td class="px-4 py-4">

                                    <button
                                        type="button"
                                        @click="returnBook(borrowing.id)"
                                        class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700"
                                    >
                                        Return Book
                                    </button>

                                </td>

                            </tr>


                            <!-- No Active Borrowings -->
                            <tr v-if="props.borrowings.length === 0">

                                <td
                                    colspan="6"
                                    class="px-4 py-12 text-center"
                                >

                                    <p class="text-lg font-medium text-gray-700">
                                        No active borrowings
                                    </p>

                                    <p class="mt-1 text-gray-500">
                                        There are currently no books to return.
                                    </p>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>


                <!-- Bottom Action -->
                <div class="mt-6 border-t border-gray-200 pt-6">

                    <Link
                        href="/dashboard"
                        class="inline-flex rounded-lg bg-gray-200 px-5 py-3 font-medium text-gray-700 transition hover:bg-gray-300"
                    >
                        ← Back to Dashboard
                    </Link>

                </div>

            </div>

        </main>

    </div>
</template>