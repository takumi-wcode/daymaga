<?php

function my_script_init()
{

    // SwiperのCSS
    wp_enqueue_style("swiper-css", get_template_directory_uri() . "/public/css/lb/swiper-bundle.min.css", array(), filemtime(get_theme_file_path('/public/css/lb/swiper-bundle.min.css')), "all");

    // メインのスタイル
    wp_enqueue_style("my-style", get_template_directory_uri() . "/style.css", array(), filemtime(get_theme_file_path('/style.css')), "all");


    // SwiperのJS (script.js より前に読み込む)
    wp_enqueue_script("swiper-js", get_template_directory_uri() . "/public/js/lb/swiper-bundle.min.js", array(), filemtime(get_theme_file_path('/public/js/lb/swiper-bundle.min.js')), true);



    wp_enqueue_script("my-script", get_template_directory_uri() . "/public/js/script.js", array("jquery", "swiper-js",), filemtime(get_theme_file_path('/public/js/script.js')), true); // jQueryも依存に追加推奨

    // AJAX用の情報をJavaScriptに渡す
    wp_localize_script('my-script', 'daymaga_ajax_obj', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('daymaga_sort_nonce') // nonceの作成
    ));
}
add_action("wp_enqueue_scripts", "my_script_init");


// カスタマイズバー非表示
// add_filter('show_admin_bar', '__return_false');


function my_setup()
{
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('html5', array('comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script'));
}
add_action("after_setup_theme", "my_setup");




// 記事PV取得
function getPostViews($postID)
{
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);
    if ($count == '') {
        delete_post_meta($postID, $count_key);
        add_post_meta($postID, $count_key, '0');
        return "0 View";
    }
    return $count . ' Views';
}

// 記事PVカウント
function setPostViews($postID)
{
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);
    if ($count == '') {
        $count = 0;
        delete_post_meta($postID, $count_key);
        add_post_meta($postID, $count_key, '0');
    } else {
        $count++;
        update_post_meta($postID, $count_key, $count);
    }
}
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);


// カテゴリ名とCSSクラスのマッピング関数
if (!function_exists('get_custom_category_tab_class')) {
    function get_custom_category_tab_class($category_name)
    {
        // page-comp.php のクラス定義を参考にマッピング
        // カテゴリ名が日本語なので、直接比較
        switch ($category_name) {
            case '新着情報': // WordPress上の実際のカテゴリ名に合わせる
                return 'u-button-color__blue';
            case 'TIPS':
                return 'u-button-color__green';
            case 'インタビュー':
                return 'u-button-color__purple-2';
            case 'ニュース':
                return 'u-button-color__purple';
            default:
                return ''; // マッチしない場合は追加クラスなし
        }
    }
}

// 指定された順序で表示用のカテゴリリストを取得する関数
if (!function_exists('get_ordered_display_categories')) {
    /**
     * 指定された名前の順序に従って、投稿が存在するカテゴリのリストを取得します。
     *
     * @param array $ordered_names 表示したいカテゴリ名の配列（順序維持）。
     * @return WP_Term[] 指定された順序のカテゴリオブジェクトの配列。
     */
    function get_ordered_display_categories(array $ordered_names): array
    {
        $categories_with_posts = get_categories(array('hide_empty' => true));
        if (empty($categories_with_posts) || empty($ordered_names)) {
            return array();
        }

        $categories_by_name = array_column($categories_with_posts, null, 'name');

        $ordered_categories = array();
        foreach ($ordered_names as $name) {
            if (isset($categories_by_name[$name])) {
                $ordered_categories[] = $categories_by_name[$name];
            }
        }
        return $ordered_categories;
    }
}

// 記事並び替え用のAJAXハンドラ
add_action('wp_ajax_filter_posts_by_sort', 'ajax_filter_posts_by_sort_handler');
add_action('wp_ajax_nopriv_filter_posts_by_sort', 'ajax_filter_posts_by_sort_handler'); // ログインしていないユーザー用

