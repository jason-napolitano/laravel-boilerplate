import type { InertiaForm } from '@inertiajs/vue3'
import { SharedData, Settings } from '@/types'

export function useSettings() {
    // ---------------------------------------------
    // page data
    const page = usePage<SharedData>()

    // ---------------------------------------------
    // auth object
    const settings = computed<Settings>(() => page.props.settings)

    const updateSettings = (form: InertiaForm<{}>) => {
        form.patch(route('settings.update'), {
            preserveState: false,
            onSuccess: () => {
                ElNotification.success({
                    message: 'Settings successfully updated',
                    position: 'bottom-right',
                    showClose: false,
                })
                form.reset()
            },
        })
    }

    return { settings, updateSettings }
}
