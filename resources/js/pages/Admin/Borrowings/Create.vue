<script setup lang="ts">
import AdminBackButton from '@/Components/AdminBackButton.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

defineProps<{
    members: Array<{
        id: number
        member_number: string
        full_name: string
    }>
    books: Array<{
        id: number
        title: string
        isbn: string | null
        available_copies: number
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
    form.post('/admin/borrowings')
}
</script>

<template>
    <Head title="Borrow Book" />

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
                            Borrow Book
                        </h2>

                        <p class="text-gray-500 mt-2">
                            Record a new book borrowing.
                        </p>
                    </div>

                    <Link
                        href="/admin/borrowings"
                        class="bg-gray-200 text-gray-700 px-5 py-3 rounded-lg font-semibold hover:bg-gray-300"
                    >
                        Back
                    </Link>

                </div>

                <form @submit.prevent="submit" class="space-y-6">

                    <!-- Member -->
                    <div>
                        <label
                            for="member_id"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Member
                        </label>

                        <select
                            id="member_id"
                            v-model="form.member_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        >
                            <option value="">
                                Select Member
                            </option>

                            <option
                                v-for="member in members"
                                :key="member.id"
                                :value="member.id"
                            >
                                {{ member.member_number }} — {{ member.full_name }}
                            </option>
                        </select>

                        <p
                            v-if="form.errors.member_id"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ form.errors.member_id }}
                        </p>
                    </div>

                    <!-- Book -->
                    <div>
                        <label
                            for="book_id"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Book
                        </label>

                        <select
                            id="book_id"
                            v-model="form.book_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        >
                            <option value="">
                                Select Book
                            </option>

                            <option
                                v-for="book in books"
                                :key="book.id"
                                :value="book.id"
                            >
                                {{ book.title }}
                                — Available: {{ book.available_copies }}
                            </option>
                        </select>

                        <p
                            v-if="form.errors.book_id"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ form.errors.book_id }}
                        </p>
                    </div>

                    <!-- Borrowed Date -->
                    <div>
                        <label
                            for="borrowed_at"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Borrowed Date
                        </label>

                        <input
                            id="borrowed_at"
                            v-model="form.borrowed_at"
                            type="date"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        />

                        <p
                            v-if="form.errors.borrowed_at"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ form.errors.borrowed_at }}
                        </p>
                    </div>

                    <!-- Due Date -->
                    <div>
                        <label
                            for="due_at"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Due Date
                        </label>

                        <input
                            id="due_at"
                            v-model="form.due_at"
                            type="date"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        />

                        <p
                            v-if="form.errors.due_at"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ form.errors.due_at }}
                        </p>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label
                            for="notes"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Notes
                        </label>

                        <textarea
                            id="notes"
                            v-model="form.notes"
                            rows="3"
                            placeholder="Optional notes..."
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        ></textarea>

                        <p
                            v-if="form.errors.notes"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ form.errors.notes }}
                        </p>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-3 pt-4">

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Saving...' : 'Borrow Book' }}
                        </button>

                        <Link
                            href="/admin/borrowings"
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