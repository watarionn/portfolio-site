# Emergency editorial publication hold: 472 HoloScope streams

Scope: exactly 472 stream slugs and video IDs in `PublicationHold::STREAMS`, reproduced from public release `20261203-040339-auto-1241`, revision `931d4be1b3ffdc4c2392f32125ce18c3303761c3`. All 1,241 stream JSON files matched the release manifest. The hold does not modify canonical queues, article JSON, stored release assets, or the active release pointer. The only status changes are in the public HTTP application; this is reversible from Git.

The public stream detail returns 404 with no-store/noindex. Stream/member and English-learning search filter before counting/pagination; structured cards in other page data are filtered. The existing XML feed/sitemap paths serve the same release's data without held stream entries. Keep the old immutable release and original article text intact in protected storage. For readmission, remove only the matching entry after the Japanese revision has actually shipped and been verified; do not reset the list wholesale.

Deploy only these six artifacts from the approved built commit, using the existing owner-authorized narrow FTPS plan and STOR/RETR readback. The existing uploader sorts paths; partially uploaded consumers retain their previous behavior until the helper exists. The XML rewrite also checks for the helper. Verify the complete batch before counting the hold as live. Do not run global cleanup, trigger the authoring conveyor, deploy via GitHub Actions, or sign the local approval on the owner's behalf.

1. `holoscope/app/Service/PublicationHold.php`
2. `holoscope/app/Repository/JsonPageRepository.php`
3. `holoscope/app/Service/StreamSearchService.php`
4. `holoscope/app/Service/LearningStreamSearchService.php`
5. `holoscope/app/Application.php`
6. `holoscope/.htaccess`

Production acceptance: every held route returns 404 without article content; the normal control article, home and searches return 200; the stream count is 769 if the release inventory is still 1,241, otherwise compare with the currently deployed release inventory. Verify no held slug in main search, learning search, RSS, or stream sitemap. No claim of production uptake until real HTTP verification and upload receipt.
