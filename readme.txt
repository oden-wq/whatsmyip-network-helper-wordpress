=== WhatsMyIP Network Helper ===
Contributors: oden-wq
Tags: shortcode, tools, privacy
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: MIT
License URI: https://opensource.org/license/mit

Embed a IPv4 network calculator tool. All entries stay in the visitor's current browser tab.

== Description ==

Calculate the IPv4 network, subnet mask, first/last address, total and usable address counts, usable range and broadcast address. Supports prefixes 0–32, with point-to-point /31 and host-route /32 handling. Rejects invalid octets and ambiguous leading zeroes. Download the result as text. This does not detect your public IP or scan devices; IPv6 is not supported.

Add [whatsmyip_network] to a Shortcode block. Multiple tools can share a page with independent entries. Download or print results before leaving; nothing is saved automatically.

The plugin loads only its bundled CSS and JavaScript. It makes no external requests, has no analytics, and stores no visitor entries on the server, in cookies, or in browser storage. Your WordPress site and other plugins have their own privacy behavior.

A visible project link is optional: [whatsmyip_network attribution="yes"]. It is off by default. The related site opens only when a visitor follows that link: https://whatsmyip.com/

== Installation ==

1. Upload the release ZIP under Plugins > Add New > Upload Plugin.
2. Activate the plugin.
3. Add [whatsmyip_network] to a page using a Shortcode block.

== Frequently Asked Questions ==

= Does this send form data anywhere? =
No. Calculations and downloads run in the browser. There are no external APIs or accounts.

= Does uninstalling remove stored data? =
The plugin creates no persistent data. Uninstall removes the plugin files.

== Changelog ==

= 1.0.0 =
Initial standalone WordPress release.
