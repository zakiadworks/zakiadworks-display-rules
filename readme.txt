=== ZAKI AD WORKS Display Rules for Elementor ===
Contributors: zakiadworks
Tags: elementor, conditions, visibility, display conditions, conditional content
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show or hide Elementor elements by login status, user role, date or custom field. Free visibility conditions for widgets, containers and Atomic.

== Description ==

Add display conditions to Elementor without Elementor Pro. Show or hide a widget, section, column, container or Atomic element when a condition is met.

For example, you can:

* show a member price only to logged-in visitors
* hide a notice when a date has passed
* show a section only to one user role
* show a banner only on some days of the week
* hide a heading when a custom field is empty
* show a message only when the URL has a certain parameter

[Guide, screenshots and a comparison with Dynamic Conditions](https://zakiadworks.github.io/zakiadworks-display-rules/)

= How it works =

The "Display Rules" panel appears in the Advanced tab for widgets, sections, columns and containers. For Elementor Atomic elements, it appears in the General tab. Tested with Elementor 4.4.

Choose to show or hide an element when its condition is met. Conditions can use a custom field from the current post, login status, user role, URL parameter, current date and time, or day of the week. With Elementor Pro, conditions on classic elements can also use any dynamic tag. Dynamic tags are not available as a condition on Atomic elements.

Compare values as text, number or date. Available comparisons include empty, equals, contains, list membership, less than, greater than and between.

A hidden element is not rendered or sent in the page HTML. Elements with conditions are also left out of visitor-shared page text in excerpts, site search, RSS feeds, the REST API content field and Elementor's Markdown version. Conditions are checked on each page view, including when Elementor's element cache is enabled. Pages that use a condition tell page caches not to store them (see the FAQ about caching).

Elements remain visible in the editor so you can edit them. This version supports one condition per element.

Requires the free Elementor plugin. Elementor Pro is optional. The plugin does not store or send visitor data, track visitors or make external requests.

This is an independent project. It is not affiliated with or endorsed by Elementor.

== Installation ==

1. Install and activate Elementor.
2. Install and activate this plugin.
3. Edit a page with Elementor, select an element and open the "Display Rules" panel.
4. Switch the condition on, choose what to check, and save the page.

== Frequently Asked Questions ==

= Does it need Elementor Pro? =

No. The free Elementor plugin is required. Elementor Pro is optional. Pro is needed only for the dynamic tag condition.

= Does it work with Atomic elements? =

Yes. The "Display Rules" panel appears in the General tab of Atomic elements. It was tested with Elementor 4.4.

= Is it an alternative to Dynamic Conditions? =

It can be, for simple conditions. It does not import Dynamic Conditions settings, so you set each condition again by hand. It cannot compare by month. See the [guide](https://zakiadworks.github.io/zakiadworks-display-rules/) for the differences and the steps to switch.

= Can I combine two or more conditions with AND or OR? =

Not in this version. Each element has one condition. Tell us on the support forum if you need this.

= Is the hidden content still in the page source? =

No. A hidden element is not rendered, so its HTML is not sent to the visitor.

= Can a hidden element still be found through search, the feed or the REST API? =

Elements with conditions are left out of site search, RSS feeds, excerpts, the REST API content field and Elementor's Markdown version of the page.

= Does it work with page caching? =

A condition can give a different result for each visitor, so a page that uses one must not be served from a full-page cache. On these pages the plugin sends no-cache headers and defines DONOTCACHEPAGE, which most caching plugins respect. Some server, host or CDN caches ignore these signals. If yours does, exclude the pages that use conditions from that cache. If every condition on your site gives the same result for all visitors, you can allow caching with add_filter( 'zakiadworks_display_rules_prevent_page_cache', '__return_false' );

= Does it collect data? =

No. It does not store or send visitor data, track visitors or make external requests.

= Why do I still see a hidden element in the editor? =

Elements are always shown in the editor so you can edit them.

== Screenshots ==

1. The Display Rules panel in the Advanced tab. This heading is shown only to logged-in visitors.
2. A date condition. This heading is shown only before the date in the Value field.
3. The page as a logged-in visitor sees it.
4. The same page for a visitor who is not logged in. The member price is not in the page.

== Changelog ==

= 0.1.1 =
* Fixed: conditions had no effect on some Atomic elements, such as Grid, Tabs, List, Accordion and Background Video. Those elements were shown to every visitor. Please update if you use conditions on them.

= 0.1.0 =
* First version.
