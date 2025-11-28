<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import { Pencil, Plus, Save, SquareX, Trash2 } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { onMounted, ref } from 'vue';

const categorias = ref([]);
const miNombre = ref('');
const mostrarModal = ref(false);

//Formulario
const formulario = ref({
    nombre_categoria: '',
    descripcion: '',
});

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Categoria',
        href: dashboard().url,
    },
];

const listarCategoria = async () => {
    try {
        const respuesta = await axios.get('/categorias-data');
        console.log(respuesta.data.data);
        if (respuesta.data.success) {
            categorias.value = respuesta.data.data;
            miNombre.value = respuesta.data.nombre;
        }
    } catch (error: any) {
        console.error('Error al listar las categorias:', error);
    }
};

const abrirModal = () => {
    mostrarModal.value = true;
};

const cerrarModal = () => {
    mostrarModal.value = false;
};

const enviarFormulario = async () => {
    console.log('Yenny Cortez');
    console.log(formulario.value);

    const respuesta = await axios.post('/categorias-data', formulario.value);
    if (respuesta.data.success) {
        3;
        Swal.fire({
            title: 'Recurso creado',
            text: 'Categoria creado',
            icon: 'success',
        });
        mostrarModal.value = false;
        listarCategoria();
    } else {
        Swal.fire({
            title: 'Error al crear',
            text: 'categoria no creada',
            icon: 'error',
        });
    }

    console.log(respuesta);
};

const eliminarCategoria = async (id: number) => {
    const respuesta = await axios.delete(`/categorias-data/${id}`);
    console.log(respuesta);
    if (respuesta.data.success) {
        Swal.fire({
            title: 'Recurso eliminado!',
            text: 'Categoria eliminado!',
            icon: 'success',
        });
    }

    listarCategoria();
};

const confirmacion = (id: number) => {
    Swal.fire({
        title: 'Estas seguro?',
        text: 'esta accion no se puede revertir!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, eliminar!',
        cancelButtonText: 'cancelar',
    }).then((result) => {
        if (result.isConfirmed) {
            eliminarCategoria(id);
        }
    });
};

onMounted(listarCategoria);
</script>
<template>
    <Head title="Categoria" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col items-center justify-center">
            <div class="mt-4">
                <p class="text-2xl text-amber-600">Gestión Categoria😊</p>

                <small>{{ miNombre }}</small>
            </div>

            <div>
                <div>
                    <a
                        class="group relative inline-flex items-center overflow-hidden rounded-sm border border-current px-8 py-3 text-emerald-900 dark:text-white"
                        href="#"
                        @click="abrirModal"
                    >
                        <span
                            class="absolute -start-full transition-all group-hover:start-4"
                        >
                            <Plus />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"
                            ></path>
                        </span>

                        <span
                            class="text-sm font-medium transition-all group-hover:ms-4"
                        >
                            Agregar
                        </span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table
                        class="min-w-full divide-y-2 divide-gray-200 dark:divide-gray-700"
                    >
                        <thead class="ltr:text-left rtl:text-right">
                            <tr
                                class="*:font-medium *:text-gray-900 dark:*:text-white"
                            >
                                <th class="px-3 py-2 whitespace-nowrap">
                                    Nombre
                                </th>

                                <th class="px-3 py-2 whitespace-nowrap">
                                    Descripcion
                                </th>

                                <th class="px-3 py-2 whitespace-nowrap">
                                    Estado
                                </th>

                                <th class="px-3 py-2 whitespace-nowrap">
                                    Opciones
                                </th>
                            </tr>
                        </thead>

                        <tbody
                            class="divide-y divide-gray-200 *:even:bg-gray-50 dark:divide-gray-700 dark:*:even:bg-gray-800"
                        >
                            <tr
                                v-for="item in categorias"
                                :key="item.id"
                                class="*:text-gray-900 *:first:font-medium dark:*:text-white"
                            >
                                <td class="px-3 py-2 whitespace-nowrap">
                                    {{ item.nombre_categoria }}
                                </td>

                                <td class="px-3 py-2 whitespace-nowrap">
                                    {{ item.descripcion }}
                                </td>

                                <td class="px-3 py-2 whitespace-nowrap">
                                    {{ item.estado }}
                                </td>

                                <td class="px-3 py-2 whitespace-nowrap">
                                    <div class="flex flex-row gap-4">
                                        <a
                                            class="inline-block rounded-sm bg-blue-500 px-8 py-3 text-sm font-medium text-white transition hover:scale-110 hover:shadow-xl"
                                            href="#"
                                        >
                                            <Pencil />
                                        </a>

                                        <a
                                            class="inline-block rounded-sm border border-current px-8 py-3 text-sm font-medium text-fuchsia-300 transition hover:scale-110 hover:shadow-xl"
                                            href="#"
                                            @click="confirmacion(item.id)"
                                        >
                                            <Trash2 />
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- modal registro Categoria -->
                <div
                    class="fixed inset-0 z-50 grid place-content-center bg-black/50 p-4"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="modalTitle"
                    v-if="mostrarModal"
                >
                    <div
                        class="w-full max-w-md rounded-lg bg-white p-6 shadow-lg dark:bg-gray-900"
                    >
                        <h2
                            id="modalTitle"
                            class="text-xl font-bold text-gray-900 sm:text-2xl dark:text-white"
                        >
                            Registro Categoria😊
                        </h2>

                        <form class="mt-4" @submit.prevent="enviarFormulario">
                            <div class="mb-3">
                                <label for="nombre_categoria">
                                    <span
                                        class="text-sm font-medium text-gray-700 dark:text-gray-200"
                                    >
                                        Nombre
                                    </span>
                                    <input
                                        type="text"
                                        id="nombre_categoria"
                                        v-model="formulario.nombre_categoria"
                                        class="mt-0.5 w-full rounded border-gray-300 p-2 shadow-sm sm:text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                                    />
                                </label>
                            </div>

                            <div class="mb-3">
                                <label for="descripcion">
                                    <span
                                        class="text-sm font-medium text-gray-700 dark:text-gray-200"
                                    >
                                        Descripcion
                                    </span>
                                    <input
                                        type="text"
                                        id="descripcion"
                                        v-model="formulario.descripcion"
                                        class="mt-0.5 w-full rounded border-gray-300 p-2 shadow-sm sm:text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                                    />
                                </label>
                            </div>

                            <footer class="mt-6 flex justify-end gap-2">
                                <button
                                    type="button"
                                    class="flex items-center justify-center gap-2 rounded bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
                                    @click="cerrarModal"
                                >
                                    <SquareX /> Cancel
                                </button>

                                <button
                                    type="submit"
                                    class="flex items-center justify-center gap-2 rounded bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                                >
                                    <Save /> Guardar
                                </button>
                            </footer>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
