<script setup lang="ts">
interface SkillGroup {
    category: string;
    items: string[];
}

defineProps<{
    skillGroups: SkillGroup[];
}>();
</script>

<template>
    <section id="skills" class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-900">Technical Skills</h2>
            <p class="mt-1 text-sm text-slate-600">
                Core technologies and tools used across web and backend development.
            </p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div
                v-for="group in skillGroups"
                :key="group.category"
                class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
            >
                <h3 class="text-sm font-semibold uppercase tracking-wider text-blue-600">
                    {{ group.category }}
                </h3>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span
                        v-for="skill in group.items"
                        :key="skill"
                        class="rounded-md bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800"
                    >
                        {{ skill }}
                    </span>
                </div>
            </div>
        </div>
    </section>
</template>
