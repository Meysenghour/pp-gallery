<?php
/*
Plugin Name: PP Feature Gallery
Description: Dynamic Feature Gallery Meta Box with Media Library, Autoplay & Thumbnail Grid for Posts.
Version: 1.0
Author: PP Custom
*/

if (!defined('ABSPATH')) exit;

// Add Meta Box
add_action('add_meta_boxes', function () {
    add_meta_box(
        'pp_feature_gallery',
        'Feature Gallery (Media Library)',
        'pp_feature_gallery_callback',
        'post',
        'normal',
        'high'
    );
});

// Enqueue Media + Scripts
add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook !== 'post.php' && $hook !== 'post-new.php') return;
    wp_enqueue_media();
    wp_enqueue_script('pp-gallery-admin', plugin_dir_url(__FILE__) . 'pp-gallery.js', array('jquery'), time(), true);
    wp_enqueue_style('pp-gallery-admin-css', plugin_dir_url(__FILE__) . 'pp-gallery.css');
});

// Meta Box HTML
function pp_feature_gallery_callback($post) {
    $gallery = get_post_meta($post->ID, '_pp_feature_gallery', true);
    ?>
    <div id="pp-gallery-container">
        <button type="button" class="button button-primary" id="pp-add-gallery">
            + Add Images (Media Library)
        </button>

        <input type="hidden" id="pp-gallery-data" name="pp_gallery_data" value='<?php echo esc_attr($gallery); ?>'>

        <div id="pp-gallery-preview"></div>

        <div class="pp-feature-gallery">
            <div class="pp-main-image">
                <img id="pp-active-image" src="" />
                <div class="pp-controls">
                    <button type="button" id="pp-pause">Pause</button>
                    <button type="button" id="pp-play" style="display:none;">Continue</button>
                </div>
            </div>
            <div class="pp-grid" id="pp-grid"></div>
        </div>
    </div>
    <?php
}

// Save Data
add_action('save_post', function ($post_id) {
    if (array_key_exists('pp_gallery_data', $_POST)) {
        update_post_meta(
            $post_id,
            '_pp_feature_gallery',
            sanitize_text_field($_POST['pp_gallery_data'])
        );
    }
});

// Frontend Display (Auto insert before content)
add_filter('the_content', function ($content) {
    if (!is_singular('post')) return $content;

    $gallery = get_post_meta(get_the_ID(), '_pp_feature_gallery', true);
    if (!$gallery) return $content;

    $images = json_decode($gallery, true);
    if (!$images) return $content;

    ob_start();
    ?>
    <div class="pp-feature-gallery">
        <div class="pp-main-image">
            <img id="pp-active-image" src="<?php echo esc_url($images[0]); ?>" />
            <div class="pp-controls">
                <button id="pp-pause">Pause</button>
                <button id="pp-play" style="display:none;">Continue</button>
            </div>
        </div>
        <div class="pp-grid">
            <?php foreach ($images as $i => $img): ?>
                <img src="<?php echo esc_url($img); ?>" class="pp-thumb <?php echo $i==0?'active':''; ?>">
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean() . $content;
});