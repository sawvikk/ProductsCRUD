<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    price: '',
    description: '',
});

const submit = () => {
    form.post(route('products.store'));
};
</script>

<template>

    <Head title="Create Product" />
    <h2>Create Product</h2>
     <div>
        <div>
            <div>
                <form @submit.prevent="submit">
                    <div>
                        <label for="name">Name</label>
                        <input type="text" id="name" v-model="form.name" required />
                        <div v-if="form.errors.name">{{ form.errors.name }}</div>
                    </div>

                    <div>
                        <label for="price">Price</label>
                        <input type="number" id="price" v-model="form.price" required step="0.01" />
                        <div v-if="form.errors.price">{{ form.errors.price }}</div>
                    </div>

                    <div>
                        <label for="description">Description</label>
                        <textarea id="description" v-model="form.description" rows="3"></textarea>
                        <div v-if="form.errors.description">{{ form.errors.description }}</div>
                    </div>

                    <div>
                        <Link :href="route('products.index')">Cancel</Link>
                        <button type="submit" :disabled="form.processing">
                            Save Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
