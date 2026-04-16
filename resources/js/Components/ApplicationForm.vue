<script setup>
defineEmits(['submit']);

defineProps({
    form: {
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
    submitLabel: {
        type: String,
        default: 'Save Application',
    },
});
</script>

<template>
    <form class="grid gap-6 md:grid-cols-2" @submit.prevent="$emit('submit')">
        <div>
            <label class="label" for="company_id">Company</label>
            <select id="company_id" v-model="form.company_id" class="input">
                <option disabled value="">Select a company</option>
                <option v-for="company in companies" :key="company.id" :value="company.id">
                    {{ company.name }}
                </option>
            </select>
            <p v-if="form.errors.company_id" class="error">{{ form.errors.company_id }}</p>
        </div>

        <div>
            <label class="label" for="position">Position</label>
            <input id="position" v-model="form.position" type="text" class="input" placeholder="Senior Laravel Developer" />
            <p v-if="form.errors.position" class="error">{{ form.errors.position }}</p>
        </div>

        <div>
            <label class="label" for="status">Status</label>
            <select id="status" v-model="form.status" class="input">
                <option v-for="status in statusOptions" :key="status" :value="status">
                    {{ status }}
                </option>
            </select>
            <p v-if="form.errors.status" class="error">{{ form.errors.status }}</p>
        </div>

        <div>
            <label class="label" for="work_setup">Work Setup</label>
            <select id="work_setup" v-model="form.work_setup" class="input">
                <option v-for="setup in workSetups" :key="setup" :value="setup">
                    {{ setup }}
                </option>
            </select>
            <p v-if="form.errors.work_setup" class="error">{{ form.errors.work_setup }}</p>
        </div>

        <div>
            <label class="label" for="application_date">Application Date</label>
            <input id="application_date" v-model="form.application_date" type="date" class="input" />
            <p v-if="form.errors.application_date" class="error">{{ form.errors.application_date }}</p>
        </div>

        <div>
            <label class="label" for="salary_expectation">Salary Expectation</label>
            <input id="salary_expectation" v-model="form.salary_expectation" type="number" min="0" step="0.01" class="input" placeholder="80000" />
            <p v-if="form.errors.salary_expectation" class="error">{{ form.errors.salary_expectation }}</p>
        </div>

        <div>
            <label class="label" for="job_url">Job URL</label>
            <input id="job_url" v-model="form.job_url" type="url" class="input" placeholder="https://jobs.example.com/role" />
            <p v-if="form.errors.job_url" class="error">{{ form.errors.job_url }}</p>
        </div>

        <div>
            <label class="label" for="source">Source</label>
            <input id="source" v-model="form.source" type="text" class="input" placeholder="LinkedIn, referral, Indeed" />
            <p v-if="form.errors.source" class="error">{{ form.errors.source }}</p>
        </div>

        <div class="md:col-span-2">
            <label class="label" for="notes">Notes</label>
            <textarea
                id="notes"
                v-model="form.notes"
                rows="5"
                class="input"
                placeholder="Interview timeline, take-home assignment, or recruiter notes."
            />
            <p v-if="form.errors.notes" class="error">{{ form.errors.notes }}</p>
        </div>

        <div class="md:col-span-2 flex items-center justify-end gap-3">
            <Link href="/applications" class="btn-secondary">Cancel</Link>
            <button type="submit" class="btn-primary" :disabled="form.processing">
                {{ form.processing ? 'Saving...' : submitLabel }}
            </button>
        </div>
    </form>
</template>
