<template>
    <el-select filterable collapse-tags :placeholder="ucFirst(props.user.roles[0]['name'])">
        <el-option
            :disabled="ucFirst(props.user.roles[0]['name']) === ucFirst(role['name'])"
            @click="assignRoleToUser(props.user, role)"
            v-for="role in props.roles"
            :label="role.name"
            :value="role.id"
            :key="role.id"
        >
            <template #default>
                <div
                    :class="{ 'text-blue-400': ucFirst(props.user.roles[0]['name']) === ucFirst(role['name']) }"
                    class="flex items-center justify-between"
                >
                    <span v-text="role['name']" />
                    <span v-if="ucFirst(props.user.roles[0]['name']) === ucFirst(role['name'])">&check;</span>
                </div>
            </template>
        </el-option>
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
// string manipulation
const { ucFirst } = useString()

// --------------------------------------------------------
// update action
const { assignRoleToUser } = useRole()
</script>
