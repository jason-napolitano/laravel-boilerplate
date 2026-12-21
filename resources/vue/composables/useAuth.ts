import { ResetPasswordForm, RegisterForm, LoginForm } from '@/types/forms/auth'
import { Permission, SharedData, User } from '@/types'
import { InertiaForm, router } from '@inertiajs/vue3'

export function useAuth() {
    // ---------------------------------------------
    // page data
    const page = usePage<SharedData>()

    // ---------------------------------------------
    // auth object
    const auth = computed(() => page.props.auth)

    // ---------------------------------------------
    // is a user logged in?
    const loggedIn: boolean = !!auth.value.user

    /** --------------------------------------------
     * is `user` the same user being passed through the
     * request pipeline
     */
    function isCurrentUser(user: User): boolean {
        return auth.value.user['id'] === user['id']
    }

    /** --------------------------------------------
     * is `user` an admin user?
     */
    function isAdmin(user: User): boolean {
        return user.is_admin
    }

    /** --------------------------------------------
     * internal permissions check - used with can()
     * and cannot()
     */
    function check(permissions: string | string[], model?: { id: number | string }): boolean {
        // get the permissions from inertia's props
        const globalPermissions = auth.value.permissions.map((permission: Permission) => permission.name)

        // get the permissions for a specific model (or models)
        const modelPermissions = (model && auth.value.model_permissions?.id === model.id ? auth.value.model_permissions.permissions : []).map(
            (permission) => permission.name,
        )

        // combine all permissions into one array
        const available = [...globalPermissions, ...modelPermissions]

        // determine the type of permissions passed through
        const requested = typeof permissions === 'string' ? [permissions] : permissions

        // run the permissions check
        return requested.every((permission) => available.includes(permission) || available.includes('*'))
    }

    /** --------------------------------------------
     * can a user perform a certain action (or actions)?
     */
    function can(permissions: string[] | string, user: User = null, model?: { id: number | string }): boolean {
        return user ? (isAdmin(auth.value.user) || isCurrentUser(user)) && check(permissions, model) : check(permissions, model)
    }

    /** --------------------------------------------
     * return the opposite of `can()`
     */
    function cannot(permissions: string[] | string, user: User = null, model?: { id: number | string }): boolean {
        return !can(permissions, user, model)
    }

    /** --------------------------------------------
     * reset Password action
     */
    function resetPassword(form: InertiaForm<ResetPasswordForm>) {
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
     * forgot Password action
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
     * login action
     */
    function login(form: InertiaForm<LoginForm>) {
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
     * register action
     */
    function register(form: InertiaForm<RegisterForm>) {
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
     * logout action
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
        forgotPassword,
        isCurrentUser,
        resetPassword,
        loggedIn,
        register,
        isAdmin,
        logout,
        cannot,
        login,
        can,
    }
}
