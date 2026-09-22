<?php
/**
 * Block discovery and registration.
 */

declare( strict_types=1 );

namespace Catalina\Blocks;

final class BlockRegistry {
	public function register(): void {
		add_action( 'init', array( $this, 'registerBlocks' ) );
	}

	public function registerBlocks(): void {
		$block_directories = glob( get_theme_file_path( 'resources/blocks/*/block.json' ) );

		if ( false === $block_directories ) {
			return;
		}

		foreach ( $block_directories as $block_json ) {
			register_block_type( dirname( $block_json ) );
		}
	}
}
