# Login and Registration System

PHP login and registration system based on a Figma design.

- Figma link: PASTE_YOUR_FIGMA_LINK_HERE
- Screen recording: add your recording file to this repository (e.g. `demo.mp4`)

## Run locally
Requires PHP 7.4+.

    php -S localhost:8000

Open http://localhost:8000

## Files
- `login.php`, `register.php`, `welcome.php`, `logout.php`
- `includes/` shared helpers, header, footer
- `assets/` CSS, JS, `photo.*`, `photo-hover.*` (shown on hover), `barcode.*`
- `data/users.json` created on first registration (passwords stored hashed)

## Validation
Required fields, valid email format, password rules (8+ characters, letter and number),
password confirmation, duplicate email check, error and success messages.
Checks run in JavaScript and again in PHP.
