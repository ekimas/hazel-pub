<template>
    <h2>wpływy</h2>
    <div class="p-6 text-gray-900">
        <form @submit.prevent="submit" ref="createInvoiceForm">
            <label for="description">Opis</label>
            <input id="description" v-model="incomeForm.description" />
            <label for="number">Numer</label>
            <input id="number" v-model="incomeForm.number" />
            <label for="due">Składka programowa</label>
            <input id="due" v-model="incomeForm.due" />
            <label for="service_percentage">Koszt obsługi</label>
            <input id="service_percentage" v-model="incomeForm.service_percentage" />
            <label for="atm">Wpłaty/wypłaty</label>
            <input id="atm" v-model="incomeForm.atm" />
            <label for="grant_ko">Dotacja KO</label>
            <input id="grant_ko" v-model="incomeForm.grant_ko" />
            <label for="grant">Dotacja</label>
            <input id="grant" v-model="incomeForm.grant" />
            <label for="donation">Darowizna</label>
            <input id="donation" v-model="incomeForm.donation" />
            <label for="own_money">Środki własne</label>
            <input id="own_money" v-model="incomeForm.own_money" />
            <label for="carry_over">Środki poobozowe</label>
            <input id="carry_over" v-model="incomeForm.carry_over" />

            <button type="submit">Submit</button>
        </form>
    </div>
</template>

<script>
import { router } from '@inertiajs/vue3';

export default {
    name: 'IncomeForm',
    props: ['online'],
    data() {
        return {
            incomeForm: {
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
                /*
                @TODO: dodać online, żeby był brany z parenta
                 */
                online: this.online,
                income: true,
            }
        }
    },
    methods: {
        submit() {
            router.post('/invoice', this.incomeForm)
            this.$refs.createInvoiceForm.reset();
        }
    },
}
</script>
