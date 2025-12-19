public function handle(Request $request, Closure $next): Response
    {
        // Якщо користувач не адмін -> помилка 403 (Заборонено)
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return $next($request);
    }