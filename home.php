     <?php get_header(); ?>
     <main>
         <div class="p-home l-home">
             <?php get_template_part("template-parts/all-post", null, ['context_modifier' => 'home']); ?>
             <?php if (paginate_links()): // 初期表示時にページネーションが必要な場合のみコンテナを出力 ?>
                 <div id="ajax-pagination-container" class="c-pagination l-home__pagination">
                     <?php
                        $pagination_args = array(
                            'mid_size' => 4,
                            'prev_text' => '<span class="c-pagination__prev"><span>',
                            'next_text' => '<span class="c-pagination__next"><span>',
                            'show_all'  => false, // 全ページ番号を表示しない (デフォルト)
                            'current'   => 1,     // 初期表示時は常に1ページ目をカレントとする
                            'end_size'  => 1,     // 最初と最後に表示するページ番号の数
                        );
                        echo paginate_links($pagination_args);
                        ?>
                 </div>
             <?php endif; ?>
             <!--　タグ検索 -->
             <?php get_template_part("template-parts/search-tag") ?>
             <!-- cta -->
             <?php get_template_part("template-parts/cta") ?>
         </div>
     </main>
     <?php get_footer(); ?>