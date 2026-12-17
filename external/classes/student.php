<?php
require_once __DIR__ . '/../../common/student-base.php';
require_once 'config.php';

class CStudent extends CStudentBase {
    // sends the shared key (PORTAL_KEY) to the internal server
    static function portalContext() {
        $key = defined('PORTAL_KEY') ? PORTAL_KEY : '';
        return stream_context_create(['http' => ['header' => $key !== '' ? "X-Portal-Key: $key\r\n" : '']]);
    }
    protected function http_get(string $url): string|false {
        return @file_get_contents($url, false, self::portalContext());
    }
    protected function log(string $msg): void {
        if (logging) {
            $logger = new Log('extdeploy.log');
            $logger->write($msg);
        }
    }
    protected function verify_url(): string  { return verify_url; }
    protected function register_url(): string { return register_url; }
}
