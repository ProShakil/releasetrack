

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    projects: {
        type: Array,
        default: () => [],
    },
    deployment: {
        type: Object,
        default: null,
    },
});

const isEditing = computed(() => !!props.deployment);

const form = useForm({
    project_id: props.deployment?.project_id ?? '',
    title: props.deployment?.title ?? '',
    module: props.deployment?.module ?? '',
    change_type: props.deployment?.change_type ?? 'feature',
    priority: props.deployment?.priority ?? 2,
    description: props.deployment?.description ?? '',
    scheduled_at: props.deployment?.scheduled_at ?? '',
    rollback_notes: props.deployment?.rollback_notes ?? '',
});

const changeTypes = [
    { value: 'feature', label: 'Feature' },
    { value: 'bugfix', label: 'Bug Fix' },
    { value: 'hotfix', label: 'Hotfix' },
    { value: 'enhancement', label: 'Enhancement' },
    { value: 'maintenance', label: 'Maintenance' },
];

const priorities = [
    { value: 1, label: 'Low', description: 'Minor change, low impact' },
    { value: 2, label: 'Medium', description: 'Normal development change' },
    { value: 3, label: 'High', description: 'Important change' },
    { value: 4, label: 'Critical', description: 'Urgent or business-critical change' },
];

const selectedProject = computed(() => {
    if (props.deployment?.project) {
        return props.deployment.project;
    }

    return props.projects.find(
        project => Number(project.id) === Number(form.project_id)
    );
});

const submit = () => {
    if (isEditing.value) {
        form.put(route('user.deployments.update', props.deployment.id));
        return;
    }

    form.post(route('user.deployments.store'));
};
</script>


