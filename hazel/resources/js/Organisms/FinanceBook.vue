<template>
    <div style="margin-left:1rem; width: 1100px; display: flex; gap: 20px;">
        <router-link :to="{ name: 'financeOutcome' }">Wydatki</router-link>
        <button style="padding: 10px; border: 1px solid black;" @click="showForm = 'outcome-form'">+</button>
        <router-link :to="{ name: 'financeIncome' }">Wpływy</router-link>
        <button style="padding: 10px; border: 1px solid black;" @click="showForm = 'income-form'">+</button>
    </div>

            <div class="inventory-book">
                <div class="mx-auto sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="income-form-box" v-if="showForm === 'income-form'">
                            <income-form :online="false"/>
                        </div>

                        <div class="outcome-form" v-if="showForm === 'outcome-form'">
                            <outcome-form :online="false"/>
                        </div>

                        <router-view :in-invoices="offlineBook.incomeInvoices" :out-invoices="offlineBook.outcomeInvoices" :finance="true"/>

                    </div>
                </div>
            </div>
</template>
<script>
import IncomeForm from '@/Molecules/IncomeForm.vue';
import OutcomeForm from '@/Molecules/OutcomeForm.vue';
import IncomeList from '@/Molecules/IncomeList.vue';
import OutcomeList from '@/Molecules/OutcomeList.vue';

export default {
    name: "FinanceBook",
    props: {
        offlineBook: Array
    },
    components: {
        IncomeForm,
        OutcomeForm,
        IncomeList,
        OutcomeList
    },
    data() {
        return {
            showForm: ''
        }
    }
}
</script>
