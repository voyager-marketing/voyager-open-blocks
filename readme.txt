=== Voyager Open Blocks ===
Contributors: voyagerben
Tags: ai, mcp, blocks, patterns, block bindings
Requires at least: 6.9
Tested up to: 7.2
Requires PHP: 8.1
Release marker: x-release-please-start-version
Stable tag: 0.9.0
Release marker: x-release-please-end
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ready-made business sections and an icon block that show your phone, email and address from one settings screen. AI agents can place them too.

== Description ==

Voyager Open Blocks adds fifteen ready-made page sections, an icon block, a facts block, a contact details block, a before and after slider block, a video lightbox block and an animated section block to the block editor. The sections that show your business details are bound to one screen, Settings > Site Data. The plugin registers eleven abilities on core's Abilities API, so an agent can place and check them, and it makes no AI call of its own. Enter your phone number, email, address, hours and social links on Settings > Site Data once. When your phone number changes, change it there, and every section that shows it follows.

The plugin uses no external service, makes no outbound request and does no tracking, with one exception you control: a video lightbox that plays a YouTube or Vimeo video contacts that service after a visitor presses play, and not before. See "External services" below. You need no code and no AI agent. Insert the sections from the "Business sections (Open Blocks)" category in the pattern inserter, like any other pattern. See every section live at [demo.voyagermark.com/open-blocks](https://demo.voyagermark.com/open-blocks/).

= What you get =

* **Hero**: the top of a page, with its heading, one line, your main button and a click-to-call button, beside an image or over a background image. You replace the placeholder image with your own photo.
* **Services**: what you do, as three cards in a row or as rows, each service an icon, a name and one line. Add a fourth service, or more in the list, or drop one.
* **Reviews**: what your customers say, as cards or as one large quote, each with its star rating in words, the quote, the customer's name and one detail. It ships with placeholders, never a review: you add real reviews, in your customers' own words and with their permission.
* **Process steps**: what happens once a visitor gets in touch, as three numbered steps side by side or one under another, each a heading that starts with its number and one line. Add a fourth or fifth step, or drop one.
* **Stats**: three figures, the year you started, your average rating and your review count, in a row or beside a heading. Each one comes from Settings > Site Data and follows it, so a page never shows a number you did not enter.
* **FAQ**: the questions visitors ask before they get in touch, one under another or beside the section heading. Each question opens to show its answer, with no script. Add up to eight questions, or drop one.
* **Service area**: where you work, as a heading, one line and the towns you serve as a checkmarked list, on its own or beside an image. The towns come from your service area on Settings > Site Data and follow it.
* **CTA band**: a heading and one line beside your main button and a click-to-call button that dials your phone number, on the section's background or over a background image. Use it mid-page.
* **Proof strip**: a row of three to six checkmarked facts, such as "Licensed and insured", under your hero. Type them in, or show the credentials from Settings > Site Data, which the strip then follows.
* **Logo marquee**: client or partner logos, in a row that drifts sideways when it is wider than the screen or standing still in a grid. You replace the placeholder logos with your own.
* **Closing CTA**: the last section before your footer, with your main button and an email button, centred or beside an image.
* **Contact section**: your phone, email, address and hours beside a slot for your form plugin's form, or above it in one column.
* **Before and after slider**: two pictures of the same job with a divider to drag between them, under a heading and one line or above a caption.
* **Video feature**: a video behind a picture with a play button, under a heading and one line or beside them. Visitors load nothing from YouTube or Vimeo until they press play.
* **Animated section**: a heading, one line and a button that ease into place as the section scrolls in, one under another or in two columns. With motion off the content is in place.
* **Icon block**: 35 outline icons, with an optional link and a CSS-only animation.
* **Before and after slider block**: two images with a divider you drag or move with the arrow keys, and an optional one-time intro that reduced motion switches off.
* **Video lightbox block**: a picture with a play button. The video opens in a dialog when a visitor presses play. Until then the page makes no request to YouTube or Vimeo, and a video file on your own site makes no outside request at all.
* **Animated section block**: wrap any blocks so they fade, slide up or scale into place as they scroll into view. CSS only, with no script. The content is in place with motion off.
* **Facts block**: a list with one item per line. Connected to your services, service area or credentials on Settings > Site Data, it shows that list and follows it.
* **Contact details block**: your address, phone, email and hours. Connected to Settings > Site Data, the phone dials and the email opens a new message when a visitor taps them.
* **Settings > Site Data**: one screen for the details every section reads.
* **Business details for search engines**: your front page tells search engines your business name, phone, email, address, social profiles, service area and founding year, as schema.org LocalBusiness data. When Rank Math, Yoast SEO or All in One SEO already does that, the pack leaves it to them.

The sections use core blocks and your theme's presets, with no colours of their own, so they take your theme's look.

= Built for AI agents too =

Every item ships a `SKILL.md` that tells an agent what the item is, which attributes it takes and how to bind it. An agent reads your site, places a section, binds it to your Site Data and checks every block before it saves. Without an agent, the pack works like any other plugin: everything shows up in the block editor.

= The read, check and bind loop =

Every skill teaches an agent the same three steps:

1. **Read** the site with Wesper. Its manifest lists the blocks, binding sources, patterns, post meta and theme presets the site has, so the agent writes nothing the site cannot render.
2. **Check** every piece of block markup with Block Runner. It assembles native blocks from an intent tree and validates them strictly, so invalid markup never reaches a post.
3. **Bind** the blocks to real data through `metadata.bindings`, with the exact field arguments the pack lists.

= Abilities over REST and MCP =

Eleven WordPress abilities in the `voyager-open-blocks` category let an agent use the pack on a live site without writing markup:

* `get-catalog`: the pack's blocks, its patterns and every bindable field with its exact arguments.
* `find-posts`: find a page, post, template or template part by words in its title, its slug, or as the home page, and get its ID. It lists only what the user can edit, and no content.
* `get-post-blocks`: a post's blocks with their paths, labels, text and bindings, and whether each binding has a value now.
* `insert`: place a pattern, the icon block, the facts block or the contact details block in a post, at the top level or inside another block, such as an icon beside a header's call button. A pattern copy takes plain text for its named headings, paragraphs, buttons, list items and FAQ questions, can leave named blocks out, and can repeat one, such as a fifth credential.
* `compose`: build a whole draft page in one call from a list of sections, each with its text and section style, checked as insert checks a pattern. It returns the preview link and the Site Data the page shows that is still empty, and it writes drafts only.
* `configure`: set attributes on a block that saves no HTML.
* `bind`: write a block binding. The arguments must match a listed field exactly. In a template, it checks them against the post type the template shows.
* `undo`: reverse a save made by insert, compose, configure or bind. It is refused when the post was saved since, by a person or another agent, unless told to reverse those saves too.
* `validate`: check block markup, or a saved post, without saving anything.
* `audit`: list what to fix on a saved page before it goes live: a phone number, email or address typed in where Site Data belongs, text the pack ships left in place, placeholders, images with no alt text, stale fallbacks, a block whose own text and background colours are hard to read, and Site Data fields the page shows that are empty. It saves nothing.
* `prompt`: the prompt a person gives their agent for one of the pack's skills, the text under its "Tell your agent" heading, as one user message. Version 0.3.0 and later of the WordPress MCP Adapter serve it as an MCP prompt, not a tool.

They are served over REST at `wp-abilities/v1`, and to MCP clients through the WordPress MCP Adapter, so an agent with only MCP access to your site can use the pack. Reading the catalog and finding posts need a user who can edit posts, and find-posts lists only the posts that user can edit. Every other ability needs a user who can edit the post it names.

= For theme and plugin developers =

* **Site data** (`voyager/site-data`): a block binding source for the company name, phone, email, address, hours and social links. The values are set under Settings > Site Data.
* **Post meta text** (`voyager/post-meta-text`): a block binding source for allowlisted post meta, with JSON dot paths. Fields are added under Settings > Site Data, or from a theme with `voyager_open_blocks_register_bindable_meta()`.

Recipes and the full API reference are in [docs/use-in-your-theme.md](https://github.com/voyager-marketing/voyager-open-blocks/blob/main/docs/use-in-your-theme.md) on GitHub.

= Accessibility =

The sections are checked against WCAG 2.1 level AA. Each section is checked in a headless browser with axe-core, using every rule tagged `wcag2a`, `wcag2aa`, `wcag21a` and `wcag21aa`, plus heading order. Links, buttons and form controls are measured for a 44px tap target, and each block's own text and background colours for a contrast of 4.5:1. Animations, such as the logo marquee and the icon block's, stop when a visitor's device asks for reduced motion.

Known limits: the checks scan the sections, not your theme's header, footer or page landmarks, so those are your theme's to get right. The sections take their colours from your theme, so a theme with low-contrast presets can make them hard to read. The pack ships placeholder images and logos: give each of yours alt text, which the `audit` ability lists when it is missing. The text and photos you add are yours to check.

= Source code =

The files in `build/` are generated from [`src/`](https://github.com/voyager-marketing/voyager-open-blocks/tree/main/src) with `@wordpress/scripts`: the blocks' minified scripts and styles, and the blocks manifest. No other file in the plugin is minified. The full source is on [GitHub](https://github.com/voyager-marketing/voyager-open-blocks). To rebuild `build/`, run `npm ci`, then `npm run build`.

= Credits =

The loop is built on two open tools from Human Made: [Wesper](https://github.com/humanmade/wesper), which reads a WordPress site into a manifest, and [Block Runner](https://github.com/humanmade/block-runner), which assembles and validates block markup. Icons are from [Heroicons](https://heroicons.com) (MIT).

== External services ==

Only the video lightbox block can contact an outside service, and only when you set its video to a YouTube or a Vimeo address. A video file served from your own site makes no outside request. If the file is on another host, such as a CDN, the request goes to that host after play. A page with the block makes no request to YouTube or Vimeo while it loads, while it is shown, or in the block editor. The request starts when a visitor presses the play button, which opens the video in a dialog.

= YouTube =

Used when the block's video is a YouTube address. When a visitor presses play, their browser loads the player from youtube-nocookie.com, YouTube's privacy-enhanced domain, which Google runs. What is sent: the visitor's IP address and browser details, as with any request, and the address of your site. YouTube may store cookies or similar identifiers in the visitor's browser once the player has loaded, under its own policy. Closing the dialog removes the player from the page.

* [YouTube Terms of Service](https://www.youtube.com/t/terms)
* [Google Privacy Policy](https://policies.google.com/privacy)

= Vimeo =

Used when the block's video is a Vimeo address. When a visitor presses play, their browser loads the player from player.vimeo.com, with Vimeo's do-not-track setting on. What is sent: the visitor's IP address and browser details, as with any request, and the address of your site. Vimeo may store cookies or similar identifiers in the visitor's browser once the player has loaded, under its own policy. Closing the dialog removes the player from the page.

* [Vimeo Terms of Service](https://vimeo.com/terms)
* [Vimeo Privacy Policy](https://vimeo.com/privacy)

If your site needs a visitor's consent before such a request, use a video file on your own site, or ask for consent before you add the block.

== Installation ==

1. In wp-admin, go to Plugins > Add New Plugin, search for "Voyager Open Blocks", choose Install Now, then Activate. If the plugin is not listed yet, choose Upload Plugin and pick the zip from the release linked below.
2. Enter your business details under Settings > Site Data, so the sections have values to show. Until you do, they show placeholder text.
3. In the block editor, open the inserter, choose Patterns, then the "Business sections (Open Blocks)" category.

Other ways to install, for developers: download `voyager-open-blocks.zip` from the [latest GitHub release](https://github.com/voyager-marketing/voyager-open-blocks/releases/latest) and use Plugins > Add New Plugin > Upload Plugin, or run `wp plugin install voyager-open-blocks.zip --activate` with WP-CLI.

With Composer, add the GitHub repository and require the package. The repository commits `build/`, so there is no build step:

`composer config repositories.voyager-open-blocks vcs https://github.com/voyager-marketing/voyager-open-blocks`

`composer require voyager-marketing/voyager-open-blocks`

To give a coding agent the pack's skills (the loop, plus one skill per item), run `npx skills add voyager-marketing/voyager-open-blocks`.

== Frequently Asked Questions ==

= Do I need an AI agent? =

No. The sections, the icon block and Settings > Site Data work in the block editor like any other plugin. The skills and abilities are there for when you want an agent to do the work.

= Where do I enter my phone number? =

Under Settings > Site Data, with your email, street address, city, state or region, postal code, business hours and social profile URLs. Your company name and tagline come from Site Title and Tagline under Settings > General. Every block bound to a field shows the new value once you save.

= Will this work with my theme? =

Yes, if your site uses the block editor. The sections are built from core blocks (group, columns, heading, paragraph, buttons, list, details and image) and use your theme's spacing and font size presets. They set no colours of their own, so they take your theme's look.

= What happens when a Site Data field is empty? =

The block shows the section's own placeholder text instead, such as "Call us" or a 555 phone number, and the editor warns you that the value is empty. Visitors see that placeholder too. Fill in the field, or delete the line you don't need, before you publish.

= How do I add my form to the contact section? =

The pack ships no form. Replace what is inside the group named "Form" with your form plugin's block, and keep its heading if it still fits. Until you do, the slot holds an email button that follows your Site Data email.

= Can an agent use it with only MCP access? =

Yes. With the WordPress MCP Adapter on your site, the abilities appear as MCP tools, all but `prompt`, which adapter 0.3.0 and later list as an MCP prompt that gives each skill's prompt. An agent with no shell and no command-line tools can find the page or header you name, read the catalog, insert a section or an icon inside one, bind it and check that each value resolves.

= Does it call an AI service? =

No. The plugin makes no AI calls. Its only external requests are the ones the video lightbox block makes to YouTube or Vimeo after a visitor presses play. An agent you run calls its abilities, with the permissions of the user it signs in as.

= Does it need the voyager-blocks plugin? =

No. The pack registers its own block, binding sources and patterns, and works on any site running WordPress 6.9 or later.

= What happens when voyager-blocks is active? =

The two binding sources keep the names they have in voyager-blocks, so content written for either plugin resolves on both. voyager-blocks registers them first, and this plugin stands aside. `get-catalog` and `bind` then use the owning plugin's fields, read from its `voyager_binding_sources` definition.

= Who can use the abilities? =

Users who can edit posts can read the catalog and find posts, and find-posts shows them only the posts they can edit. Templates and template parts need permission to edit the theme. Reading a post's blocks, inserting, configuring and binding all need permission to edit that post.

= Where are the skills? =

In the plugin's `skills/` folder, one `SKILL.md` per item in the open Agent Skills layout. Start an agent at `skills/voyager-open-blocks/SKILL.md`.

== Screenshots ==

1. CTA band: a heading and one line beside a main button and a click-to-call button that follows your Site Data phone number.
2. Proof strip: a ruled row of checkmarked credentials under a hero.
3. Logo marquee: a row of logos that drifts sideways when it is wider than the screen.
4. Closing CTA: a centred closing section with a main button and an email button.
5. Contact section: phone, email, address and hours from Site Data beside a form slot.
6. Icon block: outline icons, plain, linked and animated.
7. Settings > Site Data: one screen for the business details every section reads.

== Changelog ==

= 0.9.0 =
* `compose` builds a whole draft page in one call from a list of sections, each with its text and section style, checks it as `insert` checks a section, and returns its preview link and the Site Data it still needs.
* `get-catalog` lists the page recipes, and `compose` builds a draft page from a recipe by its slug.
* `compose` sections take `omit` and `repeat` as `insert` does, and `validate` warns on stand-in text left on a page, such as "Your fourth credential".
* A new FAQ section, in two layouts: the questions one under another, or beside the section heading. Each question opens to show its answer with no script, and `insert` can now set a question, as it sets a heading or a paragraph.
* `get-catalog` gives each pattern its section, layout and copy rules, and `insert` refuses copy that breaks them: text over the length limit, a claim such as a review typed in rather than given by the site owner, or a required slot left out, listing every refused slot at once and saving nothing.
* Six page recipes ship in `recipes/`, one each for a home, services, service, location, contact and about page: the sections in order, each with its layout, its section style and copy guidance for agents.
* A process steps section that says what happens once a visitor gets in touch, in order, in two layouts: three numbered steps side by side, or one under another, each a heading that starts with its number and one short line.
* The proof strip comes in a second layout, "Proof strip from Site Data", which shows the credentials you list under Settings > Site Data and changes when you change them.
* A service area section that names the towns you serve, in two layouts: on its own, or beside an image. The towns are a checkmarked list from your service area on Settings > Site Data, so they change everywhere when you change them there.
* A Stats section shows your year founded, average rating and review count from Settings > Site Data, in a row or beside a heading, so a page never shows a figure you did not enter.
* The contact section shows your address, phone, email and hours through the Contact details block, so a visitor on a phone taps the number to call and the email to write, and while a field in Settings > Site Data is empty it shows a label such as "Phone" instead of a sample number or address. `validate` now warns `stale_fallback` on a contact section saved with an earlier version, whose sample phone number and email address visitors see whenever those fields are empty: replace the section, or put a label in place of each sample.
* The new `prompt` ability gives each skill's "Tell your agent" prompt, read from the skill itself, and version 0.3.0 and later of the WordPress MCP Adapter list it as an MCP prompt rather than a tool.
* A Contact details block shows your address, phone, email and hours from Settings > Site Data, with the phone and email as links that dial and open a new message when a visitor taps them.
* The proof strip ships stand-ins that say what goes there, such as "Your first credential", instead of credentials no site gave it, and the CTA band, proof strip, logo marquee, closing CTA and contact section now carry copy rules for agents.
* A page whose icons have no animation no longer loads the CSS for all seven animations: each animation's CSS loads only on a page whose icon uses it.
* When a bindable post meta field changes, a page or template that lists posts with that field in a Query Loop is refreshed too, not only the post that changed.
* An icon on the scroll trigger plays as it enters the viewport, not once on load; the editor previews icon animations; and the Closing CTA has more room above and below on themes with a larger spacing step, such as Twenty Twenty-Five.
* The skills show copy that fits: a home page for home services, a law firm, a vet clinic, an inn and a restaurant, each a `compose` call whose copy keeps to the copy rules, in `skills/voyager-open-blocks/examples/`.
* The entry skill is now a quick card under 500 words: read the catalog, build the page with `compose`, check it with `validate`, and say which Site Data is still empty. The detail an agent needs is in each ability's own description, and the long guide is `docs/agents.md` in the repository.

= 0.8.0 =
* Settings > Site Data has a Business profile: services, service area and credentials (one per line), year founded, license number, rating and review count (typed in by hand, the pack calls no review service), and your main call to action. Each one is a new Site Data key your blocks can bind to.
* On W3 Total Cache, a Site Data change now refreshes the pages that show the field: the pack ships an adapter, `w3-total-cache`, active while its Page Cache is on, which flushes each of those pages, or every page, never W3 Total Cache's other caches.
* On SpinupWP, Nginx Helper and LiteSpeed Cache, a Site Data change now refreshes the pages that show the field: the pack ships an adapter for each, `spinupwp`, `nginx-helper` and `litespeed-cache`, active when the plugin says its page cache is on.
* On WP Rocket and Cloudflare, a Site Data change now refreshes the pages that show the field: the pack ships an adapter for each, `wp-rocket`, which cleans those pages, and `cloudflare`, which asks the Cloudflare plugin to purge everything, since it cannot purge a page by URL.
* A hero section for the top of a page, in two layouts: the text beside an image, or over a background image, each with a call button that follows your Site Data phone number.
* Two placeholder images for sections with a photo, and the editor and `validate` now flag a placeholder left as a cover's background or in a media and text block.
* A reviews section for what your customers say, in two layouts: three cards in a row, or one large quote, each with its star rating in words, the quote, the name and one detail. It ships with placeholders, never a review, for you to replace with real ones.
* The logo marquee now loops at a steady speed with no visible join, instead of drifting to one end and back, and the cards of the services and reviews sections fade gently into place as you scroll to them. Both are CSS alone, and nothing moves for a visitor who turns motion off.
* A services section that says what you do, in two layouts: three cards in a row, each an icon, a name and one line, or the same services as rows. Add a fourth service, or up to six in the list, or drop one.
* `validate` warns on the pack's placeholder logos and the contact section's form stand-in left on a page, and on images with no alt text.
* A Facts block shows a list, one item per line. Connect it to your services, service area or credentials from Settings > Site Data, and it shows that list and changes when you change it. It takes the Ticks style too.
* On WP Super Cache, a Site Data change now refreshes every page that shows the field, not only the first 50: the pack ships a WP Super Cache adapter, `wp-super-cache`, which clears the site's cache when more than 50 pages, or a template or template part, show the field.
* Pages that show the company name, tagline, year or copyright line now refresh when the Site Title or Tagline changes, and once when a new year starts. On a multisite network, a change made to another site refreshes that site's pages.
* The Panel, Inverted and Accent section styles now take their colours from the style variation picked in the Site Editor, and keep text and outline buttons readable on its colours, hover included.
* The validate ability also knows phone and email fields named in other words, such as whatsapp, sms, telefono, movil or correo, and warns when one keeps an old number or address as its fallback.

= 0.7.0 =
* Three section styles for a group, Panel, Inverted and Accent, take their colours from the active theme's palette, with built-in colour maps for Twenty Twenty-Five, Twenty Twenty-Four and the Voyager design system and a fallback from the theme's own text and background colours elsewhere; `get-catalog` lists them, `configure` sets one with its new `style` input, and a theme can replace the colour map with the `voyager_open_blocks_style_roles` filter.
* Settings > Site Data shows the published pages and the templates each field appears on, and `get-catalog` returns a `used_on` count for every Site Data and bindable post meta field.
* A Site Data change now refreshes the pages that show the field, and a bindable post meta change refreshes its own page: the pack fires `voyager_open_blocks_purge` with their URLs and calls each cache adapter offered through `voyager_open_blocks_cache_adapters`. Settings > Site Data shows the last refresh.
* `configure` and `bind` take `dry_run` like `insert`, every save returns `revision_id`, and the new `undo` ability restores a post's content as it was before a save. It refuses when someone saved the post after that save, unless asked to reverse their saves too.
* `insert` and `configure` refuse text for a slot bound to Site Data or post meta, such as the CTA band's call button, and save nothing; `validate` warns `stale_fallback` when a block bound to a phone or email field keeps a phone number or an email address as its fallback.
* The Closing CTA pads its top and bottom with the `60` spacing preset instead of `70`, so it keeps its padding on themes that stop at `60`, such as Twenty Twenty-Four; `DESIGN.md` now gives agents the pack's design rules in Google's DESIGN.md format, and the entry skill reads a site's own DESIGN.md first.
* `validate` also warns `stale_fallback` on fields named mobile, fax, tel or cell and no longer takes a mailing address for a phone number; on themes without a built-in colour map, the Panel, Inverted and Accent styles follow text and background colours set in the Site Editor; and `DESIGN.md` ships with the plugin.

= 0.6.1 =
* WordPress.org's Plugin Check reports no errors on the plugin: the abilities read a block's text with `wp_strip_all_tags()`.
* The readme says where the source of the built files is, and how to rebuild them.

= 0.6.0 =
* Settings > Site Data says which sections use each field, and after activation a notice points you there until you fill one in. The Plugins screen has a Settings link.
* The block editor shows where a bound value comes from, warns when it is empty, and marks the placeholder logos and the form slot to replace.
* The patterns sit in the "Business sections (Open Blocks)" category.
* Seven abilities: new `find-posts` and `validate`. `insert` takes `omit`, `repeat` and `parent`, and `bind` takes `post_type` in templates, so an agent with only MCP access can find a page, place and fill a section, and check it.
* Uninstalling removes the notice state and keeps your Site Data.

= 0.3.0 =
* `insert` takes `copy`: plain text by label for a pattern's named headings, paragraphs, buttons and list items. `get-catalog` marks those labels `copy: true`.

= 0.2.0 =
* `get-catalog` and `bind` use the owning plugin's fields for the binding sources voyager-blocks owns, read from its `voyager_binding_sources` definition. Before, `bind` refused site data on sites running voyager-blocks.

= 0.1.0 =
* First release: the icon block, the site data and post meta text binding sources, five patterns, a `SKILL.md` for each, Playground blueprints, and the five abilities over REST and MCP.
