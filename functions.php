<?php
// テーマ内ファイルの更新日時をバージョン番号として返す(編集のたびにキャッシュを自動的に破棄させるため)
// 以前はwp_get_theme()->get('Version')固定だったため、CSS/JSを編集してもURLが変わらずブラウザキャッシュが残ってしまっていた
function myportfolio_asset_version( $relative_path ) {
	$full_path = get_template_directory() . $relative_path;
	return file_exists( $full_path ) ? filemtime( $full_path ) : '1.0.0';
}

// リセットCSS・Google Fonts(Plus Jakarta Sans)・テーマ本体のstyle.cssを読み込む
function myportfolio_enqueue_styles() {
	$theme_uri = get_template_directory_uri();

	// リセットCSS(最初に読み込む)
	wp_enqueue_style(
		'myportfolio-reset',
		$theme_uri . '/css/reset.css',
		array(),
		myportfolio_asset_version( '/css/reset.css' )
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
		myportfolio_asset_version( '/style.css' )
	);

	// 共通コンポーネント(ヘッダー・フッター・ボタンなど)のスタイル(全ページで読み込む)
	wp_enqueue_style(
		'myportfolio-component',
		$theme_uri . '/css/component.css',
		array( 'myportfolio-style' ),
		myportfolio_asset_version( '/css/component.css' )
	);

	// トップページ専用のスタイル(front-page.php表示時のみ読み込む)
	if ( is_front_page() ) {
		wp_enqueue_style(
			'myportfolio-front-page',
			$theme_uri . '/css/front-page.css',
			array( 'myportfolio-component' ),
			myportfolio_asset_version( '/css/front-page.css' )
		);
	}

	// 固定ページ専用のスタイル(page.php表示時のみ読み込む)
	if ( is_page() ) {
		wp_enqueue_style(
			'myportfolio-page',
			$theme_uri . '/css/page.css',
			array( 'myportfolio-component' ),
			myportfolio_asset_version( '/css/page.css' )
		);
	}

	// 個別投稿ページ専用のスタイル(single.php・single-works.php表示時のみ読み込む)
	if ( is_single() ) {
		wp_enqueue_style(
			'myportfolio-single',
			$theme_uri . '/css/single.css',
			array( 'myportfolio-component' ),
			myportfolio_asset_version( '/css/single.css' )
		);
	}

	// Works一覧ページ専用のスタイル(archive-works.php・taxonomy-works_category.php表示時のみ読み込む。カード・カテゴリーバッジのデザインを共有するため)
	if ( is_post_type_archive( 'works' ) || is_tax( 'works_category' ) ) {
		wp_enqueue_style(
			'myportfolio-archive-works',
			$theme_uri . '/css/archive-works.css',
			array( 'myportfolio-component' ),
			myportfolio_asset_version( '/css/archive-works.css' )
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

// Works一覧ページ・Worksカテゴリー別ページの表示件数を4件にする
function myportfolio_works_posts_per_page( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( is_post_type_archive( 'works' ) || is_tax( 'works_category' ) ) ) {
		$query->set( 'posts_per_page', 4 );
	}
}
add_action( 'pre_get_posts', 'myportfolio_works_posts_per_page' );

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
			'menu_position' => 5, // 「投稿」の直下に表示
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'myportfolio_register_works_cpt' );

// Worksのパーマリンクは基本は投稿ID(/works/123/)。ただしタイトルから自動生成されたスラッグと
// 異なる(=手動で編集された)場合は、そのスラッグをパーマリンクとして使う
// $leavenameがtrueの場合は管理画面のスラッグ編集UI(get_sample_permalink)からの呼び出しなので上書きしない
function myportfolio_works_permalink( $post_link, $post, $leavename ) {
	if ( 'works' !== $post->post_type || $leavename ) {
		return $post_link;
	}

	$auto_slug = sanitize_title( $post->post_title );

	if ( ! empty( $post->post_name ) && $post->post_name !== $auto_slug ) {
		$post_link = home_url( '/works/' . $post->post_name . '/' );
	} else {
		$post_link = home_url( '/works/' . $post->ID . '/' );
	}

	return $post_link;
}
add_filter( 'post_type_link', 'myportfolio_works_permalink', 10, 3 );

// /works/数字/ というURLへのアクセスをWorks投稿として認識させる
function myportfolio_works_rewrite_rule() {
	add_rewrite_rule( '^works/([0-9]+)/?$', 'index.php?post_type=works&p=$matches[1]', 'top' );
}
add_action( 'init', 'myportfolio_works_rewrite_rule' );

// Works投稿本文内のリンクに自動でtarget="_blank"を付与(既に指定済みのリンクは対象外)
function myportfolio_works_content_target_blank( $content ) {
	if ( 'works' !== get_post_type() ) {
		return $content;
	}

	return preg_replace_callback(
		'/<a\s+(?![^>]*target=)([^>]*href=["\'][^"\']+["\'][^>]*)>/i',
		function ( $matches ) {
			return '<a ' . $matches[1] . ' target="_blank" rel="noopener noreferrer">';
		},
		$content
	);
}
add_filter( 'the_content', 'myportfolio_works_content_target_blank' );

// Works専用のカテゴリー(タクソノミー)を登録
function myportfolio_register_works_category_taxonomy() {
	register_taxonomy(
		'works_category',
		'works',
		array(
			'labels'       => array(
				'name'          => __( 'カテゴリー', 'myportfolio' ),
				'singular_name' => __( 'カテゴリー', 'myportfolio' ),
			),
			'hierarchical'  => true, // 通常のカテゴリーと同じ階層構造(親子)を持てるようにする
			'public'        => true,
			'show_in_rest'  => true,
			'rewrite'       => array( 'slug' => 'works-category' ),
			'default_term'  => array(
				'name' => '業務',
				'slug' => 'business',
			),
		)
	);
}
add_action( 'init', 'myportfolio_register_works_category_taxonomy' );

// Works一覧画面(管理画面)に「カテゴリー」列を追加
function myportfolio_works_columns( $columns ) {
	$columns['works_category'] = __( 'カテゴリー', 'myportfolio' );
	return $columns;
}
add_filter( 'manage_works_posts_columns', 'myportfolio_works_columns' );

// 追加した「カテゴリー」列の中身を出力
function myportfolio_works_columns_content( $column, $post_id ) {
	if ( 'works_category' === $column ) {
		$terms = get_the_term_list( $post_id, 'works_category', '', ', ' );
		echo $terms ? $terms : '—';
	}
}
add_action( 'manage_works_posts_custom_column', 'myportfolio_works_columns_content', 10, 2 );

// Works専用のタグ(タクソノミー)を登録
function myportfolio_register_works_tag_taxonomy() {
	register_taxonomy(
		'works_tag',
		'works',
		array(
			'labels'       => array(
				'name'          => __( 'タグ', 'myportfolio' ),
				'singular_name' => __( 'タグ', 'myportfolio' ),
			),
			'hierarchical' => false, // カテゴリーと違い親子関係を持たないフラットな分類
			'public'       => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'works-tag' ),
		)
	);
}
add_action( 'init', 'myportfolio_register_works_tag_taxonomy' );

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
			myportfolio_asset_version( '/js/mv-slider.js' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'myportfolio_enqueue_mv_slider' );

