<?php

namespace App\Support;

use RuntimeException;

class ViewContract
{
    /**
     * Validate and merge view data with contracts.
     *
     * @param array $data The data passed to the view
     * @param array $required Required keys that must be present
     * @param array $defaults Default values for optional keys
     * @param string|null $viewName Optional view name for better error messages
     * @return array Merged data with defaults applied
     * @throws RuntimeException In local/testing when required keys are missing
     */
    public static function make(array $data, array $required = [], array $defaults = [], ?string $viewName = null): array
    {
        // Merge first (so defaults can satisfy required keys)
        $merged = array_merge($defaults, $data);

        // Only enforce in local and testing environments
        if (self::shouldEnforce()) {
            $missing = array_diff($required, array_keys($merged));

            if (!empty($missing)) {
                $view = $viewName ?? self::detectCallingView();
                $controller = self::detectCallingController();

                throw new RuntimeException(
                    sprintf(
                        "View contract violation in '%s'%s. Missing required keys: [%s]",
                        $view,
                        $controller ? " (called from {$controller})" : '',
                        implode(', ', $missing)
                    )
                );
            }
        }

        return $merged;
    }

    /**
     * Check if contract enforcement should be active.
     */
    private static function shouldEnforce(): bool
    {
        return in_array(app()->environment(), ['local', 'testing']);
    }

    /**
     * Detect the calling view file from the stack trace.
     */
    private static function detectCallingView(): string
    {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);

        foreach ($trace as $frame) {
            if (isset($frame['file']) && str_contains($frame['file'], 'resources/views')) {
                return str_replace(
                    [base_path('resources/views/'), '.blade.php'],
                    ['', ''],
                    $frame['file']
                );
            }

            if (isset($frame['file']) && str_contains($frame['file'], 'storage/framework/views')) {
                return 'compiled-view';
            }
        }

        return 'unknown-view';
    }

    /**
     * Detect the calling controller from the stack trace.
     */
    private static function detectCallingController(): ?string
    {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);

        foreach ($trace as $frame) {
            if (
                isset($frame['class'], $frame['function'])
                && str_contains($frame['class'], 'Controller')
            ) {
                return $frame['class'] . '::' . $frame['function'];
            }
        }

        return null;
    }
}
