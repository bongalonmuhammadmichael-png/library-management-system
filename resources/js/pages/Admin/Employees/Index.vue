<script setup lang="ts">
import AdminBackButton from '@/Components/AdminBackButton.vue'
import { Head, router, usePage } from '@inertiajs/vue3'

const page = usePage<{
    flash?: {
        success?: string
        error?: string
    }
}>()

const currentUserId = Number(page.props.auth?.user?.id ?? 0)

const props = defineProps<{
    employees: Array<{
        id: number
        name: string
        email: string
        role: string
    }>
}>()

const changeRole = (id: number, role: string) => {
    if (confirm(`Change this user's role to ${role}?`)) {
        router.put(`/admin/employees/${id}`, {
            role: role,
        })
    }
}

const deleteUser = (id: number) => {
    if (confirm('Are you sure you want to delete this user?')) {
        router.delete(`/admin/employees/${id}`)
    }
}
</script>

<template>
    <Head title="Employees" />

    <div class="min-h-screen bg-gray-100">

        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <h1 class="text-2xl font-bold text-gray-800">
                    Library Management System
                </h1>

                <p class="text-gray-500 text-sm">
                    Employee Management
                </p>

                <div class="mt-4">
                    <AdminBackButton />
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-10">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <div class="mb-6">
                    <h2 class="text-3xl font-bold text-gray-800">
                        Employees
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Manage registered users and their roles.
                    </p>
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

                <div class="overflow-x-auto">

                    <table class="w-full border-collapse">

                        <thead>
                            <tr class="bg-gray-100">

                                <th class="border border-gray-300 px-4 py-4 text-left">
                                    Name
                                </th>

                                <th class="border border-gray-300 px-4 py-4 text-left">
                                    Email
                                </th>

                                <th class="border border-gray-300 px-4 py-4 text-center">
                                    Role
                                </th>

                                <th class="border border-gray-300 px-4 py-4 text-center">
                                    Actions
                                </th>

                            </tr>
                        </thead>

                        <tbody>

                            <tr
                                v-for="employee in employees"
                                :key="employee.id"
                                class="hover:bg-gray-50"
                            >

                                <td class="border border-gray-300 px-4 py-4 font-semibold">
                                    {{ employee.name }}

                                    <span
                                        v-if="employee.id === currentUserId"
                                        class="text-sm text-gray-500 ml-2"
                                    >
                                        (You)
                                    </span>
                                </td>

                                <td class="border border-gray-300 px-4 py-4 text-gray-600">
                                    {{ employee.email }}
                                </td>

                                <td class="border border-gray-300 px-4 py-4 text-center">

                                    <span
                                        v-if="employee.role === 'admin'"
                                        class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-700"
                                    >
                                        Admin
                                    </span>

                                    <span
                                        v-else
                                        class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-700"
                                    >
                                        Employee
                                    </span>

                                </td>

                                <td class="border border-gray-300 px-4 py-4">

                                    <div class="flex justify-center gap-2">

                                        <button
                                            v-if="employee.role === 'employee'"
                                            type="button"
                                            @click="changeRole(employee.id, 'admin')"
                                            class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700"
                                        >
                                            Make Admin
                                        </button>

                                        <button
                                            v-if="employee.role === 'admin' && employee.id !== currentUserId"
                                            type="button"
                                            @click="changeRole(employee.id, 'employee')"
                                            class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-600"
                                        >
                                            Make Employee
                                        </button>

                                        <button
                                            v-if="employee.id !== currentUserId"
                                            type="button"
                                            @click="deleteUser(employee.id)"
                                            class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-700"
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