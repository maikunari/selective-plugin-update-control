=== Selective Plugin Update Control ===
Contributors: maikunari
Tags: updates, plugins, plugin updates, disable updates, update notices
Requires at least: 6.0
Tested up to: 7.0.4
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Hold update notices for selected plugins. Intended for customised or fragile plugins. Does not affect WordPress core updates.

== Description ==

Selective Plugin Update Control lets an administrator hold (suppress) update notices for specific installed plugins.

Use this only when you have a deliberate reason to leave a plugin on its current version — for example a plugin you have customised, or one that is known to break the site if it is upgraded. It is not a general-purpose way to "turn off updates" or to postpone security work.

What it does:

* Adds Settings → Plugin Updates, listing installed plugins with a checkbox per plugin.
* Checked plugins are removed from the plugin update list, so their update notices (and the usual update action for that plugin) do not appear.
* On the Plugins screen, a red indicator marks plugins that are currently held.

What it does not do:

* It does not disable WordPress core updates.
* It does not disable theme updates.
* It does not patch, sandbox, or otherwise protect held plugins.
* It does not review changelogs or tell you when a held plugin has a security fix.

Held plugins stay on the version you already have. Outdated plugins can contain known vulnerabilities. Review every held plugin on a regular schedule, read its update notes, and turn updates back on as soon as you can. Do not leave plugins held indefinitely without a reason.

== Installation ==

1. Upload the `selective-plugin-update-control` folder to the `/wp-content/plugins/` directory, or install the zip from Plugins → Add New → Upload Plugin.
2. Activate the plugin through the Plugins screen.
3. Go to Settings → Plugin Updates.
4. Check only the plugins you intend to hold, then save.

== Frequently Asked Questions ==

= Does this stop WordPress core updates? =

No. It only affects plugins you select. Core and theme updates are unchanged.

= Is it safe to disable plugin updates? =

Only if you have a specific reason to hold that plugin and you keep reviewing it. This plugin hides the update, including the usual prompt to install a newer (possibly security) release. If you hold a plugin, you are responsible for watching its upstream releases and applying updates when you can.

= Which plugins should I hold? =

Plugins you have modified, or plugins you have already confirmed will break the site if they are upgraded. Do not hold everything "just in case."

= How can I see which plugins are held? =

On the Plugins screen, held plugins show a red indicator next to their action links. The full list is also on Settings → Plugin Updates.

= How do I allow updates again? =

Uncheck the plugin on Settings → Plugin Updates and save. Update notices for that plugin will return the next time WordPress checks for updates.

= Does this disable automatic plugin updates? =

For a held plugin, WordPress no longer sees an available update, so the normal update path — notices and the usual update/auto-update behaviour for that plugin — does not run. Other plugins are not affected.

== Screenshots ==

1. Settings → Plugin Updates: checkboxes to hold updates for selected plugins.
2. Plugins screen: a red indicator on plugins whose updates are held.

== Changelog ==

= 1.1.0 =
* Added a red indicator on the Plugins screen for plugins with updates held.

= 1.0.0 =
* Initial release.
