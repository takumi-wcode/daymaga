document.addEventListener("DOMContentLoaded", () => {
  // --- 定義 ---
  const drawerIcon = document.querySelector("#js-drawer-icon");
  const drawer = document.querySelector("#js-drawer");
  // ドロワー内のページ内リンク
  const drawerNavItems = document.querySelectorAll('.p-drawer__inner a[href^="#"]');
  const header = document.querySelector("header");
  // ヘッダーの高さを取得 (ヘッダー要素が存在しない場合も考慮)
  const headerHeight = header ? header.offsetHeight : 0;
  const breakpoint = 1149;
  // ページトップに戻るボタン (存在しない可能性があるのでnullを許容)
  const headerLogo = document.querySelector(".p-header");
  // すべてのページ内リンク
  const links = document.querySelectorAll('a[href^="#"]');

  // --- ハンバーガーメニュー (ドロワー) 機能 ---

  // メニューを開く処理
  const openMenu = () => {
    if (drawer && drawerIcon) {
      // 要素が存在するか確認
      drawer.classList.add("js-show");
      drawerIcon.classList.add("js-show");
      // オプション: ドロワー表示中に背景スクロールを無効にする場合
      // document.body.classList.add('is-drawer-open');
    }
  };

  // メニューを閉じる処理
  const closeMenu = () => {
    if (drawer && drawerIcon) {
      // 要素が存在するか確認
      drawer.classList.remove("js-show");
      drawerIcon.classList.remove("js-show");
      // オプション: 背景スクロール無効化を解除する場合
      // document.body.classList.remove('is-drawer-open');
    }
  };

  // メニューの開閉を切り替える処理
  const toggleMenu = () => {
    if (drawer && drawer.classList.contains("js-show")) {
      closeMenu();
    } else {
      openMenu();
    }
  };

  // ウィンドウのリサイズ時の処理
  const handleResize = () => {
    const windowWidth = window.innerWidth;
    // ウィンドウ幅がブレークポイントより大きく、かつドロワーが開いている場合は閉じる
    if (windowWidth > breakpoint && drawer && drawer.classList.contains("js-show")) {
      closeMenu();
    }
  };

  // メニュー外をクリックしたときの処理
  const handleClickOutside = (event) => {
    // ドロワーが開いていて、かつクリックされた要素がドロワーの内部でもドロワーアイコンでもない場合
    if (drawer && drawerIcon && drawer.classList.contains("js-show") && !drawer.contains(event.target) && !drawerIcon.contains(event.target)) {
      closeMenu();
    }
  };

  // --- スムーススクロール機能 ---

  // 指定位置へスムーススクロールする関数
  const smoothScrollTo = (targetPosition, duration = 600) => {
    const start = window.scrollY; // 現在のスクロール位置
    let startTime = null;

    // イージング関数 (ここでは easeOutCubic に近いものを採用)
    const ease = (t) => (t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t);

    // スクロールアニメーションをフレームごとに実行
    const animateScroll = (timestamp) => {
      if (!startTime) startTime = timestamp;
      const elapsed = timestamp - startTime;
      const progress = Math.min(elapsed / duration, 1); // 進行度 (0から1)
      const easeProgress = ease(progress); // イージング適用後の進行度
      const scrollAmount = start + (targetPosition - start) * easeProgress; // スクロール量

      window.scrollTo(0, scrollAmount); // 実際にスクロールを実行

      // アニメーションが完了していなければ次のフレームを要求
      if (progress < 1) {
        requestAnimationFrame(animateScroll);
      }
    };

    requestAnimationFrame(animateScroll); // アニメーション開始
  };

  // すべてのページ内リンクに対してクリックスムーススクロール処理を追加
  links.forEach((link) => {
    link.addEventListener("click", (e) => {
      e.preventDefault(); // デフォルトのリンク動作をキャンセル

      const href = e.currentTarget.getAttribute("href"); // リンクの href 属性を取得
      // ターゲット要素を取得 (#だけのhrefの場合はhtml要素をターゲットにする)
      const target = href === "#" ? document.documentElement : document.querySelector(href);

      if (target) {
        // ターゲット要素の絶対位置を取得し、ヘッダーの高さを考慮して調整
        const targetRect = target.getBoundingClientRect().top;
        const targetPosition = targetRect + window.scrollY - headerHeight;

        smoothScrollTo(targetPosition); // スムーススクロール実行
      }
    });
  });

  // --- スクロールイベント処理 (ページトップボタン表示/非表示用) ---

  const handleScroll = () => {
    const scrollY = window.scrollY; // 現在のスクロール位置

    if (headerLogo) {
      if (scrollY > 300) {
        headerLogo.classList.add("is-change");
      } else {
        headerLogo.classList.remove("is-change");
      }
    }
  };

  // --- イベントリスナー設定 ---

  // ハンバーガーアイコンがクリックされたとき
  if (drawerIcon) {
    // 要素が存在するか確認
    drawerIcon.addEventListener("click", toggleMenu);
  }

  // ウィンドウがリサイズされたとき
  window.addEventListener("resize", handleResize);

  // ドキュメント全体がクリックされたとき (メニュー外クリック用)
  document.addEventListener("click", handleClickOutside);

  // ドロワー内のナビゲーションリンクがクリックされたとき
  drawerNavItems.forEach((item) => {
    item.addEventListener("click", (event) => {
      event.preventDefault(); // デフォルトのリンク動作をキャンセル
      closeMenu(); // ドロワーを閉じる

      // ドロワーを閉じた後、そのリンクに対応する位置へスムーススクロールを実行
      const href = event.currentTarget.getAttribute("href");
      const target = href === "#" ? document.documentElement : document.querySelector(href);

      if (target) {
        const targetRect = target.getBoundingClientRect().top;
        const targetPosition = targetRect + window.scrollY - headerHeight;

        // closeMenuのアニメーションによっては、少し遅延させるとより自然になる場合があります
        setTimeout(() => {
          smoothScrollTo(targetPosition);
        }, 50); // 必要に応じて遅延時間を調整
      }
    });
  });

  // スクロールイベントリスナー (ページトップボタン表示/非表示用)
  // { passive: true } を使用してスクロールパフォーマンスを向上
  window.addEventListener("scroll", handleScroll, { passive: true });

  // --- 初期処理 ---
  // 読み込み時に一度スクロールハンドラーを実行し、初期のボタン表示状態を決定
  handleScroll();
});

