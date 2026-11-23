These files are served from this directory. The shared head in `header.php`
builds their URLs from the application base path, so they work from the root,
localized routes, and deployments in a subdirectory. The PHP development router
and Apache also map `/favicon.ico` to this directory for browser fallback requests.

Set "name" and "short_name" in site.webmanifest to the name of your site.
