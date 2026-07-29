<?php
// ページが見つからない場合(404)に表示されるテンプレート
get_header();
?>

<section class="error-404">
	<h1><?php esc_html_e( 'ページが見つかりません', 'myportfolio' ); ?></h1>
	<p><?php esc_html_e( 'お探しのページは移動または削除された可能性があります。', 'myportfolio' ); ?></p>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php esc_html_e( 'トップページへ戻る', 'myportfolio' ); ?>
	</a>
</section>

<?php get_footer(); ?>
