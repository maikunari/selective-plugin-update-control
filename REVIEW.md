# Review: wordpress.org submission prep (commits d030bea, 23348f8)

Reviewed 2026-08-18 by the Reviewer agent. Three independent lenses (correctness, security, spec-adherence) ran over the diff; findings below were verified against the actual code. Items marked **[fixed in review]** were corrected directly in the follow-up review commit; the rest need the human.

## Verdict

The previous agent's core work is solid: readme.txt is structurally valid and honest, the text domain is byte-identical to the slug on all six gettext calls, License/License URI are present, and the stored option key `disabled_plugin_updates` was correctly left untouched (verified across full git history). The review found one must-fix code issue and a handful of stragglers the agent missed.

## MUST-FIX

1. **`register_setting()` had no `sanitize_callback`** — `selective-plugin-update-control.php:46`
   wordpress.org reviewers flag every unsanitized `register_setting`. Worse, storing a non-array value in `disabled_plugin_updates` (possible via a crafted POST to options.php by an admin) made `array_keys($disabled_plugins)` a PHP 8 TypeError — a fatal on every page load where the `site_transient_update_plugins` filter runs.
   **[fixed in review]** Added `sanitize_disabled_plugins()`: coerces to array, validates keys against `get_plugins()`, forces values to `1`. The stored option key and data shape (`plugin_file => 1`) are unchanged, so existing installs keep their settings. Also hardened `disable_plugin_updates()` with `is_array()` and `isset($value->response)` guards.

2. **`Tested up to: 6.6` is stale** — `readme.txt:5`
   WordPress 6.6 is from mid-2024; at least two majors have shipped since. The directory shows "untested with your version" and first-submission reviewers bounce stale values.
   **NEEDS HUMAN:** test the plugin on the current WordPress release and bump the value. Not fixed in review because claiming a tested version without testing would be fabrication.

## SHOULD-FIX

3. **Plugin URI pointed at the old repo slug** — `selective-plugin-update-control.php:4`
   Header said `github.com/maikunari/disable-plugin-updates`; the actual git remote is `github.com/maikunari/selective-plugin-update-control`. This was the one old-slug straggler the previous agent's sweep missed.
   **[fixed in review]** Updated to the real repo URL.

4. **README.md contradicted readme.txt** — old `README.md:6,27-32`
   Stable tag `1.0` vs `1.1.0`, oldest-first changelog with mismatched version numbers, template filler text, and a branding `wordpress` tag, all in pseudo-readme.txt format.
   **[fixed in review]** Rewritten as plain GitHub markdown consistent with readme.txt (GitHub-facing only; wordpress.org ignores it).

5. **Multisite: indicator CSS enqueued on `plugins-network` but indicator could never render there** — `selective-plugin-update-control.php:134-137` vs the hooks in the constructor
   The network Plugins screen fires `network_admin_plugin_action_links`, which was not hooked.
   **[fixed in review]** Added the `network_admin_plugin_action_links` filter (line 29).

6. **Held plugins are removed from `response` without being added to `no_update`** — `selective-plugin-update-control.php:117-119`
   On WP 5.5+ this hides the auto-updates column entry for held plugins entirely instead of showing a disabled state. Cosmetic; behaviour is otherwise correct.
   **NEEDS HUMAN (optional):** decide whether to move held entries into `$value->no_update` instead of just unsetting them.

7. **Screenshots section lists two screenshots but no images exist yet** — `readme.txt:67-70`
   Screenshot files live in the SVN `assets/` directory at submission time, not in the plugin zip, so this is not a repo defect — but the two images must actually be created before submission or the section will render dead entries.
   **NEEDS HUMAN:** capture the two screenshots described and add them to SVN assets when submitting.

8. **Confirm `Contributors: maikunari` is the real wordpress.org username** — `readme.txt:2`
   The directory links contributors by wp.org username; a mismatch orphans the plugin listing.
   **NEEDS HUMAN.**

## Verified clean (no action)

- readme.txt structure: valid `===` header, all required fields, canonical section names in order, 5 non-branding tags, newest-first changelog, short description exactly 125 chars.
- Honest framing: deliberate-hold purpose, regular-review warning, "does not disable core updates", no invented features — the FAQ's auto-update claim matches how `WP_Automatic_Updater` reads the filtered transient.
- i18n: `Text Domain: selective-plugin-update-control` byte-matches the slug; all gettext calls use it literally.
- Escaping (`esc_html`/`esc_attr` on every output), Settings API nonce/capability flow, ABSPATH guard: all correct.
- `Stable tag: 1.1.0` matches plugin `Version: 1.1.0`.
- No PHP binary on this machine: the changed file was re-read end to end instead; syntax (including the alternative foreach/endforeach template blocks) is balanced and valid for PHP 7.2+.
