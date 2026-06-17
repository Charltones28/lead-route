<?php
namespace LeadRoute\Traits;

if ( ! defined( 'ABSPATH' ) ) exit;

trait LoggerTrait {
    protected function log_error( $message ) {
        if ( WP_DEBUG === true ) {
            error_log( '[Lead Route Error] ' . sanitize_text_field( $message ) );
        }
    }
}