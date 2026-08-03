<?php
// works_categoryタクソノミー(Works専用カテゴリー)のアーカイブページ用テンプレート
// archive-works.php(/works/)と同じデザインを共有する
get_header();

$current_category = get_queried_object();
$current_cat_slug  = ! empty( $current_category->slug ) ? $current_category->slug : '';
?>

<div class="container">
	<h1><?php single_term_title(); ?></h1>

	<!-- ===== カテゴリー絞り込みタブ ここから ===== -->
	<!-- 不要になった場合はこのブロックとcss/archive-works.css内の該当箇所を削除すればOK -->
	<ul class="category_link_list">
		<li><a class="black" href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>#work_whole"><?php esc_html_e( 'すべてみる', 'myportfolio' ); ?></a></li>
		<?php
		// 表示順を指定(業務→作品→学習)。archive-works.phpと同じ順番
		$works_category_order = array( 'business', 'work', 'study' );
		foreach ( $works_category_order as $slug ) :
			$cat = get_term_by( 'slug', $slug, 'works_category' );
			if ( ! $cat ) {
				continue;
			}
			?>
			<li>
				<a class="<?php echo esc_attr( $cat->slug ); ?>" href="<?php echo esc_url( get_term_link( $cat ) ); ?>#cat_<?php echo esc_attr( $cat->slug ); ?>">
					<?php echo esc_html( $cat->name ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<!-- ===== カテゴリー絞り込みタブ ここまで ===== -->

	<div id="cat_<?php echo esc_attr( $current_cat_slug ); ?>" class="blog_list">
		<?php if ( have_posts() ) : ?>

			<!-- ===== Works一覧カード(archive-works.phpと共通) ここから ===== -->
			<div class="work-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( array( 'post-item' ) ); ?>>
						<div class="post-thumbnail">
							<a href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium' ); ?>
								<?php else : ?>
									<!-- アイキャッチが無い場合のプレースホルダー画像 -->
									<img src="<?php echo esc_url( get_theme_file_uri( '/image/no_image.png' ) ); ?>" alt="No Image">
								<?php endif; ?>
							</a>
						</div>
						<div class="post-content">
							<?php
							$works_categories = get_the_terms( get_the_ID(), 'works_category' );
							if ( $works_categories && ! is_wp_error( $works_categories ) ) :
								?>
								<span class="post-category <?php echo esc_attr( $works_categories[0]->slug ); ?>">
									<?php echo esc_html( $works_categories[0]->name ); ?>
								</span>
							<?php endif; ?>
							<time class="post-date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
							<h2 class="post-title">
								<a href="<?php the_permalink(); ?>">
									<?php the_title(); ?>
								</a>
							</h2>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<!-- ===== Works一覧カード ここまで ===== -->

			<!-- ===== ページネーション(chiburutechpro.com/news/を参考) ここから ===== -->
			<!-- 不要になった場合はこのブロックとcss/archive-works.css内の該当箇所を削除すればOK -->
			<div class="pagination">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => '<span class="screen-reader-text">前のページへ</span>',
						'next_text' => '<span class="screen-reader-text">次のページへ</span>',
					)
				);
				?>
			</div>
			<!-- ===== ページネーション ここまで ===== -->

		<?php else : ?>
			<p><?php esc_html_e( '作品がまだありません。', 'myportfolio' ); ?></p>
		<?php endif; ?>
	</div>
</div>

<?php get_footer(); ?>
