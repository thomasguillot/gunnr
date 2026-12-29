<?php
/**
 * Stands in for WP-CLI, which the demo seeds report to.
 *
 * @package Gunnr
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- The seeds call it by this name.

/**
 * Keeps the warnings.
 */
class WP_CLI {

	/**
	 * What the seeds have warned about.
	 *
	 * @var string[]
	 */
	public static $warnings = array();

	/**
	 * Keep a warning.
	 *
	 * @param string $message Text.
	 */
	public static function warning( $message ) {
		self::$warnings[] = $message;
	}
}
