<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps<{
    members: Array<{
        id: number
        member_number: string
        full_name: string
        email: string | null
    }>
    books: Array<{
        id: number
        title: string
        isbn: string | null
        available_copies: number
        author?: {
            first_name: string
            last_name: string
        } | null
        category?: {
            name: string
        } | null
        shelf?: {
            shelf_code: string
            name: string
        } | null
    }>
}>()

const today = new Date().toISOString().split('T')[0]

const form = useForm({
    member_id: '',
    book_id: '',
    borrowed_at: today,
    due_at: '',
    notes: '',
})

const submit = () => {
    form.post('/employee/borrowings')
}
</script>

<template>
    <Head title="Borrow Book" />

    <div class="min-h-screen bg-gray-100">
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">
                            Library Management System
                        </h1>

                        <p class="text-gray-500 text-sm">
                            Employee — Borrow Book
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

        <main class="max-w-4xl mx-auto px-6 py-8">
            <div class="rounded-xl bg-white p-8 shadow">
                <div class="mb-6">
                    <h2 class="text-3xl font-bold text-gray-800">
                        Borrow Book
                    </h2>

                    <p class="mt-1 text-gray-500">
                        Process a book borrowing transaction.
                    </p>
                </div>

                <form @submit.prevent="submit" class="space-y-6">

                    <!-- Member -->
                    <div>
                        <label
                            for="member_id"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Member
                        </label>

                        <select
                            id="member_id"
                            v-model="form.member_id"
                            class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
                        >
                            <option value="">
                                Select a member
                            </option>

                            <option
                                v-for="member in props.members"
                                :key="member.id"
                                :value="member.id"
                            >
                                {{ member.member_number }} —
                                {{ member.full_name }}
                            </option>
                        </select>

                        <p
                            v-if="form.errors.member_id"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.member_id }}
                        </p>
                    </div>

                    <!-- Book -->
                    <div>
                        <label
                            for="book_id"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Book
                        </label>

                        <select
                            id="book_id"
                            v-model="form.book_id"
                            class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
                        >
                            <option value="">
                                Select an available book
                            </option>

                            <option
                                v-for="book in props.books"
                                :key="book.id"
                                :value="book.id"
                            >
                                {{ book.title }}
                                — Available:
                                {{ book.available_copies }}
                            </option>
                        </select>

                        <p
                            v-if="form.errors.book_id"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.book_id }}
                        </p>
                    </div>

                    <!-- Borrowed Date -->
                    <div>
                        <label
                            for="borrowed_at"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Borrowed Date
                        </label>

                        <input
                            id="borrowed_at"
                            v-model="form.borrowed_at"
                            type="date"
                            class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
                        />

                        <p
                            v-if="form.errors.borrowed_at"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.borrowed_at }}
                        </p>
                    </div>

                    <!-- Due Date -->
                    <div>
                        <label
                            for="due_at"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Due Date
                        </label>

                        <input
                            id="due_at"
                            v-model="form.due_at"
                            type="date"
                            class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
                        />

                        <p
                            v-if="form.errors.due_at"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.due_at }}
                        </p>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label
                            for="notes"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Notes
                        </label>

                        <textarea
                            id="notes"
                            v-model="form.notes"
                            rows="4"
                            placeholder="Optional notes..."
                            class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
                        ></textarea>

                        <p
                            v-if="form.errors.notes"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.notes }}
                        </p>
                    </div>

                    <!-- Submit -->
                    <div class="flex items-center justify-end gap-3">
                        <Link
                            href="/dashboard"
                            class="rounded-lg bg-gray-200 px-5 py-3 font-medium text-gray-700 transition hover:bg-gray-300"
                        >
                            Cancel
                        </Link>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-lg bg-green-600 px-6 py-3 font-medium text-white transition hover:bg-green-700 disabled:opacity-50"
                        >
                            {{
                                form.processing
                                    ? 'Processing...'
                                    : 'Borrow Book'
                            }}
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</template>