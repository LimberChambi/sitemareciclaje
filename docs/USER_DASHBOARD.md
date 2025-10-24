Instrucciones para probar el dashboard de usuario

1. Migraciones y dependencias
   - composer install
   - php artisan migrate

2. Iniciar servidor
   - php artisan serve

3. Rutas claves
   - /login -> Iniciar sesión
   - /home -> Panel de usuario (sirve User\DashboardController@index)
   - /my-evidences -> Ver todas mis evidencias (User\DashboardController@userEvidences)
   - POST /recompensas/{id}/redeem -> Canjear recompensa (User\DashboardController@redeem)

4. Notas
   - Las insignias se guardan en tabla `insignias_usuario` y la relación desde `Insignia` es `usuarios()`.
   - El dashboard de usuario está en `resources/views/user/dashboard.blade.php`.
   - Si el usuario es admin, `/home` aún redirige a `admin.dashboard` por la lógica de rutas.
