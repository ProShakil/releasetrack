<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { ref, watch } from 'vue';

const props = defineProps({
    users: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const page = usePage();
const search = ref(props.filters?.q ?? '');
const status = ref(props.filters?.status ?? '');
let timer = null;

const applyFilters = () => {
    router.get(
        route('admin.users.index'),
        { q: search.value || undefined, status: status.value || undefined },
        { preserveState: true, replace: true }
    );
};

watch([search, status], () => {
    clearTimeout(timer);
    timer = setTimeout(applyFilters, 300);
});

const isSelf = (user) => user.id === page.props.auth.user.id;

const toggleStatus = (user) => {
    const activating = !user.is_active;

    Swal.fire({
        title: activating ? 'Activate user?' : 'Deactivate user?',
        text: activating
            ? `${user.name} will be able to log in again.`
            : `${user.name} will be logged out and blocked from signing in.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: activating ? 'Yes, activate' : 'Yes, deactivate',
    }).then((result) => {
        if (result.isConfirmed) {
            router.patch(route('admin.users.toggle-status', user.id), {}, { preserveScroll: true });
        }
    });
};

const deleteUser = (user) => {
    Swal.fire({
        title: 'Delete user?',
        text: `${user.name} will be permanently deleted. This cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Yes, delete',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('admin.users.destroy', user.id), { preserveScroll: true });
        }
    });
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
                timer: 3500,
            });
        }
    },
    { deep: true, immediate: true }
);
</script>

<template>
    <Head title="Users" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Users</h2>
                <Link
                    :href="route('admin.users.create')"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                >
                    + Add User
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-6xl space-y-4 px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-3 sm:flex-row">
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Search by name or email..."
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50"
                    />
                    <select v-model="status" class="rounded-xl border-slate-200 bg-white text-sm shadow-sm sm:w-48">
                        <option value="">All statuses</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Name</th>
                                <th class="px-5 py-3">Email</th>
                                <th class="px-5 py-3">Role</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3">Deployments</th>
                                <th class="px-5 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="user in users.data" :key="user.id" :class="!user.is_active && 'bg-slate-50/60'">
                                <td class="px-5 py-3 font-semibold text-slate-800">
                                    {{ user.name }}
                                    <span v-if="isSelf(user)" class="ml-1 text-xs font-normal text-slate-400">(you)</span>
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ user.email }}</td>
                                <td class="px-5 py-3">
                                    <span
                                        class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                        :class="user.role === 1 ? 'bg-violet-50 text-violet-700' : 'bg-slate-100 text-slate-600'"
                                    >
                                        {{ user.role === 1 ? 'Admin' : 'User' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold"
                                        :class="user.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
                                    >
                                        <span class="h-1.5 w-1.5 rounded-full" :class="user.is_active ? 'bg-emerald-500' : 'bg-rose-500'"></span>
                                        {{ user.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ user.deployments_count }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <Link
                                            :href="route('admin.users.edit', user.id)"
                                            class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600"
                                        >
                                            Edit
                                        </Link>
                                        <button
                                            v-if="!isSelf(user)"
                                            type="button"
                                            @click="toggleStatus(user)"
                                            class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:border-amber-200 hover:bg-amber-50 hover:text-amber-700"
                                        >
                                            {{ user.is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                        <button
                                            v-if="!isSelf(user)"
                                            type="button"
                                            @click="deleteUser(user)"
                                            class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!users.data.length">
                                <td colspan="6" class="px-5 py-10 text-center text-slate-500">No users found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="users.links?.length > 3" class="flex flex-wrap gap-1">
                    <template v-for="(link, i) in users.links" :key="i">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            class="rounded-lg border px-3 py-1.5 text-sm"
                            :class="link.active ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-600'"
                            v-html="link.label"
                        />
                    </template>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
