# ZAKI AD WORKS Display Rules for Elementor

Show or hide any Elementor widget, section, column, container or Atomic element when a condition is met.

Get it on WordPress.org: https://wordpress.org/plugins/zakiadworks-display-rules/

Guide and screenshots: https://zakiadworks.github.io/zakiadworks-display-rules/

## What it does

- Adds a "Display Rules" panel to the Advanced tab of widgets, sections, columns and containers. For Elementor Atomic elements (Elementor 4 editor), the panel is in the General tab.
- Show or hide an element based on a custom field of the current post, login status, user role, URL parameter, current date and time, or day of the week. With Elementor Pro, any dynamic tag can be used on classic elements as well.
- Compare values as text, number or date: empty, equals, contains, list membership, less than, greater than and between.
- A hidden element is not rendered, so its HTML is not sent to the visitor. Elements with conditions are also left out of excerpts, site search, RSS feeds, the REST API content field and Elementor's Markdown version of the page.
- Pages that use a condition send no-cache headers and define `DONOTCACHEPAGE`, so page caches do not serve one visitor's version to another.
- No visitor data is stored or sent, and the plugin makes no external requests.

This version supports one condition per element.

## Requirements

- WordPress 6.0 or later
- PHP 7.4 or later
- Elementor (free). Elementor Pro is optional.

## Installation

1. Download this repository as a ZIP file (Code > Download ZIP).
2. In WordPress, go to Plugins > Add New Plugin > Upload Plugin and upload the ZIP file.
3. Activate the plugin. Elementor must be installed and active.
4. Edit a page with Elementor, select an element and open the "Display Rules" panel.
5. Switch the condition on, choose what to check, and save the page.

## Page caching

If every condition on your site gives the same result for all visitors, you can allow page caching:

```php
add_filter( 'zakiadworks_display_rules_prevent_page_cache', '__return_false' );
```

Some server, host or CDN caches ignore no-cache signals. If yours does, exclude the pages that use conditions from that cache.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

## Trademark

Elementor is a trademark of Elementor Ltd. This plugin is an independent project and is not affiliated with or endorsed by Elementor Ltd.
