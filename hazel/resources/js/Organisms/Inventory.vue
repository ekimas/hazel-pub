<template>
    <div class="inventory-book">
    <div class="inventory-add">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="overflow: visible">

                <h2 class="inventory-h2">INWENTARZ</h2>
                <div class="inventory-form">
                    <form @submit.prevent="submit" ref="createInventoryForm">
                        <label class="inventory-h3" for="inventory-date">Data</label>
                        <VueDatePicker id="inventory-date" v-model="inventoryForm.date" :enable-time-picker="false"
                                       :multi-calendars="{ count: 3 }"
                                       :start-date="startDate"
                                       focus-start-date auto-apply></VueDatePicker>
                        <input class="input-inventory" placeholder="Nazwa" v-model="inventoryForm.name" />
                        <input class="input-inventory"  placeholder="Numer faktury" v-model="inventoryForm.doc_number" />
                        <input class="input-inventory" placeholder="Ilość" v-model="inventoryForm.quantity" />
                        <input class="input-inventory"  placeholder="Wartość" v-model="inventoryForm.value" />

                        <select class="input-inventory"  v-model="inventoryForm.financial_book">
                            <option disabled value="Książka">Please select one</option>
                            <option value="1">ks. finansowa</option>
                            <option value="0">ks. bankowa</option>
                        </select>
                        <input class="input-inventory" placeholder="Numer inwentarzowy" v-model="inventoryForm.record_number" />
                        <input class="input-inventory"  placeholder="Opis" v-model="inventoryForm.description" />
                        <button class="small-button" type="submit">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="inventory-table-box">
    <div class="inventory-table">
        <table class="inventory-table-items">
            <tr class="inventory-table-header">
                <th class="inventory-th">Data</th>
                <th class="inventory-th">Numer inwentarzowy</th>
                <th class="inventory-th">Nazwa</th>
                <th class="inventory-th">Numer dokumentu</th>
                <th class="inventory-th">Książka finansowa</th>
                <th class="inventory-th">Ilość</th>
                <th class="inventory-th">Cena jednostkowa</th>
                <th class="inventory-th">Wartość</th>
                <th class="inventory-th">Opis</th>
            </tr>
            <tr class="inventory-table-item" v-for="item in inventory">
                <td class="inventory-th">{{ formatDate(item.date) }}</td>
                <td class="inventory-th">{{ item.record_number }}</td>
                <td class="inventory-th">{{ item.name }}</td>
                <td class="inventory-th">{{ item.doc_number }}</td>
                <td class="inventory-th">{{ item.financial_book }}</td>
                <td class="inventory-th">{{ item.quantity }}</td>
                <td class="inventory-th">{{ item.value }}</td>
                <td class="inventory-th">{{ item.quantity * item.value }}</td>
                <td class="inventory-th">{{ item.description }}</td>
                <td class="inventory-th">
                    <button type="button" @click="deleteItem(item.id)" class="btn btn-danger">Delete</button>
                </td>
            </tr>
        </table>
    </div>
    </div>  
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
