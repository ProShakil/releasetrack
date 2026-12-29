<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import Swal from 'sweetalert2';

const props = defineProps({
    deployment: {
        type: Object,
        required: true,
    },
});

const deployment = computed(() => props.deployment);

const showFileModal = ref(false);

const fileForm = useForm({
    file_type: 1,
    file_path: '',
    change_type: 1,
    description: '',
});

const openFileModal = () => {
    fileForm.reset();
    fileForm.clearErrors();
    showFileModal.value = true;
};

const closeFileModal = () => {
    showFileModal.value = false;
    fileForm.reset();
    fileForm.clearErrors();
    editingFileId.value = null;
};

const editingFileId = ref(null);

const editFile = (file) => {
    editingFileId.value = file.id;

    fileForm.clearErrors();
    fileForm.file_type = file.file_type;
    fileForm.file_path = file.file_path;
    fileForm.change_type = file.change_type;
    fileForm.description = file.description || '';

    showFileModal.value = true;
};

const submitFile = () => {
    const options = {
        preserveScroll: true,
        onSuccess: () => closeFileModal(),
    };

    if (editingFileId.value) {
        fileForm.put(
            route('user.deployments.files.update', [
                deployment.value.id,
                editingFileId.value,
            ]),
            options
        );
    } else {
        fileForm.post(
            route('user.deployments.files.store', deployment.value.id),
            options
        );
    }
};

const deleteFile = (file) => {
    Swal.fire({
        title: 'Are you sure?',
        text: `You are about to delete "${file.file_path}".`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            fileForm.delete(
                route('user.deployments.files.destroy', [
                    deployment.value.id,
                    file.id,
                ]),
                {
                    preserveScroll: true,
                    onSuccess: () => {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'File change deleted successfully.',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                        });
                    },
                }
            );
        }
    });
};

// Database Change Management

const showDatabaseModal = ref(false);
const editingDatabaseChangeId = ref(null);

const databaseForm = useForm({
    change_type: 1,
    table_name: '',
    column_name: '',
    description: '',
});

const openDatabaseModal = () => {
    databaseForm.reset();
    databaseForm.clearErrors();
    editingDatabaseChangeId.value = null;
    showDatabaseModal.value = true;
};

const closeDatabaseModal = () => {
    showDatabaseModal.value = false;
    databaseForm.reset();
    databaseForm.clearErrors();
    editingDatabaseChangeId.value = null;
};

const editDatabaseChange = (change) => {
    editingDatabaseChangeId.value = change.id;

    databaseForm.clearErrors();
    databaseForm.change_type = change.change_type;
    databaseForm.table_name = change.table_name;
    databaseForm.column_name = change.column_name || '';
    databaseForm.description = change.description || '';

    showDatabaseModal.value = true;
};

const submitDatabaseChange = () => {
    const options = {
        preserveScroll: true,
        onSuccess: () => closeDatabaseModal(),
    };

    if (editingDatabaseChangeId.value) {
        databaseForm.put(
            route('user.deployments.database-changes.update', [
                deployment.value.id,
                editingDatabaseChangeId.value,
            ]),
            options
        );
    } else {
        databaseForm.post(
            route('user.deployments.database-changes.store', deployment.value.id),
            options
        );
    }
};

const deleteDatabaseChange = (change) => {
    Swal.fire({
        title: 'Are you sure?',
        text: `You are about to delete the database change for "${change.table_name}".`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            databaseForm.delete(
                route('user.deployments.database-changes.destroy', [
                    deployment.value.id,
                    change.id,
                ]),
                {
                preserveScroll: true,
                onSuccess: () => {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Database change deleted successfully.',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                    });
                },
            }
            );
        }
    });
};



// Server Change Management

const showServerModal = ref(false);
const editingServerChangeId = ref(null);

const serverForm = useForm({
    environment_id: null,
    change_type: 1,
    description: '',
});

const openServerModal = () => {
    serverForm.reset();
    serverForm.clearErrors();
    editingServerChangeId.value = null;
    showServerModal.value = true;
};

const closeServerModal = () => {
    showServerModal.value = false;
    serverForm.reset();
    serverForm.clearErrors();
    editingServerChangeId.value = null;
};

const editServerChange = (change) => {
    editingServerChangeId.value = change.id;

    serverForm.clearErrors();
    serverForm.environment_id = change.environment_id || null;
    serverForm.change_type = change.change_type;
    serverForm.description = change.description;

    showServerModal.value = true;
};

