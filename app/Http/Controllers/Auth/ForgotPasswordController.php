<?php

namespace App\Http\Controllers\Auth {

    use App\Http\Middleware\Attributes\AbortIfDisabled;
    use Illuminate\Support\Facades\Password;
    use Illuminate\Http\RedirectResponse;
    use App\Http\Controllers\Controller;
    use Illuminate\Http\Request;
    use Inertia\Response;

    class ForgotPasswordController extends Controller
    {
        #[AbortIfDisabled('enable_reset_password', 404)]
        public function create(): Response
        {
            return inertia('auth/forgot-password');
        }

        #[AbortIfDisabled('enable_reset_password')]
        public function store(Request $request): RedirectResponse
        {
            $request->validate([
                'email' => ['required', 'email', 'exists:users,email'],
            ]);

            $status = Password::sendResetLink(
                $request->only('email')
            );

            if ($status === Password::RESET_LINK_SENT) {
                return back()->with('status', $status);
            }

            return back()->withErrors([
                'email' => $status,
            ]);
        }
    }
}
