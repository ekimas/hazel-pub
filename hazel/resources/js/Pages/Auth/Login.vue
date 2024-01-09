<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Templates/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in "/>

        <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
            {{ status }}
        </div>

        <form class="login-form" @submit.prevent="submit">
            <div class="login-box">
                <div>
                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    placeholder="Email"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Password"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="block mt-4">
                <label class="login-remember-checkbox">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span id="login-remember-span" class="ml-2 text-sm text-gray-600">Remember me</span>
                </label>
            </div>
            <button class="primary-button">
                    Login
            </button>
            <div class="flex items-center justify-end mt-4">
                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    id="login-forgot-password-link"
                    class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                    Forgot your password?
                </Link>
            </div>
            <div class="flex items-center justify-end mt-4">
                <Link
                    :href="route('register')"
                    id="login-forgot-password-link"
                    class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                    Register
                </Link>
            </div>
            <div class="mt-4">
                <InputError class="mt-2" :message="form.errors.active" />
            </div>
        </div>
        </form>
    </GuestLayout>
</template>

<style>
login-form {
    width: 400px;
    align-items: center;
    align-content: center;
}
#email{
    border: 0;
    border-radius: 0;
    border-bottom: 2px solid #762916;
    color: #333333;
}
#password{
    border: 0;
    border-radius: 0;
    border-bottom: 2px solid #762916;
    color: #333333;
}
#email::placeholder
{
    color: #D9D9D9;
}
#password::placeholder
{
    color: #D9D9D9;
}
.login-remember-checkbox
{
    display: flex;
    flex-direction: row;
}
input[type="checkbox"] {
  appearance: none;
  background-color: #ffffff;
  margin: 0;
  font: inherit;
  color: #762916;
  width: 1.15em;
  height: 1.15em;
  border: 0.15em solid #762916;
  border-radius: 0.15em;
  transform: translateY(-0.075em);
}
input[type="checkbox"]::before {
  content: "";
  width: 0.65em;
  height: 0.65em;
  transform: scale(0);
  transition: 120ms transform ease-in-out;
  box-shadow: inset 1em 1em var(#ffffff);
}
#login-forgot-password-link
{
    color:#D9D9D9;
}
#login-remember-span
{
    color: #D9D9D9;
}
</style>
