<?php
// Works詳細ページ用テンプレート(カスタム投稿タイプ「works」の個別ページ)
get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	?>
	<div class="container">
		<article <?php post_class(); ?>>
			<h1><?php the_title(); ?></h1>

			<?php if ( has_post_thumbnail() ) : ?>
				<!-- ===== アイキャッチのモーダル表示 ここから ===== -->
				<!-- 不要になった場合はこのブロック・下のworks-modal・css/single.css内の該当ブロック・js/works-modal.jsを削除すればOK -->
				<div class="works-thumbnail">
					<?php
					the_post_thumbnail(
						'large',
						array( 'data-full' => esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) ) )
					);
					?>
				</div>
				<!-- ===== アイキャッチのモーダル表示 ここまで ===== -->
			<?php endif; ?>

			<div class="entry-content">
				<?php the_content(); ?>
			</div>

			<!-- ===== ACFカスタムフィールド(URL・説明) ここから ===== -->
			<!-- 不要になった場合はこのブロックとcss/single.css内の該当ブロックを削除すればOK -->
			<?php
			$works_url         = get_field( 'url' );
			$works_description = get_field( 'description' );
			?>
			<?php if ( $works_url || $works_description ) : ?>
				<div class="works-fields">
					<?php if ( $works_url ) : ?>
						<p class="works-fields-item">
							<strong>【URL】</strong><br>
							<a href="<?php echo esc_url( $works_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $works_url ); ?></a>
						</p>
					<?php endif; ?>

					<?php if ( $works_description ) : ?>
						<p class="works-fields-item">
							<strong>【説明】</strong><br>
							<?php echo nl2br( esc_html( $works_description ) ); ?>
						</p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<!-- ===== ACFカスタムフィールド ここまで ===== -->
		</article>

		<!-- ===== 前の記事/一覧に戻る/次の記事 ここから ===== -->
		<!-- 不要になった場合はこのブロックとcss/single.css内の該当ブロックを削除すればOK -->
		<div class="works-pagination">
			<div class="works-pagination-prev">
				<?php next_post_link( '%link', '前の記事' ); ?>
			</div>
			<div class="works-pagination-back">
				<p class="works-pagination-back-btn">
					<a class="btn-black" href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>">一覧に戻る</a>
				</p>
			</div>
			<div class="works-pagination-next">
				<?php previous_post_link( '%link', '次の記事' ); ?>
			</div>
		</div>
		<!-- ===== 前の記事/一覧に戻る/次の記事 ここまで ===== -->
	</div>
<?php endwhile; ?>

<?php if ( has_post_thumbnail() ) : ?>
	<div class="works-modal" id="worksModal">
		<div class="works-modal-inner">
			<button type="button" class="works-modal-close" aria-label="閉じる"></button>
			<img src="" alt="" class="works-modal-image">
		</div>
	</div>
<?php endif; ?>

<?php get_footer(); ?>
