<template>
    <div class="flex min-h-screen items-center justify-center px-6 py-10">
        <div class="grid w-full max-w-5xl overflow-hidden rounded-[2rem] border border-stone-200/70 bg-white/85 shadow-xl backdrop-blur lg:grid-cols-[1.05fr_0.95fr]">
            <div class="hidden bg-[radial-gradient(circle_at_top_left,_rgba(20,184,166,0.18),_transparent_35%),linear-gradient(180deg,_#1c1917_0%,_#134e4a_100%)] p-10 text-white lg:flex lg:flex-col lg:justify-between">
                <div class="space-y-4">
                    <p class="text-sm uppercase tracking-[0.35em] text-teal-200">Career Control</p>
                    <h1 class="max-w-md text-4xl font-black leading-tight">Track every application, interview, and offer in one clean workflow.</h1>
                    <p class="max-w-md text-base text-teal-50/80">
                        Built for demo-ready academic projects with Laravel, Vue 3, Inertia.js, auth protection, APIs, and full CRUD.
                    </p>
                </div>
                <div class="rounded-3xl border border-white/15 bg-white/8 p-6">
                    <p class="text-sm text-teal-100">Demo account</p>
                    <p class="mt-2 font-semibold">demo@jobtracker.test</p>
                    <p class="text-teal-50/75">password</p>
                </div>
            </div>

            <div class="p-8 md:p-12">
                <Link href="/" class="text-sm font-semibold text-teal-700">Back to landing</Link>
                <div class="mt-8">
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
