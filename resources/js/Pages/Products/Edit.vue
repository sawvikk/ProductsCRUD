<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
    product: Object,
});

const form = useForm({
    name: props.product.name,
    price: props.product.price,
    description: props.product.description,
});

const submit = () => {
    form.put(route('products.update', props.product.id));
};
</script>

<template>

    <Head class="border border-slate-300 m-2 p-2" title="Edit Product" />

    <h2>Edit Product: {{ product.name }}</h2>

    <div>
        <div>
            <div>
                <form @submit.prevent="submit">
                    <div class="border border-slate-300 m-2 p-2">
                        <label class="border border-slate-300 m-2 p-2"  for="name">Name</label>
                        <input type="text" id="name" v-model="form.name" required />
                        <div v-if="form.errors.name">{{ form.errors.name }}</div>
                    </div>

                    <div class="border border-slate-300 m-2 p-2" >
                        <label class="border border-slate-300 m-2 p-2" for="price">Price</label>
                        <input type="number" id="price" v-model="form.price" required step="0.01" />
                        <div v-if="form.errors.price">{{ form.errors.price }}</div>
                    </div>

                    <div class="border border-slate-300 m-2 p-2">
                        <label class="border border-slate-300 m-2 p-2" for="description">Description</label>
                        <textarea id="description" v-model="form.description" rows="3"></textarea>
                        <div class="border border-slate-300 m-2 p-2" v-if="form.errors.description">{{ form.errors.description }}</div>
                    </div>

                    <div >
                        <Link class="border border-slate-300 m-2 p-2" :href="route('products.index')">Cancel</Link> &nbsp; &nbsp; 
                        <button class="border border-slate-300 m-2 p-2" type="submit" :disabled="form.processing">
                            Update Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
