<?php
namespace LeadRoute\Admin;

if ( ! defined( 'ABSPATH' ) ) exit;

class Settings {
    public function __construct() {
        add_action( 'admin_menu', [ $this, 'add_settings_page' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_action( 'rest_api_init', [ $this, 'register_rest_routes' ] );
    }

    public function add_settings_page() {
        add_options_page(
            'Lead Route Settings',
            'Lead Route',
            'manage_options',
            'lead-route-settings',
            [ $this, 'render_settings_page' ]
        );
    }

    public function render_settings_page() {
        $current_url = get_option( 'lead_route_webhook_url', '' );
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Lead Route Configuration', 'lead-route' ); ?></h1>
            <div id="lead-route-notices"></div>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="lead_route_url"><?php esc_html_e( 'Webhook Endpoint', 'lead-route' ); ?></label></th>
                    <td>
                        <input type="url" id="lead_route_url" class="regular-text" value="<?php echo esc_url( $current_url ); ?>" />
                        <p class="description"><?php esc_html_e( 'Enter the API endpoint (e.g., Zapier) to route new leads.', 'lead-route' ); ?></p>
                    </td>
                </tr>
            </table>
            <button id="lead-route-save" class="button button-primary"><?php esc_html_e( 'Save Settings', 'lead-route' ); ?></button>
        </div>
        <?php
    }

    public function enqueue_assets( $hook ) {
        if ( $hook !== 'settings_page_lead-route-settings' ) {
            return;
        }

        wp_enqueue_script(
            'lead-route-admin-js',
            plugin_dir_url( dirname( dirname( __FILE__ ) ) ) . 'assets/dist/js/admin.min.js',
            [],
            '1.0.0',
            true
        );

        wp_localize_script( 'lead-route-admin-js', 'leadRouteData', [
            'restUrl' => esc_url_raw( rest_url( 'lead-route/v1/settings' ) ),
            'nonce'   => wp_create_nonce( 'wp_rest' ),
        ] );
    }

    public function register_rest_routes() {
        register_rest_route( 'lead-route/v1', '/settings', [
            'methods'             => 'POST',
            'callback'            => [ $this, 'save_settings' ],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            }
        ] );
    }

    public function save_settings( \WP_REST_Request $request ) {
        $url = sanitize_text_field( $request->get_param( 'webhook_url' ) );
        update_option( 'lead_route_webhook_url', esc_url_raw( $url ) );
        return rest_ensure_response( [ 'success' => true, 'message' => 'Settings saved successfully.' ] );
    }
}