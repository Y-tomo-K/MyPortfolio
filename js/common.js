// ===== スクロールでフワッと表示(reveal) =====
// .revealクラスが付いた要素が画面に入ったら.is-visibleを付与し、CSS側のtransitionでフェードインさせる
// 不要になった場合はこのブロックとcss/component.css内の.revealを削除すればOK
document.addEventListener( 'DOMContentLoaded', function () {
	const targets = document.querySelectorAll( '.reveal, .reveal-left, .reveal-right' );

	if ( ! targets.length ) {
		return;
	}

	// 対応していない古いブラウザでは、最初から表示しておく
	if ( ! ( 'IntersectionObserver' in window ) ) {
		targets.forEach( function ( el ) {
			el.classList.add( 'is-visible' );
		} );
		return;
	}

	const observer = new IntersectionObserver( function ( entries, obs ) {
		entries.forEach( function ( entry ) {
			if ( entry.isIntersecting ) {
				entry.target.classList.add( 'is-visible' );
				obs.unobserve( entry.target );
			}
		} );
	}, { threshold: 0.2 } );

	targets.forEach( function ( el ) {
		observer.observe( el );
	} );
} );

// ===== ウィンドウリサイズ中はtransitionを無効化 =====
// PC⇔スマホの境界(768px)をブラウザ幅の変更でまたいだ瞬間、
// .global-nav-listなどのtransitionが誤って再生されてしまう(一瞬映って上に消える)のを防ぐ
// 不要になった場合はこのブロックとcss/component.css内の.resize-transition-offを削除すればOK
( function () {
	let resizeTimer;
	window.addEventListener( 'resize', function () {
		document.documentElement.classList.add( 'resize-transition-off' );
		clearTimeout( resizeTimer );
		resizeTimer = setTimeout( function () {
			document.documentElement.classList.remove( 'resize-transition-off' );
		}, 200 );
	} );
} )();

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

// ===== スムーススクロール(#リンク) =====
// 不要になった場合はこのブロックを削除すればOK

// 別ページから#付きURLで直接開いた時、ブラウザ自身のジャンプ機能が働かないよう、
// URLからハッシュを一旦取り除いておく(画像読み込みによるレイアウト変化で、
// ブラウザが後からもう一度ジャンプし直して「カクン」となる二度手間を防ぐため)
var initialHash = '';
if ( window.location.hash ) {
	// ハッシュがある時だけ、ブラウザの自動スクロール復元を止めて自前でスクロールさせる
	// (ハッシュが無い通常のリロードでは、ブラウザ標準のスクロール位置復元を邪魔しないようにする)
	if ( 'scrollRestoration' in history ) {
		history.scrollRestoration = 'manual';
	}
	initialHash = window.location.hash;
	history.replaceState( null, '', window.location.pathname + window.location.search );
}

document.addEventListener( 'DOMContentLoaded', function () {
	const header = document.querySelector( '.site-header' );

	// ヘッダーの高さ分だけオフセットして、指定した要素までスムーススクロールする
	function scrollToTarget( target ) {
		const headerHeight = header ? header.offsetHeight : 0;
		const targetTop = target.getBoundingClientRect().top + window.scrollY - headerHeight;
		window.scrollTo( { top: targetTop, behavior: 'smooth' } );
	}

	// href*="#" にすることで、"/works/#work_whole" のような別ページ+ハッシュのリンクも対象にする
	document.querySelectorAll( 'a[href*="#"]' ).forEach( function ( link ) {
		link.addEventListener( 'click', function ( e ) {
			const rawHref = link.getAttribute( 'href' ) || '';
			// パスとクエリが今のページと同じかどうかで「同一ページ内のリンクか」を判定する
			const isSamePage = link.pathname === location.pathname && link.search === location.search;

			// hrefの末尾が「#」だけ(id指定なし) = ページトップへ
			if ( rawHref.endsWith( '#' ) ) {
				if ( ! isSamePage ) {
					return; // 別ページへのリンクなら通常通り遷移させる
				}
				e.preventDefault();
				window.scrollTo( { top: 0, behavior: 'smooth' } );
				return;
			}

			const hash = link.hash;
			if ( ! hash || ! isSamePage ) {
				return; // 別ページへのリンクなら通常通り遷移させる
			}

			const target = document.querySelector( hash );

			// 対応する要素が無い場合は通常のリンク動作に任せる
			if ( ! target ) {
				return;
			}

			e.preventDefault();
			scrollToTarget( target );
		} );
	} );

	// 別ページから#付きURLで直接開いた場合も、同じ計算でスムーススクロールさせる
	if ( initialHash ) {
		const target = document.querySelector( initialHash );
		if ( target ) {
			const runScroll = function () {
				// 画像読み込み後のレイアウト確定を1フレーム待ってからスクロールする
				requestAnimationFrame( function () {
					requestAnimationFrame( function () {
						scrollToTarget( target );
						// URLにハッシュを戻す(見た目・共有用。再ジャンプは発生しない)
						history.replaceState( null, '', initialHash );
					} );
				} );
			};

			// このスクリプトはフッターで読み込まれるため、実行時点で既にloadイベントが
			// 発生し終えている(readyStateがcomplete)場合があり、その場合はloadを待っても発火しない
			if ( document.readyState === 'complete' ) {
				runScroll();
			} else {
				window.addEventListener( 'load', runScroll );
			}
		}
	}
} );
