<?php

namespace App\Http\Controllers\Auth {

    use App\Http\Requests\Auth\RegisterUserRequest;
    use App\Http\Traits\ChecksApplicationSettings;
    use Illuminate\Http\RedirectResponse;
    use App\Http\Controllers\Controller;
    use Inertia\Response;
    use App\Models\User;

    class UserRegistrationController extends Controller
    {
        use ChecksApplicationSettings;

        public function index(): Response
        {
            $this->abortWhenDisabled('enable_registration');

            return inertia('auth/register');
        }

        public function store(RegisterUserRequest $request): RedirectResponse
        {
            $this->abortWhenDisabled('enable_registration', 403);

            $user = User::create($request->validated());
            $user->assignRole(config('auth.defaults.default_role'));

            return to_route('login');
        }
    }
}
