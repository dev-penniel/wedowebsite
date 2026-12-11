<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class HandleRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') || $request->is('admin', 'admin/*') || $request->is('livewire/*')) {
            return $next($request);
        }

        $path = '/'.ltrim($request->path(), '/');
        $redirect = $this->redirects()[$path] ?? null;

        if ($redirect) {
            Redirect::whereKey($redirect['id'])->increment('hits');

            return redirect()->to($redirect['to'], $redirect['status']);
        }

        return $next($request);
    }

    /**
     * @return array<string, array{id:int,to:string,status:int}>
     */
    protected function redirects(): array
    {
        return Cache::rememberForever('wedo.redirects', function () {
            return Redirect::query()
                ->where('is_active', true)
                ->get()
                ->mapWithKeys(fn (Redirect $redirect) => [
                    '/'.ltrim($redirect->from_path, '/') => [
                        'id' => $redirect->id,
                        'to' => $redirect->to_path,
                        'status' => $redirect->status_code,
                    ],
                ])
                ->all();
        });
    }
}
