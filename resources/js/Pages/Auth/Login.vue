<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthLayout from '@/Layouts/AuthLayout.vue';

const form = useForm({
    email: 'demo@jobtracker.test',
    password: 'password',
    remember: false,
});

const submit = () => {
    form.post('/login');
};
</script>

<template>
    <AuthLayout>
        <Head title="Login">
            <meta head-key="description" name="description" content="Login to the Job Application Tracker and manage your applications, companies, and statuses." />
        </Head>

        <div class="space-y-6">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-teal-700">Welcome Back</p>
                <h1 class="mt-3 text-4xl font-black text-stone-900">Login to your tracker</h1>
                <p class="mt-2 text-stone-600">Use your account or the seeded demo account to explore the full workflow.</p>
            </div>

            <form class="space-y-5" @submit.prevent="submit">
                <div>
                    <label class="label" for="email">Email</label>
                    <input id="email" v-model="form.email" type="email" class="input" />
                    <p v-if="form.errors.email" class="error">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="label" for="password">Password</label>
                    <input id="password" v-model="form.password" type="password" class="input" />
                    <p v-if="form.errors.password" class="error">{{ form.errors.password }}</p>
                </div>

                <label class="flex items-center gap-3 rounded-2xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm text-stone-700">
                    <input v-model="form.remember" type="checkbox" class="size-4 rounded border-stone-300 text-teal-700 focus:ring-teal-200" />
                    Keep me logged in
                </label>

                <button type="submit" class="btn-primary w-full" :disabled="form.processing">
                    {{ form.processing ? 'Signing in...' : 'Login' }}
                </button>
            </form>

            <p class="text-sm text-stone-600">
                No account yet?
                <Link href="/register" class="font-semibold text-teal-700">Create one here</Link>
            </p>
        </div>
    </AuthLayout>
</template>
