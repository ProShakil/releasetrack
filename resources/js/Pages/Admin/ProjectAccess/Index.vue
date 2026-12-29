<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    projects: { type: Array, default: () => [] },
    selectedId: { type: Number, default: null },
    users: { type: Array, default: () => [] },
    memberIds: { type: Array, default: () => [] },
});

const page = usePage();
const search = ref('');

const form = useForm({ member_ids: [...props.memberIds] });

// Re-sync the checklist whenever another project is opened.
watch(
    () => [props.selectedId, props.memberIds],
    () => {
        form.member_ids = [...props.memberIds];
        form.clearErrors();
    }
);

const selectedProject = computed(() => props.projects.find((p) => p.id === props.selectedId));

const visibleUsers = computed(() => {
    const keyword = search.value.toLowerCase().trim();
    if (!keyword) return props.users;

    return props.users.filter((u) => `${u.name} ${u.email}`.toLowerCase().includes(keyword));
});

const allSelected = computed(
    () => props.users.length > 0 && props.users.every((u) => form.member_ids.includes(u.id))
);

const toggleAll = () => {
    form.member_ids = allSelected.value ? [] : props.users.map((u) => u.id);
};

const dirty = computed(() => {
    const a = [...form.member_ids].sort((x, y) => x - y).join(',');
    const b = [...props.memberIds].sort((x, y) => x - y).join(',');
    return a !== b;
});

const openProject = (id) => {
    if (id === props.selectedId) return;

    if (dirty.value && !window.confirm('You have unsaved changes. Switch project anyway?')) return;

    router.get(route('admin.project-access.index'), { project: id }, { preserveScroll: true });
};

const save = () => {
    form.put(route('admin.project-access.update', props.selectedId), { preserveScroll: true });
};

watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success || flash?.error) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: flash.success ? 'success' : 'error',
                title: flash.success || flash.error,
                showConfirmButton: false,
                timer: 3000,
            });
        }
    },
    { deep: true, immediate: true }
);
</script>

<template>
    <Head title="Project Access" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Project Access</h2>
                <p class="mt-1 text-sm text-slate-500">Choose which users can see and work on each project's deployments.</p>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div
                    v-if="!projects.length"
                    class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-slate-500 shadow-sm"
                >
                    Create a project first, then come back to assign users.
                </div>

                <div v-else class="grid gap-6 lg:grid-cols-3">
                    <!-- Projects -->
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-1">
                        <div class="border-b border-slate-100 px-5 py-4 text-sm font-bold text-slate-900">Projects</div>
                        <ul class="max-h-[32rem] divide-y divide-slate-100 overflow-y-auto">
                            <li v-for="project in projects" :key="project.id">
                                <button
                                    type="button"
                                    @click="openProject(project.id)"
                                    class="flex w-full items-center justify-between gap-3 px-5 py-3 text-left text-sm transition hover:bg-slate-50"
                                    :class="project.id === selectedId && 'bg-indigo-50 hover:bg-indigo-50'"
                                >
                                    <span class="min-w-0">
                                        <span class="block truncate font-semibold" :class="project.id === selectedId ? 'text-indigo-700' : 'text-slate-800'">
                                            {{ project.name }}
                                        </span>
                                        <span class="text-xs text-slate-400">{{ project.code }}</span>
                                    </span>
                                    <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                        {{ project.members_count }} {{ project.members_count === 1 ? 'user' : 'users' }}
                                    </span>
                                </button>
                            </li>
                        </ul>
                    </div>

                    <!-- Users -->
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ selectedProject?.name }}</p>
                                <p class="text-xs text-slate-400">{{ form.member_ids.length }} of {{ users.length }} users selected</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <input
                                    v-model="search"
                                    type="search"
                                    placeholder="Search users..."
                                    class="w-48 rounded-lg border-slate-200 text-sm"
                                />
                                <button
                                    type="button"
                                    @click="toggleAll"
                                    class="text-sm font-semibold text-indigo-600 hover:text-indigo-700"
                                >
                                    {{ allSelected ? 'Clear all' : 'Select all' }}
                                </button>
                            </div>
                        </div>

                        <ul class="max-h-[28rem] divide-y divide-slate-100 overflow-y-auto">
                            <li v-for="user in visibleUsers" :key="user.id">
                                <label class="flex cursor-pointer items-center gap-4 px-5 py-3 text-sm hover:bg-slate-50">
                                    <input
                                        v-model="form.member_ids"
                                        :value="user.id"
                                        type="checkbox"
                                        class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                    />
                                    <span class="min-w-0 flex-1">
                                        <span class="font-semibold text-slate-800">{{ user.name }}</span>
                                        <span v-if="!user.is_active" class="ml-2 rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-600">
                                            Inactive
                                        </span>
                                        <span class="block truncate text-xs text-slate-400">{{ user.email }}</span>
                                    </span>
                                </label>
                            </li>
                            <li v-if="!visibleUsers.length" class="px-5 py-10 text-center text-sm text-slate-500">
                                {{ users.length ? 'No users match your search.' : 'No standard users yet. Add users first.' }}
                            </li>
                        </ul>

                        <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50 px-5 py-4">
                            <p class="text-xs text-slate-500">Admins can always see every project.</p>
                            <button
                                type="button"
                                @click="save"
                                :disabled="form.processing || !dirty"
                                class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                {{ form.processing ? 'Saving...' : 'Save access' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
