<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: { type: Boolean },
    canRegister: { type: Boolean },
});

const features = [
    {
        title: 'File changes',
        text: 'Log every controller, model, view and config you touched, so nothing is forgotten on release day.',
        icon: 'M7 3h7l5 5v13a1 1 0 01-1 1H7a1 1 0 01-1-1V4a1 1 0 011-1zM14 3v5h5',
    },
    {
        title: 'Database changes',
        text: 'Record new tables, altered columns, indexes and data fixes next to the code that needs them.',
        icon: 'M4 6c0-1.7 3.6-3 8-3s8 1.3 8 3-3.6 3-8 3-8-1.3-8-3zm0 0v6c0 1.7 3.6 3 8 3s8-1.3 8-3V6M4 12v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6',
    },
    {
        title: 'Server changes',
        text: 'Env variables, cron jobs, queue workers and permissions, all tied to the right environment.',
        icon: 'M4 5h16v6H4zM4 13h16v6H4zM8 8h.01M8 16h.01',
    },
    {
        title: 'Ordered environments',
        text: 'Local, UAT, then Production. A release cannot skip a stage, and its status updates itself.',
        icon: 'M5 12h14M13 6l6 6-6 6',
    },
    {
        title: 'Activity history',
        text: 'See who deployed what and when, with remarks and failure alerts for the creator.',
        icon: 'M12 8v4l3 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    },
    {
        title: 'Printable checklist',
        text: 'Open a clean release checklist and tick items off during the deployment window.',
        icon: 'M6 9V3h12v6M6 18H4a1 1 0 01-1-1v-6a1 1 0 011-1h16a1 1 0 011 1v6a1 1 0 01-1 1h-2M7 14h10v7H7z',
    },
];

const steps = [
    { n: '1', title: 'Create a deployment', text: 'Pick the project and describe the change.' },
    { n: '2', title: 'List what changed', text: 'Add files, database and server changes.' },
    { n: '3', title: 'Promote it', text: 'Move through each environment and mark it complete.' },
];
</script>

<template>
    <Head title="Release tracking for development teams" />

    <div class="min-h-screen bg-white text-slate-900">
        <!-- Header -->
        <header class="sticky top-0 z-20 border-b border-slate-100 bg-white/80 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
                <Link href="/" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7l7-4z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                        </svg>
                    </span>
                    <span class="text-lg font-bold tracking-tight">ReleaseTrack</span>
                </Link>

                <nav class="flex items-center gap-2">
                    <template v-if="$page.props.auth.user">
                        <Link
                            :href="route('dashboard')"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                        >
                            Go to dashboard
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            v-if="canLogin"
                            :href="route('login')"
                            class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100"
                        >
                            Log in
                        </Link>
                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                        >
                            Get started
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Hero -->
        <section class="relative overflow-hidden">
            <div class="pointer-events-none absolute inset-x-0 -top-40 -z-10 h-[32rem] bg-gradient-to-b from-indigo-50 via-violet-50/60 to-white"></div>
            <div class="mx-auto max-w-6xl px-6 pb-20 pt-20 text-center sm:pt-28">
                <span class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-4 py-1.5 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                    Deployment change tracker
                </span>

                <h1 class="mx-auto mt-6 max-w-3xl text-4xl font-extrabold leading-tight tracking-tight sm:text-6xl">
                    Know exactly what
                    <span class="bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">changed in every release</span>
                </h1>

                <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                    ReleaseTrack records the files, database and server changes behind each deployment and tracks it
                    through Local, UAT and Production, so your team never misses a step.
                </p>

                <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 hover:bg-indigo-700"
                    >
                        Open dashboard
                    </Link>
                    <template v-else>
                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 hover:bg-indigo-700"
                        >
                            Create free account
                        </Link>
                        <Link
                            v-if="canLogin"
                            :href="route('login')"
                            class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                        >
                            Sign in
                        </Link>
                    </template>
                </div>

                <!-- Product preview -->
                <div class="mx-auto mt-16 max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 text-left shadow-xl shadow-indigo-900/5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">DEP-00042</p>
                            <p class="mt-1 font-bold text-slate-900">Add monthly reports module</p>
                        </div>
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20">
                            UAT Completed
                        </span>
                    </div>
                    <div class="mt-6 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                            <p class="text-xs font-semibold text-emerald-700">Local</p>
                            <p class="mt-1 text-sm font-bold text-emerald-800">Completed</p>
                        </div>
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                            <p class="text-xs font-semibold text-emerald-700">UAT</p>
                            <p class="mt-1 text-sm font-bold text-emerald-800">Completed</p>
                        </div>
                        <div class="rounded-xl border border-indigo-200 bg-indigo-50 p-4">
                            <p class="text-xs font-semibold text-indigo-700">Production</p>
                            <p class="mt-1 text-sm font-bold text-indigo-800">In progress</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section class="bg-slate-50 py-20">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-3xl font-bold tracking-tight">Everything a release needs</h2>
                    <p class="mt-3 text-slate-600">A simple checklist that replaces scattered notes and chat messages.</p>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="f in features"
                        :key="f.title"
                        class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    >
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="f.icon" />
                            </svg>
                        </span>
                        <h3 class="mt-4 text-base font-bold">{{ f.title }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ f.text }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- How it works -->
        <section class="py-20">
            <div class="mx-auto max-w-6xl px-6">
                <h2 class="text-center text-3xl font-bold tracking-tight">How it works</h2>
                <div class="mt-12 grid gap-8 sm:grid-cols-3">
                    <div v-for="s in steps" :key="s.n" class="text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-600 text-lg font-bold text-white shadow-lg shadow-indigo-600/25">
                            {{ s.n }}
                        </span>
                        <h3 class="mt-4 font-bold">{{ s.title }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ s.text }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="px-6 pb-20">
            <div class="mx-auto max-w-4xl rounded-3xl bg-gradient-to-br from-indigo-600 to-violet-700 px-8 py-14 text-center text-white shadow-xl">
                <h2 class="text-3xl font-bold tracking-tight">Ready for a calmer release day?</h2>
                <p class="mx-auto mt-3 max-w-xl text-indigo-100">Start tracking your next deployment in a couple of minutes.</p>
                <div class="mt-8">
                    <Link
                        :href="$page.props.auth.user ? route('dashboard') : (canRegister ? route('register') : route('login'))"
                        class="inline-block rounded-xl bg-white px-6 py-3 text-sm font-semibold text-indigo-700 hover:bg-indigo-50"
                    >
                        {{ $page.props.auth.user ? 'Open dashboard' : 'Get started' }}
                    </Link>
                </div>
            </div>
        </section>

        <footer class="border-t border-slate-100 py-8 text-center text-sm text-slate-500">
            &copy; {{ new Date().getFullYear() }} ReleaseTrack. All rights reserved.
        </footer>
    </div>
</template>
