<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    user: { type: Object, default: null },
});

const page = usePage();
const isEditing = computed(() => !!props.user);
const isSelf = computed(() => props.user?.id === page.props.auth.user.id);

const form = useForm({
    name: props.user?.name ?? '',
    email: props.user?.email ?? '',
    role: props.user?.role ?? 2,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    const options = { onFinish: () => form.reset('password', 'password_confirmation') };

    if (isEditing.value) {
        form.put(route('admin.users.update', props.user.id), options);
    } else {
        form.post(route('admin.users.store'), options);
    }
};

const inputClass =
    'w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50';
</script>

<template>
    <Head :title="isEditing ? 'Edit User' : 'Add User'" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link
                    :href="route('admin.users.index')"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600"
                    aria-label="Back to users"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6" />
                    </svg>
                </Link>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ isEditing ? 'Edit User' : 'Add User' }}
                </h2>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Full name</label>
                        <input id="name" v-model="form.name" type="text" required autofocus :class="inputClass" />
                        <p v-if="form.errors.name" class="mt-2 text-sm text-rose-600">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                        <input id="email" v-model="form.email" type="email" required :class="inputClass" />
                        <p v-if="form.errors.email" class="mt-2 text-sm text-rose-600">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <label for="role" class="mb-2 block text-sm font-semibold text-slate-700">Role</label>
                        <select id="role" v-model.number="form.role" :disabled="isSelf" :class="inputClass">
                            <option :value="2">User - works on deployments of assigned projects</option>
                            <option :value="1">Admin - manages projects, users and access</option>
                        </select>
                        <p v-if="isSelf" class="mt-2 text-xs text-slate-400">You cannot change your own role.</p>
                        <p v-if="form.errors.role" class="mt-2 text-sm text-rose-600">{{ form.errors.role }}</p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                                Password
                                <span v-if="isEditing" class="font-normal text-slate-400">(leave blank to keep)</span>
                            </label>
                            <input
                                id="password"
                                v-model="form.password"
                                type="password"
                                :required="!isEditing"
                                autocomplete="new-password"
                                :class="inputClass"
                            />
                            <p v-if="form.errors.password" class="mt-2 text-sm text-rose-600">{{ form.errors.password }}</p>
                        </div>
                        <div>
                            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                                Confirm password
                            </label>
                            <input
                                id="password_confirmation"
                                v-model="form.password_confirmation"
                                type="password"
                                :required="!isEditing"
                                autocomplete="new-password"
                                :class="inputClass"
                            />
                        </div>
                    </div>

                    <p v-if="!isEditing" class="rounded-xl bg-indigo-50 px-4 py-3 text-sm text-indigo-700">
                        After creating a standard user, assign projects from the <b>Project Access</b> menu so they can see deployments.
                    </p>

                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                        <Link
                            :href="route('admin.users.index')"
                            class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50"
                        >
                            Cancel
                        </Link>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 disabled:opacity-60"
                        >
                            {{ form.processing ? 'Saving...' : isEditing ? 'Save changes' : 'Create user' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
