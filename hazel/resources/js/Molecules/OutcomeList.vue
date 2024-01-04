<template>
    <div class="p-6 text-gray-900">
        <h2 class="inventory-h2">Wydatki</h2>
        <div class="income-book">
            <div class="inventory-table">
        <table class="inventory-table-items">
            <thead>
            <tr class="inventory-table-header">
                <th class="income-th">Opis</th>
                <th class="income-th">Numer</th>
                <th class="income-th">Wyposażenie</th>
                <th class="income-th">Materiały</th>
                <th class="income-th">Wyżywienie</th>
                <th class="income-th">Usługi</th>
                <th class="income-th">Transport</th>
                <th class="income-th">Delegacje</th>
                <th class="income-th">Zakwaterowanie</th>
                <th class="income-th">Wynagrodzenie</th>
            </tr>
            </thead>
        </table>
        </div>
        <div class="inventory-form">
        <form @submit.prevent="updateInvoice(invoice.id, invoice)" v-for="invoice in outInvoices">
            <input class="income-th" :value="invoice.description" @input="event => invoiceForm.description = event.target.value" />
            <input class="income-th" :value="invoice.number" @input="event => invoiceForm.number = event.target.value" />
            <input class="income-th" :value="invoice.equipment" @input="event => invoiceForm.equipment = event.target.value" />
            <input class="income-th" :value="invoice.material" @input="event => invoiceForm.material = event.target.value" />
            <input class="income-th" :value="invoice.maintenance" @input="event => invoiceForm.maintenance = event.target.value" />
            <input class="income-th" :value="invoice.service" @input="event => invoiceForm.service = event.target.value" />
            <input class="income-th" :value="invoice.transport" @input="event => invoiceForm.transport = event.target.value" />
            <input class="income-th" :value="invoice.delegation" @input="event => invoiceForm.delegation = event.target.value" />
            <input class="income-th" :value="invoice.accommodation" @input="event => invoiceForm.accommodation = event.target.value" />
            <input class="income-th" :value="invoice.salary" @input="event => invoiceForm.salary = event.target.value" />
            <input class="hidden" :value="invoice.online" disabled/>

            <button type="submit">Update</button>
            <button type="button" @click="deleteInvoice(invoice.id)" class="btn btn-danger">Delete</button>
        </form>
        </div>
        </div>
    </div>
</template>

<script>
import {router} from "@inertiajs/vue3";

export default {
    name: 'OutcomeList',
    props: ['outInvoices'],
    data() {
        return {
            invoiceForm: {},
        }
    },
    methods: {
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