const submitServerChange = () => {
    const options = {
        preserveScroll: true,
        onSuccess: () => closeServerModal(),
    };

    serverForm.transform((data) => ({
        ...data,
        environment_id: data.environment_id || null,
    }));

    if (editingServerChangeId.value) {
        serverForm.put(
            route('user.deployments.server-changes.update', [
                deployment.value.id,
                editingServerChangeId.value,
            ]),
            options
        );
    } else {
        serverForm.post(
            route('user.deployments.server-changes.store', deployment.value.id),
            options
        );
    }
};

const deleteServerChange = (change) => {
    Swal.fire({
        title: 'Are you sure?',
        text: 'You are about to delete this server change.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            serverForm.delete(
                route('user.deployments.server-changes.destroy', [
                    deployment.value.id,
                    change.id,
                ]),
                {
                    preserveScroll: true,
                    onSuccess: () => {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Server change deleted successfully.',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                        });
                    },
                }
            );
        }
    });
};



// Environment Lifecycle Status Management

const showEnvironmentStatusModal = ref(false);
const editingDeploymentEnvironmentId = ref(null);

const environmentStatusForm = useForm({
    status: 1,
    remarks: '',
});

const editEnvironmentStatus = (stage) => {
    editingDeploymentEnvironmentId.value = stage.id;

    environmentStatusForm.clearErrors();
    environmentStatusForm.status = stage.status;
    environmentStatusForm.remarks = stage.remarks || '';

    showEnvironmentStatusModal.value = true;
};

const closeEnvironmentStatusModal = () => {
    showEnvironmentStatusModal.value = false;
    editingDeploymentEnvironmentId.value = null;
    environmentStatusForm.reset();
    environmentStatusForm.clearErrors();
};

const submitEnvironmentStatus = () => {
    environmentStatusForm.patch(
        route('user.deployments.environments.update-status', [
            deployment.value.id,
            editingDeploymentEnvironmentId.value,
        ]),
        {
            preserveScroll: true,
            onSuccess: () => {
                closeEnvironmentStatusModal();

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Environment status updated successfully.',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                });
            },
        }
    );
};




const priorities = {
    1: 'Low',
    2: 'Medium',
    3: 'High',
    4: 'Critical',
};

const priorityClasses = {
    1: 'bg-slate-100 text-slate-700',
    2: 'bg-blue-100 text-blue-700',
    3: 'bg-amber-100 text-amber-700',
    4: 'bg-red-100 text-red-700',
};

const environmentStatuses = {
    1: 'Pending',
    2: 'In Progress',
    3: 'Completed',
    4: 'Failed',
};

const environmentStatusClasses = {
    1: 'bg-slate-100 text-slate-600',
    2: 'bg-blue-100 text-blue-700',
    3: 'bg-emerald-100 text-emerald-700',
    4: 'bg-red-100 text-red-700',
};

const fileTypes = {
    1: 'Controller',
    2: 'Model',
    3: 'Service',
    4: 'Repository',
    5: 'Request',
    6: 'View',
    7: 'Route',
    8: 'Middleware',
    9: 'Job',
    10: 'Command',
    11: 'Migration',
    12: 'Config',
    13: 'JavaScript',
    14: 'CSS',
    15: 'Other',
};

const fileChangeTypes = {
    1: 'Added',
    2: 'Modified',
    3: 'Deleted',
};

const fileChangeClasses = {
    1: 'bg-emerald-50 text-emerald-700',
    2: 'bg-blue-50 text-blue-700',
    3: 'bg-red-50 text-red-700',
};

const databaseChangeTypes = {
    1: 'Create Table',
    2: 'Alter Table',
    3: 'Drop Table',
    4: 'Add Column',
    5: 'Modify Column',
    6: 'Drop Column',
    7: 'Add Index',
    8: 'Drop Index',
    9: 'Data Change',
    10: 'Other',
};

const serverChangeTypes = {
    1: 'Environment Variable',
    2: 'Server Config',
    3: 'PHP Config',
    4: 'Web Server Config',
    5: 'Queue / Worker',
    6: 'Cron Job',
    7: 'Storage',
    8: 'Cache',
    9: 'Permission',
    10: 'Other',
};

