<?php

/**
 * Minimax text generation model class.
 *
 * @package WordPress\AI\Minimax
 * @since 0.1.0
 */

declare(strict_types=1);

namespace WordPress\AI\Minimax;

use WordPress\AiClient\Providers\Http\DTO\Request;
use WordPress\AiClient\Providers\Http\Enums\HttpMethodEnum;
use WordPress\AiClient\Providers\OpenAiCompatibleImplementation\AbstractOpenAiCompatibleTextGenerationModel;

/**
 * Text generation model implementation for the Minimax API.
 *
 * Extends the OpenAI-compatible base to handle Minimax-specific quirks:
 * - The `n` parameter (multiple candidates) is not supported.
 * - M2.7 models are text-only; image input is not supported.
 * - M2.7 models have built-in chain-of-thought that cannot be disabled;
 *   `reasoning_split=true` separates that reasoning into its own field.
 *
 * @since 0.1.0
 */
class MinimaxTextGenerationModel extends AbstractOpenAiCompatibleTextGenerationModel {

	/**
	 * Creates a request for the Minimax API.
	 *
	 * @since 0.1.0
	 *
	 * @param \WordPress\AiClient\Providers\Http\Enums\HttpMethodEnum $method  The HTTP method.
	 * @param string         $path    The API path.
	 * @param array          $headers Additional request headers.
	 * @param mixed          $data    The request body.
	 * @return \WordPress\AiClient\Providers\Http\DTO\Request The request.
	 */
	protected function createRequest( HttpMethodEnum $method, string $path, array $headers = [], $data = null ): Request {
		return new Request(
			$method,
			MinimaxProvider::url( $path ),
			array_merge( $headers, [ 'Content-Type' => 'application/json' ] ),
			$data
		);
	}

	/**
	 * Prepares the parameters for a text generation request.
	 *
	 * Removes the unsupported `n` parameter and enables `reasoning_split` for
	 * M2.7 models so chain-of-thought output is separated from the final answer.
	 *
	 * @since 0.1.0
	 *
	 * @param array $prompt The prompt data.
	 * @return array The prepared parameters.
	 */
	protected function prepareGenerateTextParams( array $prompt ): array {
		$params = parent::prepareGenerateTextParams( $prompt );

		// Minimax does not support n > 1; remove the parameter so the API defaults to 1.
		unset( $params['n'] );

		// Thinking cannot be disabled on M2.7. Setting reasoning_split=true separates the
		// chain-of-thought into a dedicated 'reasoning_details' field so the 'content' field
		// contains only the final answer.
		if ( isset( $params['model'] ) && str_contains( $params['model'], 'M2.7' ) ) {
			$params['reasoning_split'] = true;
		}

		return $params;
	}

	/**
	 * Parses the response choice message parts, mapping Minimax-specific fields
	 * to the standard SDK format.
	 *
	 * @since 0.1.0
	 *
	 * @param array $message_data The raw message data from the API response.
	 * @param int   $index       The choice index.
	 * @return array The parsed message parts.
	 */
	protected function parseResponseChoiceMessageParts( array $message_data, int $index ): array {
		// Map Minimax's 'reasoning_details' to the standard 'reasoning_content' field so the
		// base class places it in the thought channel, which is excluded from text output.
		if ( isset( $message_data['reasoning_details'] ) && ! isset( $message_data['reasoning_content'] ) ) {
			$message_data['reasoning_content'] = $message_data['reasoning_details'];
		}

		return parent::parseResponseChoiceMessageParts( $message_data, $index );
	}

	/**
	 * Prepares the response format parameter for structured output requests.
	 *
	 * @since 0.1.0
	 *
	 * @param array|null $output_schema The JSON schema for structured output, or null for plain JSON.
	 * @return array The response format parameter.
	 */
	protected function prepareResponseFormatParam( ?array $output_schema ): array {
		if ( is_array( $output_schema ) ) {
			return [
				'type'        => 'json_schema',
				'json_schema' => [
					'name'   => 'schema',
					'strict' => true,
					'schema' => $output_schema,
				],
			];
		}
		return [ 'type' => 'json_object' ];
	}
}
