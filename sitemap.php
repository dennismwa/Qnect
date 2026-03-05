<?php
/**
 * Dynamic sitemap - configure your server to run this for /sitemap.xml
 * Or set RewriteRule to point sitemap.xml to this script.
 */
header('Content-Type: application/xml; charset=utf-8');
$base = rtrim(getenv('APP_URL') ?: 'https://yoursite.com', '/');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= $base ?>/</loc><changefreq>weekly</changefreq><priority>1.0</priority></url>
  <url><loc><?= $base ?>/categories</loc><changefreq>weekly</changefreq><priority>0.9</priority></url>
  <url><loc><?= $base ?>/create</loc><changefreq>weekly</changefreq><priority>0.9</priority></url>
  <url><loc><?= $base ?>/confession</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>
  <url><loc><?= $base ?>/privacy</loc><changefreq>monthly</changefreq><priority>0.3</priority></url>
  <url><loc><?= $base ?>/terms</loc><changefreq>monthly</changefreq><priority>0.3</priority></url>
</urlset>
