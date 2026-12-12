import { SharedData, User } from '@/types'
import { router } from '@inertiajs/vue3'

export function useAuth() {
    // ---------------------------------------------
    // auth object
    const page = usePage<SharedData>()

    const auth = computed(() => page.props.auth)

    // ---------------------------------------------
    // is a user logged in?
    const loggedIn: boolean = !!auth.value.user

    /** --------------------------------------------
     * Is `user` the same user being passed through the
     * request pipeline
     */
    function isCurrentUser(user: User): boolean {
        return auth.value.user['id'] === user['id']
    }

    /** --------------------------------------------
     * Can a user perform a certain action (or actions)?
     */
    function can(permissions: string | string[], model?: { id: number | string }): boolean {
        const globalPermissions = auth.value.permissions.map((permission) => permission.name)

        const modelPermissions = (model && auth.value.model_permissions?.id === model.id ? auth.value.model_permissions.permissions : []).map(
            (permission) => permission.name,
        )

        const available = [...globalPermissions, ...modelPermissions]

        if (available.includes('*')) {
            return true
        }

        const requested = typeof permissions === 'string' ? [permissions] : permissions

        return requested.every((permission) => available.includes(permission))
    }

    /** --------------------------------------------
     * Return the opposite of `can()`
     */
    function cannot(permissions: string[] | string, model?: { id: number | string }): boolean {
        return !can(permissions, model)
    }

    /** --------------------------------------------
     * Is `user` the same user being passed through the
     * request pipeline, and can they perform a certain
     * action (or actions)?
     */
    function currentUserCan(user: User, permissions: string[] | string): boolean {
        return (can(permissions) && isCurrentUser(user)) || can('*')
    }

    /** --------------------------------------------
     * check a users' role
     */
    function hasRole(user: User, role: string): boolean {
        return user.roles[0]['name'] === role
    }

    /** --------------------------------------------
     * check a users' role
     */
    function hasPermission(user: User, permission: string): boolean {
        return user.permissions[0]['name'] === permission
    }

    /** --------------------------------------------
     * Reset Password action
     */
    function resetPassword(form) {
        form.post(route('password.update'), {
            onSuccess: () => {
                form.reset('password', 'password_confirmation')
                ElNotification({
                    type: 'success',
                    message: 'Password updated successfully',
                    position: 'bottom-right',
                })
            },
        })
    }

    /** --------------------------------------------
     * Forgot Password action
     */
    function forgotPassword(email: string) {
        router.post(
            route('password.request'),
            {
                email: email,
            },
            {
                onSuccess: () => {
                    ElNotification({
                        type: 'success',
                        message: 'Password reset link has been sent',
                        position: 'bottom-right',
                    })
                },
            },
        )
    }

    /** --------------------------------------------
     * Login action
     */
    function login(form) {
        form.post(route('login.store'), {
            onSuccess: () => {
                form.reset()
                ElNotification({
                    type: 'success',
                    message: "You've successfully logged in",
                    position: 'bottom-right',
                })
            },
        })
    }

    /** --------------------------------------------
     * Register action
     */
    function register(form) {
        form.post(route('register.store'), {
            onSuccess: () => {
                form.reset()
                ElNotification({
                    type: 'success',
                    message: "You've successfully registered",
                    position: 'bottom-right',
                })
            },
        })
    }

    /** --------------------------------------------
     * Logout action
     */
    function logout(): void {
        ElMessageBox.confirm('This action will terminate your current session. Continue?', 'Warning', {
            confirmButtonText: 'OK',
            cancelButtonText: 'Cancel',
            type: 'warning',
        }).then(() => {
            router.post(route('logout'))
        })
    }

    return {
        currentUserCan,
        forgotPassword,
        isCurrentUser,
        hasPermission,
        resetPassword,
        loggedIn,
        register,
        hasRole,
        logout,
        cannot,
        login,
        can,
    }
}
