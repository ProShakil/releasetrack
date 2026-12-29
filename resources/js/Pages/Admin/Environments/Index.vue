
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import Swal from 'sweetalert2';

const props = defineProps({
    project: Object,
    environments: Object,
    stats: Object,
});

const page = usePage();
const search = ref('');

const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3500,
    timerProgressBar: true,
});

watch(
    () => [page.props.flash?.success, page.props.flash?.error],
    ([success, error]) => {
        if (success) Toast.fire({ icon: 'success', title: success });
        if (error) Toast.fire({ icon: 'error', title: error });
    },
    { immediate: true }
);

const filteredEnvironments = computed(() => {
    const keyword = search.value.toLowerCase().trim();

    if (!keyword) return props.environments.data;

    return props.environments.data.filter((environment) => {
        return (
            environment.name?.toLowerCase().includes(keyword) ||
            environment.code?.toLowerCase().includes(keyword) ||
            environment.description?.toLowerCase().includes(keyword)
        );
    });
});

const formatDate = (date) => {
    if (!date) return '—';

    return new Date(date).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
};


const togglingEnvironment = ref(null);

const toggleEnvironmentStatus = (environment) => {
    if (togglingEnvironment.value !== null) return;

    togglingEnvironment.value = environment.id;

    router.patch(
        route('admin.projects.environments.toggle-status', [
            props.project.id,
            environment.id,
        ]),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                togglingEnvironment.value = null;
            },
        }
    );
};


