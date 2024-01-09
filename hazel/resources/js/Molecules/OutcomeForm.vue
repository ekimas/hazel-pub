<template>
    <h2 class="inventory-h2">Wydatki</h2>
        <div class="inventory-form">
        <form @submit.prevent="submit" ref="createInvoiceForm">
            <input class="input-income" placeholder="Opis" v-model="outcomeForm.description" />
            <input class="input-income" placeholder="Numer" v-model="outcomeForm.number" />
            <input class="input-income" placeholder="Wyposażenie" v-model="outcomeForm.equipment" />
            <input class="input-income" placeholder="Materiały" v-model="outcomeForm.material" />
            <input class="input-income" placeholder="Wyżywienie" v-model="outcomeForm.maintenance" />
            <input class="input-income" placeholder="Usługi" v-model="outcomeForm.service" />
            <input class="input-income" placeholder="Transport" v-model="outcomeForm.transport" />
            <input class="input-income" placeholder="Delegacje" v-model="outcomeForm.delegation" />
            <input class="input-income" placeholder="Zakwaterowanie" v-model="outcomeForm.accommodation" />
            <input class="input-income" placeholder="Wynagrodzenie" v-model="outcomeForm.salary" />
            <button class="small-button-income" type="submit">Submit</button>
        </form>
        </div>
</template>

<script>
import { router } from '@inertiajs/vue3';

export default {
    name: 'OutcomeForm',
    props: ['online'],
    data() {
        return {
            outcomeForm: {
                description: null,
                number: null,
                equipment: null,
                material: null,
                maintenance: null,
                service: null,
                transport: null,
                delegation: null,
                accommodation: null,
                salary: null,
                /*
                @TODO: dodać online, żeby był brany z parenta
                 */
                online: this.online,
                income: false,
            }
        }
    },
    methods: {
        submit() {
            router.post('/invoice', this.outcomeForm)
            this.$refs.createInvoiceForm.reset();
        }
    },
}
</script>
