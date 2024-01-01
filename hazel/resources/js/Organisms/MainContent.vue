<template>
    <router-view :offline-book="offlineBook" :online-book="onlineBook" :inventory="inventory"/>
</template>

<script>
export default {
    name: "MainContent",
    props: {
        offlineBook: Array,
        onlineBook: Array,
        inventory: Array
    }
}
</script>
