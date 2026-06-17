<?php
namespace LeadRoute\API;

if ( ! defined( 'ABSPATH' ) ) exit;

interface ClientInterface {
    public function send_payload( array $data );
}