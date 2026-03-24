<?php

/**
 * Minimax provider availability class.
 *
 * @package WordPress\AI\Minimax
 * @since 0.1.0
 */

declare(strict_types=1);

namespace WordPress\AI\Minimax;

use WordPress\AiClient\Providers\Contracts\ProviderAvailabilityInterface;
use WordPress\AiClient\Providers\Http\Contracts\WithHttpTransporterInterface;
use WordPress\AiClient\Providers\Http\Contracts\WithRequestAuthenticationInterface;
use WordPress\AiClient\Providers\Http\DTO\ApiKeyRequestAuthentication;

/**
 * Checks whether the Minimax provider is configured with a valid API key.
 *
 * @since 0.1.0
 */
class MinimaxProviderAvailability implements ProviderAvailabilityInterface, WithHttpTransporterInterface, WithRequestAuthenticationInterface {

	use \WordPress\AiClient\Providers\Http\Traits\WithHttpTransporterTrait;
	use \WordPress\AiClient\Providers\Http\Traits\WithRequestAuthenticationTrait;

	/**
	 * Checks whether the provider is configured.
	 *
	 * Returns true if a non-empty API key has been set. Does not make a live
	 * API call, since that would consume API credits on every availability check.
	 *
	 * @since 0.1.0
	 *
	 * @return bool True if the provider is configured, false otherwise.
	 */
	public function isConfigured(): bool {
		try {
			$request_authentication = $this->getRequestAuthentication();
		} catch ( \Throwable $e ) {
			return false;
		}

		if ( ! $request_authentication instanceof ApiKeyRequestAuthentication ) {
			return false;
		}

		return ! empty( $request_authentication->getApiKey() );
	}
}
