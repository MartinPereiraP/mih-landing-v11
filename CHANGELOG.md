# Registro de Cambios (Changelog)

## [Sin liberar]
### Añadido
- Módulo estructurado de cobertura nacional en zonas primarias aduaneras (marítimas, terrestres y aéreas) de Chile.
- Inicialización de proyecto base en Laravel 11 (soporte PHP 8.2).
- Configuración de Vue 3 + Inertia.js y assets compilados con Vite.
- Pantalla de mantenimiento moderna en Vue (`Welcome.vue`).
- Respaldo de la Landing Page completa original en `Welcome.original.vue`.
- Enrutador de contingencia (`Route::fallback()`) para redirigir tráfico no encontrado a la raíz.
- Imágenes del logo corporativo y estructura base bajo `public/resources/images/`.
- Workflow de GitHub Actions para despliegue automatizado hacia cPanel vía FTPS (`.github/workflows/deploy.yml`).
- Rutas dinámicas y optimización de caché para `/robots.txt` y `/sitemap.xml` en `routes/web.php`.
- Integración de metadatos SEO avanzados (OpenGraph, Twitter Cards, Schema.org) en plantillas Blade.
- Suite de pruebas automatizadas para verificación de SEO en `tests/Feature/SeoRoutesTest.php`.
- Actualizaciones en interfaz de usuario y compilación de assets para producción con Vite.
- Auto-creación dinámica de directorios críticos de `storage` y `bootstrap/cache` en `public/index.php`.
- Endpoint de telemetría y diagnóstico en `public/index.php` para validar el entorno en cPanel (retirado después: ver Seguridad).
- Componente explícito `Maintenance.vue` para la pantalla pública de mantenimiento en `/`.
- Componente `Landing.vue` y ruta privada `/preview` para revisar y pulir la landing page oficial.
- Prueba automatizada para la ruta `/preview` en `tests/Feature/SeoRoutesTest.php`.

