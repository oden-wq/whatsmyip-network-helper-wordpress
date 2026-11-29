# WhatsMyIP Network Helper for WordPress

Embed the working tool in your own WordPress page with `[whatsmyip_network]`. Multiple instances remain independent. JavaScript is required.

Related project: [WhatsMyIP — public IP address and network tools](https://whatsmyip.com/). This is a standalone client-side resource; it does not connect to an account or private backend.

## What it does

Calculate the IPv4 network, subnet mask, first/last address, total and usable address counts, usable range and broadcast address. Supports prefixes 0–32, with point-to-point /31 and host-route /32 handling. Rejects invalid octets and ambiguous leading zeroes. Download the result as text. This does not detect your public IP or scan devices; IPv6 is not supported.

## Install

Download `whatsmyip-network-helper-1.0.0.zip` from [Releases](https://github.com/oden-wq/whatsmyip-network-helper-wordpress/releases/latest). In WordPress, choose **Plugins → Add New → Upload Plugin**, install and activate. Add the shortcode in a Shortcode block.

Requires WordPress 6.5+ and PHP 7.4+. Styling is scoped to the tool and follows the browser's light/dark preference. Export or print before leaving: entries are not saved.

## Privacy and attribution

No external requests, tracking, storage, cookies or server-side form submission. Other components of the host website are outside this plugin's control. Downloads are generated in the visitor's browser. A project link is off by default; explicitly enable it with `[whatsmyip_network attribution="yes"]`. No hidden or injected backlinks.

## Development

The public source is the plugin itself. `assets/tool.js` contains the browser behavior; `template.php` contains the markup. Install the release ZIP in a disposable WordPress site and run `wp plugin check whatsmyip-network-helper`.

MIT licensed. Not yet listed or approved in the WordPress.org directory.

## Screenshots and checks

[Verification notes](VERIFICATION.md) · [Light desktop](docs/light-1280.png) · [Dark desktop](docs/dark-1280.png) · [Mobile](docs/light-390.png)

Build the installable ZIP with `python3 scripts/build.py`. The ZIP allowlist excludes documentation, screenshots and development files.

[Short recorded walkthrough](docs/demo.mp4)
