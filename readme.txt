=== Content Forge - AI & non-AI content generator, scheduled AI posts, dummy data for your site ===
Contributors: sapayth
Tags: ai content generator, autopilot, scheduled posts, dummy content, testing
Requires at least: 5.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.9.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Generate WordPress content with or without AI. Schedule AI posts via Autopilot, or instantly create dummy posts, users, comments, pages.

== Description ==

https://www.youtube.com/watch?v=VFADM9cgPH4

Content Forge is a free WordPress plugin that works two ways — with AI or without. The built-in traditional generator instantly creates dummy posts, pages, users, comments, and taxonomies for development, testing, and demos, no API key required. Or connect an AI provider (OpenAI, Anthropic, or Google) to generate real, contextually relevant posts on demand — and let Autopilot schedule those AI posts to run automatically on the cadence you choose. Use either mode standalone, or mix both in the same workflow.

= Autopilot: schedule AI-generated WordPress posts =

Autopilot is a free, built-in scheduler that turns Content Forge into a hands-off AI publishing assistant. Define a recurring rule once and it generates posts in the background — daily, weekly, monthly, or any custom interval. Pick your topic strategy (cycling list, random list, one-shot queue, or AI-suggested from a theme), your tone and length, and what should happen to the result: save as draft, mark as pending review, schedule to publish later, or publish immediately. Safety rails are on by default — daily post caps, auto-pause on failure, duplicate guard, and default-to-draft mode — so nothing goes live without your explicit opt-in.

= Features =

* Autopilot: scheduled AI post generation with daily, weekly, monthly, or custom intervals
* Multiple topic strategies for Autopilot: cycling list, random list, one-shot queue, AI-suggested from theme
* Per-Autopilot tone (professional, casual, technical, conversational) and length controls
* Publishing modes for Autopilot: draft, pending review, scheduled, or immediate publish
* Safety controls: daily post caps, auto-pause after consecutive failures, duplicate guard
* AI-generated featured images for Autopilot posts (OpenAI and Google), with placeholder fallback
* Email notifications for Autopilot runs (every run, failures only, or off)
* AI-powered content generation using OpenAI, Anthropic, Google, Mistral, and DeepSeek
* Assign generated posts to a specific author, or shuffle them across a random pool of authors
* Traditional content generation (no AI required)
* Generate fake posts with realistic titles, content, metadata, and excerpts
* Create dummy pages with hierarchical structure
* Generate featured images using Picsum and Placehold.co
* Generate test users with various roles and capabilities
* Create fake taxonomies (categories and tags)
* Assign generated posts, pages, CPTs and products to taxonomy terms, so category and tag archives actually have content
* Generate realistic comments and comment threads
* Bulk generation capabilities for efficient testing
* Dashboard showing what you have generated, Autopilot health, and one-click cleanup
* Edit and View links on every generated item, so you can jump straight to it
* Clean and intuitive admin interface
* Follows WordPress coding standards
* Translation ready

= Use Cases =

