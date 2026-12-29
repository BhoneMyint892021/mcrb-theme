<?php
/**
 * Makes assets/css/main.min.css from assets/css/main.css.
 *
 * Run it before each commit that changes main.css (command line only):
 *
 *     php tools/minify-css.php
 *
 * (tools/minify-css.py does exactly the same where PHP is not installed:
 * python tools/minify-css.py.) The theme loads main.min.css only while its
 * first line holds the md5 of the current main.css (inc/assets.php,
 * mcrb_css_file()), so a forgotten run never serves old styles: main.css is
 * used instead.
 *
 * Safe minifying only: comments go, whitespace is collapsed, and spaces are
 * removed only around { } ; , > and after ":" (never before ":", so
 * ":lang(th) :is(h1)" keeps its descendant space; never around + or -, so
 * calc() keeps working). Quoted strings are never touched.
 *
 * @package MCRB
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 1 );
}

$mcrb_dir = dirname( __DIR__ );
$mcrb_src = $mcrb_dir . '/assets/css/main.css';
$mcrb_out = $mcrb_dir . '/assets/css/main.min.css';

$mcrb_css  = str_replace( "\r\n", "\n", (string) file_get_contents( $mcrb_src ) );
$mcrb_hash = md5( $mcrb_css );

// 1. One pass, left to right: comments go, quoted strings are put aside
// (an apostrophe in a comment never starts a string).
$mcrb_strings = array();
$mcrb_css     = preg_replace_callback(
	'#/\*.*?\*/|"(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'#s',
	static function ( $m ) use ( &$mcrb_strings ) {
		if ( 0 === strpos( $m[0], '/*' ) ) {
			return ' ';
		}
		$mcrb_strings[] = $m[0];
		return "\x01" . ( count( $mcrb_strings ) - 1 ) . "\x01";
	},
	$mcrb_css
);
// 2. Whitespace, spaces around { } ; , > and after ":".
$mcrb_css = preg_replace( '/\s+/', ' ', $mcrb_css );
$mcrb_css = preg_replace( '/\s*([{};,>])\s*/', '$1', $mcrb_css );
$mcrb_css = preg_replace( '/:\s+/', ':', $mcrb_css );
$mcrb_css = str_replace( ';}', '}', trim( $mcrb_css ) );
// 3. Strings back.
$mcrb_css = preg_replace_callback(
	"/\x01(\\d+)\x01/",
	static function ( $m ) use ( $mcrb_strings ) {
		return $mcrb_strings[ (int) $m[1] ];
	},
	$mcrb_css
);

file_put_contents( $mcrb_out, '/* mcrb-min source:' . $mcrb_hash . " (made by tools/minify-css from main.css, do not edit) */\n" . $mcrb_css . "\n" );
printf( "main.min.css: %d bytes (main.css %d bytes)\n", filesize( $mcrb_out ), filesize( $mcrb_src ) );
