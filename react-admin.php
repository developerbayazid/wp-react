<?php
/**
 * Plugin Name: React Admin
 * Description: React based admin panel for wordpress
 * Author: Bayazid Hasan
 * Author Uri: https://github.com/developerbayazid
 */


final class React_Admin {

    public function __construct()
    {
        add_action('admin_menu', function(){
            add_menu_page(
                'React Admin',
                'React Admin', 
                'manage_options',
                'react-admin-vite',
                [$this, 'render_admin_panel_react'],
                '',
                4
            );
        });

        add_action('admin_enqueue_scripts', [$this, 'load_scripts']);
        add_action('admin_head', [$this, 'react_preamble']);
    }

    public function react_preamble()
    {
        ?>
            <script type="module">
                import RefreshRuntime from 'http://localhost:5174/@react-refresh'
                RefreshRuntime.injectIntoGlobalHook(window)
                window.$RefreshReg$ = () => {}
                window.$RefreshSig$ = () => (type) => type
                // window.__vite_plugin_react_preamble_installed__ = true
            </script>
        <?
    }

    public function load_scripts($hook)
    {
        if ($hook !== 'toplevel_page_react-admin-vite') {
            return;
        }
        wp_enqueue_script_module(
            'react-admin-vite-js',
            'http://localhost:5174/src/main.jsx',
            [],
            time()
        );
    }

    public function share_data(){
        ?>
            <script>
                const react_ajax_url = '<?php echo admin_url('admin-ajax.php') ?>'
            </script>
        <?
    }

    public function render_admin_panel_react()
    {
        ?>
            <div class="wrap">
                <div id="root"></div>
            </div>
        <?
    }

}

new React_Admin();