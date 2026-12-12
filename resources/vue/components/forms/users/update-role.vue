<template>
    <el-select filterable collapse-tags :placeholder="ucFirst(props.user.roles[0]['name'])">
        <el-option
            @click="assignRoleToUser(props.user, role)"
            :label="toTitleCase(role.name)"
            v-for="role in props.roles"
            :value="role.id"
            :key="role.id"
        />
    </el-select>
</template>

<script setup lang="ts">
// --------------------------------------------------------
// imports
import type { User, Role } from '@/types'

// --------------------------------------------------------
// component props

const props = defineProps<{
    roles: Role[]
    user: User
}>()

// --------------------------------------------------------
// auth check
const { hasRole } = useAuth()

// --------------------------------------------------------
// string manipulation
const { toTitleCase, ucFirst } = useString()

// --------------------------------------------------------
// update action
const { assignRoleToUser } = useRole()
</script>
