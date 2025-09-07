    <footer class="p-footer">
        <div class="p-footer__inner">
            <div class="p-footer__logo"><img src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/logo-white.webp'); ?>" alt="Day Maga" width="413" height="85"></div>
            <nav class="p-footer__nav">
                <ul class="p-footer__list">
                    <?php
                    $ordered_category_names_footer = ['新着情報', 'TIPS', 'インタビュー', 'ニュース'];
                    $display_categories = get_ordered_display_categories($ordered_category_names_footer);

                    if (!empty($display_categories)) {
                        foreach ($display_categories as $category) {
                    ?>
                            <li class="p-footer__item">
                                <a href="<?php echo esc_url(get_post_type_archive_link('post'))  ?>"><?php echo esc_html($category->name); ?></a>
                            </li>
                    <?php
                        }
                    }
                    ?>
                </ul>
                <ul class="p-footer__list">
                    <li class="p-footer__item"><a href="#">DayMagaについて</a></li>
                    <li class="p-footer__item"><a href="#">運営会社</a></li>
                    <li class="p-footer__item"><a href="#">サイト利用規約</a></li>
                </ul>
            </nav>
            <div class="p-footer__copy">
                <p class="p-footer__cory-text">&copy; 2024 Daytra Consul</p>
                <p class="p-footer__info">このサイトはCrown Cat株式会社様のご協力のもと作成したコーディング用の練習課題です。実在の人物・団体とは関係ありません。</p>
            </div>
        </div>
    </footer>

    <?php wp_footer() ?>
    </body>

    </html>