# Honeill Media Duplicate Manager

A WordPress admin plugin for cleaning up large media libraries. It finds duplicate images, repoints every reference it can find to the image you keep, and then (optionally) deletes the copies.

Version 0.3.1.

## What it does

- Scans image attachments in batches, with a "Scan all remaining" button that runs to completion on its own.
- Stores a SHA-256 hash for exact duplicate detection.
- Stores a perceptual visual hash for likely/similar duplicate detection.
- Groups duplicates under `Media > Duplicate Manager`.
- Recommends a master to keep (highest usage; oldest as a tie-break).
- Repoints common references — including all resized image URLs — before deleting copies.

## Exact vs similar

Exact duplicates share the same `hash_file('sha256', $path)`, so the files are byte-for-byte identical.

Similar images are matched by visual-hash distance and are useful for finding compressed, resized, or re-exported versions of the same picture. **Always review similar matches manually before deleting.**

## Choosing what to keep (new in 0.2.0)

Each group now works like this:

- Pick exactly one **master** to keep (radio). The recommended one is preselected.
- Tick **only** the copies you want deleted. The master's delete box is disabled, so you can never tick "keep" and "delete" on the same image.
- Anything you leave un-ticked is kept and untouched — so you can keep **all** or just **some** versions.
- "Tick all other copies" / "Clear ticks" help with large groups.
- "Keep all — these are not duplicates" dismisses a group so it stops appearing. You can restore dismissed groups from the Settings tab.

A confirmation dialog shows how many files will be affected before anything is deleted.

## References checked / replaced

The merge action checks common places including:

- Post content image URLs, **including every generated size** (`-300x200`, etc.).
- Absolute, scheme-relative (`//site/...`), root-relative (`/wp-content/...`) and JSON escaped-slash (`\/`) URL forms — covers most page builders that store image URLs.
- `wp-image-{ID}` classes.
- Gallery shortcode `ids`.
- Featured image meta (`_thumbnail_id`).
- WooCommerce `_product_image_gallery`.
- Serialized post meta, term meta, user meta, and options.

### Known limits

Reference replacement is best-effort. It rewrites image **URLs** inside builder data (Elementor, Divi, etc.), but image references stored purely as a numeric **ID inside JSON** are not rewritten, and some builders cache rendered output separately (you may need to regenerate their CSS/cache). Always test on staging first.

## Settings

- **Visual match strictness** — lower is stricter (default 6).
- **Scan batch size** — lower it if scans time out on large images or slow hosts.
- **When deleting duplicates** — permanently delete (default), or **safe mode** that only repoints references and leaves the files for you to delete later.
- **Deep usage scan** — also count usage in options, user meta and term meta (more accurate "recommended master", slower on big sites).

## Recommended workflow

1. Install on staging first.
2. Back up the database and the uploads folder.
3. Run the exact scan to completion.
4. Review a group, pick the master, tick the copies to delete, and merge.
5. Check the affected pages/products.
6. Continue, then run the similar scan and review manually.

## Performance notes

- Scan progress is tracked by what has actually been hashed (not a positional offset), so it never drifts or stalls — un-hashable files (e.g. SVG) are marked skipped.
- Similar grouping collapses identical hashes first, then uses union-find for correct transitive clustering. Very large libraries are capped per pass with an on-screen notice.
- "Used in" counts are cached for an hour per attachment.

## Uninstall

Deleting the plugin removes its options, cached counts, and all `_honeill_*` attachment meta.
