<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import AppHeader from '@/Organisms/AppHeader.vue';
import { Link } from '@inertiajs/vue3';
import FirstBookLogo from '@/Components/FirstBookIcon.vue';
import SecondBookLogo from '@/Components/SecondBookIcon.vue';

const showingNavigationDropdown = ref(false);
</script>

<template>
    <div class="authenticated-layout-box">
        <nav class="nav-box">
            <!-- Primary Navigation Menu -->
            <div class="nav-box-content">
                <div class="flex justify-between w-full">
                    <div class="nav-box-content-flex w-full">
                        <!-- Logo -->
                        <div class="p-[20px] mb-[100px] w-full flex items-center justify-center">
                            <Link :href="route('book.show')" class="w-[60px] h-[60px] flex bg-white rounded items-center justify-center">
                                <ApplicationLogo
                                    class="block w-[50px] h-[50px]"
                                />
                            </Link>
                        </div>

                        <!-- Navigation Links -->
                        <router-link to="/fin" class="w-full">
                            <div class="nav-box-content-link !gap-10 !pl-11">
                                <svg class="fill-white nav-box-content-link-icon !w-39" width="800px" height="800px" viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg">
                                    <title>alt-book</title>
                                    <path d="M0 26.016q0 0.832 0.576 1.408t1.44 0.576q1.92 0.096 3.808 0.288t4.352 0.736 3.904 1.28q0.096 0.736 0.64 1.216t1.28 0.48 1.28-0.48 0.672-1.216q1.44-0.736 3.872-1.28t4.352-0.736 3.84-0.288q0.8 0 1.408-0.576t0.576-1.408v-24q0-0.832-0.576-1.408t-1.408-0.608q-0.032 0-0.096 0.032t-0.128 0q-9.504 0.256-12.672 2.528-1.024 0.768-1.12 1.44l-0.096-0.32q-0.576-1.28-3.168-2.176-3.648-1.28-10.528-1.472-0.064 0-0.128 0t-0.064-0.032q-0.832 0-1.44 0.608t-0.576 1.408v24zM4 24.128v-19.936q6.88 0.512 10.016 2.080v19.744q-3.104-1.536-10.016-1.888zM6.016 20q0.096 0 0.32 0.032t0.832 0.032 1.216 0.096 1.248 0.224 1.184 0.352 0.832 0.544 0.352 0.736v-4q0-0.096-0.032-0.224t-0.352-0.48-0.896-0.608-1.792-0.48-2.912-0.224v4zM6.016 12q0.096 0 0.32 0.032t0.832 0.032 1.216 0.096 1.248 0.224 1.184 0.352 0.832 0.544 0.352 0.736v-4q0-0.096-0.032-0.224t-0.352-0.48-0.896-0.608-1.792-0.48-2.912-0.224v4zM18.016 26.016v-19.744q3.104-1.568 9.984-2.080v19.936q-6.912 0.352-9.984 1.888zM20 22.016q0-0.576 0.608-0.992t1.504-0.576 1.76-0.288 1.504-0.128l0.64-0.032v-4q-1.696 0-2.944 0.224t-1.792 0.48-0.864 0.608-0.384 0.512l-0.032 0.192v4zM20 14.016q0-0.576 0.608-0.992t1.504-0.576 1.76-0.288 1.504-0.128l0.64-0.032v-4q-1.696 0-2.944 0.224t-1.792 0.48-0.864 0.608-0.384 0.512l-0.032 0.192v4z"></path>
                                </svg>
                                <span>Książka Finansowa</span>
                            </div>
                        </router-link>
                        <router-link to="/bank" class="w-full">
                            <div class="nav-box-content-link">
                                <svg class="fill-white nav-box-content-link-icon" width="800px" height="800px" viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg">
                                    <title>alt-window</title>
                                    <path d="M0 26.016q0 2.496 1.76 4.224t4.256 1.76h20q2.464 0 4.224-1.76t1.76-4.224v-20q0-2.496-1.76-4.256t-4.224-1.76h-20q-2.496 0-4.256 1.76t-1.76 4.256v20zM4 26.016v-18.016h24v18.016q0 0.832-0.576 1.408t-1.408 0.576h-20q-0.832 0-1.44-0.576t-0.576-1.408zM4 4q0-0.832 0.576-1.408t1.44-0.576 1.408 0.576 0.576 1.408-0.576 1.44-1.408 0.576-1.44-0.576-0.576-1.44z"></path>
                                </svg>
                                <span>Książka Bankowa</span>
                            </div>
                        </router-link>
                        <router-link to="/inventory" class="w-full">
                            <div class="nav-box-content-link">
                                <svg class="fill-white nav-box-content-link-icon !w-32" width="800px" height="800px" viewBox="0 0 16 16"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M14.25 10.71 11.57 8l2.26-2.26a2.49 2.49 0 0 0 0-3.53 2.5 2.5 0 0 0-3.53 0l-.89.88L8 4.5 5.28 1.75a1.26 1.26 0 0 0-1.76 0L1.75 3.52a1.25 1.25 0 0 0 0 1.77L4.5 8l-.22.22-.89.88-1.75 3.66a1.25 1.25 0 0 0 1.67 1.67l3.62-1.75.49-.49.39-.39.19-.23 2.68 2.68a1.26 1.26 0 0 0 1.76 0l1.77-1.77a1.25 1.25 0 0 0 .04-1.77zm-2.19-8a1.27 1.27 0 0 1 .89.36 1.25 1.25 0 0 1 0 1.77l-1.77-1.72a1.27 1.27 0 0 1 .88-.36zM2.63 4.4 4.4 2.64l.82.82-.87.88.88.88.88-.88 1 1-1.73 1.81zm.13 8.91 1.57-3.23L6 11.74zm4.17-2.4L5.16 9.14 10.3 4l1.76 1.76zm4.67 2.45-2.68-2.67 1.77-1.77.93.93-.88.88.88.89.89-.89.86.87z"/>
                                </svg>
                                <span>Książka Inwentarzowa</span>
                            </div>
                        </router-link>
                        <router-link to="/reports" class="w-full">
                            <div class="nav-box-content-link">
                                <svg class="fill-white nav-box-content-link-icon" width="800px" height="800px" viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg">
                                    <title>left-horizontal</title>
                                    <path d="M0 26.016v-20q0-2.496 1.76-4.256t4.256-1.76h20q2.464 0 4.224 1.76t1.76 4.256v20q0 2.496-1.76 4.224t-4.224 1.76h-20q-2.496 0-4.256-1.76t-1.76-4.224zM4 26.016q0 0.832 0.576 1.408t1.44 0.576h20q0.8 0 1.408-0.576t0.576-1.408v-20q0-0.832-0.576-1.408t-1.408-0.608h-20q-0.832 0-1.44 0.608t-0.576 1.408v20zM8 22.016v-2.016q0-0.832 0.576-1.408t1.44-0.576h12q0.8 0 1.408 0.576t0.576 1.408v2.016q0 0.832-0.576 1.408t-1.408 0.576h-12q-0.832 0-1.44-0.576t-0.576-1.408zM8 12v-1.984q0-0.832 0.576-1.408t1.44-0.608h4q0.8 0 1.408 0.608t0.576 1.408v1.984q0 0.832-0.576 1.44t-1.408 0.576h-4q-0.832 0-1.44-0.576t-0.576-1.44zM10.016 22.016h12v-2.016h-12v2.016zM10.016 12h4v-1.984h-4v1.984z"></path>
                                </svg>
                                <span>Raporty</span>
                            </div>
                        </router-link>
                        <router-link :to="{ name: 'bookManagement' }" v-if="$page.props.auth.user.is_admin" class="w-full">
                            <div class="nav-box-content-link" >
                                <svg class="fill-white nav-box-content-link-icon" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" version="1.1">
                                    <title>square-pencil</title>
                                    <path d="M0 26.016v-20q0-2.496 1.76-4.256t4.256-1.76h12.32l-4 4h-8.32q-0.832 0-1.44 0.608t-0.576 1.408v20q0 0.832 0.576 1.408t1.44 0.576h20q0.8 0 1.408-0.576t0.576-1.408v-8.352l4-4v12.352q0 2.496-1.76 4.224t-4.224 1.76h-20q-2.496 0-4.256-1.76t-1.76-4.224zM6.016 26.016l4-12 13.984-14.016 8 8-13.984 14.016zM10.016 22.016l5.984-2.016-4-4zM14.016 14.016l4 4 5.984-6.016-4-4z"/>
                                </svg>
                                <span>Zarządzaj książkami</span>
                            </div>
                        </router-link>
                        <router-link :to="{ name: 'usersManagement' }" v-if="$page.props.auth.user.is_admin" class="w-full">
                            <div class="nav-box-content-link">
                                <svg class="fill-white nav-box-content-link-icon" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" version="1.1">
                                    <title>contacts</title>
                                    <path d="M2.016 28v2.016q0 0.832 0.576 1.408t1.408 0.576v-4h-1.984zM2.016 25.024q0 0.384 0.288 0.704t0.704 0.288h1.984q0.416 0 0.704-0.288t0.32-0.704-0.32-0.704-0.704-0.32h-1.984q-0.416 0-0.704 0.32t-0.288 0.704zM2.016 22.016h1.984v-12h-1.984v12zM2.016 7.008q0 0.416 0.288 0.704t0.704 0.288h1.984q0.416 0 0.704-0.288t0.32-0.704-0.32-0.704-0.704-0.288h-1.984q-0.416 0-0.704 0.288t-0.288 0.704zM2.016 4h1.984v-4q-0.832 0-1.408 0.608t-0.576 1.408v1.984zM6.016 28v2.016q0 0.832 0.576 1.408t1.408 0.576h20q0.832 0 1.408-0.576t0.608-1.408v-28q0-0.832-0.608-1.408t-1.408-0.608h-20q-0.832 0-1.408 0.608t-0.576 1.408v1.984q0.8 0 1.408 0.608t0.576 1.408v1.984q0 0.832-0.576 1.44t-1.408 0.576v12q0.8 0 1.408 0.576t0.576 1.408v2.016q0 0.832-0.576 1.408t-1.408 0.576zM12 21.024q0.224-1.344 1.056-2.464t2.048-1.792q-1.088-1.152-1.088-2.752v-2.016q0-1.632 1.152-2.816t2.848-1.184 2.816 1.184 1.184 2.816v2.016q0 1.6-1.12 2.752 1.184 0.672 2.048 1.792t1.056 2.464q0 1.248-0.864 2.112t-2.144 0.864h-5.984q-1.248 0-2.144-0.864t-0.864-2.112z"/>
                                </svg>
                                <span>Użytkownicy</span>
                            </div>
                        </router-link>
                    </div>

                    <!-- Hamburger -->
                    <div class="-mr-2 flex items-center sm:hidden">
                        <button
                            @click="showingNavigationDropdown = !showingNavigationDropdown"
                            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out"
                        >
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path
                                    :class="{
                                        hidden: showingNavigationDropdown,
                                        'inline-flex': !showingNavigationDropdown,
                                    }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                                <path
                                    :class="{
                                        hidden: !showingNavigationDropdown,
                                        'inline-flex': showingNavigationDropdown,
                                    }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Responsive Navigation Menu -->
            <div
                :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }"
                class="sm:hidden"
            >
                <div class="pt-2 pb-3 space-y-1">
