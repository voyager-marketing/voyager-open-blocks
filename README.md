# Voyager Open Blocks

[![CI](https://github.com/voyager-marketing/voyager-open-blocks/actions/workflows/ci.yml/badge.svg)](https://github.com/voyager-marketing/voyager-open-blocks/actions/workflows/ci.yml)
[![Block Check](https://github.com/voyager-marketing/voyager-open-blocks/actions/workflows/block-check.yml/badge.svg)](https://github.com/voyager-marketing/voyager-open-blocks/actions/workflows/block-check.yml)
[![Latest release](https://img.shields.io/github/v/release/voyager-marketing/voyager-open-blocks)](https://github.com/voyager-marketing/voyager-open-blocks/releases/latest)

Voyager Open Blocks adds fifteen ready-made page sections, each in two layouts, an icon block, a facts block, a contact details block, a before and after slider block, a video lightbox block and an animated section block to WordPress. The sections that show your business details, such as your phone number, email, address and hours, read them from one settings screen. Change your phone number there and every page that shows it changes too. Everything is also built so an AI agent can place it, fill it in and check it correctly.

**See it first:** browse the [live gallery](https://demo.voyagermark.com/open-blocks/), or [open it in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprint.json) with demo content and nothing to install.

Requires WordPress 6.9+ and PHP 8.1+. Free under the GPL.

Pick the door that fits you:

- [Use it in the editor](#use-it-in-the-editor): you build pages in WordPress and write no code.
- [Build with it](#build-with-it): you make themes, patterns or plugins.
- [Give it to your agent](#give-it-to-your-agent): an AI agent edits your site.

## Use it in the editor

Install the plugin, fill in one settings screen, then insert sections like any other pattern.

1. **Install.** Download `voyager-open-blocks.zip` from the [latest release](https://github.com/voyager-marketing/voyager-open-blocks/releases/latest). In wp-admin, go to Plugins > Add New Plugin > Upload Plugin, choose the zip, then activate it.
2. **Add your details.** Go to Settings > Site Data. Fill in your phone, email, address, hours and social links. Your company name and tagline come from Site Title and Tagline under Settings > General.
3. **Insert a section.** In the block editor, open the inserter, choose Patterns, then the "Business sections (Open Blocks)" category. The icon, facts, contact details, before and after slider, video lightbox and animated section blocks are in the block list as "Icon", "Facts", "Contact details", "Before and after slider", "Video lightbox" and "Animated section".

| Section | Use it for | What you replace |
|---|---|---|
| Hero | The top of a page. The page heading, one line, your main button and a click-to-call button, beside an image ("Hero") or over a background image ("Hero over a background"). | The small label above the heading, the heading, the line, the main button's text and link, and the grey placeholder image, with your own photo. On the background, set the focal point on the photo's subject. The call button follows your phone number. |
| Services | What you do, under your hero: a heading, one line, and three services, each an icon, a name and one line, as cards in a row ("Services") or as rows ("Services as a list"). | The heading, the line, and each service's name, line and icon. Add a fourth service, or more in the list, or drop one. |
| Reviews | What customers say: a heading and three reviews as cards ("Reviews"), or one review as a large quote ("Reviews as one large quote"). Each shows its star rating in words, the quote, the customer's name and one detail. | Every placeholder: each quote, name, detail and rating, with real reviews your customers agreed to share, in their own words. For a four-star review, delete the fifth star. Add up to six reviews, or drop one. |
| Process steps | What happens once a visitor gets in touch, in order: a heading, one line, and three numbered steps, each a heading that starts with its number and one line, side by side ("Process steps") or one under another ("Process steps as a list"). | The heading, the line, and each step's heading and line. Keep the number at the start of each step's heading. Add a fourth or fifth step, or drop one, then renumber the headings so they count up from 1. |
| Stats | Three figures from Site Data: the year you started, your average rating and your review count, in a row ("Stats") or beside a heading and one line ("Stats beside a heading"). Each figure follows Settings > Site Data, so a page never shows a number you did not enter. | The labels under the figures, and the band's heading and line. The figures come from Year founded, Rating and Review count under Settings > Site Data: until a field is filled in, its figure shows its own text, which names the field, so fill it in or delete that figure before the page goes live. |
| FAQ | The questions visitors ask before they get in touch, each opening to show its answer: a heading and three questions one under another ("FAQ"), or beside the heading ("FAQ beside its heading"). | The heading, and each question and its answer, with what your customers really ask and your own answers. Add up to eight questions, or drop one. |
| Service area | Where you work: a heading, one line, the towns you serve as a checkmarked list and one button, on its own ("Service area") or beside an image ("Service area beside an image"). The towns come from the Service area field on Settings > Site Data. | The heading, the line, and the button's text and link. Beside an image, the grey placeholder image, with your own photo, and set its focal point on the subject. The towns follow your Site Data service area, one per line. |
| CTA band | Asking the reader to act mid-page, after your services. A heading and one line beside your main button and a click-to-call button, on the section's background ("CTA band") or over a background image ("CTA band over a background"). | The small label above the heading, the heading, the line, and the main button's text and link. Over a background, the grey placeholder image, with your own photo, and set its focal point on the subject. The call button follows your phone number. |
| Proof strip | A row of three to six checkmarked facts under your hero, such as "Licensed and insured", typed in ("Proof strip") or shown from the Credentials field on Settings > Site Data ("Proof strip from Site Data"). | The four placeholder facts. Use only true ones, and delete the items you don't need. From Site Data, the facts follow your Credentials, one per line: until you fill them in, the strip shows three placeholder facts. |
| Logo marquee | Client, partner or certification logos, in a row that drifts sideways when it is wider than the screen ("Logo marquee") or standing still in a grid, three across ("Logo marquee as a grid"). | The six grey placeholder logos, with your own images. Set each image's alt text to the company's name. |
| Closing CTA | The last section before your footer. A heading, one line, your main button and an email button, centred ("Closing CTA") or beside an image ("Closing CTA beside an image"). | The heading, the line, and the main button's text and link. Beside an image, the grey placeholder image, with your own photo and alt text that says what it shows. The email button follows your email address. |
| Contact section | Your contact page. Phone, email, address and hours beside a form slot ("Contact section"), or above it in one column, for a narrow page ("Contact section in one column"). | The form slot: put your form plugin's block inside the group named "Form". Until you do, it holds an email button. |
| Before and after slider | Two pictures of the same job with a divider to drag between them: a heading, one line and one button above or around it ("Before and after slider"), or the slider first with one line of caption under it ("Before and after slider with a caption"). | The two pictures and what each shows, the labels, the heading or caption, and the button. |
| Video feature | A video behind a picture with a play button, under a heading and one line ("Video feature"), or beside them ("Video feature beside text"). Visitors load nothing from YouTube or Vimeo until they press play. | The picture and what it shows, the video address, the heading and the line. |
| Animated section | A heading, one line and one button that ease into place as the section scrolls in, one under another ("Animated section"), or the heading beside the line and the button ("Animated section beside text"). With motion off, the content is in place. | The heading, the line, and the button's text and link. |
| Icon block | One of 35 outline icons, with an optional link and animation. | The icon. Give it a label when it means something or is a link. |
| Facts block | A list of short facts, one per line. Connected to your services, service area or credentials, it shows that list from Site Data. | Its items, which visitors see while the connected list is empty. |
| Contact details block | Your address, phone, email and hours. Connected to Site Data, the phone dials and the email opens a new message when a visitor taps them. | Its own labels, which visitors see while a connected field is empty. |
| Before and after slider block | Two images with a divider that reveals one or the other, moved by a drag or the arrow keys. | Its two images and their descriptions, and its labels. |
| Video lightbox block | A picture with a play button. The video opens in a dialog when a visitor presses play, and the page makes no request to YouTube or Vimeo before that. Plays YouTube, Vimeo or a video file on your site. | The picture, its description, and the video address. |
| Animated section block | A section that fades, slides up or scales into place as it scrolls into view. CSS only, with no script, and the content is in place with motion off. Holds any blocks. | The blocks inside it, and which entrance it uses. |

The main buttons link to `/contact/` as shipped. Point them at a page your site has.

**When a Site Data field is empty**, a block bound to it shows the section's own placeholder text instead, such as "Call us" or a 555 number, and the editor warns you that the value is empty. Visitors see that placeholder too. Fill in the field, or delete the line you don't need, before you publish.

**Your own blocks can follow Site Data too.** Select a paragraph, heading or button, then connect it to a Site data field in the Attributes panel of the block settings.

## Build with it

Bind core blocks to Site Data or to a page's own fields from your theme, and drive the pack from code.

- **Recipes and API reference:** [docs/use-in-your-theme.md](docs/use-in-your-theme.md) has three copyable recipes (bind a block in a template, make a post meta field bindable, ship your own pattern) and a reference of every function, option, filter, binding source, ability and REST setting.
- **Quick start:** `npm run dev` boots WordPress Playground with your checkout mounted, the plugin active, demo Site Data and the demo pages.

  ```bash
  git clone https://github.com/voyager-marketing/voyager-open-blocks.git
  cd voyager-open-blocks
  npm ci
  npm run dev
  ```

- **Abilities:** eleven WordPress abilities (`get-catalog`, `find-posts`, `get-post-blocks`, `insert`, `compose`, `configure`, `bind`, `undo`, `validate`, `audit`, `prompt`) read the pack, find the post to change, place, configure and bind its blocks, build a whole draft page in one call, check markup, list what to fix on a page before it goes live, and give each skill's prompt, over REST at `wp-abilities/v1`. `bind` accepts only args that `get-catalog` lists, so nothing can invent a field.

To work on the pack itself, read [CONTRIBUTING.md](CONTRIBUTING.md), [docs/development.md](docs/development.md) and the starter tasks in [docs/good-first-issues.md](docs/good-first-issues.md).

## Give it to your agent

Install the skills, then give your agent a prompt. It reads your site first, builds the page in one call, checks every block before it saves, and tells you which values are still empty.

```bash
npx skills add voyager-marketing/voyager-open-blocks
```

That adds an entry skill and one skill per item. The entry skill is a quick card under 500 words: read the catalog, build the page with `compose` from a page recipe and its copy, check it with `validate`, and tell the user which Site Data is still empty, under five rules (bind contact details, never type them; claims need a source; core blocks and theme presets only; placeholders get replaced; check before saving). The detail of each call is in that ability's own description, which an agent reads anyway as the tool definition, and the long guide is [docs/agents.md](docs/agents.md). The skills follow the open Agent Skills layout (`skills/<name>/SKILL.md`), so any harness that reads that layout can load them. Start an agent at [skills/voyager-open-blocks](skills/voyager-open-blocks/SKILL.md).

The general prompt, with your task in the brackets:

> Use the Voyager Open Blocks skills on my site. Read the site first, then [task]. Check every block before you save, and tell me which values come from Site Data and which are still empty.

One prompt per item:

| Item | Prompt |
|---|---|
| Hero | Open my home page with the Voyager Open Blocks hero, image beside text. Write the heading and the line for my business, keep the call button bound to my Site Data phone number, and tell me which image to put in the slot. |
| Services | Add the Voyager Open Blocks services section to my home page under the proof strip, as cards. Use these services: [three to six services, each with one line]. Pick an icon for each from the pack's set. |
| Reviews | Add the Voyager Open Blocks reviews section to my home page, above the closing CTA. Use these reviews, exactly as written: [each review's quote, the customer's name as they agreed to show it, the service or the month and year, and the star rating they gave]. Use only what I give you. |
| Process steps | Add the Voyager Open Blocks process steps to my Services page, before the call to action. Use these steps, in this order: [three to five steps, each what happens and one line on it]. Number them in order, and make no promise I did not give you. |
| Stats | Add the Voyager Open Blocks stats section to my home page, above the closing CTA. Use only the year founded, rating and review count I have under Settings > Site Data, and leave out any that are empty. Tell me which ones are. |
| FAQ | Add the Voyager Open Blocks FAQ to my [service] page, before the closing CTA. Use these questions and answers: [three to eight, each a question as a customer asks it and my answer]. Use only the facts I give you. |
| Service area | Add the Voyager Open Blocks service area section to my home page, as a list. Keep the places bound to my Site Data service area, and tell me if it is still empty. |
| CTA band | Add the Voyager Open Blocks CTA band near the end of my Services page. Write the heading and the line of copy for that page, keep the click-to-call button bound to my Site Data phone number, and check the blocks before you save. |
| Proof strip | Add the Voyager Open Blocks proof strip under the hero on my home page with these credentials: [three to six short facts]. Use only what I give you. |
| Logo marquee | Add the Voyager Open Blocks logo marquee to my home page and replace the placeholder logos with these images from my media library: [image names]. |
| Closing CTA | End my About page with the Voyager Open Blocks closing CTA. Rewrite the heading and the line for that page, and keep the email button bound to my Site Data email. |
| Contact section | Add the Voyager Open Blocks contact section to my Contact page. Keep the phone, email, address and hours bound to Site Data, and tell me which Site Data fields are still empty. |
| Icon | Add a Voyager Open Blocks phone icon next to the call button in my header, linked to my Site Data phone number. |
| Facts | Add a Voyager Open Blocks facts list of my services to my Services page, bound to my Site Data services. Tell me if the services are still empty. |
| Contact details | Add a Voyager Open Blocks contact details block to my Contact page, bound to my Site Data phone, email, address and hours. Tell me which of those fields are still empty. |
| Before and after slider | Add a Voyager Open Blocks before and after slider to my Kitchen remodel page. Use the photos in my media library named kitchen-before and kitchen-after, and describe each one for people who cannot see it. |
| Video lightbox | Add a Voyager Open Blocks video lightbox to my About page. Use the picture in my media library named team-photo as the picture, and the YouTube video at [address]. Describe the picture for people who cannot see it. |
| Animated section | Wrap the services section on my Home page in a Voyager Open Blocks animated section with the slide up entrance. Leave everything inside it as it is. |
| Site data source | Bind the phone number in my footer to Voyager Open Blocks Site Data so it follows Settings > Site Data. |
| Post meta source | Show the [field] of each [post type] on its page with the Voyager Open Blocks post meta source. Make the field bindable under Settings > Site Data first if it isn't yet. |

**MCP access is enough.** The abilities are also served through the WordPress MCP Adapter. With the adapter on your site, an agent that reaches it only over MCP, with no shell and no command-line tools, can still find the page or header you name, read the catalog, insert a section or an icon inside one, bind it and check that each value resolves. The prompts above come with it: the `prompt` ability returns any skill's prompt, read from its `SKILL.md`, and the adapter's default server, from version 0.3.0, lists it as an MCP prompt, not a tool. Pick the skill as `item`, and for the general prompt give your `task`.

## Reference

### What is in the pack

| Item | Kind | Skill | Try it |
|---|---|---|---|
| `voyager-open/icon` | Dynamic block: 35 outline icons, optional link, CSS-only animation | [skills/voyager-open-icon](skills/voyager-open-icon/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/icon.json) |
| `voyager-open/facts` | Dynamic block: a list, one item per line, that binds to the Site Data lists (services, service area, credentials) | [skills/voyager-open-facts](skills/voyager-open-facts/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/facts.json) |
| `voyager-open/contact-details` | Dynamic block: one address with the street, the city line, the phone as a tel: link and the email as a mailto: link, then the hours, each part bindable to Site Data | [skills/voyager-open-contact-details](skills/voyager-open-contact-details/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/contact-details.json) |
| `voyager-open/comparison-slider` | Dynamic block: two images and a divider, moved by a drag or the keyboard, with an optional intro | [skills/voyager-open-comparison-slider](skills/voyager-open-comparison-slider/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/comparison-slider.json) |
| `voyager-open/video-lightbox` | Dynamic block: a picture with a play button that opens a video in a dialog, with no request to YouTube or Vimeo before play | [skills/voyager-open-video-lightbox](skills/voyager-open-video-lightbox/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/video-lightbox.json) |
| `voyager-open/animated-section` | Dynamic block: a wrapper for any blocks that fades, slides up or scales into place on scroll, in CSS alone. Nothing is hidden until it plays | [skills/voyager-open-animated-section](skills/voyager-open-animated-section/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/animated-section.json) |
| `voyager/site-data` | Binding source: company, phone, email, address, hours, social links | [skills/voyager-site-data](skills/voyager-site-data/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/site-data.json) |
| `voyager/post-meta-text` | Binding source: allowlisted post meta, with JSON dot paths | [skills/voyager-post-meta-text](skills/voyager-post-meta-text/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/post-meta-text.json) |
| `voyager-open/hero` | Pattern: the hero, image beside text | [skills/voyager-open-hero](skills/voyager-open-hero/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/hero.json) |
| `voyager-open/hero-cover` | Pattern: the hero, text over a background | [skills/voyager-open-hero](skills/voyager-open-hero/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/hero.json) |
| `voyager-open/services` | Pattern: services as cards in a row | [skills/voyager-open-services](skills/voyager-open-services/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/services.json) |
| `voyager-open/services-list` | Pattern: services as rows, each icon beside its text | [skills/voyager-open-services](skills/voyager-open-services/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/services.json) |
| `voyager-open/reviews` | Pattern: reviews as cards, each a star row, a quote, a name and one detail | [skills/voyager-open-reviews](skills/voyager-open-reviews/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/reviews.json) |
| `voyager-open/reviews-single` | Pattern: one review as a large quote | [skills/voyager-open-reviews](skills/voyager-open-reviews/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/reviews.json) |
| `voyager-open/process-steps` | Pattern: numbered steps side by side, each a heading that starts with its number and one line | [skills/voyager-open-process-steps](skills/voyager-open-process-steps/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/process-steps.json) |
| `voyager-open/process-steps-list` | Pattern: the same numbered steps one under another | [skills/voyager-open-process-steps](skills/voyager-open-process-steps/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/process-steps.json) |
| `voyager-open/stats` | Pattern: three figures from Site Data in a row, the year founded, the rating and the review count | [skills/voyager-open-stats](skills/voyager-open-stats/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/stats.json) |
| `voyager-open/stats-band` | Pattern: the same figures beside a heading and one line | [skills/voyager-open-stats](skills/voyager-open-stats/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/stats.json) |
| `voyager-open/faq` | Pattern: the FAQ, questions one under another, each a details block that opens to show its answer | [skills/voyager-open-faq](skills/voyager-open-faq/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/faq.json) |
| `voyager-open/faq-split` | Pattern: the FAQ, its heading beside the questions | [skills/voyager-open-faq](skills/voyager-open-faq/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/faq.json) |
| `voyager-open/service-area` | Pattern: the service area, its towns as a checkmarked list from Site Data | [skills/voyager-open-service-area](skills/voyager-open-service-area/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/service-area.json) |
| `voyager-open/service-area-split` | Pattern: the service area beside an image | [skills/voyager-open-service-area](skills/voyager-open-service-area/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/service-area.json) |
| `voyager-open/cta-band` | Pattern: the CTA band, its text beside the buttons | [skills/voyager-open-cta-band](skills/voyager-open-cta-band/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/cta-band.json) |
| `voyager-open/cta-band-cover` | Pattern: the same band over a background | [skills/voyager-open-cta-band](skills/voyager-open-cta-band/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/cta-band.json) |
| `voyager-open/proof-strip` | Pattern: the proof strip, its credentials typed in as a tick list | [skills/voyager-open-proof-strip](skills/voyager-open-proof-strip/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/proof-strip.json) |
| `voyager-open/proof-strip-facts` | Pattern: the same strip, its credentials from Site Data through a facts block | [skills/voyager-open-proof-strip](skills/voyager-open-proof-strip/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/proof-strip.json) |
| `voyager-open/logo-marquee` | Pattern: the logo marquee, a row that drifts when it is wider than the screen | [skills/voyager-open-logo-marquee](skills/voyager-open-logo-marquee/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/logo-marquee.json) |
| `voyager-open/logo-marquee-grid` | Pattern: the same logos in a still grid | [skills/voyager-open-logo-marquee](skills/voyager-open-logo-marquee/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/logo-marquee.json) |
| `voyager-open/closing-cta` | Pattern: the closing CTA, centred | [skills/voyager-open-closing-cta](skills/voyager-open-closing-cta/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/closing-cta.json) |
| `voyager-open/closing-cta-split` | Pattern: the closing CTA beside an image | [skills/voyager-open-closing-cta](skills/voyager-open-closing-cta/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/closing-cta.json) |
| `voyager-open/contact-section` | Pattern: the contact section, its details beside the form slot | [skills/voyager-open-contact-section](skills/voyager-open-contact-section/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/contact-section.json) |
| `voyager-open/contact-section-stacked` | Pattern: the same section in one column, the form slot under the details | [skills/voyager-open-contact-section](skills/voyager-open-contact-section/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/contact-section.json) |
| `voyager-open/before-after` | Pattern: a heading and one line above the slider | [skills/voyager-open-comparison-slider](skills/voyager-open-comparison-slider/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/comparison-slider.json) |
| `voyager-open/before-after-caption` | Pattern: the slider first, then one line of caption | [skills/voyager-open-comparison-slider](skills/voyager-open-comparison-slider/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/comparison-slider.json) |
| `voyager-open/video-feature` | Pattern: a heading and one line above the video lightbox | [skills/voyager-open-video-lightbox](skills/voyager-open-video-lightbox/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/video-lightbox.json) |
| `voyager-open/video-feature-split` | Pattern: the video lightbox beside a heading and one line | [skills/voyager-open-video-lightbox](skills/voyager-open-video-lightbox/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/video-lightbox.json) |
| `voyager-open/animated-section` | Pattern: a heading, one line and one button that ease into place as the section scrolls in | [skills/voyager-open-animated-section](skills/voyager-open-animated-section/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/animated-section.json) |
| `voyager-open/animated-section-split` | Pattern: the heading beside one line and a button, in two columns that ease into place together | [skills/voyager-open-animated-section](skills/voyager-open-animated-section/SKILL.md) | [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/voyager-marketing/voyager-open-blocks/main/blueprints/animated-section.json) |

The Playground links run [`blueprint.json`](blueprint.json) (everything) and the per-item blueprints in [`blueprints/`](blueprints/). They install the plugin from this repository's `main` branch and add demo content.

Patterns use core blocks and the active theme's presets only, so the theme decides how they look. The pack also registers three block styles the patterns use: Ticks on `core/list` and the facts block, Marquee on `core/group`, and Question on `core/details`. Three section styles on `core/group`, Panel, Inverted and Accent, colour a whole section from the theme's palette; [DESIGN.md](DESIGN.md) says how, and `npm run contrast` measures them.

**Without the CLIs.** On a plain WordPress 6.9+ site the pack gives you the icon, facts, contact details, before and after slider, video lightbox and animated section blocks, thirty patterns, the Ticks, Marquee and Question block styles, the Panel, Inverted and Accent section styles, the two binding sources, Settings > Site Data and eleven abilities. [Wesper](https://github.com/humanmade/wesper) and [Block Runner](https://github.com/humanmade/block-runner) only add the agent loop that reads the site and checks the markup it writes. Each skill teaches that loop: read the site with Wesper, author native blocks with Block Runner, then bind them to real data.

### Other ways to install

With WP-CLI, `wp plugin install voyager-open-blocks.zip --activate` installs the downloaded zip. The zip holds one `voyager-open-blocks/` folder with the blocks already built.

With Composer, add this repository and require the package (`build/` is committed, so no build step is needed):

```bash
composer config repositories.voyager-open-blocks vcs https://github.com/voyager-marketing/voyager-open-blocks
composer require voyager-marketing/voyager-open-blocks
```

### Abilities

Eleven WordPress abilities (category `voyager-open-blocks`, REST at `wp-abilities/v1`, MCP through the WordPress MCP adapter) let an agent use the pack on a live site without writing markup: `get-catalog`, `find-posts`, `get-post-blocks`, `insert`, `compose`, `configure`, `bind`, `undo`, `validate`, `audit` and `prompt`. `find-posts` turns "my Services page", "my home page" or "my header" into a post ID, and lists only what the user can edit. `insert` places at the top level or, with `parent`, inside a block, following each block's `allowedBlocks`, `parent` and `ancestor` rules and any lock. It takes `copy` for a pattern's named headings, paragraphs, buttons, list items and FAQ questions, `omit` for the named blocks to leave out, such as a fourth credential, and `repeat` for more of a named block, such as a fifth and sixth. `compose` builds a whole draft page in one call from a list of sections, each a pattern by its section and layout with its `copy` and section `style`, checked as `insert` checks one, and returns the preview link, the revision ID, the validation and the Site Data the page shows that is still empty. It writes drafts only. `bind` takes `post_type` in a template, so a single template can bind the post meta of the posts it shows. `undo` reverses a save made by `insert`, `compose`, `configure` or `bind`, and refuses when the post was saved since, unless told to reverse those saves too. `validate` checks markup, or a saved post, without saving anything. `audit` reads a saved page and lists what to fix before it goes live: contact details typed in where Site Data belongs, text the pack ships left in place, placeholders, images with no alt text, stale fallbacks, a block whose own colours read under 4.5:1, and Site Data fields the page binds that are empty. `get-post-blocks` reports `resolution` for every binding (`resolved` or `fell_back`, with a reason and a value preview), so a bound value can be proved without rendering the page. `bind` accepts only args that match a listed field exactly. `configure` touches only blocks that save no HTML. `prompt` returns a skill's "Tell your agent" prompt as one user message, read from its `SKILL.md` on each call, with `[task]` filled in the general prompt when you give a `task`. The WordPress MCP Adapter's default server, from 0.3.0, serves it as an MCP prompt rather than a tool.

Inputs, permissions and return values are in the [API reference](docs/use-in-your-theme.md#abilities). The agent's view is in each ability's own description, the [entry skill](skills/voyager-open-blocks/SKILL.md) and [docs/agents.md](docs/agents.md).

### How it is built

- **Blocks** live in `src/<name>/` and build with `@wordpress/scripts` (`npm run build`, which writes `build/blocks-manifest.php`). The plugin registers everything in that manifest. `build/` is committed so a Git install works without a build step.
- **Patterns** start as Block Runner intent trees in `patterns/intents/<name>.json`, with the pattern's title, description and categories beside the tree. `npm run patterns:build` assembles each one into `patterns/<name>.html` and fails on any invalid block or dropped attribute. The pack's own blocks, such as the icon, can sit in an intent too: their attributes are checked against their `block.json`. Do not edit the `.html` files by hand.
- **Binding sources** are in `inc/site-data.php` and `inc/post-meta-text.php`. Their editor half (field lists, live values, in-place editing of post meta) is `assets/bindings-editor.js`.

A post meta field becomes bindable under Settings > Site Data > Bindable post meta: pick a post type, enter the meta key and a label. The rows live in the `voyager_open_blocks_bindable_meta` option and register on `init` with the same key rules as `voyager_open_blocks_register_bindable_meta()`, which stays for themes and plugins and wins on a key clash.

On a site that also runs the voyager-blocks plugin, the two binding sources belong to that plugin. See [docs/development.md](docs/development.md#sites-running-voyager-blocks).

### Does it help?

The same model built the same 20 home pages twice, with and without the pack. With it, every page bound its phone, email and address to Site Data. Without it, none did: all 20 typed them in. With the pack, 20 of 20 pages also passed strict validation on the first try, against 17 of 20 without it, but a gap that small could be chance. The method, the raw runs and what failed are in [bench/RESULTS.md](bench/RESULTS.md).

### Development

Node `^22.23.4 || ^24.22.1 || >=26.12.1` (Block Runner 1.0.0's range; `.nvmrc` pins 24.22.1).

```bash
npm install
npm run build              # blocks
npm run patterns:build     # intents -> patterns/*.html
npm run check              # every offline gate
```

What each gate checks, the PHP checks, and the site checks are in [docs/development.md](docs/development.md).

### Local site

`npm run dev` is the quickest way to a running site. For a throwaway WordPress on SQLite that lasts between runs and that WP-CLI, Playground and Wesper all read, use `npm run playground -- setup --site ../voyager-open-blocks-site`, then `npm run playground -- serve --site ../voyager-open-blocks-site`. It needs `wp` and `php` on `PATH`. The other commands, the end to end run over REST and the site checks are in [docs/development.md](docs/development.md#local-site).

### Releases

release-please keeps one open release pull request on `main`. Merging it tags the release and attaches `voyager-open-blocks.zip`. The steps are in [CONTRIBUTING.md](CONTRIBUTING.md#how-a-release-happens), and the zip, tag and Plugin Check details are in [docs/development.md](docs/development.md#releases).

## Support

Issues are answered within two business days. Support hours are Monday to Friday, 9am to 5pm US Eastern time, outside US public holidays. Releases ship in batches every two weeks. Questions go to [Discussions](https://github.com/voyager-marketing/voyager-open-blocks/discussions), bugs and feature requests to [issues](https://github.com/voyager-marketing/voyager-open-blocks/issues/new/choose), and security problems to private reporting ([SECURITY.md](SECURITY.md)). How to contribute is in [CONTRIBUTING.md](CONTRIBUTING.md).

## License

GPL-2.0-or-later. "Voyager" and "Voyager Open Blocks" are Voyager Marketing's names; the license covers the code, not the names. Icons are from [Heroicons](https://heroicons.com) (MIT, `assets/LICENSE-heroicons.txt`).
