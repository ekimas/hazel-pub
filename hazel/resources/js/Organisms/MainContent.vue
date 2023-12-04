<template>
    <router-view :offline-book="offlineBook" :online-book="onlineBook"/>
</template>

<script>
export default {
    name: "MainContent",
    props: {
        offlineBook: Array,
        onlineBook: Array
    }
}
</script>
