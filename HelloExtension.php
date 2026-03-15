<?php
/**
 * Hello Extension for Jankx Theme Framework
 *
 * @package Jankx\Extensions
 */

namespace Jankx\Extensions;

use Jankx\Extensions\AbstractExtension;

class HelloExtension extends AbstractExtension
{
    /**
     * Initialize the extension
     */
    public function init(): void
    {
        // Initialization logic if any
    }

    /**
     * Register hooks for the extension
     */
    public function register_hooks(): void
    {
        // Hook into WordPress
        add_action('wp_footer', [$this, 'sayHelloInFooter']);
        add_action('admin_notices', [$this, 'showAdminNotice']);
    }

    /**
     * Output a message in the site footer
     */
    public function sayHelloInFooter()
    {
        echo "\n<!-- Hello from Jankx Hello Extension! -->\n";
        echo "<div style='display:none'>Jankx Hello Extension is active.</div>\n";
    }

    /**
     * Show a welcome notice in the WordPress admin
     */
    public function showAdminNotice()
    {
        ?>
        <div class="notice notice-info is-dismissible">
            <p><strong><?php _e('Jankx Hello Extension', 'jankx'); ?>:</strong> <?php _e('Greetings from your newly created extension! It is successfully loaded.', 'jankx'); ?></p>
        </div>
        <?php
    }
}
