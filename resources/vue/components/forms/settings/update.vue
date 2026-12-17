<template>
    <el-form @submit.prevent="updateSettings(form)">
        <h1 class="mb-4 border-b border-stone-200 pb-2 text-lg dark:border-stone-600">Authentication Settings</h1>
        <el-row>
            <el-col :span="6">
                <el-form-item label="Password Reset">
                    <el-select v-model="form.enable_reset_password" :disabled="cannot('enable_password_reset_settings')">
                        <el-option v-for="option in dropdownOptions" :value="option.value" :key="option.value" :label="option.label" />
                    </el-select>
                </el-form-item>
            </el-col>
            <el-col :span="6">
                <el-form-item label="User Registration">
                    <el-select v-model="form.enable_registration" :disabled="cannot('enable_registration_settings')">
                        <el-option v-for="option in dropdownOptions" :value="option.value" :key="option.value" :label="option.label" />
                    </el-select>
                </el-form-item>
            </el-col>
            <el-col :span="6">
                <el-form-item label="Passkey Support">
                    <el-select v-model="form.enable_passkeys" :disabled="cannot('enable_passkeys_settings')">
                        <el-option v-for="option in dropdownOptions" :value="option.value" :key="option.value" :label="option.label" />
                    </el-select>
                </el-form-item>
            </el-col>
            <el-col :span="6">
                <el-form-item label="OTP Support" :error="form.errors.enable_otp_support">
                    <el-select v-model="form.enable_otp_support" :disabled="cannot('enable_one_time_passwords')">
                        <el-option v-for="option in dropdownOptions" :value="option.value" :key="option.value" :label="option.label" />
                    </el-select>
                </el-form-item>
            </el-col>
        </el-row>

        <h1 class="mb-2 border-b border-stone-200 pb-2 text-lg dark:border-stone-600">Application Settings</h1>
        <el-row>
            <el-col :span="8">
                <el-form-item label="Application Title" :error="form.errors.title">
                    <el-input v-model="form.title" :placeholder="settings.title" :disabled="cannot('update_app_title')" />
                </el-form-item>
            </el-col>
            <el-col :span="8">
                <el-form-item label="Application Version" :error="form.errors.version">
                    <el-input v-model="form.version" :placeholder="settings.version" :disabled="cannot('update_app_version')" />
                </el-form-item>
            </el-col>

            <el-col :span="8">
                <el-form-item label="Items Per Page">
                    <el-select v-model="form.items_per_page" :disabled="cannot('update_items_per_page')">
                        <el-option v-for="option in itemOptions" :value="option" :label="option" />
                    </el-select>
                </el-form-item>
            </el-col>
        </el-row>

        <el-form-item label="Application Description" :error="form.errors.description">
            <el-input
                :disabled="cannot('update_app_description')"
                :placeholder="settings.description"
                v-model="form.description"
                type="textarea"
                resize="none"
                :rows="4"
            />
        </el-form-item>

        <el-form-item>
            <el-button size="default" native-type="submit" class="w-full" :loading="form.processing" :disabled="cannot('update_settings')">
                Submit
            </el-button>
        </el-form-item>
    </el-form>
</template>

<script setup lang="ts">
// --------------------------------------------------------
// form action / settings data
const { updateSettings, settings } = useSettings()

// --------------------------------------------------------
// auth check
const { cannot } = useAuth()

// --------------------------------------------------------
// form options
const itemOptions = [5, 10, 15, 20, 25, 50]

const dropdownOptions = [
    { label: 'Enabled', value: true },
    { label: 'Disabled', value: false },
]

// --------------------------------------------------------
// form data
const form = useForm({
    enable_reset_password: settings.value.enable_reset_password,
    enable_registration: settings.value.enable_registration,
    enable_otp_support: settings.value.enable_otp_support,
    enable_passkeys: settings.value.enable_passkeys,
    items_per_page: settings.value.items_per_page,
    description: settings.value.description,
    version: settings.value.version,
    title: settings.value.title,
})
</script>