* Scheduled AI blogging for solo creators and niche site owners
* Editorial workflows where AI produces drafts and humans review before publish
* Filling demo or staging sites with realistic ongoing content
* Theme development and testing, including category, tag and custom taxonomy archive templates
* Plugin development
* Client demonstrations
* Performance testing with large datasets
* Content structure planning
* Training and educational purposes

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/content-forge` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Navigate to the Content Forge menu in your WordPress admin dashboard.
4. Configure your generation settings and start creating dummy content.

== Frequently Asked Questions ==

= Do I need an AI API key to use this plugin? =

No. Content Forge has two independent modes. The traditional generator creates dummy posts, pages, users, comments, and taxonomies without any AI configuration — install, activate, generate. An AI API key (OpenAI, Anthropic, or Google) is only required if you want AI-generated content on demand or you want to use Autopilot.

= Is the generated content safe for production sites? =

It depends on the mode. Run the traditional generator, with its bulk dummy posts, pages, users, comments and taxonomies, on development, staging or demo sites only, never on a live site. Use the bulk deletion options to remove it all when you're done testing.

Autopilot and AI generation can run on a live site. Autopilot saves every post as a draft by default, and comes with daily post caps, auto-pause on failure and a duplicate guard, so nothing goes live unless you opt in.

= Can I customize the type of content generated? =

Yes, Content Forge provides various options to customize the generated content. You can choose between AI-powered generation (with provider selection: OpenAI, Anthropic, or Google) or traditional generation methods. Additional customization options include post types, user roles, taxonomy term assignment, content length, featured images, and post excerpts.

= Will this plugin slow down my site? =

Content Forge only runs when you actively generate content through the admin interface. It doesn't affect your site's frontend performance.

= Can I delete all generated content at once? =

Yes, Content Forge provides bulk deletion options to easily remove all generated content when you're done testing.

= Is the plugin translation ready? =

Yes, Content Forge is fully translation ready and includes a .pot file for translators.

= Can generated posts be assigned to categories and tags? =

Yes. Every generation form has a Taxonomies section listing the taxonomies registered for the post type you picked — categories and tags for posts, product categories and product tags for WooCommerce products, and any custom taxonomy your theme or plugins register. For each one you can assign specific terms, draw at random from all existing terms, or assign nothing. You also set how many terms each item gets, so a post can land in one category and pick up two to four tags. Terms are spread unevenly on purpose, which is what real content looks like and what surfaces pagination bugs in archive templates.

Content Forge assigns existing terms rather than inventing new ones. Generate the terms first on the Taxonomies screen, then generate the posts.

= What is Autopilot? =

Autopilot is a free, built-in feature that schedules AI-generated posts. You set the topic source, frequency, tone, length, and what happens to the post (draft, pending, scheduled, or immediate publish), and Content Forge runs it in the background using your AI provider. See the full setup guide: https://wp.sapayth.com/schedule-ai-blog-posts-wordpress/

= Is Autopilot free? =

Yes. Autopilot and every other feature of Content Forge are free. You only pay your AI provider (OpenAI, Anthropic, or Google) for their API usage.

= Will Autopilot publish posts without my permission? =

No. Autopilot defaults to saving every generated post as a draft. You explicitly opt into pending review, scheduled, or immediate publish modes per Autopilot.

= What happens if the AI fails repeatedly? =

Autopilot auto-pauses after a configurable number of consecutive failures (default 3) and emails you. You fix the cause (expired API key, rate limit, etc.) and click Resume.

= Can I run multiple Autopilots at the same time? =

Yes. Run one per category, niche, or author — they operate independently.

== External services ==

Content Forge shows "Watch how" links to tutorial videos. The list of links is a JSON file in a public GitHub repository, so new videos appear without a plugin update.

Your server downloads this file from raw.githubusercontent.com when an administrator opens a Content Forge screen and the cached copy has expired (every 12 hours, or after 1 hour if the last download failed). No site or user data is added to the request. GitHub receives your server's IP address, as with any web request. Videos open on YouTube only when you click a link.

This service is provided by GitHub: [terms of service](https://docs.github.com/en/site-policy/github-terms/github-terms-of-service), [privacy statement](https://docs.github.com/en/site-policy/privacy-policies/github-general-privacy-statement).

== Screenshots ==

1. Dashboard: what you have generated, and one-click cleanup
2. Every generated post in one list, with edit and view links
3. Generate posts and pages, with or without AI
4. Generate WooCommerce products and other custom post types
5. Generate users with any role
6. Generate comments and reply threads
7. Autopilot: schedule AI posts

== Changelog ==

= 1.9.0 30-11-2026 =
* New - "Watch how" links to tutorial videos on plugin screens
* Fix - Missing library files in the plugin package caused PHP warnings
* Fix - Dismissing the review notice now applies per user
* Enhancement - The review notice no longer asks for a 5-star rating

= 1.8.0 27-10-2026 =
* New - WP-CLI commands to generate, list and delete content
* New - Featured images for generated products
* Fix - Deleting generated posts now also deletes their featured images
* Fix - Product sale prices no longer skipped when ranges overlap
* Fix - Autopilot tone and length settings now apply
* Fix - Autopilot theme topics stay on theme
* Fix - Autopilot "Run now" works on draft and paused Autopilots
* Fix - Google AI works with new API keys
* Fix - AI models with a dot in the name can be saved
* Fix - List dates show the correct 12-hour time
* Enhancement - Tested up to WordPress 7.1

= 1.7.0 17-08-2026 =
* New - Taxonomy assignment — generated posts, pages, CPTs and products can finally land in real categories and tags, so your archive templates have something to render
* New - AI featured images — Autopilot posts can now generate their own artwork from the post title, so a scheduled post arrives ready to publish
* New - Placeholder featured images for Autopilot, for when you want a thumbnail without spending API credits
* New - Dashboard — a landing page showing what you have generated, whether Autopilot is healthy, and where to go next
* New - Edit and View links on every generated item, so you can open one without hunting for it in wp-admin
* Enhancement - Generated images now get alt text from their post title
* Enhancement - Refreshed admin interface built on a shared component set, with contrast-checked colours throughout
* Fix - Deleting generated content from anywhere in WordPress now clears its tracking row, instead of leaving a ghost behind in the counts
* Note - AI images use your own provider credits, roughly one image per generated post, bounded by your daily post cap. Available on OpenAI and Google; other providers fall back to placeholders.

= 1.6.0 14-06-2026 =
* New - Byline roulette — assign generated posts to one author or shuffle them across a random crew
* New - DeepSeek and Mistral join the AI party — more brains, more choices

= 1.5.0 14-05-2026 =
New - Autopilot — set it once, and your posts generate themselves on schedule

= 1.4.2 17-03-2026 =
* New - Random date-range for generated posts — time travel your content
* New - Easy Digital Downloads, The Events Calendar & WP User Frontend support — more post types, more fun
* New - Deactivation cleanup — we tidy up after ourselves
* Fix - CPT page no longer awkwardly shows Post & Page in the dropdown
* Fix - Friendly empty state when no CPT plugins are active

= 1.4.1 16-03-2026 =
* New - Random date-range for generated posts — time travel your content
* New - Easy Digital Downloads, The Events Calendar & WP User Frontend support — more post types, more fun
* New - Deactivation cleanup — we tidy up after ourselves
* Fix - CPT page no longer awkwardly shows Post & Page in the dropdown
* Fix - Friendly empty state when no CPT plugins are active

= 1.4.0 07-03-2026 =
* New - Random date-range for generated posts — time travel your content
* New - Easy Digital Downloads, The Events Calendar & WP User Frontend support — more post types, more fun
* New - Deactivation cleanup — we tidy up after ourselves
* Fix - CPT page no longer awkwardly shows Post & Page in the dropdown
* Fix - Friendly empty state when no CPT plugins are active

= 1.3.0 12-02-2026 =
* New - WooCommerce integration
* New - weDocs integration

= 1.2.0 19-12-2025 =
* New - Optional AI-powered content generation using OpenAI, Anthropic and Google
* New - Add feature image using Picsum and Placehold.co
* New - Generate Post Excerpt

= 1.1.0 05-12-2025 =
* New - Added featured image generation with placeholder support
* New - Added post excerpt generation
* Enhancement – Content formatting for both Block and Classic editors

== Upgrade Notice ==

= 1.9.0 =
Adds "Watch how" tutorial links and fixes library files that were missing from the plugin package.

= 1.8.0 =
Adds WP-CLI commands and product featured images, and fixes several Autopilot and Google AI issues.

= 1.7.0 =
Adds taxonomy assignment for generated content, AI featured images for Autopilot, a Dashboard page, and Edit and View links on every generated item.

== Privacy Policy ==

Content Forge uses Feedio to collect some telemetry data upon user’s confirmation. This helps us to troubleshoot problems faster & make product improvements.
Feedio does not gather any data by default. Feedio only starts gathering basic telemetry data when a user allows it via the admin notice. We collect the data to ensure great user experience for all our users.

Integrating Feedio DOES NOT IMMEDIATELY start gathering data, without confirmation from users in any case.

== Support ==

