<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({ invoices: Array, online: Boolean });

</script>

<template>
    <Head title="Dashboard" ></Head>

    <AuthenticatedLayout>
<!--        <template #header>-->
<!--            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>-->
<!--        </template>-->

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit" ref="createInvoiceForm">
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
                            <input type="hidden" id="online" :value="online" />

                            <button type="submit">Submit</button>
                        </form>
                    </div>
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="updateInvoice(invoice.id, invoice)" v-for="invoice in invoices">
                            <input :value="invoice.description" @input="event => invoiceForm.description = event.target.value" />
                            <input :value="invoice.number" @input="event => invoiceForm.number = event.target.value" />
                            <input :value="invoice.due" @input="event => invoiceForm.due = event.target.value" />
                            <input :value="invoice.service_percentage" @input="event => invoiceForm.service_percentage = event.target.value" />
                            <input :value="invoice.atm" @input="event => invoiceForm.atm = event.target.value" />
                            <input :value="invoice.grant_ko" @input="event => invoiceForm.grant_ko = event.target.value" />
                            <input :value="invoice.grant" @input="event => invoiceForm.grant = event.target.value" />
                            <input :value="invoice.donation" @input="event => invoiceForm.donation = event.target.value" />
                            <input :value="invoice.own_money" @input="event => invoiceForm.own_money = event.target.value" />
                            <input :value="invoice.carry_over" @input="event => invoiceForm.carry_over = event.target.value" />
                            <input :value="invoice.equipment" @input="event => invoiceForm.equipment = event.target.value" />
                            <input :value="invoice.material" @input="event => invoiceForm.material = event.target.value" />
                            <input :value="invoice.maintenance" @input="event => invoiceForm.maintenance = event.target.value" />
                            <input :value="invoice.service" @input="event => invoiceForm.service = event.target.value" />
                            <input :value="invoice.transport" @input="event => invoiceForm.transport = event.target.value" />
                            <input :value="invoice.delegation" @input="event => invoiceForm.delegation = event.target.value" />
                            <input :value="invoice.accommodation" @input="event => invoiceForm.accommodation = event.target.value" />
                            <input :value="invoice.salary" @input="event => invoiceForm.salary = event.target.value" />
                            <input :value="invoice.online" disabled/>

                            <button type="submit">Update</button>
                            <button type="button" @click="deleteInvoice(invoice.id)" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script>
import { router } from '@inertiajs/vue3';

export default {
    data() {
        return {
            form: {
                description: null,
                number: null,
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
                online: this.online,
            },
            invoiceForm: {},
        }
    },
    methods: {
        submit() {
            router.post('/invoice', this.form)
            this.$refs.createInvoiceForm.reset();
        },
        deleteInvoice(id) {
            router.delete(`/invoice/${id}`, {
                onBefore: () => confirm('Are you sure you want to delete this invoice?'),
            })
        },
        updateInvoice(id, invoice) {
            router.put(`/invoice/${id}`, {
                changedFields: this.invoiceForm,
                invoice: invoice,
                update: true
            })
        },
    },
}
</script>
