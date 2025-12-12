# TODO for Organizing Files for Hosting

- [ ] Create 'public' folder for web-accessible files (HTML, CSS, JS, PHP entry points).
- [ ] Create 'config' folder for sensitive files like config.php.
- [ ] Move all PHP files (except config.php) from root to 'public' folder.
- [ ] Move CSS, JS, manifest.json, service-worker.js to 'public' folder.
- [ ] Move 'form' subfolder to 'public/form'.
- [ ] Update all include statements in PHP files to point to '../config/config.php'.
- [ ] Test the structure locally if possible.
- [ ] Provide instructions for uploading to hosting provider (public as web root).
