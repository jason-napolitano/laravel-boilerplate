import { Permission, User } from '@/types'
import { router } from '@inertiajs/vue3'

export function usePermission() {
    /** --------------------------------------------
     * Check if a user has a permission
     */
    const permissionMatch = (user: User, name: string): boolean => {
        let data = []

        user.permissions.forEach((permission: Permission) => {
            data.push(permission['name'])
        })

        return data.includes(name)
    }

    /** --------------------------------------------
     * Update a permission
     */
    const updatePermission = (user: User, permission: Permission): void => {
        router.patch(
            route('users.permissions.update', user),
            {
                permission: permission,
            },
            {
                onSuccess: () => {
                    ElNotification.success({
                        message: 'Permission successfully updated',
                        position: 'bottom-right',
                        showClose: false,
                    })
                },
            },
        )
    }

    /** --------------------------------------------
     * Assign a role to a user
     */
    const assignPermissionToUser = (user: User, permission: Permission) => {
        router.patch(
            route('users.permission.update', user),
            { permission },
            {
                onSuccess: () => {
                    ElNotification.success({
                        message: 'Permission successfully updated',
                        position: 'bottom-right',
                        showClose: false,
                    })
                },
            },
        )
    }

    return { updatePermission, permissionMatch, assignPermissionToUser }
}
