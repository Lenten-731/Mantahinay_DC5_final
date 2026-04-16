<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    application: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <AppLayout>
        <Head :title="application.position">
            <meta head-key="description" name="description" content="Review a complete job application record including company, contact, and status details." />
        </Head>

        <section class="space-y-6">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-teal-700">{{ application.company.name }}</p>
                    <h1 class="mt-2 text-4xl font-black text-stone-900">{{ application.position }}</h1>
                </div>
                <div class="flex gap-3">
                    <Link :href="`/applications/${application.id}/edit`" class="btn-secondary">Edit</Link>
                    <Link href="/applications" class="btn-primary">Back to Applications</Link>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                <div class="panel p-6">
                    <h2 class="text-2xl font-black text-stone-900">Application details</h2>
                    <dl class="mt-6 grid gap-4 md:grid-cols-2">
                        <div>
                            <dt class="text-sm font-semibold text-stone-500">Status</dt>
                            <dd class="mt-1 capitalize text-stone-900">{{ application.status }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-stone-500">Work setup</dt>
                            <dd class="mt-1 capitalize text-stone-900">{{ application.work_setup }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-stone-500">Application date</dt>
                            <dd class="mt-1 text-stone-900">{{ application.application_date }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-stone-500">Salary expectation</dt>
                            <dd class="mt-1 text-stone-900">{{ application.salary_expectation || 'Not set' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-stone-500">Source</dt>
                            <dd class="mt-1 text-stone-900">{{ application.source || 'Not set' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-stone-500">Job URL</dt>
                            <dd class="mt-1 break-all text-stone-900">{{ application.job_url || 'Not set' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <p class="text-sm font-semibold text-stone-500">Notes</p>
                        <p class="mt-2 rounded-2xl bg-stone-50 p-4 leading-7 text-stone-700">
                            {{ application.notes || 'No notes yet.' }}
                        </p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="panel p-6">
                        <h2 class="text-2xl font-black text-stone-900">Company info</h2>
                        <div class="mt-5 space-y-2 text-sm text-stone-700">
                            <p><span class="font-semibold text-stone-900">Name:</span> {{ application.company.name }}</p>
                            <p><span class="font-semibold text-stone-900">Website:</span> {{ application.company.website || 'Not set' }}</p>
                            <p><span class="font-semibold text-stone-900">Location:</span> {{ application.company.location || 'Not set' }}</p>
                            <p><span class="font-semibold text-stone-900">Contact:</span> {{ application.company.contact_name || 'Not set' }}</p>
                            <p><span class="font-semibold text-stone-900">Email:</span> {{ application.company.contact_email || 'Not set' }}</p>
                        </div>
                    </div>

                    <div class="panel p-6">
                        <h2 class="text-2xl font-black text-stone-900">Owner</h2>
                        <p class="mt-3 text-stone-700">{{ application.user.name }}</p>
                        <p class="text-sm text-stone-500">{{ application.user.email }}</p>
                    </div>
                </div>
            </div>
        </section>
    </AppLayout>
</template>
