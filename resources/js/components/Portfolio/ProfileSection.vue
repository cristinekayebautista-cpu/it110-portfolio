<script setup lang="ts">
defineProps<{
    name: string;
    role: string;
    bio: string;
    location: string;
}>();
</script>

<template>
    <section id="about" class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm sm:p-10">
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="space-y-3">
                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                        {{ location }}
                    </span>
                    <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                        {{ name }}
                    </h1>
                    <p class="text-lg font-medium text-blue-600">
                        {{ role }}
                    </p>
                    <p class="max-w-2xl text-base leading-relaxed text-slate-600">
                        {{ bio }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a
                        href="#projects"
                        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
                    >
                        View Projects
                    </a>
                    <a
                        href="#contact"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Contact Me
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>
