<script setup>
import { onMounted, ref } from 'vue';
import axios from 'axios';

const props = defineProps({
    metrics: {
        type: Object,
        required: true,
    },
});

const liveMetrics = ref(props.metrics);
const statuses = ref([]);

onMounted(async () => {
    try {
        const [metricResponse, statusResponse] = await Promise.all([
            axios.get('/api/landing-metrics'),
            axios.get('/api/status-options'),
        ]);

        liveMetrics.value = metricResponse.data.data;
        statuses.value = statusResponse.data.data;
    } catch (error) {
        console.error('Failed to load landing data.', error);
    }
});
</script>

<template>
    <div class="min-h-screen">
        <Head>
            <meta head-key="description" name="description" content="Track job applications, statuses, interviews, and offers with a Laravel 12 style Inertia and Vue job application tracker." />
            <meta head-key="keywords" name="keywords" content="job application tracker, laravel vue inertia, application status tracker" />
        </Head>

        <header class="mx-auto flex max-w-7xl items-center justify-between px-6 py-6">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-teal-700">Job Application Tracker</p>
            </div>
            <div class="flex items-center gap-3">
                <Link href="/login" class="btn-secondary">Login</Link>
                <Link href="/register" class="btn-primary">Start Tracking</Link>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-6 pb-16 pt-6">
            <section class="grid items-center gap-10 lg:grid-cols-[1.1fr_0.9fr]">
                <div class="space-y-8">
                    <div class="space-y-5">
                        <p class="inline-flex rounded-full border border-teal-200 bg-teal-50 px-4 py-2 text-sm font-semibold text-teal-800">
                            Full CRUD, protected routes, API support, and demo-ready flow
                        </p>
                        <h1 class="max-w-3xl text-5xl font-black tracking-tight text-stone-900 md:text-6xl">
                            Stay on top of every job application from wishlist to offer.
                        </h1>
                        <p class="max-w-2xl text-lg leading-8 text-stone-600">
                            Organize target companies, monitor application statuses, and present your project with a clean landing page, secure login, dynamic dashboard, and working API endpoints.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-4">
                        <Link href="/register" class="btn-primary">Create an account</Link>
                        <Link href="/login" class="btn-secondary">Use demo account</Link>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="panel p-5">
                            <p class="text-sm text-stone-500">Tracked Applications</p>
                            <p class="mt-2 text-3xl font-black text-stone-900">{{ liveMetrics.applications }}</p>
                        </div>
                        <div class="panel p-5">
                            <p class="text-sm text-stone-500">Companies</p>
                            <p class="mt-2 text-3xl font-black text-stone-900">{{ liveMetrics.companies }}</p>
                        </div>
                        <div class="panel p-5">
                            <p class="text-sm text-stone-500">Offers</p>
                            <p class="mt-2 text-3xl font-black text-stone-900">{{ liveMetrics.offers }}</p>
                        </div>
                    </div>
                </div>

                <div class="panel overflow-hidden">
                    <div class="border-b border-stone-200/70 bg-stone-950 p-6 text-white">
                        <p class="text-sm uppercase tracking-[0.25em] text-teal-200">Live Workflow</p>
                        <h2 class="mt-3 text-2xl font-black">Built for a fast 3-minute demo.</h2>
                    </div>
                    <div class="space-y-5 p-6">
                        <div class="rounded-2xl bg-amber-50 p-4">
                            <p class="text-sm font-semibold text-amber-800">Demo credentials</p>
                            <p class="mt-2 text-stone-900">Email: <span class="font-semibold">demo@jobtracker.test</span></p>
                            <p class="text-stone-900">Password: <span class="font-semibold">password</span></p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-stone-500">Statuses from API</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span
                                    v-for="status in statuses"
                                    :key="status"
                                    class="rounded-full border border-stone-300 bg-white px-3 py-2 text-sm font-medium capitalize text-stone-700"
                                >
                                    {{ status }}
                                </span>
                            </div>
                        </div>
                        <div class="grid gap-3">
                            <div class="rounded-2xl border border-stone-200 p-4">
                                <p class="font-semibold text-stone-900">1. Add companies</p>
                                <p class="mt-1 text-sm text-stone-600">Store recruiter contacts, websites, and notes.</p>
                            </div>
                            <div class="rounded-2xl border border-stone-200 p-4">
                                <p class="font-semibold text-stone-900">2. Create applications</p>
                                <p class="mt-1 text-sm text-stone-600">Track dates, work setup, salary targets, and status.</p>
                            </div>
                            <div class="rounded-2xl border border-stone-200 p-4">
                                <p class="font-semibold text-stone-900">3. Watch the dashboard</p>
                                <p class="mt-1 text-sm text-stone-600">Review counts, recent records, and API-powered insights.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>
