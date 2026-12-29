<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: { type: Object, required: true },
    byStatus: { type: Array, default: () => [] },
    recentActivity: { type: Array, default: () => [] },
});

const formatDate = (d) =>
    d ? new Date(d).toLocaleString('en-GB', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' }) : '';
</script>

<template>
    <Head title="Admin Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Admin Dashboard</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
                    <Link :href="route('admin.projects.index')" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-indigo-200">
                        <p class="text-xs font-semibold uppercase text-slate-400">Projects</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ stats.projects }}</p>
                        <p class="text-xs text-slate-400">{{ stats.active_projects }} active</p>
                    </Link>
                    <Link :href="route('admin.users.index')" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-indigo-200">
                        <p class="text-xs font-semibold uppercase text-slate-400">Users</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ stats.users }}</p>
                    </Link>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase text-slate-400">Deployments</p>
                        <p class="mt-2 text-3xl font-bold text-indigo-600">{{ stats.deployments }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase text-slate-400">With Failures</p>
                        <p class="mt-2 text-3xl font-bold text-rose-600">{{ stats.failed }}</p>
                    </div>
                </div>

                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="mb-4 text-base font-bold text-slate-900">Deployments by status</h3>
                        <ul class="space-y-2 text-sm">
                            <li v-for="s in byStatus" :key="s.status" class="flex justify-between">
                                <span class="text-slate-600">{{ s.label }}</span>
                                <span class="font-semibold text-slate-900">{{ s.total }}</span>
                            </li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                        <h3 class="mb-4 text-base font-bold text-slate-900">Recent activity</h3>
                        <p v-if="!recentActivity.length" class="text-sm text-slate-500">No activity yet.</p>
                        <ul v-else class="space-y-2 text-sm text-slate-600">
                            <li v-for="a in recentActivity" :key="a.id">
                                <span class="text-xs text-slate-400">{{ formatDate(a.created_at) }}</span>
                                <span class="ml-2 font-semibold text-indigo-700">{{ a.deployment?.deployment_no }}</span>
                                {{ a.description }}
                                <span class="text-slate-400">— {{ a.user?.name ?? 'System' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
