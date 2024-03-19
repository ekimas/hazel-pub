<template>
    <div class="guest-layout flex w-full h-full">
        <div class="guest-layout-image w-full" v-bind:style="{ 'background-image': 'url(' + image + ')' }">
        </div>
        <div class="guest-layout-form flex items-center w-400 justify-center">
            <div class="login-form flex justify-center">
                <slot />
            </div>
        </div>
    </div>
</template>

<style>
    html, body, #app {
        height: 100%;
    }

    .guest-layout-image {
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
    }
</style>

<script>

import image from "/public/login-image-big.jpeg"

export default {
    data: function () {
        return {
            image: image
        }
    }
}

</script>
