---
name: voyager-open-animated-section
description: Place and configure the voyager-open/animated-section block, a wrapper that fades, slides up or scales its inner blocks into place as they scroll into view, in CSS alone, and its two patterns. Use when a section should ease in on scroll and the site runs the Voyager Open Blocks pack, especially when the content must be readable with JavaScript off and with motion off. Covers the attribute, where it goes and what to leave out.
license: GPL-2.0-or-later
---

# Animated section (`voyager-open/animated-section`)

A dynamic block with inner blocks. `render.php` prints the inner blocks unchanged inside the section and adds one class, the chosen entrance. There is no script. The entrance is a CSS animation on the page's scroll, so nothing is hidden until it plays, and a visitor with JavaScript off, with motion turned off, or in a browser without scroll-driven animation sees the content in place.

```html
<!-- wp:voyager-open/animated-section {"animation":"slide-up","align":"wide"} -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">What we do</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>One line under it.</p><!-- /wp:paragraph -->
<!-- /wp:voyager-open/animated-section -->
```

The animation runs on an inner box, not on the section, so the section's own background and padding stay still and only the content moves.

## When to use

- A section below the first screen that should ease in: a services row, a closing call to action, a block of text.
- Not for anything above the fold, and never for the hero. The entrance plays as a block enters the screen, and the hero is already there.
- One per section. Do not nest one animated section in another, and do not wrap each card of a row: wrap the row.

## Tell your agent

> Wrap the services section on my Home page in a Voyager Open Blocks animated section with the slide up entrance. Leave everything inside it as it is.

The agent needs the page and the section to wrap. It changes nothing inside the section.

## Attributes

| Attribute | Type | Default | Notes |
|---|---|---|---|
| `animation` | string | `fade` | `fade`, `slide-up` or `scale`. Any other value adds no entrance class and the content shows in place. |

Supports: anchor, `align` (`wide`, `full`), margin, padding, and background and text colour. It has no layout of its own: put a `core/group` inside it when the content needs a width or a flex row.

## The entrances

| Value | What plays |
|---|---|
| `fade` | From no opacity to the content's own. |
| `slide-up` | The same, and the content rises 2rem into place. |
| `scale` | The same, and the content grows from 94% to full size. |

Each plays once, over the first 20vh the page scrolls after the block's top edge enters the screen. It is the Reveal in DESIGN.md, Motion. Outside that range the content is as it is, so a full-page capture shows every section in full.

## What it leaves out

The lab copy in voyager-blocks ran on GSAP and had seventeen presets with a duration, a delay, an ease and a trigger point. This block ships three entrances and no timing controls: a scroll-driven animation is paced by the scroll, so duration, delay and ease do not apply. Parallax, scroll-linked scale and fade, attention seekers and exit animations are not here.

## The pattern

| Pattern | Layout |
|---|---|
| `voyager-open/animated-section` | A heading, one line and one button in an animated section, one under another at wide width. |
| `voyager-open/animated-section-split` | The heading in one column, the line and the button in the other. |

Replace the heading, the line and the button's text and link in either layout.

## The loop

This is route 2, with a shell and Node. In the Wesper manifest, confirm `voyager-open/animated-section` in `blocks.types`. Block Runner assembles the block with its inner blocks as children and `animation` as an attribute. Check it with `npx block-runner validate`. The steps are in [docs/agents.md](https://github.com/voyager-marketing/voyager-open-blocks/blob/main/docs/agents.md).

## Abilities

This is route 1: the abilities, over MCP or REST, with no markup to write.

- **insert**: `{"post_id": 123, "item": "voyager-open/animated-section", "attributes": {"animation": "slide-up"}}`, then insert the blocks it should hold inside it. To use a pattern, insert `voyager-open/animated-section` or `voyager-open/animated-section-split` as a section and `configure` the heading, line and button inside it.
- **configure**: `{"post_id": 123, "path": "2", "attributes": {"animation": "scale"}}`.
- **get-post-blocks**: check that `animation` is one of the three values.

The block has no bindable attribute.

## Try it

`blueprints/animated-section.json` opens a Playground page with each entrance, a screen apart, and both patterns. Scroll to play them. Turn motion off in your system settings and the same page shows every section in place.
