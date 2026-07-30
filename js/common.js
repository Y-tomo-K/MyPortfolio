// ===== グローバルナビゲーション(ハンバーガーメニュー)の開閉処理 =====
// 不要になった場合はこのファイルとfunctions.php内の該当ブロックを削除すればOK
document.addEventListener( 'DOMContentLoaded', function () {
	const navToggle = document.querySelector( '.nav-toggle' );
	const navList = document.querySelector( '.global-nav-list' );

	if ( ! navToggle || ! navList ) {
		return;
	}

	navToggle.addEventListener( 'click', function () {
		const isOpen = navList.classList.toggle( 'is-open' );
		navToggle.classList.toggle( 'is-active', isOpen );
		navToggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
	} );

	// メニュー内のリンクをクリックしたら閉じる
	navList.querySelectorAll( 'a' ).forEach( function ( link ) {
		link.addEventListener( 'click', function () {
			navList.classList.remove( 'is-open' );
			navToggle.classList.remove( 'is-active' );
			navToggle.setAttribute( 'aria-expanded', 'false' );
		} );
	} );
} );

// ===== PCスクロールでヘッダー配色を切り替え(メインビジュアルを通過したら白背景+黒文字にする) =====
// 不要になった場合はこのブロックとcss/component.css内の該当ブロックを削除すればOK
document.addEventListener( 'DOMContentLoaded', function () {
	const header = document.querySelector( '.site-header' );
	const mainVisual = document.querySelector( '.mv-slider' );

	if ( ! header ) {
		return;
	}

	// メインビジュアルが無いページはヘッダーを常に白背景+黒文字にする
	if ( ! mainVisual ) {
		header.classList.add( 'is-scrolled' );
		return;
	}

	function toggleHeaderColor() {
		const threshold = mainVisual.offsetHeight - header.offsetHeight;
		if ( window.scrollY >= threshold ) {
			header.classList.add( 'is-scrolled' );
		} else {
			header.classList.remove( 'is-scrolled' );
		}
	}

	toggleHeaderColor();
	window.addEventListener( 'scroll', toggleHeaderColor, { passive: true } );
	window.addEventListener( 'resize', toggleHeaderColor );
} );
