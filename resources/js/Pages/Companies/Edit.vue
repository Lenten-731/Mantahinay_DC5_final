<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import CompanyForm from '@/Components/CompanyForm.vue';

const props = defineProps({
    company: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: props.company.name ?? '',
    industry: props.company.industry ?? '',
    website: props.company.website ?? '',
    location: props.company.location ?? '',
    contact_name: props.company.contact_name ?? '',
    contact_email: props.company.contact_email ?? '',
    notes: props.company.notes ?? '',
});

const submit = () => {
    form.put(`/companies/${props.company.id}`);
};
</script>

<template>
    <AppLayout>
        <Head title="Edit Company">
            <meta head-key="description" name="description" content="Update a company record in your job application tracker." />
        </Head>

        <section class="space-y-6">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-teal-700">Edit Company</p>
                <h1 class="mt-2 text-4xl font-black text-stone-900">{{ company.name }}</h1>
            </div>

            <div class="panel p-6">
                <CompanyForm :form="form" submit-label="Update Company" @submit="submit" />
            </div>
        </section>
    </AppLayout>
</template>
