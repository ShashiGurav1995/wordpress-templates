<?php
/**
 * PNG → JPEG (crop to the exact canvas size, quality 82, progressive).
 * Usage: php to-jpeg.php in.png out.jpg width height
 */
if ( $argc < 5 ) {
	fwrite( STDERR, "usage: php to-jpeg.php in.png out.jpg w h\n" );
	exit( 1 );
}
list( , $in, $out, $w, $h ) = $argv;
$src = imagecreatefrompng( $in );
if ( ! $src ) {
	fwrite( STDERR, "cannot read $in\n" );
	exit( 1 );
}
$dst = imagecreatetruecolor( (int) $w, (int) $h );
imagecopy( $dst, $src, 0, 0, 0, 0, min( (int) $w, imagesx( $src ) ), min( (int) $h, imagesy( $src ) ) );
imageinterlace( $dst, true );
imagejpeg( $dst, $out, 82 );
