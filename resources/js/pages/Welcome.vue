<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Project {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
}

const props = defineProps<{
    projects: Project[];
}>();

// Edit your display name & initials here anytime
const ownerName = 'Cristine Kaye Bautista';
const ownerMonogram = 'CK';

const showSignInMenu = ref(false);
const imageMissing = ref(false);

const skills = [
    {
        group: 'Backend & Data',
        items: ['Laravel', 'PHP', 'PostgreSQL / SQLite', 'Inertia.js & REST APIs'],
    },
    {
        group: 'Frontend',
        items: ['Vue 3', 'TypeScript', 'Tailwind CSS', 'FormKit'],
    },
    {
        group: 'Architecture & Tools',
        items: ['Git & GitHub', 'Database Design', 'UI / UX Engineering', 'Responsive Web'],
    },
];

const contactForm = ref({ name: '', email: '', message: '' });
const contactErrors = ref<Record<string, string>>({});
const contactSent = ref(false);
const submitting = ref(false);

function submitContact() {
    contactErrors.value = {};
    contactSent.value = false;
    submitting.value = true;

    router.post('/contact', contactForm.value, {
        preserveScroll: true,
        onSuccess: () => {
            contactForm.value = { name: '', email: '', message: '' };
            contactSent.value = true;
        },
        onError: (errors) => {
            contactErrors.value = errors;
        },
        onFinish: () => {
            submitting.value = false;
        },
    });
}
</script>

