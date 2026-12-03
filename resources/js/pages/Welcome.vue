<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
</script>

<template>
    <Head title="Library Management System" />

    <div
        class="relative min-h-screen overflow-hidden bg-gray-950 text-white"
    >
        <!-- Library Background -->
        <div
            class="absolute inset-0 bg-cover bg-center bg-no-repeat"
            style="background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=2400&q=90');"
        ></div>

        <!-- Dark Overlay -->
        <div class="absolute inset-0 bg-black/65"></div>

        <!-- Extra soft gradient -->
        <div
            class="absolute inset-0 bg-gradient-to-b from-black/30 via-black/45 to-black/80"
        ></div>

        <!-- Main Content -->
        <div class="relative z-10 flex min-h-screen flex-col">

            <!-- Header -->
            <header class="w-full px-6 py-6">
                <div class="mx-auto flex max-w-7xl items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-xl border border-white/20 bg-white/10 backdrop-blur-sm"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.7"
                                stroke="currentColor"
                                class="h-6 w-6 text-white"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 6.75v10.5m-5.25-5.25h10.5"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4.5 4.5h15A1.5 1.5 0 0 1 21 6v12a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18V6a1.5 1.5 0 0 1 1.5-1.5Z"
                                />
                            </svg>
                        </div>

                        <div>
                            <p class="text-lg font-semibold tracking-wide">
                                Library Management System
                            </p>

                            <p class="text-xs uppercase tracking-[0.25em] text-white/60">
                                Read • Learn • Grow
                            </p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Hero -->
            <main class="flex flex-1 items-center justify-center px-6 py-16">
                <div class="mx-auto w-full max-w-4xl text-center">

                    <!-- Small Label -->
                    <div
                        class="mx-auto mb-6 inline-flex items-center rounded-full border border-white/20 bg-white/10 px-5 py-2 text-sm font-medium tracking-[0.2em] text-white/80 backdrop-blur-md"
                    >
                        WELCOME TO OUR LIBRARY
                    </div>

                    <!-- Heading -->
                    <h1
                        class="text-5xl font-bold leading-tight tracking-tight drop-shadow-2xl md:text-7xl"
                    >
                        <span class="block text-white">
                            Library
                        </span>

                        <span class="block text-amber-300">
                            Management System
                        </span>
                    </h1>

                    <!-- Description -->
                    <p
                        class="mx-auto mt-7 max-w-2xl text-lg leading-8 text-white/80 md:text-xl"
                    >
                        A simple and organized way to manage books,
                        members, and borrowing transactions.
                    </p>

                    <!-- Buttons -->
                    <div
                        class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row"
                    >
                        <!-- Login -->
                        <Link
                            href="/login"
                            class="group flex w-full items-center justify-center gap-3 rounded-xl bg-emerald-600 px-9 py-4 text-lg font-semibold text-white shadow-lg shadow-black/20 transition duration-300 hover:-translate-y-1 hover:bg-emerald-500 sm:w-auto"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="h-6 w-6 transition-transform duration-300 group-hover:translate-x-1"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M18 12H9m9 0-3-3m3 3-3 3"
                                />
                            </svg>

                            Login
                        </Link>

                        <!-- Register -->
                        <Link
                            href="/register"
                            class="group flex w-full items-center justify-center gap-3 rounded-xl border border-white/50 bg-white/10 px-9 py-4 text-lg font-semibold text-white backdrop-blur-md transition duration-300 hover:-translate-y-1 hover:bg-white/20 sm:w-auto"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="h-6 w-6 transition-transform duration-300 group-hover:scale-110"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4.5 20.25a7.5 7.5 0 0 1 15 0"
                                />
                            </svg>

                            Register
                        </Link>
                    </div>

                    <!-- Features -->
                    <div
                        class="mx-auto mt-16 grid max-w-3xl grid-cols-1 gap-4 md:grid-cols-3"
                    >
                        <div
                            class="rounded-2xl border border-white/10 bg-white/10 p-5 backdrop-blur-md"
                        >
                            <div
                                class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-blue-500/20 text-blue-300"
                            >
                                📚
                            </div>

                            <h3 class="mt-4 font-semibold">
                                Manage Books
                            </h3>

                            <p class="mt-1 text-sm text-white/60">
                                Keep your library organized.
                            </p>
                        </div>

                        <div
                            class="rounded-2xl border border-white/10 bg-white/10 p-5 backdrop-blur-md"
                        >
                            <div
                                class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-purple-500/20 text-purple-300"
                            >
                                👥
                            </div>

                            <h3 class="mt-4 font-semibold">
                                Manage Members
                            </h3>

                            <p class="mt-1 text-sm text-white/60">
                                Keep member records organized.
                            </p>
                        </div>

                        <div
                            class="rounded-2xl border border-white/10 bg-white/10 p-5 backdrop-blur-md"
                        >
                            <div
                                class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-amber-500/20 text-amber-300"
                            >
                                🔄
                            </div>

                            <h3 class="mt-4 font-semibold">
                                Track Borrowings
                            </h3>

                            <p class="mt-1 text-sm text-white/60">
                                Manage borrowing and returns.
                            </p>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="px-6 py-6">
                <div class="mx-auto max-w-7xl text-center">
                    <p class="text-sm text-white/50">
                        ©Muhammad Mustafa Bongalon
                        2026
                    </p>
                </div>
            </footer>
        </div>
    </div>
</template>