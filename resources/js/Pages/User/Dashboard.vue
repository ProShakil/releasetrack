<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: { type: Object, required: true },
    byStatus: { type: Array, default: () => [] },
    pending: { type: Array, default: () => [] },
    failedDeployments: { type: Array, default: () => [] },
    recentActivity: { type: Array, default: () => [] },
});

const priorityLabel = { 1: 'Low', 2: 'Medium', 3: 'High', 4: 'Critical' };
const priorityClass = {
    1: 'bg-slate-100 text-slate-600',
    2: 'bg-blue-50 text-blue-700',
    3: 'bg-amber-50 text-amber-700',
    4: 'bg-rose-50 text-rose-700',
};
const statusLabel = { 1: 'Open', 2: 'Local Completed', 3: 'UAT Completed', 4: 'Production Completed' };

const formatDate = (d) =>
    d ? new Date(d).toLocaleString('en-GB', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' }) : '';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Dashboard</h2>
                <Link
                    :href="route('user.deployments.create')"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                >
                    + New Deployment
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase text-slate-400">My Deployments</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ stats.mine }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase text-slate-400">Pending Release</p>
                        <p class="mt-2 text-3xl font-bold text-indigo-600">{{ stats.open }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase text-slate-400">In Production</p>
                        <p class="mt-2 text-3xl font-bold text-emerald-600">{{ stats.completed }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase text-slate-400">With Failures</p>
                        <p class="mt-2 text-3xl font-bold text-rose-600">{{ stats.failed }}</p>
                    </div>
                </div>

                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                        <h3 class="mb-4 text-base font-bold text-slate-900">Pending deployments</h3>
                        <p v-if="!pending.length" class="text-sm text-slate-500">Nothing pending. 🎉</p>
                        <ul v-else class="divide-y divide-slate-100">
                            <li v-for="d in pending" :key="d.id" class="flex items-center justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <Link :href="route('user.deployments.show', d.id)" class="font-semibold text-indigo-700 hover:underline">
                                        {{ d.deployment_no }}
                                    </Link>
                                    <span class="ml-2 text-sm text-slate-700">{{ d.title }}</span>
                                    <p class="text-xs text-slate-400">
                                        {{ d.project?.name }} · {{ statusLabel[d.status] }}
                                        <span v-if="d.scheduled_at"> · scheduled {{ formatDate(d.scheduled_at) }}</span>
                                    </p>
                                </div>
                                <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold" :class="priorityClass[d.priority]">
                                    {{ priorityLabel[d.priority] }}
                                </span>
                            </li>
                        </ul>
                    </div>

                    <div class="space-y-6">
                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <h3 class="mb-4 text-base font-bold text-slate-900">By status</h3>
                            <ul class="space-y-2 text-sm">
                                <li v-for="s in byStatus" :key="s.status" class="flex justify-between">
                                    <span class="text-slate-600">{{ s.label }}</span>
                                    <span class="font-semibold text-slate-900">{{ s.total }}</span>
                                </li>
                            </ul>
                        </div>

                        <div v-if="failedDeployments.length" class="rounded-2xl border border-rose-200 bg-rose-50 p-6">
                            <h3 class="mb-3 text-base font-bold text-rose-800">Failed deployments</h3>
                            <ul class="space-y-1 text-sm">
                                <li v-for="d in failedDeployments" :key="d.id">
                                    <Link :href="route('user.deployments.show', d.id)" class="font-semibold text-rose-700 hover:underline">
                                        {{ d.deployment_no }}
                                    </Link>
                                    <span class="text-rose-900"> {{ d.title }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-base font-bold text-slate-900">Recent activity</h3>
                    <p v-if="!recentActivity.length" class="text-sm text-slate-500">No activity yet.</p>
                    <ul v-else class="space-y-2 text-sm">
                        <li v-for="a in recentActivity" :key="a.id" class="flex flex-wrap gap-x-2 text-slate-600">
                            <span class="text-xs text-slate-400">{{ formatDate(a.created_at) }}</span>
                            <Link v-if="a.deployment" :href="route('user.deployments.show', a.deployment.id)" class="font-semibold text-indigo-700 hover:underline">
                                {{ a.deployment.deployment_no }}
                            </Link>
                            <span>{{ a.description }}</span>
                            <span class="text-slate-400">— {{ a.user?.name ?? 'System' }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