window.addEventListener("load", () => {
  const fvSwiper = new Swiper(".p-fv__swiper", {
    //swiperの名前
    // 切り替えのモーション
    // initialSlide: 0,
    // speed: 1000, // 表示切り替えのスピード
    // effect: "slide", // 切り替えのmotion (※1)
    allowTouchMove: true, // スワイプで表示の切り替えを有効に

    // 最後→最初に戻るループ再生を有効に
    loop: true,

    // 自動スライドについて

    // 表示について
    centeredSlides: true, // 中央寄せにする
    slidesPerView: "auto",
    spaceBetween: 16,

    // ナビゲーション
    navigation: {
      prevEl: ".p-fv__swiper-button-prev", // 戻るボタンのclass
      nextEl: ".p-fv__swiper-button-next", // 進むボタンのclass
    },
    breakpoints: {
      768: {
        spaceBetween: 64,
      },
    },
  });
  const postSwiper = new Swiper(".p-article__swiper", {
    allowTouchMove: true,
    loop: false,
    centeredSlides: false,
    slidesPerView: "auto",
    spaceBetween: 24,

    // ナビゲーション
    navigation: {
      prevEl: ".p-article__swiper-button-prev", // 戻るボタンのclass
      nextEl: ".p-article__swiper-button-next", // 進むボタンのclass
    },
    pagination: {
      el: ".p-article__swiper-pagination", // paginationのclass
      clickable: true, // クリックでの切り替えを有効に
      type: "progressbar", // paginationのタイプ (※2)
    },
    breakpoints: {
      768: {
        spaceBetween: 32,
      },
    },
  });
});

