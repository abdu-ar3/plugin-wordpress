<?php
function lpp_register_settings() {
    add_option('lpp_post_count', 5);
    register_setting('lpp_options_group', 'lpp_post_count', 'intval');
}
add_action('admin_init', 'lpp_register_settings');

function lpp_register_options_page() {
    add_options_page('Latest Posts Plugin Enhanced', 'Latest Posts Plugin Enhanced', 'manage_options', 'lpp', 'lpp_options_page');
}
add_action('admin_menu', 'lpp_register_options_page');

function lpp_options_page() {
?>
    <div class="wrap">
        <h2>Latest Posts Plugin Settings</h2>
        <form method="post" action="options.php">
            <?php settings_fields('lpp_options_group'); ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Jumlah postingan yang ditampilkan:</th>
                    <td><input type="number" name="lpp_post_count" value="<?php echo esc_attr(get_option('lpp_post_count', 5)); ?>" min="1" /></td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
        <style>
            .latest-posts-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 20px;
                margin-top: 20px;
            }

            .post-card {
                background-color: #fff;
                padding: 16px;
                border-radius: 12px;
                border: 1px solid #ddd;
                box-shadow: 0 2px 8px rgba(0,0,0,0.05);
                transition: transform 0.2s ease;
            }

            .post-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            }

            .post-card h3 {
                margin: 12px 0 8px;
                font-size: 1.2em;
                color: #0073aa;
            }

            .post-card .date {
                font-size: 0.9em;
                color: #666;
                margin-bottom: 10px;
            }

            .post-card .excerpt {
                font-size: 0.95em;
                color: #333;
            }

            .post-thumb-wrap {
                width: 100%;
                overflow: hidden;
                border-radius: 8px;
                margin-bottom: 10px;
            }

            .post-thumb {
                width: 100%;
                height: auto;
                display: block;
                border-radius: 8px;
            }

            .new-label {
                background: #ff0;
                padding: 2px 6px;
                font-size: 0.75em;
                margin-left: 6px;
                border-radius: 4px;
            }
        </style>
    </div>
<?php
}
