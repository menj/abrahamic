<?php
/**
 * Self-test for the starter content: every block that opens also closes, in
 * order, and every article has a pull quote.
 * Run: php tests/seed-content-test.php. Exit code 0 when every check passes.
 *
 * @package Abrahamic
 */

// Run from the command line only: on a web server this file does nothing.
if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$items = json_decode( (string) file_get_contents( dirname( __DIR__ ) . '/inc/seed/content.json' ), true )['items'] ?? array();
$fail  = $items ? 0 : 1;
foreach ( $items as $item ) {
	$open = array();
	$ok   = true;
	preg_match_all( '#<!-- (/?)wp:([a-z0-9/-]+)(?: \{.*?\})? (/?)-->#s', $item['content'], $marks, PREG_SET_ORDER );
	foreach ( $marks as $m ) {
		if ( '/' === $m[3] ) {
			continue;
		}
		if ( '' === $m[1] ) {
			// A paragraph holds text only, never another block.
			$ok     = $ok && 'paragraph' !== end( $open );
			$open[] = $m[2];
		} else {
			$ok = array_pop( $open ) === $m[2] && $ok;
		}
	}
	if ( ! $ok || $open ) {
		++$fail;
		echo 'FAIL: unbalanced blocks in ' . $item['key'] . "\n";
	}
	if ( 'post' === $item['type'] && false === strpos( $item['content'], '<!-- wp:pullquote' ) ) {
		++$fail;
		echo 'FAIL: no pull quote in ' . $item['key'] . "\n";
	}
}

echo $fail ? "$fail failed\n" : count( $items ) . " items checked, all passed\n";
exit( $fail ? 1 : 0 );
