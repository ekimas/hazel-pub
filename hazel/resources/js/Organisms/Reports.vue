<template>
    Raporty
    <div class="flex gap-4 flex-col">
        <div class="inventory-form">
            <form>
                <label for="years">Rok</label>
                <select id="years" v-model="settings.year">
                    <option :value="2023">2023</option>
                    <option>{{ actualYear }}</option>
                </select>

                <button type="submit" @click.prevent="generate(0)">Generuj Książka finansowa</button>
                <button type="submit" @click.prevent="generate(1)">Generuj Książka bankowa</button>
    <!--            <button type="submit">Generuj Książka inwetarzowa</button>-->
            </form>
        </div>
    </div>
</template>
<script>
import axios from "axios";
import FileSaver from "file-saver";

export default {
    name: "Reports",
    data() {
        let actualYear = new Date().getFullYear();
        return {
            years: [],
            actualYear,
            settings: {
                year: '',
                checked: [],
            },
        }
    },
    methods: {
        async generate(book) {
            const endpoint = new URL(window.location.origin + '/book/generate');

            endpoint.searchParams.append('year', this.settings.year);
            endpoint.searchParams.append('checked', book);

            let axiosConfig = {
                method:'get',
                maxBodyLength: Infinity,
                headers: {
                    "Content-Type": "application/pdf"
                }, params: {
                    "responseType": "blob",
                    "encode": "null"
                }
            };

            // axios.get('/book/generate').then(response => {
            //     // response.data is an empty object
            //     console.log(response);
            // });

            axios.get(endpoint.href, {
                responseType: 'arraybuffer',
                headers: {
                    'Accept': 'application/pdf'
                }
            }).then(response => {
                // response.data is an empty object
                const blob = new Blob([response.data], {
                    type: 'application/pdf',
                });

                const header = response.headers.get('Content-Disposition');
                const parts = header.split(';');
                let filename = parts[1].split('=')[1];

                filename = filename.replaceAll('\"', '');

                FileSaver.saveAs(blob, filename);
            });
        },
    }
}
</script>
