<template>
    <dashboard-layout :title="`${props.model['name']} Category`">
        <template #headingRight v-if="can('delete', $page.props.auth.user, props.model)">
            <el-button type="danger" @click="deleteCategory(props.model)">Delete Category</el-button>
        </template>
        <div class="space-y-4">
            <el-tabs>
                <el-tab-pane label="Information">
                    <h1>{{ props.model['name'] }}</h1>
                </el-tab-pane>
                <el-tab-pane label="Permissions" v-if="can('managePermissions')">
                    <div class="space-y-4">
                        <el-table :data="props.users['data']" v-if="can('managePermissions')">
                            <el-table-column label="Name">
                                <template #default="scope">
                                    <page-link href="users.show" :data="scope.row" :text="scope.row.name" />
                                </template>
                            </el-table-column>
                            <el-table-column>
                                <template #default="scope">
                                    <div class="text-right">
                                        <permission-manager
                                            :assigned-permissions="scope.row.assignedPermissions"
                                            :model-id="props.model['id']"
                                            :permissions="props.permissions"
                                            model-type="category"
                                            :show-title="false"
                                            :user="scope.row"
                                        />
                                    </div>
                                </template>
                            </el-table-column>
                        </el-table>
                        <div class="flex justify-center">
                            <pagination :links="props.users['links']" />
                        </div>
                    </div>
                </el-tab-pane>
            </el-tabs>
        </div>
    </dashboard-layout>
</template>

<script setup lang="ts">
// --------------------------------------------------------
// imports
import PermissionManager from '@/components/auth/toggle-model-permissions.vue'
import { PaginateData, DatabaseRecord, User } from '@/types'
import PageLink from '@/components/links/page-link.vue'
import Pagination from '@/components/pagination.vue'

// --------------------------------------------------------
// component props
interface Category extends DatabaseRecord {
    name: string
}

const props = defineProps<{
    users: PaginateData
    model: Category
    permissions: []
}>()

// --------------------------------------------------------
// auth check
const { can } = useAuth()

// --------------------------------------------------------
// composables
const deleteCategory = (category: Category) => {
    alert(`${category.name} category has been deleted`)
}
</script>

<style scoped>
/* --- */
</style>
