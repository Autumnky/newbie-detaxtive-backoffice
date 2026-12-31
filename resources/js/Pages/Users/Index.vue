<script setup>
import { ref, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import InputText from 'primevue/inputtext';
import Button from 'primevue/button';

const props = defineProps({
    users: Object,
    filters: Object,
});

const search = ref(props.filters?.search ?? '');
let timer = null;

// พิมพ์ค้นหาแล้วหน่วง 0.3 วิ ค่อยส่งคำขอไปกรองข้อมูลจาก Laravel
watch(search, (value) => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get('/admin/users', { search: value }, { preserveState: true, replace: true });
    }, 300);
});

// กดเปลี่ยนหน้า (Server-side Pagination)
function onPage(event) {
    router.get(
        '/admin/users',
        { search: search.value, page: event.page + 1 },
        { preserveState: true }
    );
}
</script>

<template>
    <Head title="Users - Backoffice" />

    <div class="min-h-screen p-6 max-w-6xl mx-auto">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold">Backoffice — จัดการผู้ใช้งาน</h1>
                <p class="text-sm text-slate-500">Laravel + Inertia + Vue 3 + PrimeVue DataTable</p>
            </div>
            <a href="/docs/api" target="_blank">
                <Button label="เปิด API Docs" icon="pi pi-book" severity="secondary" outlined />
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
            <div class="mb-4 flex justify-end">
                <InputText
                    v-model="search"
                    placeholder="ค้นหาชื่อหรืออีเมล..."
                    class="w-full sm:w-72"
                />
            </div>

            <DataTable
                :value="users.data"
                lazy
                paginator
                :rows="users.per_page"
                :totalRecords="users.total"
                :first="(users.current_page - 1) * users.per_page"
                stripedRows
                @page="onPage"
            >
                <Column field="id" header="ID" style="width: 80px" />
                <Column field="name" header="ชื่อ" />
                <Column field="email" header="อีเมล" />
                <Column field="created_at" header="วันที่สร้าง" />
            </DataTable>
        </div>
    </div>
</template>