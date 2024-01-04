<template>
    <div class="p-6 text-gray-900">
        <h2 class="inventory-h2">Wpływy</h2>
            <div class="income-book">
            <div class="inventory-table">
            <table class="inventory-table-items">
                <thead>
                <tr class="inventory-table-header">
                    <th class="income-th">Opis</th>
                    <th class="income-th">Numer</th>
                    <th class="income-th">Składka programowa</th>
                    <th class="income-th">Koszt obsługi</th>
                    <th class="income-th">Wpłaty/wypłaty</th>
                    <th class="income-th">Dotacja KO</th>
                    <th class="income-th">Dotacja</th>
                    <th class="income-th">Darowizna</th>
                    <th class="income-th">Środki własne</th>
                    <th class="income-th">Środki poobozowe</th>
                </tr>
                </thead>
            </table>
            </div>
            <div class="inventory-form">
                <form @submit.prevent="updateInvoice(invoice.id, invoice)" v-for="invoice in inInvoices">
                    <input class="income-th" :value="invoice.description" @input="event => invoiceForm.description = event.target.value" />
                    <input class="income-th" :value="invoice.number" @input="event => invoiceForm.number = event.target.value" />
                    <input class="income-th" :value="invoice.due" @input="event => invoiceForm.due = event.target.value" />
                    <input class="income-th" :value="invoice.service_percentage" @input="event => invoiceForm.service_percentage = event.target.value" />
                    <input class="income-th" :value="invoice.atm" @input="event => invoiceForm.atm = event.target.value" />
                    <input class="income-th" :value="invoice.grant_ko" @input="event => invoiceForm.grant_ko = event.target.value" />
                    <input class="income-th" :value="invoice.grant" @input="event => invoiceForm.grant = event.target.value" />
                    <input class="income-th" :value="invoice.donation" @input="event => invoiceForm.donation = event.target.value" />
                    <input class="income-th" :value="invoice.own_money" @input="event => invoiceForm.own_money = event.target.value" />
                    <input class="income-th" :value="invoice.carry_over" @input="event => invoiceForm.carry_over = event.target.value" />
                    <input class="hidden" :value="invoice.online" disabled />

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
    name: 'IncomeList',
    props: ['inInvoices', 'finance'],
    data() {
        return {
            invoiceForm: {},
            finance: this.finance,
        }
    },
    methods: {
        deleteInvoice(id) {
            router.delete(`/invoice/${id}`, {
                onBefore: () => confirm('Are you sure you want to delete this invoice?'),
                finance: this.finance,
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
