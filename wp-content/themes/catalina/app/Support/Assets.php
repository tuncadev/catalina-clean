<?php
/**
 * Vite asset loading.
 */

declare( strict_types=1 );

namespace Catalina\Support;

final class Assets {
	private const VITE_DEV_SERVER = 'http://localhost:5173';

	/**
	 * @var string[]
	 */
	private array $module_handles = array();

	public function register(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueueFrontend' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueueEditor' ) );
		add_filter( 'script_loader_tag', array( $this, 'markModuleScripts' ), 10, 3 );
	}

	public function enqueueFrontend(): void {
		$this->enqueueEntry( 'frontend', 'src/frontend.js' );
	}

	public function enqueueEditor(): void {
		$this->enqueueEntry( 'frontend', 'src/frontend.js' );
		$this->enqueueEntry( 'editor', 'src/editor.js' );
	}

	public function markModuleScripts( string $tag, string $handle, string $src ): string {
		if ( ! in_array( $handle, $this->module_handles, true ) ) {
			return $tag;
		}

		return sprintf(
			'<script type="module" src="%s" id="%s-js"></script>' . "\n",
			esc_url( $src ),
			esc_attr( $handle )
		);
	}

	private function enqueueEntry( string $handle, string $entry ): void {
		if ( $this->useDevServer() ) {
			$this->enqueueDevEntry( $handle, $entry );
			return;
		}

		$this->enqueueBuiltEntry( $handle, $entry );
	}

	private function enqueueDevEntry( string $handle, string $entry ): void {
		if ( ! wp_script_is( 'catalina-vite-client', 'enqueued' ) ) {
			wp_enqueue_script( 'catalina-vite-client', self::VITE_DEV_SERVER . '/@vite/client', array(), null, true );
			$this->module_handles[] = 'catalina-vite-client';
		}

		$script_handle          = 'catalina-' . $handle;
		$this->module_handles[] = $script_handle;

		wp_enqueue_script( $script_handle, self::VITE_DEV_SERVER . '/' . $entry, array(), null, true );
	}

	private function enqueueBuiltEntry( string $handle, string $entry ): void {
		$manifest = $this->manifest();
		$asset    = $manifest[ $entry ] ?? null;

		if ( ! is_array( $asset ) || empty( $asset['file'] ) ) {
			return;
		}

		$script_handle          = 'catalina-' . $handle;
		$this->module_handles[] = $script_handle;

		wp_enqueue_script(
			$script_handle,
			get_theme_file_uri( 'dist/' . $asset['file'] ),
			array(),
			$this->assetVersion( 'dist/' . $asset['file'] ),
			true
		);

		foreach ( $asset['css'] ?? array() as $index => $css_file ) {
			wp_enqueue_style(
				$script_handle . '-' . $index,
				get_theme_file_uri( 'dist/' . $css_file ),
				array(),
				$this->assetVersion( 'dist/' . $css_file )
			);
		}
	}

	private function useDevServer(): bool {
		if ( ! defined( 'SCRIPT_DEBUG' ) || ! SCRIPT_DEBUG || 'development' !== wp_get_environment_type() ) {
			return false;
		}

		$response = wp_remote_get(
			self::VITE_DEV_SERVER . '/@vite/client',
			array(
				'timeout' => 0.25,
			)
		);

		return ! is_wp_error( $response ) && (int) wp_remote_retrieve_response_code( $response ) < 400;
	}

	/**
	 * @return array<string,array<string,mixed>>
	 */
	private function manifest(): array {
		$path = get_theme_file_path( 'dist/.vite/manifest.json' );

		if ( ! file_exists( $path ) ) {
			return array();
		}

		$manifest = json_decode( (string) file_get_contents( $path ), true );

		return is_array( $manifest ) ? $manifest : array();
	}

	private function assetVersion( string $relative_path ): ?string {
		$path = get_theme_file_path( $relative_path );

		return file_exists( $path ) ? (string) filemtime( $path ) : null;
	}
}
