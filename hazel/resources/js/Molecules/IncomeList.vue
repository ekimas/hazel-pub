<template>
    <div class="p-6 text-gray-900">
        <div>
            <h2>Wpływy</h2>
            <table>
                <thead>
                <tr>
                    <th>Opis</th>
                    <th>Numer</th>
                    <th>Składka programowa</th>
                    <th>Koszt obsługi</th>
                    <th>Wpłaty/wypłaty</th>
                    <th>Dotacja KO</th>
                    <th>Dotacja</th>
                    <th>Darowizna</th>
                    <th>Środki własne</th>
                    <th>Środki poobozowe</th>
                </tr>
                </thead>
            </table>
            <form @submit.prevent="updateInvoice(invoice.id, invoice)" v-for="invoice in inInvoices">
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
                <input class="hidden" :value="invoice.online" disabled />

                <button type="submit">Update</button>
                <button type="button" @click="deleteInvoice(invoice.id)" class="btn btn-danger">Delete</button>
            </form>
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
