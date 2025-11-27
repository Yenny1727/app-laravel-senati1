<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const contador = ref(0);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

function incrementar() {
    contador.value++;
}

function decremento() {
    contador.value--;
}
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">

        
        <div class="flex flex-col items-center justify-center w-full h-full py-10">

            <p class="text-amber-600 text-9xl mb-4">🌷Contador🐱</p>
            <p>Yenny Cortez</p>

            <p class="text-amber-600 text-9xl">{{ contador }}</p>

            <div class="flex gap-4 mt-6">
                <button
                    class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700"
                    @click="incrementar"
                >
                    + Incrementar
                </button>

                <button
                    class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700"
                    @click="decremento"
                >
                    - Decrementar
                </button>
            </div>

        </div>

    </AppLayout>
</template>



