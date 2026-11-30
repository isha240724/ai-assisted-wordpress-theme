<?php
// Add a simple settings page in the WordPress dashboard.
function ai_theme_add_menu() {
    add_menu_page(
        'AI Theme Settings',
        'AI Theme Settings',
        'manage_options',
        'ai-theme-settings',
        'ai_theme_settings_page'
    );
}
add_action('admin_menu', 'ai_theme_add_menu');

// Register the settings used by the theme.
function ai_theme_register_settings() {
    register_setting('ai_theme_group', 'ai_theme_keywords');
    register_setting('ai_theme_group', 'ai_theme_api_key');
    register_setting('ai_theme_group', 'ai_theme_hero');
    register_setting('ai_theme_group', 'ai_theme_paragraph');
}
add_action('admin_init', 'ai_theme_register_settings');

// Display the settings form.
function ai_theme_settings_page() {
    if (isset($_POST['ai_theme_generate'])) {
        check_admin_referer('ai_theme_generate_action');

        $keywords = sanitize_text_field($_POST['ai_theme_keywords']);
        update_option('ai_theme_keywords', $keywords);

        $api_key = get_option('ai_theme_api_key');

        if (empty($api_key)) {
            echo '<div class="notice notice-error"><p>Please add your API key first.</p></div>';
        } else {
            $prompt = "Create a short homepage hero heading and one friendly paragraph using these keywords: "
                    . $keywords
                    . ". Return only JSON with keys hero and paragraph.";

            $response = wp_remote_post(
                'https://api.openai.com/v1/chat/completions',
                array(
                    'timeout' => 30,
                    'headers' => array(
                        'Authorization' => 'Bearer ' . $api_key,
                        'Content-Type'  => 'application/json'
                    ),
                    'body' => wp_json_encode(array(
                        'model' => 'gpt-4o-mini',
                        'messages' => array(
                            array(
                                'role' => 'system',
                                'content' => 'You write simple website homepage content. Keep it short and clear.'
                            ),
                            array(
                                'role' => 'user',
                                'content' => $prompt
                            )
                        ),
                        'temperature' => 0.7
                    ))
                )
            );

            if (is_wp_error($response)) {
                echo '<div class="notice notice-error"><p>Could not connect to the AI service.</p></div>';
            } else {
                $status = wp_remote_retrieve_response_code($response);
                $body = json_decode(wp_remote_retrieve_body($response), true);

                if ($status === 200 && !empty($body['choices'][0]['message']['content'])) {
                    $content = trim($body['choices'][0]['message']['content']);
                    $content = preg_replace('/^```json\s*|\s*```$/', '', $content);
                    $generated = json_decode($content, true);

                    if (is_array($generated) && !empty($generated['hero']) && !empty($generated['paragraph'])) {
                        update_option('ai_theme_hero', sanitize_text_field($generated['hero']));
                        update_option('ai_theme_paragraph', sanitize_textarea_field($generated['paragraph']));
                        echo '<div class="notice notice-success"><p>Homepage content generated successfully.</p></div>';
                    } else {
                        echo '<div class="notice notice-error"><p>AI returned an unexpected response. Try again.</p></div>';
                    }
                } else {
                    echo '<div class="notice notice-error"><p>AI request failed. Check your API key and try again.</p></div>';
                }
            }
        }
    }
    ?>
    <div class="wrap">
        <h1>AI Theme Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields('ai_theme_group'); ?>
            <table class="form-table">
                <tr>
                    <th><label for="ai_theme_keywords">Keywords</label></th>
                    <td>
                        <input type="text" id="ai_theme_keywords" name="ai_theme_keywords"
                            value="<?php echo esc_attr(get_option('ai_theme_keywords')); ?>"
                            class="regular-text" />
                        <p class="description">Enter a few words about your website.</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="ai_theme_api_key">AI API Key</label></th>
                    <td>
                        <input type="password" id="ai_theme_api_key" name="ai_theme_api_key"
                            value="<?php echo esc_attr(get_option('ai_theme_api_key')); ?>"
                            class="regular-text" autocomplete="new-password" />
                    </td>
                </tr>
            </table>
            <?php submit_button('Save Settings'); ?>
        </form>

        <hr>
        <h2>Generate Homepage Content</h2>
        <form method="post">
            <?php wp_nonce_field('ai_theme_generate_action'); ?>
            <input type="hidden" name="ai_theme_generate" value="1">
            <?php submit_button('Generate with AI', 'primary'); ?>
        </form>
    </div>
    <?php
}

// Add a small setup note on theme activation.
function ai_theme_setup() {
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'ai_theme_setup');
