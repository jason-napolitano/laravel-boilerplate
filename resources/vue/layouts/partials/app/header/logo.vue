<template>
    <Link :href="route('welcome')">
        <img :src="$page.props.settings['logo']" :alt="$page.props.settings['title']" v-if="$page.props.settings['logo']" class="h-6 w-auto" />
        <span v-else v-text="$page.props.settings['title']" class="text-lg" />
    </Link>
</template>

<script setup lang="ts">
// --------------------------------------------------------
// imports

// --------------------------------------------------------
// component props

// --------------------------------------------------------
// composables
</script>

<style scoped>
/* --- */
</style>
