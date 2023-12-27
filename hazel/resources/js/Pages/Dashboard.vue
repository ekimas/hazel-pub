<template>
    <Head title="Dashboard">
        <title>Dashboard</title>
    </Head>

    <AuthenticatedLayout>
        <main-content :offline-book="offlineBook" :online-book="onlineBook" :inventory="inventory"/>
    </AuthenticatedLayout>
</template>

<script>
import AuthenticatedLayout from '@/Templates/AuthenticatedLayout.vue';
import MainContent from '@/Organisms/MainContent.vue';
import { Head } from '@inertiajs/vue3';

export default {
    name: "Dashboard",
    props: {
        offlineBook: Array,
        onlineBook: Array,
        inventory: Array
    },
    components: {
        AuthenticatedLayout,
        MainContent,
        Head
    }
}
</script>