const deleteEnvironment = (environment) => {
    Swal.fire({
        title: 'Delete Environment?',
        html: `Are you sure you want to delete <strong>${environment.name}</strong>?<br><small class="text-gray-500">This action cannot be undone.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        reverseButtons: true,
        focusCancel: true,
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(
                route('admin.projects.environments.destroy', [
                    props.project.id,
                    environment.id,
                ])
            );
        }
    });
};
</script>

<template>
    <Head :title="`Environments - ${project.name}`" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-slate-50/70 py-8">
            <div class="mx-auto max-w-7xl space-y-7 px-4 sm:px-6 lg:px-8">

                <!-- Breadcrumb -->
                <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                    <Link
                        :href="route('admin.projects.index')"
                        class="transition hover:text-indigo-600"
                    >
                        Projects
                    </Link>

                    <span>/</span>

                    <Link
                        :href="route('admin.projects.show', project.id)"
                        class="transition hover:text-indigo-600"
                    >
                        {{ project.name }}
                    </Link>

                    <span>/</span>

                    <span class="font-semibold text-slate-800">
                        Environments
                    </span>
                </div>

                <!-- Page Header -->
                <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                    <div>
                        <div class="mb-2 flex items-center gap-2">
                            <span class="rounded-lg bg-indigo-100 px-2.5 py-1 text-xs font-bold uppercase tracking-wide text-indigo-700">
                                Project Environment
                            </span>
                            <span class="text-xs text-slate-400">
                                {{ project.code }}
                            </span>
                        </div>

                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                            Environments
                        </h1>

                        <p class="mt-2 text-sm text-slate-500">
                            Manage deployment environments for
                            <span class="font-semibold text-slate-700">
                                {{ project.name }}
                            </span>.
                        </p>
                    </div>

                    <Link
                        :href="route('admin.projects.environments.create', project.id)"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 hover:shadow-md"
                    >
                        <span class="text-lg leading-none">+</span>
                        Add Environment
                    </Link>
                </div>

                <!-- Statistics -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Total Environments
                                </p>
                                <h3 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                                    {{ stats.total }}
                                </h3>
                            </div>

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-xl text-indigo-600">
                                ◈
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-slate-400">
                            All configured environments
                        </p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Active Environments
                                </p>
                                <h3 class="mt-2 text-3xl font-bold tracking-tight text-emerald-600">
                                    {{ stats.active }}
                                </h3>
                            </div>

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-600">
                                ✓
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-slate-400">
                            Currently available for deployment
                        </p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Inactive Environments
                                </p>
                                <h3 class="mt-2 text-3xl font-bold tracking-tight text-amber-600">
                                    {{ stats.inactive }}
                                </h3>
                            </div>

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-xl text-amber-600">
                                ◷
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-slate-400">
                            Currently unavailable for deployment
                        </p>
                    </div>

                </div>

                <!-- Environment Table -->
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <!-- Table Header -->
                    <div class="flex flex-col justify-between gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">
                                Environment List
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                View and manage your project environments.
                            </p>
                        </div>

                        <div class="relative w-full sm:w-72">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                                ⌕
                            </span>

                            <input
                                v-model="search"
                                type="text"
                                placeholder="Search environments..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                            />
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[760px] text-left">
                            <thead class="bg-slate-50/80">
                                <tr class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    <th class="px-6 py-4">Environment</th>
                                    <th class="px-6 py-4">Environment Code</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4">Created</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                <tr
                                    v-for="environment in filteredEnvironments"
                                    :key="environment.id"
                                    class="transition hover:bg-slate-50/70"
                                >
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-sm font-bold text-indigo-600">
                                                {{ environment.name?.charAt(0)?.toUpperCase() }}
                                            </div>

                                            <div>
                                                <p class="text-sm font-semibold text-slate-800">
                                                    {{ environment.name }}
                                                </p>
                                                <p class="mt-0.5 max-w-xs truncate text-xs text-slate-400">
                                                    {{ environment.description || 'No description provided' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-mono text-xs font-semibold text-slate-600">
                                            {{ environment.code }}
                                        </span>
                                    </td>

                                    <!-- <td class="px-6 py-4">
                                        <span
                                            v-if="Number(environment.status) === 1"
                                            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Active
                                        </span>

                                        <span
                                            v-else
                                            class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Inactive
                                        </span>
                                    </td> -->


                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">

                                            <!-- Toggle Switch -->
                                            <button
                                                type="button"
                                                @click="toggleEnvironmentStatus(environment)"
                                                :disabled="togglingEnvironment === environment.id"
                                                role="switch"
                                                :aria-checked="Number(environment.status) === 1"
                                                :aria-label="`Change ${environment.name} status`"
                                                class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors duration-200 focus:outline-none focus:ring-4 focus:ring-indigo-100 disabled:cursor-wait disabled:opacity-60"
                                                :class="Number(environment.status) === 1
                                                    ? 'bg-emerald-500'
                                                    : 'bg-slate-300'"
                                            >
                                                <span
                                                    class="inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200"
                                                    :class="Number(environment.status) === 1
                                                        ? 'translate-x-6'
                                                        : 'translate-x-1'"
                                                ></span>

                                                <span
                                                    v-if="togglingEnvironment === environment.id"
                                                    class="absolute inset-0 flex items-center justify-center"
                                                >
                                                    <svg
                                                        class="h-3.5 w-3.5 animate-spin text-white"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                    >
                                                        <circle
                                                            class="opacity-25"
                                                            cx="12"
                                                            cy="12"
                                                            r="9"
                                                            stroke="currentColor"
                                                            stroke-width="3"
                                                        />
                                                        <path
                                                            class="opacity-90"
                                                            fill="currentColor"
                                                            d="M12 3a9 9 0 019 9h-3a6 6 0 00-6-6V3z"
                                                        />
                                                    </svg>
                                                </span>
                                            </button>

                                            <!-- Status Label -->
                                            <span
                                                class="text-xs font-semibold"
                                                :class="Number(environment.status) === 1
                                                    ? 'text-emerald-700'
                                                    : 'text-slate-500'"
                                            >
                                                {{ Number(environment.status) === 1 ? 'Active' : 'Inactive' }}
                                            </span>

                                        </div>
                                    </td>


                                    <td class="px-6 py-4 text-sm text-slate-500">
                                        {{ formatDate(environment.created_at) }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <Link
                                                :href="route('admin.projects.environments.edit', [
                                                    project.id,
                                                    environment.id,
                                                ])"
                                                class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700"
                                            >
                                                Edit
                                            </Link>

                                            <button
                                                type="button"
                                                @click="deleteEnvironment(environment)"
                                                class="rounded-lg border border-red-100 px-3 py-2 text-xs font-semibold text-red-600 transition hover:border-red-200 hover:bg-red-50"
                                            >
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Empty Search Result -->
                                <tr v-if="filteredEnvironments.length === 0 && environments.data.length > 0">
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-2xl text-slate-400">
                                            ⌕
                                        </div>
                                        <h3 class="mt-4 text-sm font-semibold text-slate-800">
                                            No matching environments
                                        </h3>
                                        <p class="mt-1 text-sm text-slate-500">
                                            Try searching with a different keyword.
                                        </p>
                                    </td>
                                </tr>

                                <!-- Empty State -->
                                <tr v-else-if="environments.data.length === 0">
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-3xl text-indigo-500">
                                            ◈
                                        </div>

                                        <h3 class="mt-4 text-base font-bold text-slate-900">
                                            No environments yet
                                        </h3>

                                        <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">
                                            Get started by creating your first environment for this project.
                                        </p>

                                        <Link
                                            :href="route('admin.projects.environments.create', project.id)"
                                            class="mt-5 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                                        >
                                            + Add Environment
                                        </Link>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div
                        v-if="environments.links && environments.last_page > 1"
                        class="flex flex-col justify-between gap-4 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:px-6"
                    >
                        <p class="text-xs text-slate-500">
                            Showing
                            <span class="font-semibold text-slate-700">{{ environments.from }}</span>
                            to
                            <span class="font-semibold text-slate-700">{{ environments.to }}</span>
                            of
                            <span class="font-semibold text-slate-700">{{ environments.total }}</span>
                            environments
                        </p>

                        <div class="flex flex-wrap items-center gap-1">
                            <template
                                v-for="(link, index) in environments.links"
                                :key="index"
                            >
                                <Link
                                    v-if="link.url"
                                    :href="link.url"
                                    preserve-scroll
                                    class="rounded-lg border px-3 py-2 text-xs font-semibold transition"
                                    :class="{
                                        'border-indigo-600 bg-indigo-600 text-white': link.active,
                                        'border-slate-200 bg-white text-slate-600 hover:bg-slate-50': !link.active,
                                    }"
                                    v-html="link.label"
                                />

                                <span
                                    v-else
                                    class="cursor-not-allowed rounded-lg border border-slate-100 px-3 py-2 text-xs text-slate-300"
                                    v-html="link.label"
                                />
                            </template>
                        </div>
                    </div>

                </div>

                <!-- Back to Project -->
                <div>
                    <Link
                        :href="route('admin.projects.show', project.id)"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-indigo-600"
                    >
                        <span>←</span>
                        Back to Project Overview
                    </Link>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>