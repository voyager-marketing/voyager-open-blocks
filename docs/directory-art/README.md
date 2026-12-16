# Directory artwork

`banner.svg` is the source of the WordPress.org banner. The icon's source is `.wordpress-org/icon.svg`, which the directory also serves as it is.

The PNGs in `.wordpress-org/` are renders of these two files at the sizes the directory asks for: the icon at 128 and 256 px square, the banner at 772 by 250 and 1544 by 500. The banner's text is set in Inter, so render it on a machine that has Inter installed. After a change to either source, render all four again and commit them with it.

The screenshots in the same folder are not committed. `npm run screenshots` writes them.
