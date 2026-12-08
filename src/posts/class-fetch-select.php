<?php
/**
 * Post IDs of the post blocks in the value shape of Blockstudio.
 *
 * @package Creationell\WpTheme
 */

declare(strict_types=1);

namespace Creationell\WpTheme\Posts;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Wraps bare post IDs of the post selects in the option shape Blockstudio resolves.
 *
 * The fields postIds and parentId of the post blocks are selects with
 * "populate": {"fetch": true}. The editor stores their values as options,
 * {"value": 198, "label": "Title"}. With fetch, Blockstudio has no option list
 * on the server and resolves only that shape; a bare ID such as 198, written
 * into the block markup by hand, an import or an agent, ends as an empty
 * selection, and the list shows the newest posts instead. normalize() runs on
 * render_block_data, before Blockstudio, and wraps each bare ID as
 * {"value": <id>, "label": "<id>"}; Query_Args::ids() reads the value.
 * Options, empty values and other blocks stay as they are. The modules
 * post-lists and post-slider add the filter when they boot.
 *
 * Example:
 *
 *     add_filter( 'render_block_data', array( Fetch_Select::class, 'normalize' ), 10, 1 );
 *
 * @since 1.0.0
 */
final class Fetch_Select {

	/**
	 * Blocks with post selects.
	 *
	 * @since 1.0.0
	 */
	public const BLOCKS = array( 'creationell-theme/post-list', 'creationell-theme/post-accordion', 'creationell-theme/post-slider' );

	/**
	 * Select fields with "fetch": true by attribute name; true for a multiple select.
	 *
	 * @since 1.0.0
	 */
	public const FIELDS = array(
		'postIds'  => true,
		'parentId' => false,
	);

	/**
	 * Adds the filter on render_block_data once.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function register(): void {
		if ( false === has_filter( 'render_block_data', array( self::class, 'normalize' ) ) ) {
			add_filter( 'render_block_data', array( self::class, 'normalize' ), 10, 1 );
		}
	}

	/**
	 * Wraps the bare IDs of the post selects of a post block; filter render_block_data.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed $parsed_block Parsed block.
	 * @return mixed The block, with options instead of bare IDs in postIds and parentId.
	 */
	public static function normalize( mixed $parsed_block ): mixed {
		if ( ! is_array( $parsed_block ) || ! in_array( $parsed_block['blockName'] ?? null, self::BLOCKS, true ) ) {
			return $parsed_block;
		}
		$attributes = $parsed_block['attrs']['blockstudio']['attributes'] ?? null;
		if ( ! is_array( $attributes ) ) {
			return $parsed_block;
		}
		foreach ( self::FIELDS as $field => $multiple ) {
			if ( ! array_key_exists( $field, $attributes ) ) {
				continue;
			}
			$value = $attributes[ $field ];
			if ( $multiple && is_string( $value ) ) {
				$value = preg_split( '~[\s,]+~', $value, -1, PREG_SPLIT_NO_EMPTY );
				$value = false === $value ? array() : $value;
			} elseif ( $multiple && is_int( $value ) ) {
				$value = array( $value );
			}
			$attributes[ $field ] = $multiple && is_array( $value ) && array_is_list( $value )
				? array_map( array( self::class, 'option' ), $value )
				: self::option( $value );
		}
		$parsed_block['attrs']['blockstudio']['attributes'] = $attributes;
		return $parsed_block;
	}

	/**
	 * Wraps a bare ID as an option.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed $value Value of the select: option, ID or anything else.
	 * @return mixed {"value": <id>, "label": "<id>"} for a positive ID (integer or digits); the value as it was otherwise.
	 */
	public static function option( mixed $value ): mixed {
		if ( is_string( $value ) && 1 === preg_match( '~^\d+$~D', trim( $value ) ) ) {
			$value = (int) trim( $value );
		}
		if ( ! is_int( $value ) || $value < 1 ) {
			return $value;
		}
		return array(
			'value' => $value,
			'label' => (string) $value,
		);
	}
}
