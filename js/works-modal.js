// ===== Worksアイキャッチのモーダル表示 =====
// 不要になった場合はこのファイルと single-works.php・css/single.css・functions.php内の該当箇所を削除すればOK
document.addEventListener( 'DOMContentLoaded', function () {
	const trigger = document.querySelector( '.works-thumbnail' );
	const modal = document.querySelector( '.works-modal' );

	if ( ! trigger || ! modal ) {
		return;
	}

	const modalImage = modal.querySelector( '.works-modal-image' );
	const closeBtn = modal.querySelector( '.works-modal-close' );
	const img = trigger.querySelector( 'img' );

	function openModal() {
		if ( img ) {
			modalImage.src = img.getAttribute( 'data-full' ) || img.src;
			modalImage.alt = img.alt;
		}
		modal.classList.add( 'is-open' );
	}

	function closeModal() {
		modal.classList.remove( 'is-open' );
	}

	trigger.addEventListener( 'click', openModal );
	closeBtn.addEventListener( 'click', closeModal );

	// 画像そのもの以外(ダーク背景・余白部分)をクリックした時は閉じる
	modal.addEventListener( 'click', function ( e ) {
		if ( e.target !== modalImage ) {
			closeModal();
		}
	} );
} );
