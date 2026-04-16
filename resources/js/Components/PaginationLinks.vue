<script setup>
defineProps({
    links: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <div v-if="links.length > 3" class="flex flex-wrap gap-2">
        <component
            :is="link.url ? 'Link' : 'span'"
            v-for="link in links"
            :key="`${link.label}-${link.url}`"
            :href="link.url || undefined"
            class="rounded-xl px-3 py-2 text-sm transition"
            :class="
                link.active
                    ? 'bg-teal-700 text-white'
                    : link.url
                      ? 'border border-stone-300 bg-white text-stone-700 hover:border-stone-400'
                      : 'border border-stone-200 bg-stone-100 text-stone-400'
            "
            v-html="link.label"
        />
    </div>
</template>
