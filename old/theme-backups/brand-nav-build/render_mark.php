<?php
// Usage: php render_mark.php <functions-new.php> <function_name>
// Prints the SVG returned by the logo-mark function (stubbed WP helpers).
function esc_attr( $s ) { return $s; }
function esc_html( $s ) { return $s; }
$src = file_get_contents( $argv[1] );
// Keep only the first function (the mark).
if ( ! preg_match( '/function\s+' . preg_quote( $argv[2], '/' ) . '\s*\(.*?\n}\n/s', $src, $m ) ) {
	fwrite( STDERR, "not found\n" );
	exit( 1 );
}
eval( $m[0] );
$f = $argv[2];
echo $f( 48 );
