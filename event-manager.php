<?php
/* Plugin : Event Manager */

if (!defined('ABSPATH')) exit;


add_action('init', function () {

    register_post_type('event', [
        'label' => __('Events', 'event-manager'),
        'public' => true,
        'has_archive' => true,
        'rewrite' => ['slug' => 'events'],
        'menu_icon' => 'dashicons-calendar',
        'supports' => ['title', 'editor', 'thumbnail'],
        'show_in_rest' => true,
       ]);

    register_taxonomy('event_type', 'event', [
        'label' => __('Event Types', 'event-manager'),
        'hierarchical' => true,
        'show_in_rest' => true,
        ]);

});


 

add_action('add_meta_boxes', function () {

        add_meta_box('event_details', __('Event Details', 'event-manager'), function ($post) {

        $date = get_post_meta($post->ID, '_event_date', true);
         $location = get_post_meta($post->ID, '_event_location', true);

        wp_nonce_field('save_event_meta', 'event_meta_nonce');

        echo '<p><input type="date" name="event_date" value="' . esc_attr($date) . '" /></p>';
        echo '<p><input type="text" name="event_location" value="' . esc_attr($location) . '" placeholder="Location" style="width:100%;" /></p>';
  }, 'event');

});

add_action('save_post', function ($post_id) {

    if (!isset($_POST['event_meta_nonce']) || !wp_verify_nonce($_POST['event_meta_nonce'], 'save_event_meta')) return;

      if (isset($_POST['event_date'])) {
         update_post_meta($post_id, '_event_date', sanitize_text_field($_POST['event_date']));
     }

       if (isset($_POST['event_location'])) {
        update_post_meta($post_id, '_event_location', sanitize_text_field($_POST['event_location']));
    }

});

 

add_filter('manage_event_posts_columns', function ($cols) {
       $cols['event_date'] = __('Date', 'event-manager');
    $cols['event_location'] = __('Location', 'event-manager');
    return $cols;
});

add_action('manage_event_posts_custom_column', function ($col, $id) {

    if ($col === 'event_date') {
        echo esc_html(get_post_meta($id, '_event_date', true)); }

    if ($col === 'event_location') {
        echo esc_html(get_post_meta($id, '_event_location', true)); }

}, 10, 2);


add_shortcode('events_list', function ($atts) {

    $type = isset($_GET['type']) ? sanitize_text_field($_GET['type']) : '';
     $from = isset($_GET['from']) ? sanitize_text_field($_GET['from']) : '';
    $to = isset($_GET['to']) ? sanitize_text_field($_GET['to']) : '';
    $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

    $args = [
        'post_type' => 'event',
        'posts_per_page' => 10,
        's' => $search
    ];

    if ($type) {
        $args['tax_query'] = [
            [
            'taxonomy' => 'event_type',
             'field' => 'slug',
             'terms' => $type
            ]
        ];
    }

    if ($from || $to) {
        $args['meta_query'] = [
            [
                'key' => '_event_date',
                'compare' => 'BETWEEN',
                'value' => [$from, $to],
                'type' => 'DATE'
            ]
        ];
    }

    $q = new WP_Query($args);

    ob_start();

    echo '<form method="get">
        <input type="text" name="s" placeholder="Search">
        <input type="text" name="type" placeholder="Type">
        <input type="date" name="from">
        <input type="date" name="to">
        <button>Filter</button>  </form>';

    while ($q->have_posts()) {
        $q->the_post();
        echo '<div>';
        echo '<h3>' . get_the_title() . '</h3>';
        echo '<p>' . get_post_meta(get_the_ID(), '_event_date', true) . '</p>';
        echo '</div>';
    }

    wp_reset_postdata();

    return ob_get_clean();
});

 
 
add_action('init', function () {

    if (isset($_POST['rsvp_event'])) {

        if (!isset($_POST['rsvp_nonce']) || !wp_verify_nonce($_POST['rsvp_nonce'], 'rsvp_action')) return;

        $event_id = intval($_POST['event_id']);
        $count = (int) get_post_meta($event_id, '_rsvp_count', true);

        update_post_meta($event_id, '_rsvp_count', $count + 1);

    }

});

  

add_action('publish_event', function ($post_id) {

    wp_mail(get_option('admin_email'), __('New Event Published', 'event-manager'), get_the_title($post_id));

});

 
add_action('save_post_event', function ($post_id) {
    wp_mail(get_option('admin_email'), 'Event Updated', get_the_title($post_id));
});

 

add_action('rest_api_init', function () {

    register_rest_route('event/v1', '/events', [
        'methods' => 'GET',
        'callback' => function () {
            return get_posts(['post_type' => 'event']);
        }
    ]);

});

 

function em_get_events_cached() {

    $data = get_transient('em_events');

    if (!$data) {
        $data = get_posts(['post_type' => 'event']);
        set_transient('em_events', $data, 60);
    }

    return $data;
}

 

add_action('save_post_event', function () {
    delete_transient('em_events');
});

 

add_filter('template_include', function ($template) {

    if (is_singular('event')) {
        return plugin_dir_path(__FILE__) . 'templates/single-event.php';
      }

    if (is_post_type_archive('event')) {
        return plugin_dir_path(__FILE__) . 'templates/archive-event.php';
    }

  return $template;

});



add_action('plugins_loaded', function () {
    load_plugin_textdomain('event-manager', false, dirname(plugin_basename(__FILE__)) . '/languages');
});