<template>
    <Head :title="isEditing ? 'Edit Deployment' : 'Create Deployment'" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link
                    :href="route('user.deployments.index')"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600"
                    aria-label="Back to deployments"
                >
                    <svg
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6" />
                    </svg>
                </Link>

                <div>
                    <p class="text-sm font-medium text-indigo-600">
                        Workspace / Deployments / {{ isEditing ? 'Edit' : 'New' }}
                    </p>

                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                        {{ isEditing ? 'Edit Deployment' : 'Create Deployment' }}
                    </h2>
                </div>
            </div>
        </template>

        <div class="min-h-screen bg-slate-50 py-8">
            <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

                <!-- Deployment Form Card -->
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <!-- Card Header -->
                    <div class="border-b border-slate-100 bg-gradient-to-r from-indigo-50 via-white to-violet-50 px-6 py-7 sm:px-8">
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/20">
                                <svg
                                    class="h-6 w-6"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                >
                                    <rect x="3" y="3" width="18" height="18" rx="3" />
                                    <path stroke-linecap="round" d="M12 8v8M8 12h8" />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-lg font-bold text-slate-900">
                                    {{ isEditing ? 'Update Deployment Details' : 'Deployment Details' }}
                                </h3>

                                <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">
                                    {{
                                        isEditing
                                            ? 'Update the deployment information while preserving its existing environment lifecycle and history.'
                                            : 'Create a deployment record to organize project changes and track their progress across environments.'
                                    }}
                                </p>

                                <div
                                    v-if="selectedProject"
                                    class="mt-3 inline-flex items-center gap-2 rounded-lg bg-white/80 px-3 py-1.5 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-100"
                                >
                                    <span>{{ selectedProject.code }}</span>
                                    <span class="text-indigo-300">/</span>
                                    <span>{{ selectedProject.name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form -->
                    <form
                        @submit.prevent="submit"
                        class="space-y-8 p-6 sm:p-8"
                    >
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                            <!-- Project -->
                            <div class="md:col-span-2">
                                <label
                                    for="project_id"
                                    class="mb-2 block text-sm font-semibold text-slate-700"
                                >
                                    Project <span class="text-rose-500">*</span>
                                </label>

                                <div
                                    v-if="isEditing"
                                    class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100 px-4 py-3"
                                >
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ selectedProject?.name }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-slate-500">
                                            {{ selectedProject?.code }}
                                        </p>
                                    </div>

                                    <span class="rounded-lg bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                        Locked
                                    </span>
                                </div>

                                <select
                                    v-else
                                    id="project_id"
                                    v-model="form.project_id"
                                    required
                                    autofocus
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                                    :class="{
                                        'border-rose-400 focus:border-rose-400 focus:ring-rose-50': form.errors.project_id
                                    }"
                                >
                                    <option value="" disabled>Select a project</option>

                                    <option
                                        v-for="project in projects"
                                        :key="project.id"
                                        :value="project.id"
                                    >
                                        {{ project.name }} ({{ project.code }})
                                    </option>
                                </select>

                                <p
                                    v-if="form.errors.project_id"
                                    class="mt-2 text-sm text-rose-600"
                                >
                                    {{ form.errors.project_id }}
                                </p>

                                <p
                                    v-else-if="!isEditing && !projects.length"
                                    class="mt-2 text-xs text-amber-600"
                                >
                                    No active projects available. Please contact an administrator.
                                </p>

                                <p
                                    v-else-if="!isEditing"
                                    class="mt-2 text-xs text-slate-400"
                                >
                                    Select the project for this deployment.
                                </p>
                            </div>

                            <!-- Deployment Title -->
                            <div class="md:col-span-2">
                                <label
                                    for="title"
                                    class="mb-2 block text-sm font-semibold text-slate-700"
                                >
                                    Deployment Title <span class="text-rose-500">*</span>
                                </label>

                                <input
                                    id="title"
                                    v-model="form.title"
                                    type="text"
                                    maxlength="255"
                                    required
                                    placeholder="e.g. Customer Portal Payment Module Update"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                                    :class="{
                                        'border-rose-400 focus:border-rose-400 focus:ring-rose-50': form.errors.title
                                    }"
                                />

                                <p
                                    v-if="form.errors.title"
                                    class="mt-2 text-sm text-rose-600"
                                >
                                    {{ form.errors.title }}
                                </p>

                                <p
                                    v-else
                                    class="mt-2 text-xs text-slate-400"
                                >
                                    Use a recognizable title to identify this deployment.
                                </p>
                            </div>

                            <!-- Module -->
                            <div>
                                <label
                                    for="module"
                                    class="mb-2 block text-sm font-semibold text-slate-700"
                                >
                                    Module
                                    <span class="font-normal text-slate-400">(Optional)</span>
                                </label>

                                <input
                                    id="module"
                                    v-model="form.module"
                                    type="text"
                                    maxlength="150"
                                    placeholder="e.g. Loan Management"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                                    :class="{
                                        'border-rose-400 focus:border-rose-400 focus:ring-rose-50': form.errors.module
                                    }"
                                />

                                <p
                                    v-if="form.errors.module"
                                    class="mt-2 text-sm text-rose-600"
                                >
                                    {{ form.errors.module }}
                                </p>

                                <p
                                    v-else
                                    class="mt-2 text-xs text-slate-400"
                                >
                                    Specify the affected application module.
                                </p>
                            </div>

                            <!-- Change Type -->
                            <div>
                                <label
                                    for="change_type"
                                    class="mb-2 block text-sm font-semibold text-slate-700"
                                >
                                    Change Type <span class="text-rose-500">*</span>
                                </label>

                                <select
                                    id="change_type"
                                    v-model="form.change_type"
                                    required
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                                    :class="{
                                        'border-rose-400 focus:border-rose-400 focus:ring-rose-50': form.errors.change_type
                                    }"
                                >
                                    <option
                                        v-for="type in changeTypes"
                                        :key="type.value"
                                        :value="type.value"
                                    >
                                        {{ type.label }}
                                    </option>
                                </select>

                                <p
                                    v-if="form.errors.change_type"
                                    class="mt-2 text-sm text-rose-600"
                                >
                                    {{ form.errors.change_type }}
                                </p>

                                <p
                                    v-else
                                    class="mt-2 text-xs text-slate-400"
                                >
                                    Select the category of this deployment.
                                </p>
                            </div>

                            <!-- Priority 
                            <div class="md:col-span-2">
                                <label
                                    for="priority"
                                    class="mb-2 block text-sm font-semibold text-slate-700"
                                >
                                    Priority <span class="text-rose-500">*</span>
                                </label>

                                <select
                                    id="priority"
                                    v-model="form.priority"
                                    required
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                                    :class="{
                                        'border-rose-400 focus:border-rose-400 focus:ring-rose-50': form.errors.priority
                                    }"
                                >
                                    <option
                                        v-for="priority in priorities"
                                        :key="priority.value"
                                        :value="priority.value"
                                    >
                                        {{ priority.label }}
                                    </option>
                                </select>

                                <p
                                    v-if="form.errors.priority"
                                    class="mt-2 text-sm text-rose-600"
                                >
                                    {{ form.errors.priority }}
                                </p>

                                <p
                                    v-else
                                    class="mt-2 text-xs text-slate-400"
                                >
                                    Set the importance level of this deployment.
                                </p>
                            </div>-->

                            <!-- Priority -->
                            <div class="md:col-span-2">
                                <label class="mb-3 block text-sm font-semibold text-slate-700">
                                    Priority <span class="text-rose-500">*</span>
                                </label>

                                <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                                    <button
                                        v-for="priority in priorities"
                                        :key="priority.value"
                                        type="button"
                                        @click="form.priority = priority.value"
                                        class="rounded-xl border p-3 text-left transition"
                                        :class="form.priority === priority.value
                                            ? 'border-indigo-500 bg-indigo-50 ring-2 ring-indigo-500/10'
                                            : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50'"
                                    >
                                        <div class="flex items-center justify-between">
                                            <span
                                                class="text-sm font-semibold"
                                                :class="form.priority === priority.value ? 'text-indigo-700' : 'text-slate-700'"
                                            >
                                                {{ priority.label }}
                                            </span>

                                            <span
                                                class="h-4 w-4 rounded-full border flex items-center justify-center"
                                                :class="form.priority === priority.value
                                                    ? 'border-indigo-600 bg-indigo-600'
                                                    : 'border-slate-300'"
                                            >
                                                <span
                                                    v-if="form.priority === priority.value"
                                                    class="h-1.5 w-1.5 rounded-full bg-white"
                                                ></span>
                                            </span>
                                        </div>

                                        <p class="mt-1.5 text-xs leading-4 text-slate-500">
                                            {{ priority.description }}
                                        </p>
                                    </button>
                                </div>

                                <p v-if="form.errors.priority" class="mt-1.5 text-xs text-rose-600">
                                    {{ form.errors.priority }}
                                </p>
                            </div>

                            <!-- Deployment Number Information -->
                            <div class="flex items-start gap-3 rounded-xl border border-indigo-100 bg-indigo-50/60 p-4">
                                <svg
                                    class="mt-0.5 h-5 w-5 shrink-0 text-indigo-600"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <circle cx="12" cy="12" r="9" />
                                    <path stroke-linecap="round" d="M12 11v5m0-8h.01" />
                                </svg>

                                <div>
                                    <p class="text-sm font-semibold text-slate-800">
                                        Deployment Number
                                    </p>

                                    <p class="mt-1 text-xs leading-5 text-slate-600">
                                        <template v-if="isEditing">
                                            <span class="font-semibold text-indigo-700">
                                                {{ deployment.deployment_no }}
                                            </span>
                                            <span class="ml-1">(Automatically assigned)</span>
                                        </template>
                                        <template v-else>
                                            Automatically generated after saving the deployment.
                                            Example: <span class="font-semibold text-indigo-700">DEP-00001</span>
                                        </template>
                                    </p>
                                </div>
                            </div>

                            <!-- Initial Status Information -->
                            <div class="flex items-start gap-3 rounded-xl border border-indigo-100 bg-indigo-50/60 p-4">
                                <svg
                                    class="mt-0.5 h-5 w-5 shrink-0 text-indigo-600"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <circle cx="12" cy="12" r="9" />
                                    <path stroke-linecap="round" d="M12 11v5m0-8h.01" />
                                </svg>

                                <div>
                                    <p class="text-sm font-semibold text-slate-800">
                                         {{ isEditing ? 'Deployment Lifecycle' : 'Initial Deployment Status' }}
                                    </p>

                                    <p class="mt-1 text-xs leading-5 text-slate-600">
                                        <template v-if="isEditing">
                                            Existing environment progress and deployment history will remain unchanged.
                                        </template>
                                        <template v-else>
                                            New deployments are created with
                                            <span class="font-semibold text-indigo-700">Open</span>
                                            status. Active project environments will automatically be added as Pending.
                                        </template>
                                    </p>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <label
                                    for="description"
                                    class="mb-2 block text-sm font-semibold text-slate-700"
                                >
                                    Description
                                    <span class="font-normal text-slate-400">(Optional)</span>
                                </label>

                                <textarea
                                    id="description"
                                    v-model="form.description"
                                    rows="5"
                                    placeholder="Describe the purpose, scope or details of this deployment..."
                                    class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                                    :class="{
                                        'border-rose-400 focus:border-rose-400 focus:ring-rose-50': form.errors.description
                                    }"
                                ></textarea>

                                <div class="mt-2 flex items-center justify-between gap-3">
                                    <p
                                        v-if="form.errors.description"
                                        class="text-sm text-rose-600"
                                    >
                                        {{ form.errors.description }}
                                    </p>

                                    <p
                                        v-else
                                        class="text-xs text-slate-400"
                                    >
                                        Add context to help your team understand this deployment.
                                    </p>

                                    <span class="shrink-0 text-xs tabular-nums text-slate-400">
                                        {{ form.description.length }} characters
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule -->
                            <div class="md:col-span-2">
                                <label for="scheduled_at" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Scheduled Release
                                    <span class="font-normal text-slate-400">(Optional)</span>
                                </label>
                                <input
                                    id="scheduled_at"
                                    v-model="form.scheduled_at"
                                    type="datetime-local"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50 sm:w-72"
                                />
                                <p v-if="form.errors.scheduled_at" class="mt-2 text-sm text-rose-600">{{ form.errors.scheduled_at }}</p>
                            </div>

                            <!-- Rollback Notes -->
                            <div class="md:col-span-2">
                                <label for="rollback_notes" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Rollback Notes
                                    <span class="font-normal text-slate-400">(Optional)</span>
                                </label>
                                <textarea
                                    id="rollback_notes"
                                    v-model="form.rollback_notes"
                                    rows="4"
                                    placeholder="Steps to revert this release if something goes wrong..."
                                    class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 text-slate-800 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                                ></textarea>
                                <p v-if="form.errors.rollback_notes" class="mt-2 text-sm text-rose-600">{{ form.errors.rollback_notes }}</p>
                            </div>
                            <!-- Form Actions -->
                        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs text-slate-400">
                                <span class="text-rose-500">*</span> Required fields
                            </p>

                            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                                <Link
                                    :href="route('user.deployments.index')"
                                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                                >
                                    Cancel
                                </Link>

                                <button
                                    type="submit"
                                    :disabled="form.processing || (!isEditing && !projects.length)"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-100 disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    <svg
                                        v-if="!form.processing && !isEditing"
                                        class="h-5 w-5"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                                    </svg>

                                    <svg
                                        v-if="!form.processing && isEditing"
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 20h9"
                                        />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"
                                        />
                                    </svg>

                                    <svg
                                        v-else
                                        class="h-5 w-5 animate-spin"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                    >
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z" />
                                    </svg>

                                    {{
                                        form.processing
                                            ? (isEditing ? 'Updating deployment...' : 'Creating deployment...')
                                            : (isEditing ? 'Update Deployment' : 'Create Deployment')
                                    }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Security Information -->
                <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4">
                    <svg
                        class="mt-0.5 h-5 w-5 shrink-0 text-slate-400"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <rect x="5" y="10" width="14" height="11" rx="2" />
                        <path stroke-linecap="round" d="M8 10V7a4 4 0 0 1 8 0v3" />
                    </svg>

                    <p class="text-xs leading-5 text-slate-500">
                        Only authorized users can create deployments.
                        This deployment will be associated with the selected project and the currently authenticated user.
                    </p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
