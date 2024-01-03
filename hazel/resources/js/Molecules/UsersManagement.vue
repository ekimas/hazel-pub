<template>
    <form @submit.prevent="submit">
        <label for="books">Wybierz książkę:</label>

        <select name="books" id="books" v-model="bookName">
            <option v-for="book in books" :value="book.id">{{ book.name }}</option>
        </select>
        <label for="users">Wybierz użytkownika:</label>

        <select name="users" id="users" v-model="userName">
            <option v-for="user in users" :value="user.id">{{ user.name }}</option>
        </select>

        <primary-button type="submit" @click="submit">Przypisz</primary-button>
    </form>

    <table>
        <tr>
            <th>Id</th>
            <th>Nazwa</th>
            <th>Email</th>
            <th>Aktywny</th>
        </tr>
        <tr v-for="user in users">
            <td>{{ user.id }}</td>
            <td>{{ user.name }}</td>
            <td>{{ user.email }}</td>
            <td>
                <Switch
                :checked="user.active"
                @update:checked="toggle(user.id)"
                label=""
                />
            </td>
            <td>
                <button type="button" @click="deleteUser(user.id)" class="btn btn-danger">Delete</button>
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
    name: "UsersManagement",
    components: {
        PrimaryButton,
        Switch
    },
    data() {
        return {
            users: [],
            books: [],
            userName: '',
            bookName: '',
        }
    },
    created() {
        axios.get('/users')
            .then(response => {
                this.users = response.data;
            })
            .catch(error => {
                console.log(error);
            });

        // get only active books
        axios.get('/books/true')
            .then(response => {
                this.books = response.data;
            })
            .catch(error => {
                console.log(error);
            });
    },
    methods: {
        submit() {
            router.post('/user/book', {userId: this.userName, bookId: this.bookName})
        },
        deleteUser(id) {
            router.delete(`/users/${id}`, {
                onBefore: () => confirm('Are you sure you want to delete this user?')
            })
        },
        async toggle(id) {
            axios.get('/users/' + id + '/activate')
                .catch(error => {
                    console.log(error);
                });
        },
    },
}
</script>
