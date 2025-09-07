<?php
$additional_classes = isset($args['additional_classes']) ? esc_attr($args['additional_classes']) : '';
?>
<a href="<?php echo esc_url(get_permalink()); ?>" class="c-card p-all-post__card <?php echo $additional_classes; ?>">
    <?php if (has_post_thumbnail()) : ?>
        <?php
        $thumbnail_id = get_post_thumbnail_id();
        // 'medium' や 'large' など、表示に適したサイズを指定してください
        $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
        $thumbnail_alt = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
        if (empty($thumbnail_alt)) {
            $thumbnail_alt = get_the_title();
        }
        ?>
        <div class="c-card__img"><img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($thumbnail_alt); ?>" loading="lazy"></div>
    <?php else : ?>
        <div class="c-card__img"><img src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/No-img.webp'); ?>" alt="no-img" loading="lazy"></div>
    <?php endif; ?>
    <div class="c-card__body">
        <data class="c-card__data" value="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></data>
        <h3 class="c-card__title"><?php echo esc_html(get_the_title()); ?></h3>
        <?php if (has_category()):
            $categories = get_the_category();
            if (!empty($categories)):
                $first_category = $categories[0];
                $category_name = esc_html($first_category->name);
                $category_slug = esc_attr($first_category->slug);

        ?>
                <p class="c-button-cat--s c-card__category <?php echo $category_slug; ?>"><?php echo $category_name; ?></p>
        <?php
            endif;
        endif; ?>
        <div class="c-card__tags">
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