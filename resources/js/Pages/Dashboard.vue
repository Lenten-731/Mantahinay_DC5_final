<script setup>
import { onMounted, ref } from 'vue';
import axios from 'axios';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    metrics: {
        type: Object,
        required: true,
    },
    recentApplications: {
        type: Array,
        default: () => [],
    },
    statusOptions: {
        type: Array,
        default: () => [],
    },
});

const apiMetrics = ref(props.metrics);

onMounted(async () => {
    try {
        const response = await axios.get('/api/dashboard/stats');
        apiMetrics.value = {
            ...apiMetrics.value,
            ...response.data.data,
        };
    } catch (error) {
        console.error('Failed to refresh dashboard stats.', error);
    }
});
</script>

<template>
    <AppLayout>
        <Head title="Dashboard">
            <meta head-key="description" name="description" content="View dashboard analytics, application counts, offers, interviews, and recent job applications." />
        </Head>

        <section class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
            <div class="space-y-6">
                <div class="panel p-7">
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-teal-700">Overview</p>
                    <h1 class="mt-3 text-4xl font-black text-stone-900">Your job search at a glance</h1>
                    <p class="mt-3 max-w-2xl text-stone-600">
                        Every record is protected by authentication middleware and delivered to Vue through Inertia props, with extra live stats loaded through Axios from the JSON API.
                    </p>
                </div>

                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <div class="panel p-5">
                        <p class="text-sm text-stone-500">Applications</p>
                        <p class="mt-2 text-3xl font-black">{{ apiMetrics.applications }}</p>
                    </div>
                    <div class="panel p-5">
                        <p class="text-sm text-stone-500">Interviews</p>
                        <p class="mt-2 text-3xl font-black">{{ apiMetrics.interviews }}</p>
                    </div>
                    <div class="panel p-5">
                        <p class="text-sm text-stone-500">Offers</p>
                        <p class="mt-2 text-3xl font-black">{{ apiMetrics.offers }}</p>
                    </div>
                    <div class="panel p-5">
                        <p class="text-sm text-stone-500">Companies</p>
                        <p class="mt-2 text-3xl font-black">{{ apiMetrics.companies }}</p>
                    </div>
                </div>

                <div class="panel p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-black text-stone-900">Recent applications</h2>
                            <p class="mt-1 text-sm text-stone-500">Latest updates from your tracker.</p>
                        </div>
                        <Link href="/applications" class="btn-secondary">Manage Applications</Link>
                    </div>

                    <div class="mt-6 overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="border-b border-stone-200 text-stone-500">
                                <tr>
                                    <th class="py-3 pr-4">Position</th>
                                    <th class="py-3 pr-4">Company</th>
                                    <th class="py-3 pr-4">Status</th>
                                    <th class="py-3">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="application in recentApplications" :key="application.id" class="border-b border-stone-100">
                                    <td class="py-4 pr-4 font-semibold text-stone-900">{{ application.position }}</td>
                                    <td class="py-4 pr-4">{{ application.company }}</td>
                                    <td class="py-4 pr-4 capitalize">{{ application.status }}</td>
                                    <td class="py-4">{{ application.application_date }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="panel p-6">
                    <h2 class="text-2xl font-black text-stone-900">Quick actions</h2>
                    <div class="mt-5 grid gap-3">
                        <Link href="/companies/create" class="btn-primary">Add Company</Link>
                        <Link href="/applications/create" class="btn-secondary">Add Application</Link>
                    </div>
                </div>

                <div class="panel p-6">
                    <h2 class="text-2xl font-black text-stone-900">Available statuses</h2>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span
                            v-for="status in statusOptions"
                            :key="status"
                            class="rounded-full border border-stone-300 bg-stone-50 px-3 py-2 text-sm font-medium capitalize"
                        >
                            {{ status }}
                        </span>
                    </div>
                </div>
            </div>
        </section>
    </AppLayout>
</template>
