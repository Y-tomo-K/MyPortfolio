<?php
// Works一覧ページ用テンプレート(カスタム投稿タイプ「works」のアーカイブ)
get_header();
?>

<h1><?php esc_html_e( 'Works', 'myportfolio' ); ?></h1>

<?php if ( have_posts() ) : ?>

	<div class="work-list">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<a href="<?php the_permalink(); ?>">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'medium' ); ?>
					<?php endif; ?>
					<h2><?php the_title(); ?></h2>
				</a>
			</article>
		<?php endwhile; ?>
	</div>

	<?php the_posts_navigation(); ?>

<?php else : ?>

	<p><?php esc_html_e( '作品がまだありません。', 'myportfolio' ); ?></p>

<?php endif; ?>

<?php get_footer(); ?>
