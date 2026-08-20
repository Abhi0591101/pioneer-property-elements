Pioneer Property Elements
=========================
Version: 1.0.0

Purpose
-------
Keeps the existing Ultra theme intact and adds a builder-independent project system for Pioneer Properties.

Included
--------
1. Projects custom post type.
2. Cities taxonomy for city-wise project pages, e.g. /city/jhansi/.
3. M3M-inspired homepage/project grid cards.
4. Dynamic project detail header containing only:
   - Project title
   - Project intro/summary
   - Total Towers
   - Total Floors
   - Total Units
   - EOI Amount
   - RERA Status
   - Land Area
5. Normal WordPress editor remains below the fixed details. SiteOrigin Page Builder or PageLayer can be used there.
6. SiteOrigin native widgets when SiteOrigin Widgets Bundle is active.
7. PageLayer compatibility through PageLayer's Shortcode widget.

Installation
------------
1. WordPress Admin > Plugins > Add New > Upload Plugin.
2. Upload pioneer-property-elements.zip.
3. Activate Pioneer Property Elements.
4. Go to Projects > Cities and create cities such as Jhansi, Noida, Panchkula, Mohali, Gurgaon.
5. Go to Projects > Add New and enter the project data.
6. Set a Featured Image for each project.

Homepage Grid
-------------
Use this shortcode in any normal WordPress editor, SiteOrigin Shortcode widget, or PageLayer Shortcode widget:

[pioneer_project_grid limit="8" columns="4"]

City specific:

[pioneer_project_grid city="jhansi" limit="8" columns="4"]

Project Detail Page
-------------------
Every project automatically gets:

/project/project-name/

The fixed project information appears first. Builder/editor content appears directly underneath it.

City Pages
----------
Each city automatically gets:

/city/jhansi/
/city/noida/
/city/panchkula/

These URLs can be added to Appearance > Menus.

SiteOrigin
----------
When SiteOrigin Widgets Bundle is active, these widgets are available:
- Pioneer Project Grid
- Pioneer Project Details

For editing the lower content of each Project with SiteOrigin Page Builder, enable the Projects post type in SiteOrigin's Page Builder settings if it is not already enabled.

PageLayer
---------
PageLayer can render the project grid using its Shortcode widget. The Project editor content remains standard WordPress content, so PageLayer can control the lower part of the project page when PageLayer is enabled for the Projects post type.

Notes
-----
The plugin does not modify the Ultra theme files. Project data remains in WordPress even if the page builder changes later.

Version 1.1.0
- Project cards restyled to closely match the supplied M3M card reference.
- Request Visit button uses the per-project Request Visit Popup ID field.
- Enter the WordPress/PageLayer/SiteOrigin content/template ID that contains the popup form. The plugin opens that builder content in a modal; there is no Request Visit URL field and no built-in form.
- Added proper WhatsApp icon instead of WA text.

= 1.2.0 =
* Replaced the plain Project Intro / Summary meta textarea with the normal project content editor so PageLayer or SiteOrigin can build the intro area.
* Existing legacy Project Intro text is copied into post content once when post content is empty.
* Fixed project facts are appended automatically after builder content when no Project Details element is placed.
* To continue builder content below the fixed facts, place [pioneer_project_details] in PageLayer or the Pioneer Project Details widget in SiteOrigin at the desired position.
