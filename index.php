<?php

/**
 * Plugin Name: Hello Store
 * Description: A truly amazing plugin for filtering specific words from your site's content.
 * Version: 1.0
 * Author: Michael Appiah
 */

class HelloStore
{
    /** @var string The block name (namespace/block-name) */
    private const BLOCK_NAME = 'experiments-admin/hello-store';

    /** @var string Plugin URL */
    private $plugin_url;

    /** @var string Plugin path */
    private $plugin_path;

    public function __construct()
    {
        $this->plugin_url  = plugin_dir_url(__FILE__);
        $this->plugin_path = plugin_dir_path(__FILE__);

        add_action('init', [$this, 'registerBlock']);
    }

    /**
     * Register the block type and assets.
     * This is public because WordPress calls it via the init hook.
     */
    public function registerBlock(): void
    {
        $this->registerAssets();

        register_block_type(self::BLOCK_NAME, [
            'editor_script'   => 'hello-store-script',
            'editor_style'    => 'hello-store-css',
            'render_callback' => [$this, 'renderHtml']
        ]);
    }

    /**
     * Register scripts and styles for the block.
     * This is private because it’s only used internally.
     */
    private function registerAssets(): void
    {
        $assets_manifest = include $this->plugin_path . 'build/index.asset.php';

        wp_register_style(
            'hello-store-css',
            $this->plugin_url . 'build/index.css',
            [],
            $assets_manifest['version']
        );

        wp_register_script(
            'hello-store-script',
            $this->plugin_url . 'build/index.js',
            array_merge(['wp-blocks', 'wp-element', 'wp-block-editor'], $assets_manifest['dependencies']),
            $assets_manifest['version'],
            true
        );
    }

    /**
     * Render the block HTML on the frontend.
     * Public because WordPress calls it via render_callback.
     */
    public function renderHtml(array $attributes): string
    {
        $hello_text = isset($attributes['hello_text']) ? esc_html($attributes['hello_text']) : '';

        ob_start(); ?>
        <h2 class="hello-store-block">
            <?php echo $hello_text; ?>
        </h2>
<?php
        return ob_get_clean();
    }
}

new HelloStore();
