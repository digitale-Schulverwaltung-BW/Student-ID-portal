<?php
require_once __DIR__ . '/../../common/controller-base.php';
require_once 'student.php';

class ExternalController extends ControllerBase {
    private Base $f3;
    private Template $template;

    function __construct() {
        $this->f3       = Base::instance();
        $this->template = new Template;
    }

    protected function getParam(string $name): string {
        return substr((string)($this->f3->get("PARAMS.$name") ?? ''), 0, 256);
    }
    protected function getPost(string $name): string {
        return substr((string)($this->f3->get("POST.$name") ?? ''), 0, 256);
    }
    protected function getConfig(string $key): mixed {
        return match ($key) {
            'require_birthday' => require_birthday,
            'wallet_apple'     => WALLET_USE_APPLE,
            'wallet_google'    => WALLET_USE_GOOGLE,
            'bday_hmac_secret' => BDAY_HMAC_SECRET,
            'school'           => school,
            'apple_pass_url'   => apple_pass_url,
            'privacy_url'      => defined('PRIVACY_URL') ? PRIVACY_URL : '',
            default            => null,
        };
    }
    protected function renderTemplate(string $name, array $vars): void {
        foreach ($vars as $k => $v) $this->f3->set($k, $v);
        echo $this->template->render("templates/$name.html");
    }
    protected function redirect(string $url): never {
        header("Location: $url");
        exit();
    }
    protected function sendBinary(string $data, string $contentType, string $filename): never {
        header("Content-Type: $contentType");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        echo $data;
        exit();
    }
    protected function makeStudent(string $id): CStudent {
        return new CStudent($id, $this->isTeacher());
    }
    protected function isTeacher(): bool {
        return str_contains($_SERVER['REQUEST_URI'], '/LID/');
    }
    protected function controller_http_get(string $url): string|false {
        return @file_get_contents($url, false, CStudent::portalContext());
    }

    // failed birthday attempts are counted in small files in the system temp folder
    private function attemptFile(string $id): string {
        return sys_get_temp_dir() . '/sid-bday-' . hash('sha256', $id);
    }
    protected function failedAttempts(string $id): int {
        $f = $this->attemptFile($id);
        if (!is_file($f)) return 0;
        if (filemtime($f) < time() - 3600) { @unlink($f); return 0; }
        return (int)@file_get_contents($f);
    }
    protected function recordFailedAttempt(string $id): void {
        @file_put_contents($this->attemptFile($id), (string)($this->failedAttempts($id) + 1), LOCK_EX);
    }
    protected function generateCsrfToken(): string {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    protected function validateCsrfToken(): void {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $posted = $this->getPost('_csrf');
        $stored = $_SESSION['csrf_token'] ?? '';
        if (empty($stored) || !hash_equals($stored, $posted)) {
            $this->exit_with_error('Ungültige Anfrage. Bitte laden Sie die Seite neu und versuchen Sie es erneut.');
        }
    }
}
