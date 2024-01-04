<template>
    <h2 class="inventory-h2">Wpływy</h2>
        <div class="inventory-form">
            <div class="p-6 text-gray-900">
                <form @submit.prevent="submit" ref="createInvoiceForm">
                    <input class="input-income" placeholder="Opis"  v-model="incomeForm.description" />
                    <input class="input-income" placeholder="Numer" v-model="incomeForm.number" />
                    <input class="input-income" placeholder="Składka programowa" v-model="incomeForm.due" />
                    <input class="input-income" placeholder="Koszt obsługi" v-model="incomeForm.service_percentage" />
                    <input class="input-income" placeholder="Wpłaty/wypłaty" v-model="incomeForm.atm" />
                    <input class="input-income" placeholder="Dotacja KO" v-model="incomeForm.grant_ko" />
                    <input class="input-income" placeholder="Dotacja" v-model="incomeForm.grant" />
                    <input class="input-income" placeholder="Darowizna" v-model="incomeForm.donation" />
                    <input class="input-income" placeholder="Środki własne" v-model="incomeForm.own_money" />
                    <input class="input-income" placeholder="Środki poobozowe" v-model="incomeForm.carry_over" />
                    <button class="small-button" type="submit">Submit</button>
                </form>
            </div>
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