document.addEventListener("DOMContentLoaded", () => {
  // --- 共通のコンテナ要素 ---
  const paginationContainer = document.getElementById("ajax-pagination-container");

  // --- AJAXで記事とページネーションを読み込む共通関数 (変更なし) ---
  async function loadPostsAndPagination(categorySlug, sortCriteria, paged, contextValue, postsContainer) {
    postsContainer.innerHTML = '<p class="loading-message" style="text-align:center; padding:20px;">読み込み中...</p>';
    if (paginationContainer) {
      // 読み込み中はページネーションを一旦空にする
      paginationContainer.innerHTML = "";
    }

    const formData = new FormData();
    formData.append("action", "filter_posts_by_sort");
    formData.append("nonce", daymaga_ajax_obj.nonce);
    formData.append("sort_criteria", sortCriteria);
    formData.append("category_slug", categorySlug);
    formData.append("paged", paged);
    formData.append("context", contextValue);

    try {
      const response = await fetch(daymaga_ajax_obj.ajax_url, {
        method: "POST",
        body: formData,
      });

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      const result = await response.json();

      if (result.success) {
        postsContainer.innerHTML = result.data.html;
        if (paginationContainer && result.data.pagination !== undefined) {
          paginationContainer.innerHTML = result.data.pagination;
        }
      } else {
        postsContainer.innerHTML = '<p class="error-message" style="text-align:center; padding:20px; color:red;">記事の読み込みに失敗しました。</p>';
        console.error("AJAX Error:", result.data && result.data.message ? result.data.message : "Unknown error");
      }
    } catch (error) {
      postsContainer.innerHTML = '<p class="error-message" style="text-align:center; padding:20px; color:red;">エラーが発生しました。もう一度お試しください。</p>';
      if (paginationContainer) paginationContainer.innerHTML = "";
      console.error("Fetch Error:", error);
    }
  }

  // --- タブ切り替え機能 ---
  const tabButtons = document.querySelectorAll(".js-tab-button");
  const tabPanels = document.querySelectorAll(".js-tab-panel");
  if (tabButtons.length > 0 && tabPanels.length > 0) {
    tabButtons.forEach((button) => {
      // ▼ 変更点: クリックイベントに非同期処理(async)を追加
      button.addEventListener("click", async (event) => {
        event.preventDefault();
        const clickedButton = event.currentTarget;
        const targetPanelId = clickedButton.getAttribute("aria-controls");
        const targetPanel = document.getElementById(targetPanelId);

        // すでにアクティブなタブをクリックした場合は何もしない
        if (clickedButton.getAttribute("aria-selected") === "true" || !targetPanel) {
          return;
        }

        // --- UIの更新 ---
        tabButtons.forEach((btn) => {
          btn.setAttribute("aria-selected", "false");
          btn.setAttribute("tabindex", "-1");
        });
        clickedButton.setAttribute("aria-selected", "true");
        clickedButton.setAttribute("tabindex", "0");

        tabPanels.forEach((panel) => panel.classList.remove("js-show"));
        targetPanel.classList.add("js-show");

        // ▼ 変更点: タブ切り替え時にAJAXでコンテンツとページネーションを再読み込み ---
        const categorySlug = targetPanel.dataset.categorySlug;
        const postsContainer = targetPanel.querySelector(".js-posts-container");
        const allPostSection = targetPanel.closest(".p-all-post");
        const contextValue = allPostSection ? allPostSection.dataset.context : "default";

        // 現在選択されているソート条件を取得（なければ'newest'）
        const activeSortButton = document.querySelector(".js-sort-button.is-active");
        const sortCriteria = activeSortButton ? activeSortButton.dataset.sort : "newest";

        if (postsContainer && typeof categorySlug !== "undefined") {
          // 新しいタブの1ページ目を読み込む
          await loadPostsAndPagination(categorySlug, sortCriteria, 1, contextValue, postsContainer);
        } else {
          console.error("postsContainerまたはcategorySlugが見つかりません。");
        }
        // ▲▲▲ 変更点ここまで ▲▲▲
      });
    });
  }

  // --- 記事並び替え機能 ---
  const sortButtons = document.querySelectorAll(".js-sort-button");
  if (sortButtons.length > 0) {
    sortButtons.forEach((button) => {
      button.addEventListener("click", async (event) => {
        event.preventDefault();
        const clickedButton = event.currentTarget;
        if (clickedButton.classList.contains("is-active")) return;

        // ▼ 変更点: 全てのソートボタンの .is-active を一度リセット
        sortButtons.forEach((btn) => btn.classList.remove("is-active"));
        clickedButton.classList.add("is-active");

        const sortCriteria = clickedButton.dataset.sort;
        const activeTabPanel = document.querySelector(".js-tab-panel.js-show");
        if (!activeTabPanel) return;

        const categorySlug = activeTabPanel.dataset.categorySlug;
        const postsContainer = activeTabPanel.querySelector(".js-posts-container");
        const allPostSection = activeTabPanel.closest(".p-all-post");
        const contextValue = allPostSection ? allPostSection.dataset.context : "default";

        if (!postsContainer) return;

        await loadPostsAndPagination(categorySlug, sortCriteria, 1, contextValue, postsContainer);
      });
    });
  }

  // --- ページネーションリンクの処理 ---
  if (paginationContainer) {
    paginationContainer.addEventListener("click", async (event) => {
      const clickedLink = event.target.closest("a.page-numbers");
      if (!clickedLink) return;
      event.preventDefault();

      const href = clickedLink.getAttribute("href");
      let paged;

      if (href === "") {
        paged = 1;
      } else if (href) {
        try {
          const url = new URL(href, window.location.href);
          if (url.searchParams.has("paged")) {
            paged = parseInt(url.searchParams.get("paged"), 10);
          } else {
            const match = href.match(/\/page\/(\d+)/);
            if (match && match[1]) {
              paged = parseInt(match[1], 10);
            } else {
              paged = 1;
            }
          }
        } catch (e) {
          console.error("URLの解析中にエラーが発生しました。", e);
          return;
        }
      } else {
        return;
      }

      if (isNaN(paged) || paged < 1) {
        console.error("無効なページ番号です:", paged);
        return;
      }

      const activeTabPanel = document.querySelector(".js-tab-panel.js-show");
      if (!activeTabPanel) return;

      const categorySlug = activeTabPanel.dataset.categorySlug;
      const postsContainer = activeTabPanel.querySelector(".js-posts-container");
      const sortButtonActive = document.querySelector(".js-sort-button.is-active");
      const sortCriteria = sortButtonActive ? sortButtonActive.dataset.sort : "newest";
      const allPostSection = activeTabPanel.closest(".p-all-post");
      const contextValue = allPostSection ? allPostSection.dataset.context : "default";

      if (!postsContainer) return;

      await loadPostsAndPagination(categorySlug, sortCriteria, paged, contextValue, postsContainer);
    });
  }
});

