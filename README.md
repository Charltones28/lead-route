# Lead Route

An enterprise-grade, lightweight WordPress webhook router demonstrating modern PHP architecture and JS build processes.

## Architecture Highlights

Built to showcase strictly enforced WordPress Coding Standards (WPCS) and modern development practices:

- **Modern PHP:** Utilizes PSR-4 Composer autoloading, Namespaces, Interfaces, and Traits.
- **REST API Integration:** Settings are saved asynchronously via a custom secure `WP_REST_Controller` endpoint rather than traditional `admin-ajax.php`.
- **Asset Bundling:** Vanilla ES6 JavaScript is compiled and minified via Webpack.
- **Native WP UI:** Settings dashboard strictly utilizes core WordPress CSS classes (`form-table`, `wrap`) for seamless admin integration.
- **Security:** Strict implementation of `sanitize_text_field`, `esc_url_raw`, and REST nonces.

## Development Setup

1. Clone the repository into your `wp-content/plugins/` directory.
2. Install PHP dependencies:

```bash
   composer install
```
