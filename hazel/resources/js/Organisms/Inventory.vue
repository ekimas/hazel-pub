<template>
    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="overflow: visible">

                <h2>INWENTARZ</h2>
                <div class="p-6 text-gray-900">
                    <form @submit.prevent="submit" ref="createInventoryForm">
                        <label for="inventory-date">Data</label>
                        <VueDatePicker id="inventory-date" v-model="inventoryForm.date" :enable-time-picker="false"
                                       :multi-calendars="{ count: 3 }"
                                       :start-date="startDate"
                                       focus-start-date auto-apply></VueDatePicker>
                        <label for="name">Nazwa</label>
                        <input id="name" v-model="inventoryForm.name" />
                        <label for="number">Numer faktury</label>
                        <input id="number" v-model="inventoryForm.doc_number" />
                        <label for="quantity">Ilość</label>
                        <input id="quantity" v-model="inventoryForm.quantity" />
                        <label for="value">Wartość</label>
                        <input id="value" v-model="inventoryForm.value" />
                        <label for="financial_book">Książka</label>
                        <select id="financial_book" v-model="inventoryForm.financial_book">
                            <option disabled value="">Please select one</option>
                            <option value="1">ks. finansowa</option>
                            <option value="0">ks. bankowa</option>
                        </select>
                        <label for="record_number">Numer inwentarzowy</label>
                        <input id="record_number" v-model="inventoryForm.record_number" />
                        <label for="description">Opis</label>
                        <input id="description" v-model="inventoryForm.description" />

                        <button type="submit">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div>
        <table>
            <tr>
                <th>Data</th>
                <th>Numer inwentarzowy</th>
                <th>Nazwa</th>
                <th>Numer dokumentu</th>
                <th>Książka finansowa</th>
                <th>Ilość</th>
                <th>Cena jednostkowa</th>
                <th>Wartość</th>
                <th>Opis</th>
            </tr>
            <tr v-for="item in inventory">
                <td>{{ formatDate(item.date) }}</td>
                <td>{{ item.record_number }}</td>
                <td>{{ item.name }}</td>
                <td>{{ item.doc_number }}</td>
                <td>{{ item.financial_book }}</td>
                <td>{{ item.quantity }}</td>
                <td>{{ item.value }}</td>
                <td>{{ item.quantity * item.value }}</td>
                <td>{{ item.description }}</td>
                <td>
                    <button type="button" @click="deleteItem(item.id)" class="btn btn-danger">Delete</button>
                </td>
            </tr>
        </table>
    </div>
</template>

<script>
import {router} from '@inertiajs/vue3';
import VueDatePicker from '@vuepic/vue-datepicker';
import dayjs from 'dayjs';

export default {
    name: "Inventory",
    props: {
        inventory: Array
    },
    components: {
        VueDatePicker
    },
    data() {
        return {
            inventoryForm: {
                date: null,
                name: null,
                doc_number: null,
                quantity: null,
                value: null,
                financial_book: null,
                record_number: null,
                description: null
            }
        }
    },
    setup() {
        const today = new Date();
        const prevMonth = new Date();
        prevMonth.setMonth(today.getMonth() - 1);

        return {
            startDate: prevMonth
        }
    },
    methods: {
        submit() {
            router.post('/inventory', this.inventoryForm)
            this.$refs.createInventoryForm.reset();
        },
        deleteItem(id) {
            router.delete(`/inventory/${id}`, {
                onBefore: () => confirm('Are you sure you want to delete this item?'),
                item: this.item,
            })
        },
        formatDate(dateString) {
            const date = dayjs(dateString);
            // Then specify how you want your dates to be formatted
            return date.format('DD-MM-YYYY');
        }
    },
}
</script>
