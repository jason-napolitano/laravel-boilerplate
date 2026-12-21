import ol from 'ol/dist/ol'
import string = ol.string

export type ResetPasswordForm = {
    token: string
    email: string
    password: string
    password_confirmation: string
}

export type LoginForm = {
    email: string
    password: string
    remember: boolean
}

export type RegisterForm = {
    email: string
    password: string
    password_confirmation: string
    name: string
    username: string
}
