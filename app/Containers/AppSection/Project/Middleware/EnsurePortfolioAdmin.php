<?php
namespace App\Containers\AppSection\Project\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
final class EnsurePortfolioAdmin {
    public function handle(Request $request, Closure $next): Response {
        $user=$request->user('web') ?? $request->user('api');
        abort_unless($user && $user->isSuperAdmin(),403,'Administrator access required.');
        return $next($request);
    }
}
