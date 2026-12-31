<script setup>
import { computed, ref } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import logo from '../../images/logo-white.png';

defineProps({
    title: { type: String, required: true },
});

const page = usePage();
const currentPath = computed(() => page.url.split('?')[0]);
const isMenuOpen = ref(false);

const menu = [
    {
        label: 'แดชบอร์ด',
        icon: 'pi-th-large',
        items: [{ label: 'ภาพรวมแดชบอร์ด', href: '/admin/dashboard' }],
    },
    {
        label: 'ข้อมูลผู้ใช้',
        icon: 'pi-users',
        items: [
            { label: 'ภาพรวมข้อมูลผู้ใช้', href: '/admin/players' },
            { label: 'บอร์ดนักสืบหน้าใหม่ (Display)', href: '/admin/display' },
        ],
    },
    {
        label: 'เนื้อหาเกม',
        icon: 'pi-folder-open',
        items: [
            { label: 'จัดการเนื้อหาเคส', href: '/admin/cases' },
            { label: 'จัดการเนื้อหาเช็คลิสต์', href: '/admin/checklists' },
            { label: 'ตั้งค่าโพยนักสืบ', href: '/admin/settings' },
        ],
    },
];

function isActive(href) {
    return currentPath.value === href || currentPath.value.startsWith(`${href}/`);
}
</script>

<template>
    <div class="min-h-screen bg-cream text-black lg:flex">
        <Head :title="title" />

        <aside class="bg-brand text-cream lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-76 lg:shrink-0 lg:flex-col lg:overflow-y-auto">
            <div class="flex items-center justify-between px-5 py-4 lg:justify-center lg:pt-17 lg:pb-9">
                <img :src="logo" alt="Newbie DeTAXtive" width="640" height="257" class="h-auto w-32 lg:w-43" />
                <button
                    type="button"
                    class="flex size-11 cursor-pointer items-center justify-center rounded-lg focus-visible:outline-3 focus-visible:outline-sun lg:hidden"
                    :aria-label="isMenuOpen ? 'ปิดเมนู' : 'เปิดเมนู'"
                    :aria-expanded="isMenuOpen"
                    aria-controls="admin-menu"
                    @click="isMenuOpen = !isMenuOpen"
                >
                    <i class="pi text-2xl" :class="isMenuOpen ? 'pi-times' : 'pi-bars'" aria-hidden="true" />
                </button>
            </div>

            <nav
                id="admin-menu"
                aria-label="เมนูหลัก"
                class="flex-col gap-4 pb-6 lg:flex lg:grow"
                :class="isMenuOpen ? 'flex' : 'hidden'"
            >
                <section v-for="group in menu" :key="group.label">
                    <h2 class="flex items-center gap-2.5 px-5 py-1 text-xl font-medium lg:pl-13">
                        <i class="pi" :class="group.icon" aria-hidden="true" />
                        {{ group.label }}
                    </h2>
                    <ul>
                        <li v-for="item in group.items" :key="item.href">
                            <Link
                                :href="item.href"
                                :aria-current="isActive(item.href) ? 'page' : undefined"
                                class="block py-1.5 pr-3 pl-12 -outline-offset-3 hover:bg-white/10 focus-visible:outline-3 focus-visible:outline-sun lg:pl-20"
                                :class="{ 'bg-brand-active font-medium hover:bg-brand-active': isActive(item.href) }"
                            >
                                {{ item.label }}
                            </Link>
                        </li>
                    </ul>
                </section>

                <Link
                    href="/admin/logout"
                    method="post"
                    as="button"
                    class="flex w-full cursor-pointer items-center gap-2.5 px-5 py-2.5 text-left -outline-offset-3 hover:bg-white/10 focus-visible:outline-3 focus-visible:outline-sun lg:mt-auto lg:pl-13"
                >
                    <i class="pi pi-sign-out" aria-hidden="true" />
                    ออกจากระบบ
                </Link>
            </nav>
        </aside>

        <main class="min-w-0 grow px-5 py-6 lg:px-10 lg:py-17">
            <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-2xl font-medium text-brand lg:text-3xl">{{ title }}</h1>
                <div class="flex items-center gap-2">
                    <div class="text-right leading-tight">
                        <p class="text-sm text-neutral-500">Welcome Admin</p>
                        <p class="break-all text-brand">{{ page.props.auth.user.email }}</p>
                    </div>
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand text-cream">
                        <i class="pi pi-user" aria-hidden="true" />
                    </span>
                </div>
            </header>

            <slot />
        </main>
    </div>
</template>
