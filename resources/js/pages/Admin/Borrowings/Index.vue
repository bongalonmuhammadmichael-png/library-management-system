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
    borrowings: Array<{
        id: number
        borrowed_at: string
        due_at: string
        returned_at: string | null
        status: string
        member: {
            id: number
            member_number: string
            full_name: string
        }
        book: {
            id: number
            title: string
        }
    }>
}>()

const deleteBorrowing = (id: number) => {
    if (confirm('Are you sure you want to delete this borrowing record?')) {
        router.delete(`/admin/borrowings/${id}`)
    }
}

const returnBook = (id: number) => {
    if (confirm('Are you sure you want to return this book?')) {
        router.put(`/admin/borrowings/${id}/return`)
    }
}

</script>

<template>
    <Head title="Borrowings" />

    <div class="min-h-screen bg-gray-100">

        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <h1 class="text-2xl font-bold text-gray-800">
                    Library Management System
                </h1>

                <p class="text-gray-500 text-sm">
                    Borrowing Management
                </p>

                <div class="mt-4">
                    <AdminBackButton />
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-10">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <div class="flex items-center justify-between mb-6">

                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">
                            Borrowings
                        </h2>

                        <p class="text-gray-500 mt-2">
                            Manage borrowed books and returns.
                        </p>
                    </div>

                    <Link
                        href="/admin/borrowings/create"
                        class="bg-blue-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-blue-700"
                    >
                        + Borrow Book
                    </Link>

                </div>

                <div
                    v-if="page.props.flash?.success"
                    class="mb-6 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg"
                >
                    {{ page.props.flash.success }}
                </div>

                <div
                    v-if="page.props.flash?.error"
                    class="mb-6 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg"
                >
                    {{ page.props.flash.error }}
                </div>

                <div
                    v-if="borrowings.length === 0"
                    class="text-center py-12"
                >
                    <h3 class="text-xl font-semibold text-gray-700">
                        No borrowing records yet
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Start by borrowing a book.
                    </p>
                </div>

                <div v-else class="overflow-x-auto">

                    <table class="w-full border-collapse">

                        <thead>
                            <tr class="bg-gray-100">

                                <th class="border border-gray-300 px-4 py-4 text-left">
                                    Member
                                </th>

                                <th class="border border-gray-300 px-4 py-4 text-left">
                                    Book
                                </th>

                                <th class="border border-gray-300 px-4 py-4 text-left">
                                    Borrowed
                                </th>

                                <th class="border border-gray-300 px-4 py-4 text-left">
                                    Due
                                </th>

                                <th class="border border-gray-300 px-4 py-4 text-left">
                                    Returned
                                </th>

                                <th class="border border-gray-300 px-4 py-4 text-center">
                                    Status
                                </th>

                                <th class="border border-gray-300 px-4 py-4 text-center">
                                    Actions
                                </th>

                            </tr>
                        </thead>

                        <tbody>

                            <tr
                                v-for="borrowing in borrowings"
                                :key="borrowing.id"
                                class="hover:bg-gray-50"
                            >

                                <td class="border border-gray-300 px-4 py-4">
                                    <p class="font-semibold">
                                        {{ borrowing.member.member_number }}
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        {{ borrowing.member.full_name }}
                                    </p>
                                </td>

                                <td class="border border-gray-300 px-4 py-4 font-semibold">
                                    {{ borrowing.book.title }}
                                </td>

                                <td class="border border-gray-300 px-4 py-4">
                                    {{ borrowing.borrowed_at }}
                                </td>

                                <td class="border border-gray-300 px-4 py-4">
                                    {{ borrowing.due_at }}
                                </td>

                                <td class="border border-gray-300 px-4 py-4">
                                    {{ borrowing.returned_at ?? 'Not returned' }}
                                </td>

                                <td class="border border-gray-300 px-4 py-4 text-center">

                                    <span
                                        v-if="borrowing.status === 'borrowed'"
                                        class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700"
                                    >
                                        Borrowed
                                    </span>

                                    <span
                                        v-else-if="borrowing.status === 'overdue'"
                                        class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700"
                                    >
                                        Overdue
                                    </span>

                                    <span
                                        v-else-if="borrowing.status === 'returned'"
                                        class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700"
                                    >
                                        Returned
                                    </span>

                                    <span
                                        v-else
                                        class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-700"
                                    >
                                        {{ borrowing.status }}
                                    </span>

                                </td>

                                <td class="border border-gray-300 px-4 py-4">

                                    <div class="flex flex-col items-center gap-2">

                                        <Link
                                            :href="`/admin/borrowings/${borrowing.id}`"
                                            class="w-24 text-center bg-blue-600 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700"
                                        >
                                            View
                                        </Link>

                                        <button
                                            v-if="borrowing.status === 'borrowed'"
                                            type="button"
                                            @click="returnBook(borrowing.id)"
                                            class="w-24 bg-green-600 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-green-700"
                                        >
                                            Return
                                        </button>

                                        <button
                                            type="button"
                                            @click="deleteBorrowing(borrowing.id)"
                                            class="w-24 bg-red-600 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-red-700"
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