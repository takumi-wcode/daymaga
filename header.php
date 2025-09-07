<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DayMaga</title>
    <meta name="robots" content="noindex">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Zen+Maru+Gothic&display=swap" rel="stylesheet">
    <?php wp_head() ?>
</head>

<body>
    <header class="p-header l-header ">
        <div class="p-header__inner">
            <?php if (is_single()): ?>
                <div class="p-header_logo ">
                    <a href="<?php echo esc_url(home_url('/')) ?>">
                        <img class="p-header_logo-img--is-change" src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/logo.webp'); ?>" alt="Day Maga" width="413" height="86">
                        <span class="p-header_logo-title">ビジネスの未来を切り拓く。</span>
                        <img class="p-header_logo-img" src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/logo-text.webp'); ?>" loading="lazy" alt="DAY MAGA" width="331" height="84">
                        <span class="p-header_logo-sub">コンサルティングの専門情報メディア</span>
                    </a>
                </div>
            <?php else: ?>
                <h1 class="p-header_logo ">
                    <a href="<?php echo esc_url(home_url('/')) ?>">
                        <img class="p-header_logo-img--is-change" src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/logo.webp'); ?>" alt="Day Maga" width="413" height="86">
                        <span class="p-header_logo-title">ビジネスの未来を切り拓く。</span>
                        <img class="p-header_logo-img" src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/logo-text.webp'); ?>" loading="lazy" alt="DAY MAGA" width="331" height="84">
                        <span class="p-header_logo-sub">コンサルティングの専門情報メディア</span>
                    </a>
                </h1>
            <?php endif; ?>
            <nav class="p-header__nav">
                <ul class="p-header__nav-list">
                    <li class="p-header__nav-item"><a href="<?php echo esc_url(get_post_type_archive_link('post'))  ?>">新着記事</a></li>
                    <li class="p-header__nav-item"><a href="<?php echo esc_url(get_post_type_archive_link('post'))  ?>">TIPS</a></li>
                    <li class="p-header__nav-item"><a href="<?php echo esc_url(get_post_type_archive_link('post'))  ?>">インタビュー</a></li>
                    <li class="p-header__nav-item"><a href="<?php echo esc_url(get_post_type_archive_link('post'))  ?>">ニュース</a></li>
                </ul>
                <div class="p-header__nav-button">
                    <a href="#" class="c-button-header">
                        <span class="c-button-header__top">コンサルをお探しの企業様</span>
                        <span class="c-button-header__bottom">まずは無料相談</span>
                    </a>
                    <a href="#" class="c-button-header c-button-header--2">
                        <span class="c-button-header__top c-button-header--2__top">コンサルタントの方</span>
                        <span class="c-button-header__bottom c-button-header--2__bottom">案件の紹介登録</span>
                    </a>
                </div>
                <button id="js-drawer-icon" class="p-header__icon">
                    <div class="p-header__icon-bar ">
                        <span class="p-header__icon-bar--1"></span>
                        <span class="p-header__icon-bar--2"></span>
                        <span class="p-header__icon-bar--3"></span>
                    </div>
                </button>
                <a href="<?php echo esc_url(home_url('/')) ?>#search" class="p-header__nav-search">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="29" viewBox="0 0 28 29" fill="none">
                        <path d="M24.5 25L17.5 18M3.5 12.1667C3.5 13.2391 3.71124 14.3011 4.12165 15.2919C4.53206 16.2827 5.13362 17.183 5.89196 17.9414C6.65031 18.6997 7.55059 19.3013 8.54142 19.7117C9.53224 20.1221 10.5942 20.3333 11.6667 20.3333C12.7391 20.3333 13.8011 20.1221 14.7919 19.7117C15.7827 19.3013 16.683 18.6997 17.4414 17.9414C18.1997 17.183 18.8013 16.2827 19.2117 15.2919C19.6221 14.3011 19.8333 13.2391 19.8333 12.1667C19.8333 11.0942 19.6221 10.0322 19.2117 9.04142C18.8013 8.05059 18.1997 7.15031 17.4414 6.39196C16.683 5.63362 15.7827 5.03206 14.7919 4.62165C13.8011 4.21124 12.7391 4 11.6667 4C10.5942 4 9.53224 4.21124 8.54142 4.62165C7.55059 5.03206 6.65031 5.63362 5.89196 6.39196C5.13362 7.15031 4.53206 8.05059 4.12165 9.04142C3.71124 10.0322 3.5 11.0942 3.5 12.1667Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </nav>
        </div>
        <div id="js-drawer" class="p-drawer">
            <div class="p-drawer__inner">
                <nav class="p-drawer__nav">
                    <ul class="p-drawer__nav-list">
                        <li class="p-drawer__nav-item"><a href="<?php echo esc_url(get_post_type_archive_link('post'))  ?>">新着記事</a></li>
                        <li class="p-drawer__nav-item"><a href="<?php echo esc_url(get_post_type_archive_link('post'))  ?>">TIPS</a></li>
                        <li class="p-drawer__nav-item"><a href="<?php echo esc_url(get_post_type_archive_link('post'))  ?>">インタビュー</a></li>
                        <li class="p-drawer__nav-item"><a href="<?php echo esc_url(get_post_type_archive_link('post'))  ?>">ニュース</a></li>
                        <li class="p-drawer__nav-item"> <a href="<?php echo esc_url(home_url('/')) ?>#search">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="29" viewBox="0 0 28 29" fill="none">
                                    <path d="M24.5 25L17.5 18M3.5 12.1667C3.5 13.2391 3.71124 14.3011 4.12165 15.2919C4.53206 16.2827 5.13362 17.183 5.89196 17.9414C6.65031 18.6997 7.55059 19.3013 8.54142 19.7117C9.53224 20.1221 10.5942 20.3333 11.6667 20.3333C12.7391 20.3333 13.8011 20.1221 14.7919 19.7117C15.7827 19.3013 16.683 18.6997 17.4414 17.9414C18.1997 17.183 18.8013 16.2827 19.2117 15.2919C19.6221 14.3011 19.8333 13.2391 19.8333 12.1667C19.8333 11.0942 19.6221 10.0322 19.2117 9.04142C18.8013 8.05059 18.1997 7.15031 17.4414 6.39196C16.683 5.63362 15.7827 5.03206 14.7919 4.62165C13.8011 4.21124 12.7391 4 11.6667 4C10.5942 4 9.53224 4.21124 8.54142 4.62165C7.55059 5.03206 6.65031 5.63362 5.89196 6.39196C5.13362 7.15031 4.53206 8.05059 4.12165 9.04142C3.71124 10.0322 3.5 11.0942 3.5 12.1667Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>