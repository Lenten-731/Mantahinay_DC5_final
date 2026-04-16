<script setup>
import { reactive, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PaginationLinks from '@/Components/PaginationLinks.vue';

const props = defineProps({
    applications: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    statusOptions: {
        type: Array,
        default: () => [],
    },
});

const filters = reactive({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
});

watch(
    () => ({ ...filters }),
    (value) => {
        router.get('/applications', {
            search: value.search || undefined,
            status: value.status || undefined,
        }, {
            preserveState: true,
            replace: true,
        });
    },
    { deep: true },
);

const destroy = (id) => {
    if (window.confirm('Delete this application?')) {
        router.delete(`/applications/${id}`);
    }
};
</script>

<template>
    <AppLayout>
        <Head title="Applications">
            <meta head-key="description" name="description" content="Manage job applications with full CRUD pages and Inertia-powered data passing." />
        </Head>

        <section class="space-y-6">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-teal-700">Applications</p>
                    <h1 class="mt-2 text-4xl font-black text-stone-900">Application tracker</h1>
                </div>
                <Link href="/applications/create" class="btn-primary">Create Application</Link>
            </div>

            <div class="grid gap-4 md:grid-cols-[1fr_220px]">
                <div class="panel p-5">
                    <label class="label" for="search">Search</label>
                    <input id="search" v-model="filters.search" type="text" class="input" placeholder="Position, company, or source" />
                </div>
                <div class="panel p-5">
                    <label class="label" for="status">Status</label>
                    <select id="status" v-model="filters.status" class="input">
                        <option value="">All statuses</option>
                        <option v-for="status in statusOptions" :key="status" :value="status">{{ status }}</option>
                    </select>
                </div>
            </div>

            <div class="grid gap-4">
                <article v-for="application in applications.data" :key="application.id" class="panel p-6">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-teal-700">{{ application.company.name }}</p>
                            <h2 class="mt-2 text-2xl font-black text-stone-900">{{ application.position }}</h2>
                            <div class="mt-4 flex flex-wrap gap-2 text-sm">
                                <span class="rounded-full bg-stone-100 px-3 py-2 capitalize">{{ application.status }}</span>
                                <span class="rounded-full bg-amber-100 px-3 py-2 capitalize text-amber-900">{{ application.work_setup }}</span>
                                <span class="rounded-full bg-teal-50 px-3 py-2 text-teal-800">{{ application.application_date }}</span>
                            </div>
                            <div class="mt-4 space-y-1 text-sm text-stone-600">
                                <p><span class="font-semibold text-stone-900">Source:</span> {{ application.source || 'Not set' }}</p>
                                <p><span class="font-semibold text-stone-900">Salary:</span> {{ application.salary_expectation || 'Not set' }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <Link :href="`/applications/${application.id}`" class="btn-secondary">View</Link>
                            <Link :href="`/applications/${application.id}/edit`" class="btn-secondary">Edit</Link>
                            <button type="button" class="btn-danger" @click="destroy(application.id)">Delete</button>
                        </div>
                    </div>
                </article>
            </div>

            <PaginationLinks :links="applications.links" />
        </section>
    </AppLayout>
</template>
