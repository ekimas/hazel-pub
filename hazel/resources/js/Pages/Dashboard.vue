<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { reactive } from 'vue';
import { Head, router } from '@inertiajs/vue3';

const props = defineProps({ invoices: Array })

const form = reactive({
    description: '',
    number: '',
    due: null,
    service_percentage: null,
    atm: null,
    grant_ko: null,
    grant: null,
    donation: null,
    own_money: null,
    carry_over: null,
    equipment: null,
    material: null,
    maintenance: null,
    service: null,
    transport: null,
    delegation: null,
    accommodation: null,
    salary: null,
});

function submit() {
    router.post('/invoice', form)
}

function deleteInvoice(id) {
    router.delete(`/invoice/${id}`, {
        onBefore: () => confirm('Are you sure you want to delete this invoice?'),
    })
}
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit">
                            <label for="description">description:</label>
                            <input id="description" v-model="form.description" />
                            <label for="number">number:</label>
                            <input id="number" v-model="form.number" />
                            <label for="due">due:</label>
                            <input id="due" v-model="form.due" />
                            <label for="service_percentage">service_percentage:</label>
                            <input id="service_percentage" v-model="form.service_percentage" />
                            <label for="atm">atm:</label>
                            <input id="atm" v-model="form.atm" />
                            <label for="grant_ko">grant_ko:</label>
                            <input id="grant_ko" v-model="form.grant_ko" />
                            <label for="grant">grant:</label>
                            <input id="grant" v-model="form.grant" />
                            <label for="donation">donation:</label>
                            <input id="donation" v-model="form.donation" />
                            <label for="own_money">own_money:</label>
                            <input id="own_money" v-model="form.own_money" />
                            <label for="carry_over">carry_over:</label>
                            <input id="carry_over" v-model="form.carry_over" />
                            <label for="equipment">equipment:</label>
                            <input id="equipment" v-model="form.equipment" />
                            <label for="material">material:</label>
                            <input id="material" v-model="form.material" />
                            <label for="maintenance">maintenance:</label>
                            <input id="maintenance" v-model="form.maintenance" />
                            <label for="service">service:</label>
                            <input id="service" v-model="form.service" />
                            <label for="transport">transport:</label>
                            <input id="transport" v-model="form.transport" />
                            <label for="delegation">delegation:</label>
                            <input id="delegation" v-model="form.delegation" />
                            <label for="accommodation">accommodation:</label>
                            <input id="accommodation" v-model="form.accommodation" />
                            <label for="salary">salary:</label>
                            <input id="salary" v-model="form.salary" />

                            <button type="submit">Submit</button>
                        </form>
                    </div>
                    <div class="p-6 text-gray-900">
                        <table>
                            <tr v-for="invoice in invoices">
                                <td>{{ invoice.date }}</td>
                                <td>{{ invoice.description }}</td>
                                <td>{{ invoice.number }}</td>
                                <td>
                                    <button type="button" @click="deleteInvoice(invoice.id)" class="btn btn-danger">Delete</button>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
