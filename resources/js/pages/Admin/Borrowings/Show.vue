<script setup lang="ts">
import AdminBackButton from '@/Components/AdminBackButton.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps<{
    borrowing: {
        id: number
        borrowed_at: string
        due_at: string
        returned_at: string | null
        status: string
        notes: string | null
        member: {
            member_number: string
            full_name: string
            email: string | null
            phone: string | null
        }
        book: {
            title: string
            isbn: string | null
        }
    }
}>()
</script>

<template>
    <Head title="Borrowing Details" />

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

        <main class="max-w-3xl mx-auto px-6 py-10">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <div class="flex items-center justify-between mb-8">

                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">
                            Borrowing Details
                        </h2>

                        <p class="text-gray-500 mt-2">
                            View borrowing transaction information.
                        </p>
                    </div>

                    <Link
                        href="/admin/borrowings"
                        class="bg-gray-200 text-gray-700 px-5 py-3 rounded-lg font-semibold hover:bg-gray-300"
                    >
                        Back
                    </Link>

                </div>

                <div class="space-y-6">

                    <!-- Member -->
                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Member
                        </p>

                        <p class="text-lg font-bold text-gray-800 mt-1">
                            {{ borrowing.member.member_number }}
                            — {{ borrowing.member.full_name }}
                        </p>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ borrowing.member.email ?? 'No email' }}
                            <span v-if="borrowing.member.phone">
                                · {{ borrowing.member.phone }}
                            </span>
                        </p>
                    </div>

                    <!-- Book -->
                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Book
                        </p>

                        <p class="text-lg font-bold text-gray-800 mt-1">
                            {{ borrowing.book.title }}
                        </p>

                        <p class="text-sm text-gray-500 mt-1">
                            ISBN: {{ borrowing.book.isbn ?? 'Not provided' }}
                        </p>
                    </div>

                    <!-- Dates -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div class="border rounded-lg p-4">
                            <p class="text-sm text-gray-500">
                                Borrowed
                            </p>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ borrowing.borrowed_at }}
                            </p>
                        </div>

                        <div class="border rounded-lg p-4">
                            <p class="text-sm text-gray-500">
                                Due
                            </p>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ borrowing.due_at }}
                            </p>
                        </div>

                        <div class="border rounded-lg p-4">
                            <p class="text-sm text-gray-500">
                                Returned
                            </p>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ borrowing.returned_at ?? 'Not returned' }}
                            </p>
                        </div>

                    </div>

                    <!-- Status -->
                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Status
                        </p>

                        <span
                            v-if="borrowing.status === 'borrowed'"
                            class="inline-flex mt-2 px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700"
                        >
                            Borrowed
                        </span>

                        <span
                            v-else-if="borrowing.status === 'returned'"
                            class="inline-flex mt-2 px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700"
                        >
                            Returned
                        </span>

                        <span
                            v-else
                            class="inline-flex mt-2 px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700"
                        >
                            {{ borrowing.status }}
                        </span>
                    </div>

                    <!-- Notes -->
                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Notes
                        </p>

                        <p class="text-gray-700 mt-1">
                            {{ borrowing.notes ?? 'No notes' }}
                        </p>
                    </div>

                    <div class="border-t pt-6">

                        <Link
                            href="/admin/borrowings"
                            class="bg-gray-200 text-gray-700 px-5 py-3 rounded-lg font-semibold hover:bg-gray-300"
                        >
                            Back to Borrowings
                        </Link>

                    </div>

                </div>

            </div>

        </main>

    </div>
</template>