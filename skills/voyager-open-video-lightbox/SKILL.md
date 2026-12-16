---
name: voyager-open-video-lightbox
description: Place and configure the voyager-open/video-lightbox block, a picture with a play button that opens a YouTube, Vimeo or self-hosted video in a dialog, and its two video feature patterns. Use when a page needs a video and the site runs the Voyager Open Blocks pack, especially when the page must make no request to YouTube or Vimeo before a visitor presses play. Covers attributes, the video address, the picture's description and the pattern.
license: GPL-2.0-or-later
---

# Video lightbox (`voyager-open/video-lightbox`)

A dynamic block. The saved markup is the comment delimiter with attributes and nothing else. `render.php` draws a picture on a play button and a closed dialog. The server prints no iframe, no video element and no YouTube or Vimeo address in a `src` attribute, so the page makes no request to either service while it loads. The player is built when a visitor presses play and removed when the dialog closes.

```html
<!-- wp:voyager-open/video-lightbox {"videoSource":"youtube","videoUrl":"https://www.youtube.com/watch?v=dQw4w9WgXcQ","thumbnailUrl":"https://example.com/team.jpg","thumbnailAlt":"The team at work on a kitchen"} /-->
```

The dialog is a native `<dialog>`: focus stays inside it, Escape closes it and focus returns to the play button. The open animation is a short fade that reduced motion switches off. A block with no picture, or a video address that is not that provider's, prints nothing.

## When to use

- A tour, an introduction or a job walkthrough that a visitor chooses to watch.
- A page that must not contact YouTube or Vimeo until the visitor asks. For a site that needs consent first, use a video file on the site.
- Not for a video that should play on its own. Use `core/video` or `core/embed`.

## Tell your agent

> Add a Voyager Open Blocks video lightbox to my About page. Use the picture in my media library named team-photo as the picture, and the YouTube video at [address]. Describe the picture for people who cannot see it.

The agent needs the picture in the media library and the video's address. It describes the picture in `thumbnailAlt`, because that text follows "Play video" in the button's name.

## Attributes

| Attribute | Type | Default | Notes |
|---|---|---|---|
| `videoSource` | string | `youtube` | `youtube`, `vimeo` or `self-hosted`. Any other value prints nothing. |
| `videoUrl` | string | `""` | A YouTube watch, share, embed or Shorts address, a Vimeo address, or the address of a video file. It must fit `videoSource`. |
| `thumbnailUrl` | string | `""` | The picture visitors see before play. Use a media library image: it is the only thing the page loads. |
| `thumbnailId` | number | none | The media library ID, kept so the editor can replace the picture. |
| `thumbnailAlt` | string | `""` | What the video is about. The button's name is "Play video: " followed by this text. |
| `playLabel` | string | `""` | Replaces "Play video" in the button's name. |
| `aspectRatio` | string | `16-9` | `16-9`, `4-3`, `1-1` or `21-9`. The shape of the picture and the player. |

Supports: anchor, `align` (`wide`, `full`) and margin.

## Outside requests

- `self-hosted`: none, before or after play.
- `youtube`: after play only, to `youtube-nocookie.com`.
- `vimeo`: after play only, to `player.vimeo.com`, with do-not-track on.

The plugin's `readme.txt` lists what is sent and links each service's terms and privacy policy. Tell the site owner this before you use `youtube` or `vimeo` on a site that asks visitors for consent.

## The patterns

| Pattern | Layout |
|---|---|
| `voyager-open/video-feature` | A heading and one line above the video lightbox, at wide width. |
| `voyager-open/video-feature-split` | The heading and line in one column, the video lightbox in the other. |

Both ship with the pack's grey placeholder picture and a placeholder video address, `https://example.com/video.mp4`. Replace the picture, its description and the address before the page goes live.

## The loop

This is route 2, with a shell and Node. In the Wesper manifest, confirm `voyager-open/video-lightbox` in `blocks.types`. Block Runner cannot assemble a custom block, so write the self-closing comment above with attributes only, inside native blocks you assemble around it. Check it with `npx block-runner validate`, and run the markup through the `validate` ability to check the attribute values. The steps are in [docs/agents.md](https://github.com/voyager-marketing/voyager-open-blocks/blob/main/docs/agents.md).

## Abilities

This is route 1: the abilities, over MCP or REST, with no markup to write.

- **insert**: `{"post_id": 123, "item": "voyager-open/video-lightbox", "attributes": {"videoSource": "youtube", "videoUrl": "https://www.youtube.com/watch?v=dQw4w9WgXcQ", "thumbnailUrl": "https://example.com/team.jpg", "thumbnailAlt": "The team at work on a kitchen"}}`. To use a pattern, insert `voyager-open/video-feature` or `voyager-open/video-feature-split` as a section instead and `configure` the video inside it.
- **configure**: `{"post_id": 123, "path": "2", "attributes": {"videoUrl": "https://vimeo.com/76979871", "videoSource": "vimeo"}}`.
- **get-post-blocks**: check that `thumbnailUrl` is set and does not point at `assets/placeholders/`, `videoUrl` is not `https://example.com/video.mp4` and `thumbnailAlt` is filled in. `validate` does not check this block's picture or address for a placeholder, so check them here.

The block has no bindable attribute.

## Try it

`blueprints/video-lightbox.json` opens a Playground page with the block on its own and in both video feature layouts. The seed has no video file, so the dialog opens on an empty player until you set a clip.
