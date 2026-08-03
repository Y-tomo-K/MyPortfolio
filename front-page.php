<?php
// トップページ専用テンプレート(固定ページ「front-page.php」より優先される最上位テンプレート)
get_header();
?>

<!-- ===== メインビジュアルスライダー(Swiper fadeエフェクト) ここから ===== -->
<section class="mv-slider">
	<div class="swiper mv-swiper">
		<div class="swiper-wrapper">
			<div class="swiper-slide">
				<img src="<?php echo esc_url(get_template_directory_uri() . '/image/my_top_1.webp'); ?>" alt="">
			</div>
			<div class="swiper-slide">
				<img src="<?php echo esc_url(get_template_directory_uri() . '/image/my_top_2.webp'); ?>" alt="">
			</div>
			<div class="swiper-slide">
				<img src="<?php echo esc_url(get_template_directory_uri() . '/image/my_top_3.webp'); ?>" alt="">
			</div>
		</div>
	</div>

	<div class="mv-text">
		<span class="mv-text-part mv-text-left">Hello</span>
		<span class="mv-text-part mv-text-right">&amp;</span>
		<span class="mv-text-part mv-text-left">Welcome!</span>
	</div>
</section>
<!-- ===== メインビジュアルスライダー ここまで ===== -->


<!-- ===== 制作実績抜粋(横スクロール+カスタムスクロールバー、chiburutechpro.comのnews_sectionを参考) ここから ===== -->
<!-- 不要になった場合はこのブロックとcss/front-page.css内の該当ブロック・js/works-track.jsを削除すればOK -->
<section class="works-highlight">
	<div class="container">
		<h2 class="front-title reveal"><?php esc_html_e('制作実績', 'myportfolio'); ?></h2>

		<div class="track-wrap reveal">
			<div class="track" id="worksTrack">
				<?php
				// 最新の作品を5件表示
				$works_query = new WP_Query(
					array(
						'post_type'      => 'works',
						'posts_per_page' => 5,
					)
				);
				?>

				<?php if ($works_query->have_posts()) : ?>
					<?php
					while ($works_query->have_posts()) :
						$works_query->the_post();

						$works_categories = get_the_terms(get_the_ID(), 'works_category');
						$cat_name         = ($works_categories && ! is_wp_error($works_categories)) ? $works_categories[0]->name : '';
						$cat_slug         = ($works_categories && ! is_wp_error($works_categories)) ? $works_categories[0]->slug : '';

						// タイトルを50文字で切り詰める(マルチバイト対応)
						$max_length = 50;
						$title      = get_the_title();
						if (mb_strlen($title) > $max_length) {
							$title = mb_substr($title, 0, $max_length) . '…';
						}
					?>
						<article class="card">
							<a href="<?php the_permalink(); ?>">
								<div class="thumb">
									<?php if (has_post_thumbnail()) : ?>
										<?php the_post_thumbnail('medium'); ?>
									<?php else : ?>
										<!-- アイキャッチが無い場合のプレースホルダー画像 -->
										<img src="<?php echo esc_url(get_theme_file_uri('/image/no_image.png')); ?>" alt="No Image">
									<?php endif; ?>
								</div>
								<div class="meta">
									<?php if ($cat_name) : ?>
										<span class="post-category <?php echo esc_attr($cat_slug); ?>"><?php echo esc_html($cat_name); ?></span>
									<?php endif; ?>
									<span class="date"><?php echo esc_html(get_the_date()); ?></span>
								</div>
								<h3><?php echo esc_html($title); ?></h3>
							</a>
						</article>
					<?php endwhile; ?>
				<?php endif; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		</div>

		<div class="scrollbar-wrap reveal">
			<div class="scrollbar-track" id="worksScrollbarTrack">
				<div class="scrollbar-thumb" id="worksScrollbarThumb"></div>
			</div>
			<a class="btn-black" href="<?php echo esc_url(get_post_type_archive_link('works')); ?>">一覧を見る</a>
		</div>
	</div>
</section>
<!-- ===== 制作実績抜粋 ここまで ===== -->

<!-- ===== スキル ここから ===== -->
<!-- 不要になった場合はこのブロックを削除すればOK -->
<section class="skills" id="skills">
	<div class="container">
		<h2 class="front-title reveal"><?php esc_html_e('スキル', 'myportfolio'); ?></h2>

		<table class="skills-table reveal">
			<tbody>
				<tr>
					<th>担当業務</th>
					<td>コーディング(経験年数:8年)</td>
				</tr>
				<tr>
					<th>言語・フレームワーク</th>
					<td>HTML(8年)、CSS(8年)、JavaScript(5年)、PHP(3年)</td>
				</tr>
				<tr>
					<th>その他</th>
					<td>WordPress(3年)、Photoshop、Excel</td>
				</tr>
				<tr>
					<th>スキルレベル</th>
					<td>通常使用に問題なし(HTML, CSS, JavaScript, WordPress)</td>
				</tr>
			</tbody>
		</table>
	</div>
</section>
<!-- ===== スキル ここまで ===== -->

<!-- ===== プロフィール ここから ===== -->
<!-- 不要になった場合はこのブロックを削除すればOK -->
<section class="profile" id="profile">
	<div class="container">
		<h2 class="front-title reveal"><?php esc_html_e( 'プロフィール', 'myportfolio' ); ?></h2>

		<div class="profile-inner">
			<div class="profile-text reveal-left">
				<dl class="profile-history">
					<dt>2017年</dt>
					<dd>WEB制作職業訓練校卒業</dd>

					<dt>2017年</dt>
					<dd>WEB業界へ転職</dd>

					<dt>2017年</dt>
					<dd>株式会社KILAMEK</dd>

					<dt>2018年</dt>
					<dd>派遣会社【フェローズ】に登録</dd>

					<dt>2020年</dt>
					<dd>株式会社アップドラフト</dd>

					<dt>2026年</dt>
					<dd>経済産業省 関東経済産業局</dd>
				</dl>
			</div>

			<div class="profile-image reveal-right">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/image/my_img_1.jpg' ); ?>" alt="">
			</div>
		</div>
	</div>
</section>
<!-- ===== プロフィール ここまで ===== -->

<!-- ===== お問合せ ここから ===== -->
<!-- 不要になった場合はこのブロックを削除すればOK -->
<section class="contact" id="contact">
	<div class="container">
		<h2 class="front-title reveal"><?php esc_html_e( 'お問合せ', 'myportfolio' ); ?></h2>

		<div class="reveal">
			<?php echo do_shortcode( '[contact-form-7 id="823f55b" title="お問合せ"]' ); ?>
		</div>
	</div>
</section>
<!-- ===== お問合せ ここまで ===== -->

<?php get_footer(); ?>