<template>
    <dashboard-layout title="Categories">
        <template #headingRight v-if="can('create_category')">
            <el-button @click="createCategory">Create Category</el-button>
        </template>
        <el-table :data="props.categories">
            <el-table-column label="Category Name">
                <template #default="scope">
                    <page-link href="categories.show" :data="scope.row" :text="scope.row.name" />
                </template>
            </el-table-column>
            <el-table-column label="Created" prop="created_at" />
            <el-table-column label="Updated" prop="updated_at" />
        </el-table>
    </dashboard-layout>
</template>

<script setup lang="ts">
// --------------------------------------------------------
// imports
import PageLink from '@/components/links/page-link.vue'
import { DatabaseRecord } from '@/types'

// --------------------------------------------------------
// component props
interface Category extends DatabaseRecord {
    name: string
}

const props = defineProps<{
    categories: Category[]
}>()

// auth check
const { can } = useAuth()

const createCategory = () => alert('Category Created')
</script>
