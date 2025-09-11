<?php



function register_mft_menus (){
    register_nav_menus(array(
    'mft_menus' => 'منوی اصلی'
));
}



add_action( 'init', 'register_mft_menus');

function my_theme_setup() {
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'my_theme_setup' );



if (function_exists('register_sidebar')) {

    $sidebar1 = [
    'name'=> 'ساید بار اول',
    'id'=> 'sidebar-1',
    'description'=> 'ساید بار اول',
    'before_widget'=> '<section class="sidebar">',  
    'after_widget'=> '</section>',  
    'before_title'=> '<h3 class="sidebarTitle">',  
    'after_title'=> '</h3>',  
    ];

    $sidebar2 = [
    'name'=> 'تبلیغات تصویری',
    'id'=> 'sidebar-2',
    'description'=> 'تبلیغات تصویری',
    'before_widget'=> '<section class="sidebarCommImg">',  
    'after_widget'=> '</section>',  
    'before_title'=> '<h3 class="sidebarTitle">',  
    'after_title'=> '</h3>',  
    ];

    $footer1 = [
    'name'=> 'فوتر راست',
    'id'=> 'footer-1',
    'description'=> 'فوتر راست',
    'before_widget'=> '<section class="footerItem">',  
    'after_widget'=> '</section>', 
    'before_title'=> '<h4 class="footerTitle">', 
    'after_title'=> '</h4>',
    ];

    $footer2 = [
    'name'=> 'فوتر وسط',
    'id'=> 'footer-2',
    'description'=> 'فوتر وسط',
    'before_widget'=> '<section class="footerItem">',  
    'after_widget'=> '</section>', 
    'before_title'=> '<h4 class="footerTitle">', 
    'after_title'=> '</h4>',
    ];

    $footer3 = [
    'name'=> 'فوتر چپ',
    'id'=> 'footer-3',
    'description'=> 'فوتر چپ',
    'before_widget'=> '<section class="footerItem">',  
    'after_widget'=> '</section>', 
    'before_title'=> '<h4 class="footerTitle">', 
    'after_title'=> '</h4>',
    ];

    register_sidebar($sidebar1);
    register_sidebar($sidebar2);
    register_sidebar($footer1);
    register_sidebar($footer2);
    register_sidebar($footer3);
}



function mft_download_post_type() {
    $labels = array (
        'name' => 'دانلودها',
        'singular_name' => 'دانلود',
        'add_new_item' => 'افزودن دانلود جدید',
        'add_item' => 'افزودن جدید',
    );
    $args = [
        'labels' => $labels,
        'public' => true,
        'rewrite' => array ('slug' => 'download'),
        'has_archive' => true,
        'hierarchical' => true,
        'supports' => array('title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments', 'custom-fields'),
        'taxonomies' => array ('downloads', 'post_tag'),
    ];
    register_post_type( 'download', $args );
}
add_action( 'init', 'mft_download_post_type');



function mft_downloads_taxonomies() {
    $labels = [
        'name' => 'دسته‌های دانلود',
        'singular_name' => 'دسته دانلود',
        'parent_item' => 'دسته مادر',
        'add_new' => 'افزودن جدید',
        'add_new_item' => 'افزودن دسته جدید',
    ];
    $args = [
        'labels' => $labels,
        'hierarchical' => true,
        'rewrite' => array ('slug' => 'download'),
        'show_admin_column' => true,
    ];
    register_taxonomy( 'downloads', array('download'), $args );
}
add_action('init','mft_downloads_taxonomies');



function mft_filter_search($query) {
    if ($query->is_search && $query->is_main_query() && !is_admin()) {
        $query->set('post_type', 'download');
    }
    return $query;
}
add_action('pre_get_posts', 'mft_filter_search');



function mft_filter_term($query) {
    if ($query->is_main_query() && !is_admin() && is_tax()) {
        $query->set('post_type', 'download');
    }
    return $query;
}
add_action('pre_get_posts', 'mft_filter_term');



function unset_url_fields ($fields) {
    if (isset ($fields ['url'])) {
        unset ($fields ['url']);
    }
    return $fields;
}
add_filter( 'comment_form_default_fields', 'unset_url_fields' );



function unset_email_fields ($fields) {
    if (isset ($fields ['email'])) {
        unset ($fields ['email']);
    }
    return $fields;
}
add_filter( 'comment_form_default_fields', 'unset_email_fields' );



function set_view_field() {
    if (is_single ()) {
        global $post;
        $count = 1;
        $view_count = get_post_meta( $post -> ID, 'view', true );
        if ($view_count) {
            $count = $view_count +1;
        }
        update_post_meta( $post->ID, 'view', $count );
    }
}
add_action( 'wp_head', 'set_view_field' );







?>