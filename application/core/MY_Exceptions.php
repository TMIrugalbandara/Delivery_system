<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Exceptions
 * Overrides CI3 Exceptions to fix Windows backslash path issues (WAMP/XAMPP).
 *
 * IS_CLI is defined by CI3 core AFTER this file is first parsed, so we
 * never reference it directly — we use _is_cli() instead.
 *
 * Also overrides show_exception() which CI3 calls for uncaught Exceptions —
 * this avoids the mixed-slash path bug in the parent class on Windows.
 */
class MY_Exceptions extends CI_Exceptions
{
    /**
     * Safe CLI detector — avoids "Undefined constant IS_CLI" on Windows.
     * Falls back to PHP's own STDIN check if CI hasn't defined it yet.
     */
    protected function _is_cli()
    {
        if (defined('IS_CLI')) {
            return IS_CLI;
        }
        return (PHP_SAPI === 'cli' || defined('STDIN'));
    }

    /**
     * Normalize a path: replace ALL backslashes, ensure single trailing slash.
     */
    protected function _norm($path)
    {
        return rtrim(str_replace('\\', '/', $path), '/') . '/';
    }

    /**
     * Load an error template safely, with a raw HTML fallback.
     */
    protected function _render($template, $vars = array(), $status_code = 500)
    {
        $base   = $this->_norm(config_item('error_views_path'));
        $prefix = $this->_is_cli() ? 'cli/' : 'html/';
        $path   = $base . $prefix . $template . '.php';

        if (file_exists($path)) {
            extract($vars);
            ob_start();
            include $path;
            return ob_get_clean();
        }

        // Hard fallback — plain output so the app never white-screens
        if ($this->_is_cli()) {
            return implode("\n", array_map('strval', $vars)) . "\n";
        }
        $out  = '<!DOCTYPE html><html><head><meta charset="UTF-8">';
        $out .= '<title>Error ' . (int)$status_code . ' — KOTAXI</title></head><body>';
        $out .= '<h2 style="font-family:sans-serif;color:#c0392b">Application Error</h2>';
        foreach ($vars as $k => $v) {
            $out .= '<p style="font-family:sans-serif"><strong>' . htmlspecialchars((string)($k ?? '')) . ':</strong> '
                  . htmlspecialchars((string)$v) . '</p>';
        }
        $out .= '</body></html>';
        return $out;
    }

    // ── show_error ────────────────────────────────────────────
    public function show_error($heading, $message, $template = 'error_general', $status_code = 500)
    {
        @http_response_code($status_code);
        $vars = array(
            'heading' => $heading,
            'message' => is_array($message) ? implode('<br>', $message) : $message,
        );
        echo $this->_render($template, $vars, $status_code);
        exit((int)$status_code);
    }

    // ── show_404 ──────────────────────────────────────────────
    public function show_404($page = '', $log_error = TRUE)
    {
        if ($log_error) {
            log_message('error', '404 Page Not Found --> ' . $page);
        }
        @http_response_code(404);
        $vars = array(
            'heading' => '404 Page Not Found',
            'message' => 'The page you requested was not found: ' . htmlspecialchars((string)($page ?? '')),
        );
        echo $this->_render('error_404', $vars, 404);
        exit(4);
    }

    // ── show_exception ────────────────────────────────────────
    /**
     * Called by CI3 for uncaught Exceptions.
     * The parent builds its path using DIRECTORY_SEPARATOR which is '\' on
     * Windows, causing the mixed-slash "Failed opening" error.
     * We intercept here and use our normalised _render() instead.
     *
     * @param  Exception|Throwable $exception
     */
    public function show_exception($exception)
    {
        $config = function_exists('config_item') ? config_item('error_views_path') : '';

        // Log it
        $message = $exception->getMessage();
        log_message('error', 'Uncaught Exception: ' . get_class($exception) . ': ' . $message);

        @http_response_code(500);

        $vars = array(
            'type'    => get_class($exception),
            'message' => $message,
            'filepath'=> str_replace('\\', '/', $exception->getFile()),
            'line'    => $exception->getLine(),
            'trace'   => str_replace('\\', '/', $exception->getTraceAsString()),
        );

        echo $this->_render('error_exception', $vars, 500);
        exit(1);
    }

    // ── show_php_error ────────────────────────────────────────
    public function show_php_error($severity, $message, $filepath, $line)
    {
        $vars = array(
            'severity' => $severity,
            'message'  => $message,
            'filepath' => str_replace('\\', '/', $filepath),
            'line'     => $line,
        );
        echo $this->_render('error_php', $vars);
    }
}
