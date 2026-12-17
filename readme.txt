=== Design Your Dress ===
Contributors: development-team
Tags: custom dress, AI, image generation, ecommerce
Requires at least: 5.9
Requires PHP: 7.4
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An AI-powered custom dress design system allowing users to design dresses and visualize them with their own photos.

== Description ==

Design Your Dress is a complete system for allowing users to:

* Answer guided questions about dress preferences (occasion, style, color, fabric/vibe)
* Upload their full-body photo
* Receive AI-generated images of themselves wearing different dress designs
* Select a preferred design and submit for quotation

The plugin includes:

* Multi-step interactive wizard with progress tracking
* Image upload with preview
* Integration with AI image generation APIs (Replicate, Hugging Face)
* Background image processing
* Admin dashboard to manage quotes and designs
* Email notifications for both users and administrators
* Responsive mobile-friendly interface

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/design-your-dress/`
2. Activate the plugin through 'Plugins' menu in WordPress
3. Go to Design Your Dress > Settings to configure your AI API key
4. Use the shortcode `[design_your_dress]` to display the form on any page

== Configuration ==

1. Get an API key from Replicate (https://replicate.com) or Hugging Face (https://huggingface.co)
2. Go to Design Your Dress > Settings
3. Enter your API provider and API key
4. Set your admin email for quote notifications
5. Enable/disable watermarks on generated images

== AI Provider Setup ==

=== Using Replicate ===

1. Sign up at https://replicate.com
2. Create an API token at https://replicate.com/account
3. Add your token to the plugin settings

=== Using Hugging Face ===

1. Sign up at https://huggingface.co
2. Create a token at https://huggingface.co/settings/tokens
3. Add your token to the plugin settings

== Usage ==

Use the shortcode on any page:

[design_your_dress]

Users will be guided through a 6-step process:

1. Select the occasion
2. Choose a dress style
3. Pick their preferred color
4. Select a style vibe
5. Enter their contact details
6. Upload their photo

After submission, the AI generates 3-6 custom dress designs which they can preview and select from. The selected design is stored with all user inputs and sent to the admin for quotation.

== Database Schema ==

The plugin creates three custom tables:

* wp_dyd_designs - Stores design information
* wp_dyd_generated_images - Stores generated dress images
* wp_dyd_quotes - Stores quote requests

== Email Notifications ==

Automated emails are sent to:

* Admin: When a user submits a quote request
* User: Confirmation that their request was received

Find all quotes in the admin panel under Design Your Dress > Quotes.

== Security ==

* All user uploads are validated
* Images are stored outside the web root when possible
* API keys are stored securely in WordPress options
* NONCE tokens protect forms
* User input is sanitized and escaped

== Performance ==

* Image generation uses background processing
* Results are polled with exponential backoff
* Images are cached after generation
* Lazy loading for gallery images
* Optimized database queries

== Troubleshooting ==

=== Images not generating ===

* Check that your API key is valid
* Verify your account has sufficient API credits
* Check the server error logs
* Try with a different image format

=== "Processing timeout" error ===

* AI image generation can take 2-5 minutes
* The system polls every 2 seconds for up to 4 minutes
* Adjust polling settings in AI_Service class if needed

=== Database errors ===

* Ensure WordPress database user has CREATE permission
* Plugin will attempt to create tables on activation
* Check that table prefix is correct in wp-config.php

== Frequently Asked Questions ==

=== How many images are generated? ===

By default, 6 different dress variations are generated per design.

=== Can I customize the questions? ===

Yes, edit `/templates/form.php` to modify the questions and options.

=== How much does it cost to run? ===

Cost depends on your AI provider:
* Replicate: ~$0.025-0.10 per image
* Hugging Face: Various pricing models

=== Can users download images? ===

Currently, images are for preview only. You can enable downloads in settings if desired.

=== How long does processing take? ===

Typically 2-5 minutes per user request depending on server load and API provider.

== Changelog ==

=== 1.0.0 ===
* Initial release
* Multi-step wizard
* AI image generation
* Admin dashboard
* Email notifications

== License ==

This plugin is licensed under the GPL v2 or later. See LICENSE file for details.

== Support ==

For support, contact development-team@example.com or visit the documentation at https://example.com/design-your-dress-docs
