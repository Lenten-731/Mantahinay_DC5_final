<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ApplicationForm from '@/Components/ApplicationForm.vue';

const props = defineProps({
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
    company_id: '',
    position: '',
    status: props.statusOptions[0] ?? 'applied',
    work_setup: props.workSetups[0] ?? 'remote',
    salary_expectation: '',
    application_date: new Date().toISOString().slice(0, 10),
    job_url: '',
    source: '',
    notes: '',
});

const submit = () => {
    form.post('/applications');
};
</script>

<template>
    <AppLayout>
        <Head title="Create Application">
            <meta head-key="description" name="description" content="Create a new job application record in the tracker." />
        </Head>

        <section class="space-y-6">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-teal-700">Create Application</p>
                <h1 class="mt-2 text-4xl font-black text-stone-900">Add a new job application</h1>
            </div>

            <div class="panel p-6">
                <ApplicationForm
                    :form="form"
                    :companies="companies"
                    :status-options="statusOptions"
                    :work-setups="workSetups"
                    submit-label="Create Application"
                    @submit="submit"
                />
            </div>
        </section>
    </AppLayout>
</template>
