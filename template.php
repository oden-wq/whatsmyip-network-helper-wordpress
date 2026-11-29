<?php
/** Frontend template. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<header><p class="eyebrow">WhatsMyIP · Network tools</p><h2>IPv4 subnet calculator</h2><p>Enter an IPv4 address and prefix to find its network, mask and address range. This tool does not detect your public IP or contact a network service.</p></header>
<form method="dialog" novalidate><div class="grid"><label>IPv4 address<input name="address" value="192.168.1.42" maxlength="15" autocomplete="off" inputmode="decimal" required></label><label>Prefix length (0–32)<input name="prefix" type="number" value="24" min="0" max="32" step="1" required></label></div><button type="submit">Calculate network</button></form>
<p class="error" role="status" aria-live="polite"></p><dl class="summary" aria-live="polite"></dl><button class="download" type="button" disabled>Download text</button>
<p class="hint">IPv4 only. /31 uses two point-to-point addresses; /32 is a single host route. Address counts are mathematical ranges, not a list of available or reachable devices. Inputs stay in this tab and are not saved.</p>
<noscript><p>This tool requires JavaScript. Enable it to calculate, edit or download results.</p></noscript>
