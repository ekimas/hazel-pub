<template>
    <h2>wydatki</h2>
    <div class="p-6 text-gray-900">
        <form @submit.prevent="submit" ref="createInvoiceForm">
            <label for="expense_description">Opis</label>
            <input id="expense_description" v-model="outcomeForm.description" />
            <label for="expense_number">Numer</label>
            <input id="expense_number" v-model="outcomeForm.number" />
            <label for="equipment">Wyposażenie</label>
            <input id="equipment" v-model="outcomeForm.equipment" />
            <label for="material">Materiały</label>
            <input id="material" v-model="outcomeForm.material" />
            <label for="maintenance">Wyżywienie</label>
            <input id="maintenance" v-model="outcomeForm.maintenance" />
            <label for="service">Usługi</label>
            <input id="service" v-model="outcomeForm.service" />
            <label for="transport">Transport</label>
            <input id="transport" v-model="outcomeForm.transport" />
            <label for="delegation">Delegacje</label>
            <input id="delegation" v-model="outcomeForm.delegation" />
            <label for="accommodation">Zakwaterowanie</label>
            <input id="accommodation" v-model="outcomeForm.accommodation" />
            <label for="salary">Wynagrodzenie</label>
            <input id="salary" v-model="outcomeForm.salary" />

            <button type="submit">Submit</button>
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
