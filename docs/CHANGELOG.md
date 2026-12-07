Changelog
=========

1.10.0 (Unreleased)
-------------------
- Enh: The sidebar snippet is a sidebar card of the core 1.20 with menu links, instead of a Bootstrap 3 panel with a panel menu
- Enh: The sidebar snippet shows thumbnails that open the core's media viewer instead of a blueimp carousel, the viewer shows the display version of an image (humhub/humhub#6704)
- Fix: The thumbnails of the sidebar snippet were not shown as a grid on the Space and profile pages: their styles came with the gallery pages' asset bundle, which those pages do not load; they now have a small bundle of their own
- Fix: The gallery tile's menu and creator link appear on keyboard focus, and the menu buttons have names (humhub/humhub#8721)
- Enh: Dark mode: hard-coded greys and light backgrounds became colour tokens of the core (humhub/humhub#8710)
- Enh: Colour tokens of the core 1.20 instead of the deprecated ones (humhub/humhub#8707)
- Enh: Compatibility with the notification API of the core 1.20 (humhub/humhub#8576)
- Enh: Tabler icons, new namespaces of `Icon`, `MenuLink` and stream classes

1.9.2 (Unreleased)
------------------
- Enh: Automated code refactoring for HumHub 1.19 using Rector

1.9.1 (October 13, 2026)
------------------------
- Fix: Refined media form handling
- Fix #181: Soft-deleted galleries are no longer accessible via direct URL and now return 404

1.9.0 (September 8, 2026)
-------------------------
- Enh #178: Send a single notification to announce all media files uploaded within a short period of time, rather than sending one notification per file (humhub/humhub#5334)

1.8.1 (July 7, 2026)
--------------------
- Fix #175: Update user image

1.8.0 (June 5, 2026)
--------------------
- Enh #164: Update for HumHub 1.19
1.7.2 (Unreleased)
------------------
- Fix: Refined media form handling

1.7.1 (May 6, 2026)
-------------------
- Fix #162: `.row` HTML elements without `.container` overflow
- Fix #173: Context menu and caret issue for per-image control
- Enh #174: Add Auto Contrast to the Context Menu

1.7.0 (August 27, 2025)
-----------------------
- Enh #155: Migration to Bootstrap 5 for HumHub 1.18

1.6.1 (April 18, 2024)
----------------------
- Fix #146: Fix TypeError in `SquarePreviewImage.php`

1.6.0 (November 14, 2024)
-------------------------
- Fix #137: Update module resources path
- Fix #135: Fix gallery comment URL from notifications
- Fix: Add autofocus on edit (for HumHub 1.17 - see https://github.com/humhub/humhub/issues/7136)
- Enh #140: Replace theme variables with CSS variables
- Enh #141: Use PHP CS Fixer
- Fix #142: Resources path for HumHub v1.17

1.5.5 (December 22, 2023)
-------------------------
- Fix #129: Initialize module content class
- Enh #130: Tests for `next` version
- Fix #132: Fix uploading a file with wrong extension

1.5.4 (June 9, 2023)
-------------------
- Fix #126: Fix category of a translatable string

1.5.3 (May 1, 2023)
-------------------
- Fix #121: Hard delete records on disable module

1.5.2 (April 28, 2023)
----------------------
- Enh #120: Added support for hidden media files in stream

1.5.1 (April 24, 2023)
----------------------
- Enh #119: Restore parent gallery when child media file was restored

1.5.0 (April 20, 2023)
---------------------
- Enh: Support for `1.14` soft delete

1.4.0 (August 8, 2022)
---------------------
- Enh #105: Allow users to have galleries sorted by creation date

1.3.0 (June 14, 2022)
---------------------
- Enh #140: Use widget ContentVisibiltySelect
- Fix #89: Fix tests
- Fix #71: Improve wall entry styles for small screens
- Enh #85: Improved the visibility gallery labels
- Enh #4751: Hide separator between content links
- Enh: Use new `SortOrderField` from core 

1.2.2 (November 27, 2020)
-----------------------
- Fix #73: Fixed preview image dimensions
- Enh #5274: Deprecate CompatModuleManager


1.2.1 (November 13, 2020)
-----------------------
- Fix #72: RangeError: Maximum call stack size exceeded when initializing the gallery snippet
- Fix: GalleryEditForm form labels not translatable


1.2.0 (November 4, 2020)
------------------------
- Fix #57: Fix gallery snippet on mobile small screens
- Enh #69: Wall Stream Layout Migration for HumHub 1.7+


1.1.4 (October 26 2020)
------------------------
- Fix #67: Use of invalid query order in stream file gallery


1.1.3 (October 21, 2020)
------------------------
- Enh: Added sort order option for gallery snippet (@MasterMindNET) 
- Enh: Gallery snippet is displayed on the user profile's page with sortOrder option and gallery settings
- Fix: Corrupt EXIF header breaks gallery overview


1.1.2 (May 20, 2020)
-----------------------
- Fix: Preview image rotations


1.1.1 (May 16, 2020)
-----------------------
- Fix #55: Edit gallery opens create gallery modal
- Enh: Reordered gallery item context menu


1.1.0 (May 12, 2020)
-----------------------
- Fix #51: SELECT would examine more than MAX_JOIN_SIZE triggered in-stream gallery
- Enh: Include images of other content types with file flag  `show_in_stream` in posted files gallery
- Chg: Do not include images of comments in posted files gallery
- Enh: Improved behavior for images which could not be loaded
- Chg: Major refactoring
- Enh: Added travis tests
- Chg: Added Grunt based asset build
- Enh: Added gallery load more pagination
- Chg: Raised HumHub min version to 1.1.0

1.0.18 (April 21, 2020)
-----------------------
- Fix: Added 1.5 PreviewImage compatibility


1.0.17 (April 06, 2020)
--------------------
- Chg: Added 1.5 defer compatibility
- Enh: Enhanced exception handling in event handlers
- Fix: Gallery permissions displayed on the container without gallery module installed (https://github.com/humhub/humhub/issues/3828)
- Chg: Update HumHub min version to 1.3


1.0.16 - February 13, 2020
---------------------
- Enh: Make sure gallery media is searchable
- Fix #25: Gallery do not support 'jpeg' format (@Buliwyfa)


1.0.15 - October 22, 2019
---------------------
- Fix: Stream gallery uses full post message as image description
- Fix #20: Missing translation in the gallery edit form


1.0.14 - October 16, 2019
---------------------
- Enh: 1.4 nonce compatibility
- Fix: WriteAccess Permission invalid constant usage


1.0.13 - June 15, 2019
---------------------
- Enh.: Updated translations
- Enh.: Improved docs


1.0.12 - August 29, 2018
---------------------
- Fix: WriteAccess not used as ManagePermission


1.0.11 - August 29, 2018
---------------------
- Fix: Gallery setting menu item visible for non-space admins


1.0.10 - July 16, 2018
---------------------
- Fix: added 'jpeg' to allowed extensions
- Enh: Added media icon


1.0.9 - July 2, 2018
---------------------
- Fix: Error when baseFile not exists
- Fix: PHP 7.2 compatibility issues


1.0.8 - December 20, 2017
---------------------
- Fix: Guest access write check
- Enh: Updated translations
