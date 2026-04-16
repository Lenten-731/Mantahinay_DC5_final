<script setup>
defineProps({
    success: {
        type: String,
        default: '',
    },
    error: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <div class="space-y-3">
        <div
            v-if="success"
            class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"
        >
            {{ success }}
        </div>

        <div
            v-if="error"
            class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800"
        >
            {{ error }}
        </div>
    </div>
</template>
