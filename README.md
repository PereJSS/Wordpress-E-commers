# B-World

Sitio web de e-commerce construido con WordPress y WooCommerce.

## Tecnologías

- **CMS:** WordPress
- **E-commerce:** WooCommerce
- **Page Builder:** Elementor Pro
- **Tema:** Hello Elementor
- **Formularios y marketing:** MailPoet
- **Campos personalizados:** Advanced Custom Fields (ACF)

## Plugins principales

| Plugin | Función |
|---|---|
| WooCommerce | Tienda online |
| Elementor Pro | Diseño visual de páginas |
| WooCommerce Payments | Pasarela de pago |
| PayPal Payments | Pasarela de pago |
| Packlink Pro | Envíos |
| MailPoet | Email marketing |
| ACF | Campos personalizados |
| Google Listings & Ads | Integración con Google |
| TikTok for Business | Integración con TikTok |
| Snapchat for WooCommerce | Integración con Snapchat |

## Instalación local

### Requisitos

- PHP >= 7.4
- MySQL >= 5.7 / MariaDB >= 10.3
- Servidor web (Apache / Nginx)

### Pasos

1. Clona el repositorio:
   ```bash
   git clone https://github.com/tu-usuario/b-world.git
   ```

2. Descarga WordPress y coloca los archivos del núcleo en la raíz del proyecto.  
   Puedes usar [WP-CLI](https://wp-cli.org/):
   ```bash
   wp core download --skip-content
   ```

3. Crea la base de datos e importa el dump SQL.

4. Copia `wp-config-sample.php` a `wp-config.php` y configura las credenciales:
   ```php
   define( 'DB_NAME', 'nombre_bd' );
   define( 'DB_USER', 'usuario' );
   define( 'DB_PASSWORD', 'contraseña' );
   define( 'DB_HOST', 'localhost' );
   ```

5. Instala los plugins que no estén en el repositorio desde el panel de WordPress o mediante WP-CLI:
   ```bash
   wp plugin install woocommerce --activate
   ```

6. Configura las URLs del sitio en la base de datos o con WP-CLI:
   ```bash
   wp search-replace 'https://sitio-original.com' 'http://localhost'
   ```

## Estructura del proyecto

```
/
├── wp-content/
│   ├── plugins/       # Plugins instalados
│   ├── themes/
│   │   └── hello-elementor/   # Tema activo
│   └── uploads/       # Media (ignorada en Git)
└── wp-config.php      # Configuración local (ignorada en Git)
```

## Notas de seguridad

- `wp-config.php` está excluido del repositorio por contener credenciales sensibles.
- La carpeta `uploads/` no se versiona. Gestiona los medios por separado.
- Las claves secretas y salts deben regenerarse en producción: [WordPress Secret Key Generator](https://api.wordpress.org/secret-key/1.1/salt/).

## Licencia

Uso privado / propietario.
