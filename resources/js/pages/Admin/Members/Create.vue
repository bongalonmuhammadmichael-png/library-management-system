<script setup lang="ts">
import AdminBackButton from '@/Components/AdminBackButton.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
    member_number: '',
    full_name: '',
    email: '',
    phone: '',
    address: '',
    is_active: true,
})

const submit = () => {
    form.post('/admin/members')
}
</script>

<template>
    <Head title="Add Member" />

    <div class="min-h-screen bg-gray-100">

        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <h1 class="text-2xl font-bold text-gray-800">
                    Library Management System
                </h1>

                <p class="text-gray-500 text-sm">
                    Member Management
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
                            Add Member
                        </h2>

                        <p class="text-gray-500 mt-2">
                            Add a new library member.
                        </p>
                    </div>

                    <Link
                        href="/admin/members"
                        class="bg-gray-200 text-gray-700 px-5 py-3 rounded-lg font-semibold hover:bg-gray-300"
                    >
                        Back
                    </Link>
                </div>

                <form @submit.prevent="submit" class="space-y-6">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Member Number
                        </label>

                        <input
                            v-model="form.member_number"
                            type="text"
                            placeholder="e.g. MEM-001"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        />

                        <p
                            v-if="form.errors.member_number"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ form.errors.member_number }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Full Name
                        </label>

                        <input
                            v-model="form.full_name"
                            type="text"
                            placeholder="Enter full name"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        />

                        <p
                            v-if="form.errors.full_name"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ form.errors.full_name }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Email
                        </label>

                        <input
                            v-model="form.email"
                            type="email"
                            placeholder="Enter email"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        />

                        <p
                            v-if="form.errors.email"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ form.errors.email }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Phone
                        </label>

                        <input
                            v-model="form.phone"
                            type="text"
                            placeholder="Enter phone number"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        />

                        <p
                            v-if="form.errors.phone"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ form.errors.phone }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Address
                        </label>

                        <textarea
                            v-model="form.address"
                            rows="3"
                            placeholder="Enter address"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        ></textarea>

                        <p
                            v-if="form.errors.address"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ form.errors.address }}
                        </p>
                    </div>

                    <div>
                        <label class="flex items-center gap-3">
                            <input
                                v-model="form.is_active"
                                type="checkbox"
                                class="w-5 h-5"
                            />

                            <span class="font-semibold text-gray-700">
                                Active Member
                            </span>
                        </label>
                    </div>

                    <div class="flex gap-3 pt-4">

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Saving...' : 'Save Member' }}
                        </button>

                        <Link
                            href="/admin/members"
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