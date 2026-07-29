<?php
// 他の専用テンプレートが無い場合に使われる基本テンプレート(ブログ投稿一覧など)
get_header();
?>

<?php if ( have_posts() ) : ?>

	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class(); ?>>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<div class="entry-content">
				<?php the_excerpt(); ?>
			</div>
		</article>
	<?php endwhile; ?>

	<?php the_posts_navigation(); ?>

<?php else : ?>

	<p><?php esc_html_e( '投稿が見つかりませんでした。', 'myportfolio' ); ?></p>

<?php endif; ?>

<?php get_footer(); ?>
