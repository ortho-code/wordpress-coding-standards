<?php

declare( strict_types=1 );

use Symfony\Component\Finder\Finder;

/*
 * The files editorconfig-cli checks: everything git does not ignore, outside vendor, except PHP.
 * phpcs checks the whitespace of PHP files and understands docblocks, where editorconfig-cli flags the ` * ` of every docblock in a tab-indented file.
 */
return ( new Finder() )
	->in( $GLOBALS['finderOptions']['path'] )
	->ignoreVCSIgnored( true )
	->exclude( array( 'vendor' ) )
	->notName( '*.php' );
