# GitHub Remote Setup & Push Guide (z-evo-commerce)

## Security Notice (Action Required)
A GitHub Personal Access Token (PAT) was exposed in chat. Treat it as compromised.

- Revoke/delete that token immediately in GitHub.
- Do not store tokens in this repository, `.env`, or any markdown file.
- Prefer SSH auth (`git@github.com:...`) or generate a new token and store it only in a secure credential manager.

## Current Project Status (Summary)
This repo is a Laravel e-commerce project under `C:\2040\allah`.

Recent work completed:
- Frontend homepage migrated into Blade layout/partials:
  - Layout: `resources/views/frontend/layouts/app.blade.php`
  - Partials: `resources/views/frontend/layouts/partials/header.blade.php`, `.../footer.blade.php`
  - Sections: `resources/views/frontend/sections/*`
- Fixed homepage product card rendering to match current Product model fields:
  - Image: `product->image?->image`
  - Prices: `new_price` / `old_price`
- Route compatibility fixes added to prevent `RouteNotFoundException`.
- Cart route `/shop/cart` 500 fixed by implementing `ShoppingController::cart_show()`.
- Global settings wiring improvements:
  - Favicon uses `GeneralSetting->favicon` (fallback to static).
  - Footer logo/contact/social/copyright wired to shared variables with fallbacks.

Known gaps / next roadmap (high-level):
- Make homepage sections fully admin-driven (flash sale timer/products, promo banners, featured category selection).
- Guest checkout (COD) end-to-end flow.
- Stock enforcement + variant-aware stock/price.
- Courier integration + reporting.

## Remote Repository
Remote URL (SSH):

- `git@github.com:developerszone-sahon/z-evo-commerce.git`

## Push This Existing Project to GitHub (Recommended)
Run these commands from the project root (`C:\2040\allah`).

1) Check git status
```bash
git status
```

2) Initialize git (if not already)
```bash
git init
```

3) Create `.gitignore` if missing
- Ensure typical Laravel ignores exist (at minimum):
  - `/vendor/`
  - `/.env`
  - `/storage/*.key`
  - `/storage/logs/`
  - `/node_modules/`

4) Stage and commit
```bash
git add -A
git commit -m "Initial commit"
```

5) Set main branch
```bash
git branch -M main
```

6) Add remote (only once)
```bash
git remote add origin git@github.com:developerszone-sahon/z-evo-commerce.git
```

7) Push
```bash
git push -u origin main
```

## If Remote Already Exists
If you get an error like "remote origin already exists":

```bash
git remote -v
```

Then either update it:
```bash
git remote set-url origin git@github.com:developerszone-sahon/z-evo-commerce.git
```

And push:
```bash
git push -u origin main
```

## Authentication Notes (Windows)
Preferred: SSH
- Ensure you have an SSH key added to GitHub.
- Test:
```bash
ssh -T git@github.com
```

Fallback: HTTPS + token
- If you must use HTTPS, generate a **new** token and use Git Credential Manager.
- Never commit the token anywhere.
