<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ApplicationForm from '@/Components/ApplicationForm.vue';

const props = defineProps({
    application: {
        type: Object,
        required: true,
    },
    companies: {
        type: Array,
        default: () => [],
    },
    statusOptions: {
        type: Array,
        default: () => [],
    },
    workSetups: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    company_id: props.application.company_id ?? '',
    position: props.application.position ?? '',
    status: props.application.status ?? 'applied',
    work_setup: props.application.work_setup ?? 'remote',
    salary_expectation: props.application.salary_expectation ?? '',
    application_date: props.application.application_date ?? '',
    job_url: props.application.job_url ?? '',
    source: props.application.source ?? '',
    notes: props.application.notes ?? '',
});

const submit = () => {
    form.put(`/applications/${props.application.id}`);
};
</script>

<template>
    <AppLayout>
        <Head title="Edit Application">
            <meta head-key="description" name="description" content="Edit a tracked job application and keep statuses up to date." />
        </Head>

        <section class="space-y-6">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-teal-700">Edit Application</p>
                <h1 class="mt-2 text-4xl font-black text-stone-900">{{ application.position }}</h1>
            </div>

            <div class="panel p-6">
                <ApplicationForm
                    :form="form"
                    :companies="companies"
                    :status-options="statusOptions"
                    :work-setups="workSetups"
                    submit-label="Update Application"
                    @submit="submit"
                />
            </div>
        </section>
    </AppLayout>
</template>
