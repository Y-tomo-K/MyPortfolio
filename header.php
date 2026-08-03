<?php
// 全ページ共通のヘッダー部分(<head>とサイトヘッダー)
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<header class="site-header">
		<?php
		// トップページのみロゴをh1にする(他ページは各ページ本文のh1と重複しないようdivのままにする)
		$site_title_tag = is_front_page() ? 'h1' : 'div';
		?>
		<div class="site-branding">
			<<?php echo esc_attr($site_title_tag); ?> class="site-title-heading">
				<?php if (has_custom_logo()) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a href="<?php echo esc_url(home_url('/')); ?>" class="site-title">
						<img src="<?php echo esc_url(get_template_directory_uri() . '/image/my_icon_g.png'); ?>" alt="<?php bloginfo('name'); ?>" class="site-title-logo">
					</a>
				<?php endif; ?>
			</<?php echo esc_attr($site_title_tag); ?>>
		</div>

		<!-- ===== グローバルナビゲーション ここから ===== -->
		<!-- 不要になった場合はこのブロック・css/component.css内の該当箇所・js/common.jsを削除すればOK -->
		<nav class="global-nav">
			<ul class="global-nav-list">
				<li><a href="<?php echo esc_url(home_url('/works/')); ?>">制作実績</a></li>
				<li><a href="<?php echo esc_url(home_url('/#skills')); ?>">スキル</a></li>
				<li><a href="<?php echo esc_url(home_url('/#profile')); ?>">プロフィール</a></li>
				<li><a href="<?php echo esc_url(home_url('/#contact')); ?>">お問い合わせ</a></li>
			</ul>

			<button type="button" class="nav-toggle" aria-label="メニューの開閉" aria-expanded="false">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</nav>
		<!-- ===== グローバルナビゲーション ここまで ===== -->
	</header>

	<main class="site-main">