<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>DayMaga</title>
  <meta name="robots" content="noindex" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Zen+Maru+Gothic&display=swap" rel="stylesheet">
  <?php wp_head() ?>
</head>

<body>
  <hr />
  <h2 class="c-title"><img src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/logo-only.webp'); ?>" alt="logo" loading="lazy" width="104" height="56" />
    新着記事</h2>
  <h2 class="c-title-white"><img src="<?php echo esc_url(get_template_directory_uri() . '/public/assets/img/logo-only-white.webp'); ?>" alt="logo" loading="lazy" width="104" height="56" />
    よく読まれている記事</h2>
  <hr />
  <a href="#" class="c-button-moreview">もっと見る</a>
  <hr />
  <a href="#" class="c-tag-button--s">#コンサルファーム</a>
  <a href="#" class="c-tag-button--m">#コンサルファーム</a>
  <hr />
  <div style="background-color: aquamarine">
    <div class="c-cta-button c-cta-button--1">
      <p class="c-cta-button__info">コンサルタントをお探しの企業様へ</p>
      <a href="#" class="c-cta-button__link">プロジェクトの相談をする
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
          <path
            d="M8.15234 4.33105C8.48601 4.00555 9.00654 3.98879 9.35938 4.27832L9.42773 4.33984L16.4922 11.4424C17.0379 11.991 17.0723 12.8562 16.5947 13.4443L16.4922 13.5576L9.42773 20.6602C9.09885 20.9904 8.57772 21.0149 8.2207 20.7305L8.15234 20.6689C7.80567 20.3307 7.78881 19.7857 8.09863 19.4277L8.16504 19.3584L13.5352 14.3242C14.5228 13.3983 14.5849 11.8703 13.7207 10.8691L13.5352 10.6758L8.16504 5.6416C7.81178 5.31043 7.78449 4.76545 8.08691 4.40137L8.15234 4.33105Z" />
        </svg>
      </a>
    </div>

    <div class="c-cta-button c-cta-button--2">
      <p class="c-cta-button__info c-cta-button--2__info">コンサルタントの方へ</p>
      <a href="#" class="c-cta-button__link c-cta-button--2__link">案件の紹介を受ける
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
          <path
            d="M8.15234 4.33105C8.48601 4.00555 9.00654 3.98879 9.35938 4.27832L9.42773 4.33984L16.4922 11.4424C17.0379 11.991 17.0723 12.8562 16.5947 13.4443L16.4922 13.5576L9.42773 20.6602C9.09885 20.9904 8.57772 21.0149 8.2207 20.7305L8.15234 20.6689C7.80567 20.3307 7.78881 19.7857 8.09863 19.4277L8.16504 19.3584L13.5352 14.3242C14.5228 13.3983 14.5849 11.8703 13.7207 10.8691L13.5352 10.6758L8.16504 5.6416C7.81178 5.31043 7.78449 4.76545 8.08691 4.40137L8.15234 4.33105Z" />
        </svg>
      </a>
    </div>
  </div>
  <hr />
  <div style="background-color: aquamarine">
    <a href="#" class="c-button-header">
      <span class="c-button-header__top">コンサルをお探しの企業様</span>
      <span class="c-button-header__bottom">まずは無料相談</span>
    </a>
    <a href="#" class="c-button-header c-button-header--2">
      <span class="c-button-header__top c-button-header--2__top">コンサルタントの方</span>
      <span class="c-button-header__bottom c-button-header--2__bottom">案件の紹介登録</span>
    </a>
  </div>
  <hr />
  <a href="#" class="c-button-cat u-font-purple">ニュース</a>
  <a href="#" class="c-button-cat u-font-purple-2">インタビュー</a>
  <a href="#" class="c-button-cat u-font-green">TIPS</a>
  <a href="#" class="c-button-cat u-font-dark-blue">新着情報</a>
  <hr />
  <button class="c-tab-button">すべて</button>
  <button class="c-tab-button u-button-color__blue">新着情報</button>
  <button class="c-tab-button u-button-color__green">TIPS</button>
  <button class="c-tab-button u-button-color__purple">インタビュー</button>
  <button class="c-tab-button u-button-color__purple-2">ニュース</button>
  <hr />
  <hr />
  <hr />
  <hr />
</body>

</html>