function ajax_filter_posts_by_sort_handler()
{
    // Nonceの検証
    check_ajax_referer('daymaga_sort_nonce', 'nonce');

    // 送信されたデータを取得・サニタイズ
    $sort_criteria = isset($_POST['sort_criteria']) ? sanitize_text_field($_POST['sort_criteria']) : 'newest';
    $category_slug = isset($_POST['category_slug']) ? sanitize_text_field($_POST['category_slug']) : 'all';
    // paged パラメータを受け取る。ソート時はJS側で1を渡す。ページネーションクリック時はそのページ番号。
    $paged = isset($_POST['paged']) ? absint($_POST['paged']) : 1;
    $context = isset($_POST['context']) ? sanitize_text_field($_POST['context']) : 'default';

    $posts_per_page_ajax = 9; // Default
    if ($context === 'home') {
        // For home context, posts_per_page depends on device type for AJAX requests too
        $posts_per_page_ajax = wp_is_mobile() ? 6 : 9;
    }
    // WP_Queryの引数を設定
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => $posts_per_page_ajax,
        'post_status' => 'publish', // 公開済みの記事のみ
        'paged' => $paged,
    );

    // カテゴリスラッグが 'all' でない場合、カテゴリで絞り込む
    if ($category_slug !== 'all') {
        $args['category_name'] = $category_slug;
    }

    // 並び替え条件を設定
    if ($sort_criteria === 'popular') {
        $args['meta_key'] = 'post_views_count'; // functions.phpで定義されている閲覧数用のメタキー
        $args['orderby'] = 'meta_value_num';   // 数値として並び替え
        $args['order'] = 'DESC';               // 降順（多い順）
    } else { // デフォルトは 'newest' (新着順)
        $args['orderby'] = 'date';
        $args['order'] = 'DESC';
    }

    $query = new WP_Query($args);
    $modifier_class_ajax = '';
    if ($context === 'home') {
        $modifier_class_ajax = '--home';
    }
    ob_start(); // 出力バッファリング開始

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            get_template_part('template-parts/content-card-all-posts', null, ['additional_classes' => $modifier_class_ajax]);
        }
        // wp_reset_postdata(); // AJAXレスポンス生成後、最後にまとめて実行
    } else {
        echo '<p class="p-all-post__no-posts">該当する記事が見つかりませんでした。</p>';
    }
    $html_output = ob_get_clean(); // バッファの内容を取得し、バッファをクリーンにする

    // ページネーションHTMLの生成
    $pagination_html = '';
    if ($query->max_num_pages > 1) { // 複数ページある場合のみページネーションを生成
        // paginate_links に渡す引数を調整
        $pagination_args_ajax = array(
            'base'         => '%_%', // JavaScriptでURLを制御するため、ここではダミーまたは実際のURL構造に合わせる
            'format'       => '?paged=%#%', // ページ番号のフォーマット
            'total'        => $query->max_num_pages,
            'current'      => $paged,
            'mid_size'     => 4,
            'prev_text'    => '<span class="c-pagination__prev"><span></span></span>',
            'next_text'    => '<span class="c-pagination__next"><span></span></span>',
            'show_all'     => false,
            'end_size'     => 1,
            'type'         => 'plain', // HTML文字列として取得
        );
        $pagination_html = paginate_links($pagination_args_ajax);
    }
    wp_reset_postdata(); // クエリの後始末
    wp_send_json_success(array('html' => $html_output, 'pagination' => $pagination_html, 'current_page' => $paged, 'max_pages' => $query->max_num_pages));
}


// モバイル端末かどうかを判定する関数
function mobile_posts_per_page($query)
{
    if (! is_admin() && wp_is_mobile() && $query->is_main_query()) {
        $query->set('posts_per_page', 10); //10件表示
    }
}
add_action('pre_get_posts', 'mobile_posts_per_page');


