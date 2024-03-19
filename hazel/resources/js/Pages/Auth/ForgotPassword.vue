<script setup>
import GuestLayout from '@/Templates/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import {Head, Link, useForm} from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Forgot Password"/>

        <div class="content-flex guest-form">
            <div class="mb-4 text-sm text-gray-600">
                Forgot your password? No problem. <br>
                Just let us know your email address and we will email you a password reset
                link that will allow you to choose a new one.
            </div>

            <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
                {{ status }}
            </div>

            <form class="guest-form" @submit.prevent="submit">
                <div>

                    <TextInput
                        id="email"
                        type="email"
                        placeholder="Email"
                        class="mt-1 block w-full"
                        v-model="form.email"
                        required
                        autofocus
                        autocomplete="username"
                    />

                    <InputError class="mt-2" :message="form.errors.email"/>
                </div>

                <div class="flex items-center justify-end mt-4">
                    <PrimaryButton :disabled="form.processing">
                        Email Password Reset Link
                    </PrimaryButton>
                </div>
            </form>
            <div class="flex items-end justify-end mt-4 flex-col gap-15">
                <Link
                    :href="route('login')"
                    class="underline text-sm text-alto-500 hover:text-alto-900 rounded-md focus-default"
                >
                    Go back
                </Link>
            </div>
        </div>
    </GuestLayout>
</template>
<style>
#email {
    border: 0;
    border-radius: 0;
    border-bottom: 2px solid #762916;
    color: #333333;
}

#email::placeholder {
    color: #D9D9D9;
}
</style>
