<?php

namespace App\Http\Controllers\Auth {

    use App\Http\Middleware\Attributes\AbortIfDisabled;
    use App\Http\Requests\Auth\RegisterUserRequest;
    use Illuminate\Http\RedirectResponse;
    use App\Http\Controllers\Controller;
    use Inertia\Response;
    use App\Models\User;

    class UserRegistrationController extends Controller
    {
        #[AbortIfDisabled('enable_registration', 404)]
        public function index(): Response
        {
            return inertia('auth/register');
        }

        #[AbortIfDisabled('enable_registration')]
        public function store(RegisterUserRequest $request): RedirectResponse
        {
            $user = User::create($request->validated());
            $user->assignRole(config('auth.defaults.default_role'));

            return to_route('login');
        }
    }
}
