<script setup lang="ts">
import AdminBackButton from '@/Components/AdminBackButton.vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'

const page = usePage<{
    flash: {
        success?: string
        error?: string
    }
}>()

const props = defineProps<{
    members: Array<{
        id: number
        member_number: string
        full_name: string
        email: string | null
        phone: string | null
        address: string | null
        is_active: boolean
    }>
    filters: {
        search: string | null
    }
}>()

const search = props.filters.search ?? ''

const searchMembers = () => {
    router.get('/admin/members', {
        search,
    }, {
        preserveState: true,
        preserveScroll: true,
    })
}

const clearSearch = () => {
    router.get('/admin/members', {}, {
        preserveState: true,
        preserveScroll: true,
    })
}

const deleteMember = (id: number) => {
    if (confirm('Are you sure you want to delete this member?')) {
        router.delete(`/admin/members/${id}`)
    }
}
</script>

<template>
    <Head title="Members" />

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

        <main class="max-w-7xl mx-auto px-6 py-10">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <div class="flex items-center justify-between mb-6">

                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">
                            Members
                        </h2>

                        <p class="text-gray-500 mt-2">
                            Manage library members.
                        </p>
                    </div>

                    <Link
                        href="/admin/members/create"
                        class="bg-blue-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-blue-700"
                    >
                        + Add Member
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

                <!-- Search -->
                <div class="mb-6 flex gap-3">

                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search member number, name, email, or phone..."
                        class="flex-1 border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        @keyup.enter="searchMembers"
                    />

                    <button
                        type="button"
                        @click="searchMembers"
                        class="bg-blue-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-blue-700"
                    >
                        Search
                    </button>

                    <button
                        type="button"
                        @click="clearSearch"
                        class="bg-gray-200 text-gray-700 px-5 py-3 rounded-lg font-semibold hover:bg-gray-300"
                    >
                        Clear
                    </button>

                </div>

                <!-- Empty -->
                <div
                    v-if="members.length === 0"
                    class="text-center py-12"
                >
                    <h3 class="text-xl font-semibold text-gray-700">
                        No members found
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Add your first library member.
                    </p>
                </div>

                <!-- Table -->
                <div v-else class="overflow-x-auto">

                    <table class="w-full border-collapse">

                        <thead>
                            <tr class="bg-gray-100">

                                <th class="border border-gray-300 px-4 py-4 text-left">
                                    Member No.
                                </th>

                                <th class="border border-gray-300 px-4 py-4 text-left">
                                    Full Name
                                </th>

                                <th class="border border-gray-300 px-4 py-4 text-left">
                                    Email
                                </th>

                                <th class="border border-gray-300 px-4 py-4 text-left">
                                    Phone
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
                                v-for="member in members"
                                :key="member.id"
                                class="hover:bg-gray-50"
                            >

                                <td class="border border-gray-300 px-4 py-4 font-semibold">
                                    {{ member.member_number }}
                                </td>

                                <td class="border border-gray-300 px-4 py-4">
                                    {{ member.full_name }}
                                </td>

                                <td class="border border-gray-300 px-4 py-4 text-gray-600">
                                    {{ member.email ?? 'Not provided' }}
                                </td>

                                <td class="border border-gray-300 px-4 py-4 text-gray-600">
                                    {{ member.phone ?? 'Not provided' }}
                                </td>

                                <td class="border border-gray-300 px-4 py-4 text-center">

                                    <span
                                        v-if="member.is_active"
                                        class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700"
                                    >
                                        Active
                                    </span>

                                    <span
                                        v-else
                                        class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-600"
                                    >
                                        Inactive
                                    </span>

                                </td>

                                <td class="border border-gray-300 px-4 py-4">

                                    <div class="flex flex-col items-center gap-2">

                                        <Link
                                            :href="`/admin/members/${member.id}`"
                                            class="w-24 text-center bg-blue-600 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700"
                                        >
                                            View
                                        </Link>

                                        <Link
                                            :href="`/admin/members/${member.id}/edit`"
                                            class="w-24 text-center bg-yellow-500 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-600"
                                        >
                                            Edit
                                        </Link>

                                        <button
                                            type="button"
                                            @click="deleteMember(member.id)"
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