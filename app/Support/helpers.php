<?php

use App\Support\ViewContract;

if (!function_exists('view_contract')) {
    /**
     * Create a view contract with required keys and defaults.
     *
     * @param array $data The view data (typically get_defined_vars())
     * @param array $required Required keys that must be present
     * @param array $defaults Default values for optional keys
     * @param string|null $viewName Optional view name for error messages
     * @return array Validated and merged data
     */
    function view_contract(array $data, array $required = [], array $defaults = [], ?string $viewName = null): array
    {
        return ViewContract::make($data, $required, $defaults, $viewName);
    }
}
