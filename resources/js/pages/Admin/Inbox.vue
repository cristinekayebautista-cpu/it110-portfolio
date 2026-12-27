<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';

interface ContactMessageItem {
    id: number;
    name: string;
    email: string;
    message: string;
    is_read: boolean;
    created_at: string;
}

defineProps<{
    messages: ContactMessageItem[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Contact Inbox',
        href: '/admin/messages',
    },
];

function markAsRead(id: number) {
    router.patch(`/admin/messages/${id}/read`, {}, { preserveScroll: true });
}
</script>

<template>
    <Head title="Contact Inbox" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto w-full max-w-5xl p-4 sm:p-6">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                    Contact Inbox
                </h1>
                <p class="text-sm text-slate-500">
                    Visitor messages submitted through your public portfolio contact form.
                </p>
            </div>

            <div
                v-if="messages.length === 0"
                class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500"
            >
                No messages received yet.
            </div>

            <div v-else class="space-y-4">
                <div
                    v-for="msg in messages"
                    :key="msg.id"
                    class="rounded-xl border p-5 shadow-sm"
                    :class="msg.is_read ? 'border-slate-200 bg-white' : 'border-blue-300 bg-blue-50/40'"
                >
                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-bold text-slate-900">{{ msg.name }}</h3>
                                <span
                                    v-if="!msg.is_read"
                                    class="rounded-full bg-blue-600 px-2 py-0.5 text-xs font-semibold text-white"
                                >
                                    New
                                </span>
                                <span
                                    v-else
                                    class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600"
                                >
                                    Read
                                </span>
                            </div>
                            <p class="text-xs text-slate-500">{{ msg.email }}</p>
                        </div>

                        <button
                            v-if="!msg.is_read"
                            type="button"
                            class="self-start rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800 sm:self-auto"
                            @click="markAsRead(msg.id)"
                        >
                            Mark as Read
                        </button>
                    </div>

                    <p class="mt-3 text-sm leading-relaxed text-slate-700">
                        {{ msg.message }}
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
