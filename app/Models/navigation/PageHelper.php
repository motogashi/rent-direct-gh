<?php

class PageHelper
{
    /**
     * Checks if the current page matches the given page name.
     * Commonly used to apply "active" class on nav elements.
     *
     * @param string $setPageName Name of the page (without extension, e.g., 'dashboard')
     * @return string "active" if current page matches, otherwise ""
     */
    public static function isActive($setPageName)
    {
        // Get current PHP filename and split it by '.' to remove the extension
        $current_page = explode(".", basename($_SERVER['PHP_SELF']));

        // Compare the filename (without extension) with the expected page name
        return ($setPageName === $current_page[0]) ? "active" : "";
    }
}