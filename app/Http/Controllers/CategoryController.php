<?php

namespace App\Http\Controllers {

    use App\Http\Traits\ManagesModelPermissions;
    use Illuminate\Routing\Attributes;
    use Inertia\Response;
    use App\Models;

    class CategoryController extends Controller
    {
        use ManagesModelPermissions;

        public function index(): Response
        {
            $categories = Models\Category::all();
            return inertia('categories/index', compact('categories'));
        }

        #[Attributes\Controllers\Authorize('view', 'category')]
        public function show(Models\Category $category): Response
        {
            return inertia('categories/show', $this->modelPermissionData($category));
        }
    }
}
