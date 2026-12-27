<script setup lang="ts">
export interface ProjectItem {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
    tech_stack: string | null;
    featured: boolean;
    created_at: string;
}

defineProps<{
    projects: ProjectItem[];
}>();
</script>

<template>
    <section id="projects" class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Featured Projects</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Latest saved projects loaded directly from the database.
                </p>
            </div>
            <span class="text-xs font-medium text-slate-500">
                {{ projects.length }} {{ projects.length === 1 ? 'Project' : 'Projects' }}
            </span>
        </div>

        <div
            v-if="projects.length === 0"
            class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500"
        >
            No projects published yet. Sign in as the portfolio owner to add your first project.
        </div>

        <div v-else class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <article
                v-for="project in projects"
                :key="project.id"
                class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md"
            >
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700">
                            {{ project.category }}
                        </span>
                        <span
                            v-if="project.featured"
                            class="inline-flex rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700"
                        >
                            Featured
                        </span>
                    </div>

                    <h3 class="mt-3 text-lg font-bold text-slate-900">
                        {{ project.title }}
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        {{ project.description }}
                    </p>
                </div>

                <div class="mt-5 border-t border-slate-100 pt-4">
                    <p v-if="project.tech_stack" class="mb-3 text-xs font-medium text-slate-500">
                        {{ project.tech_stack }}
                    </p>
                    <a
                        v-if="project.project_url"
                        :href="project.project_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800"
                    >
                        View Project &rarr;
                    </a>
                    <span v-else class="text-xs text-slate-400">Internal / Local Project</span>
                </div>
            </article>
        </div>
    </section>
</template>
