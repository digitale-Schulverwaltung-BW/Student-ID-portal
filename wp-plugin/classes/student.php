<?php
require_once plugin_dir_path(__FILE__) . '../common/student-base.php';

class CStudent extends CStudentBase {
    function __construct(string $newID, bool $isTeacher = false) {
        parent::__construct($newID, $isTeacher);
    }
    // sends the shared key (sid_portal_key) to the internal server
    static function portalHeaders(): array {
        $key = (string) get_option('sid_portal_key', '');
        return $key !== '' ? ['X-Portal-Key' => $key] : [];
    }
    protected function http_get(string $url): string|false {
        $result = wp_remote_get($url, ['timeout' => 30, 'headers' => self::portalHeaders()]);
        return is_wp_error($result) ? false : wp_remote_retrieve_body($result);
    }
    protected function log(string $msg): void {
        if (defined('WP_DEBUG') && WP_DEBUG) error_log('[StudentID] ' . $msg);
    }
    protected function verify_url(): string {
        return rtrim(get_option('sid_internal_server', ''), '/') . '/internal/verify/';
    }
    protected function register_url(): string {
        return rtrim(get_option('sid_internal_server', ''), '/') . '/internal/register/';
    }
}