// 修正１

// // --- 記事並び替え機能 と AJAXページネーション ---
// document.addEventListener("DOMContentLoaded", () => {
//   const paginationContainer = document.getElementById("ajax-pagination-container"); // AJAXで記事とページネーションを読み込む共通関数

//   async function loadPostsAndPagination(categorySlug, sortCriteria, paged, contextValue, postsContainer) {
//     postsContainer.innerHTML = '<p class="loading-message" style="text-align:center; padding:20px;">読み込み中...</p>';
//     if (paginationContainer) {
//       // paginationContainer.innerHTML = ''; // ローディング中は一旦空にするのも良い
//     }

//     const formData = new FormData();
//     formData.append("action", "filter_posts_by_sort");
//     formData.append("nonce", daymaga_ajax_obj.nonce);
//     formData.append("sort_criteria", sortCriteria);
//     formData.append("category_slug", categorySlug);
//     formData.append("paged", paged);
//     formData.append("context", contextValue);

//     try {
//       const response = await fetch(daymaga_ajax_obj.ajax_url, {
//         method: "POST",
//         body: formData,
//       });

//       if (!response.ok) {
//         throw new Error(`HTTP error! status: ${response.status}`);
//       }

//       const result = await response.json();

//       if (result.success) {
//         postsContainer.innerHTML = result.data.html;
//         if (paginationContainer && result.data.pagination !== undefined) {
//           paginationContainer.innerHTML = result.data.pagination;
//         } else if (paginationContainer) {
//           paginationContainer.innerHTML = "";
//         }

