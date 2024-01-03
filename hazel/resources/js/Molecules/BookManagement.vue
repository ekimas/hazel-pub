<template>
    <form @submit.prevent="submit">
        <label for="name">Nazwa książki</label>
        <input id="name" name="name" v-model="bookName"/>

        <primary-button type="submit" @click="submit">Dodaj książkę</primary-button>
    </form>

    <table>
        <tr>
            <th>Id</th>
            <th>Nazwa</th>
            <th>Użytkownicy</th>
        </tr>
        <tr v-for="book in books">
            <td>{{ book.id }}</td>
            <td>{{ book.name }}</td>
            <td>
                <Switch
                :checked="book.active"
                @update:checked="toggle(book.id)"
                label=""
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
</template>

<script>
import {router} from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Switch from "@/Atoms/Switch.vue";
import axios from "axios";

export default {
    name: "BookManagement",
    components: {
        PrimaryButton,
        Switch
    },
    data() {
        return {
            books: [],
            bookName: '',
        }
    },
    created() {
        this.getBooks();
    },
    methods: {
        getBooks() {
            axios.get('/books')
                .then(response => {
                    this.books = response.data;
                    this.bookName = '';
                })
                .catch(error => {
                    console.log(error);
                });
        },
        submit() {
            router.post('/book',
                {name: this.bookName},
                {
                    onSuccess: () => {
                        this.getBooks()
                    }
                })
        },
        deleteBook(id) {
            router.delete(`/book/${id}`, {
                onBefore: () => confirm('Are you sure you want to delete this book?'),
                onSuccess: () => {
                    this.getBooks()
                }
            })
        },
        async toggle(id) {
            axios.get('/book/' + id + '/activate')
                .catch(error => {
                    console.log(error);
                });
        },
    },
}
</script>
