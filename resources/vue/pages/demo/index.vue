<template>
    <app-layout>
        <ul>
            <li v-for="user in props.data">{{ user['name'] }}</li>
        </ul>
    </app-layout>
</template>

<script setup lang="ts">
// --------------------------------------------------------
// imports

interface InertiaPage {
    auth?: string[]
    data?: any[]
}

// --------------------------------------------------------
// component props
const props = defineProps<InertiaPage>()

// --------------------------------------------------------
// composables
</script>

<style scoped>
/* --- */
</style>
