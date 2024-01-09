<template>
    <select @change="onChange($event)">
        <option v-for="book in $page.props.booksToSelect" :key="book.id" :value="book.id">
            {{ book.name }}
        </option>
    </select>
</template>
<script>
import { computed } from "vue";
import {router, usePage} from "@inertiajs/vue3";

export default {
    name: 'BookSelect',
    props: ['booksToSelect'],
    setup() {
        const page = usePage()
        const booksToSelect = computed(() => page.props.booksToSelect)

        return {
            booksToSelect
        }
    },
    methods:{
        onChange(event) {
            router.get(route('book.show', event.target.value));
        }
    }
}
</script>
