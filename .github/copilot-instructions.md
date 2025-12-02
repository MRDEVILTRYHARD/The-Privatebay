### Repo snapshot

- Small PHP front-end served from `index.php` using `vlucas/phpdotenv` for environment variables (see `composer.json` and `.env`).
- Single-page layout: large centered logo + welcome text and a search input. Behaviour is driven by `stylesheet.css` and `transform-logo.js`.

### What this project is and why

This repository is a minimal PHP-powered static front page that demonstrates a responsive, animated header (logo + welcome text) which transitions to a compact top-left header on scroll. It uses environment variables for the application name and vanilla CSS/JS for interactions.

### Files to read first

- `index.php` — entrypoint and template; shows how `APP_NAME` is injected from the environment.
- `stylesheet.css` — all visual layout, responsive sizing (clamp(), vw), and transition rules live here. Search-bar widths and font-sizes must be controlled with CSS only.
- `transform-logo.js` — scroll listener: toggles `.scrolled` classes and sets only positional transforms (no pixel-based widths).
- `.env` — environment default values used at runtime in `index.php`.
- `composer.json` — lists runtime dependency `vlucas/phpdotenv`.

### High-value rules for AI contributors

1. Keep styling decisions (width, font-size, clamp/vw values) in `stylesheet.css`. The JS must not set explicit widths or font-sizes. If you need different responsive breakpoints, modify CSS only.

2. `transform-logo.js` is responsible only for toggling layout classes and for setting relative positioning via transforms/top/left. Avoid introducing layout logic that computes pixel widths from DOM measurements — this causes layout/zoom fragility.

3. Preserve `position: fixed` usage for `.logo-container`, `#welcome`, and `#search`. Changing these to flow layout will alter the intended animated transitions.

4. All animations/transitions should be implemented using CSS `transition` properties already present in `stylesheet.css`. If you add new properties that change on scroll, update the corresponding `transition` declarations for smooth animation.

5. Accessibility: the `#search` input uses `type="search"` and `aria-label` — maintain those when refactoring. Ensure color contrast for `#ff6a00` on `#333`/`#222` remains sufficient.

6. Tests/builds: there are no automated tests or build steps. Changes are validated by opening `index.php` in a PHP-capable server (e.g., XAMPP) and exercising scroll/resize and zoom behavior in a browser.

### Typical tasks and how to approach them

- Move or rename the logo: update `index.php` and keep CSS selectors `.logo-container` and `#welcome` in sync.
- Tune responsive sizes: modify `clamp()` and `vw` values in `stylesheet.css` and test by resizing the browser and changing zoom levels.
- Adjust scroll threshold: `transform-logo.js` uses `window.scrollY > 50`. If you change it, keep it minimal and test at multiple zoom levels.
- Make the search bar more accessible: update `#search` attributes in `index.php` and CSS in `stylesheet.css` — do not change width via JS.

### Patterns & conventions

- Environment access: `Dotenv::createImmutable(__DIR__); $dotenv->load();` — environment variables are read synchronously at PHP runtime.
- Single-page static-ish architecture: server renders the app name, client JS handles UI state (scroll). There is no server API in this repo.
- Vendor dependencies are installed under `vendor/` using Composer; runtime dependency is `vlucas/phpdotenv` only.

### Integration points & external dependencies

- PHP runtime (XAMPP, Apache + PHP) to serve `index.php` and load `.env` via `vlucas/phpdotenv`.
- No external network calls, APIs, or build tooling are present.

### Examples (copyable snippets)

- Toggle scrolled state in JS (current pattern):

```js
// transform-logo.js (keep this pattern)
if (window.scrollY > 50) {
  logo.classList.add('scrolled');
  search.classList.add('scrolled');
} else {
  logo.classList.remove('scrolled');
  search.classList.remove('scrolled');
}
```

- CSS responsive width pattern (example location: `stylesheet.css`):

```css
#search { width: clamp(200px, 40vw, 400px); }
#search.scrolled { width: clamp(180px, 20vw, 250px); }
```

### When to open a PR vs. leave a TODO

- Small visual or copy changes — open a PR with screenshots showing default, scrolled, and mobile states.
- JS behavior changes (scroll threshold, new listeners) — include a short explanation why DOM measurements are safe (avoid relying on fixed pixels). Test at several zoom levels.
- Adding dependencies — ensure they are necessary; add to `composer.json` and run `composer install` locally for verification.

### Contact / follow-up

If any behavior is unclear (for example, desired scroll threshold or target sizes), leave an inline TODO in the modified file and open a PR describing the UX intent.
