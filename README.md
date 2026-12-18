Simple Grey
===========

A responsive WordPress theme with a simple grey color palette. Clean and simple, this theme is optimized for legibility. It is well suited to blogs and portfolio sites.

## Theme Features
This theme has support for all of the built-in WordPress [Theme Features](https://codex.wordpress.org/Theme_Features).

## Customization
You can use the Theme Customizer for easy modification of the following theme settings:

#### Site Branding
In addition to the Site Title and Description, you can:
- Add a logo to be displayed in the Header
- Apply styles to the logo: slightly rounded corners, or a circle effect.
- Upload a Site Icon to be used as a browser favicon and app icon on mobile operating systems.

#### Header
This section allows you to customize the appearance of the Header
- change the colors used in the Header:
  - background color
  - text color
  - link color and link hover color
- upload an image to be used as the background for the Header
- add a drop shadow to elements in the Header

#### Background Image
This section allows you to upload an image to be used as the background for the main content area.

#### Menus
This theme includes one Primary Navigation menu area, which is displayed right under the page Header.

#### Navigation
You can set the Primary Navigation menu to any of the following styles:
- **Flat** - this will present all the links inline regardless of the hierarchy of the menu.
- **Hierarchical** - this style presents the menus as nested lists
- **Drop Down** - this style displays the menu in a fully accessible nested drop-down style.

#### Widget Areas
This theme defines the following widget areas:
- **Secondary** - this is the main widget area, appears as a sidebar.
- **Featured** - This is an additional widget area used by the Feature Page template, used for featured content widgets, usually presented full width.
- **Footer** - a responsive widget area in the footer that responsively switches between 1, 2 and 3 columns depending upon available space.

#### Footer
The footer has two text fields (Top and Bottom), for displaying credits, copyright info and the like in the footer.
- **Footer Top Text** is displayed at the top of the footer, above the Footer Widgets.
- **Footer Bottom Text** is displayed under the Footer Widgets.
- You can also choose whether or not to Display the WordPress and Theme credits at the bottom of the footer.

### Web fonts
This theme uses the [Open Sans](https://fonts.google.com/specimen/Open+Sans?selection.family=Open+Sans) web font via Google Fonts. In addition, it includes the following icon fonts:
- [Fork Awesome](https://forkawesome.github.io/Fork-Awesome/) - a forked version of Font Awesome 4.x series with updated icons. [Read why they forked the project](https://forkawesome.github.io/Fork-Awesome/whats-new/) - I have similar reasons for switching in this theme. Note this library is now deprecated, and I may remove it in a 2.0 version of this theme.
- [More Vectors](https://github.com/peterhebert/More-Vectors-Icon-Font)

### Feature Page Template
This theme includes a *Feature Page* template, which can be used for a front page, or a landing page. It contains an additional widget area that allows you to have full-width widgets.

## Complementary Plugins
The following plugins are quite useful in conjunction with this theme:
- [Classic Menu Accessible (A11y)](https://wordpress.org/plugins/classic-menu-accessible-a11y/) makes the native WordPress menu more inclusive and compliant with digital accessibility standards (WCAG 2.2 level AA, RGAA, Anysurfer).
- [Widget CSS Classes](https://en-ca.wordpress.org/plugins/widget-css-classes/) - allows you to apply CSS classes to any widget. For example:
    - by applying the class 'icons' to widgets in the footer, the theme will allow you to style social media icons to match the footer (dark grey instead of the blue link color).
    - by applying the class 'columns' to widgets in the Featured widget area, you can have your widgets be in columns, instead of full width.
- [Custom Query Shortcode](https://wordpress.org/plugins/custom-query-shortcode/) - provides a shortcode for using custom queries in your page or post. Simple Grey includes support for using shortcodes within Widgets, so you could use this to generate complex layouts or featured content areas, slideshows, etc.


## Credits
The following tools and code libraries have ben used in the development of Simple Grey:

- [Underscores](http://underscores.me/) (_s), by [Automattic](http://automattic.com/) provides the base functionality of the theme, and is a solid foundation for any theme.
- [normalize.css](http://necolas.github.com/normalize.css/) by Nicolas Gallagher and Jonathan Neal is used for css normalization.
- [Fluid Baseline Grid Redux](https://github.com/peterhebert/Fluid-Baseline-Grid-Redux) is the framework for grid generation and base styles
- [node.js](https://nodejs.org/en/) and [Gulp](http://gulpjs.com/) are used to compile LESS into CSS, to create POT file for translation, and to build the theme.

## Development, Issues and Contributions
All development of this theme is done on [GitHub](https://github.com/peterhebert/simple-grey). Please file any issues with the theme against the GitHub repository. Contributions are welcome, feel free to fork the project and make pull requests.

### Build locally

If you want to use the build tools, you'll need to clone the theme from Github. The build uses npm and gulp. Install dependencies via npm:

`npm install`

the build commands are `npm run dev` for development including watch, and `npm run build` for a production build. 

To generate the .pot file for translations, you will need the `wp-cli/i18n` package for WP-CLI.

`wp i18n make-pot . languages/simple-grey.pot`

## More information
More information about this theme is available on my website: [Simple Grey](https://peterhebert.com/en/code/simple-grey)

## Changelog

2.0.1
* tested with WordPress 7.2
* rewrote accessibility.txt to follow the [accessibility.txt standard](https://wpaccessibility.org/docs/topics/documenting-accessibility/accessibility-txt/).
* added copyright notice to style.css and LICENSE.txt.
* removed recommendation of the Display Widgets plugin, which was closed on wordpress.org.
* accessibility fixes for the updated accessibility-ready requirements:
    * landmark names no longer repeat the landmark type; featured sidebar is now a named `aside`.
    * one H1 on every view: added H1 to the blog home and search pages, removed H1s from comment navigation and gallery posts in lists.
    * search form label is now associated with its input.
    * "Read More" links include the post title for screen readers.
    * links in text are underlined.
    * focus outlines in the header and menu meet 3:1 contrast; form fields have a 3:1 border.
    * drop-down sub-menus close when focus leaves them, and Escape returns focus to the toggle.
    * 404 page archives use a list instead of a drop-down that navigated on change.
    * decorative arrows are hidden from screen readers; featured image links have accessible names.
    * search results now use posts pagination.
* removed unused legacy disclosure menu script and styles (`js/disclosure.js`, `scss/module/_disclosure.scss`, `scss/module/_disclosure-wp.scss`).

2.0.0
* Changes to meet new WordPress standards for the `accessibility-ready` tag. See: [blog post](https://make.wordpress.org/accessibility/2026/05/06/accessibility-ready-requirements-updated/) and new [Guidelines](https://wpaccessibility.org/docs/topics/theme-guidelines/).
* fixed skip link
* fixed boolean display logic for footer credits.
* consolidate theme supprt / setup into one function.
* fixed logic for displaying categories and tags on posts.
* removal of outdated ARIA Walker class for menus.
* move "navigation style" customizer section to menus panel
* remove legacy skip link fix and accessibility focus fixes.
* conversion of scripts to pure JavaScript to avoid dependency on JQuery.
* fixed broken ForkAwesome font references in CSS.
* Accessibility fixes to forms and comments.
* Removed icons from comment headings.
* convert classic editor galleries to CSS grid layout.
* replace float based layouts with flex and grid.

1.8.1
* tested with WordPress 6.9
* bug fix for search.php - critical syntax error with `the_post_navigation()` - patch submitted by [Paul Barnes](https://profiles.wordpress.org/thepodcastbrowser/)

1.8.0
* tested with WordPress 6.6

1.7.9
* updated translation template (languages/simple-grey.pot)
* updated vulnerable node package versions (only available through GitHub repo)

1.7.8
* bug fix for [issue](https://github.com/peterhebert/simple-grey/issues/21) with template tag function simple_grey_posted_on();

1.7.7
* Added support for responsive embeds from block editor (16x9)
* Updated Bootstrap version to 5.1.3

1.7.6
* add 'nested list' to label for hierarchical nav style
* make Narrow page template width actually narrow (48em instead of 60em)

1.7.5
* show meta fields below the_content() as per customizer instructions
* fix to [issue 18](https://github.com/peterhebert/simple-grey/issues/18) - double escaped post navigation

1.7.4
* move content templates to partials
* split simple_grey_posted_on() into three template tags:
    * simple_grey_posted_on()
    * simple_grey_post_updated()
    * simple_grey_post_taxonomy()
* make partial for content enty meta footer
* create prod build task in gulp
* update translation template
* fix footer widgets area to 4 columns with clearfix
* make link icons span screen reader only
* center calendar widget nav for prev/next month
* updated compiled css

1.7.3
- bug fix: customizer styles not loading
- bug fix: double escaped footer credits

1.7.0
- added customizer option to toggle display of custom fields / post meta at bottom of single posts
- tested up to WordPress 5.7

1.6.1
- changed order of rules so footer widget icons will display correctly at 150% size
- implemented proper style and script versioning in enqueues

1.6.0
- Swapped out icon font: Font Awesome 4.7.0 for [Fork Awesome](https://forkawesome.github.io/Fork-Awesome/) 1.1.5
- Changed CSS preprocessor from LESS to SASS - applies only to full dev package on [GitHub](https://github.com/peterhebert/simple-grey)

1.5.2
- Added Customizer settings for Header Text Color, Header Link Color and Header Link Hover Color
- Grouped all header-related Customizer settings into "Header" section

1.5.1
- fixed [bug](https://github.com/peterhebert/simple-grey/issues/5) where comments and admin bar would not display if only one post exists
- Renamed page template single-column-narrow.php to page-single-column-narrow.php, so that it is not confused by WordPress as a single post template.

1.5.0
- Added new page template "Single Column Narrow", which uses a single column layout with the secondary sidebar displayed below instead of to the right. The maximum content with would be 60em for this template, designed for optimum line length. This was previously the behaviour of the default page template. The default page template now uses the same behaviour as the posts and archive pages, of displaying the secondary sidebar to the right if active.
- Added comments to all page templates. Enable the "Discussion" checkbox under Screen Options to enable the discussion settings on Pages. Then you can enable comments on a page if you so choose.
- cleaned up editor styles
- fixed [bug](https://github.com/peterhebert/simple-grey/issues/3) where tinymce editor would keep growing while typing in editor

1.4.4
- added fix to not display secondary sidebar if not active - [issue](https://github.com/peterhebert/simple-grey/issues/1)
