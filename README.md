# My Requests (module for Omeka S)

[My Requests] is a module for [Omeka S] that lets visitors collect items into a
"requests basket" and submit a structured consultation request to the library.
It was built for the MoMu (Antwerp Fashion Museum) Studiecollectie to give
visitors — researchers, students, designers, hobbyists — a low-friction way to
bundle their wishes for a physical consultation, while giving library staff a
uniform, scannable email format for every incoming request.

The module supports two submission methods: server-side SMTP (with confirmation
page and visitor-side confirmation email) or mailto (opens the visitor's own
email client with a pre-filled message). The choice is made in the admin
configuration screen.

The module works for anonymous visitors (no login required), keeps the
selection in the browser session, and enforces a configurable maximum number
of items per request. All visitor-facing texts and button labels are editable
from the admin configuration screen, so day-to-day wording changes don't
require developement effort.

***Development note***: This module was built almost entirely with Claude Code (Anthropic) as part of an internship project,
targeting Omeka S 4.2.0. It was developed for one specific installation (MoMu Antwerp Fashion Museum's Studiecollectie) and reflects that use case
in terms of naming and assumptions about workflow. Since it has not been generalized or hardened for broader distribution, it should be
reviewed carefully before reuse elsewhere.

## Features

- **"Add to my requests" button** on item show pages, plus a smaller "+ Request"
  button injected on item thumbnails on browse pages. Items already in the
  selection have no button — preventing accidental double-adds. When the
  selection is full, the browse button switches to a greyed-out "Max reached"
  state with a tooltip on click; the detail-page button is replaced with a
  warning notice and a link to the request page.
- **Resource Page Block** integration — site admins can place the "Add to my
  requests" button anywhere on item pages via *Theme → Configure resource pages*.
- **Browse-page button is toggleable** from the admin config, in case sites
  prefer a cleaner browse grid.
- **Session-based selection** stored per visitor; works without login and
  without database tables. Maximum number of items is configurable.
- **Two submission methods**:
  - **SMTP** (default): server sends the email, shows a confirmation page,
    and optionally sends a confirmation email to the visitor.
  - **Mailto**: opens the visitor's own email client with a pre-filled
    message. Useful when SMTP is unavailable or when stakeholders prefer the
    request to come from the visitor's own email address.
- **Preferred-time field**: a single textarea where visitors describe when
  they'd like to come. The placeholder communicates the library's opening
  hours and is fully configurable.
- **Optional follow-up checkbox** at the end of the form (e.g. "Would you
  like to expand this request with complementary books from the library?").
  Both visibility and label are configurable.
- **Uniform plain-text email format** sent to the library, identical for every
  request, so staff can scan and process incoming consultations consistently.
- **Visitor confirmation email** (SMTP mode only) with a copy of the request
  and a "wait for confirmation" reminder. Optional and toggleable.
- **Reply-To** header set to the visitor (SMTP mode) so library staff can
  reply directly from their mail client.
- **"Copy request to clipboard"** button, available in both submission modes,
  so visitors can take a structured copy of their request with them.
- **Heron staff link in the email** — a clickable link is included at the top
  of the requested objects list that pre-loads all requested items in the
  Heron staff catalog, so library staff can look up locations in one click.
  The base URL is configurable.
- **Required/optional field indicators** — required fields are marked with a
  red `*` and a `* Required` legend; the optional affiliation field is labelled
  `(optional)`.
- **Confirmation page** after submit (SMTP mode only), with a unique reference
  number, a prominent "wait for staff confirmation" notice, and the MoMu
  library house rules image with a link to the library page.
- **Navigation badge** that shows the current item count next to a "My
  Requests" navigation link on every public site page.
- **Fully customizable visitor-facing texts** — page titles, intro paragraphs,
  step headings, button labels, form labels and placeholders, confirmation page
  copy — all editable from the admin module configuration.

## Installation

See general end user documentation for [Installing a module].

This module has no module dependencies. In SMTP mode, a working SMTP
transport must be configured in `config/local.config.php`; without it, PHP
cannot send emails. In mailto mode no SMTP configuration is needed because
the visitor's own email client handles delivery. See [the Omeka S
configuration reference] for details.

### From source

Download the latest release `MyRequests.zip` from the releases page, or copy
the source folder into your Omeka S `modules/` directory. The folder name on
disk **must** be exactly `MyRequests` (no version suffix or spaces — Omeka S
derives the PHP namespace from the folder name).

On Linux servers, ensure the module folder and all its contents are readable
by the web server user (typically `www-data` or `apache`):

```bash
sudo chown -R www-data:www-data /path/to/omeka-s/modules/MyRequests
sudo find /path/to/omeka-s/modules/MyRequests -type d -exec chmod 755 {} \;
sudo find /path/to/omeka-s/modules/MyRequests -type f -exec chmod 644 {} \;
```

Then in the Omeka S admin: go to *Modules*, find "My Requests" in the list, and
click *Install*. After installing, click *Configure* to set the library email
address, choose a submission method, and adjust other options.

### Required Omeka S version

Omeka S **4.0** or higher. The module relies on the Resource Page Block
Layouts API introduced in Omeka S 4.0.

## Usage

After installing and configuring the module, two manual steps are needed for a
fully working visitor experience:

### 1. Place the "Add to my requests" button on item pages

The button is registered as a Resource Page Block. To make it appear on item
show pages:

1. Go to *Sites → your site → Theme*.
2. Click *Configure resource pages*.
3. On the *Item page* tab, select the region where you want the button
   (Main, Left sidebar, or Right sidebar).
4. In the right-hand panel, find **"My Requests button"** under
   *Add a block to selected region* and click the `+` icon.
5. Drag the block to the desired position within the region.
6. *Save*.

If you don't perform this step, the button will not appear on item pages.
The browse-page thumbnail button is independent and is controlled by the
*[Browse] Show "+ Request" button on browse-page thumbnails* setting.

### 2. Add a "My Requests" link to your site navigation

The `/my-requests` page is reachable but won't be visible in the navigation
unless you add it as a custom link:

1. Go to *Sites → your site → Navigation*.
2. From the right-hand "Add a link" panel, choose *Custom URL*.
3. Set the label (e.g. `My Requests`).
4. Set the URL — **important**: use the full absolute path including your
   site slug, with a leading slash:

   ```
   /s/your-site-slug/my-requests
   ```

   For example, if your site slug is `studycollection`, enter
   `/s/studycollection/my-requests`. If your server doesn't have URL rewriting
   enabled (so all your URLs include `/index.php/`), use
   `/index.php/s/studycollection/my-requests` instead.

5. *Save*.

> **Note about the navigation badge:** the count badge that appears next to
> the navigation link only shows up when the URL is entered with a leading
> slash, as shown above. If you enter just `my-requests` without the slash
> and site slug, the link will still work, but the badge JavaScript will not
> recognize it. Always use the full absolute path.

### What visitors see

- On any item show page where the block has been placed: a red "+ Add to my
  requests" button. After adding, the button changes to a green "✓ Already
  added to my requests" indicator. When the selection is full, the button is
  replaced by a yellow "You've reached the maximum of N objects" warning with
  a link to the request page.
- On the items browse page (if browse-button is enabled): a small "+ Request"
  button on each thumbnail. Items already in the selection have no button.
  When the selection is full, remaining thumbnails show a greyed-out "Max
  reached" button; clicking it shows a brief tooltip.
- In the navigation: a "My Requests" link with a small red badge showing the
  current item count (only visible when the count is at least 1).
- On `/my-requests`: their selection, a 5-field form (name, email, affiliation,
  preferred time, purpose), an optional checkbox, and submit / clipboard
  buttons.
- After submit (SMTP mode): a confirmation page with the reference number and
  a wait notice. The selection is cleared automatically.
- After submit (mailto mode): the visitor's email client opens with the
  pre-filled message. The visitor sends it themselves. The selection stays
  intact in the browser until the visitor manually clears it or starts a new
  selection.

## Configuration

The admin configuration screen (*Modules → My Requests → Configure*) groups
settings by prefix in the field labels:

### `[Submission]` — submission method

| Setting | Default | Purpose |
|---|---|---|
| Submission method | `smtp` | `smtp` sends the email server-side and shows a confirmation page. `mailto` opens the visitor's own email client with a pre-filled message. |

### `[Email]` — server-side email behaviour (SMTP mode)

| Setting | Default | Purpose |
|---|---|---|
| Library email address | (empty) | Where requests are sent. Used in both modes. Falls back to the site administrator email if blank. |
| Maximum items per request | `5` | Hard limit enforced when adding items. |
| Send confirmation email to the visitor | `on` | SMTP mode only. Sends a copy of the request to the visitor's email after submit. |
| Heron staff link — base URL | `https://heron.libis.be/momu/admin/item?id[]=` | Generates a clickable link in the email that pre-loads the requested items in the Heron staff catalog. The base URL is appended with the Omeka item ID for each requested item (the numeric ID at the end of an item's URL — for `/item/123`, the value `123` is used). Leave blank to disable the Heron link. |

### `[Appearance]`

| Setting | Default | Purpose |
|---|---|---|
| Show step headings and field labels in FULL CAPS | `off` | When enabled, step headings (e.g. "1. Selected objects") and form field labels are displayed in uppercase with letter-spacing. When disabled, normal casing is used. |

### `[Browse]`, `[Page]`, `[Step headings]`, `[Time]`, `[Extra checkbox]`, `[Buttons]`, `[Form]`, `[Confirmation page]`

All visitor-facing strings — including page titles, intro paragraphs, button
labels, form labels, placeholder text, and confirmation page copy — are
editable. Every text-related field has a `[group]` prefix in its label so
related fields can be found quickly.

A few fields support placeholders that are replaced at render time:

- `[Page] Max-items notice` accepts `{max}` (replaced with the configured
  maximum).
- `[Confirmation page] Thank-you message` accepts `{name}`, `{count}`, and
  `{email}` (SMTP mode only).

Several fields accept HTML for inline emphasis (bold, line breaks, etc.).
These are flagged in the field's info text on the configuration screen.

The step-3 explanation has two separate settings — one for SMTP mode and one
for mailto mode — because the visitor's experience differs significantly
between the two. By default, the SMTP version explains the structured email
format; the mailto version explains that the visitor's own email program will
open and that the request is only delivered when they click send themselves.

### What is not configurable

- The structure of the email body sent to the library. The whole point of the
  uniform format is that staff receive identical layouts every time —
  customising it per-site or per-request would defeat that purpose.

## Submission method comparison

This is the key choice in the module configuration. Each method has trade-offs:

| | SMTP | Mailto |
|---|---|---|
| Sends email automatically | Yes, server-side | No, visitor sends from own client |
| Shows confirmation page | Yes | No (visitor stays on My Requests page) |
| Sends visitor a copy | Yes (optional) | Visitor's own client handles this |
| Works without SMTP config | No | Yes |
| Selection cleared after submit | Yes | No (visitor's responsibility) |
| Visitor can edit before sending | No | Yes (in their own client) |
| Reference number generated | Yes (server-side) | Yes (preview, in JS) |
| Reply-To set to visitor | Yes | N/A (sender is visitor's own address) |
| Email format guaranteed uniform | Yes | Mostly — visitor can edit before sending |
| Works on all devices | Yes | Most modern browsers and mobile devices; some desktop visitors without a configured mail client may need to use the clipboard-copy button instead |

**Choosing SMTP** is the safest default for sites with a working mail
transport: visitors get a clear confirmation, the email format is guaranteed
to be identical for every request, and there's a server-side audit trail.

**Choosing mailto** makes sense when stakeholders specifically want the
request to come from the visitor's own email address (so library staff can
reply within their existing email thread), or when the server has no working
SMTP transport. Mailto is also useful as a fallback if SMTP starts misbehaving:
flip the switch in the admin and the module keeps working without code changes.

## How it works

### Selection storage

The visitor's selection is stored in a PHP session (`Laminas\Session\Container`)
keyed by item ID. No database tables are created or required. This means:

- The selection is per-browser and per-session.
- It is lost when the visitor clears cookies or after the PHP session expires.
- Visitors do **not** need to log in or create an account.
- In SMTP mode, the selection is cleared automatically after a successful
  submit. In mailto mode, the selection is **not** cleared — the visitor is
  responsible for clearing it (via the "Clear entire request" link) or
  starting fresh.

### Email flow (SMTP mode)

When the visitor submits the form:

1. The controller validates the form and, if valid, builds a uniform
   plain-text body containing the requester block, preferred time, purpose
   of consultation, optional follow-up checkbox state, and a numbered list of
   items.
2. It sends the email to the library address via Omeka's `Omeka\Mailer`
   service. The `Reply-To` header is set to the visitor's email so staff can
   reply directly.
3. If the confirmation option is enabled, it sends a second email to the
   visitor with a thank-you note, the reference number, the wait-for-confirmation
   reminder, and a copy of the original request.
4. The selection is cleared and the visitor is redirected to a confirmation
   page (Post-Redirect-Get pattern, so a browser refresh doesn't resubmit).

### Email flow (mailto mode)

When the visitor clicks the submit button:

1. JavaScript intercepts the form submission and runs the browser's built-in
   form validation.
2. It builds the same uniform email body client-side, using the form values
   and a server-rendered list of items.
3. It opens a `mailto:` URL with the library email as recipient, a structured
   subject line, and the full body pre-filled.
4. The visitor's email client opens. They review and send the email
   themselves.
5. The visitor remains on the My Requests page with their selection intact.

A safeguard exists for very large requests: if the constructed `mailto:` URL
exceeds about 1900 characters, the browser shows a warning suggesting the
visitor use the "Copy to clipboard" button instead, since some email clients
truncate or reject very long mailto links.

### Block layout

The "Add to my requests" button is registered as a block layout under the key
`myRequestsButton` in the `resource_page_block_layouts` configuration. The
block class lives in `src/Site/BlockLayout/MyRequestsButton.php` and renders
the existing `add-button.phtml` partial, so the same template is used whether
the button is placed via the block UI or referenced elsewhere.

The block declares `items` as its only compatible resource type; it will not
appear as an option for media or item-set page configuration.

### Anonymous visitor access

By default, Omeka S blocks all controller actions for anonymous visitors. The
module's `onBootstrap()` method explicitly grants public access to the
`index`, `add`, `remove`, `clear`, and `confirmation` actions of the
`MyRequests\Controller\Index` controller. This is required for the public
flow to work without forcing visitors to log in.

## Customisation

### Theme styles

The module ships with inline styles in its templates so it works out of the
box without any theme integration. To restyle:

- The "Add to my requests" button on item pages: edit
  `view/my-requests/index/add-button.phtml`, or override the partial in your
  theme at the same relative path.
- The `/my-requests` page itself: edit the inline `<style>` block at the
  bottom of `view/my-requests/index/index.phtml`.
- The browse-page button and the navigation badge: edit
  `asset/js/browse-inject.js` and `asset/js/nav-badge.js`. The styles are
  injected from inside the JavaScript to keep the assets self-contained.

### Translation

All visitor-facing strings are settings, so the simplest "translation" is to
edit the strings in *Modules → My Requests → Configure*. For multilingual
sites that need full i18n via `.po/.mo` files, the visitor-facing strings
emitted by templates outside the configuration system can be wrapped with
`$this->translate()` and a translation file added under `language/`.

## Troubleshooting

### "Class not found" errors after upload

If you see errors like `Class "MyRequests\Form\ConfigForm" not found` or
"Failed opening" warnings pointing at module files, this is almost always a
file-permissions or case-sensitivity issue on the Linux server, not a code
problem. Run the chmod/chown commands shown in the [Installation](#installation)
section to fix the permissions, and verify that all folder and file names
match the expected case (Linux is case-sensitive, macOS is not — files
uploaded from a Mac sometimes arrive with mismatched case).

### "Permission denied for the current user to access the add action"

This means Omeka's ACL is blocking anonymous visitors from the controller
actions. The module handles this automatically in its `onBootstrap()` method,
so this error usually means an older version of `Module.php` is still on the
server or PHP's OPcache is holding the old bytecode. Restart the web server
or clear OPcache to load the latest `Module.php`.

### Navigation badge doesn't appear

Open the browser console on a public site page. If you see:

- `[MyRequests] nav badge: no "My Requests" link found in the page` — the
  navigation link's URL doesn't match the expected pattern. Make sure the
  Custom URL navigation entry uses the full path with a leading slash, such
  as `/s/your-site-slug/my-requests`, not just `my-requests`.

If no `[MyRequests]` lines appear at all, `nav-badge.js` is not being
loaded — verify that the file exists at
`modules/MyRequests/asset/js/nav-badge.js` and is readable by the web server.

### Mailto button doesn't open an email client

Some desktop browsers don't have a default email client configured. In that
case clicking the submit button does nothing visible. The visitor can use the
"Copy to clipboard" button as a fallback and paste the message into their
preferred webmail. Consider keeping the clipboard button visible even in
mailto mode for this reason (it's enabled by default).

### Emails are not being sent (SMTP mode)

The module relies on Omeka's mailer, which in turn relies on a working SMTP
transport configured in `config/local.config.php`. On local development
environments (e.g. MAMP) this typically requires a local SMTP catcher like
Mailhog, or pointing Omeka at a real SMTP service. On production servers
this should already be configured for password-reset emails to work — if
those work, MyRequests emails will also work. As a workaround, switch the
submission method to mailto until SMTP is fixed.

## Limitations

- **No multi-session selection.** Selections are bound to the PHP session.
  A visitor on a different device or with cleared cookies starts fresh.
- **No admin inbox.** Staff receive requests by email and process them outside
  Omeka. There is no in-Omeka dashboard with request statuses.
- **No availability check.** The module doesn't know whether an object is
  already booked for another consultation. Staff still need to cross-check
  manually before confirming.
- **Mailto trade-offs.** In mailto mode, the visitor can edit the message
  before sending, the email format is no longer strictly uniform, and there
  is no server-side record of the submission. The visitor is also responsible
  for clearing their selection after submitting.
- **Browse-page thumbnail button is theme-sensitive.** The injection script
  walks the DOM to find item links and their thumbnail containers. It is
  designed to work with the default Omeka S themes and Freedom; heavily
  customised themes may require small selector tweaks.

## Development notes

- **No database tables.** Install and uninstall are non-destructive aside from
  removing the module's settings rows.
- **No JS framework.** The frontend code is a few hundred lines of plain
  JavaScript using `fetch`, `document.querySelector`, and standard DOM APIs.
- **Configuration storage.** All texts and toggles live in
  `Omeka\Settings` (the global settings table) and are seeded via the
  `install()` and `upgrade()` hooks in `Module.php`.
- **Resource Page Block API.** The block class implements
  `Omeka\Site\ResourcePageBlockLayout\ResourcePageBlockLayoutInterface`,
  introduced in Omeka S 4.0.

## Copyright

This module was developed for [MoMu — Antwerp Fashion Museum] in the context
of the Studiecollectie project, and is shared as a starting point for other
collection institutions with similar consultation workflows.

## License

This module is published under the [GNU GPLv3] license, the same license as
Omeka S itself.

This module is provided "as is" without any warranty. The author or authors
will not be liable for any damages arising from its use, except to the extent
required by law.

[My Requests]: https://omeka.org/s/modules/MyRequests
[Omeka S]: https://omeka.org/s
[Installing a module]: https://omeka.org/s/docs/user-manual/modules/#installing-modules
[the Omeka S configuration reference]: https://omeka.org/s/docs/developer/configuration/config_reference/
[MoMu — Antwerp Fashion Museum]: https://www.momu.be
[GNU GPLv3]: https://www.gnu.org/licenses/gpl-3.0.html
