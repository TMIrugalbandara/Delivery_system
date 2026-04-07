<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Loader
 * Extends CI3 Loader to normalize path separators on Windows (WAMP/XAMPP).
 * This fixes the "Failed to open stream: No such file or directory" error
 * caused by Windows mixing backslashes into view paths.
 */
class MY_Loader extends CI_Loader
{
    /**
     * Internal CI view loader — normalize path separators before processing
     */
    protected function _ci_load($_ci_data)
    {
        // If a view file is being loaded, normalize the path
        if (isset($_ci_data['_ci_view'])) {
            // Replace any accidental backslashes with forward slashes
            $_ci_data['_ci_view'] = str_replace('\\', '/', $_ci_data['_ci_view']);
        }

        // If a direct file path is being loaded, normalize it too
        if (isset($_ci_data['_ci_path']) && $_ci_data['_ci_path'] !== '') {
            $_ci_data['_ci_path'] = str_replace('\\', '/', $_ci_data['_ci_path']);
        }

        return parent::_ci_load($_ci_data);
    }

    /**
     * view() — also normalize view name before passing to parent
     */
    public function view($view, $vars = array(), $return = FALSE)
    {
        $view = str_replace('\\', '/', $view);
        return parent::view($view, $vars, $return);
    }
}
