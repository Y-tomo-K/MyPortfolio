<?php
// Google Fonts(Plus Jakarta Sans)とテーマ本体のstyle.cssを読み込む
function myportfolio_enqueue_styles() {
	// Google FontsからPlus Jakarta Sansを読み込み(ウェイト400〜800、display=swapで読み込み中のちらつきを軽減)
	wp_enqueue_style(
		'myportfolio-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	// テーマ本体のstyle.css(フォントの後に読み込まれるよう依存関係を指定)
	wp_enqueue_style(
		'myportfolio-style',
		get_stylesheet_uri(),
		array( 'myportfolio-google-fonts' ),
		wp_get_theme()->get( 'Version' )
	);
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
