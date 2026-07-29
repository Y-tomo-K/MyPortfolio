<?php
// トップページ専用テンプレート(固定ページ「front-page.php」より優先される最上位テンプレート)
get_header();
?>

<section class="hero">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</section>

<section class="works-highlight">
	<h2><?php esc_html_e( 'Works', 'myportfolio' ); ?></h2>

	<?php
	// 最新の作品を3件だけ表示
	$works_query = new WP_Query(
		array(
			'post_type'      => 'works',
			'posts_per_page' => 3,
		)
	);
	?>

	<?php if ( $works_query->have_posts() ) : ?>
		<div class="work-list">
			<?php
			while ( $works_query->have_posts() ) :
				$works_query->the_post();
				?>
				<article class="work-item">
					<a href="<?php the_permalink(); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'medium' ); ?>
						<?php endif; ?>
						<h3><?php the_title(); ?></h3>
					</a>
				</article>
			<?php endwhile; ?>
		</div>
	<?php endif; ?>
	<?php wp_reset_postdata(); ?>

	<a href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>">
		<?php esc_html_e( 'View all works', 'myportfolio' ); ?>
	</a>
</section>

<?php get_footer(); ?>
