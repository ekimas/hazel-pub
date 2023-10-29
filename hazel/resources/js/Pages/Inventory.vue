<template>
    <Head title="Inventory">
        <title>Inventory</title>
    </Head>

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                    <h2>INWENTARZ</h2>
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit" ref="createInventoryForm">
                            <label for="description">Data</label>
                            <input id="description" v-model="inventoryForm.date" />
                            <label for="number">Nazwa</label>
                            <input id="number" v-model="inventoryForm.name" />
                            <label for="due">Numer faktury</label>
                            <input id="due" v-model="inventoryForm.doc_number" />
                            <label for="service_percentage">Ilość</label>
                            <input id="service_percentage" v-model="inventoryForm.quantity" />
                            <label for="atm">Wartość</label>
                            <input id="atm" v-model="inventoryForm.value" />
                            <label for="grant_ko">Książka</label>
                            <input id="grant_ko" v-model="inventoryForm.book" />
                            <label for="grant">Numer inwentarzowy</label>
                            <input id="grant" v-model="inventoryForm.record_number" />
                            <label for="donation">Opis</label>
                            <input id="donation" v-model="inventoryForm.description" />

                            <button type="submit">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script>
import AuthenticatedLayout from '@/Templates/AuthenticatedLayout.vue';
import {Head, router} from '@inertiajs/vue3';

export default {
    name: "Inventory",
    components: {
        AuthenticatedLayout,
        Head
    },
    data() {
        return {
            inventoryForm: {
                date: null,
                name: null,
                doc_number: null,
                quantity: null,
                value: null,
                book: null,
                record_number: null,
                description: null
            }
        }
    },
    methods: {
        submit() {
            router.post('/inventory', this.inventoryForm)
            this.$refs.createInventoryForm.reset();
        }
    },
}
</script>
