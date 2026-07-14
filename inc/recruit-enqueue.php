<?php
/**
 * 採用サイト用アセットの読み込み
 *
 * テーマの functions.php に以下を追記して読み込んでください:
 *
 *   require get_theme_file_path( 'inc/recruit-enqueue.php' );
 *
 * @package Yamachu_Recruit
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/* Contact Form 7 のフォームID（作成後に数値へ変更） */
if ( ! defined( 'YMC_RECRUIT_CF7_ID' ) ) {
	define( 'YMC_RECRUIT_CF7_ID', 0 );
}

/**
 * 採用ページテンプレート表示時のみ CSS / JS / Web フォントを読み込む。
 */
function ymc_recruit_enqueue_assets() {

	if ( ! is_page_template( 'page-recruit.php' ) ) {
		return;
	}

	$ver = '1.0.0';

	// Google Fonts（Barlow Semi Condensed + Noto Sans JP）
	wp_enqueue_style(
		'ymc-recruit-fonts',
		'https://fonts.googleapis.com/css2?family=Barlow+Semi+Condensed:wght@500;600&family=Noto+Sans+JP:wght@400;500;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'ymc-recruit',
		get_theme_file_uri( 'assets/recruit/css/recruit.css' ),
		array( 'ymc-recruit-fonts' ),
		$ver
	);

	wp_enqueue_script(
		'ymc-recruit',
		get_theme_file_uri( 'assets/recruit/js/recruit.js' ),
		array(),
		$ver,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ymc_recruit_enqueue_assets' );

/**
 * preconnect で Google Fonts の読み込みを高速化。
 */
function ymc_recruit_resource_hints( $hints, $relation_type ) {
	if ( 'preconnect' === $relation_type && is_page_template( 'page-recruit.php' ) ) {
		$hints[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $hints;
}
add_filter( 'wp_resource_hints', 'ymc_recruit_resource_hints', 10, 2 );
