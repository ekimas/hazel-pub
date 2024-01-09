<template>
    <div class="user-book">
    <div class="user-form">
        <form @submit.prevent="submit">
            <label class="user-h3" for="books">Wybierz książkę:</label>

            <select class="input-users" name="books" id="books" v-model="bookName">
                <option v-for="book in books" :value="book.id">{{ book.name }}</option>
            </select>
            <label class="user-h3" for="users">Wybierz użytkownika:</label>

            <select class="input-users" name="users" id="users" v-model="userName">
                <option v-for="user in users" :value="user.id">{{ user.name }}</option>
            </select>

            <button class="small-button" type="submit" @click="submit">Przypisz</button>
        </form>
    </div>
    <div class="user-table-box">
    <div class="inventory-table">
    <table class="inventory-table-items">
        <tr class="inventory-table-header">
            <th class="inventory-th">Id</th>
            <th class="inventory-th">Nazwa</th>
            <th class="inventory-th">Email</th>
            <th class="inventory-th">Aktywny</th>
        </tr>
        <tr class="inventory-table-item" v-for="user in users">
            <td class="inventory-th">{{ user.id }}</td>
            <td class="inventory-th">{{ user.name }}</td>
            <td class="inventory-th">{{ user.email }}</td>
            <td class="inventory-th">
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