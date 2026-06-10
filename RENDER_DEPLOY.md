# Despliegue en Render

## 1. Subir el repositorio

Sube el proyecto a GitHub o GitLab incluyendo:

- `Dockerfile`
- `docker/`
- `render.yaml`
- `composer.lock`
- `package-lock.json`

No subas `.env`.

## 2. Crear el Blueprint

En Render:

1. Selecciona **New > Blueprint**.
2. Conecta el repositorio.
3. Render detectara `render.yaml`.
4. Confirma la creacion del servicio web y PostgreSQL.

## 3. Completar secretos

Render solicitara estos valores:

- `APP_KEY` (genera el valor con `php artisan key:generate --show`)
- `ADMIN_USERNAME`
- `ADMIN_EMAIL`
- `ADMIN_PASSWORD`
- `STRIPE_KEY`
- `STRIPE_SECRET`
- `STRIPE_WEBHOOK_SECRET`
- `STRIPE_PRICE_ID`

Usa solamente claves Stripe de prueba mientras el sistema siga en modo de pruebas.

## 4. Primer arranque

El contenedor ejecuta automaticamente:

```text
php artisan migrate --force
php artisan db:seed --class=ProductionSeeder --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

`ProductionSeeder` crea los roles y el primer administrador. No sobrescribe su
contrasena en reinicios posteriores.

## 5. Webhook de Stripe

Configura en Stripe:

```text
https://TU-SERVICIO.onrender.com/stripe/webhook
```

Luego guarda el secreto generado como `STRIPE_WEBHOOK_SECRET` en Render.

## Archivos subidos

El almacenamiento local de un servicio Render es efimero. Para conservar fotos
de perfil entre despliegues se necesita un Persistent Disk de Render o un
servicio externo compatible con S3.
