<script setup>
import { reactive, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PaginationLinks from '@/Components/PaginationLinks.vue';

const props = defineProps({
    companies: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const search = reactive({
    value: props.filters.search ?? '',
});

watch(
    () => search.value,
    (value) => {
        router.get('/companies', { search: value || undefined }, { preserveState: true, replace: true });
    },
);

const destroy = (id) => {
    if (window.confirm('Delete this company and its linked applications?')) {
        router.delete(`/companies/${id}`);
    }
};
</script>

<template>
    <AppLayout>
        <Head title="Companies">
            <meta head-key="description" name="description" content="Manage company records with full create, read, update, and delete functionality." />
        </Head>

        <section class="space-y-6">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-teal-700">Companies</p>
                    <h1 class="mt-2 text-4xl font-black text-stone-900">Company directory</h1>
                </div>
                <Link href="/companies/create" class="btn-primary">Create Company</Link>
            </div>

            <div class="panel p-5">
                <label class="label" for="search">Search companies</label>
                <input id="search" v-model="search.value" type="text" class="input" placeholder="Search by company, industry, or location" />
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <article v-for="company in companies.data" :key="company.id" class="panel p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-black text-stone-900">{{ company.name }}</h2>
                            <p class="mt-1 text-stone-600">{{ company.industry || 'Industry not set' }}</p>
                        </div>
                        <span class="rounded-full bg-teal-50 px-3 py-2 text-sm font-semibold text-teal-800">
                            {{ company.job_applications_count }} applications
                        </span>
                    </div>

                    <div class="mt-5 space-y-2 text-sm text-stone-600">
                        <p><span class="font-semibold text-stone-900">Location:</span> {{ company.location || 'Not set' }}</p>
                        <p><span class="font-semibold text-stone-900">Contact:</span> {{ company.contact_name || 'Not set' }}</p>
                        <p><span class="font-semibold text-stone-900">Email:</span> {{ company.contact_email || 'Not set' }}</p>
                        <p><span class="font-semibold text-stone-900">Website:</span> {{ company.website || 'Not set' }}</p>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <Link :href="`/companies/${company.id}/edit`" class="btn-secondary">Edit</Link>
                        <button type="button" class="btn-danger" @click="destroy(company.id)">Delete</button>
                    </div>
                </article>
            </div>

            <PaginationLinks :links="companies.links" />
        </section>
    </AppLayout>
</template>
