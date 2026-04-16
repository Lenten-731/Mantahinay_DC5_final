<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthLayout from '@/Layouts/AuthLayout.vue';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/register');
};
</script>

<template>
    <AuthLayout>
        <Head title="Register">
            <meta head-key="description" name="description" content="Create a new Job Application Tracker account and start managing applications and companies." />
        </Head>

        <div class="space-y-6">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-teal-700">Create Account</p>
                <h1 class="mt-3 text-4xl font-black text-stone-900">Start tracking smarter</h1>
                <p class="mt-2 text-stone-600">Register in seconds, then jump straight into your dashboard and CRUD pages.</p>
            </div>

            <form class="space-y-5" @submit.prevent="submit">
                <div>
                    <label class="label" for="name">Full Name</label>
                    <input id="name" v-model="form.name" type="text" class="input" />
                    <p v-if="form.errors.name" class="error">{{ form.errors.name }}</p>
                </div>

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

                <div>
                    <label class="label" for="password_confirmation">Confirm Password</label>
                    <input id="password_confirmation" v-model="form.password_confirmation" type="password" class="input" />
                </div>

                <button type="submit" class="btn-primary w-full" :disabled="form.processing">
                    {{ form.processing ? 'Creating account...' : 'Register' }}
                </button>
            </form>

            <p class="text-sm text-stone-600">
                Already registered?
                <Link href="/login" class="font-semibold text-teal-700">Login here</Link>
            </p>
        </div>
    </AuthLayout>
</template>
