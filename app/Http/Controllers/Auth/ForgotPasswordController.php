<?php

namespace App\Http\Controllers\Auth {

    use App\Http\Traits\ChecksApplicationSettings;
    use Illuminate\Support\Facades\Password;
    use Illuminate\Http\RedirectResponse;
    use App\Http\Controllers\Controller;
    use Illuminate\Http\Request;
    use Inertia\Response;

    class ForgotPasswordController extends Controller
    {
        use ChecksApplicationSettings;

        public function create(): Response
        {
            $this->abortWhenDisabled('enable_reset_password');

            return inertia('auth/forgot-password');
        }

        public function store(Request $request): RedirectResponse
        {
            $this->abortWhenDisabled('enable_reset_password', 403);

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
