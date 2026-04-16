<script setup>
defineEmits(['submit']);

defineProps({
    form: {
        type: Object,
        required: true,
    },
    submitLabel: {
        type: String,
        default: 'Save Company',
    },
});
</script>

<template>
    <form class="grid gap-6 md:grid-cols-2" @submit.prevent="$emit('submit')">
        <div class="md:col-span-2">
            <label class="label" for="name">Company Name</label>
            <input id="name" v-model="form.name" type="text" class="input" placeholder="Acme Inc." />
            <p v-if="form.errors.name" class="error">{{ form.errors.name }}</p>
        </div>

        <div>
            <label class="label" for="industry">Industry</label>
            <input id="industry" v-model="form.industry" type="text" class="input" placeholder="Technology" />
            <p v-if="form.errors.industry" class="error">{{ form.errors.industry }}</p>
        </div>

        <div>
            <label class="label" for="website">Website</label>
            <input id="website" v-model="form.website" type="url" class="input" placeholder="https://example.com" />
            <p v-if="form.errors.website" class="error">{{ form.errors.website }}</p>
        </div>

        <div>
            <label class="label" for="location">Location</label>
            <input id="location" v-model="form.location" type="text" class="input" placeholder="Remote or city" />
            <p v-if="form.errors.location" class="error">{{ form.errors.location }}</p>
        </div>

        <div>
            <label class="label" for="contact_name">Contact Name</label>
            <input id="contact_name" v-model="form.contact_name" type="text" class="input" placeholder="Hiring manager" />
            <p v-if="form.errors.contact_name" class="error">{{ form.errors.contact_name }}</p>
        </div>

        <div>
            <label class="label" for="contact_email">Contact Email</label>
            <input id="contact_email" v-model="form.contact_email" type="email" class="input" placeholder="manager@example.com" />
            <p v-if="form.errors.contact_email" class="error">{{ form.errors.contact_email }}</p>
        </div>

        <div class="md:col-span-2">
            <label class="label" for="notes">Notes</label>
            <textarea
                id="notes"
                v-model="form.notes"
                rows="5"
                class="input"
                placeholder="Add recruiter info, interview reminders, or research notes."
            />
            <p v-if="form.errors.notes" class="error">{{ form.errors.notes }}</p>
        </div>

        <div class="md:col-span-2 flex items-center justify-end gap-3">
            <Link href="/companies" class="btn-secondary">Cancel</Link>
            <button type="submit" class="btn-primary" :disabled="form.processing">
                {{ form.processing ? 'Saving...' : submitLabel }}
            </button>
        </div>
    </form>
</template>
