<template>
    <Head title="Dashboard">
        <title>Dashboard</title>
    </Head>

    <AuthenticatedLayout>
        <form @submit.prevent="submit">
            <label for="name">Nazwa książki</label>
            <input id="name" name="name" v-model="bookName"/>

            <primary-button type="submit" @click="submit">Dodaj książkę</primary-button>
        </form>

        <table>
            <tr>
                <th>Id</th>
                <th>Nazwa</th>
                <th>Aktywna</th>
                <th>Użytkownicy</th>
            </tr>
            <tr v-for="book in books">
                <td>{{ book.id }}</td>
                <td>{{ book.name }}</td>
                <td>{{ book.active }}</td>
                <td>
                    <Switch
                    :checked="book.active"
                    @update:checked="toggle"
                    label="Receive newsletter"
                    />
                </td>
                <td>
                    <button type="button" @click="deleteBook(book.id)" class="btn btn-danger">Delete</button>
                </td>
                <td>
                    <ul>
                        <li v-for="user in book.users">{{ user.name }}</li>
                    </ul>
                </td>
            </tr>
        </table>
    </AuthenticatedLayout>
</template>

<script>
import AuthenticatedLayout from '@/Templates/AuthenticatedLayout.vue';
import {Head, router} from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Switch from "@/Atoms/Switch.vue";

export default {
    name: "BookManagement",
    props: ['books'],
    components: {
        AuthenticatedLayout,
        Head,
        PrimaryButton,
        Switch
    },
    data() {
        return {
            bookName: '',
        }
    },
    methods: {
        submit() {
            router.post('/book', {name: this.bookName})
        },
        deleteBook(id) {
            router.delete(`/book/${id}`, {
                onBefore: () => confirm('Are you sure you want to delete this book?')
            })
        },
        toggle() {
            console.log('toggle')
        }
    },
}
</script>
