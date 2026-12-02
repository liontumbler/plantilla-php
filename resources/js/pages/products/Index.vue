
<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

interface Product {
    id: number;
    nombre: string;
    descripcion: string | null;
    precio: string;
    activo: boolean;
}

interface Pagination {
    data: Product[];
    current_page: number;
    last_page: number;
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
}

// defineProps<{
//     products: Pagination;
// }>();
// :href="link.url || '#'"

// const eliminar = (id: number) => {
//     if (confirm('¿Estás seguro de eliminar este producto?')) {
//         router.delete(`/products/${id}`);
//     }
// };

const eliminar = async (id: number) => {
    if (!confirm('¿Estás seguro de eliminar este producto?')) {
        return;
    }

    try {
        const response = await fetch(`/api/products/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
            },
            // credentials: 'same-origin',
            credentials: 'include',
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Error al eliminar');
        }

        console.log('Producto eliminado:', data);

        // Actualizar la tabla sin recargar la página
        products.value.data = products.value.data.filter(
            product => product.id !== id
        );

    } catch (error) {
        console.error('Error al eliminar:', error);
    }
};

const loading = ref(false);
const error = ref<string | null>(null);

const products = ref<Pagination>({
    data: [],
    current_page: 1,
    last_page: 1,
    links: []
});

const cargarProductos = async (url = '/api/products') => {
    loading.value = true;
    error.value = null;

    try {
        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            // credentials: 'same-origin'
            credentials: 'include',
        });

        if (!response.ok) {
            throw new Error(`Error al consultar productos: ${response.status}`);
        }

        const data: Pagination = await response.json();

        console.log('data', data);
        

        products.value = data;

    } catch (e) {
        error.value = e instanceof Error
            ? e.message
            : 'Error al cargar productos';

    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    cargarProductos();
});

const cambiarPagina = (url: string | null) => {
    if (url) {
        cargarProductos(url);
    }
};

</script>

<template>
    <Head title="Productos" />

    <div class="min-h-screen bg-gray-100 p-6 dark:bg-gray-950">
        <div class="mx-auto max-w-7xl">

            <!-- Encabezado -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        Productos
                    </h1>

                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Administración de productos
                    </p>
                </div>

                <Link
                    href="/products/create"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
                >
                    + Nuevo producto
                </Link>
            </div>

            <!-- Tabla -->
            <div class="overflow-hidden rounded-xl bg-white shadow dark:bg-gray-900">

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                            <tr>
                                <th class="px-6 py-4">ID</th>
                                <th class="px-6 py-4">Nombre</th>
                                <th class="px-6 py-4">Descripción</th>
                                <th class="px-6 py-4">Precio</th>
                                <th class="px-6 py-4">Estado</th>
                                <th class="px-6 py-4 text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                            <tr
                                v-for="product in products.data"
                                :key="product.id"
                                class="hover:bg-gray-50 dark:hover:bg-gray-800"
                            >
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                    {{ product.id }}
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                    {{ product.nombre }}
                                </td>

                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                    {{ product.descripcion || 'Sin descripción' }}
                                </td>

                                <td class="px-6 py-4 text-gray-700 dark:text-gray-300">
                                    {{ Number(product.precio).toLocaleString('es-CO', {
                                        style: 'currency',
                                        currency: 'COP'
                                    }) }}
                                </td>

                                <td class="px-6 py-4">
                                    <span
                                        :class="product.activo
                                            ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300'
                                            : 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300'"
                                        class="rounded-full px-3 py-1 text-xs font-semibold"
                                    >
                                        {{ product.activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">

                                        <Link
                                            :href="`/products/${product.id}/edit`"
                                            class="rounded-md bg-amber-500 px-3 py-1.5 text-white hover:bg-amber-600"
                                        >
                                            Editar
                                        </Link>

                                        <button
                                            @click="eliminar(product.id)"
                                            class="rounded-md bg-red-600 px-3 py-1.5 text-white hover:bg-red-700"
                                        >
                                            Eliminar
                                        </button>

                                    </div>
                                </td>
                            </tr>

                            <tr v-if="products.data.length === 0">
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                    No hay productos registrados.
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="flex flex-wrap justify-center gap-2 border-t border-gray-200 p-4 dark:border-gray-700">

                    <Link
                        v-for="(link, index) in products.links"
                        :key="index"
                        @click="cambiarPagina(link.url)"
                        :disabled="!link.url || loading"
                        v-html="link.label"
                        :class="[
                            'rounded-md px-3 py-2 text-sm',
                            link.active
                                ? 'bg-blue-600 text-white'
                                : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                            !link.url ? 'pointer-events-none opacity-40' : ''
                        ]"
                    />

                </div>

            </div>
        </div>
    </div>
</template>
