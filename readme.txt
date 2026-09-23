=== RGPD Cookie Consent ===
Contributors: orugaproject
Tags: cookies, rgpd, gdpr, consent, google consent mode
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Banner de consentimiento de cookies con categorías personalizables, bloqueo
de scripts hasta que el usuario acepta, registro de consentimientos y
soporte para Google Consent Mode v2 (GA4 / Google Ads).

== Descripción ==

RGPD Cookie Consent añade a tu sitio WordPress:

* Un banner de cookies con botones "Aceptar todas", "Rechazar todas" y
  "Configurar", totalmente personalizable en textos y colores.
* Un panel de configuración con categorías (necesarias, preferencias,
  estadísticas, marketing) que el usuario puede activar o desactivar de
  forma individual.
* Bloqueo automático de scripts de terceros hasta que se concede el
  consentimiento correspondiente, mediante `data-rgpdcc-category` o el
  shortcode `[rgpdcc_script category="marketing"]...[/rgpdcc_script]`.
* Integración con **Google Consent Mode v2**: inyecta el estado de
  consentimiento por defecto (denegado) antes de cargar cualquier etiqueta
  de Google, y lo actualiza con `gtag('consent','update', ...)` cuando el
  usuario decide. Soporta GA4 y Google Ads.
* Registro de consentimientos en base de datos (fecha, categorías
  aceptadas, IP anonimizada/hasheada, user agent) para poder demostrar
  cumplimiento ante una auditoría.
* Página de administración con pestañas: Textos y apariencia, Categorías,
  Google Consent Mode v2, Registro y comportamiento.

== Instalación ==

1. Sube la carpeta `rgpd-cookie-consent` a `/wp-content/plugins/`, o instala
   el archivo .zip desde "Plugins > Añadir nueva > Subir plugin".
2. Activa el plugin desde el menú "Plugins" de WordPress.
3. Ve a "Cookies (RGPD)" en el menú de administración para personalizar
   textos, categorías e integración con Google.

== Uso avanzado ==

Para bloquear un script hasta que se acepte una categoría, marca la
etiqueta `<script>` como `type="text/plain"` y añade
`data-rgpdcc-category="marketing"` (o "statistics", "preferences"):

`<script type="text/plain" data-rgpdcc-category="marketing" data-rgpdcc-src="https://ejemplo.com/pixel.js"></script>`

También puedes usar el shortcode `[rgpdcc_script category="statistics"]...[/rgpdcc_script]`
en el editor de WordPress.

== Preguntas frecuentes ==

= ¿Es compatible con Google Analytics 4 y Google Ads? =

Sí. Indica tu Measurement ID (G-XXXXXXXXXX) o tu Conversion ID de Ads
(AW-XXXXXXXXX) en la pestaña "Google Consent Mode v2" y el plugin se
encargará de cargar gtag.js respetando el consentimiento del usuario.

= ¿Dónde se guardan los consentimientos? =

En una tabla propia de la base de datos (`{prefijo}rgpdcc_consent_log`),
visible desde "Cookies (RGPD) > Registro de consentimientos".

== Changelog ==

= 1.0.0 =
* Versión inicial.
