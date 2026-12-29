<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

const inputClass =
    'w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50';

const fields = [
    { id: 'name', label: 'Full name', type: 'text', autocomplete: 'name', placeholder: 'Jane Doe', autofocus: true, full: true },
    { id: 'email', label: 'Email', type: 'email', autocomplete: 'username', placeholder: 'you@company.com', full: true },
    { id: 'password', label: 'Password', type: 'password', autocomplete: 'new-password', placeholder: 'Password' },
    { id: 'password_confirmation', label: 'Confirm', type: 'password', autocomplete: 'new-password', placeholder: 'Repeat password' },
];
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Create your account</h2>
        <p class="mt-1 text-sm text-slate-500">
            New accounts start with standard access. An admin can change your role later.
        </p>

        <form @submit.prevent="submit" class="mt-5 grid gap-4 sm:grid-cols-2">
            <div v-for="field in fields" :key="field.id" :class="field.full && 'sm:col-span-2'">
                <label :for="field.id" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    {{ field.label }}
                </label>
                <input
                    :id="field.id"
                    v-model="form[field.id]"
                    :type="field.type"
                    :autocomplete="field.autocomplete"
                    :placeholder="field.placeholder"
                    :autofocus="field.autofocus"
                    required
                    :class="[inputClass, form.errors[field.id] && 'border-rose-400']"
                />
                <p v-if="form.errors[field.id]" class="mt-2 text-sm text-rose-600">
                    {{ form.errors[field.id] }}
                </p>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 sm:col-span-2 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200 disabled:cursor-not-allowed disabled:opacity-60"
            >
                {{ form.processing ? 'Creating account...' : 'Create account' }}
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-slate-500">
            Already have an account?
            <Link :href="route('login')" class="font-semibold text-indigo-600 hover:text-indigo-700">
                Sign in
            </Link>
        </p>
    </GuestLayout>
</template>
