<template>
    <div class="managements-book">
    <div class="inventory-book">
        <div class="user-form">
            <form @submit.prevent="submit">
                <input class="input-users" id="name" name="name" placeholder="Nazwa książki" v-model="bookName"/>
                <button class="small-button"  @click="submit">Dodaj książkę</button>
            </form>
        </div>
    <div class="inventory-table">
    <table class="inventory-table-items">
        <tr class="inventory-table-header">
            <th class="inventory-th">Id</th>
            <th class="inventory-th">Nazwa</th>
            <th class="inventory-th">Użytkownicy</th>
        </tr>
        <tr class="inventory-table-item" v-for="book in books">
            <td class="inventory-th">{{ book.id }}</td>
            <td class="inventory-th">{{ book.name }}</td>
            <td class="inventory-th">
                <Switch
                :checked="book.active"
                @update:checked="toggle(book.id)"
                label=""
                />
            </td>
            <td class="inventory-th">
                <button type="button" @click="deleteBook(book.id)" class="btn btn-danger">Delete</button>
            </td>
            <td class="inventory-th">
                <ul>
                    <li v-for="user in book.users">{{ user.name }}</li>
                </ul>
            </td>
        </tr>
    </table>
    </div>
    </div>
    </div>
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
