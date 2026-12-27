<script setup lang="ts">
import { useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const flashSuccess = computed(() => (page.props.flash as { success?: string })?.success);

const form = useForm({
    name: '',
    email: '',
    message: '',
});

function submitContact() {
    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}
</script>

<template>
    <section id="contact" class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="max-w-xl">
                <h2 class="text-2xl font-bold text-slate-900">Get in Touch</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Have a project inquiry or collaboration idea? Send a message directly to the portfolio owner.
                </p>
            </div>

            <div
                v-if="flashSuccess"
                class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"
            >
                {{ flashSuccess }}
            </div>

            <form class="mt-6 grid gap-4 sm:grid-cols-2" @submit.prevent="submitContact">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Your Name</label>
                    <input
                        v-model="form.name"
                        type="text"
                        required
                        placeholder="Jane Doe"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                    />
                    <p v-if="form.errors.name" class="mt-1 text-xs text-red-600">{{ form.errors.name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Email Address</label>
                    <input
                        v-model="form.email"
                        type="email"
                        required
                        placeholder="jane@example.com"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                    />
                    <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Message</label>
                    <textarea
                        v-model="form.message"
                        rows="4"
                        required
                        placeholder="Write your message here..."
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                    />
                    <p v-if="form.errors.message" class="mt-1 text-xs text-red-600">{{ form.errors.message }}</p>
                </div>

                <div class="sm:col-span-2">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Sending...' : 'Send Message' }}
                    </button>
                </div>
            </form>
        </div>
    </section>
</template>
