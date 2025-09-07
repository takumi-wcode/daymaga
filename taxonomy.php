<?php get_header(); ?>

<div class="p-search">
    <div class="p-search__inner ">
        <?php
        // 現在のクエリ対象オブジェクト（この場合はタームオブジェクト）を取得
        $current_term = get_queried_object();
        $term_name = '';
        if ($current_term && isset($current_term->name)) {
            $term_name = esc_html($current_term->name);
        }
        ?>
        <h2 class="p-search__title">
            <span class="p-search__title-main"><?php echo $term_name; ?></span>
            <span class="p-search__title-sub">の検索結果</span>
        </h2>
        <div class="p-search__cards">
            <?php
            $posts_per_page = 9;
            if (wp_is_mobile()) {
                $posts_per_page = 6;
            }

            // 現在のページ番号を取得 (pagedパラメータがあればそれを、なければ1)
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

            // WP_Query の引数配列を準備
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => $posts_per_page,
                'orderby' => 'date',
                'order' => 'desc',
                'paged' => $paged, // 取得したページ番号をクエリに渡す
            );

            // 現在のタームオブジェクトが存在する場合、tax_query を追加して絞り込む
            if ($current_term && isset($current_term->taxonomy) && isset($current_term->slug)) {
                $args['tax_query'] = array(
                    array(
                        'taxonomy' => $current_term->taxonomy, // 現在のタクソノミースラッグ
                        'field'    => 'slug',                 // タームの指定方法（スラッグ）
                        'terms'    => $current_term->slug,    // 現在のタームスラッグ
                    ),
                );
            }
            $the_query = new WP_Query($args);
            if ($the_query->have_posts()):
                while ($the_query->have_posts()):
                    $the_query->the_post();
                    get_template_part('template-parts/content-card-all-posts', null, ['additional_classes' => "--search"]);
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
        <?php // カスタムクエリの結果に基づいてページネーションを表示
        if ($the_query->max_num_pages > 1) : ?>
            <!-- pagination -->
            <div class="p-search__pagination">
                <?php
                echo paginate_links(
                    array(
                        'total' => $the_query->max_num_pages, // 全ページ数をカスタムクエリから取得
                        'current' => $paged, // 現在のページ番号
                        'end_size' => 1,
                        'mid_size' => 4,
                        'prev-next' => true,
                        'prev_text' => '<span class="c-pagination__prev"><span>',
                        'next_text' => '<span class="c-pagination__next"><span>',
                    )
                );
                ?>

            </div>
        <?php endif; ?>
    </div>

</div>
<?php
// 関連記事クエリの引数を準備
$related_args = array(
    'post_type'      => 'post',
    'posts_per_page' => 5,
    'orderby'        => 'rand', // ランダム表示
);

// tax_query を設定
if ($current_term instanceof WP_Term) {
    $related_args['tax_query'] = array(
        array(
            'taxonomy' => $current_term->taxonomy,
            'field'    => 'term_id',
            'terms'    => $current_term->term_id,
        ),
    );
}

// WP_Queryを実行
$related_posts_query = new WP_Query($related_args);

// 関連記事が1件以上存在する場合のみセクションを表示
if ($related_posts_query->have_posts()) :
?>
    <section class="p-related-articles">
        <div class="p-related-articles__inner">
            <div class="p-related-articles__titles">
                <h2 class="c-title c-title-small p-related-articles__title"><img src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/logo-only.webp'); ?>" alt="logo" loading="lazy" width="104" height="56" />
                    関連記事</h2>
                <div class="p-article__swiper-button">
                    <div class="p-article__swiper-button-prev p-article__swiper-button-prev--blue">
                    </div>
                    <div class="p-article__swiper-button-next p-article__swiper-button-next--blue">
                    </div>
                </div>
            </div>
            <div class="p-article-container p-article-container--related">
                <div class="swiper p-article__swiper">
                    <div class="swiper-wrapper p-article__swiper-wrapper">
                        <?php
                        while ($related_posts_query->have_posts()) : $related_posts_query->the_post();
                        ?><div class="swiper-slide p-article__swiper-slide">
                                <?php
                                get_template_part('template-parts/content-card', null, array(
                                    'additional_classes' => 'p-article__swiper__card',
                                    'thumbnail_size' => 'medium',
                                ));
                                ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <div class="swiper-pagination p-article__swiper-pagination"></div>
            </div>
        </div>
    </section>
<?php
    wp_reset_postdata();
endif;
?>
<?php get_template_part("template-parts/cta") ?>

<?php get_footer(); ?>