<?php

namespace App\Http\Controllers {

    use App\Http\Requests\Permissions\StorePermissionRequest;
    use Illuminate\Routing\Attributes\Controllers\Authorize;
    use Illuminate\Http\RedirectResponse;
    use App\Models\Permission;

    class PermissionController extends Controller
    {
        #[Authorize('create_permission', Permission::class)]
        public function store(StorePermissionRequest $request): RedirectResponse
        {
            Permission::create($request->validated());
            return back();
        }
    }
}
