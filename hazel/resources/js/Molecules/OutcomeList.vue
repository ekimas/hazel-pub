<template>
    <div class="p-6 text-gray-900">
        <h2 class="inventory-h2">Wydatki</h2>
        <div class="income-book">
            <div class="inventory-table">
        <table class="inventory-table-items">
            <thead>
            <tr class="outcome-table-header">
                <th class="outcome-th-1">Opis</th>
                <th class="outcome-th-2">Numer</th>
                <th class="outcome-th-3">Wyposażenie</th>
                <th class="outcome-th-4">Materiały</th>
                <th class="outcome-th-5">Wyżywienie</th>
                <th class="outcome-th-6">Usługi</th>
                <th class="outcome-th-7">Transport</th>
                <th class="outcome-th-8">Delegacje</th>
                <th class="outcome-th-9">Zakwaterowanie</th>
                <th class="outcome-th-10">Wynagrodzenie</th>
            </tr>
            </thead>
        </table>
        </div>
        <div class="income-form">
        <form @submit.prevent="updateInvoice(invoice.id, invoice)" v-for="invoice in outInvoices">
            <input class="outcome-th-1" :value="invoice.description" @input="event => invoiceForm.description = event.target.value" />
            <input class="outcome-th-2" :value="invoice.number" @input="event => invoiceForm.number = event.target.value" />
            <input class="outcome-th-3" :value="invoice.equipment" @input="event => invoiceForm.equipment = event.target.value" />
            <input class="outcome-th-4" :value="invoice.material" @input="event => invoiceForm.material = event.target.value" />
            <input class="outcome-th-5" :value="invoice.maintenance" @input="event => invoiceForm.maintenance = event.target.value" />
            <input class="outcome-th-6" :value="invoice.service" @input="event => invoiceForm.service = event.target.value" />
            <input class="outcome-th-7" :value="invoice.transport" @input="event => invoiceForm.transport = event.target.value" />
            <input class="outcome-th-8" :value="invoice.delegation" @input="event => invoiceForm.delegation = event.target.value" />
            <input class="outcome-th-9" :value="invoice.accommodation" @input="event => invoiceForm.accommodation = event.target.value" />
            <input class="outcome-th-10" :value="invoice.salary" @input="event => invoiceForm.salary = event.target.value" />
            <input class="hidden" :value="invoice.online" disabled/>

            <button class="btn-update-row" type="submit">U</button>
            <button type="button" @click="deleteInvoice(invoice.id)" class="btn-danger-row">X</button>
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
