<?php
namespace LeadRoute\API;

use LeadRoute\Traits\LoggerTrait;

if ( ! defined( 'ABSPATH' ) ) exit;

class WebhookClient implements ClientInterface {
    use LoggerTrait;

    public function __construct() {
        // Hook into user registration to trigger the webhook
        add_action( 'user_register', [ $this, 'handle_new_user' ] );
    }

    public function handle_new_user( $user_id ) {
        $user_info = get_userdata( $user_id );
        
        $payload = [
            'email'      => $user_info->user_email,
            'first_name' => $user_info->first_name,
            'source'     => 'Lead Route WP',
        ];

        $this->send_payload( $payload );
    }

    public function send_payload( array $data ) {
        $webhook_url = get_option( 'lead_route_webhook_url' );

        if ( empty( $webhook_url ) ) {
            $this->log_error( 'Webhook URL is not configured.' );
            return false;
        }

        $response = wp_remote_post( esc_url_raw( $webhook_url ), [
            'body'    => wp_json_encode( $data ),
            'headers' => [ 'Content-Type' => 'application/json' ],
            'timeout' => 15,
        ]);

        if ( is_wp_error( $response ) ) {
            $this->log_error( $response->get_error_message() );
            return false;
        }

        return true;
    }
}