---
name: voyager-open-comparison-slider
description: Place and configure the voyager-open/comparison-slider block, two images of the same scene with a divider that reveals one or the other, and its two section layouts. Use when a page needs a before and after comparison (a renovation, a repair, a retouched photo) and the site runs the Voyager Open Blocks pack. Covers attributes, image descriptions, labels, the optional intro and the two patterns.
license: GPL-2.0-or-later
---

# Before and after slider (`voyager-open/comparison-slider`)

A dynamic block. The saved markup is the comment delimiter with attributes and nothing else. `render.php` draws the two images and the divider, so there is no saved HTML to go stale or invalid.

```html
<!-- wp:voyager-open/comparison-slider {"beforeImageUrl":"https://example.com/before.jpg","beforeImageAlt":"The kitchen before the work","afterImageUrl":"https://example.com/after.jpg","afterImageAlt":"The kitchen after the work"} /-->
```

The divider is a native range input laid over the pictures. A drag, the arrow keys, Page Up, Page Down, Home and End all move it, with no script. A block with either image missing prints nothing, because one picture is not a comparison.

## When to use

- A job shown as it was and as it is: a renovation, a repair, a cleaning, a retouched photo.
- Two pictures taken from the same spot, at the same size. A different crop makes the divider look like a jump.
- Not for two different subjects. Use two `core/image` blocks.

## Tell your agent

> Add a Voyager Open Blocks before and after slider to my Kitchen remodel page. Use the photos in my media library named kitchen-before and kitchen-after, and describe each one for people who cannot see it.

The agent needs both images in the media library. It describes each in `beforeImageAlt` and `afterImageAlt`, because a person using a screen reader gets those two descriptions and the position control, nothing else.

## Attributes

| Attribute | Type | Default | Notes |
|---|---|---|---|
| `beforeImageUrl`, `afterImageUrl` | string | `""` | The two image addresses. Both are needed or the block prints nothing. |
| `beforeImageId`, `afterImageId` | number | none | The media library IDs, kept so the editor can replace an image. |
| `beforeImageAlt`, `afterImageAlt` | string | `""` | What each picture shows. Say what is visible, not "before" and "after": the labels carry that. |
| `initialPosition` | number | `50` | Where the divider starts, 0 to 100. A value outside that range is clamped. |
| `showLabels` | boolean | `true` | The two labels on the pictures. |
| `beforeLabel`, `afterLabel` | string | `Before`, `After` | The label text. |
| `autoPlay` | boolean | `false` | The divider sweeps in from the left once, when the block scrolls into view. A visitor who asks for reduced motion sees it at `initialPosition` with no sweep. |

Supports: anchor, `align` (`wide`, `full`) and margin.

## The patterns

| Pattern | Layout |
|---|---|
| `voyager-open/before-after` | A heading and one line above the slider, then one button. |
| `voyager-open/before-after-caption` | The slider first, then one line of caption and one button. |

Both ship with the pack's grey placeholder pictures. Replace both images, and their descriptions, before the page goes live. The button links to `/contact/`: point it at a page the site has.

## The loop

This is route 2, with a shell and Node. In the Wesper manifest, confirm `voyager-open/comparison-slider` in `blocks.types`. Block Runner cannot assemble a custom block, so write the self-closing comment above with attributes only, inside native blocks you assemble around it. Check it with `npx block-runner validate`, and run the markup through the `validate` ability to check the attribute values. The steps are in [docs/agents.md](https://github.com/voyager-marketing/voyager-open-blocks/blob/main/docs/agents.md).

## Abilities

This is route 1: the abilities, over MCP or REST, with no markup to write.

- **insert**: `{"post_id": 123, "item": "voyager-open/comparison-slider", "attributes": {"beforeImageUrl": "https://example.com/before.jpg", "beforeImageAlt": "The kitchen before the work", "afterImageUrl": "https://example.com/after.jpg", "afterImageAlt": "The kitchen after the work"}}`. To use a pattern, insert `voyager-open/before-after` or `voyager-open/before-after-caption` as a section instead and `configure` the slider inside it.
- **configure**: `{"post_id": 123, "path": "2", "attributes": {"initialPosition": 30, "autoPlay": true}}`.
- **get-post-blocks**: check that both image attributes are set, neither points at `assets/placeholders/` and both descriptions are filled in. `validate` does not check this block's images for a placeholder or a missing description, so check them here.

The block has no bindable attribute.

## Try it

`blueprints/comparison-slider.json` opens a Playground page with the block on its own and in both layouts.
