
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    deployments: {
        type: Object,
        required: true,
    },
    stats: {
        type: Object,
        required: true,
    },
    filters: { type: Object, default: () => ({}) },
    projects: { type: Array, default: () => [] },
    canEditIds: { type: Array, default: () => [] },
});

const search = ref(props.filters?.q ?? '');
const filterProject = ref(props.filters?.project_id ?? '');
const filterStatus = ref(props.filters?.status ?? '');
const filterPriority = ref(props.filters?.priority ?? '');
const filterFrom = ref(props.filters?.from ?? '');
const filterTo = ref(props.filters?.to ?? '');

const hasFilters = computed(() =>
    !!(search.value || filterProject.value || filterStatus.value || filterPriority.value || filterFrom.value || filterTo.value)
);

const applyFilters = () => {
    router.get(
        route('user.deployments.index'),
        {
            q: search.value || undefined,
            project_id: filterProject.value || undefined,
            status: filterStatus.value || undefined,
            priority: filterPriority.value || undefined,
            from: filterFrom.value || undefined,
            to: filterTo.value || undefined,
        },
        { preserveState: true, replace: true }
    );
};

const clearFilters = () => {
    search.value = '';
    filterProject.value = '';
    filterStatus.value = '';
    filterPriority.value = '';
    filterFrom.value = '';
    filterTo.value = '';
};

let searchTimer = null;
watch([search, filterProject, filterStatus, filterPriority, filterFrom, filterTo], () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(applyFilters, 300);
});

const filteredDeployments = computed(() => props.deployments.data);

const canEdit = (deployment) => props.canEditIds.includes(deployment.id);

const deploymentStatusLabel = (status) =>
    ({ 1: 'Open', 2: 'Local Completed', 3: 'UAT Completed', 4: 'Production Completed' }[Number(status)] ?? 'Unknown');

const deploymentStatusClass = (status) =>
    ({
        1: 'bg-slate-100 text-slate-600 ring-slate-500/20',
        2: 'bg-blue-50 text-blue-700 ring-blue-600/20',
        3: 'bg-amber-50 text-amber-700 ring-amber-600/20',
        4: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
    }[Number(status)] ?? 'bg-slate-100 text-slate-600 ring-slate-500/20');
