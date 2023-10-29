<template>
    <div class="p-6 text-gray-900">
        <h2>Wydatki</h2>
        <table>
            <thead>
            <tr>
                <th>Opis</th>
                <th>Numer</th>
                <th>Wyposażenie</th>
                <th>Materiały</th>
                <th>Wyżywienie</th>
                <th>Usługi</th>
                <th>Transport</th>
                <th>Delegacje</th>
                <th>Zakwaterowanie</th>
                <th>Wynagrodzenie</th>
            </tr>
            </thead>
        </table>
        <form @submit.prevent="updateInvoice(invoice.id, invoice)" v-for="invoice in invoices.outcomeInvoices">
            <input :value="invoice.description" @input="event => invoiceForm.description = event.target.value" />
            <input :value="invoice.number" @input="event => invoiceForm.number = event.target.value" />
            <input :value="invoice.equipment" @input="event => invoiceForm.equipment = event.target.value" />
            <input :value="invoice.material" @input="event => invoiceForm.material = event.target.value" />
            <input :value="invoice.maintenance" @input="event => invoiceForm.maintenance = event.target.value" />
            <input :value="invoice.service" @input="event => invoiceForm.service = event.target.value" />
            <input :value="invoice.transport" @input="event => invoiceForm.transport = event.target.value" />
            <input :value="invoice.delegation" @input="event => invoiceForm.delegation = event.target.value" />
            <input :value="invoice.accommodation" @input="event => invoiceForm.accommodation = event.target.value" />
            <input :value="invoice.salary" @input="event => invoiceForm.salary = event.target.value" />
            <input class="hidden" :value="invoice.online" disabled/>

            <button type="submit">Update</button>
            <button type="button" @click="deleteInvoice(invoice.id)" class="btn btn-danger">Delete</button>
        </form>
    </div>
</template>

<script>
import {router} from "@inertiajs/vue3";

export default {
    name: 'IncomeFinanceList',
    props: ['invoices'],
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
