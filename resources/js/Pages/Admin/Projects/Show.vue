
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    project: {
        type: Object,
        required: true,
    },
    deployments: {
        type: Array,
        default: () => [],
    },
    stats: {
        type: Object,
        default: () => ({
            total_deployments: 0,
            total_environments: 0,
        }),
    },
});

const isActive = computed(() => Number(props.project.status) === 1);

const formatDate = (date) => {
    if (!date) return 'N/A';

    return new Date(date).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
};

const formatDateTime = (date) => {
    if (!date) return 'N/A';

    return new Date(date).toLocaleString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head :title="`${project.name} - Project Details`" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-[#f8fafc] px-4 py-6 sm:px-6 lg:px-8">

            <div class="mx-auto max-w-7xl">

                <!-- Breadcrumb & Page Header -->
                <div class="mb-7">
                    <div class="mb-4 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-400">
                        <Link
                            :href="route('admin.dashboard')"
                            class="transition hover:text-indigo-600"
                        >
                            Dashboard
                        </Link>

                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L10.94 10 7.23 6.29a.75.75 0 1 1 1.06-1.06l4.24 4.24a.75.75 0 0 1 0 1.06l-4.24 4.24a.75.75 0 0 1-1.08 0Z" clip-rule="evenodd"/>
                        </svg>

                        <Link
                            :href="route('admin.projects.index')"
                            class="transition hover:text-indigo-600"
                        >
                            Projects
                        </Link>

                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L10.94 10 7.23 6.29a.75.75 0 1 1 1.06-1.06l4.24 4.24a.75.75 0 0 1 0 1.06l-4.24 4.24a.75.75 0 0 1-1.08 0Z" clip-rule="evenodd"/>
                        </svg>

                        <span class="text-slate-600">Project Details</span>
                    </div>

                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                                Project Overview
                            </h1>
                            <p class="mt-1.5 text-sm text-slate-500">
                                View project information, environments and deployment activities.
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <Link
                                :href="route('admin.projects.index')"
                                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:bg-slate-50"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7"/>
                                </svg>
                                Back
                            </Link>

                            <Link
                                :href="route('admin.projects.edit', project.id)"
                                class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.687a2.12 2.12 0 0 1 3 3l-1.687 1.687m-3-3L7.5 14.5 6 19l4.5-1.5 9.362-9.362m-3-3L19.5 8.5"/>
                                </svg>
                                Edit Project
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Project Overview Card -->
                <section class="relative mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="h-1 bg-gradient-to-r from-indigo-500 via-violet-500 to-cyan-400"></div>

                    <div class="p-5 sm:p-7">

                        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-start">

                            <!-- Project Identity -->
                            <div class="flex min-w-0 items-start gap-4">
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 text-xl font-bold text-white shadow-lg shadow-indigo-500/20 sm:h-16 sm:w-16 sm:text-2xl">
                                    {{ project.name?.charAt(0)?.toUpperCase() || 'P' }}
                                </div>

                                <div class="min-w-0">
                                    <div class="mb-2 flex flex-wrap items-center gap-2">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold"
                                            :class="isActive
                                                ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200'
                                                : 'bg-slate-100 text-slate-600 ring-1 ring-slate-200'"
                                        >
                                            <span
                                                class="h-1.5 w-1.5 rounded-full"
                                                :class="isActive ? 'bg-emerald-500' : 'bg-slate-400'"
                                            ></span>
                                            {{ isActive ? 'Active' : 'Inactive' }}
                                        </span>

                                        <span class="text-xs text-slate-400">
                                            Project #{{ project.id }}
                                        </span>
                                    </div>

                                    <h2 class="break-words text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                                        {{ project.name }}
                                    </h2>

                                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                                        {{ project.description || 'No description has been added for this project yet.' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Project Code -->
                            <div class="flex shrink-0 flex-col rounded-xl border border-indigo-100 bg-indigo-50/70 px-4 py-3 lg:min-w-48">
                                <span class="text-[10px] font-bold uppercase tracking-[0.15em] text-indigo-500">
                                    Project Code
                                </span>

                                <span class="mt-2 w-fit rounded-lg border border-indigo-200 bg-white px-3 py-1.5 font-mono text-sm font-bold tracking-wider text-indigo-700 shadow-sm">
                                    {{ project.code }}
                                </span>

                                <span class="mt-1.5 text-[11px] text-slate-500">
                                    Unique identifier
                                </span>
                            </div>
                        </div>

                        <!-- Metadata -->
                        <div class="mt-7 grid grid-cols-1 gap-5 border-t border-slate-100 pt-6 sm:grid-cols-3">

                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-50 text-slate-500 ring-1 ring-slate-100">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                                        <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-400">Created On</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-700">
                                        {{ formatDate(project.created_at) }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-50 text-slate-500 ring-1 ring-slate-100">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-400">Last Updated</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-700">
                                        {{ formatDate(project.updated_at) }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-50 text-slate-500 ring-1 ring-slate-100">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/>
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-400">Project Status</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-700">
                                        {{ isActive ? 'Currently Active' : 'Currently Inactive' }}
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>

                <!-- Compact Statistics -->
                <div class="mb-7 flex flex-wrap gap-4">

                    <!-- Deployments -->
                    <div class="flex min-w-[220px] flex-1 items-center gap-4 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm transition hover:border-indigo-200 hover:shadow-md sm:flex-none sm:min-w-[250px]">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 19h14"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-slate-500">Total Deployments</p>
                            <div class="mt-0.5 flex items-baseline gap-2">
                                <span class="text-2xl font-bold tracking-tight text-slate-900">
                                    {{ stats.total_deployments ?? 0 }}
                                </span>
                                <span class="text-[11px] text-slate-400">Records</span>
                            </div>
                        </div>
                    </div>

                    <!-- Environments -->
                    <div class="flex min-w-[220px] flex-1 items-center gap-4 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm transition hover:border-violet-200 hover:shadow-md sm:flex-none sm:min-w-[250px]">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="3" width="8" height="8" rx="2"/>
                                <rect x="13" y="3" width="8" height="8" rx="2"/>
                                <rect x="3" y="13" width="8" height="8" rx="2"/>
                                <rect x="13" y="13" width="8" height="8" rx="2"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-slate-500">Total Environments</p>
                            <div class="mt-0.5 flex items-baseline gap-2">
                                <span class="text-2xl font-bold tracking-tight text-slate-900">
                                    {{ stats.total_environments ?? 0 }}
                                </span>
                                <span class="text-[11px] text-slate-400">Configured</span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Environments Section -->
                <section class="mb-7 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <!-- <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="3" width="8" height="8" rx="2"/>
                                    <rect x="13" y="3" width="8" height="8" rx="2"/>
                                    <rect x="3" y="13" width="8" height="8" rx="2"/>
                                    <rect x="13" y="13" width="8" height="8" rx="2"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-sm font-bold text-slate-900">
                                    Environments
                                </h3>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    Deployment targets configured for this project.
                                </p>
                            </div>
                        </div>

                        <span class="w-fit rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                            {{ project.environments?.length || 0 }} Total
                        </span>
                    </div> -->


                    <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:px-6">

                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="3" width="8" height="8" rx="2"/>
                                    <rect x="13" y="3" width="8" height="8" rx="2"/>
                                    <rect x="3" y="13" width="8" height="8" rx="2"/>
                                    <rect x="13" y="13" width="8" height="8" rx="2"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-sm font-bold text-slate-900">
                                    Environments
                                </h3>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    Deployment targets configured for this project.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                {{ project.environments?.length || 0 }} Total
                            </span>

                            <Link
                                :href="route('admin.projects.environments.index', project.id)"
                                class="inline-flex items-center gap-2 rounded-lg border border-violet-200 bg-violet-50 px-3.5 py-2 text-xs font-semibold text-violet-700 transition hover:border-violet-300 hover:bg-violet-100"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                                Manage Environments
                            </Link>
                        </div>

                    </div>


                    <div class="p-5 sm:p-6">

                        <div
                            v-if="project.environments?.length"
                            class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3"
                        >
                            <article
                                v-for="environment in project.environments"
                                :key="environment.id"
                                class="group rounded-xl border border-slate-200 p-4 transition duration-200 hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md"
                            >
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600 transition group-hover:bg-indigo-50 group-hover:text-indigo-600">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                                            <path stroke-linecap="round" d="M7 8h10M7 12h4m-4 4h10"/>
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <h4 class="truncate text-sm font-bold text-slate-800">
                                            {{ environment.name }}
                                        </h4>
                                        <p class="mt-0.5 font-mono text-xs text-slate-400">
                                            {{ environment.code }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-4 border-t border-slate-100 pt-3">
                                    <p class="min-h-10 text-xs leading-5 text-slate-500">
                                        {{ environment.description || 'No description available.' }}
                                    </p>
                                </div>
                            </article>
                        </div>

                        <div v-else class="py-12 text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                    <path stroke-linecap="round" d="M12 8v8m-4-4h8"/>
                                </svg>
                            </div>

                            <h4 class="mt-3 text-sm font-semibold text-slate-700">
                                No environments configured
                            </h4>

                            <p class="mt-1 text-xs text-slate-400">
                                Configured environments will appear here.
                            </p>
                        </div>

                    </div>
                </section>

                <!-- Latest Deployments -->
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:px-6">

                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 19h14"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-sm font-bold text-slate-900">
                                    Latest Deployments
                                </h3>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    Recent deployment records associated with this project.
                                </p>
                            </div>
                        </div>

                        <span class="w-fit rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-600">
                            Latest 10 Records
                        </span>
                    </div>

                    <div v-if="deployments?.length" class="overflow-x-auto">
                        <table class="w-full min-w-[850px] text-left">

                            <thead>
                                <tr class="border-b border-slate-100 bg-slate-50/80">
                                    <th class="px-6 py-3.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        Deployment
                                    </th>

                                    <th class="px-6 py-3.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        Module
                                    </th>

                                    <th class="px-6 py-3.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        Changes
                                    </th>

                                    <th class="px-6 py-3.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        Created By
                                    </th>

                                    <th class="px-6 py-3.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        Created Date
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                <tr
                                    v-for="deployment in deployments"
                                    :key="deployment.id"
                                    class="transition hover:bg-slate-50/70"
                                >
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ deployment.title }}
                                        </p>

                                        <p class="mt-1 font-mono text-xs text-indigo-500">
                                            {{ deployment.deployment_no || `#${deployment.id}` }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-medium text-slate-600">
                                            {{ deployment.module || 'General' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-1.5">
                                            <span class="rounded-md bg-blue-50 px-2 py-1 text-[11px] font-semibold text-blue-700">
                                                {{ deployment.files_count || 0 }} Files
                                            </span>

                                            <span class="rounded-md bg-violet-50 px-2 py-1 text-[11px] font-semibold text-violet-700">
                                                {{ deployment.database_changes_count || 0 }} DB
                                            </span>

                                            <span class="rounded-md bg-amber-50 px-2 py-1 text-[11px] font-semibold text-amber-700">
                                                {{ deployment.server_changes_count || 0 }} Server
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-600">
                                                {{ deployment.creator?.name?.charAt(0)?.toUpperCase() || '?' }}
                                            </div>

                                            <span class="text-sm font-medium text-slate-600">
                                                {{ deployment.creator?.name || 'N/A' }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-xs text-slate-500">
                                        {{ formatDateTime(deployment.created_at) }}
                                    </td>
                                </tr>
                            </tbody>

                        </table>
                    </div>

                    <!-- Empty State -->
                    <div v-else class="px-5 py-14 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 19h14"/>
                            </svg>
                        </div>

                        <h4 class="mt-3 text-sm font-semibold text-slate-700">
                            No deployments yet
                        </h4>

                        <p class="mt-1 text-xs text-slate-400">
                            Deployment records will appear here once they are created.
                        </p>
                    </div>

                    <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/50 px-5 py-3.5">
                        <p class="text-xs text-slate-400">
                            Showing {{ deployments?.length || 0 }} recent records
                        </p>

                        <span class="text-xs font-medium text-slate-400">
                            Project #{{ project.id }}
                        </span>
                    </div>

                </section>

                <!-- Footer -->
                <div class="py-6 text-center">
                    <p class="text-[11px] font-medium tracking-wide text-slate-400">
                        RELEASETRACK <span class="mx-1">·</span> PROJECT MANAGEMENT
                    </p>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
