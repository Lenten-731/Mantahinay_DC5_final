<script setup>
import { computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import FlashMessage from '@/Components/FlashMessage.vue';

const page = usePage();
const user = computed(() => page.props.auth?.user ?? null);
const flash = computed(() => page.props.flash ?? {});

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <div class="min-h-screen">
        <header class="border-b border-stone-200/70 bg-white/80 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
                <Link href="/" class="text-lg font-black tracking-tight text-stone-900">Job Application Tracker</Link>

                <nav class="flex items-center gap-3 text-sm font-medium text-stone-700">
                    <Link href="/dashboard" class="rounded-xl px-3 py-2 transition hover:bg-stone-100">Dashboard</Link>
                    <Link href="/applications" class="rounded-xl px-3 py-2 transition hover:bg-stone-100">Applications</Link>
                    <Link href="/companies" class="rounded-xl px-3 py-2 transition hover:bg-stone-100">Companies</Link>
                    <span class="hidden rounded-xl bg-amber-100 px-3 py-2 text-amber-900 md:inline-flex">
                        {{ user?.name }} ({{ user?.role }})
                    </span>
                    <button type="button" class="btn-secondary py-2" @click="logout">Logout</button>
                </nav>
            </div>
        </header>

        <main class="mx-auto flex max-w-7xl flex-col gap-6 px-6 py-8">
            <FlashMessage :success="flash.success" :error="flash.error" />
            <slot />
        </main>
    </div>
</template>
