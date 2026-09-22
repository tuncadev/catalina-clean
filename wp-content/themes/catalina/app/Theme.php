<?php
/**
 * Main theme orchestrator.
 */

declare( strict_types=1 );

namespace Catalina;

use Catalina\Blocks\BlockRegistry;
use Catalina\Support\Assets;
use Catalina\Support\Setup;

final class Theme {
	public static function boot(): void {
		( new Setup() )->register();
		( new Assets() )->register();
		( new BlockRegistry() )->register();
	}
}
