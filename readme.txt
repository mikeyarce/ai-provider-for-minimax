=== AI Provider for Minimax ===
Contributors: mikeyarce
Tags: ai, minimax, llm, artificial-intelligence, connector
Requires at least: 6.9
Tested up to: 7.0
Stable tag: 0.1.0
Requires PHP: 8.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Minimax AI provider for the WordPress AI Client.

== Description ==

This plugin provides [Minimax](https://www.minimax.io/) integration for the WordPress AI Client. It enables WordPress sites to use Minimax's M2 family of models for text generation and other AI capabilities.

**Features:**

* Text generation with MiniMax-M2.7
* Extended chain-of-thought reasoning
* Function calling support
* Structured output (JSON schema) support
* Automatic provider registration

**Requirements:**

* PHP 8.0 or higher
* WordPress AI plugin must be installed and activated
* A Minimax API key from [platform.minimax.io](https://platform.minimax.io/user-center/basic-information/interface-key)

== Installation ==

1. Ensure the WordPress AI plugin is installed and activated.
2. Upload the plugin files to `/wp-content/plugins/ai-provider-for-minimax/`.
3. Activate the plugin through the 'Plugins' menu in WordPress.
4. Go to the WordPress Settings > Connectors screen and enter your Minimax API key.

== Frequently Asked Questions ==

= How do I get a Minimax API key? =

Visit [platform.minimax.io](https://platform.minimax.io/user-center/basic-information/interface-key) to create an account and generate an API key.

= Does this plugin work without the WordPress AI? =

No, this plugin requires the WordPress AI plugin to be installed and activated. It provides the Minimax-specific implementation that the WordPress AI Client uses.

= Which models are available? =

The following Minimax models are supported:

* **MiniMax-M2.7** — Flagship model with extended chain-of-thought reasoning

= Why does title generation only return one suggestion instead of several? =

The Minimax API does not support generating multiple text candidates in a single request. Features that request multiple suggestions (such as title generation) will receive one result per request when using this provider.

= I'm based in China — which endpoint should I use? =

Minimax operates two separate API endpoints: the international endpoint (`api.minimax.io`) and a China-specific endpoint (`api.minimaxi.com`). By default the plugin uses the international endpoint. If you need to use the China endpoint, add the following to your `wp-config.php`:

`define( 'MINIMAX_USE_CHINA_ENDPOINT', true );`

== External Services ==

This plugin sends data to the Minimax API to perform text generation. Requests are made when WordPress AI features such as content generation, excerpt generation, or title generation are used.

= Minimax API =

Data (including post content, prompts, and any other text sent to the AI) is transmitted to Minimax's servers:

* International endpoint: `https://api.minimax.io`
* China endpoint: `https://api.minimaxi.com` (only when `MINIMAX_USE_CHINA_ENDPOINT` is defined as `true`)

* [Terms of Service](https://www.minimax.io/platform/protocol/terms-of-service)
* [Privacy Policy](https://platform.minimax.io/protocol/privacy-policy)

== Changelog ==

= 0.1.0 =

* Initial release
* Text generation with MiniMax-M2.7
* Extended chain-of-thought reasoning
* Function calling and structured output support
