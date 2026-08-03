<?php
// 固定ページ「送信完了(サンクス)画面」専用テンプレート(スラッグ: thanks)
get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?>>
		<div class="container">
			<h1><?php the_title(); ?></h1>
			<p class="thanks-message">お問合せありがとうございます。<br>送信が完了しました。</p>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</article>
<?php endwhile; ?>

<?php get_footer(); ?>