- Incorporación de `banner.jpg` (1200x300 px) y `green.png` en `public/resources/images/` para firmas corporativas en Outlook.
- Definición de endpoint público en `routes/web.php` para servir recursos gráficos bajo `/resources/images/{filename}` con cabeceras CORS (`Access-Control-Allow-Origin: *`) y control de caché prolongada.
- Suite de pruebas de integración en `tests/Feature/SignatureAssetsTest.php` validando disponibilidad de `logo-mih.png`, `banner.jpg`, `logo-mih.svg`, `green.png` y código 404 en archivos inexistentes.
- Sincronización automática de directivas `.htaccess` y `public/.htaccess` hacia cPanel vía FTPS en `.github/workflows/deploy.yml`.
- Paleta corporativa `mih` (`amber` #fbbf24, `ink` #92400e, `night` #0b1a2e) en `tailwind.config.js`.
- Versiones WebP optimizadas de las fotografías en `public/img/` (`hero-bg`, `operaciones`, `operaciones-1376`, `terrestrial`, `aerial`), servidas con `<picture>` y respaldo JPG.
- Recorrido de la Red Operativa Nacional de norte a sur en `Landing.vue`, con ícono por tipo de zona primaria (marítima, terrestre y aérea) y la matriz de Valparaíso destacada.
- Botón flotante para volver al inicio en `Landing.vue`, visible tras 300 px de scroll y respetuoso de la preferencia de movimiento reducido.
- Fotografías libres (Licencia Unsplash) para las tarjetas de servicios en `public/img/servicio-*.webp` con respaldo JPG: terminal del puerto de Valparaíso (David Vives), timbre documental (Markus Spiske) e inspección en zona primaria (Haris Illahi).

### Modificado
- Activación pública de la Landing Page oficial en la ruta raíz (`/`), retirando la pantalla de mantenimiento para visualización directa en producción.
- Sincronización de metadatos SEO y Schema.org en `resources/views/app.blade.php` y suite de pruebas `tests/Feature/SeoRoutesTest.php`.
- Refactorización integral de `resources/js/pages/Landing.vue` adaptada a la identidad y servicios reales de Agencia de Embarques MIH SpA.
- Actualización de metadatos Schema.org (`LocalBusiness`, `Service`, `OfferCatalog`, `FAQPage`) reflejando tramitación de DUS/DIN, asistencia en aforos y soporte digital en MIHSystem.
- Compilación de assets para producción con Vite (`public/build/`).
- Rediseño visual de `Landing.vue` sin cambios de contenido: hero con fotografía portuaria y velo corporativo, fotografías en las tarjetas de servicios, franja MIHSystem en ámbar corporativo y acentos unificados en la paleta `mih`.
- Precarga de la imagen principal en `resources/views/app.blade.php` apuntando a `hero-bg.webp` (989 KB → 138 KB).
- Abreviatura corporativa unificada como "MIH" (razón social completa: Agencia de Embarques MIH SpA) en la pregunta frecuente, su JSON-LD (`Landing.vue` y `app.blade.php`) y los Términos de Servicio.
- Restablecimiento temporal de la pantalla de mantenimiento (`Maintenance.vue`) en la ruta raíz (`/`) y actualización de comentarios descriptivos en `routes/web.php`, manteniendo la Landing Page oficial accesible en `/preview`.

### Eliminado
- Supresión total del formulario web de contacto en `Landing.vue` para cumplimiento riguroso de la Ley 21.719 (sin captura ni almacenamiento de datos web), canalizando los requerimientos exclusivamente por medios directos (teléfono, email corporativo y plataforma MIHSystem).
- Erradicación total del concepto y menciones a "Freight Forwarder" e intermediación de fletes internacionales, así como promesas ajenas de sobrecostos o control de demurrages.
- Archivo muerto `resources/views/welcome.blade.php` (remanente tradicional de Laravel no utilizado en la arquitectura Inertia.js).
- Componentes redundantes `Welcome.vue` y `Welcome.original.vue` en favor de la nomenclatura explícita (`Maintenance.vue` y `Landing.vue`).
- Desindexación de la carpeta de IA `.agents/` del seguimiento de Git e inclusión en `.gitignore` para mantener el repositorio limpio y neutral.
- `public/img/operaciones.webp` (800 px), sin uso tras el reemplazo de las fotografías de servicios.

### Seguridad
- Eliminado el endpoint de diagnóstico de `public/index.php`: respondía sin autenticación la versión de PHP, el estado del `.env`, las últimas líneas de `laravel.log` y trazas de error, con una clave visible en este repositorio público. `tests/Feature/DiagnosticEndpointTest.php` lo comprueba por HTTP real, porque los tests HTTP de Laravel no pasan por `public/index.php`.
- `config/app.php` ya no trae una `APP_KEY` por defecto: la que había era pública y permitía falsificar cookies y URL firmadas en un servidor sin clave propia. Desde ahora el `.env` de cada servidor debe definir su `APP_KEY`, distinta de la que estuvo en el repositorio; sin ella el sitio responde error 500. `phpunit.xml` define una clave ficticia para correr los tests sin `.env`.

### Arreglado
- Configuración de `index.php` en la raíz y reglas estrictas de `.htaccess` para prevenir redirecciones 301 invasivas de Apache (Hostinger) hacia `/public/`.
- Corrección de redirección en `.htaccess` raíz para evitar Error 404 de Laravel al acceder a la ruta `/resources/images/`.
- Configuración de políticas de CORS globales (`Access-Control-Allow-Origin "*"`) en la carpeta pública para consumo remoto de imágenes.
- Corrección en workflow de despliegue (`.github/workflows/deploy.yml`) para preservar archivos descubiertos `packages.php` y `services.php` en `bootstrap/cache/`.
- Reordenamiento de directivas en `.htaccess` para procesar el rewrite de assets antes de la regla de bloqueo de carpetas internas.
- Exclusión explícita de `/resources/images/` en la regla de bloqueo de carpetas internas de `.htaccess` para garantizar entrega de firmas de correo.
- Eliminación de la redirección 302 hacia el home provocada por el enrutador fallback de Laravel al consumir imágenes de firmas de Outlook.
- Botón de modo claro/oscuro sin efecto: `darkMode: 'class'` en Tailwind y script previo al pintado en `app.blade.php` que aplica la preferencia guardada o la del sistema.
- Contraste insuficiente de etiquetas naranjas (2.07:1 → 6.8:1) y del botón principal (2.16:1 → 10.7:1) según WCAG.
- Desborde de la franja MIHSystem en móvil y fondo fijo (`bg-fixed`) no soportado en iOS Safari.


