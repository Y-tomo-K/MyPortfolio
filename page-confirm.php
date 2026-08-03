<?php
// 固定ページ「確認画面」専用テンプレート(スラッグ: confirm)
// Contact Form 7の確認用フォームを、この固定ページの本文に貼り付けて使用する
get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?>>
		<div class="container">
			<h1><?php the_title(); ?></h1>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</article>
<?php endwhile; ?>

<?php get_footer(); ?>
