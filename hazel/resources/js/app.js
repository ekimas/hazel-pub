import './bootstrap';
import '../css/app.css';
import '../css/auth.css';

import { createApp, h } from 'vue';
import {createInertiaApp} from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy/dist/vue.m';
import {createRouter, createWebHistory} from "vue-router/dist/vue-router.cjs";

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const router = createRouter({
            history: createWebHistory(),
            routes: [
                {
                    path: '/',
                    name: 'home',
                    props: true,
                    redirect: {name: 'financeOutcome'},
                },
                {
                    // profileManagement
                    path: '/profile',
                    name: 'profileManagement',
                    component: () => import('./Pages/Profile/Edit.vue'),
                    props: true,
                },
                {
                    // usersManagement
                    path: '/users',
                    name: 'usersManagement',
                    component: () => import('./Molecules/UsersManagement.vue'),
                    props: true,
                },
                {
                    // booksManagement
                    path: '/books-dashboard',
                    name: 'bookManagement',
                    component: () => import('./Molecules/BookManagement.vue'),
                    props: true,
                },
                {
                    // inventory
                    path: '/inventory',
                    name: 'inventory',
                    component: () => import('./Organisms/Inventory.vue'),
                    props: true,
                },
                {
                    // reports
                    path: '/reports',
                    name: 'reports',
                    component: () => import('./Organisms/Reports.vue'),
                    props: true,
                },
                {
                    // main content element
                    path: '/book',
                    name: 'book',
                    component: () => import('./Organisms/MainContent.vue'),
                    props: true,
                    redirect: {name: 'financeOutcome'},
                    children: [
                        {
                            // finance book
                            path: '/fin',
                            name: 'financeBook',
                            component: () => import('./Organisms/FinanceBook.vue'),
                            props: true,
                            redirect: {name: 'financeOutcome'},
                            children: [
                                {
                                    // outcome finance book
                                    path: 'outcome',
                                    name: 'financeOutcome',
                                    component: () => import('./Molecules/OutcomeList.vue'),
                                    props: true,
                                },
                                {
                                    // income finance book
                                    path: 'income',
                                    name: 'financeIncome',
                                    component: () => import('./Molecules/IncomeList.vue'),
                                    props: true,
                                },
                            ],
                        },
                        {
                            // bank book
                            path: '/bank',
                            name: 'bankBook',
                            component: () => import('./Organisms/BankBook.vue'),
                            props: true,
                            redirect: {name: 'bankOutcome'},
                            children: [
                                {
                                    // outcome bank book
                                    path: 'outcome',
                                    name: 'bankOutcome',
                                    component: () => import('./Molecules/OutcomeList.vue'),
                                    props: true,
                                },
                                {
                                    // income bank book
                                    path: 'income',
                                    name: 'bankIncome',
                                    component: () => import('./Molecules/IncomeList.vue'),
                                    props: true,
                                },
                            ],
                        },
                    ],
                }
            ]
        })

        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue, Ziggy)
            .use(router)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
