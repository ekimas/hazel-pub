<template>
    <Head title="Dashboard">
        <title>Dashboard</title>
    </Head>

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                    <income-form :online="false"/>

                    <outcome-form :online="false"/>

                    <income-list :invoices="invoices"/>

                    <outcome-list :invoices="invoices"/>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script>
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Templates/AuthenticatedLayout.vue';
import IncomeForm from '@/Organisms/IncomeFinanceForm.vue';
import OutcomeForm from '@/Organisms/OutcomeFinanceForm.vue';
import IncomeList from '@/Organisms/IncomeFinanceList.vue';
import OutcomeList from '@/Organisms/OutcomeFinanceList.vue';
import { Head } from '@inertiajs/vue3';

export default {
    name: "Finance",
    props: {
        invoices: Array,
        online: Boolean
    },
    components: {
        AuthenticatedLayout,
        IncomeForm,
        OutcomeForm,
        IncomeList,
        OutcomeList,
        Head
    }
}
</script>
