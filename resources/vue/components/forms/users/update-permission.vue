<template>
    <el-select multiple filterable collapse-tags :disabled="props.user.roles[0]['name'] === 'admin'">
        <el-option
            @click="assignPermissionToUser(props.user, permission)"
            :label="toTitleCase(permission.name)"
            v-for="permission in props.permissions"
            :value="permission.id"
            :key="permission.id"
        >
            <template #default>
                <span class="flex items-center justify-between" :class="{ 'text-blue-400': permissionMatch(props.user, permissionName(permission)) }">
                    <span>{{ toTitleCase(permission.name) }}</span>
                    <span v-if="permissionMatch(props.user, permissionName(permission))">&check;</span>
                </span>
            </template>
        </el-option>
    </el-select>
</template>

<script setup lang="ts">
// --------------------------------------------------------
// imports
import type { User, Permission } from '@/types'

// --------------------------------------------------------
// component props

const props = defineProps<{
    permissions: Permission[]
    user: User
}>()

// --------------------------------------------------------
// string manipulation
const { toTitleCase, replace } = useString()

// --------------------------------------------------------
// update action
const { assignPermissionToUser, permissionMatch } = usePermission()

const permissionName = (permission: Permission) =>
    computed(() => {
        return replace(toTitleCase(permission['name']), ' ', '_').toLowerCase()
    }).value
</script>
