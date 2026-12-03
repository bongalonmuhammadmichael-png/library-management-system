<script setup lang="ts">
import AdminBackButton from '@/Components/AdminBackButton.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps<{
    member: {
        id: number
        member_number: string
        full_name: string
        email: string | null
        phone: string | null
        address: string | null
        is_active: boolean
    }
}>()
</script>

<template>
    <Head title="Member Details" />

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
                            Member Details
                        </h2>

                        <p class="text-gray-500 mt-2">
                            View member information.
                        </p>
                    </div>

                    <Link
                        href="/admin/members"
                        class="bg-gray-200 text-gray-700 px-5 py-3 rounded-lg font-semibold hover:bg-gray-300"
                    >
                        Back
                    </Link>

                </div>

                <div class="space-y-6">

                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Member Number
                        </p>

                        <p class="text-xl font-bold text-gray-800 mt-1">
                            {{ member.member_number }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Full Name
                        </p>

                        <p class="text-lg text-gray-800 mt-1">
                            {{ member.full_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Email
                        </p>

                        <p class="text-gray-800 mt-1">
                            {{ member.email ?? 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Phone
                        </p>

                        <p class="text-gray-800 mt-1">
                            {{ member.phone ?? 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Address
                        </p>

                        <p class="text-gray-800 mt-1">
                            {{ member.address ?? 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Status
                        </p>

                        <span
                            v-if="member.is_active"
                            class="inline-flex mt-2 px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700"
                        >
                            Active
                        </span>

                        <span
                            v-else
                            class="inline-flex mt-2 px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-600"
                        >
                            Inactive
                        </span>
                    </div>

                    <div class="border-t pt-6 flex gap-3">

                        <Link
                            :href="`/admin/members/${member.id}/edit`"
                            class="bg-yellow-500 text-white px-5 py-3 rounded-lg font-semibold hover:bg-yellow-600"
                        >
                            Edit Member
                        </Link>

                        <Link
                            href="/admin/members"
                            class="bg-gray-200 text-gray-700 px-5 py-3 rounded-lg font-semibold hover:bg-gray-300"
                        >
                            Back to Members
                        </Link>

                    </div>

                </div>

            </div>

        </main>

    </div>
</template>