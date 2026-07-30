<?php
// リセットCSS・Google Fonts(Plus Jakarta Sans)・テーマ本体のstyle.cssを読み込む
function myportfolio_enqueue_styles() {
	// リセットCSS(最初に読み込む)
	wp_enqueue_style(
		'myportfolio-reset',
		get_template_directory_uri() . '/css/reset.css',
		array(),
		wp_get_theme()->get( 'Version' )
	);
	// Google FontsからPlus Jakarta Sansを読み込み(ウェイト400〜800、display=swapで読み込み中のちらつきを軽減)
	wp_enqueue_style(
		'myportfolio-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	// テーマ本体のstyle.css(リセットCSS・フォントの後に読み込まれるよう依存関係を指定)
	wp_enqueue_style(
		'myportfolio-style',
		get_stylesheet_uri(),
		array( 'myportfolio-reset', 'myportfolio-google-fonts' ),
		wp_get_theme()->get( 'Version' )
	);

	// 共通コンポーネント(ヘッダー・フッター・ボタンなど)のスタイル(全ページで読み込む)
	wp_enqueue_style(
		'myportfolio-component',
		get_template_directory_uri() . '/css/component.css',
		array( 'myportfolio-style' ),
		wp_get_theme()->get( 'Version' )
	);

	// トップページ専用のスタイル(front-page.php表示時のみ読み込む)
	if ( is_front_page() ) {
		wp_enqueue_style(
			'myportfolio-front-page',
			get_template_directory_uri() . '/css/front-page.css',
			array( 'myportfolio-component' ),
			wp_get_theme()->get( 'Version' )
		);
	}

	// 固定ページ専用のスタイル(page.php表示時のみ読み込む)
	if ( is_page() ) {
		wp_enqueue_style(
			'myportfolio-page',
			get_template_directory_uri() . '/css/page.css',
			array( 'myportfolio-component' ),
			wp_get_theme()->get( 'Version' )
		);
	}

	// 個別投稿ページ専用のスタイル(single.php・single-works.php表示時のみ読み込む)
	if ( is_single() ) {
		wp_enqueue_style(
			'myportfolio-single',
			get_template_directory_uri() . '/css/single.css',
			array( 'myportfolio-component' ),
			wp_get_theme()->get( 'Version' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'myportfolio_enqueue_styles' );

// フォント読み込み先(fonts.gstatic.com)への接続を事前に確立し、表示速度を改善する
function myportfolio_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'myportfolio_resource_hints', 10, 2 );

// テーマの基本機能を有効化(<title>タグ自動生成・アイキャッチ画像・カスタムロゴ・ナビゲーションメニュー)
function myportfolio_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );

	register_nav_menus(
		array(
			'primary' => __( 'メインメニュー', 'myportfolio' ),
		)
	);
}
add_action( 'after_setup_theme', 'myportfolio_setup' );

// 作品を管理するためのカスタム投稿タイプ「Works」を登録
function myportfolio_register_works_cpt() {
	register_post_type(
		'works',
		array(
			'labels'       => array(
				'name'          => __( 'Works', 'myportfolio' ),
				'singular_name' => __( 'Work', 'myportfolio' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'works' ),
			'supports'     => array( 'title', 'editor', 'thumbnail' ),
			'menu_icon'    => 'dashicons-portfolio',
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'myportfolio_register_works_cpt' );

// ==================================================
// Swiperスライダー(CSS・JS)読み込み
// 不要になった場合はこのブロックとcss/swiper-bundle.min.css・js/swiper-bundle.min.jsを削除すればOK
// ==================================================
function myportfolio_enqueue_swiper() {
	wp_enqueue_style(
		'swiper-bundle',
		get_template_directory_uri() . '/css/swiper-bundle.min.css',
		array(),
		'14.0.7'
	);

	wp_enqueue_script(
		'swiper-bundle',
		get_template_directory_uri() . '/js/swiper-bundle.min.js',
		array(),
		'14.0.7',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'myportfolio_enqueue_swiper' );

// ==================================================
// メインビジュアルスライダー(mv-slider)の初期化スクリプト読み込み(トップページのみ)
// 不要になった場合はこのブロックとjs/mv-slider.jsを削除すればOK
// ==================================================
function myportfolio_enqueue_mv_slider() {
	if ( is_front_page() ) {
		wp_enqueue_script(
			'myportfolio-mv-slider',
			get_template_directory_uri() . '/js/mv-slider.js',
			array( 'swiper-bundle' ),
			wp_get_theme()->get( 'Version' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'myportfolio_enqueue_mv_slider' );

// ==================================================
// common.js(グローバルナビゲーションの開閉など全ページ共通のJS)読み込み
// 不要になった場合はこのブロックとjs/common.jsを削除すればOK
// ==================================================
function myportfolio_enqueue_common_js() {
	wp_enqueue_script(
		'myportfolio-common',
		get_template_directory_uri() . '/js/common.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'myportfolio_enqueue_common_js' );
