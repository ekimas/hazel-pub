<template>
    <Dropdown align="right" width="48">
        <template #trigger>
            <span class="inline-flex rounded-md">
                <button
                    type="button"
                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150"
                >

                    {{ booksToSelect[0].name }}

                    <svg
                        class="ml-2 -mr-0.5 h-4 w-4"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 20 20"
                        fill="currentColor"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd"
                        />
                    </svg>
                </button>
            </span>
        </template>

        <template #content v-for="(book, index) in booksToSelect">
            <DropdownLink v-if="index !== 0" :href="route('book.show', book.id)"> {{ book.name }} </DropdownLink>
        </template>
    </Dropdown>
</template>
<script>
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { computed } from "vue";
import { usePage } from "@inertiajs/vue3";

export default {
    name: 'BookSelect',
    props: ['booksToSelect'],
    components: {
        Dropdown,
        DropdownLink
    },
    setup() {
        const page = usePage()
        const booksToSelect = computed(() => page.props.booksToSelect)

        return {
            booksToSelect
        }
    }
}
</script>
