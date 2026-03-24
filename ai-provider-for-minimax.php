<?php
/**
 * Plugin Name: AI Provider for Minimax
 * Plugin URI: https://mikeyarce.com/ai-provider-for-minimax
 * Description: Adds Minimax AI provider support for WordPress AI features.
 * Version: 0.1.0
 * Requires at least: 6.9
 * Tested up to: 7.0
 * Requires PHP: 8.0
 * Author: Mikey Arce
 * Author URI: https://mikeyarce.com
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ai-provider-for-minimax
 *
 * @package WordPress\AI\Minimax
 */

declare(strict_types=1);

namespace WordPress\AI\Minimax;

use WordPress\AiClient\AiClient;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WPAI_MINIMAX_VERSION', '0.1.0' );
define( 'WPAI_MINIMAX_PLUGIN_FILE', __FILE__ );
define( 'WPAI_MINIMAX_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

require_once WPAI_MINIMAX_PLUGIN_DIR . 'includes/MinimaxProvider.php';
require_once WPAI_MINIMAX_PLUGIN_DIR . 'includes/MinimaxProviderAvailability.php';
require_once WPAI_MINIMAX_PLUGIN_DIR . 'includes/MinimaxTextGenerationModel.php';
require_once WPAI_MINIMAX_PLUGIN_DIR . 'includes/MinimaxModelMetadataDirectory.php';

add_action(
	'init',
	static function (): void {
		if ( ! class_exists( AiClient::class ) ) {
			return;
		}
		$ai_registry = AiClient::defaultRegistry();
		$ai_registry->registerProvider( MinimaxProvider::class );
	},
	5
);
