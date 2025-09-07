<?php get_header(); ?>
<?php
// 記事のビュー数を更新(ログイン中・クローラーは除外)
if (!is_user_logged_in() && !is_robots()) {
    setPostViews(get_the_ID());
}
?>

<section class="p-article">
    <div class="p-article__inner">
        <?php if (have_posts()):
            while (have_posts()) :
                the_post(); ?>
                <?php $categories = get_the_category(); ?>
                <div class="p-article__contents">
                    <div class="p-article__date"><span>公開日</span> <data value="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></data></div>

                    <?php if (!empty($categories)) :
                        $first_category = $categories[0];
                        $category_name = esc_html($first_category->name);
                        $category_slug = esc_attr($first_category->slug); ?>
                        <div class="c-button-cat p-article__categories <?php echo   $category_slug; ?>"><?php echo $category_name;  ?> </div>
                    <?php endif ?>
                    <h1 class="p-article__title"><?php the_title(); ?></h1>
                    <?php if (has_post_thumbnail()): ?>
                        <div class="p-article__img">
                            <?php
                            the_post_thumbnail('full');
                            ?>
                        </div>
                    <?php else: ?>
                        <div class="p-article__img"><img src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/No-img.webp'); ?>" alt="画像がありません" loading="lazy"></div>
                    <?php endif; ?>
                    <div class="p-article__body js-expandable-content">
                        <?php the_content(); ?>
                    </div>
                    <div class="p-article__tag">
                        <?php

                        $post_type = get_post_type(get_the_ID());
                        $taxonomies = get_object_taxonomies($post_type, 'objects');
                        $terms_to_display = [];

                        if ($taxonomies) {
                            // 表示順番の指定
                            $taxonomy_priority_order = [
                                'target',
                                'content_type',
                                'industry',
                                'post_tag',
                            ];

                            // タクソノミーを優先順序に基づいてソート
                            usort($taxonomies, function ($a, $b) use ($taxonomy_priority_order) {
                                $pos_a = array_search($a->name, $taxonomy_priority_order);
                                $pos_b = array_search($b->name, $taxonomy_priority_order);

                                if ($pos_a !== false && $pos_b === false) return -1;
                                if ($pos_a === false && $pos_b !== false) return 1;
                                if ($pos_a !== false && $pos_b !== false) {
                                    return $pos_a - $pos_b;
                                }
                                return strcmp($a->name, $b->name);
                            });

                            foreach ($taxonomies as $taxonomy) {
                                // 'category' は除外
                                if ($taxonomy->name === 'category') {
                                    continue;
                                }
                                // タームを取得
                                $terms = get_the_terms(get_the_ID(), $taxonomy->name);

                                if ($terms && !is_wp_error($terms)) {
                                    // 取得したタームを一つの配列にまとめる
                                    $terms_to_display = array_merge($terms_to_display, $terms);
                                }
                            }
                        }

                        // タームが1つ以上存在する場合にのみ表示
                        if (!empty($terms_to_display)) :
                        ?>
                            <p class="p-article__tag-label">この記事のタグ</p>
                            <ul class="p-article__tag-list">
                                <?php foreach ($terms_to_display as $term) : ?>
                                    <li class="p-article__tag-item"><a href="<?php echo esc_url(get_term_link($term)); ?>" class="c-tag-button--m p-article__tag-link"><?php echo esc_html($term->name); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
        <?php endwhile;
        endif; ?>
    </div>
</section>


<section class="p-related-articles ">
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
                    // 現在の投稿IDを取得
                    $current_post_id = get_the_ID();
                    // 現在の投稿が属するカテゴリを取得
                    $categories = get_the_category($current_post_id);
                    $category_ids = array();
                    if (!empty($categories)) {
                        foreach ($categories as $category) {
                            $category_ids[] = $category->term_id;
                        }
                    }

                    $args = array(
                        'post_type'      => 'post',
                        'posts_per_page' => 5,
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                        'post__not_in'   => array($current_post_id),
                    );

                    // カテゴリが取得できた場合、同じカテゴリの記事を優先的に表示
                    if (!empty($category_ids)) {
                        $args['category__in'] = $category_ids;
                    }
                    // WP_Queryを実行
                    $related_posts_query = new WP_Query($args);

                    if ($related_posts_query->have_posts()) :
                        while ($related_posts_query->have_posts()) : $related_posts_query->the_post();
                    ?><div class="swiper-slide p-article__swiper-slide">
                                <?php
                                get_template_part('template-parts/content-card', null, array(
                                    'additional_classes' => 'p-article__swiper__card --single',
                                    'thumbnail_size' => 'medium',
                                ));
                                ?>
                            </div>
                            <?php endwhile;
                        wp_reset_postdata();
                    else:
                        // 関連記事が見つからなかった場合のフォールバック
                        $fallback_args = array(
                            'post_type'      => 'post',
                            'posts_per_page' => 5,
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                            'post__not_in'   => array($current_post_id),
                        );
                        $fallback_query = new WP_Query($fallback_args);
                        if ($fallback_query->have_posts()) :
                            while ($fallback_query->have_posts()) : $fallback_query->the_post();
                            ?><div class="swiper-slide p-article__swiper-slide">
                                    <?php
                                    get_template_part('template-parts/content-card', null, array(
                                        'additional_classes' => 'p-article__swiper__card',
                                        'thumbnail_size' => 'medium',
                                    ));
                                    ?>
                                </div>
                    <?php endwhile;
                            wp_reset_postdata();
                        endif;
                    endif; ?>
                </div>
            </div>
            <div class="swiper-pagination p-article__swiper-pagination"></div>
        </div>
    </div>
</section>
<?php get_template_part("template-parts/cta") ?>

<?php get_footer(); ?>