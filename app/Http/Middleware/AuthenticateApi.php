<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

class AuthenticateApi extends Middleware
{
    /**
     * Retorna null para evitar redirecionamento padrão.
     */
    protected function redirectTo($request)
    {
        return null;
    }

    /**
     * Handle a request.
     */
    public function handle($request, Closure $next, ...$guards)
    {
        try {
            $this->authenticate($request, $guards);
        } catch (\Illuminate\Auth\AuthenticationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Usuário necessita estar logado.'
            ], 401);
        }

        return $next($request);
    }
}
