<?php

namespace App\Http\Controllers {

    use App\Http\Traits\ReturnsYearlyData;
    use Illuminate\Routing\Attributes;
    use Inertia\Response;
    use App\Models\User;

    class DashboardController extends Controller
    {
        use ReturnsYearlyData;

        #[Attributes\Controllers\Authorize('view_dashboard')]
        public function __invoke(): Response
        {
            $registrations = $this->yearlyData('created_at', User::class);
            $logins = $this->yearlyData('last_login_at', User::class);

            return inertia('dashboard/index', compact('registrations', 'logins'));
        }
    }
}
