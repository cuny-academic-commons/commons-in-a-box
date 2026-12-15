<?php
/**
 * CBOX Strings Utility
 *
 * Sister packages (cbox-openlab-core, openlab-theme) are not hosted on
 * wordpress.org, so GlotPress never scans them. Most of their strings use the
 * 'commons-in-a-box' text domain, so we copy those strings into dummy PHP files
 * in this plugin (languages/strings/{package}.php), where GlotPress will find
 * them.
 *
 * Runs inside WP-CLI so that it can use WP-CLI's WordPress-aware string
 * extractor, the same one used by `wp i18n make-pot`:
 *
 *   wp --skip-wordpress eval-file .github/scripts/cbox-strings.php <package-dir>...
 *
 * Run from the commons-in-a-box plugin root. Each package directory's basename
 * is used as the name of its dummy file.
 *
 * Based on the original cbox-strings WP-CLI command.
 */

use Gettext\Translations;
use WP_CLI\I18n\PhpCodeExtractor;

const CBOX_STRINGS_TEXTDOMAIN = 'commons-in-a-box';

if ( ! class_exists( 'WP_CLI' ) || ! class_exists( PhpCodeExtractor::class ) ) {
	fwrite( STDERR, "Error: run this with `wp --skip-wordpress eval-file` (requires the WP-CLI i18n command).\n" );
	exit( 1 );
}

if ( ! file_exists( 'loader.php' ) ) {
	WP_CLI::error( 'This script must be run from the commons-in-a-box plugin root directory.' );
}

if ( empty( $args ) ) {
	WP_CLI::error( 'Pass one or more package directories.' );
}

$cbox_strings_dir = getcwd() . '/languages/strings/';
if ( ! is_dir( $cbox_strings_dir ) && ! mkdir( $cbox_strings_dir, 0755, true ) ) {
	WP_CLI::error( "Could not create {$cbox_strings_dir}." );
}

foreach ( $args as $cbox_strings_package_dir ) {
	cbox_strings_generate( rtrim( $cbox_strings_package_dir, '/' ), $cbox_strings_dir );
}

WP_CLI::success( 'String extraction complete.' );

/**
 * Generates the dummy strings file for a single package.
 *
 * @param string $dir         Package directory.
 * @param string $strings_dir Output directory.
 */
function cbox_strings_generate( $dir, $strings_dir ) {
	if ( ! is_dir( $dir ) ) {
		WP_CLI::error( "Package directory not found: {$dir}" );
	}

	$package = basename( $dir );

	// WP-CLI 3.x (gettext/gettext v5) has its own Translations class, which its
	// extractor requires; 2.x (gettext v4) uses gettext's directly.
	if ( class_exists( 'WP_CLI\I18n\Translations' ) ) {
		$translations = \WP_CLI\I18n\Translations::create( CBOX_STRINGS_TEXTDOMAIN );
	} else {
		$translations = new Translations();
	}
	$translations->setDomain( CBOX_STRINGS_TEXTDOMAIN );

	// Same options and exclusions as `wp i18n make-pot`.
	PhpCodeExtractor::fromDirectory(
		$dir,
		$translations,
		[
			'include'       => [],
			'exclude'       => [ 'node_modules', '.git', '.svn', '.hg', 'vendor', 'Gruntfile.js', 'webpack.config.js', '*.min.js', 'test', 'tests' ],
			'extensions'    => [ 'php' ],
			'addReferences' => false,
			// Used by WP-CLI 3.x to filter by text domain; 2.x reads it from $translations.
			'domain'        => CBOX_STRINGS_TEXTDOMAIN,
		]
	);

	$lines   = [];
	$lines[] = '<?php';
	$lines[] = '/**';
	$lines[] = ' * ' . $package;
	$lines[] = ' *';
	$lines[] = ' * This is a dummy PHP file meant to be picked up by GlotPress for';
	$lines[] = ' * translation purposes on wordpress.org.';
	$lines[] = ' *';
	$lines[] = ' * Apart from that, this file is not used or loaded anywhere.';
	$lines[] = ' */';
	$lines[] = '';

	$domain = var_export( CBOX_STRINGS_TEXTDOMAIN, true );

	foreach ( $translations as $t ) {
		$original = var_export( $t->getOriginal(), true );
		$context  = cbox_strings_nonempty( $t->getContext() );
		$plural   = cbox_strings_nonempty( $t->getPlural() );
		$comment  = cbox_strings_extracted_comment( $t );

		if ( null !== $comment ) {
			$lines[] = '';
			$lines[] = '/* ' . str_replace( '*/', '* /', $comment ) . ' */';
		}

		if ( null !== $context && null !== $plural ) {
			$line = sprintf( '_nx_noop( %s, %s, %s, %s );', $original, var_export( $plural, true ), var_export( $context, true ), $domain );
		} elseif ( null !== $context ) {
			$line = sprintf( '_x( %s, %s, %s );', $original, var_export( $context, true ), $domain );
		} elseif ( null !== $plural ) {
			$line = sprintf( '_n_noop( %s, %s, %s );', $original, var_export( $plural, true ), $domain );
		} else {
			$line = sprintf( '__( %s, %s );', $original, $domain );
		}

		$lines[] = $line;

		if ( null !== $comment ) {
			$lines[] = '';
		}
	}

	$file = $strings_dir . $package . '.php';
	if ( false === file_put_contents( $file, implode( "\n", $lines ) . "\n" ) ) {
		WP_CLI::error( "Could not write {$file}." );
	}

	WP_CLI::log( sprintf( '%s: %d strings written to %s', $package, count( $translations ), $file ) );
}

/**
 * Normalizes an optional string value: gettext v4 uses '' for "none", v5 uses null.
 *
 * @param string|null $value Value.
 * @return string|null
 */
function cbox_strings_nonempty( $value ) {
	return ( null === $value || '' === $value ) ? null : (string) $value;
}

/**
 * Gets a translation's extracted (translator) comments as a single string.
 *
 * gettext v4 returns an array (of strings, or WP-CLI's ParsedComment objects);
 * v5 returns an iterable Comments object of strings.
 *
 * @param object $t Translation.
 * @return string|null
 */
function cbox_strings_extracted_comment( $t ) {
	$comments = [];
	foreach ( $t->getExtractedComments() as $c ) {
		$c = is_object( $c ) && method_exists( $c, 'getComment' ) ? $c->getComment() : (string) $c;
		if ( '' !== trim( $c ) ) {
			$comments[] = trim( $c );
		}
	}

	return $comments ? implode( ' ', array_unique( $comments ) ) : null;
}