// タクソノミーの追加
function cptui_register_my_taxes_industry()
{

    /**
     * Taxonomy: 業界.
     */

    $labels = [
        "name" => esc_html__("業界", "custom-post-type-ui"),
        "singular_name" => esc_html__("業界", "custom-post-type-ui"),
    ];


    $args = [
        "label" => esc_html__("業界", "custom-post-type-ui"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => ['slug' => 'industry', 'with_front' => true,],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "show_tagcloud" => false,
        "rest_base" => "industry",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "rest_namespace" => "wp/v2",
        "show_in_quick_edit" => true,
        "sort" => false,
        "show_in_graphql" => false,
    ];
    register_taxonomy("industry", ["post"], $args);
}
add_action('init', 'cptui_register_my_taxes_industry');

function cptui_register_my_taxes_target()
{

    /**
     * Taxonomy: 対象.
     */

    $labels = [
        "name" => esc_html__("対象", "custom-post-type-ui"),
        "singular_name" => esc_html__("対象", "custom-post-type-ui"),
    ];


    $args = [
        "label" => esc_html__("対象", "custom-post-type-ui"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => ['slug' => 'target', 'with_front' => true,],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "show_tagcloud" => false,
        "rest_base" => "target",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "rest_namespace" => "wp/v2",
        "show_in_quick_edit" => true,
        "sort" => false,
        "show_in_graphql" => false,
    ];
    register_taxonomy("target", ["post"], $args);
}
add_action('init', 'cptui_register_my_taxes_target');

function cptui_register_my_taxes_content_type()
{

    /**
     * Taxonomy: 分類.
     */

    $labels = [
        "name" => esc_html__("分類", "custom-post-type-ui"),
        "singular_name" => esc_html__("分類", "custom-post-type-ui"),
    ];


    $args = [
        "label" => esc_html__("分類", "custom-post-type-ui"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => ['slug' => 'content_type', 'with_front' => true,],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "show_tagcloud" => false,
        "rest_base" => "content_type",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "rest_namespace" => "wp/v2",
        "show_in_quick_edit" => true,
        "sort" => false,
        "show_in_graphql" => false,
    ];
    register_taxonomy("content_type", ["post"], $args);
}
add_action('init', 'cptui_register_my_taxes_content_type');


/**
 * 画面幅（デバイス）に応じてコンテンツの出力を制御するショートコード
 *
 *
 * [responsive_shortcode show_on="pc"]PCで表示するコンテンツ[/responsive_shortcode]
 * [responsive_shortcode show_on="mobile"]スマホで表示するコンテンツ[/responsive_shortcode]
 */
function responsive_shortcode_handler($atts, $content = null)
{
    // ショートコードの属性（attributes）のデフォルト値を設定
    $atts = shortcode_atts(
        array(
            'show_on' => 'all', // 'pc' または 'mobile' を指定。デフォルトは 'all' (常に表示)
        ),
        $atts,
        'responsive_shortcode'
    );

    // WordPressの標準関数でモバイルデバイスかどうかを判定
    $is_mobile = wp_is_mobile();
    $show_on = $atts['show_on'];

    // 表示条件を判定
    // 1. PCで表示指定 (show_on="pc") かつ、モバイルではない場合
    $show_on_pc = ($show_on === 'pc' && ! $is_mobile);
    // 2. モバイルで表示指定 (show_on="mobile") かつ、モバイルである場合
    $show_on_mobile = ($show_on === 'mobile' && $is_mobile);

    // 条件に一致した場合
    if ($show_on_pc || $show_on_mobile || $show_on === 'all') {
        // 囲まれたコンテンツを処理して返す
        // これにより、内側にある [your_shortcode] なども正しく展開される
        return do_shortcode($content);
    }

    // 条件に一致しない場合は、何も出力しない（空の文字列を返す）
    return '';
}
// 'responsive_shortcode' という名前で新しいショートコードを登録
add_shortcode('responsive_shortcode', 'responsive_shortcode_handler');
