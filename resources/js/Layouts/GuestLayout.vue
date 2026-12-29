<script setup>
import { Link } from '@inertiajs/vue3';

const highlights = [
    'Track file, database and server changes per release',
    'Promote through Local, UAT and Production in order',
    'Printable checklists and a full activity history',
];
</script>

<template>
    <div class="grid min-h-screen bg-white lg:h-screen lg:grid-cols-2 lg:overflow-hidden">
        <!-- Brand panel -->
        <div
            class="relative hidden overflow-hidden bg-gradient-to-br from-indigo-700 via-indigo-600 to-violet-700 p-12 text-white lg:flex lg:flex-col lg:justify-between"
        >
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-white/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-16 h-96 w-96 rounded-full bg-violet-400/20 blur-3xl"></div>

            <Link href="/" class="relative flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/25">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7l7-4z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                    </svg>
                </span>
                <span class="text-xl font-bold tracking-tight">ReleaseTrack</span>
            </Link>

            <div class="relative max-w-md">
                <h1 class="text-4xl font-bold leading-tight tracking-tight">
                    Ship every release with confidence.
                </h1>
                <p class="mt-4 text-indigo-100">
                    One place to record what changed, where it was deployed and who did it.
                </p>

                <ul class="mt-8 space-y-3">
                    <li v-for="item in highlights" :key="item" class="flex items-start gap-3 text-sm text-indigo-50">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-300" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.5 7.5a1 1 0 01-1.4 0L3.3 9.7a1 1 0 111.4-1.4l3.8 3.8 6.8-6.8a1 1 0 011.4 0z" clip-rule="evenodd" />
                        </svg>
                        {{ item }}
                    </li>
                </ul>
            </div>

            <p class="relative text-xs text-indigo-200">&copy; {{ new Date().getFullYear() }} ReleaseTrack</p>
        </div>

        <!-- Form panel -->
        <div class="flex items-center justify-center overflow-y-auto bg-slate-50 px-6 py-6 sm:px-10">
            <div class="w-full max-w-md">
                <Link href="/" class="mb-4 flex items-center gap-2 lg:hidden">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7l7-4z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                        </svg>
                    </span>
                    <span class="text-lg font-bold text-slate-900">ReleaseTrack</span>
                </Link>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
