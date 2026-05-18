# Dr. Green Agronomy — PHP Website

Native PHP + semantic HTML5 + vanilla CSS/JS. No frameworks, no build step.

## Structure
```
agri-site/
├── index.php          # Landing (hero, about, services)
├── blog.php           # Blog listing (reads mock $POSTS)
├── post.php           # Single post via ?id=N
├── calculator.php     # Vanilla JS yield estimator
├── contact.php        # Form + PHP sanitize/validate/log
├── style.css          # All styles (forest green + earth tones)
├── includes/
│   ├── header.php     # Shared <head> + nav
│   ├── footer.php     # Shared footer
│   └── posts.php      # Hardcoded mock posts array
└── storage/           # Auto-created on first contact submit (inquiries.log)
```

## Run locally
Any PHP 7.4+ environment works. Quickest:
```bash
cd agri-site
php -S localhost:8000
```
Then open http://localhost:8000

Or drop the folder into `htdocs/` (XAMPP) / `www/` (WAMP) / your Apache/nginx docroot.

## Notes
- **Contact form** logs to `storage/inquiries.log` (simulates email dispatch). Swap in `mail()` or PHPMailer for production.
- **Blog** uses a hardcoded array in `includes/posts.php` — replace with PDO/MySQL when ready.
- **Calculator** runs entirely client-side; crop yield constants live in the `<script>` block of `calculator.php`.
- **Honeypot** field included on the contact form to deter bots.
