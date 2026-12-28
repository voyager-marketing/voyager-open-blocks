# Review instructions

Read AGENTS.md first: it says how the pack is built and which files each lane owns. Report what would break a site that runs the pack, or the abilities an agent calls on it. Do not report what `npm run check` and the other checks already enforce.

The bar below is the same in every Voyager repo and is copied in from one source, so do not edit it here.

<!-- review-severity:start -->
## Severity bar

A finding blocks the merge (verdict NEEDS_FIX) only when it is one of these:

1. **A defect.** The change does the wrong thing, or breaks something that worked: wrong output, a crash, lost data, a regression.
2. **A security issue.** A secret exposed, a check bypassed, untrusted input trusted, access widened.
3. **A broken contract.** A schema, signature, fixture, API shape, hook name or documented rule another repo or caller depends on changes without its other side.
4. **A test that cannot fail.** A new or changed test or gate that passes whatever the code does: an empty input read as clean, a pattern that cannot match, an assertion on a constant.

Everything else is a note and never blocks: naming, wording, style, structure, a simpler way to write it, a missing nice-to-have, a test that could be broader. A review whose findings are all notes returns READY with the notes attached.

When unsure whether a finding is a defect, say what input or state would make it fail. A finding that cannot name one is a note.
<!-- review-severity:end -->
