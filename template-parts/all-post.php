  <?php
    $context_value_for_data_attr = 'default'; // data属性用のコンテキスト値
    $modifier_class = ''; // CSS修飾子クラス
    if (isset($args['context_modifier']) && !empty($args['context_modifier'])) {
        $modifier_class = '--' . esc_attr($args['context_modifier']);
        $context_value_for_data_attr = esc_attr($args['context_modifier']);
    }
    ?>


  <section class="p-all-post <?php echo  $modifier_class; ?>" data-context="<?php echo $context_value_for_data_attr; ?>">
      <div class="p-all-post__inner">
          <h2 class="c-title p-all-post__title <?php echo  $modifier_class; ?>"><img src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/logo-only.webp'); ?>" alt="logo" loading="lazy" width="104" height="56" />
              すべての記事</h2>

          <div class="p-all-post__content <?php echo  $modifier_class; ?>">
              <?php
                $ordered_category_names_all_posts = ['新着情報', 'TIPS', 'インタビュー', 'ニュース'];
                $display_categories = get_ordered_display_categories($ordered_category_names_all_posts);
                ?>
              <div class="p-all-post__tab-buttons " role="tablist">
                  <button class="c-tab-button js-tab-button is-active" role="tab" id="tab-all" aria-controls="panel-all" aria-selected="true" tabindex="0">すべて</button>
                  <?php if (!empty($display_categories)) : ?>
                      <?php foreach ($display_categories as $category) : ?>
                          <?php $color_class = get_custom_category_tab_class($category->name); ?>
                          <button class="c-tab-button js-tab-button <?php echo esc_attr($color_class); ?>" role="tab" id="tab-<?php echo esc_attr($category->slug); ?>" aria-controls="panel-<?php echo esc_attr($category->slug); ?>" aria-selected="false" tabindex="-1">
                              <?php echo esc_html($category->name); ?>
                          </button>
                      <?php endforeach; ?>
                  <?php endif; ?>
              </div>
              <div class="p-all-post__sort-buttons">
                  <button class="p-all-post__sort-button js-sort-button is-active" data-sort="newest">新着順</button>
                  <button class="p-all-post__sort-button js-sort-button" data-sort="popular">人気順</button>
              </div>
              <div class="p-all-post__tab-panels">
                  <!-- すべての投稿パネル -->
                  <div class="p-all-post__panel js-tab-panel js-show --all" role="tabpanel" id="panel-all" aria-labelledby="tab-all" tabindex="0" data-category-slug="all">
                      <div class="p-all-post__cards js-posts-container">
                          <?php
                            $posts_per_page = 9; // デフォルト表示件数
                            if (is_home() && wp_is_mobile()) {
                                $posts_per_page = 6; //homeかつモバイルの場合は6件表示
                            } else if (is_tax() && wp_is_mobile()) { //
                                // タクソノミーアーカイブページでモバイルの場合の表示件数を設定 (6件)
                                $posts_per_page = 6;
                            }
                            $all_posts_args = array(
                                'post_type' => 'post',
                                'posts_per_page' =>  $posts_per_page,
                                'orderby' => 'date',
                                'order' => 'DESC',
                                'paged' => 1, // 初期表示は常に1ページ目
                            );
                            $all_posts_query = new WP_Query($all_posts_args);
                            if ($all_posts_query->have_posts()) :
                                while ($all_posts_query->have_posts()) : $all_posts_query->the_post();
                                    get_template_part('template-parts/content-card-all-posts', null, ['additional_classes' => $modifier_class]);
                                endwhile;
                                wp_reset_postdata();
                            else :
                                echo '<p class"p-all-post__no-posts">このカテゴリの投稿は準備中です。</p>';
                            endif;
                            ?>
                      </div>
                  </div>
                  <!-- 各カテゴリの投稿パネル -->
                  <?php if (!empty($display_categories)) : ?>
                      <?php foreach ($display_categories as $category) : ?>
                          <div class="p-all-post__panel js-tab-panel --<?php echo esc_attr($category->slug); ?>" role="tabpanel" id="panel-<?php echo esc_attr($category->slug); ?>" aria-labelledby="tab-<?php echo esc_attr($category->slug); ?>" tabindex="0" data-category-slug="<?php echo esc_attr($category->slug); ?>">
                              <div class="p-all-post__cards js-posts-container">
                                  <?php $posts_per_page = 9; // デフォルト表示件数
                                    if (is_home() && wp_is_mobile()) {
                                        $posts_per_page = 6; //homeかつモバイルの場合は6件表示
                                    }
                                    $category_posts_args = array(
                                        'post_type' => 'post',
                                        'posts_per_page' => $posts_per_page, // 表示件数
                                        'orderby' => 'date',
                                        'order' => 'DESC',
                                        'cat' => $category->term_id, // カテゴリIDで絞り込み
                                        'paged' => 1, // 初期表示は常に1ページ目
                                    );
                                    $category_posts_query = new WP_Query($category_posts_args);
                                    if ($category_posts_query->have_posts()) :
                                        while ($category_posts_query->have_posts()) : $category_posts_query->the_post();
                                            get_template_part('template-parts/content-card-all-posts', null, ['additional_classes' => $modifier_class]);
                                        endwhile;
                                        wp_reset_postdata();
                                    else :
                                        echo '<p class"p-all-post__no-posts">このカテゴリにはまだ投稿がありません。</p>';
                                    endif;
                                    ?>
                              </div>
                          </div>
                      <?php endforeach; ?>
                  <?php endif; ?>
              </div>
          </div>
          <div class="p-all-post__button <?php echo  $modifier_class; ?>">
              <a href="<?php echo esc_url(get_post_type_archive_link('post')); ?>" class="c-button-moreview">もっと見る</a>
          </div>
      </div>
  </section>