// メインビジュアルスライダー(Swiperのfadeエフェクトで画像がフワッと切り替わる)
// 不要になった場合はこのファイルとfunctions.php内の該当ブロックを削除すればOK
document.addEventListener( 'DOMContentLoaded', function () {
	new Swiper( '.mv-swiper', {
		effect: 'fade',
		fadeEffect: {
			crossFade: true,
		},
		loop: true,
		speed: 1500,
		autoplay: {
			delay: 4000,
			disableOnInteraction: false,
		},
	} );
} );
