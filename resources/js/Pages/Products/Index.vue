<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    products: Array,
});

const form = useForm({});

const deleteProduct = (id) => {
    if (confirm('Are you sure you want to delete it ? ')) form.delete(route('products.destroy', id));
}

</script>

<template>

    <Head title="Sawvik Products" />
    <div>
        <div>
            <Link :href="route('products.create')">
            Create Product
            </Link>
        </div>

        <table class="table-auto w-full border-collapse border border-slate-400">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border border-slate-300 p-2">Name</th>
                    <th class="border border-slate-300 p-2">Price</th>
                    <th class="border border-slate-300 p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="product in props.products" :key="product.id">
                    <td class="border border-slate-300 p-2">{{ product.name }}</td>
                    <td class="border border-slate-300 p-2">${{ product.price }}</td>
                    <td class="border border-slate-300 p-2">
                        <button @click="deleteProduct(product.id)" class="text-red-600 mr-2">Delete</button>
                        <Link :href="route('products.edit', product.id)" class="text-blue-600 ">Edit</Link>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</template>
