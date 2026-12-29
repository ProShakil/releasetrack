
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    project: {
        type: Object,
        default: null,
    },
});

const isEditing = computed(() => !!props.project);

const form = useForm({
    name: props.project?.name ?? '',
    code: props.project?.code ?? '',
    description: props.project?.description ?? '',
});

const submit = () => {
    if (isEditing.value) {
        form.put(route('admin.projects.update', props.project.id));
    } else {
        form.post(route('admin.projects.store'));
    }
};

const generateCode = () => {
    if (!form.name.trim()) return;

    form.code = form.name
        .trim()
        .toUpperCase()
        .replace(/[^A-Z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '')
        .slice(0, 50);
};
</script>

<template>
    <Head :title="isEditing ? 'Edit Project' : 'Create Project'" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link
                    :href="route('admin.projects.index')"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600"
                    aria-label="Back to projects"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6" />
                    </svg>
                </Link>

                <div>
                    <p class="text-sm font-medium text-indigo-600">
                        Workspace / Projects / {{ isEditing ? 'Edit' : 'New' }}
                    </p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                        {{ isEditing ? 'Edit Project' : 'Create Project' }}
                    </h2>
                </div>
            </div>
        </template>

        <div class="min-h-screen bg-slate-50 py-8">
            <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

                <!-- Project Form Card -->
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <!-- Card Header -->
                    <div class="border-b border-slate-100 bg-gradient-to-r from-indigo-50 via-white to-violet-50 px-6 py-7 sm:px-8">
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/20">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="4" width="18" height="16" rx="3" />
                                    <path stroke-linecap="round" d="M8 9h8M8 13h5M12 16h.01" />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-lg font-bold text-slate-900">
                                    Project details
                                </h3>
                                <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">
                                    {{
                                        isEditing
                                            ? 'Update the project information and keep your deployment tracking details accurate.'
                                            : 'Register an application or system to organize its files, database changes and deployment history.'
                                    }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Form -->
                    <form @submit.prevent="submit" class="space-y-8 p-6 sm:p-8">

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                            <!-- Project Name -->
                            <div class="md:col-span-2">
                                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Project Name <span class="text-rose-500">*</span>
                                </label>

                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    maxlength="150"
                                    required
                                    autofocus
                                    placeholder="e.g. Customer Management System"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                                    :class="{ 'border-rose-400 focus:border-rose-400 focus:ring-rose-50': form.errors.name }"
                                />

                                <p v-if="form.errors.name" class="mt-2 text-sm text-rose-600">
                                    {{ form.errors.name }}
                                </p>
                                <p v-else class="mt-2 text-xs text-slate-400">
                                    Use a recognizable name for your application or system.
                                </p>
                            </div>

                            <!-- Project Code -->
                            <div>
                                <div class="mb-2 flex items-center justify-between gap-2">
                                    <label for="code" class="block text-sm font-semibold text-slate-700">
                                        Project Code <span class="text-rose-500">*</span>
                                    </label>

                                    <button
                                        type="button"
                                        class="text-xs font-semibold text-indigo-600 transition hover:text-indigo-800"
                                        @click="generateCode"
                                    >
                                        Generate from name
                                    </button>
                                </div>

                                <input
                                    id="code"
                                    v-model="form.code"
                                    type="text"
                                    maxlength="50"
                                    required
                                    placeholder="e.g. CUSTOMER-MANAGEMENT"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 font-mono text-sm uppercase text-slate-800 outline-none transition placeholder:font-sans placeholder:normal-case placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                                    :class="{ 'border-rose-400 focus:border-rose-400 focus:ring-rose-50': form.errors.code }"
                                />

                                <p v-if="form.errors.code" class="mt-2 text-sm text-rose-600">
                                    {{ form.errors.code }}
                                </p>
                                <p v-else class="mt-2 text-xs text-slate-400">
                                    Unique identifier; letters, numbers, hyphens and underscores only.
                                </p>
                            </div>

                            <!-- Deployment Information -->
                            <div class="flex items-start gap-3 rounded-xl border border-indigo-100 bg-indigo-50/60 p-4">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9" />
                                    <path stroke-linecap="round" d="M12 11v5m0-8h.01" />
                                </svg>

                                <div>
                                    <p class="text-sm font-semibold text-slate-800">
                                        Deployment tracking
                                    </p>
                                    <p class="mt-1 text-xs leading-5 text-slate-600">
                                        After creating the project, you can organize deployments and record file, database and server changes.
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Description -->
                            <div class="md:col-span-2">
                                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Description <span class="font-normal text-slate-400">(Optional)</span>
                                </label>

                                <textarea
                                    id="description"
                                    v-model="form.description"
                                    rows="5"
                                    maxlength="2000"
                                    placeholder="Describe the purpose of this project, its modules or anything useful for deployment tracking..."
                                    class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                                    :class="{ 'border-rose-400 focus:border-rose-400 focus:ring-rose-50': form.errors.description }"
                                ></textarea>

                                <div class="mt-2 flex items-center justify-between gap-3">
                                    <p v-if="form.errors.description" class="text-sm text-rose-600">
                                        {{ form.errors.description }}
                                    </p>
                                    <p v-else class="text-xs text-slate-400">
                                        Add context to help your team identify this project.
                                    </p>

                                    <span class="shrink-0 text-xs tabular-nums text-slate-400">
                                        {{ form.description.length }}/2000
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs text-slate-400">
                                <span class="text-rose-500">*</span> Required fields
                            </p>

                            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                                <Link
                                    :href="route('admin.projects.index')"
                                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                                >
                                    Cancel
                                </Link>

                                <button
                                    type="submit"
                                    :disabled="form.processing"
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
                                        v-else-if="form.processing"
                                        class="h-5 w-5 animate-spin"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                    >
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z" />
                                    </svg>

                                    <svg
                                        v-else
                                        class="h-5 w-5"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>

                                    {{
                                        form.processing
                                            ? (isEditing ? 'Updating project...' : 'Creating project...')
                                            : (isEditing ? 'Update Project' : 'Create Project')
                                    }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Security Information -->
                <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="5" y="10" width="14" height="11" rx="2" />
                        <path stroke-linecap="round" d="M8 10V7a4 4 0 0 1 8 0v3" />
                    </svg>

                    <p class="text-xs leading-5 text-slate-500">
                        Only authorized administrators can manage projects.
                        {{
                            isEditing
                                ? 'Changes will be saved to the selected project.'
                                : 'Your project will be associated with the currently authenticated administrator.'
                        }}
                    </p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>