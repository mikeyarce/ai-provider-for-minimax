<?php

/**
 * Minimax model metadata directory class.
 *
 * @package WordPress\AI\Minimax
 * @since 0.1.0
 */

declare(strict_types=1);

namespace WordPress\AI\Minimax;

use WordPress\AiClient\Providers\ApiBasedImplementation\AbstractApiBasedModelMetadataDirectory;
use WordPress\AiClient\Providers\Models\DTO\ModelMetadata;
use WordPress\AiClient\Providers\Models\DTO\SupportedOption;
use WordPress\AiClient\Providers\Models\Enums\CapabilityEnum;
use WordPress\AiClient\Providers\Models\Enums\OptionEnum;

/**
 * Provides a static list of available Minimax models with their capabilities.
 *
 * The Minimax API does not expose a models endpoint, so capabilities are
 * hardcoded here. Only current-generation M2.7 models are listed:
 * - MiniMax-M2.7: flagship model with built-in chain-of-thought reasoning (text only).
 * - MiniMax-M2.7-highspeed: faster, lower-cost variant for latency-sensitive use cases.
 *
 * @since 0.1.0
 */
class MinimaxModelMetadataDirectory extends AbstractApiBasedModelMetadataDirectory {
	/**
	 * Returns the list of available Minimax models.
	 *
	 * @since 0.1.0
	 *
	 * @return array<string, \WordPress\AiClient\Providers\Models\DTO\ModelMetadata> The model metadata, keyed by model ID.
	 */
	protected function sendListModelsRequest(): array {
		$capabilities = [
			CapabilityEnum::textGeneration(),
			CapabilityEnum::chatHistory(),
		];

		$options = [
			new SupportedOption( OptionEnum::systemInstruction() ),
			new SupportedOption( OptionEnum::candidateCount() ),
			new SupportedOption( OptionEnum::maxTokens() ),
			new SupportedOption( OptionEnum::temperature() ),
			new SupportedOption( OptionEnum::topP() ),
			new SupportedOption( OptionEnum::stopSequences() ),
			new SupportedOption( OptionEnum::outputMimeType(), [ 'text/plain', 'application/json' ] ),
			new SupportedOption( OptionEnum::outputSchema() ),
			new SupportedOption( OptionEnum::customOptions() ),
			new SupportedOption( OptionEnum::outputModalities(), [ [ ModalityEnum::text() ] ] ),
			new SupportedOption( OptionEnum::inputModalities(), [ [ ModalityEnum::text() ] ] ),
		];

		return [
			'MiniMax-M2.7'           => new ModelMetadata(
				'MiniMax-M2.7',
				'MiniMax M2.7',
				$capabilities,
				$options
			),
			'MiniMax-M2.7-highspeed' => new ModelMetadata(
				'MiniMax-M2.7-highspeed',
				'MiniMax M2.7 Highspeed',
				$capabilities,
				$options
			),
		];
	}
}
