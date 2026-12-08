Di Laravel 11+, daftarkan middleware di bootstrap/app.php:

->withMiddleware(function (Middleware $middleware) {
    $middleware->alias(['tenant.db' => \App\Http\Middleware\SetTenantConnection::class]);
})

Di Laravel 10: tambahkan di app/Http/Kernel.php $middlewareAliases.
Auth model default tetap App\Models\User; pastikan session auth key 'tenant_id' diisi saat import/login.
