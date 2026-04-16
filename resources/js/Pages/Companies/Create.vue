<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import CompanyForm from '@/Components/CompanyForm.vue';

const form = useForm({
    name: '',
    industry: '',
    website: '',
    location: '',
    contact_name: '',
    contact_email: '',
    notes: '',
});

const submit = () => {
    form.post('/companies');
};
</script>

<template>
    <AppLayout>
        <Head title="Create Company">
            <meta head-key="description" name="description" content="Create a company record for your job application tracker." />
        </Head>

        <section class="space-y-6">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-teal-700">Create Company</p>
                <h1 class="mt-2 text-4xl font-black text-stone-900">Add a new target company</h1>
            </div>

            <div class="panel p-6">
                <CompanyForm :form="form" submit-label="Create Company" @submit="submit" />
            </div>
        </section>
    </AppLayout>
</template>