const formatDate = (date) => {
    if (!date) return '-';

    return new Intl.DateTimeFormat('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    }).format(new Date(date));
};

const formatLabel = (value) => {
    if (!value) return '-';

    return String(value)
        .replace(/[_-]/g, ' ')
        .replace(/\b\w/g, char => char.toUpperCase());
};

const lifecycleStages = (deployment) => {
    return [...(deployment.deployment_environments ?? [])]
        .filter(item => item.environment)
        .sort((a, b) => (Number(a.environment.sort_order) - Number(b.environment.sort_order)) || (Number(a.environment.id) - Number(b.environment.id)));
};

const completedLifecycleCount = (deployment) => {
    return lifecycleStages(deployment)
        .filter(item => Number(item.status) === 3).length;
};

const lifecycleProgress = (deployment) => {
    const stages = lifecycleStages(deployment);

    if (!stages.length) return 0;

    return Math.round(
        (completedLifecycleCount(deployment) / stages.length) * 100
    );
};

const environmentStatusClass = (status) => {
    switch (Number(status)) {
        case 2:
            return 'bg-indigo-50 text-indigo-700 border-indigo-200';
        case 3:
            return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        case 4:
            return 'bg-rose-50 text-rose-700 border-rose-200';
        default:
            return 'bg-slate-50 text-slate-500 border-slate-200';
    }
};

const environmentStatusDotClass = (status) => {
    switch (Number(status)) {
        case 2:
            return 'bg-indigo-500';
        case 3:
            return 'bg-emerald-500';
        case 4:
            return 'bg-rose-500';
        default:
            return 'bg-slate-400';
    }
};

const environmentStatusLabel = (status) => {
    return {
        1: 'Pending',
        2: 'In Progress',
        3: 'Completed',
        4: 'Failed',
    }[Number(status)] ?? 'Unknown';
};

const page = usePage();

const deleteDeployment = (deployment) => {
    Swal.fire({
        title: 'Delete Deployment?',
        text: `Are you sure you want to delete ${deployment.deployment_no}? All related deployment history will also be deleted.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(
                route('user.deployments.destroy', deployment.id)
            );
        }
    });
};

watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: flash.success,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        }

        if (flash?.error) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: flash.error,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        }
    },
    { deep: true, immediate: true }
);
</script>

<template>
    <Head title="Deployments" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="text-sm font-medium text-indigo-600">
                    Workspace / Deployments
                </p>

                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                    Deployment Management
                </h2>
            </div>
        </template>

        <div class="min-h-screen bg-slate-50 py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

                <!-- Page Header -->
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            All Deployments
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Track and manage project changes across deployment environments.
                        </p>
                    </div>

                    <Link
                        :href="route('user.deployments.create')"
                        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                    >
                        <svg
                            class="h-4 w-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 5v14m-7-7h14"
                            />
                        </svg>

                        New Deployment
                    </Link>
                </div>

                <!-- Statistics -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Total Deployments
                                </p>

                                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                                    {{ stats.total }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Across all projects
                                </p>
                            </div>

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg
                                    class="h-6 w-6"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <rect x="3" y="3" width="18" height="18" rx="3" />
                                    <path stroke-linecap="round" d="M8 8h8M8 12h8M8 16h5" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    This Month
                                </p>

                                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                                    {{ stats.this_month }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Created this month
                                </p>
                            </div>

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                <svg
                                    class="h-6 w-6"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <rect x="3" y="4" width="18" height="17" rx="2" />
                                    <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18" />
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Deployment Table -->
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <!-- Table Header -->
                    <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900">
                                Deployment Records
                            </h3>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ deployments.total }} records found
                            </p>
                        </div>

                        <div class="relative w-full sm:max-w-xs">
                            <svg
                                class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" d="m16 16 4 4" />
                            </svg>

                            <input
                                v-model="search"
                                type="search"
                                placeholder="Search deployments..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                            />
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="grid gap-3 border-b border-slate-100 px-6 pb-4 sm:grid-cols-2 lg:grid-cols-6">
                        <select v-model="filterProject" class="rounded-xl border-slate-200 text-sm">
                            <option value="">All projects</option>
                            <option v-for="p in projects" :key="p.id" :value="p.id">{{ p.name }}</option>
                        </select>
                        <select v-model="filterStatus" class="rounded-xl border-slate-200 text-sm">
                            <option value="">All statuses</option>
                            <option value="1">Open</option>
                            <option value="2">Local Completed</option>
                            <option value="3">UAT Completed</option>
                            <option value="4">Production Completed</option>
                        </select>
                        <select v-model="filterPriority" class="rounded-xl border-slate-200 text-sm">
                            <option value="">All priorities</option>
                            <option value="1">Low</option>
                            <option value="2">Medium</option>
                            <option value="3">High</option>
                            <option value="4">Critical</option>
                        </select>
                        <input v-model="filterFrom" type="date" class="rounded-xl border-slate-200 text-sm" title="Created from" />
                        <input v-model="filterTo" type="date" class="rounded-xl border-slate-200 text-sm" title="Created to" />
                        <button
                            v-if="hasFilters"
                            type="button"
                            @click="clearFilters"
                            class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50"
                        >
                            Clear filters
                        </button>
                    </div>
                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[1100px] divide-y divide-slate-100">

                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Deployment
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Project
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Type / Priority
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Environment Lifecycle
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Status
                                    </th>

                                    <!-- <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Created By
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Created
                                    </th> -->
                                    <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                <tr
                                    v-for="deployment in filteredDeployments"
                                    :key="deployment.id"
                                    class="transition hover:bg-slate-50/70"
                                >
                                    <!-- Deployment -->
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-mono text-xs font-bold text-indigo-600">
                                                {{ deployment.deployment_no }}
                                            </span>

                                            <span class="mt-1 text-sm font-semibold text-slate-800">
                                                {{ deployment.title }}
                                            </span>

                                            <span
                                                v-if="deployment.module"
                                                class="mt-1 text-xs text-slate-400"
                                            >
                                                {{ deployment.module }}
                                            </span>
                                        </div>
                                    </td>

                                    <!-- Project -->
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-semibold text-slate-700">
                                                {{ deployment.project?.name ?? '-' }}
                                            </span>

                                            <span class="mt-1 font-mono text-xs text-slate-400">
                                                {{ deployment.project?.code ?? '-' }}
                                            </span>
                                        </div>
                                    </td>

                                    <!-- Type / Priority -->
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                                            {{ formatLabel(deployment.change_type) }}
                                        </span>

                                        <p class="mt-2 text-xs text-slate-500">
                                            Priority:
                                            <span class="font-semibold text-slate-700">
                                                {{ formatLabel(deployment.priority) }}
                                            </span>
                                        </p>
                                    </td>
                                    <!-- Environment Lifecycle -->
                                    <td class="px-6 py-4">
                                        <div
                                            v-if="lifecycleStages(deployment).length"
                                            class="min-w-[240px] space-y-2"
                                        >
                                            <!-- Progress Summary -->
                                            <div class="flex items-center justify-between gap-3">
                                                <span class="text-xs font-semibold text-slate-700">
                                                    {{ completedLifecycleCount(deployment) }}
                                                    / {{ lifecycleStages(deployment).length }} completed
                                                </span>

                                                <span class="text-xs font-semibold text-indigo-600">
                                                    {{ lifecycleProgress(deployment) }}%
                                                </span>
                                            </div>

                                            <!-- Progress Bar -->
                                            <div class="h-1.5 overflow-hidden rounded-full bg-slate-100">
                                                <div
                                                    class="h-full rounded-full bg-indigo-500 transition-all duration-300"
                                                    :style="{ width: lifecycleProgress(deployment) + '%' }"
                                                ></div>
                                            </div>

                                            <!-- Environment Stages -->
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <template
                                                    v-for="(stage, index) in lifecycleStages(deployment)"
                                                    :key="stage.id"
                                                >
                                                    <span
                                                        :title="environmentStatusLabel(stage.status)"
                                                        class="inline-flex items-center gap-1.5 rounded-md border px-2 py-1 text-[10px] font-semibold"
                                                        :class="environmentStatusClass(stage.status)"
                                                    >
                                                        <span
                                                            class="h-1.5 w-1.5 rounded-full"
                                                            :class="environmentStatusDotClass(stage.status)"
                                                        ></span>

                                                        {{ stage.environment.name }}
                                                    </span>

                                                    <span
                                                        v-if="index < lifecycleStages(deployment).length - 1"
                                                        class="text-[10px] text-slate-300"
                                                    >
                                                        →
                                                    </span>
                                                </template>
                                            </div>
                                        </div>

                                        <span
                                            v-else
                                            class="text-xs text-slate-400"
                                        >
                                            No environments assigned
                                        </span>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-4">

                                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset" :class="deploymentStatusClass(deployment.status)">{{ deploymentStatusLabel(deployment.status) }}</span>
                                        <!-- <span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-600">
                                            {{ formatLabel(deployment.status) }}
                                        </span> -->
                                    </td>

                                    <!-- Creator -->
                                    <!-- <td class="px-6 py-4">
                                        <span class="text-sm font-medium text-slate-700">
                                            {{ deployment.creator?.name ?? '-' }}
                                        </span>
                                    </td>

                                    <-- Date --
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-slate-500">
                                            {{ formatDate(deployment.created_at) }}
                                        </span>
                                    </td> -->
                                    <!-- Actions -->
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">

                                            <!-- View -->
                                            <Link
                                                :href="route('user.deployments.show', deployment.id)"
                                                title="View Deployment"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </Link>

                                            <!-- Edit -->
                                            <Link
                                                v-if="canEdit(deployment)"
                                                :href="route('user.deployments.edit', deployment.id)"
                                                title="Edit Deployment"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.5 3.5 4 4L8 20H4v-4L16.5 3.5Z" />
                                                </svg>
                                            </Link>

                                            <!-- Delete -->
                                            <button
                                                v-if="canEdit(deployment)"
                                                type="button"
                                                title="Delete Deployment"
                                                @click="deleteDeployment(deployment)"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m3 0-.8 14H5.8L5 6m4 4v6m6-6v6" />
                                                </svg>
                                            </button>

                                        </div>
                                    </td>
                                </tr>

                                <!-- Empty State -->
                                <tr v-if="filteredDeployments.length === 0">
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                            <svg
                                                class="h-7 w-7"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.7"
                                            >
                                                <rect x="3" y="3" width="18" height="18" rx="3" />
                                                <path stroke-linecap="round" d="M8 8h8M8 12h8M8 16h5" />
                                            </svg>
                                        </div>

                                        <h3 class="mt-4 text-sm font-bold text-slate-800">
                                            {{ search ? 'No matching deployments' : 'No deployments yet' }}
                                        </h3>

                                        <p class="mt-1 text-sm text-slate-500">
                                            {{
                                                search
                                                    ? 'Try another search keyword.'
                                                    : 'Deployment records will appear here once they are created.'
                                            }}
                                        </p>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div
                        v-if="deployments.links?.length > 3"
                        class="flex flex-col gap-4 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between"
                    >
                        <p class="text-xs text-slate-500">
                            Showing
                            <span class="font-semibold text-slate-700">
                                {{ deployments.from ?? 0 }}–{{ deployments.to ?? 0 }}
                            </span>
                            of
                            <span class="font-semibold text-slate-700">
                                {{ deployments.total }}
                            </span>
                            deployments
                        </p>

                        <div class="flex flex-wrap items-center gap-1">
                            <template
                                v-for="(link, index) in deployments.links"
                                :key="index"
                            >
                                <Link
                                    v-if="link.url"
                                    :href="link.url"
                                    preserve-scroll
                                    class="rounded-lg px-3 py-2 text-xs font-semibold transition"
                                    :class="link.active
                                        ? 'bg-indigo-600 text-white'
                                        : 'text-slate-600 hover:bg-slate-100'"
                                    v-html="link.label"
                                />

                                <span
                                    v-else
                                    class="cursor-not-allowed rounded-lg px-3 py-2 text-xs text-slate-300"
                                    v-html="link.label"
                                />
                            </template>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>