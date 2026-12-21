<?php

namespace App\Http\Controllers\Auth {

    use App\Http\Middleware\Attributes\AbortIfDisabled;
    use App\Http\Requests\Auth\PasswordResetRequest;
    use Illuminate\Auth\Events\PasswordReset;
    use Illuminate\Support\Facades\Password;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Support\Facades\Hash;
    use App\Http\Controllers\Controller;
    use Illuminate\Http\Request;
    use Illuminate\Support\Str;
    use Inertia\Response;
    use App\Models\User;

    class ResetPasswordController extends Controller
    {
        #[AbortIfDisabled('enable_reset_password', 404)]
        public function edit(Request $request, string $token): Response
        {
            return inertia('auth/reset-password', [
                'email' => $request->query('email', ''),
                'token' => $token,
            ]);
        }

        #[AbortIfDisabled('enable_reset_password')]
        public function update(PasswordResetRequest $request): RedirectResponse
        {
            $request->validated();

            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                static function (User $user, string $password) {
                    $user->forceFill([
                        'password' => Hash::make($password),
                    ])->setRememberToken(Str::random(60));

                    $user->save();

                    event(new PasswordReset($user));
                }
            );

            if ($status === Password::PASSWORD_RESET) {
                return to_route('login')->with('status', $status);
            }

            return back()->withErrors([
                'email' => $status,
            ]);
        }
    }
}
