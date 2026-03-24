<?php

/**
 * Minimax provider class.
 *
 * @package WordPress\AI\Minimax
 * @since 0.1.0
 */

declare(strict_types=1);

namespace WordPress\AI\Minimax;

use WordPress\AiClient\Providers\ApiBasedImplementation\AbstractApiProvider;
use WordPress\AiClient\Providers\Contracts\ModelMetadataDirectoryInterface;
use WordPress\AiClient\Providers\Contracts\ProviderAvailabilityInterface;
use WordPress\AiClient\Providers\DTO\ProviderMetadata;
use WordPress\AiClient\Providers\Enums\ProviderTypeEnum;
use WordPress\AiClient\Providers\Http\Enums\RequestAuthenticationMethod;
use WordPress\AiClient\Providers\Models\Contracts\ModelInterface;
use WordPress\AiClient\Providers\Models\DTO\ModelMetadata;

/**
 * Minimax AI provider.
 *
 * @since 0.1.0
 */
class MinimaxProvider extends AbstractApiProvider {

	/**
	 * Returns the base URL for the Minimax API.
	 *
	 * Supports both the international endpoint and the China-specific endpoint,
	 * controlled via the MINIMAX_USE_CHINA_ENDPOINT constant.
	 *
	 * @since 0.1.0
	 *
	 * @return string The base URL.
	 */
	protected static function baseUrl(): string {
		if ( defined( 'MINIMAX_USE_CHINA_ENDPOINT' ) && constant( 'MINIMAX_USE_CHINA_ENDPOINT' ) ) {
			return 'https://api.minimaxi.com/v1';
		}
		return 'https://api.minimax.io/v1';
	}

	/**
	 * Creates the provider metadata.
	 *
	 * @since 0.1.0
	 *
	 * @return \WordPress\AiClient\Providers\DTO\ProviderMetadata The provider metadata.
	 */
	protected static function createProviderMetadata(): ProviderMetadata {
		return new ProviderMetadata(
			'minimax',
			'Minimax',
			ProviderTypeEnum::cloud(),
			'https://platform.minimax.io/user-center/basic-information/interface-key',
			RequestAuthenticationMethod::apiKey(),
			'Text generation with MiniMax-M2.7 models, including extended chain-of-thought reasoning support.',
			WPAI_MINIMAX_PLUGIN_DIR . 'includes/assets/minimax-logo.png'
		);
	}

	/**
	 * Creates the provider availability checker.
	 *
	 * @since 0.1.0
	 *
	 * @return \WordPress\AiClient\Providers\Contracts\ProviderAvailabilityInterface The provider availability checker.
	 */
	protected static function createProviderAvailability(): ProviderAvailabilityInterface {
		return new MinimaxProviderAvailability();
	}

	/**
	 * Creates the model metadata directory.
	 *
	 * @since 0.1.0
	 *
	 * @return \WordPress\AiClient\Providers\Contracts\ModelMetadataDirectoryInterface The model metadata directory.
	 */
	protected static function createModelMetadataDirectory(): ModelMetadataDirectoryInterface {
		return new MinimaxModelMetadataDirectory();
	}

	/**
	 * Creates a model instance for the given metadata.
	 *
	 * @since 0.1.0
	 *
	 * @param \WordPress\AiClient\Providers\Models\DTO\ModelMetadata    $model_metadata    The model metadata.
	 * @param \WordPress\AiClient\Providers\DTO\ProviderMetadata $provider_metadata The provider metadata.
	 * @return \WordPress\AiClient\Providers\Models\Contracts\ModelInterface The model instance.
	 */
	protected static function createModel( ModelMetadata $model_metadata, ProviderMetadata $provider_metadata ): ModelInterface {
		return new MinimaxTextGenerationModel( $model_metadata, $provider_metadata );
	}
}
