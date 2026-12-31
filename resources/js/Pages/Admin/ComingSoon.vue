<script setup>
import AdminLayout from '../../Layouts/AdminLayout.vue';

defineProps({
    title: { type: String, required: true },
});
</script>

<template>
    <AdminLayout :title="title">
        <p class="rounded-lg border border-neutral-300 bg-white px-6 py-16 text-center text-neutral-600">
            หน้านี้กำลังพัฒนา
        </p>
    </AdminLayout>
</template>
