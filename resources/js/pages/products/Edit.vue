
<script setup lang="ts">
import { Head, Link, useForm, router } from '@inertiajs/vue3';

interface Product {
    id: number;
    nombre: string;
    descripcion: string | null;
    precio: string;
    activo: boolean;
}

const props = defineProps<{
    product: Product;
}>();

const form = useForm({
    nombre: props.product.nombre,
    descripcion: props.product.descripcion ?? '',
    precio: props.product.precio,
    activo: Boolean(props.product.activo),
});

// const actualizar = async () => {
//     form.put(`/products/${props.product.id}`, {
//         onSuccess: (page) => {
//             console.log('Actualización exitosa');
//             console.log('Respuesta:', page);
//             router.visit('/products');
//         },
//         onError: (errors) => {
//             console.log('Errores:', errors);
//         },
//         onFinish: () => {
//             console.log('Petición finalizada');
//         },
//     });
    
// };

const actualizar = async () => {
    try {
        const response = await fetch(`/api/products/${props.product.id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            // credentials: 'same-origin',
            credentials: 'include',
            body: JSON.stringify({
                nombre: form.nombre,
                descripcion: form.descripcion,
                precio: form.precio,
                activo: form.activo,
            }),
        });

        const data = await response.json();

        if (!response.ok) {
            if (response.status === 422) {
                console.log('Errores de validación:', data.errors);
                return;
            }

            throw new Error(data.message || 'Error al actualizar producto');
        }

        console.log('Actualización exitosa');
        console.log('Respuesta:', data);

        router.visit('/products');

    } catch (error) {
        console.error('Error:', error);
    }
};
</script>

<template>
    <Head title="Editar producto" />

    <div class="min-h-screen bg-gray-100 p-6 dark:bg-gray-950">
        <div class="mx-auto max-w-2xl">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Editar producto
                </h1>

                <p class="text-sm text-gray-500">
                    Modifica la información del producto #{{ product.id }}
                </p>
            </div>

            <form
                @submit.prevent="actualizar"
                class="space-y-5 rounded-xl bg-white p-6 shadow dark:bg-gray-900"
            >
                <div>
                    <label class="mb-2 block text-sm font-medium dark:text-white">
                        Nombre
                    </label>

                    <input
                        v-model="form.nombre"
                        type="text"
                        class="w-full rounded-lg border border-gray-300 p-3 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    />

                    <p v-if="form.errors.nombre" class="mt-1 text-sm text-red-600">
                        {{ form.errors.nombre }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium dark:text-white">
                        Descripción
                    </label>

                    <textarea
                        v-model="form.descripcion"
                        rows="4"
                        class="w-full rounded-lg border border-gray-300 p-3 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    ></textarea>

                    <p v-if="form.errors.descripcion" class="mt-1 text-sm text-red-600">
                        {{ form.errors.descripcion }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium dark:text-white">
                        Precio
                    </label>

                    <input
                        v-model="form.precio"
                        type="number"
                        min="0"
                        step="0.01"
                        class="w-full rounded-lg border border-gray-300 p-3 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    />

                    <p v-if="form.errors.precio" class="mt-1 text-sm text-red-600">
                        {{ form.errors.precio }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <input
                        v-model="form.activo"
                        type="checkbox"
                        id="activo"
                        class="h-4 w-4"
                    />

                    <label for="activo" class="text-sm dark:text-white">
                        Producto activo
                    </label>
                </div>

                <div class="flex justify-end gap-3 pt-4">

                    <Link
                        href="/products"
                        class="rounded-lg bg-gray-200 px-4 py-2 text-gray-700 dark:bg-gray-700 dark:text-white"
                    >
                        Cancelar
                    </Link>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Actualizando...' : 'Actualizar producto' }}
                    </button>

                </div>
            </form>
        </div>
    </div>
</template>
