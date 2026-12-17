<template>
    <footer class="mt-4 flex items-center justify-between gap-4 border-t border-t-stone-200 pt-4">
        <slot name="left">
            <p>© {{ currentYear }} {{ env('NAME') }}. All rights reserved.</p>
        </slot>
        <slot name="right">
            <span @click="logout" class="cursor-pointer">Logout</span>
        </slot>
    </footer>
</template>

<script setup lang="ts">
// --------------------------------------------------------
// year formatting
const { currentYear } = useDate()

// --------------------------------------------------------
// env variable
const { env } = useApp()

// auth actions
const { logout } = useAuth()
</script>
