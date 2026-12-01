# Changelog

## v2.3.0
* Change: Requires elbformat/symfony-behat-bundle ^1.7.2, which works with webmozart/assert 1.x again
* Change: Allows webmozart/assert ^2.3 besides ^1.12, as Ibexa 5.0.9+ requires 2.x
* BC Break: `ContentContext`, `LandingpageContext` and `TrashContext` take a `PropertyTypeExtractor` after `$em`, as `AbstractDatabaseContext` requires it since symfony-behat-bundle 1.7.0. Subclasses with their own constructor must pass it on.

## v2.2.7
* Feature: Add step for creating a new content object version

## v2.2.6
* Fix: Reset node_assignment table for admin preview to find the right siteaccess

## v2.2.5
* Fix: More invalid assertion in ibexa_seo field

## v2.2.4
* Fix: Invalid assertion in ibexa_seo field
* Fix: Invalid assertion in ezmatrix/ibexa_matrix field, when using indexed arrays (like it was valid in ibexa 4)

## v2.2.3
* Fix: Error in `the page :id contains a(n) :blockType block`
* Improvement: Added phpstan + cs-fixer with matrix checks

## v2.2.2
* Feature: Value mapping for blocks
* Feature: Allow Schedule block fixtures

## v2.2.1
* Feature: Added postCheck for imageasset

## v2.2.0
* Fix: Bring back ibexa 4.6 compatibility
* Feature: Improved content assertion (postChecks)
* Feature: Allow disabling focus mode in behat
* Feature: Allow defaults in content-types
* Feature: Added meta property _contentHidden
* Feature: Allow multiselection in ezselection
* Feature: Support for SEO field
* Feature: Support setting objectstate for existing content objects

## v2.1.0
Ibexa 5.0 compatibility. Renamed db table names from ez to ibexa.

## v2.0.0
Ibexa 4.6 compatibility. Include all features of v1.1.4 except netgen tags support.

## v1.1.4
Added possibility to use _sortField and _sortOrder when creating content to order subitems.

## v1.1.3
Added possibility to use json in ezurl to add a text.

## v1.1.2
Fix validation error, when using fixtures in ezbinaryfile.

## v1.1.1
Make image urls more predictable. 
This is done by incrementing the attribute id by 100 after each content creation.
So adding field to a previously created content will not shift the id of the image.

## v1.1.0
* Resolved dependencies by introducing a State Service with lastContent reference.
* Added TestFilePathNormalizer for image testing
* Added AdminContext for admin ui login
* Added TrashContext
* Added ObjectstateContext
* Added SolrContext

## v1.0.4
* Bugfix for `the page contains a(n) :blockType block in zone :zoneName`

## v1.0.3
* Fixed file upload paths
* Allow specifying IDs for  `the content object :id is hidden` and `the location :id is hidden`

## v1.0.2
* Fix error in `there must not be a(n) :contentType content object`

## v1.0.1
* Let overriden ContentContext work together with LandingpageContext. 

## v1.0.0
* Initial release