<!--                        <ResponsiveNavLink :href="route('finances')" :active="route().current('finances')">-->
<!--                            finances-->
<!--                        </ResponsiveNavLink>-->
                </div>

                <!-- Responsive Settings Options -->
                <div class="pt-4 pb-1 border-t border-gray-200">
                    <div class="px-4">
                        <div class="font-medium text-base text-gray-800">
                            {{ $page.props.auth.user.name }}
                        </div>
                        <div class="font-medium text-sm text-gray-500">{{ $page.props.auth.user.email }}</div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <router-link :to="{ name: 'profileManagement' }" >Profile</router-link>
                        <ResponsiveNavLink :href="route('logout')" method="post" as="button">
                            Log Out
                        </ResponsiveNavLink>
                    </div>
                </div>
            </div>
        </nav>

        <div class="w-full">
            <!-- Page Heading -->
            <app-header />

            <!-- Page Content -->
            <main>
                <slot />
            </main>
        </div>
    </div>
</template>
<style>
.nav-box-content-link-area {
    display: flex;
    flex-direction: row;
    margin-top: 20px;
    align-content: center;
    align-items: center;
    width: 100%;
}

.nav-box-content-link-icon {
    width: 30px;
    height: 30px;
}

.nav-box {
    background-color: #538F87;
    width: 240px;
    min-width: 240px;
}

.nav-box-content {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.nav-box-content-flex {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.authenticated-layout-box {
    display: flex;
    height: 100%;
}

.nav-box-content-link {
    @apply flex items-center p-15 pr-30 gap-15 w-full;
    color: #F5F5F5;
    height: 60px;
    font-weight: 700;
}

.nav-box-content-link:hover {
    color: #538F87;
    background-color: #F5F5F5;
    font-weight: 700;
}

.nav-box-content-link:hover svg {
    fill: #538F87;
}

.router-link-active .nav-box-content-link {
    color: #538F87;
    background-color: #F5F5F5;
    font-weight: 700;
}

.router-link-active .nav-box-content-link span {
    text-decoration: underline;
}

.router-link-active .nav-box-content-link svg {
    fill: #538F87;
}
</style>