<template>
    <Head :title="`${ownerName} — Portfolio`" />

    <div class="min-h-screen bg-[#160409] text-[#f5ecdc] selection:bg-[#e2c98d] selection:text-[#1a050b]">
        <!-- Top Navigation -->
        <header class="sticky top-0 z-40 border-b border-[#e2c98d]/15 bg-[#160409]/85 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
                <a href="#about" class="flex items-center gap-3">
                    <span
                        class="flex h-10 w-10 items-center justify-center rounded border border-[#e2c98d]/70 bg-[#2b0812]/80 font-serif text-sm font-semibold tracking-wider text-[#e8d29c]"
                    >
                        {{ ownerMonogram }}
                    </span>
                    <div class="leading-tight">
                        <p class="font-serif text-sm font-semibold tracking-wide text-[#f7f0e2]">
                            {{ ownerName }}
                        </p>
                        <p class="text-[10px] font-medium tracking-[0.2em] text-[#cbb6ba] uppercase">
                            2026 Portfolio
                        </p>
                    </div>
                </a>

                <nav class="hidden items-center gap-8 text-[11px] font-semibold tracking-[0.18em] text-[#e5d5d8] uppercase md:flex">
                    <a href="#about" class="border-b border-[#e2c98d] pb-1 text-[#f5ecdc]">About</a>
                    <a href="#skills" class="pb-1 transition hover:text-[#e8d29c]">Skills</a>
                    <a href="#projects" class="pb-1 transition hover:text-[#e8d29c]">Projects</a>
                    <a href="#contact" class="pb-1 transition hover:text-[#e8d29c]">Contact</a>
                </nav>

                <div class="relative flex items-center gap-4">
                    <span class="hidden text-[11px] font-medium tracking-[0.16em] text-[#cbb6ba] uppercase sm:inline">
                        BSIT · CSU
                    </span>

                    <button
                        type="button"
                        @click="showSignInMenu = !showSignInMenu"
                        class="inline-flex items-center gap-2 rounded border border-[#e2c98d]/60 bg-[#2b0812]/60 px-4 py-1.5 text-[11px] font-semibold tracking-[0.15em] text-[#e8d29c] uppercase transition hover:bg-[#e2c98d] hover:text-[#1a050b]"
                    >
                        Sign In
                        <span class="text-[9px]">▾</span>
                    </button>

                    <div
                        v-if="showSignInMenu"
                        class="absolute top-11 right-0 z-50 w-48 rounded-lg border border-[#e2c98d]/30 bg-[#23060e] p-1.5 shadow-2xl"
                    >
                        <Link
                            href="/login"
                            class="block rounded px-3 py-2 text-xs font-medium text-[#f5ecdc] hover:bg-[#3f0e1c]"
                            @click="showSignInMenu = false"
                        >
                            Owner Sign In
                        </Link>
                        <Link
                            href="/admin/projects"
                            class="block rounded px-3 py-2 text-xs font-medium text-[#e8d29c] hover:bg-[#3f0e1c]"
                            @click="showSignInMenu = false"
                        >
                            Manage Projects
                        </Link>
                        <Link
                            href="/admin/messages"
                            class="block rounded px-3 py-2 text-xs font-medium text-[#d8c3c7] hover:bg-[#3f0e1c]"
                            @click="showSignInMenu = false"
                        >
                            Inbox
                        </Link>
                    </div>
                </div>
            </div>
        </header>

        <!-- Burgundy Velvet Hero Section -->
        <section id="about" class="burgundy-curtains relative overflow-hidden border-b border-[#e2c98d]/20">
            <div class="relative z-10 mx-auto max-w-7xl px-6 pt-14 pb-10 lg:pt-20">
                <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                    <!-- Left Column -->
                    <div class="space-y-6 lg:col-span-4">
                        <ul class="space-y-1.5 text-[11px] font-semibold tracking-[0.18em] text-[#f0e0e2] uppercase">
                            <li>Full-Stack Development</li>
                            <li>UI / UX Engineering</li>
                            <li>Web Systems Architecture</li>
                            <li>Relational Databases</li>
                        </ul>

                        <div class="h-px w-10 bg-[#e2c98d]/70"></div>

                        <p class="max-w-sm text-sm leading-relaxed text-[#ecdce0]">
                            I craft resilient, database-driven web applications and refined digital experiences that pair clean
                            Laravel architecture with expressive Vue interfaces.
                        </p>

                        <div class="pt-1">
                            <p class="font-serif text-2xl italic text-[#f5e1ae]">{{ ownerName }}</p>
                            <p class="mt-1 text-[10px] font-semibold tracking-[0.2em] text-[#d7bec3] uppercase">
                                Caraga State University · IT 110
                            </p>
                        </div>
                    </div>

                    <!-- Center Portrait -->
                    <div class="flex justify-center lg:col-span-4">
                        <div class="relative flex h-80 w-64 items-end justify-center overflow-hidden rounded-2xl border border-[#e2c98d]/25 bg-gradient-to-b from-[#4a0e1e]/40 to-[#18040a]/90 shadow-[0_25px_70px_rgba(0,0,0,0.65)] sm:h-96 sm:w-72">
                            <img
                                v-if="!imageMissing"
                                src="/images/profile.jpg"
                                :alt="ownerName"
                                class="h-full w-full object-cover object-top"
                                @error="imageMissing = true"
                            />
                            <div v-else class="flex h-full w-full flex-col items-center justify-center px-6 text-center">
                                <span class="font-serif text-6xl font-light tracking-widest text-[#e8d29c]">
                                    {{ ownerMonogram }}
                                </span>
                                <p class="mt-4 text-[11px] tracking-[0.14em] text-[#d7bec3] uppercase">
                                    Place photo at<br />
                                    <code class="text-[#e8d29c]">public/images/profile.jpg</code>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="flex flex-col items-start gap-8 lg:col-span-4 lg:items-end lg:text-right">
                        <div class="space-y-1 text-[11px] font-semibold tracking-[0.2em] text-[#f5e1ae] uppercase">
                            <p>2026</p>
                            <p>Full-Stack Developer</p>
                            <p>Portfolio</p>
                        </div>

                        <!-- Editorial Seal Badge -->
                        <div class="relative flex h-24 w-24 items-center justify-center rounded-full border border-[#e2c98d]/45 bg-[#26060f]/60">
                            <svg viewBox="0 0 100 100" class="absolute inset-0 h-full w-full animate-[spin_22s_linear_infinite]">
                                <defs>
                                    <path
                                        id="sealPath"
                                        d="M 50, 50 m -36, 0 a 36,36 0 1,1 72,0 a 36,36 0 1,1 -72,0"
                                    />
                                </defs>
                                <text fill="#e8d29c" font-size="8.2" font-weight="600" letter-spacing="2.2">
                                    <textPath href="#sealPath">
                                        BUILDING SYSTEMS • CRAFTING LEGACY •
                                    </textPath>
                                </text>
                            </svg>
                            <span class="text-xl text-[#f5e1ae]">✦</span>
                        </div>

                        <p class="text-[11px] font-semibold tracking-[0.2em] text-[#ecdce0] uppercase">
                            {{ props.projects.length }} Published {{ props.projects.length === 1 ? 'Project' : 'Projects' }}
                        </p>
                    </div>
                </div>

                <!-- Massive Gold Serif Headline -->
                <div class="mt-8 text-center lg:-mt-4">
                    <h1
                        class="font-serif text-5xl font-normal tracking-[0.24em] text-[#edd89e] drop-shadow-[0_10px_28px_rgba(0,0,0,0.6)] sm:text-7xl lg:text-[7.2rem]"
                    >
                        PORTFOLIO
                    </h1>
                    <p class="mt-2 text-[11px] font-medium tracking-[0.34em] text-[#f0e0e2] uppercase">
                        Architecture. Design. Impact.
                    </p>
                </div>
            </div>
        </section>

        <!-- Skills Section -->
        <section id="skills" class="mx-auto max-w-6xl px-6 py-20">
            <div class="flex flex-col gap-2">
                <p class="text-[11px] font-semibold tracking-[0.24em] text-[#e2c98d] uppercase">Capabilities</p>
                <h2 class="font-serif text-3xl text-[#f5e1ae] sm:text-4xl">Technical Skills</h2>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                <div
                    v-for="group in skills"
                    :key="group.group"
                    class="rounded-xl border border-[#e2c98d]/20 bg-[#23060f] p-6 shadow-lg"
                >
                    <h3 class="text-xs font-semibold tracking-[0.2em] text-[#e8d29c] uppercase">
                        {{ group.group }}
                    </h3>
                    <ul class="mt-5 space-y-2.5 text-sm text-[#f0e0e2]">
                        <li v-for="item in group.items" :key="item" class="flex items-center gap-2.5">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#e2c98d]"></span>
                            {{ item }}
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section id="projects" class="border-t border-[#e2c98d]/15 bg-[#1b050b] py-20">
            <div class="mx-auto max-w-6xl px-6">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-[11px] font-semibold tracking-[0.24em] text-[#e2c98d] uppercase">Selected Work</p>
                        <h2 class="mt-1 font-serif text-3xl text-[#f5e1ae] sm:text-4xl">Published Projects</h2>
                    </div>
                    <Link
                        href="/admin/projects"
                        class="text-xs font-semibold tracking-[0.16em] text-[#e8d29c] uppercase hover:underline"
                    >
                        Manage Projects →
                    </Link>
                </div>

                <div
                    v-if="props.projects.length === 0"
                    class="mt-10 rounded-xl border border-dashed border-[#e2c98d]/30 bg-[#23060f]/60 p-10 text-center text-sm text-[#d7bec3]"
                >
                    No projects published yet. Sign in to add your first project.
                </div>

                <div v-else class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="project in props.projects"
                        :key="project.id"
                        class="flex flex-col justify-between rounded-xl border border-[#e2c98d]/20 bg-[#240710] p-6 transition hover:border-[#e2c98d]/55"
                    >
                        <div>
                            <span
                                class="inline-block rounded-full border border-[#e2c98d]/40 bg-[#3a0c19] px-3 py-0.5 text-[10px] font-semibold tracking-[0.16em] text-[#f5e1ae] uppercase"
                            >
                                {{ project.category }}
                            </span>
                            <h3 class="mt-4 font-serif text-xl text-[#f7f0e2]">{{ project.title }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-[#dfcace]">{{ project.description }}</p>
                        </div>

                        <div class="mt-6 border-t border-[#e2c98d]/15 pt-4">
                            <a
                                v-if="project.project_url"
                                :href="project.project_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-xs font-semibold tracking-[0.14em] text-[#e8d29c] uppercase hover:underline"
                            >
                                View Project ↗
                            </a>
                            <span v-else class="text-xs text-[#a98d93]">No external link provided</span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Contact Section (Bonus Module) -->
        <section id="contact" class="border-t border-[#e2c98d]/15 py-20">
            <div class="mx-auto max-w-2xl px-6">
                <p class="text-[11px] font-semibold tracking-[0.24em] text-[#e2c98d] uppercase">Contact</p>
                <h2 class="mt-1 font-serif text-3xl text-[#f5e1ae] sm:text-4xl">Get in Touch</h2>
                <p class="mt-2 text-sm text-[#d7bec3]">Send a message directly to my private admin inbox.</p>

                <div
                    v-if="contactSent"
                    class="mt-6 rounded-lg border border-[#e2c98d]/40 bg-[#3a0c19] px-4 py-3 text-sm text-[#f5e1ae]"
                >
                    Message sent! Thank you for reaching out.
                </div>

                <form class="mt-8 space-y-4" @submit.prevent="submitContact">
                    <div>
                        <label class="mb-1 block text-xs font-medium tracking-[0.14em] text-[#e8d29c] uppercase">
                            Name
                        </label>
                        <input
                            v-model="contactForm.name"
                            type="text"
                            placeholder="Your name"
                            class="w-full rounded-lg border border-[#e2c98d]/25 bg-[#23060f] px-4 py-2.5 text-sm text-[#f5ecdc] placeholder-[#9c7e85] focus:border-[#e2c98d] focus:outline-none"
                        />
                        <p v-if="contactErrors.name" class="mt-1 text-xs text-rose-300">{{ contactErrors.name }}</p>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium tracking-[0.14em] text-[#e8d29c] uppercase">
                            Email
                        </label>
                        <input
                            v-model="contactForm.email"
                            type="email"
                            placeholder="you@example.com"
                            class="w-full rounded-lg border border-[#e2c98d]/25 bg-[#23060f] px-4 py-2.5 text-sm text-[#f5ecdc] placeholder-[#9c7e85] focus:border-[#e2c98d] focus:outline-none"
                        />
                        <p v-if="contactErrors.email" class="mt-1 text-xs text-rose-300">{{ contactErrors.email }}</p>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium tracking-[0.14em] text-[#e8d29c] uppercase">
                            Message
                        </label>
                        <textarea
                            v-model="contactForm.message"
                            rows="4"
                            placeholder="Write your message..."
                            class="w-full rounded-lg border border-[#e2c98d]/25 bg-[#23060f] px-4 py-2.5 text-sm text-[#f5ecdc] placeholder-[#9c7e85] focus:border-[#e2c98d] focus:outline-none"
                        ></textarea>
                        <p v-if="contactErrors.message" class="mt-1 text-xs text-rose-300">{{ contactErrors.message }}</p>
                    </div>

                    <button
                        type="submit"
                        :disabled="submitting"
                        class="rounded-lg bg-[#e2c98d] px-6 py-2.5 text-xs font-bold tracking-[0.16em] text-[#1a050b] uppercase transition hover:bg-[#f5e1ae] disabled:opacity-60"
                    >
                        {{ submitting ? 'Sending...' : 'Send Message' }}
                    </button>
                </form>
            </div>
        </section>

        <footer class="border-t border-[#e2c98d]/15 bg-[#120307] py-6 text-center text-xs text-[#b59ba1]">
            © 2026 {{ ownerName }} · Caraga State University · IT 110 Final Project
        </footer>
    </div>
</template>

<style scoped>
/* Rich layered burgundy velvet curtain effect */
.burgundy-curtains {
    background-color: #1f050c;
    background-image:
        radial-gradient(ellipse 60% 70% at 50% 42%, rgba(138, 28, 56, 0.55) 0%, rgba(35, 6, 15, 0.78) 60%, rgba(16, 3, 7, 0.96) 100%),
        linear-gradient(
            98deg,
            #170409 0%,
            #4d0f20 8%,
            #260610 15%,
            #6a162d 22%,
            #2a0712 31%,
            #160409 42%,
            #350916 50%,
            #160409 58%,
            #2a0712 69%,
            #6a162d 78%,
            #260610 85%,
            #4d0f20 92%,
            #170409 100%
        );
}
</style>
