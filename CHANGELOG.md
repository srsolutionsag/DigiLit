# Changelog

## Version 7.0.0
- [FIX] Removed copyright enabled check before deletion as this would cause orphaned db entries
- [IMPROVEMENT] Put copyright functionality into its own class
- [FEATURE] copyright deletion upon request removal
- [FIX] Fixed bug which caused error when deleting requests
- [FEATURE] copyright deletion upon file removal
- [FEATURE] copyright submit-processing in metadata editing form
- [FEATURE] list copyright in repository for xdgl-objects
- [FEATURE] Copyright on request view and infoscreen as well as in metadata editing form (WIP: submit-processing)
- [FEATURE] Copyright-options in file upload form and storing of copyright
- [FIX] Fixed bug regarding empty fields on infoscreen and another bug which ocurred when copying DigiLits
- [FIX] removed unused code
- [FIX] General PHP Update
- [FIX] PHP8 array access
- [FIX] Menu Item not shown
- [FIX] handle non existing users
- [FIX] ActiveRecords need some changes in newest releases
- [FEATURE] ILIAS 9 Support
- [FIX] Fixed typo in instantiation of ilTextAreaInputGUI
- [FIX] CodeStyle
- [FIX] issue with deletion

## Version 6.0.2
- [FIX] Removed copyright enabled check before deletion as this would cause orphaned db entries
- [IMPROVEMENT] Put copyright functionality into its own class
- [FEATURE] copyright deletion upon request removal
- [FIX] Fixed bug which caused error when deleting requests
- [FEATURE] copyright deletion upon file removal
- [FEATURE] copyright submit-processing in metadata editing form
- [FEATURE] list copyright in repository for xdgl-objects
- [FEATURE] Copyright on request view and infoscreen as well as in metadata editing form (WIP: submit-processing)
- [FEATURE] Copyright-options in file upload form and storing of copyright
- [FIX] Fixed bug regarding empty fields on infoscreen and another bug which ocurred when copying DigiLits
- [FIX] removed unused code
- [FIX] General PHP Update
- [FIX] PHP8 array access
- [FIX] Menu Item not shown
- [FIX] handle non existing users
- [FIX] ActiveRecords need some changes in newest releases
- [FEATURE] ILIAS 9 Support
- [FIX] Fixed typo in instantiation of ilTextAreaInputGUI
- [FIX] CodeStyle
- [FIX] issue with deletion

## Version 6.0.1

- [FIX] return values while replacing placeholders

## Version 6.0.0

- [FIX] upload not possible
- [FIX] show digilit header on any tab in administration
- [FIX] upload wrong file type leads to error
- [FIX] superfluous character in language variable

## Version 5.0.1

- [FIX] improved performance in request overview
- [FIX] fixed an issue with CLI installation/update
- [FIX] reenabled Menu entry for direct access to the plugin
- [FIX] issues for notifications not being sent

## Version 5.0.0

- Support for ILIAS 8 only

## Version 4.0.0

- Support for ILIAS 7 and ILIAS 6
- Show a Message (configurable) if the limit per course is reached

## Version 3.0.0

- First release
- ILIAS 5.4 support
- ILIAS 6 support
- Remove ILIAS 5.3 support
- Min. PHP 7.0
- Add core main menu entry
- Add missing access check for general main gui
- Update support infos
- Remove core autoload, incompatible since min. ILIAS 5.3
- Replace bundled DIC with srag/dic library
- Remove unneeded requires
- Correct namespace
- Move `interfaces` and `traits` to `src`
- Remove plugin translator
- Add internal review

## Version 2.1.2

- Latest version for ILIAS 5.3
