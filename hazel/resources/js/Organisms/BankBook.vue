<template>
    <div style="width: 100%; display: flex; gap: 20px;">
        <router-link :to="{ name: 'bankOutcome' }">Wydatki</router-link>
        <button style="padding: 10px; border: 1px solid black;">+</button>
        <router-link :to="{ name: 'bankIncome' }">Wpływy</router-link>
        <button style="padding: 10px; border: 1px solid black;">+</button>
    </div>
            <div class="py-12" style="background-color: royalblue;">
                <div class="mx-auto sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                        <div style="display: none">
                            <income-form :online="true"/>
                        </div>

                        <div style="display: none">
                            <outcome-form :online="true"/>
                        </div>

                        <router-view :in-invoices="onlineBook.incomeInvoices" :out-invoices="onlineBook.outcomeInvoices" :finance="false"/>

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
    name: "BankBook",
    props: {
        onlineBook: Array
    },
    components: {
        IncomeForm,
        OutcomeForm,
        IncomeList,
        OutcomeList
    }
}
</script>
