<?php

namespace App\Http\Middleware {

    use App\Http\Middleware\Attributes\AbortIfDisabled;
    use Symfony\Component\HttpFoundation\Response;
    use Illuminate\Http\Request;
    use App\Models\Setting;
    use ReflectionMethod;
    use Closure;

    class AbortIfSettingIsDisabled
    {
        public function handle(Request $request, Closure $next): Response
        {
            $route = $request->route();

            if (!$route || !$route->getController()) {
                return $next($request);
            }

            $controller = $route->getController();
            $method = $route->getActionMethod();

            $reflection = new ReflectionMethod($controller, $method);

            $attributes = $reflection->getAttributes(
                AbortIfDisabled::class
            );

            if (empty($attributes)) {
                return $next($request);
            }

            /** @var AbortIfDisabled $attribute */
            $attribute = $attributes[0]->newInstance();

            if (!Setting::isEnabled($attribute->key)) {
                abort($attribute->status);
            }

            return $next($request);
        }
    }
}