const lifecycleStages = computed(() => {
    return [...(deployment.value.deployment_environments || [])]
        .sort((a, b) => (a.environment.sort_order - b.environment.sort_order) || (a.environment.id - b.environment.id));
});

const completedStages = computed(() => {
    return lifecycleStages.value.filter(stage => Number(stage.status) === 3).length;
});

const lifecyclePercentage = computed(() => {
    if (!lifecycleStages.value.length) return 0;

    return Math.round(
        (completedStages.value / lifecycleStages.value.length) * 100
    );
});

const formatDate = (date) => {
    if (!date) return '—';

    return new Date(date).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
};

const formatDateTime = (date) => {
    if (!date) return '—';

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
    <Head :title="`Deployment ${deployment.deployment_no}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <Link
                        :href="route('user.deployments.index')"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600"
                        aria-label="Back to deployments"
                    >
                        <svg
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 18l-6-6 6-6"
                            />
                        </svg>
                    </Link>

                    <div>
                        <p class="text-sm font-medium text-indigo-600">
                            Workspace / Deployments / Details
                        </p>

                        <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                            Deployment Details
                        </h2>
                    </div>
                </div>

                <div class="flex items-center gap-3 text-sm font-semibold text-slate-500 sm:pr-1">
                    <a :href="route('user.deployments.print', deployment.id)" target="_blank" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-50">Print checklist</a>
                    {{ deployment.deployment_no }}
                </div>
            </div>
        </template>
        
        <div class="space-y-6 px-4 pb-8 sm:px-6 lg:px-8 mt-5">
            <!-- Deployment Overview -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Deployment Number
                            </p>
                            <h2 class="mt-1 text-xl font-bold text-indigo-700">
                                {{ deployment.deployment_no }}
                            </h2>
                        </div>

                        <span
                            class="rounded-full px-3 py-1.5 text-xs font-semibold"
                            :class="priorityClasses[deployment.priority] || 'bg-slate-100 text-slate-600'"
                        >
                            {{ priorities[deployment.priority] || 'Unknown' }} Priority
                        </span>
                    </div>
                </div>

                <div class="grid gap-6 p-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Title</p>
                        <p class="mt-1.5 font-semibold text-slate-800">{{ deployment.title }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Project</p>
                        <p class="mt-1.5 font-semibold text-slate-800">
                            {{ deployment.project?.name || '—' }}
                        </p>
                        <p class="text-xs text-slate-500">{{ deployment.project?.code }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Module</p>
                        <p class="mt-1.5 font-semibold text-slate-800">{{ deployment.module || '—' }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Change Type</p>
                        <p class="mt-1.5 font-semibold capitalize text-slate-800">
                            {{ deployment.change_type || '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Created By</p>
                        <p class="mt-1.5 font-semibold text-slate-800">
                            {{ deployment.creator?.name || '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Created At</p>
                        <p class="mt-1.5 font-semibold text-slate-800">
                            {{ formatDate(deployment.created_at) }}
                        </p>
                    </div>

                    <div v-if="deployment.scheduled_at" class="sm:col-span-2 lg:col-span-3">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Scheduled Release</p>
                        <p class="mt-1.5 font-semibold text-slate-800">{{ new Date(deployment.scheduled_at).toLocaleString('en-GB') }}</p>
                    </div>

                    <div v-if="deployment.rollback_notes" class="sm:col-span-2 lg:col-span-3">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Rollback Notes</p>
                        <p class="mt-1.5 whitespace-pre-line text-sm text-slate-700">{{ deployment.rollback_notes }}</p>
                    </div>
                    <div v-if="deployment.description" class="sm:col-span-2 lg:col-span-3">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Description</p>
                        <p class="mt-1.5 whitespace-pre-line text-sm leading-6 text-slate-700">
                            {{ deployment.description }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Environment Lifecycle -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Environment Lifecycle</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Deployment progress across project environments.
                        </p>
                    </div>

                    <div class="text-sm font-semibold text-slate-700">
                        {{ completedStages }}/{{ lifecycleStages.length }} Completed
                        <span class="ml-1 text-indigo-600">({{ lifecyclePercentage }}%)</span>
                    </div>
                </div>

                <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100">
                    <div
                        class="h-full rounded-full bg-indigo-600 transition-all"
                        :style="{ width: `${lifecyclePercentage}%` }"
                    ></div>
                </div>

                <div v-if="lifecycleStages.length" class="mt-6 space-y-3">
                    <div
                        v-for="(stage, index) in lifecycleStages"
                        :key="stage.id"
                        class="flex flex-col gap-3 rounded-xl border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between"
                    >
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-bold text-slate-600">
                                {{ index + 1 }}
                            </div>

                            <div>
                                <p class="font-semibold text-slate-800">
                                    {{ stage.environment?.name || 'Environment' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ stage.environment?.code || '' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 sm:justify-end">
                            <div class="text-xs text-slate-500">
                                <span v-if="stage.deployedBy">
                                    By {{ stage.deployed_by?.name || '—' }}
                                </span>
                                <span v-if="stage.deployed_at">
                                    · {{ formatDateTime(stage.deployed_at) }}
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span
                                    class="rounded-full px-3 py-1.5 text-xs font-semibold"
                                    :class="environmentStatusClasses[stage.status] || 'bg-slate-100 text-slate-600'"
                                >
                                    {{ environmentStatuses[stage.status] || 'Unknown' }}
                                </span>

                                <button
                                    type="button"
                                    @click="editEnvironmentStatus(stage)"
                                    class="rounded-lg border border-indigo-200 px-3 py-1.5 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-50"
                                >
                                    Update Status
                                </button>
                            </div>
                        </div>

                        <p
                            v-if="stage.remarks"
                            class="w-full text-sm text-slate-600 sm:pl-12"
                        >
                            {{ stage.remarks }}
                        </p>
                    </div>
                </div>

                <div v-else class="rounded-xl bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">
                    No environment lifecycle records found.
                </div>
            </div>

            <!-- File Changes -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
                    <div>
                        <h3 class="font-bold text-slate-900">File Changes</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ deployment.files?.length || 0 }} file(s) included in this deployment.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="openFileModal"
                        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                        </svg>
                        Add File
                    </button>
                </div>

                <div v-if="deployment.files?.length" class="overflow-x-auto">
                    <table class="w-full min-w-[700px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-6 py-3 font-semibold">File Path</th>
                                <th class="px-6 py-3 font-semibold">File Type</th>
                                <th class="px-6 py-3 font-semibold">Change</th>
                                <th class="px-6 py-3 font-semibold">Description</th>
                                <th class="px-6 py-4 text-right font-semibold text-slate-600">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="file in deployment.files" :key="file.id">
                                <td class="px-6 py-4 font-medium text-slate-800">
                                    <span class="break-all">{{ file.file_path }}</span>
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ fileTypes[file.file_type] || 'Other' }}
                                </td>

                                <td class="px-6 py-4">
                                    <span
                                        class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                        :class="fileChangeClasses[file.change_type] || 'bg-slate-100 text-slate-600'"
                                    >
                                        {{ fileChangeTypes[file.change_type] || 'Unknown' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ file.description || '—' }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button
                                            type="button"
                                            @click="editFile(file)"
                                            class="rounded-lg p-2 text-indigo-600 transition hover:bg-indigo-50"
                                            title="Edit File"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.687a2.25 2.25 0 1 1 3.182 3.182l-9.193 9.193a4.5 4.5 0 0 1-1.897 1.13l-3.36.96.96-3.36a4.5 4.5 0 0 1 1.13-1.897l7.491-7.521Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 7.5 16.5 4.5" />
                                            </svg>
                                        </button>

                                        <button
                                            type="button"
                                            @click="deleteFile(file)"
                                            class="rounded-lg p-2 text-red-600 transition hover:bg-red-50"
                                            title="Delete File"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12m-10 0V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2m2 0-.7 13H9.7L9 7m3 4v5m3-5v5" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="px-6 py-10 text-center text-sm text-slate-500">
                    No file changes added.
                </div>
            </div>

            <!-- Database Changes -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
                    <div>
                        <h3 class="font-bold text-slate-900">Database Changes</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ deployment.database_changes?.length || 0 }} database change(s).
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="openDatabaseModal"
                        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                        </svg>
                        Add Database Change
                    </button>
                </div>

                <div v-if="deployment.database_changes?.length" class="overflow-x-auto">
                    <table class="w-full min-w-[650px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-6 py-3 font-semibold">Change Type</th>
                                <th class="px-6 py-3 font-semibold">Table</th>
                                <th class="px-6 py-3 font-semibold">Column</th>
                                <th class="px-6 py-3 font-semibold">Description</th>
                                <th class="px-6 py-4 text-right font-semibold text-slate-600">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="change in deployment.database_changes" :key="change.id">
                                <td class="px-6 py-4 font-medium text-slate-800">
                                    {{ databaseChangeTypes[change.change_type] || 'Other' }}
                                </td>

                                <td class="px-6 py-4 text-slate-700">
                                    {{ change.table_name }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ change.column_name || '—' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ change.description || '—' }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button
                                            type="button"
                                            @click="editDatabaseChange(change)"
                                            class="rounded-lg p-2 text-indigo-600 transition hover:bg-indigo-50"
                                            title="Edit Database Change"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m16.862 4.487 1.687-1.687a2.25 2.25 0 1 1 3.182 3.182l-9.193 9.193a4.5 4.5 0 0 1-1.897 1.13l-3.36.96.96-3.36a4.5 4.5 0 0 1 1.13-1.897l7.491-7.521Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19.5 7.5 16.5 4.5" />
                                            </svg>
                                        </button>

                                        <button
                                            type="button"
                                            @click="deleteDatabaseChange(change)"
                                            class="rounded-lg p-2 text-red-600 transition hover:bg-red-50"
                                            title="Delete Database Change"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6 7h12m-10 0V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2m2 0-.7 13H9.7L9 7m3 4v5m3-5v5" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="px-6 py-10 text-center text-sm text-slate-500">
                    No database changes added.
                </div>
            </div>

            <!-- Server Changes -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
                    <div>
                        <h3 class="font-bold text-slate-900">Server Changes</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ deployment.server_changes?.length || 0 }} server change(s).
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="openServerModal"
                        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                        </svg>
                        Add Server Change
                    </button>
                </div>

                <div v-if="deployment.server_changes?.length" class="divide-y divide-slate-100">
                    <div
                        v-for="change in deployment.server_changes"
                        :key="change.id"
                        class="flex flex-col gap-2 px-6 py-4 sm:flex-row sm:items-start sm:justify-between"
                    >
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-slate-800">
                                {{ serverChangeTypes[change.change_type] || 'Other' }}
                            </p>
                            <p class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-600">
                                {{ change.description }}
                            </p>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <span
                                v-if="change.environment"
                                class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600"
                            >
                                {{ change.environment.name }}
                            </span>

                            <button
                                type="button"
                                @click="editServerChange(change)"
                                class="rounded-lg p-2 text-indigo-600 transition hover:bg-indigo-50"
                                title="Edit Server Change"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4" fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 1.687-1.687a2.25 2.25 0 1 1 3.182 3.182l-9.193 9.193a4.5 4.5 0 0 1-1.897 1.13l-3.36.96.96-3.36a4.5 4.5 0 0 1 1.13-1.897l7.491-7.521Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 7.5 16.5 4.5" />
                                </svg>
                            </button>

                            <button
                                type="button"
                                @click="deleteServerChange(change)"
                                class="rounded-lg p-2 text-red-600 transition hover:bg-red-50"
                                title="Delete Server Change"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4" fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6 7h12m-10 0V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2m2 0-.7 13H9.7L9 7m3 4v5m3-5v5" />
                                </svg>
                            </button>
                        </div>

                        <span
                            v-if="change.environment"
                            class="shrink-0 rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600"
                        >
                            {{ change.environment.name }}
                        </span>
                    </div>
                </div>

                <div v-else class="px-6 py-10 text-center text-sm text-slate-500">
                    No server changes added.
                </div>
            </div>

        </div>

        <!-- Activity History -->
            <div class="mx-4 mb-8 overflow-hidden sm:mx-6 lg:mx-8 rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <h3 class="text-base font-bold text-slate-900">Activity History</h3>
                </div>
                <ul class="divide-y divide-slate-100 px-6 text-sm">
                    <li v-for="log in deployment.activity_logs" :key="log.id" class="flex flex-wrap gap-x-3 py-3 text-slate-600">
                        <span class="text-xs text-slate-400">{{ new Date(log.created_at).toLocaleString('en-GB') }}</span>
                        <span>{{ log.description }}</span>
                        <span class="text-slate-400">&mdash; {{ log.user?.name ?? 'System' }}</span>
                    </li>
                    <li v-if="!deployment.activity_logs?.length" class="py-6 text-center text-slate-500">No activity recorded yet.</li>
                </ul>
            </div>
        <!-- Add File Modal -->
        <div
            v-if="showFileModal"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/50 p-4"
            @click.self="closeFileModal"
        >
            <div class="w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Add File Change</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Add a file included in this deployment.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="closeFileModal"
                        class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m18 6-12 12M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="submitFile">
                    <div class="space-y-5 p-6">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                File Type <span class="text-red-500">*</span>
                            </label>

                            <select
                                v-model="fileForm.file_type"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option :value="1">Controller</option>
                                <option :value="2">Model</option>
                                <option :value="3">Service</option>
                                <option :value="4">Repository</option>
                                <option :value="5">Request</option>
                                <option :value="6">View</option>
                                <option :value="7">Route</option>
                                <option :value="8">Middleware</option>
                                <option :value="9">Job</option>
                                <option :value="10">Command</option>
                                <option :value="11">Migration</option>
                                <option :value="12">Config</option>
                                <option :value="13">JavaScript</option>
                                <option :value="14">CSS</option>
                                <option :value="15">Other</option>
                            </select>

                            <p v-if="fileForm.errors.file_type" class="mt-1 text-sm text-red-600">
                                {{ fileForm.errors.file_type }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                File Path <span class="text-red-500">*</span>
                            </label>

                            <input
                                v-model="fileForm.file_path"
                                type="text"
                                placeholder="e.g. app/Http/Controllers/UserController.php"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />

                            <p v-if="fileForm.errors.file_path" class="mt-1 text-sm text-red-600">
                                {{ fileForm.errors.file_path }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Change Type <span class="text-red-500">*</span>
                            </label>

                            <select
                                v-model="fileForm.change_type"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option :value="1">Added</option>
                                <option :value="2">Modified</option>
                                <option :value="3">Deleted</option>
                            </select>

                            <p v-if="fileForm.errors.change_type" class="mt-1 text-sm text-red-600">
                                {{ fileForm.errors.change_type }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Description
                            </label>

                            <textarea
                                v-model="fileForm.description"
                                rows="3"
                                placeholder="Describe the changes made in this file..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            ></textarea>

                            <p v-if="fileForm.errors.description" class="mt-1 text-sm text-red-600">
                                {{ fileForm.errors.description }}
                            </p>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4">
                        <button
                            type="button"
                            @click="closeFileModal"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            :disabled="fileForm.processing"
                            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {{ fileForm.processing ? 'Saving...' : 'Save File' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add/Edit Database Change Modal -->
        <div
            v-if="showDatabaseModal"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/50 p-4"
            @click.self="closeDatabaseModal"
        >
            <div class="w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            {{ editingDatabaseChangeId ? 'Edit Database Change' : 'Add Database Change' }}
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Manage database changes included in this deployment.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="closeDatabaseModal"
                        class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m18 6-12 12M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="submitDatabaseChange">
                    <div class="space-y-5 p-6">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Change Type <span class="text-red-500">*</span>
                            </label>

                            <select
                                v-model="databaseForm.change_type"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option :value="1">Create Table</option>
                                <option :value="2">Alter Table</option>
                                <option :value="3">Drop Table</option>
                                <option :value="4">Add Column</option>
                                <option :value="5">Modify Column</option>
                                <option :value="6">Drop Column</option>
                                <option :value="7">Add Index</option>
                                <option :value="8">Drop Index</option>
                                <option :value="9">Data Change</option>
                                <option :value="10">Other</option>
                            </select>

                            <p v-if="databaseForm.errors.change_type" class="mt-1 text-sm text-red-600">
                                {{ databaseForm.errors.change_type }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Table Name <span class="text-red-500">*</span>
                            </label>

                            <input
                                v-model="databaseForm.table_name"
                                type="text"
                                maxlength="150"
                                placeholder="e.g. users"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />

                            <p v-if="databaseForm.errors.table_name" class="mt-1 text-sm text-red-600">
                                {{ databaseForm.errors.table_name }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Column Name
                            </label>

                            <input
                                v-model="databaseForm.column_name"
                                type="text"
                                maxlength="150"
                                placeholder="e.g. email_verified_at"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />

                            <p v-if="databaseForm.errors.column_name" class="mt-1 text-sm text-red-600">
                                {{ databaseForm.errors.column_name }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Description
                            </label>

                            <textarea
                                v-model="databaseForm.description"
                                rows="3"
                                placeholder="Describe the database changes..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            ></textarea>

                            <p v-if="databaseForm.errors.description" class="mt-1 text-sm text-red-600">
                                {{ databaseForm.errors.description }}
                            </p>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4">
                        <button
                            type="button"
                            @click="closeDatabaseModal"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            :disabled="databaseForm.processing"
                            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {{ databaseForm.processing ? 'Saving...' : (editingDatabaseChangeId ? 'Update Change' : 'Save Change') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>


        <!-- Server Change Modal -->
        <div
            v-if="showServerModal"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/50 p-4"
            @click.self="closeServerModal"
        >
            <div class="w-full max-w-2xl rounded-2xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            {{ editingServerChangeId ? 'Edit Server Change' : 'Add Server Change' }}
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Manage server configuration changes for this deployment.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="closeServerModal"
                        class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m18 6-12 12M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="submitServerChange" class="space-y-5 px-6 py-6">
                    <!-- Environment -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Environment
                        </label>

                        <select
                            v-model="serverForm.environment_id"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option :value="null">Global / Not Environment Specific</option>

                            <option
                                v-for="stage in deployment.deployment_environments"
                                :key="stage.id"
                                :value="stage.environment_id"
                            >
                                {{ stage.environment?.name || 'Unknown Environment' }}
                            </option>
                        </select>

                        <p v-if="serverForm.errors.environment_id" class="mt-1 text-sm text-red-600">
                            {{ serverForm.errors.environment_id }}
                        </p>
                    </div>

                    <!-- Change Type -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Change Type <span class="text-red-500">*</span>
                        </label>

                        <select
                            v-model="serverForm.change_type"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option :value="1">Environment Variable</option>
                            <option :value="2">Server Config</option>
                            <option :value="3">PHP Config</option>
                            <option :value="4">Web Server Config</option>
                            <option :value="5">Queue / Worker</option>
                            <option :value="6">Cron Job</option>
                            <option :value="7">Storage</option>
                            <option :value="8">Cache</option>
                            <option :value="9">Permission</option>
                            <option :value="10">Other</option>
                        </select>

                        <p v-if="serverForm.errors.change_type" class="mt-1 text-sm text-red-600">
                            {{ serverForm.errors.change_type }}
                        </p>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Description <span class="text-red-500">*</span>
                        </label>

                        <textarea
                            v-model="serverForm.description"
                            rows="4"
                            required
                            placeholder="Describe the server change..."
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        ></textarea>

                        <p v-if="serverForm.errors.description" class="mt-1 text-sm text-red-600">
                            {{ serverForm.errors.description }}
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                        <button
                            type="button"
                            @click="closeServerModal"
                            class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            :disabled="serverForm.processing"
                            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {{ serverForm.processing ? 'Saving...' : (editingServerChangeId ? 'Update Change' : 'Save Change') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>


        <!-- Environment Status Modal -->
        <div
            v-if="showEnvironmentStatusModal"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/50 p-4"
            @click.self="closeEnvironmentStatusModal"
        >
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            Update Environment Status
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Update deployment progress for this environment.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="closeEnvironmentStatusModal"
                        class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m18 6-12 12M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="submitEnvironmentStatus" class="space-y-5 px-6 py-6">
                    <!-- Status -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Deployment Status <span class="text-red-500">*</span>
                        </label>

                        <select
                            v-model="environmentStatusForm.status"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option :value="1">Pending</option>
                            <option :value="2">In Progress</option>
                            <option :value="3">Completed</option>
                            <option :value="4">Failed</option>
                        </select>

                        <p v-if="environmentStatusForm.errors.status" class="mt-1 text-sm text-red-600">
                            {{ environmentStatusForm.errors.status }}
                        </p>
                    </div>

                    <!-- Remarks -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Remarks
                        </label>

                        <textarea
                            v-model="environmentStatusForm.remarks"
                            rows="4"
                            placeholder="Add deployment notes or remarks..."
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        ></textarea>

                        <p v-if="environmentStatusForm.errors.remarks" class="mt-1 text-sm text-red-600">
                            {{ environmentStatusForm.errors.remarks }}
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                        <button
                            type="button"
                            @click="closeEnvironmentStatusModal"
                            class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            :disabled="environmentStatusForm.processing"
                            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {{ environmentStatusForm.processing ? 'Updating...' : 'Update Status' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>



    </AuthenticatedLayout>
</template>