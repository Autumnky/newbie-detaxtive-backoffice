<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import fishPattern from '../../../images/fish-pattern.png';
import logo from '../../../images/logo-white.png';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post('/admin/login', {
        onError: () => form.reset('password'),
    });
}
</script>

<template>
    <main
        class="flex min-h-screen items-center justify-center bg-cream bg-size-[254px_392px] p-4"
        :style="{ backgroundImage: `url(${fishPattern})` }"
    >
        <Head title="เข้าสู่ระบบ" />

        <section class="w-full max-w-[630px] rounded-3xl bg-brand px-6 py-10 text-cream shadow-lg shadow-black/30 sm:px-13 sm:py-14">
            <img :src="logo" alt="Newbie DeTAXtive" width="640" height="257" class="mx-auto h-auto w-52" />

            <h1 class="mt-7 text-center text-3xl font-semibold">ยินดีต้อนรับเข้าสู่</h1>
            <p class="mt-3 text-center text-lg">เข้าสู่ระบบจัดการ Newbie detaxtive</p>

            <form class="mt-8 flex flex-col gap-6" novalidate @submit.prevent="submit">
                <p v-if="form.errors.email" id="email-error" role="alert" class="rounded-lg bg-cream px-4 py-3 text-red-700">
                    {{ form.errors.email }}
                </p>

                <div class="flex flex-col gap-2">
                    <label for="email">อีเมลผู้ใช้งาน</label>
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        autocomplete="username"
                        autofocus
                        :aria-invalid="Boolean(form.errors.email)"
                        :aria-describedby="form.errors.email ? 'email-error' : undefined"
                        class="h-13 rounded-lg bg-cream px-5 text-brand outline-offset-2 focus-visible:outline-3 focus-visible:outline-sun"
                    />
                </div>

                <div class="flex flex-col gap-2">
                    <label for="password">รหัสผ่าน</label>
                    <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        autocomplete="current-password"
                        :aria-invalid="Boolean(form.errors.password)"
                        :aria-describedby="form.errors.password ? 'password-error' : undefined"
                        class="h-13 rounded-lg bg-cream px-5 text-brand outline-offset-2 focus-visible:outline-3 focus-visible:outline-sun"
                    />
                    <p v-if="form.errors.password" id="password-error" role="alert" class="text-sun">
                        {{ form.errors.password }}
                    </p>
                </div>

                <label class="flex w-fit cursor-pointer items-center gap-4">
                    <input v-model="form.remember" type="checkbox" class="size-4 accent-sun" />
                    จำการเข้าใช้งาน
                </label>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="h-14 cursor-pointer rounded-lg border-b-4 border-sun-dark bg-sun text-xl font-semibold text-brand outline-offset-2 hover:brightness-105 focus-visible:outline-3 focus-visible:outline-cream disabled:cursor-wait disabled:opacity-70"
                >
                    {{ form.processing ? 'กำลังเข้าสู่ระบบ...' : 'เข้าสู่ระบบ' }}
                </button>
            </form>
        </section>
    </main>
</template>