//         // ▼ 変更点1: 読み込み完了後に記事一覧のエリアへスクロール
//         const targetElement = postsContainer.closest(".p-all-post__content");
//         if (targetElement) {
//           targetElement.scrollIntoView({ behavior: "smooth" });
//         } else {
//           // フォールバックとして記事コンテナ自体にスクロール
//           postsContainer.scrollIntoView({ behavior: "smooth" });
//         }
//         // ▲ 変更点1ここまで
//       } else {
//         postsContainer.innerHTML = '<p class="error-message" style="text-align:center; padding:20px; color:red;">記事の読み込みに失敗しました。</p>';
//         if (paginationContainer) paginationContainer.innerHTML = "";
//         console.error("AJAX Error:", result.data && result.data.message ? result.data.message : "Unknown error");
//       }
//     } catch (error) {
//       postsContainer.innerHTML = '<p class="error-message" style="text-align:center; padding:20px; color:red;">エラーが発生しました。もう一度お試しください。</p>';
//       if (paginationContainer) paginationContainer.innerHTML = "";
//       console.error("Fetch Error:", error);
//     }
//   } // ソートボタンの処理 (変更なし)

//   const sortButtons = document.querySelectorAll(".js-sort-button");
//   if (sortButtons.length > 0) {
//     sortButtons.forEach((button) => {
//       button.addEventListener("click", async (event) => {
//         event.preventDefault();
//         const clickedButton = event.currentTarget;
//         if (clickedButton.classList.contains("is-active")) return;

//         const sortCriteria = clickedButton.dataset.sort;
//         const activeTabPanel = document.querySelector(".js-tab-panel.js-show");
//         if (!activeTabPanel) return;
//         const categorySlug = activeTabPanel.dataset.categorySlug;
//         const postsContainer = activeTabPanel.querySelector(".js-posts-container");
//         const allPostSection = activeTabPanel.closest(".p-all-post");
//         const contextValue = allPostSection ? allPostSection.dataset.context : "default";

//         if (!postsContainer) return;

//         sortButtons.forEach((btn) => btn.classList.remove("is-active"));
//         clickedButton.classList.add("is-active");
//         loadPostsAndPagination(categorySlug, sortCriteria, 1, contextValue, postsContainer);
//       });
//     });
//   } // ▼ 変更点2: ページネーションリンクの処理をシンプルで確実な方法に変更

//   if (paginationContainer) {
//     paginationContainer.addEventListener("click", async (event) => {
//       const clickedLink = event.target.closest("a.page-numbers");

//       // a.page-numbers 以外の要素(current, dotsなど)がクリックされた場合は何もしない
//       if (!clickedLink) {
//         return;
//       }
//       event.preventDefault(); // デフォルトのページ遷移をキャンセル

//       const href = clickedLink.getAttribute("href");
//       if (!href) return;

//       let paged = 1;

//       // prev/next/数字の区別なく、href属性からページ番号を取得する
//       try {
//         // hrefが "?paged=2" のような相対パスでも解釈できるように、現在のURLを基準にする
//         const url = new URL(href, window.location.href);
//         if (url.searchParams.has("paged")) {
//           paged = parseInt(url.searchParams.get("paged"), 10);
//         } else {
//           // '?paged=' がURLにない場合（例: /page/2/ のようなパーマリンク形式）へのフォールバック
//           const match = href.match(/\/page\/(\d+)/);
//           if (match && match[1]) {
//             paged = parseInt(match[1], 10);
//           } else {
//             console.error("URLからページ番号を特定できませんでした。", href);
//             return; // ページ番号が取れなければ処理を中断
//           }
//         }
//       } catch (e) {
//         console.error("URLの解析中にエラーが発生しました。", e);
//         return; // エラー時も中断
//       }

//       if (isNaN(paged) || paged < 1) {
//         console.error("無効なページ番号です:", paged);
//         return;
//       }

