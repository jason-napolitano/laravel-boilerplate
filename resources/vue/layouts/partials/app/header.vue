<template>
    <div class="flex items-center justify-between">
        <div id="logo">
            <app-logo />
        </div>
        <header class="mb-4 flex items-center justify-end border-b border-b-stone-200 py-4">
            <!-- 'web' route -->
            <nav class="flex items-center gap-2">
                <ActiveLink href="welcome" pages="welcome"> Homepage </ActiveLink>
                <ActiveLink href="about" pages="about"> About Us </ActiveLink>
            </nav>
        </header>
    </div>
</template>

<script setup lang="ts">
// --------------------------------------------------------
// imports
import ActiveLink from '@/components/links/active-link.vue'
import AppLogo from './header/logo.vue'
</script>
