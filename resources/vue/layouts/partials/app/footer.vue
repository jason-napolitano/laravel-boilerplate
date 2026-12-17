<template>
    <footer class="mt-4 flex items-center justify-between gap-4 border-t border-t-stone-200 pt-4">
        <div>© {{ currentYear }} {{ env('NAME') }}. All rights reserved.</div>
        <Link :href="route('login')" v-if="!$page.props.auth.user">Authenticate </Link>
        <div class="flex items-center justify-end gap-2" v-else>
            <Link :href="route('dashboard')" v-if="can('view_dashboard')"> Dashboard </Link>
            <div @click="logout" class="cursor-pointer">Logout</div>
        </div>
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
const { logout, can } = useAuth()
</script>