//       // 以下の記事読み込み処理は変更なし
//       const activeTabPanel = document.querySelector(".js-tab-panel.js-show");
//       if (!activeTabPanel) {
//         console.error("アクティブなタブパネルが見つかりません (pagination)。");
//         return;
//       }
//       const categorySlug = activeTabPanel.dataset.categorySlug;
//       const postsContainer = activeTabPanel.querySelector(".js-posts-container");
//       const sortButtonActive = activeTabPanel.closest(".p-all-post__content").querySelector(".js-sort-button.is-active");
//       const sortCriteria = sortButtonActive ? sortButtonActive.dataset.sort : "newest";
//       const allPostSection = activeTabPanel.closest(".p-all-post");
//       const contextValue = allPostSection ? allPostSection.dataset.context : "default";

//       if (!postsContainer) {
//         console.error("記事コンテナが見つかりません (pagination)。");
//         return;
//       }

//       loadPostsAndPagination(categorySlug, sortCriteria, paged, contextValue, postsContainer);
//     });
//   }
//   // ▲ 変更点2ここまで

//   // 初期表示の処理（変更なし）
//   const initialActiveSortButton = document.querySelector(".js-sort-button.is-active");
//   const activeTabPanel = document.querySelector(".js-tab-panel.js-show");
//   if (initialActiveSortButton && activeTabPanel) {
//     // 必要であれば、初期ロード時の処理をここに追加
//   }
// });

// 初期

// // --- 記事並び替え機能 と AJAXページネーション ---
// document.addEventListener("DOMContentLoaded", () => {
//   const paginationContainer = document.getElementById("ajax-pagination-container");

//   // AJAXで記事とページネーションを読み込む共通関数
//   async function loadPostsAndPagination(categorySlug, sortCriteria, paged, contextValue, postsContainer) {
//     postsContainer.innerHTML = '<p class="loading-message" style="text-align:center; padding:20px;">読み込み中...</p>';
//     if (paginationContainer) {
//       // paginationContainer.innerHTML = '<p class="loading-message" style="text-align:center;">...</p>'; // 必要に応じてローディング表示
//     }

//     const formData = new FormData();
//     formData.append("action", "filter_posts_by_sort"); // 既存のハンドラを流用
//     formData.append("nonce", daymaga_ajax_obj.nonce);
//     formData.append("sort_criteria", sortCriteria);
//     formData.append("category_slug", categorySlug);
//     formData.append("paged", paged);
//     formData.append("context", contextValue);

//     try {
//       const response = await fetch(daymaga_ajax_obj.ajax_url, {
//         method: "POST",
//         body: formData,
//       });

//       if (!response.ok) {
//         throw new Error(`HTTP error! status: ${response.status}`);
//       }

//       const result = await response.json();

//       if (result.success) {
//         postsContainer.innerHTML = result.data.html;
//         if (paginationContainer && result.data.pagination !== undefined) {
//           paginationContainer.innerHTML = result.data.pagination;
//         } else if (paginationContainer) {
//           paginationContainer.innerHTML = ""; // ページネーションがない場合は空にする
//         }
//       } else {
//         postsContainer.innerHTML = '<p class="error-message" style="text-align:center; padding:20px; color:red;">記事の読み込みに失敗しました。</p>';
//         if (paginationContainer) paginationContainer.innerHTML = "";
//         console.error("AJAX Error:", result.data && result.data.message ? result.data.message : "Unknown error");
//       }
//     } catch (error) {
//       postsContainer.innerHTML = '<p class="error-message" style="text-align:center; padding:20px; color:red;">エラーが発生しました。もう一度お試しください。</p>';
//       if (paginationContainer) paginationContainer.innerHTML = "";
//       console.error("Fetch Error:", error);
//     }
//   }

//   const sortButtons = document.querySelectorAll(".js-sort-button");

//   if (sortButtons.length > 0) {
//     sortButtons.forEach((button) => {
//       button.addEventListener("click", async (event) => {
//         event.preventDefault();
//         const clickedButton = event.currentTarget;

//         if (clickedButton.classList.contains("is-active")) {
//           return; // すでにアクティブなら何もしない
//         }

