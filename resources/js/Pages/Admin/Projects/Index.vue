<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { ref, computed, watch } from 'vue';
const page = usePage();

const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3500,
    timerProgressBar: true,
});

const props = defineProps({
    projects: {
        type: Object,
        required: true,
    },
});

const search = ref('');

const filteredProjects = computed(() => {
    const query = search.value.trim().toLowerCase();

    if (!query) {
        return props.projects.data;
    }

    return props.projects.data.filter((project) =>
        [project.name, project.code, project.description]
            .filter(Boolean)
            .some((value) => value.toLowerCase().includes(query)),
    );
});

const deleteSearch = () => {
    search.value = '';
};

const statusLabel = (status) => status === 1 ? 'Active' : 'Inactive';

const formatDate = (date) => {
    if (!date) return '—';

    return new Intl.DateTimeFormat('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    }).format(new Date(date));
};


const togglingProject = ref(null);

const toggleProjectStatus = (project) => {
    if (togglingProject.value !== null) return;

    togglingProject.value = project.id;

    router.patch(
        route('admin.projects.toggle-status', project.id),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                togglingProject.value = null;
            },
        }
    );
};


const deleteProject = (project) => {
    Swal.fire({
        title: 'Delete Project?',
        html: `
            <p class="text-sm text-slate-500">
                Are you sure you want to delete
                <strong>${project.name}</strong>?
            </p>
            <p class="mt-2 text-xs text-rose-500">
                This action cannot be undone.
            </p>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#64748b',
        reverseButtons: true,
        focusCancel: true,
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(
                route('admin.projects.destroy', project.id)
            );
        }
    });
};

watch(
    () => [page.props.flash?.success, page.props.flash?.error],
    ([success, error]) => {
        if (success) {
            Toast.fire({
                icon: 'success',
                title: success,
            });
        }

        if (error) {
            Toast.fire({
                icon: 'error',
                title: error,
            });
        }
    },
    { immediate: true }
);
</script>

<template>
    <Head title="Projects" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-indigo-600">Workspace / Projects</p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                        Project Management
                    </h2>
                </div>

                <Link
                    :href="route('admin.projects.create')"
                    class="mt-3 inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:mt-0"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>
                    New Project
                </Link>
            </div>
        </template>

        <div class="min-h-screen bg-slate-50 py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Total Projects</p>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="4" width="18" height="16" rx="3" />
                                    <path stroke-linecap="round" d="M8 9h8M8 13h5" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                            {{ projects.total }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">Projects in your workspace</p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Active Projects</p>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                            {{ projects.data.filter(project => project.status === 1).length }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">On the current page</p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Total Deployments</p>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                            {{ projects.data.reduce((total, project) => total + project.deployments_count, 0) }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">Across projects on this page</p>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 p-5 sm:p-6">
                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">All Projects</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Manage your applications and track their releases.
                                </p>
                            </div>

                            <div class="relative w-full md:max-w-sm">
                                <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="11" cy="11" r="7" />
                                    <path stroke-linecap="round" d="m16 16 4 4" />
                                </svg>
                                <input
                                    v-model="search"
                                    type="search"
                                    placeholder="Search projects..."
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-10 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                                />
                                <button
                                    v-if="search"
                                    type="button"
                                    aria-label="Clear search"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700"
                                    @click="deleteSearch"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[760px] text-left">
                            <thead>
                                <tr class="border-b border-slate-100 bg-slate-50/70">
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Project</th>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Project Code</th>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Deployments</th>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Created</th>
                                    <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Action</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="project in filteredProjects" :key="project.id" class="transition hover:bg-slate-50/70">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-sm font-bold text-white shadow-sm">
                                                {{ project.name.charAt(0).toUpperCase() }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-slate-900">                                                    
                                                    <Link
                                                        :href="route('admin.projects.show', project.id)"
                                                        class="font-semibold text-slate-900 transition hover:text-indigo-600"
                                                    >
                                                        {{ project.name }}
                                                    </Link>
                                                </p>
                                                <p class="mt-1 max-w-xs truncate text-xs text-slate-500">
                                                    {{ project.description || 'No description added' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 font-mono text-xs font-medium text-slate-600">
                                            {{ project.code }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm font-semibold text-slate-800">{{ project.deployments_count }}</span>
                                    </td>
                                    <!-- <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold"
                                            :class="project.status === 1 ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20' : 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-500/20'"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full" :class="project.status === 1 ? 'bg-emerald-500' : 'bg-slate-400'"></span>
                                            {{ statusLabel(project.status) }}
                                        </span>
                                    </td> -->

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <button
                                                type="button"
                                                @click="toggleProjectStatus(project)"
                                                :disabled="togglingProject === project.id"
                                                role="switch"
                                                :aria-checked="Number(project.status) === 1"
                                                :aria-label="`Change ${project.name} status`"
                                                class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors duration-200 focus:outline-none focus:ring-4 focus:ring-indigo-100 disabled:cursor-wait disabled:opacity-60"
                                                :class="Number(project.status) === 1
                                                    ? 'bg-emerald-500'
                                                    : 'bg-slate-300'"
                                            >
                                                <span
                                                    class="inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200"
                                                    :class="Number(project.status) === 1
                                                        ? 'translate-x-6'
                                                        : 'translate-x-1'"
                                                ></span>
                                            </button>

                                            <span
                                                class="text-xs font-semibold"
                                                :class="Number(project.status) === 1
                                                    ? 'text-emerald-700'
                                                    : 'text-slate-500'"
                                            >
                                                {{ Number(project.status) === 1 ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-slate-500">
                                        {{ formatDate(project.created_at) }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <Link
                                                :href="route('admin.projects.show', project.id)"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600"
                                            >
                                                <svg
                                                    class="h-4 w-4"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                >
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                                View
                                            </Link>
                                            <Link
                                                :href="route('admin.projects.edit', project.id)"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 5 4 4M4 20l4-.8L19 8a2.12 2.12 0 0 0-3-3L5 16l-1 4Z" />
                                                </svg>
                                                Edit
                                            </Link>
    
                                            <button
                                                type="button"
                                                @click="deleteProject(project)"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-100"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 6V4h8v2" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19 6-1 14H6L5 6" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 11v5m4-5v5" />
                                                </svg>
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <tr v-if="filteredProjects.length === 0">
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                                <circle cx="11" cy="11" r="7" />
                                                <path stroke-linecap="round" d="m16 16 4 4" />
                                            </svg>
                                        </div>
                                        <h4 class="mt-4 text-sm font-semibold text-slate-900">
                                            {{ search ? 'No matching projects' : 'No projects yet' }}
                                        </h4>
                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ search ? 'Try another name or project code.' : 'Create your first project to start tracking deployments.' }}
                                        </p>
                                        <button
                                            v-if="search"
                                            type="button"
                                            class="mt-3 text-sm font-semibold text-indigo-600 hover:text-indigo-700"
                                            @click="deleteSearch"
                                        >
                                            Clear search
                                        </button>
                                        <Link
                                            v-else
                                            :href="route('admin.projects.create')"
                                            class="mt-4 inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                                        >
                                            Create first project
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-if="projects.links.length > 3" class="flex flex-col gap-4 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <p class="text-sm text-slate-500">
                            Showing <span class="font-semibold text-slate-700">{{ projects.from ?? 0 }}–{{ projects.to ?? 0 }}</span>
                            of <span class="font-semibold text-slate-700">{{ projects.total }}</span> projects
                        </p>
                        <div class="flex flex-wrap items-center gap-1">
                            <template v-for="(link, index) in projects.links" :key="index">
                                <button
                                    v-if="link.url"
                                    type="button"
                                    class="min-w-9 rounded-lg px-3 py-2 text-sm font-medium transition"
                                    :class="link.active ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                                    :aria-label="link.label"
                                    @click="router.visit(link.url)"
                                    v-html="link.label"
                                />
                                <span v-else class="min-w-9 px-3 py-2 text-center text-sm text-slate-300" v-html="link.label"></span>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>