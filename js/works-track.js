// ===== 制作実績抜粋の横スクロール+カスタムスクロールバー =====
// chiburutechpro.comのnews_sectionの仕組みを参考に実装
// 不要になった場合はこのファイルとfunctions.php内の該当ブロックを削除すればOK
document.addEventListener( 'DOMContentLoaded', function () {
	const track = document.getElementById( 'worksTrack' );

	if ( ! track ) {
		return;
	}

	const sbTrack = document.getElementById( 'worksScrollbarTrack' );
	const sbThumb = document.getElementById( 'worksScrollbarThumb' );

	if ( ! sbTrack || ! sbThumb ) {
		return;
	}

	// つまみの幅を「表示できている割合」に応じて更新する
	function updateThumbWidth() {
		const ratio = track.clientWidth / track.scrollWidth;
		sbThumb.style.width = Math.max( ratio * 100, 8 ) + '%';
	}

	function maxScroll() {
		return track.scrollWidth - track.clientWidth;
	}

	function maxThumbLeft() {
		return sbTrack.clientWidth - sbThumb.offsetWidth;
	}

	// つまみの位置(px)からtrackの横スクロール量を計算して反映する
	function setScrollFromThumbLeft( px ) {
		const clamped = Math.min( Math.max( px, 0 ), maxThumbLeft() );
		sbThumb.style.left = clamped + 'px';
		const ratio = maxThumbLeft() === 0 ? 0 : clamped / maxThumbLeft();
		track.scrollLeft = ratio * maxScroll();
	}

	let dragging = false;
	let startX = 0;
	let startLeft = 0;

	// つまみをドラッグして操作
	sbThumb.addEventListener( 'pointerdown', function ( e ) {
		dragging = true;
		startX = e.clientX;
		startLeft = sbThumb.offsetLeft;
		sbThumb.setPointerCapture( e.pointerId );
	} );

	sbThumb.addEventListener( 'pointermove', function ( e ) {
		if ( ! dragging ) {
			return;
		}
		const dx = e.clientX - startX;
		setScrollFromThumbLeft( startLeft + dx );
	} );

	sbThumb.addEventListener( 'pointerup', function () {
		dragging = false;
	} );

	// バーの空いている部分をクリックしたら、その位置までジャンプ
	sbTrack.addEventListener( 'click', function ( e ) {
		if ( e.target === sbThumb ) {
			return;
		}
		const rect = sbTrack.getBoundingClientRect();
		const clickX = e.clientX - rect.left - sbThumb.offsetWidth / 2;
		setScrollFromThumbLeft( clickX );
	} );

	// カード自体をスワイプ/スクロールした場合も、つまみの位置を追従させる
	track.addEventListener( 'scroll', function () {
		const ratio = maxScroll() === 0 ? 0 : track.scrollLeft / maxScroll();
		sbThumb.style.left = ratio * maxThumbLeft() + 'px';
	} );

	window.addEventListener( 'resize', function () {
		updateThumbWidth();
		setScrollFromThumbLeft( sbThumb.offsetLeft );
	} );

	updateThumbWidth();
} );
