<?php get_header() ?>

<body>
    <main>
        <div class="p-fv">
            <div class="p-fv__swiper-container">
                <div class="swiper p-fv__swiper">
                    <div class="swiper-wrapper p-fv__swiper-wrapper">
                        <?php
                        $args = array(
                            'post_type' => 'post',
                            'posts_per_page' => 3,
                            'orderby' => 'rand',

                        );
                        $the_query = new WP_Query($args);

                        $slide_posts = array();
                        if ($the_query->have_posts()) {
                            while ($the_query->have_posts()) {
                                $the_query->the_post();
                                // WP_Postオブジェクトを配列に格納
                                $slide_posts[] = $GLOBALS['post'];
                            }
                        }
                        wp_reset_postdata(); // WP_Queryのループの後でリセット

                        // スライドを2周させるために配列を結合 (A,B,C,A,B,Cの順にする)
                        $slides_to_render = array_merge($slide_posts, $slide_posts);

                        if (!empty($slides_to_render)):
                            global $post; // グローバル $post を使用
                            foreach ($slides_to_render as $current_post_object):
                                $post = $current_post_object; // グローバル $post を設定
                                setup_postdata($post); // ポストデータをセットアップ
                        ?>
                                <div class="swiper-slide p-fv__swiper-slide">
                                    <a href="<?php echo esc_url(get_permalink()); ?>" class="p-fv__swiper-card">
                                        <?php if (has_post_thumbnail()): ?>
                                            <?php
                                            $thumbnail_id = get_post_thumbnail_id();
                                            $thumbnail_url = get_the_post_thumbnail_url(null, 'full');
                                            $thumbnail_alt = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
                                            if (empty($thumbnail_alt)) {
                                                $thumbnail_alt = get_the_title();
                                            }
                                            ?>
                                            <div class="p-fv__swiper-card-img"><img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($thumbnail_alt); ?>"></div>
                                        <?php else: ?>
                                            <div class="p-fv__swiper-card-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/No-img.webp'); ?>" alt="no-img" loading="lazy" width="984" height="581"></div>
                                        <?php endif; ?>
                                        <div class="p-fv__swiper-card-body">
                                            <data class="p-fv__swiper-card-data" value="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></data>
                                            <h2 class="p-fv__swiper-card-title"><?php echo esc_html(get_the_title()); ?></h2>
                                            <?php if (has_category()):
                                                $categories = get_the_category();
                                                if (!empty($categories)):
                                                    $first_category = $categories[0];
                                                    $category_name = esc_html($first_category->name);
                                                    $category_slug = esc_attr($first_category->slug);

                                            ?>
                                                    <p class="c-button-cat p-fv__swiper-card-category <?php echo $category_slug; ?>"><?php echo $category_name; ?></p>
                                            <?php
                                                endif;
                                            endif; ?>
                                            <div class="p-fv__swiper-card-tags">
                                                <?php
                                                // 現在の投稿タイプを取得
                                                $post_type = get_post_type(get_the_ID());
                                                // その投稿タイプに登録されている全てのタクソノミーを取得
                                                $all_taxonomies_obj = get_object_taxonomies($post_type, 'objects');
                                                // 表示順番の指定
                                                $taxonomy_priority_order = [
                                                    'target',
                                                    'content_type',
                                                    'industry',
                                                    'post_tag',
                                                ];


                                                if ($all_taxonomies_obj) {
                                                    // タクソノミーを優先順序に基づいてソート
                                                    usort($all_taxonomies_obj, function ($a, $b) use ($taxonomy_priority_order) {
                                                        $pos_a = array_search($a->name, $taxonomy_priority_order);
                                                        $pos_b = array_search($b->name, $taxonomy_priority_order);

                                                        // $a が優先リストにあり、$b がない場合、$a が先
                                                        if ($pos_a !== false && $pos_b === false) return -1;
                                                        // $b が優先リストにあり、$a がない場合、$b が先
                                                        if ($pos_a === false && $pos_b !== false) return 1;
                                                        // 両方とも優先リストにある場合、リスト内の順序で比較
                                                        if ($pos_a !== false && $pos_b !== false) {
                                                            return $pos_a - $pos_b;
                                                        }
                                                        // 両方とも優先リストにない場合、デフォルトの順序（ここではタクソノミー名でソート）
                                                        return strcmp($a->name, $b->name);
                                                    });

                                                    foreach ($all_taxonomies_obj as $taxonomy) {
                                                        // カテゴリーは別途表示しているので、ここでは除外する
                                                        if ($taxonomy->name !== 'category') {
                                                            // 投稿に紐づくタームを取得
                                                            $terms = get_the_terms(get_the_ID(), $taxonomy->name);
                                                            if ($terms && !is_wp_error($terms)) {
                                                                foreach ($terms as $term) {
                                                                    echo '<span class="c-tag-button--m c-card__tag">' . esc_html($term->name) . '</span> ';
                                                                }
                                                            }
                                                        }
                                                    }
                                                } ?>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                        <?php endforeach;
                            wp_reset_postdata();
                        endif; ?>
                    </div>
                </div>
                <div class="p-fv__swiper-button">
                    <div class="p-fv__swiper-button-prev">

                    </div>
                    <div class="p-fv__swiper-button-next">

                    </div>
                </div>
            </div>
        </div>
        <section class="p-new-post">
            <div class="p-new-post__inner l-inner">
                <h2 class="c-title p-new-post__title"><img src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/logo-only.webp'); ?>" alt="logo" loading="lazy" width="104" height="56" />
                    新着記事</h2>
                <div class="p-new-post__cards">
                    <?php
                    $args = array(
                        'post_type' => 'post',
                        'posts_per_page' => 3,
                        'orderby' => 'date',
                        'order' => 'desc',
                    );
                    $the_query = new WP_Query($args);

                    if ($the_query->have_posts()) :
                        while ($the_query->have_posts()):
                            $the_query->the_post();
                    ?>
                            <?php
                            get_template_part('template-parts/content-card', null, array(
                                'additional_classes' => 'p-new-post__card', // 新着記事用のクラス
                                'thumbnail_size' => 'medium', // 新着記事では 'medium' サイズなど
                            ));
                            ?>

                    <?php endwhile;
                        wp_reset_postdata();
                    endif; ?>
                </div>
                <div class="p-new-post__button">
                    <a href="<?php echo esc_url(get_post_type_archive_link('post')); ?>" class="c-button-moreview">もっと見る</a>
                </div>
            </div>
        </section>
        <section class="p-most-read">
            <div class="p-most-read__inner">
                <div class="p-most-read__titles">
                    <h2 class="c-title-white p-most-read__title"><img src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/logo-only-white.webp'); ?>" alt="logo" loading="lazy" width="104" height="56" />
                        よく読まれている記事</h2>
                    <div class="p-article__swiper-button">
                        <div class="p-article__swiper-button-prev">
                        </div>
                        <div class="p-article__swiper-button-next">
                        </div>
                    </div>
                </div>
                <div class="p-article-container">
                    <div class="swiper p-article__swiper">
                        <div class="swiper-wrapper p-article__swiper-wrapper">
                            <?php
                            $args = array(
                                'post_type' => 'post',
                                'meta_key' => 'post_views_count',
                                'orderby' => 'meta_value_num',
                                'posts_per_page' => 5,
                                'order' => 'desc',
                            );
                            $the_query = new WP_Query($args);

                            if ($the_query->have_posts()) :
                                while ($the_query->have_posts()):
                                    $the_query->the_post();
                            ?> <div class="swiper-slide p-article__swiper-slide">
                                        <?php
                                        get_template_part('template-parts/content-card', null, array(
                                            'additional_classes' => 'p-article__swiper__card', // 新着記事用のクラス
                                            'thumbnail_size' => 'medium', // 新着記事では 'medium' サイズなど
                                        ));
                                        ?>
                                    </div>
                            <?php endwhile;
                                wp_reset_postdata();
                            endif; ?>
                        </div>
                    </div>
                    <div class="swiper-pagination p-article__swiper-pagination"></div>
                </div>
            </div>
        </section>
        <!-- 全ての記事 -->
        <?php get_template_part("template-parts/all-post") ?>
        <!--　タグ検索 -->
        <?php get_template_part("template-parts/search-tag") ?>
        <!-- cta -->
        <?php get_template_part("template-parts/cta") ?>

    </main>
    <?php get_footer(); ?>