# ELTE Cybersecurity Lab website: developer documentation

The public website of the ELTE Cybersecurity Lab (Faculty of Informatics, Department of Computer Algebra), published at <https://cyberseclab.elte.hu>, in English and Hungarian.

The site is plain PHP 8 with no framework, no database, no Composer, no npm and no build step. Content lives in JSON files, styles in plain CSS and behaviour in small plain JavaScript files. To change something you edit a file and upload it.

## Contents

1. [Quick start](#1-quick-start)
2. [How a page is built](#2-how-a-page-is-built)
3. [Folder structure](#3-folder-structure)
4. [Settings](#4-settings)
5. [Changing content (JSON files)](#5-changing-content-json-files)
6. [Changing text on a page](#6-changing-text-on-a-page)
7. [Adding, hiding or removing a page](#7-adding-hiding-or-removing-a-page)
8. [Changing the navigation and footer](#8-changing-the-navigation-and-footer)
9. [Changing the layout and styling](#9-changing-the-layout-and-styling)
10. [JavaScript](#10-javascript)
11. [English and Hungarian](#11-english-and-hungarian)
12. [Privacy features: cookies, video, access log](#12-privacy-features-cookies-video-access-log)
13. [Security](#13-security)
14. [Testing](#14-testing)
15. [Deployment](#15-deployment)
16. [Troubleshooting](#16-troubleshooting)
17. [Moving to a database later](#17-moving-to-a-database-later)

---

## 1. Quick start

You need PHP 8.0 or newer on the command line (`php -v`). Nothing else has to be installed.

```bash
# Run the site locally, from the project folder
php -S 127.0.0.1:8000
# then open http://127.0.0.1:8000/

# Check everything (pages, links, languages, warnings, ...) in one command
php bin/test-site.php
```

The usual workflow:

1. Make the change.
2. Look at it in the browser with `php -S`.
3. Run `php bin/test-site.php` until every check passes.
4. If you added news or a page, run `php bin/build-sitemap.php`.
5. Upload the changed files (see [Deployment](#15-deployment)).

---

## 2. How a page is built

There is no router and no URL rewriting; the server does not support it. **Every address is a real `.php` file.** A request for `news.php` goes through these files:

```
news.php                    entry file: 4 lines, loads the two files below
 ├─ includes/bootstrap.php  settings, access log, helper functions, content functions
 └─ pages/news.php          the page itself
     ├─ includes/header.php      <head>, security headers, cookie bar, navigation
     ├─ includes/page-intro.php  breadcrumb, <h1> and intro text (all pages except home)
     ├─ ... the page's own HTML ...
     └─ includes/footer.php      footer, floating news button, site-wide scripts
```

An entry file in the root looks like this:

```php
<?php
if (!defined('SITE')) define('SITE', true);
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/pages/news.php';
```

The Hungarian version `hu/news.php` only switches the language and loads the same entry file, so both languages share one page file:

```php
<?php
// Hungarian version of news.php: sets the language, then loads the shared page.
define('SITE_LOCALE', 'hu');
require __DIR__ . '/../news.php';
```

Everything in `includes/`, `pages/`, `bin/` and `logs/` is internal. If someone opens one of these files directly in a browser, it answers an empty 404 and the attempt is logged (see [Security](#13-security)).

---

## 3. Folder structure

```
├── index.php, news.php, ...   Entry files, one per page (the addresses visitors open)
├── hu/                        Hungarian entry files, same names
├── pages/                     Content and markup of each page (home.php is the homepage)
├── includes/                  Shared code
│   ├── bootstrap.php          Settings and start-up; loaded first by every page
│   ├── i18n.php               Language and URL helpers: t(), e(), page_url(), ...
│   ├── content-data.php       Reads data/*.json; the only code that touches storage
│   ├── header.php             <head>, security headers, navigation
│   ├── page-intro.php         Breadcrumb, heading and intro of every page except home
│   ├── footer.php             Footer, news widget, site-wide scripts
│   ├── cookie-banner.php      Cookie consent bar
│   ├── under-production.php   "Under production" banner (delete the file to remove it)
│   ├── icons.php              Icons of the research areas
│   ├── access-log.php         Access log
│   ├── deny.php               Answers 404 to direct requests for internal files
│   └── folder-guard.php       What a folder address such as /assets/ shows
├── data/                      Content as JSON: news, publications, projects, team, ...
├── assets/
│   ├── css/                   Stylesheets (see section 9)
│   ├── js/                    Scripts (see section 10)
│   ├── images/
│   │   ├── gallery/           Gallery photos, full size; thumbs/ holds the small versions
│   │   ├── logos/             Logos (SVG)
│   │   └── team/              Team photos
│   └── icon-favicons/         Favicons and the web app manifest
├── bin/                       Command-line tools: tests, sitemap, log reader
├── logs/                      Access log files, created automatically
├── .htaccess                  Optional Apache settings (see section 13)
├── robots.txt
└── sitemap.xml                Generated by bin/build-sitemap.php
```

Every folder contains an `index.php`. It stops the web server from listing the folder's files (see [Security](#13-security)), so **give every new folder one too**.

---

## 4. Settings

All settings are constants at the top of `includes/bootstrap.php`:

| Setting                   | Meaning                                                                                                                                                |
| ------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `SITE_ORIGIN`             | Public address (`https://cyberseclab.elte.hu`). Used for canonical and hreflang links, social previews and the sitemap.                                |
| `SITE_MINI_APPS_ENABLED`  | `false` hides the Mini Apps (`tools.php`, `security-gauntlet.php` and `cipher.php` answer "Page not found", and the menu link and sitemap entries go). |
| `SITE_HUNGARIAN_ENABLED`  | Shows the English/Magyar switch and the hreflang links.                                                                                                |
| `SITE_LAB_MANAGER_EMAIL`  | The lab manager's address as shown on the site, written with `[at]`. Never turn it into a `mailto:` link, so address-harvesting bots can't collect it. |
| `SITE_ACCESS_LOG_ENABLED` | Switches the access log on or off.                                                                                                                     |
| `SITE_LOG_DIR`            | Folder for the access log (default `logs/`). The web server must be able to write to it.                                                               |
| `SITE_LOG_RETENTION_DAYS` | Days the log is kept (30). The privacy notice shows this number, so changing it updates the notice.                                                    |
| `SITE_TRUSTED_PROXIES`    | IP addresses of reverse proxies in front of the site, if ELTE IT uses any.                                                                             |

Current configuration review: `SITE_HUNGARIAN_ENABLED` and `SITE_MINI_APPS_ENABLED` are both `true`, so the Hungarian switch and Mini Apps are currently visible. `SITE_ACCESS_LOG_ENABLED` is `true` with a 30-day retention setting. The privacy notice describes the logged fields and retention, including longer incident-related retention. The constants confirm the current behavior, but the site owner must confirm whether these features should remain enabled.

---

## 5. Changing content (JSON files)

Most changes need no PHP at all. News, publications, projects, research areas, the team, codebases, gallery photos, the Security Gauntlet questions and semester dates are all in `data/`.

**Rules for every data file:**

- Each record has an `id`: lowercase letters, digits and hyphens, unique within the file. Other records and URLs refer to it, so don't change an existing `id`.
- Text that appears on the site is written in both languages: `{"en": "...", "hu": "..."}`. The content check requires both values for published content.
- Dates are `YYYY-MM` or `YYYY-MM-DD`.
- Web addresses start with `https://`.
- **After every change, run `php bin/check-content.php`.** It reports mistakes with the file and the record, such as a missing translation, an unknown category, a photo that doesn't exist or a broken reference. A syntax error in a JSON file empties that section of the site, so this check matters.

### News: `data/news.json`

```json
{
  "id": "veripriv-paper",
  "status": "published",
  "date": "2026-10",
  "category": "publication",
  "title": {
    "en": "Paper published in Cluster Computing",
    "hu": "Megjelent cikkünk a Cluster Computing folyóiratban"
  },
  "summary": { "en": "One or two sentences shown in lists.", "hu": "..." },
  "body": {
    "en": ["First paragraph of the news page.", "Second paragraph."],
    "hu": ["Első bekezdés.", "Második bekezdés."]
  },
  "location": { "en": "Berlin, Germany", "hu": "Berlin, Németország" },
  "image": {
    "src": "gallery/thumbs/team.jpg",
    "alt": { "en": "What the photo shows", "hu": "..." },
    "caption": { "en": "Caption under the photo", "hu": "..." }
  },
  "related": {
    "publication": "veripriv-cluster-computing-2026",
    "project": "b5g-network-security"
  }
}
```

| Field               | Notes                                                                                                                                                                                        |
| ------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `status`            | `published` shows the item. `hidden` or `draft` removes it from every list, and its page answers "Page not found".                                                                           |
| `category`          | `conference`, `publication`, `people`, `community` or `tool`. The labels are in `news_categories()` in `includes/content-data.php`; add a new category there.                                |
| `body`              | Optional. Paragraphs shown on the item's own page, below the summary.                                                                                                                        |
| `location`, `image` | Optional. `image.src` is relative to `assets/images/`.                                                                                                                                       |
| `related`           | Optional. Ids from `publications.json` and `projects.json`; news detail pages link the publication source, project, and the project's research area. Add these IDs to research-related news so readers can verify and follow up. |

Each item has its own page at `news-item.php?id=<id>`. The homepage, the floating news button and the News page all pick up new items automatically. The News page search, year selector, and category buttons combine; without JavaScript all items remain visible. The homepage highlight cards show the newest `publication` item, the newest `conference` item and the newest item linked to a project. Publication entries also link back to related news and projects where those JSON relationships exist.

### Publications: `data/publications.json`

```json
{
  "id": "veripriv-cluster-computing-2026",
  "year": 2026,
  "type": "journal",
  "venue": "Cluster Computing",
  "title": "VeriPriv: a privacy preserving attribute verification protocol for decentralized authentication",
  "authors": "Mohammed Alshawki, Yuping Yan, Fatemeh Stodt, Christoph Reich, Peter Ligeti",
  "url": "https://doi.org/10.1007/s10586-026-06646-0"
}
```

- `type` is `journal` or `conference`, and `year` is a number.
- Optional `projects` is a list of IDs from `projects.json`; use it only where the project relationship is documented. The publication explorer uses it for topic and project filters.
- Publications are grouped by year, newest first. Within a year, the order of the file is kept, so put a new paper at the top of its year.
- Use the DOI address as `url` when there is one, and write the author names as the paper prints them.

### Research areas: `data/research.json`

Fields:

- `id`
- `icon`: one of `ai`, `cloud`, `blockchain`, `crypto`, `math`, `network`. The icons themselves are in `includes/icons.php`; add new ones there.
- `label`, `title`
- `short`: one line, used on the homepage
- `description`
- `direction`: `title` and `summary`

### Projects: `data/projects.json`

Fields:

- `id`: used by the project showcase at `explore-item.php?type=project&id=<id>` and as an anchor on `projects.php`
- `researchDirection`: `id` and `title`
- `label`, `title`, `description`
- `audience`: who the project is for
- `aim`
- `directions`: a list of `{en, hu}` bullet points

Project showcase pages assemble the research problem, approach, aim, linked researchers, publications, codebases, and news from these existing fields and their JSON relationships. Add people or outputs only when the project relationship is established.

### Connected content: team and codebases

- A team record can include `researchAreas`, a list of IDs from `research.json`, to connect a researcher to their stated areas of work.
- A codebase can include `projects`, a list of IDs from `projects.json`, to connect a repository to the project it supports.
- The Research Explorer presents these links together. Records without a verified relationship stay in the unconnected list until the relationship is confirmed.

Projects appear in file order.

### Team: `data/team.json` and `data/students.json`

```json
{
  "id": "peter-ligeti",
  "group": "researchers",
  "name": { "en": "Dr. Péter Ligeti", "hu": "Dr. Ligeti Péter" },
  "photo": "team/ligeti.jpg",
  "initials": "",
  "url": "https://...",
  "role": { "en": "Associate Professor", "hu": "Egyetemi docens" },
  "text": { "en": "One sentence about their research.", "hu": "..." }
}
```

- `group` is `researchers` or `developers`, and members appear in file order.
- Hungarian names are written family name first in `name.hu`.
- Without a photo, leave `photo` empty and fill in `initials`.
- `url` is optional and links the name to a personal page.
- Photos go in `assets/images/team/`: square JPG, 256 × 256 px.
- `students.json` is a plain list of names for the "Student Alumni" carousel on the Team page.

### Codebases: `data/codebases.json`

Fields: `id`, `repository` (GitHub address), `label`, `title` and `description`.

### Gallery: `data/gallery.json`

```json
{
  "id": "outside",
  "file": "outside.jpg",
  "layout": "wide",
  "caption": {
    "en": "ELTE campus exterior",
    "hu": "Az ELTE kampusza kívülről"
  },
  "category": { "en": "Campus", "hu": "Kampusz" }
}
```

- Every photo exists twice with the same name:
  - `assets/images/gallery/` holds the full size, at most 1600 px on the long side.
  - `assets/images/gallery/thumbs/` holds the grid version, at most 800 px.
- Save both as JPG at about 75–80 % quality.
- Also save the thumbnail as AVIF with the same name (`team.jpg` → `thumbs/team.avif`), for example in [Squoosh](https://squoosh.app): same size, AVIF, quality about 55. It is about half the size of the JPG, and browsers that support AVIF load it instead. Without it the page still works, but `bin/check-content.php` warns.
- `layout` is `standard`, `wide` or `tall` and sets how many grid cells the photo takes.
- Width and height are read from the file automatically.

### Security Gauntlet: `data/gauntlet.json`

Each record is one round of the quiz, shown in file order.

```json
{
  "id": "phishing-link",
  "topic": { "en": "Phishing", "hu": "Adathalászat" },
  "scenario": { "en": "An email from ...", "hu": "..." },
  "question": { "en": "What do you do?", "hu": "Mit teszel?" },
  "options": [
    { "en": "Sign in quickly ...", "hu": "..." },
    { "en": "Ignore the link ...", "hu": "...", "correct": true }
  ],
  "explanation": { "en": "Report it and ...", "hu": "..." }
}
```

- Give each round at least two options. Mark exactly one of them with `"correct": true`.
- The explanation is shown after any answer, so it should say why the right answer is right and why the tempting wrong ones are wrong.
- The page counts the rounds by itself. Adding or removing a round needs no code change.

### Semester dates: `data/semester.json`

These dates appear on the Registration page. While `dates` is empty, the page says the dates will be announced.

```json
{
  "name": { "en": "Spring 2027", "hu": "2027 tavaszi félév" },
  "dates": [
    {
      "date": "2027-02-10",
      "label": { "en": "Applications open", "hu": "Megnyílik a jelentkezés" }
    },
    {
      "date": "2027-02-24",
      "label": { "en": "Project kick-off", "hu": "Projektindító" }
    }
  ]
}
```

The dates are sorted automatically. The steps of the semester flow and the FAQ are text in `pages/registration.php` (see section 6).

---

## 6. Changing text on a page

Text that isn't in `data/` is written in the page's file in `pages/`, always in both languages:

```php
<p><?= t('English text', 'Magyar szöveg') ?></p>
```

| Helper                                    | Use it for                                                                                                                             |
| ----------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| `t('English', 'Magyar')`                  | Plain text in the visitor's language, escaped for HTML. Use it for almost everything.                                                  |
| `site_text('English', 'Magyar')`          | The same, **not** escaped. Only for HTML you wrote yourself, for example text containing a link; escape anything inside it with `e()`. |
| `e($value)`                               | Escapes a value, such as data from a JSON file, before output.                                                                         |
| `tr($field)`                              | Picks the right language from a data field `{"en", "hu"}`. Not escaped, so write `e(tr($item['title']))`.                              |
| `page_url('news.php')`                    | Link to a page in the current language (becomes `hu/news.php` on Hungarian pages).                                                     |
| `locale_url('hu', 'news.php')`            | Link to a page in a specific language.                                                                                                 |
| `asset_url('assets/images/x.jpg')`        | Link to a file.                                                                                                                        |
| `versioned_asset_url('assets/css/x.css')` | Link to a CSS or JS file with `?v=<last change>`, so browsers fetch the new version after an upload.                                   |
| `public_url('en', 'news.php')`            | The page's address on `cyberseclab.elte.hu`, wherever the copy runs.                                                                   |
| `format_month('2026-10')`                 | "October 2026" or "2026. október".                                                                                                     |

Always build links with these helpers, never with a leading `/`. The test copy runs in a subfolder, where `/news.php` would point outside the site.

Where to find common text:

| Text                               | File                                                                                                                         |
| ---------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- |
| Page title, heading and intro      | The variables at the top of `pages/<page>.php` (see section 7)                                                               |
| Description for search engines     | `$pageDescriptions` in `includes/header.php`                                                                                 |
| Menu                               | `includes/header.php`                                                                                                        |
| Footer and the floating news panel | `includes/footer.php`                                                                                                        |
| Cookie bar                         | `includes/cookie-banner.php`                                                                                                 |
| Homepage (hero, sections, buttons) | `pages/home.php`                                                                                                             |
| Registration steps and FAQ         | `pages/registration.php`                                                                                                     |
| Privacy notice and cookie policy   | `pages/privacy.php` and `pages/cookies.php` (check with the faculty's data protection officer before changing their meaning) |

---

## 7. Adding, hiding or removing a page

### Add a page

**1. Create `pages/example.php`** with this template:

```php
<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Example', 'Példa');          // browser tab and breadcrumb
$activePage = 'example';                              // highlights the menu item
$pageHeading = site_text('Example page', 'Példaoldal'); // the <h1>
$pageIntro = site_text('One or two sentences below the heading.', 'Egy-két mondat a cím alatt.');
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <section class="content-section" aria-labelledby="example-title">
      <h2 class="content-heading" id="example-title"><?= t('A section', 'Egy szakasz') ?></h2>
      <div class="content-grid">
        <article class="content-card">
          <span class="card-label"><?= t('Label', 'Címke') ?></span>
          <h3><?= t('Card title', 'Kártya címe') ?></h3>
          <p><?= t('Card text.', 'Kártya szövege.') ?></p>
        </article>
      </div>
    </section>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
```

Optional variables before `header.php`:

- `$metaDescription`: overrides the search-engine description.
- `$noIndex = true`: for error pages.

Optional variables before `page-intro.php`:

- `$pageBreadcrumb = [[label, url], ...]`: extra breadcrumb levels.
- `$breadcrumbCurrent`: the current page's breadcrumb label.
- `$pageIntroMeta`: HTML shown above the heading.

**2. Create the entry file `example.php`** in the root:

```php
<?php
if (!defined('SITE')) define('SITE', true);
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/pages/example.php';
```

**3. Create `hu/example.php`** for the Hungarian version:

```php
<?php
// Hungarian version of example.php: sets the language, then loads the shared page.
define('SITE_LOCALE', 'hu');
require __DIR__ . '/../example.php';
```

**4. Register the page in `includes/header.php`:**

- Add it to `$pageDescriptions` (English and Hungarian description) and `$pageRoutes` (`'example' => 'example.php'`), both keyed by `$activePage`.
- To show it in the menu, add it to one of the menu lists (see section 8).

**5. Add it to the `$pages` list in `bin/build-sitemap.php`**, then run `php bin/build-sitemap.php`.

**6. Run `php bin/test-site.php`.**

### Hide a page for a while

Copy what `tools.php` does: the entry file shows the "Page not found" page while a setting is off.

```php
require_once __DIR__ . '/pages/' . (SITE_MINI_APPS_ENABLED ? 'tools.php' : 'not-found.php');
```

Also remove it from the menu and the sitemap while it is hidden.

### Remove a page

1. Delete the three files: the root entry file, `hu/<page>.php` and `pages/<page>.php`.
2. Remove the page from `includes/header.php` (all three places: `$pageDescriptions`, `$pageRoutes` and the menu list).
3. Remove its footer link, if it has one.
4. Remove it from `bin/build-sitemap.php`, then rebuild the sitemap.

`php bin/test-site.php` reports any link that still points to the page.

---

## 8. Changing the navigation and footer

The menu is built from four lists in `includes/header.php`:

```php
$navPrimary   = ['home' => ['Home', 'Kezdőlap', 'index.php'], 'news' => [...]];  // first, as plain links
$navResearch  = [...];   // "Research" dropdown
$navExplore   = [...];   // "Explore" dropdown
$navSecondary = ['team' => ['Our Team', 'Csapatunk', 'team.php']];               // after the dropdowns
```

- Each entry is `'<activePage key>' => ['English', 'Magyar', 'file.php']`.
- Move an entry between lists to move it in the menu.
- The menu item whose key matches the page's `$activePage` is marked as the current page.
- A dropdown is highlighted when the current page is inside it.
- Contact is deliberately not in the menu; it is linked from the footer and the homepage.
- On screens 760 px wide or narrower, the menu collapses behind the "Menu" button (`assets/js/site-nav.js`, styles in `assets/css/site-nav.css`).

The footer columns and links are in `includes/footer.php`. The floating "Latest news" button at the bottom right shows the 4 newest news items automatically.

### "Under development" line

`includes/header.php` contains an "under development" line for the top of every page. It is commented out in two places: lines 138–141 and lines 184–187. To show the line on the site, uncomment both places. To hide it again, comment them out again.

---

## 9. Changing the layout and styling

### Where the styles are

| File                    | Loaded on                                    | Contains                                                                                                                       |
| ----------------------- | -------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------ |
| `base.css`              | every page                                   | Design tokens (colours, font, widths), reset, buttons, skip link                                                               |
| `header.css`            | every page                                   | ELTE masthead and logo                                                                                                         |
| `site-nav.css`          | every page                                   | Menu, dropdowns, mobile menu, language switch                                                                                  |
| `hero.css`, `index.css` | homepage only                                | Homepage hero and sections (video, news, research overview, ...)                                                               |
| `pages.css`             | every page                                   | Everything on the content pages: page intro, cards, cookie bar, news, registration, publications, gallery, team, partners, ... |
| `footer.css`            | every page                                   | Footer                                                                                                                         |
| `news-widget.css`       | every page                                   | Floating "Latest news" button and panel                                                                                        |
| `responsive.css`        | every page                                   | Phone and tablet adjustments for the shared and homepage layouts                                                               |
| `print.css`             | when printing                                | Compact print layout: hides the cookie bar, language switch and slider buttons; shows every student and FAQ answer             |
| `under_production.css`  | while `includes/under-production.php` exists | The status banner                                                                                                              |

The load order is set in `$stylesheetFiles` in `includes/header.php`; later files win. To add a stylesheet, put it in `assets/css/` and add its name to that list.

`pages.css` is long. Its sections start with comments such as `/* ---------- news timeline ---------- */`, so search for the section name.

### Colours, font and spacing

Change them in one place: the `:root` block at the top of `base.css`.

```css
--brand: #009fa3;
--brand-dark: #00686c;
--brand-deep: #00575b;
--brand-soft: #e6f5f5;
--ink: #18363a;
--gray: #53676a;
--faint: #6d8082;
--line: #d6e6e6;
--paper: #f4f8f8;
--footer-bg: #001d3d;
--maxw: 1140px;
--radius: 14px;
```

- Use these variables in new CSS, such as `color: var(--brand-dark)`, instead of new colour codes. That keeps the site consistent and lets a colour change happen in one place.
- Light grey text (`--faint`, `--gray`) is close to the minimum contrast for accessibility, so don't make it lighter.
- The browser theme colour (`<meta name="theme-color">` in `header.php`) and `assets/icon-favicons/site.webmanifest` have their own copies of the brand colour; change them too.

### Building blocks

Reuse these classes before writing new CSS:

| Class                                    | What it is                                                    |
| ---------------------------------------- | ------------------------------------------------------------- |
| `.container`                             | Centred column with the site's maximum width and side padding |
| `.page-content`                          | The `<main>` of a content page, spaced below the page intro   |
| `.content-section` + `.content-heading`  | A section with its `<h2>`                                     |
| `.content-grid` + `.content-card`        | Responsive grid of cards                                      |
| `.card-label`                            | Small label above a card title                                |
| `.btn` + `.btn-primary` / `.btn-outline` | Buttons (use on `<a>` or `<button>`)                          |
| `.text-link`                             | A link with an arrow, for "Read more"-style links             |
| `.news-chip`                             | Category label of a news item                                 |

### Screen sizes

The main breakpoints are 900 px (tablet), 760 px (phone, where the menu collapses) and 480 px (small phone). A few components in `pages.css` also use 1000 px and 600 px.

- Put the phone version of a component right below the component in `pages.css`.
- Use `responsive.css` for the shared and homepage layouts.
- Check every layout change at roughly 1280, 900, 760 and 390 px wide. The browser's developer tools have a device toolbar for this.

### The page intro

Every page except the homepage starts with the same intro band from `includes/page-intro.php`: breadcrumb, `<h1>` and intro text on a light background with a curved lower edge. Its styles are in `pages.css` under "shared page intro"; the curve depth is `--intro-curve`. Change it there to change it on every page.

### The homepage

`pages/home.php` contains its sections in this order:

1. Hero, with the research-model diagram
2. News spotlight
3. Research overview
4. Video
5. Programs
6. "Apply"

Their styles are in `hero.css` and `index.css`, and their phone versions in `responsive.css`. To reorder sections, move the whole `<section>` block.

### Images

- Put images in the folder for their purpose: `assets/images/gallery/`, `assets/images/team/` or `assets/images/logos/`. A new folder needs its own `index.php` (section 13).
- Use SVG for logos and JPG for photos.
- Resize photos before uploading: team photos 256 px, gallery full size 1600 px and thumbnails 800 px. Keep the originals outside the project.
- Every `<img>` needs `alt` text. Use `alt=""` for decorative images.
- Give every `<img>` `width` and `height`, so the page doesn't jump while loading. `image_size()` reads them from the file.

### Rules from the security policy

The site sends a strict Content-Security-Policy (`includes/header.php`, line with `Content-Security-Policy`). It means:

- **No inline styles.** `style="..."` attributes and `<style>` blocks are ignored by the browser. Use a class in a CSS file.
- **No inline scripts.** `<script>...</script>` and `onclick="..."` don't run. Use a file in `assets/js/`.
- **No outside resources.** Fonts, images, scripts and frames from other servers are blocked, except YouTube's privacy-enhanced player. Host files yourself.

If an outside service is really needed, three things must change together:

1. The policy in `header.php`.
2. The cookie consent, if the service sets cookies or tracks visitors (section 12).
3. The privacy notice.

### Accessibility checklist

- **Headings:** exactly one `<h1>` per page. The page intro provides it; inside the page start with `<h2>`.
- **Keyboard:** everything clickable is a real `<a>` or `<button>` and works with the keyboard. Visible focus styles are in `base.css`, so don't remove outlines.
- **Labels:** icon-only buttons need an `aria-label`, written with `t()` in both languages.
- **Motion:** animations must respect `prefers-reduced-motion`; see the existing examples in `pages.css`.
- **Skip link:** the "Skip to main content" link targets `#main-content`. The page intro has that id; on the homepage the `<main>` has it.

---

## 10. JavaScript

All scripts are plain JavaScript in `assets/js/`, loaded with `defer`. Each one finds its elements through `data-` attributes and does nothing on pages that don't have them. Texts that scripts show are written by PHP into `data-` attributes, so they are translated like everything else.

| File                | Loaded on  | Does                                                            |
| ------------------- | ---------- | --------------------------------------------------------------- |
| `site-nav.js`       | every page | Mobile menu button; closes dropdowns on an outside click or Esc |
| `news-widget.js`    | every page | Floating "Latest news" panel                                    |
| `privacy.js`        | every page | Cookie bar and consent, loads the video after consent           |
| `news-page.js`      | News       | Search and combined category/year filters                        |
| `research-explorer.js` | Research Explorer | Topic and text filters across connected research records |
| `publications.js`   | Publications | Year, topic, project, and author filters; BibTeX and RIS downloads |
| `gallery.js`        | Gallery    | Image viewer (arrow keys, Esc)                                  |
| `student-slider.js` | Team       | Student alumni carousel                                         |
| `security-gauntlet.js` | Security Gauntlet | Checks answers, shows the explanation, keeps the score |
| `cipher.js`         | Cipher     | Caesar, Vigenère and Atbash, worked out as you type             |

- A site-wide script goes in the list at the bottom of `includes/footer.php`.
- A page script goes at the end of its page, the way `pages/gallery.php` does it:

  ```php
  <script src="<?= e(versioned_asset_url('assets/js/gallery.js')) ?>" defer></script>
  ```

- The site must stay usable without JavaScript. For example, the news filters are an extra; every news item is in the HTML.

---

## 11. English and Hungarian

- **Shared page files.** Every page exists twice: `news.php` and `hu/news.php`. Both use the same `pages/news.php`, and `site_locale()` tells which language is active.
- **Language switch.** The English/Magyar switch appears only when the page exists in the other language. On news items it keeps the `?id=` part of the address.
- **Where translations live.** Page text uses `t('English', 'Magyar')` (section 6), and data uses `{"en", "hu"}` (section 5). Month names are translated by `format_month()`.
- **Check new Hungarian text.** Have a native speaker read new Hungarian text before it goes live. `bin/test-site.php` warns when a Hungarian page still has its English heading.
- **Form of address.** The Hungarian text currently mixes the informal (_te_: "Ismerd meg") and the formal (_Ön_: "Ismerje meg") form. Agree on one and use it everywhere.
- **Switching Hungarian off.** Set `SITE_HUNGARIAN_ENABLED` to `false`. That removes the switch and the hreflang links; the `hu/` pages keep working.

---

## 12. Privacy features: cookies, video, access log

### Cookie consent and the video

The site sets one cookie of its own, `elte_consent`, with the value `essential` or `youtube`, for 180 days. There is no analytics.

- **The bar.** It is `includes/cookie-banner.php` and is shown on the first visit. "Essential only" and "Accept all" have the same weight on purpose.
- **Reopening it.** Any element with `data-cookie-settings` reopens the bar. The footer's "Cookie settings" link is one.
- **The video.** The homepage video is a `[data-video-embed]` element with `data-video-src`.
  - It loads only after "Accept all".
  - Otherwise its `[data-video-off]` note stays visible, with a link to the cookie settings.
  - The logic is in `assets/js/privacy.js`.

If you add something that sets cookies or contacts another company, update `pages/cookies.php` and `pages/privacy.php`, and put it behind the consent the same way as the video.

### Access log

Every request that reaches PHP is written as one line to `logs/access-YYYY-MM-DD.php`.

**What a line contains:**

- time
- IP address
- method and address
- status code
- event: `page`, `not_found`, `blocked` or `error`
- browser and referrer

Requests for images, CSS and missing files never reach PHP, so they only appear in the web server's own log.

**How the files are protected and deleted:**

- Each file starts with a PHP line that answers 404, so the log cannot be read in a browser.
- Files older than `SITE_LOG_RETENTION_DAYS` are deleted automatically.

**Reading the log:**

```bash
php bin/access-log.php                # summary of the last 7 days
php bin/access-log.php 2026-11-30     # every request on one day
php bin/access-log.php blocked        # every blocked attempt
php bin/access-log.php ip 1.2.3.4     # every request from one address
```

On a host without command-line access, download `logs/access-*.php` and run the commands locally.

**Rules:**

- The log contains personal data (IP addresses). Never commit, upload or share log files.
- Keep the "access log" section of the privacy notice in line with what is logged.

---

## 13. Security

- **Security headers.** `includes/header.php` sends them on every page: Content-Security-Policy, X-Content-Type-Options, Referrer-Policy and X-Frame-Options.
- **Internal files.** Every internal PHP file starts with a guard line. If the file is opened directly, the guard answers an empty 404 and logs the attempt as `blocked`. Copy the right line into every new internal file:

  ```php
  if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }   // in pages/
  if (!defined('SITE')) { require __DIR__ . '/deny.php'; }               // in includes/
  if (PHP_SAPI !== 'cli') { require __DIR__ . '/../includes/deny.php'; } // in bin/ (command line only)
  ```

- **Folder addresses.** Every folder has an `index.php`, so an address like `/assets/` shows the site's error page instead of a list of files. **A new folder needs one too**: copy one from a folder at the same depth (the number of `../` must match).

  ```php
  <?php
  // Shows the site's error page instead of a list of this folder's files. See includes/folder-guard.php.
  require __DIR__ . '/../../includes/folder-guard.php';
  ```

- **`.htaccess` (optional).** If the server reads it, it does four things:
  - turns folder listings off
  - blocks `data/*.json`, hidden files and README files from browsers
  - adds a security header to static files
  - sets a flag the folder guard reads

  You can see whether it works by opening a folder address:

  | Folder address shows     | Meaning                                      |
  | ------------------------ | -------------------------------------------- |
  | **403 "Access denied"**  | `.htaccess` is active                        |
  | **404 "Page not found"** | Only the `index.php` guards protect the site |

  If the whole site shows "500 Internal Server Error" after uploading `.htaccess`, the server forbids one of its directives. Remove the blocks one at a time, starting from the bottom.

- **Output.** Never print a value without escaping it: use `t()`, `e()`, or `e(tr(...))`. The only exception is HTML you wrote yourself in `site_text()`.
- **Email addresses.** Show them as text with `[at]` (see `SITE_LAB_MANAGER_EMAIL`), never as `mailto:` links.
- **Is the folder above the site private?** `bin/public_check.php` tests whether visitors can open files one folder above the main folder. It is blocked while it sits in `bin/`. To use it:
  1. Create `check_private_data.txt` one folder above the main folder on the server. Its first line must be the `MARKER` value from the top of `bin/public_check.php`.
  2. Upload a copy of `bin/public_check.php` into the main folder, then open `/public_check.php`.
  3. Delete both files from the server afterwards. Don't commit the copy in the main folder, because `bin/test-site.php` fails on it.

---

## 14. Testing

```bash
php bin/test-site.php                 # full test, about 5 seconds
php bin/test-site.php --verbose       # list every problem, not just the first 12 per check
php bin/test-site.php --strict        # also fail on warnings
php bin/test-site.php https://example.org/path/   # test an uploaded copy
php bin/check-content.php             # only the data files
```

`bin/test-site.php` starts PHP's built-in server with the site in a subfolder, the way the test copy runs. It then checks:

| Check          | What it covers                                                                                                              |
| -------------- | --------------------------------------------------------------------------------------------------------------------------- |
| PHP syntax     | Every `.php` file compiles                                                                                                  |
| Content data   | Runs `bin/check-content.php`                                                                                                |
| Pages          | Every page and news item, in both languages, answers as expected; hidden items answer 404                                   |
| Links          | Every internal link, image, script, stylesheet, CSS `url()` and `#anchor` works, and nothing points outside the site folder |
| Languages      | `lang` attribute, language switch, canonical and hreflang addresses, untranslated headings                                  |
| Page structure | One `<h1>`, title, description, `alt` on every image, unique ids, security headers                                          |
| Protection     | Every folder has its `index.php`; internal files answer an empty 404                                                        |
| Sitemap        | Every address works and every page and news item is listed                                                                  |
| PHP warnings   | No warning, notice or error while serving the pages                                                                         |
| Access log     | Requests are logged; the test removes its own log lines afterwards                                                          |

It exits with code 1 when something fails. GitHub runs it automatically on every push and pull request, on PHP 8.0 and the latest PHP (`.github/workflows/test.yml`). A red ✗ next to a commit means the test failed: open the **Actions** tab to see which check. Don't upload a commit with a red ✗ to the server.

What it does not do:

- **External links.** It doesn't contact external sites (DOIs, GitHub, YouTube), so check new external links by hand.
- **`.htaccess`.** PHP's built-in server ignores it. Test it on the real server, with an address argument or by opening `/assets/` and `/data/news.json`.
- **`https://` addresses.** Testing one needs PHP's `openssl` extension.

Also note that `php -S` on its own answers a missing file with the homepage instead of 404. When you click around locally, a broken link can look fine; `bin/test-site.php` corrects for this.

Also check these by hand after a change to the layout or scripts:

- phone and desktop widths
- keyboard use: Tab through the menu, the cookie bar and the gallery viewer
- the cookie bar's two choices: the video should appear only after "Accept all"

---

## 15. Deployment

There is no build step: upload the changed files with SFTP or FTP, keeping the folder structure. Your client may hide files whose names start with a dot; turn on "show hidden files" to upload `.htaccess`.

**Before uploading:**

```bash
php bin/check-content.php
php bin/build-sitemap.php     # after adding news or pages
php bin/test-site.php
```

**What to upload, and what not to:**

| Upload                                                                   | Never upload                                                  |
| ------------------------------------------------------------------------ | ------------------------------------------------------------- |
| The root `.php` files, `hu/`, `pages/`, `includes/`, `data/`, `assets/`  | `.git/`, `.claude/`, `.gitignore`, `README.md`                |
| `logs/index.php` (the `logs/` folder must be writable by the web server) | `logs/access-*.php`: the local log files contain IP addresses |
| `.htaccess`, `robots.txt`, `sitemap.xml`                                 | Original, unresized photos                                    |

`bin/` is not needed on the server. It refuses web requests, so uploading it does no harm.

**After uploading, check:**

- The homepage, a news item and the language switch.
- The cookie bar. After "Accept all", the video loads.
- That `/assets/` shows 403 or 404 instead of a file list.
- That `/data/news.json` is blocked, if `.htaccess` is active.
- That a new `logs/access-<today>.php` appeared, which shows the log folder is writable.

**Going live** on `cyberseclab.elte.hu`:

1. Delete `includes/under-production.php` to remove the "Under production" banner. Its stylesheet then stops loading on its own.
2. Check that `SITE_ORIGIN` is the real address.

---

## 16. Troubleshooting

| Problem                                         | Likely cause                                                                                                                                                                                                                                 |
| ----------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Blank page or "500"                             | A PHP error. Errors are hidden from visitors (`display_errors` is off in `bootstrap.php`). Run the site locally and use `php bin/test-site.php`: the "PHP warnings" check names the file and line. On the server, ask for the PHP error log. |
| A whole section is empty (news, team, ...)      | A syntax error in its JSON file. Run `php bin/check-content.php`.                                                                                                                                                                            |
| A CSS or JS change doesn't show                 | The file wasn't uploaded, or the browser cached the page. Files are versioned by their modification time; reload with Ctrl+F5.                                                                                                               |
| A style or `onclick` has no effect              | Inline styles and scripts are blocked by the security policy (section 9).                                                                                                                                                                    |
| An image or font from another site doesn't load | Blocked by the security policy (section 9).                                                                                                                                                                                                  |
| A news item says "Page not found"               | Its `status` is not `published`, or the `id` in the address is wrong.                                                                                                                                                                        |
| The Magyar/English switch is missing            | The page has no `hu/` file (or the other way round), or `SITE_HUNGARIAN_ENABLED` is off.                                                                                                                                                     |
| The video doesn't appear                        | The visitor chose "Essential only". "Cookie settings" in the footer changes it.                                                                                                                                                              |
| A folder shows a list of files                  | Its `index.php` is missing (section 13).                                                                                                                                                                                                     |
| A link works locally but not on the server      | The link starts with `/`. Use `page_url()` or `asset_url()` (section 6).                                                                                                                                                                     |

---

## 17. Moving to a database later

The site is prepared for it:

- **Ready-made keys.** Every record has a stable `id`, which is the future primary key; references such as `related.publication` are the future foreign keys.
- **One place to change.** Pages never read files directly; they call the functions in `includes/content-data.php`, such as `news_all()`, `publications_all()` and `team_members()`. All of these go through `content_load()`, the only function that touches storage.
- **What to replace.** To switch to a database, replace the body of `content_load()`, or of the `*_all()` functions, with PDO queries that return the same arrays. The pages stay unchanged.
