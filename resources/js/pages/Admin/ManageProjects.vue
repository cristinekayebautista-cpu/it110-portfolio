<script setup lang="ts">
import type { ProjectItem } from '@/components/Portfolio/ProjectsSection.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{
    projects: ProjectItem[];
}>();

const page = usePage();
const flashSuccess = computed(() => (page.props.flash as { success?: string })?.success);
const serverErrors = computed(() => (page.props.errors || {}) as Record<string, string>);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Manage Projects',
        href: '/admin/projects',
    },
];

interface ProjectFormData {
    title: string;
    description: string;
    category: string;
    project_url: string;
    tech_stack: string;
    featured: boolean;
}

const editingProjectId = ref<number | null>(null);
const submitting = ref(false);

const formData = ref<ProjectFormData>({
    title: '',
    description: '',
    category: 'Full-Stack Web App',
    project_url: '',
    tech_stack: '',
    featured: false,
});

function resetForm() {
    editingProjectId.value = null;
    formData.value = {
        title: '',
        description: '',
        category: 'Full-Stack Web App',
        project_url: '',
        tech_stack: '',
        featured: false,
    };
}

function startEdit(project: ProjectItem) {
    editingProjectId.value = project.id;
    formData.value = {
        title: project.title,
        description: project.description,
        category: project.category,
        project_url: project.project_url ?? '',
        tech_stack: project.tech_stack ?? '',
        featured: Boolean(project.featured),
    };
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function handleFormSubmit(values: ProjectFormData) {
    submitting.value = true;

    if (editingProjectId.value !== null) {
        router.put(`/admin/projects/${editingProjectId.value}`, values, {
            preserveScroll: true,
            onSuccess: () => resetForm(),
            onFinish: () => {
                submitting.value = false;
            },
        });
    } else {
        router.post('/admin/projects', values, {
            preserveScroll: true,
            onSuccess: () => resetForm(),
            onFinish: () => {
                submitting.value = false;
            },
        });
    }
}

function deleteProject(project: ProjectItem) {
    if (!confirm(`Are you sure you want to delete "${project.title}"?`)) {
        return;
    }

    router.delete(`/admin/projects/${project.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (editingProjectId.value === project.id) {
                resetForm();
            }
        },
    });
}
</script>

<template>
    <Head title="Manage Projects" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-8 p-4 sm:p-6">
            <!-- Header -->
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                        Manage Projects
                    </h1>
                    <p class="text-sm text-slate-500">
                        Add, edit, or delete projects displayed on your public portfolio.
                    </p>
                </div>

                <a
                    href="/"
                    target="_blank"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Open Public Portfolio &rarr;
                </a>
            </div>

            <!-- Flash Success Banner -->
            <div
                v-if="flashSuccess"
                class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"
            >
                {{ flashSuccess }}
            </div>

            <!-- Server-Side Validation Errors Summary -->
            <div
                v-if="Object.keys(serverErrors).length > 0"
                class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700"
            >
                <p class="font-semibold">Please fix the following validation errors:</p>
                <ul class="mt-1 list-inside list-disc">
                    <li v-for="(message, field) in serverErrors" :key="field">
                        {{ message }}
                    </li>
                </ul>
            </div>

            <div class="grid gap-8 lg:grid-cols-12">
                <!-- Left Column: FormKit Project Form -->
                <div class="lg:col-span-5">
                    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="text-lg font-bold text-slate-900">
                                {{ editingProjectId ? 'Edit Project' : 'Add New Project' }}
                            </h2>
                            <button
                                v-if="editingProjectId"
                                type="button"
                                class="text-xs font-semibold text-slate-500 hover:text-slate-800"
                                @click="resetForm"
                            >
                                Cancel Edit
                            </button>
                        </div>

                        <FormKit
                            v-model="formData"
                            type="form"
                            :actions="false"
                            form-class="space-y-4"
                            @submit="handleFormSubmit"
                        >
                            <FormKit
                                type="text"
                                name="title"
                                label="Project Title *"
                                placeholder="e.g., University Store Finder"
                                outer-class="space-y-1"
                                label-class="block text-sm font-medium text-slate-700"
                                input-class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                                message-class="text-xs text-red-600 mt-1"
                            />

                            <FormKit
                                type="select"
                                name="category"
                                label="Category *"
                                :options="[
                                    'Full-Stack Web App',
                                    'Frontend & UI',
                                    'Backend & API',
                                    'Mobile Application',
                                    'Systems & Database',
                                ]"
                                outer-class="space-y-1"
                                label-class="block text-sm font-medium text-slate-700"
                                input-class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                                message-class="text-xs text-red-600 mt-1"
                            />

                            <FormKit
                                type="textarea"
                                name="description"
                                label="Description *"
                                rows="4"
                                placeholder="Describe what the project does and the problem it solves..."
                                outer-class="space-y-1"
                                label-class="block text-sm font-medium text-slate-700"
                                input-class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                                message-class="text-xs text-red-600 mt-1"
                            />

                            <FormKit
                                type="url"
                                name="project_url"
                                label="Project URL"
                                placeholder="https://github.com/username/repo"
                                outer-class="space-y-1"
                                label-class="block text-sm font-medium text-slate-700"
                                input-class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                                message-class="text-xs text-red-600 mt-1"
                            />

                            <FormKit
                                type="text"
                                name="tech_stack"
                                label="Tech Stack"
                                placeholder="Laravel, Vue 3, Inertia, MySQL"
                                outer-class="space-y-1"
                                label-class="block text-sm font-medium text-slate-700"
                                input-class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                            />

                            <FormKit
                                type="checkbox"
                                name="featured"
                                label="Mark as Featured Project"
                                wrapper-class="flex items-center gap-2"
                                label-class="text-sm text-slate-700"
                            />

                            <div class="pt-2">
                                <button
                                    type="submit"
                                    :disabled="submitting"
                                    class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 disabled:opacity-50"
                                >
                                    {{
                                        submitting
                                            ? 'Saving...'
                                            : editingProjectId
                                              ? 'Update Project'
                                              : 'Save Project'
                                    }}
                                </button>
                            </div>
                        </FormKit>
                    </div>
                </div>

                <!-- Right Column: Existing Projects List -->
                <div class="lg:col-span-7">
                    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="text-lg font-bold text-slate-900">
                                Saved Projects ({{ props.projects.length }})
                            </h2>
                        </div>

                        <div
                            v-if="props.projects.length === 0"
                            class="rounded-lg border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500"
                        >
                            No projects found. Use the form on the left to add your first project.
                        </div>

                        <div v-else class="divide-y divide-slate-200">
                            <div
                                v-for="project in props.projects"
                                :key="project.id"
                                class="flex flex-col justify-between gap-4 py-4 sm:flex-row sm:items-start"
                            >
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="font-semibold text-slate-900">
                                            {{ project.title }}
                                        </h3>
                                        <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700">
                                            {{ project.category }}
                                        </span>
                                        <span
                                            v-if="project.featured"
                                            class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700"
                                        >
                                            Featured
                                        </span>
                                    </div>

                                    <p class="text-sm text-slate-600">
                                        {{ project.description }}
                                    </p>

                                    <div class="flex flex-wrap gap-3 pt-1 text-xs text-slate-500">
                                        <span v-if="project.tech_stack">{{ project.tech_stack }}</span>
                                        <a
                                            v-if="project.project_url"
                                            :href="project.project_url"
                                            target="_blank"
                                            class="font-medium text-blue-600 hover:underline"
                                        >
                                            {{ project.project_url }}
                                        </a>
                                    </div>
                                </div>

                                <div class="flex shrink-0 items-center gap-2">
                                    <button
                                        type="button"
                                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                                        @click="startEdit(project)"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100"
                                        @click="deleteProject(project)"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
