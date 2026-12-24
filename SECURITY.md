# Security Policy

The TemPlaza team takes the security of Theme Moon and of the sites that use it seriously.
Thank you for helping keep them safe by reporting vulnerabilities responsibly.

## Supported versions

Security fixes are released in the latest version only. Please update to the
[latest release](https://github.com/templaza/moodle-theme_moon/releases/latest) and check that the problem is still there
before you report it.

| Version | Supported |
| --- | --- |
| Latest release | :white_check_mark: |
| Older releases | :x: Please upgrade |

## Reporting a vulnerability

**Please do not report security vulnerabilities in public GitHub issues, pull requests or on Discord.**

Send your report by email to **support@templaza.com** with the subject line
`[SECURITY] Theme Moon: <short summary>`. If the [Security tab](https://github.com/templaza/moodle-theme_moon/security) of
this repository shows a **Report a vulnerability** button, you can also use that. Both ways are private.

Please include as much of the following as you can:

- the Theme Moon, Moon Framework (`local_moon`), Moodle and PHP versions you tested on;
- the type of issue (for example cross-site scripting, SQL injection, missing capability or sesskey check, file upload);
- the affected area: layout, template, renderer, preset or theme setting, with file paths if you know them;
- step-by-step instructions to reproduce the issue, and the role needed (guest, student, teacher, manager, administrator);
- a proof of concept, if you have one;
- the impact: what an attacker can do with it.

## What happens next

1. We aim to confirm that we received your report within **3 business days**.
2. We investigate and tell you whether we can reproduce the issue.
3. We prepare a fix, publish a new version and describe the fix in the
   [release notes](https://github.com/templaza/moodle-theme_moon/releases).
4. We credit you for the discovery, unless you ask us not to.

Please keep the details private until a fixed version is available.

## Scope

This policy covers the code in this repository: the `theme_moon` theme with its layouts, templates, renderers and presets.

The following are out of scope:

- vulnerabilities in Moodle itself: please follow the [Moodle security procedures](https://moodledev.io/general/development/process/security);
- Moon Framework (`local_moon`): please follow [its own security policy](https://github.com/templaza/moodle-local_moon/blob/main/SECURITY.md);
- third-party plugins and themes that are not maintained by TemPlaza;
- issues that need administrator or server access you would not normally have, unless they let you go beyond what that role already allows;
- missing security headers, rate limiting and other server configuration.

## Keeping your site secure

- Run the latest versions of Moodle, Moon Framework and your theme.
- Give the right to edit layouts and theme settings only to people you trust.
- Make a full backup before every update.