// ==================================================
// 制作実績抜粋の横スクロール+カスタムスクロールバー初期化スクリプト読み込み(トップページのみ)
// 不要になった場合はこのブロックとjs/works-track.jsを削除すればOK
// ==================================================
function myportfolio_enqueue_works_track() {
	if ( is_front_page() ) {
		wp_enqueue_script(
			'myportfolio-works-track',
			get_template_directory_uri() . '/js/works-track.js',
			array(),
			myportfolio_asset_version( '/js/works-track.js' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'myportfolio_enqueue_works_track' );

// ==================================================
// common.js(グローバルナビゲーションの開閉など全ページ共通のJS)読み込み
// 不要になった場合はこのブロックとjs/common.jsを削除すればOK
// ==================================================
function myportfolio_enqueue_common_js() {
	wp_enqueue_script(
		'myportfolio-common',
		get_template_directory_uri() . '/js/common.js',
		array(),
		myportfolio_asset_version( '/js/common.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'myportfolio_enqueue_common_js' );

// ==================================================
// Worksアイキャッチのモーダル表示スクリプト読み込み(Works詳細ページのみ)
// 不要になった場合はこのブロックとjs/works-modal.jsを削除すればOK
// ==================================================
function myportfolio_enqueue_works_modal() {
	if ( is_singular( 'works' ) ) {
		wp_enqueue_script(
			'myportfolio-works-modal',
			get_template_directory_uri() . '/js/works-modal.js',
			array(),
			myportfolio_asset_version( '/js/works-modal.js' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'myportfolio_enqueue_works_modal' );

// ==================================================
// Contact Form 7が自動で挿入する<p>・<br>タグを無効化
// 不要になった場合はこのブロックを削除すればOK
// ==================================================
add_filter( 'wpcf7_autop_or_not', '__return_false' );