//         const sortCriteria = clickedButton.dataset.sort;
//         const activeTabPanel = document.querySelector(".js-tab-panel.js-show");
//         if (!activeTabPanel) {
//           console.error("アクティブなタブパネルが見つかりません。");
//           return;
//         }
//         const categorySlug = activeTabPanel.dataset.categorySlug;
//         const postsContainer = activeTabPanel.querySelector(".js-posts-container");
//         const allPostSection = activeTabPanel.closest(".p-all-post");
//         const contextValue = allPostSection ? allPostSection.dataset.context : "default";

//         if (!postsContainer) {
//           console.error("記事コンテナが見つかりません。");
//           return;
//         }

//         sortButtons.forEach((btn) => btn.classList.remove("is-active"));
//         clickedButton.classList.add("is-active");

//         // ソート時は1ページ目を読み込む
//         loadPostsAndPagination(categorySlug, sortCriteria, 1, contextValue, postsContainer);
//       });
//     });
//   }

//   // ページネーションリンクの処理 (イベントデリゲーション)
//   if (paginationContainer) {
//     paginationContainer.addEventListener("click", async (event) => {
//       const clickedLink = event.target.closest("a.page-numbers");

//       if (!clickedLink) {
//         if (event.target.classList.contains("dots") || event.target.classList.contains("current")) {
//           return; // dots や current は何もしない
//         }
//         return; // a.page-numbers 以外は無視
//       }
//       event.preventDefault(); // デフォルトのページ遷移をキャンセル

//       const href = clickedLink.getAttribute("href");
//       if (!href) return;

//       let paged = 1;

//       // prev/next ボタンの場合
//       if (clickedLink.classList.contains("prev") || clickedLink.classList.contains("next")) {
//         const currentNumEl = paginationContainer.querySelector(".page-numbers.current");
//         let currentPageNum = currentNumEl ? parseInt(currentNumEl.textContent, 10) : 1;
//         if (clickedLink.classList.contains("prev")) {
//           paged = Math.max(1, currentPageNum - 1);
//         } else {
//           // next
//           paged = currentPageNum + 1;
//           // 最大ページ数を超えないようにする考慮はPHP側で行うか、JS側でmax_pagesを保持してチェックする
//         }
//       } else {
//         // 数字ボタンの場合
//         const urlParts = href.split("?");
//         if (urlParts.length > 1) {
//           const urlParams = new URLSearchParams(urlParts[1]);
//           if (urlParams.has("paged")) {
//             paged = parseInt(urlParams.get("paged"), 10);
//           }
//         }
//       }

//       if (isNaN(paged) || paged < 1) {
//         console.error("無効なページ番号です:", paged);
//         return;
//       }

//       const activeTabPanel = document.querySelector(".js-tab-panel.js-show");
//       if (!activeTabPanel) {
//         console.error("アクティブなタブパネルが見つかりません (pagination)。");
//         return;
//       }
//       const categorySlug = activeTabPanel.dataset.categorySlug;
//       const postsContainer = activeTabPanel.querySelector(".js-posts-container");
//       const sortButtonActive = activeTabPanel.closest(".p-all-post__content").querySelector(".js-sort-button.is-active");
//       const sortCriteria = sortButtonActive ? sortButtonActive.dataset.sort : "newest";
//       const allPostSection = activeTabPanel.closest(".p-all-post");
//       const contextValue = allPostSection ? allPostSection.dataset.context : "default";

//       if (!postsContainer) {
//         console.error("記事コンテナが見つかりません (pagination)。");
//         return;
//       }

//       loadPostsAndPagination(categorySlug, sortCriteria, paged, contextValue, postsContainer);
//     });
//   }

//   // 初期表示時に「すべて」タブの「新着順」がアクティブになっていることを確認
//   // HTML側で .is-active が正しく設定されていれば、この処理は不要な場合もあります。
//   const initialActiveSortButton = document.querySelector(".js-sort-button.is-active");
//   const activeTabPanel = document.querySelector(".js-tab-panel.js-show");
//   if (initialActiveSortButton && activeTabPanel) {
//     // 必要であれば、初期ロード時の処理をここに追加
//   }
// });
