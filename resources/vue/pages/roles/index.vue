<template>
    <dashboard-layout title="Manage Authorization">
        <template #headingRight>
            <el-button-group>
                <create-role />
                <create-permission />
            </el-button-group>
        </template>

        <el-table :data="props.roles">
            <el-table-column label="General Information">
                <el-table-column label="Name">
                    <template #default="scope">
                        {{ scope.row.name }}
                    </template>
                </el-table-column>
                <el-table-column label="Created" prop="created_at" />
            </el-table-column>
            <el-table-column :width="325">
                <template #header>
                    <div class="text-center">Permission Management</div>
                </template>
                <template #default="scope">
                    <el-select multiple filterable collapse-tags placeholder="Select">
                        <el-option
                            :label="toTitleCase(permission.name)"
                            @click="addPermissionToRole(scope.row, permission)"
                            v-for="permission in props.permissions"
                            :value="permission.id"
                            :key="permission.id"
                        >
                            <template #default>
                                <span
                                    class="flex items-center justify-between"
                                    :class="{ 'text-blue-400': roleHasPermissions(scope.row, permission) }"
                                >
                                    <span>{{ toTitleCase(permission.name) }}</span>
                                    <span v-if="roleHasPermissions(scope.row, permission)">&check;</span>
                                </span>
                            </template>
                        </el-option>
                    </el-select>
                </template>
            </el-table-column>
            <el-table-column width="75" label="Actions">
                <template #default="scope">
                    <el-button
                        :disabled="scope.row['name'] == ucFirst(env('DEFAULT_ROLE'))"
                        @click="deleteRole(scope.row)"
                        :icon="Trash2"
                        class="w-full"
                        type="danger"
                    />
                </template>
            </el-table-column>
        </el-table>
    </dashboard-layout>
</template>

<script setup lang="ts">
// --------------------------------------------------------
// imports
import CreatePermission from '@/components/forms/permissions/create.vue'
import CreateRole from '@/components/forms/roles/create.vue'
import { Trash2 } from 'lucide-vue-next'

// --------------------------------------------------------
// component props
import { Permission, Role } from '@/types'

const props = defineProps<{
    permissions: Permission[]
    roles: Role[]
}>()

// --------------------------------------------------------
// name formatting
const { ucFirst, toTitleCase } = useString()

// --------------------------------------------------------
// role management
const { roleHasPermissions, addPermissionToRole, deleteRole } = useRole()

// --------------------------------------------------------
// env support
const { env } = useApp()
</script>
