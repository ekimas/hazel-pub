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
    <div>
        <div class="authenticated-layout-box">
            <nav class="nav-box">
                <!-- Primary Navigation Menu -->
                <div class="nav-box-content">
                    <div class="flex justify-between h-16">
                        <div class="nav-box-content-flex">
                            <!-- Logo -->
                            <div class="shrink-0 flex items-center">
                                <router-link :to="{ name: 'book' }">
                                    <ApplicationLogo
                                        class="block h-9 w-auto fill-current text-gray-800"
                                    />
                                </router-link>
                            </div>

                            <!-- Navigation Links -->
                            <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                                <router-link to="/fin">ks finansowa</router-link>
                            </div>
                            <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                                <router-link to="/bank">ks bank.</router-link>
                            </div>
<!--                            <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">-->
<!--                                <NavLink :href="route('dashboard')" :active="route().current('dashboard')">-->
<!--                                    Książka inwentarzowa-->
<!--                                </NavLink>-->
<!--                            </div>-->
<!--                            <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">-->
<!--                                <NavLink :href="route('dashboard')" :active="route().current('dashboard')">-->
<!--                                    Raporty-->
<!--                                </NavLink>-->
<!--                            </div>-->
<!--                            <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">-->
<!--                                <NavLink :href="route('book.list')" :active="route().current('book.list')">-->
<!--                                    Zarządzaj książkami-->
<!--                                </NavLink>-->
<!--                            </div>-->
                            <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                                <router-link :to="{ name: 'bookManagement' }">Zarządzaj książkami</router-link>
                            </div>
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
                            <ResponsiveNavLink :href="route('profile.edit')"> Profile </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('logout')" method="post" as="button">
                                Log Out
                            </ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="w-100">
                <!-- Page Heading -->
                <app-header />

                <!-- Page Content -->
                <main>
                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>
<style>
.nav-box-content-link-area {
    display: flex;
    flex-direction: row;
    margin-top: 2vh;
    align-content: center;
    align-items: center;
    width: 100%;
}
.nav-box-content-link-icon {
    margin-right: .5vw;
    width: 30px;
    height: 30px;
}
.nav-box {
    padding-left: 2vw;
    padding-right: 2vw;
    background-color: #538F87;
    width: 15vw;
    align-items: center;
}
.nav-box-content {
    width: 15w;
    display: flex;
    flex-direction: column;
}
.nav-box-content-flex {
    width: 15vw;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.authenticated-layout-box{
    display: flex;
}
.nav-box-content-link
{
    font-size: 14px;
    color: #F5F5F5;
}
.nav-box-application-logo {
    margin-bottom: 15vh;
}
</style>
