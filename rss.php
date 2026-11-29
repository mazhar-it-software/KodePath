<?php
/**
 * KodePath RSS feed for Pinterest.
 * Upload this file to the website's public_html folder as rss.php.
 * It reads sitemap.xml, extracts public page metadata and images, and outputs RSS 2.0 XML.
 */

declare(strict_types=1);

$siteHost = 'kodepath.online';
$siteBase = 'https://' . $siteHost;
$sitemapUrl = $siteBase . '/sitemap.xml';
$maxItems = 50;

header('Content-Type: application/rss+xml; charset=UTF-8');
header('Cache-Control: public, max-age=1800');

function fetchUrl(string $url, int $timeout = 10): ?string {
    if (!function_exists('curl_init')) {
        $context = stream_context_create(['http' => ['timeout' => $timeout, 'user_agent' => 'KodePathRSS/1.0']]);
        $data = @file_get_contents($url, false, $context);
        return $data === false ? null : $data;
    }
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 4,
        CURLOPT_CONNECTTIMEOUT => $timeout,
        CURLOPT_TIMEOUT => $timeout,
        CURLOPT_USERAGENT => 'KodePathRSS/1.0 (+https://kodepath.online/)'
    ]);
    $data = curl_exec($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $type = (string)curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);
    if (!is_string($data) || $status < 200 || $status >= 300) return null;
    if ($type !== '' && stripos($type, 'text/html') === false && stripos($type, 'xml') === false) return null;
    return $data;
}

function sameSiteUrl(string $url, string $host): bool {
    $p = parse_url($url);
    return isset($p['scheme'], $p['host'])
        && in_array(strtolower($p['scheme']), ['http', 'https'], true)
        && strtolower($p['host']) === strtolower($host)
        && !isset($p['user']) && !isset($p['pass']);
}

function xmlText(string $value): string {
    return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function absoluteUrl(string $value, string $pageUrl): string {
    $value = trim(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    if ($value === '' || str_starts_with($value, 'data:') || str_starts_with($value, 'javascript:')) return '';
    if (preg_match('~^https?://~i', $value)) return $value;
    if (str_starts_with($value, '//')) return 'https:' . $value;
    $base = parse_url($pageUrl);
    $origin = ($base['scheme'] ?? 'https') . '://' . ($base['host'] ?? 'kodepath.online');
    if (str_starts_with($value, '/')) return $origin . $value;
    $path = $base['path'] ?? '/';
    $dir = rtrim(substr($path, 0, strrpos($path, '/') !== false ? strrpos($path, '/') + 1 : 0), '/');
    return $origin . ($dir !== '' ? $dir . '/' : '/') . $value;
}

function sitemapLocations(string $xml, string $host): array {
    $urls = [];
    libxml_use_internal_errors(true);
    $doc = new DOMDocument();
    if (!@$doc->loadXML($xml)) return [];
    $xp = new DOMXPath($doc);
    foreach ($xp->query('//*[local-name()="loc"]') as $node) {
        $loc = trim($node->textContent);
        if (sameSiteUrl($loc, $host)) $urls[] = $loc;
    }
    return array_values(array_unique($urls));
}

$siteMapXml = fetchUrl($sitemapUrl);
$urls = $siteMapXml ? sitemapLocations($siteMapXml, $siteHost) : [];

// Support a sitemap index: fetch child sitemap files too.
$expanded = [];
foreach (array_slice($urls, 0, 20) as $url) {
    if (preg_match('~\.xml(?:\?.*)?$~i', $url)) {
        $childXml = fetchUrl($url);
        if ($childXml) {
            $childUrls = sitemapLocations($childXml, $siteHost);
            if ($childUrls) { $expanded = array_merge($expanded, $childUrls); continue; }
        }
    }
    $expanded[] = $url;
}
$urls = array_values(array_unique($expanded));

$items = [];
$seen = [];
foreach ($urls as $url) {
    if (count($items) >= $maxItems) break;
    if (!sameSiteUrl($url, $siteHost)) continue;
    $path = strtolower((string)(parse_url($url, PHP_URL_PATH) ?? '/'));
    if (preg_match('~/(admin|login|logout|cart|checkout|account)(/|$)~', $path)) continue;
    if (preg_match('~\.(pdf|jpg|jpeg|png|gif|webp|svg|zip|xml|css|js)$~i', $path)) continue;
    $html = fetchUrl($url);
    if (!$html) continue;

    libxml_use_internal_errors(true);
    $doc = new DOMDocument();
    if (!@$doc->loadHTML('<?xml encoding="UTF-8">' . $html)) continue;
    $xp = new DOMXPath($doc);
    $getMeta = static function (array $keys) use ($xp): string {
        foreach ($keys as $key) {
            $nodes = $xp->query('//meta[translate(@property,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="' . strtolower($key) . '"]/@content | //meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="' . strtolower($key) . '"]/@content');
            if ($nodes && $nodes->length > 0) {
                $v = trim($nodes->item(0)->nodeValue ?? '');
                if ($v !== '') return $v;
            }
        }
        return '';
    };
    $titleNodes = $xp->query('//title');
    $title = $getMeta(['og:title', 'twitter:title']);
    if ($title === '' && $titleNodes && $titleNodes->length) $title = trim($titleNodes->item(0)->textContent);
    $description = $getMeta(['og:description', 'description', 'twitter:description']);
    $image = $getMeta(['og:image', 'twitter:image']);
    if ($image === '') {
        $imageNodes = $xp->query('//link[translate(@rel,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="image_src"]/@href');
        if ($imageNodes && $imageNodes->length) $image = trim($imageNodes->item(0)->nodeValue ?? '');
    }
    $image = $image !== '' ? absoluteUrl($image, $url) : '';
    $title = trim(preg_replace('/\s+/u', ' ', html_entity_decode($title, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    $description = trim(preg_replace('/\s+/u', ' ', html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    if ($title === '' || $image === '' || !sameSiteUrl($url, $siteHost) || isset($seen[$url])) continue;
    if (!preg_match('~^https?://~i', $image)) continue;
    $seen[$url] = true;
    $items[] = ['url' => $url, 'title' => $title, 'description' => $description, 'image' => $image];
}

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<rss version=\"2.0\" xmlns:media=\"http://search.yahoo.com/mrss/\">\n<channel>\n";
echo '<title>' . xmlText('KodePath') . "</title>\n";
echo '<link>' . xmlText($siteBase . '/') . "</link>\n";
echo '<description>' . xmlText('KodePath — Simplifying Tech, One Fix at a Time.') . "</description>\n";
echo "<language>en-us</language>\n";
echo '<lastBuildDate>' . gmdate(DATE_RSS) . "</lastBuildDate>\n";
foreach ($items as $item) {
    $imagePath = (string)(parse_url($item['image'], PHP_URL_PATH) ?? '');
    $ext = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
    $mime = match ($ext) { 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp', 'svg' => 'image/svg+xml', default => 'image/jpeg' };
    echo "<item>\n";
    echo '<title>' . xmlText($item['title']) . "</title>\n";
    echo '<link>' . xmlText($item['url']) . "</link>\n";
    echo '<guid isPermaLink="true">' . xmlText($item['url']) . "</guid>\n";
    if ($item['description'] !== '') echo '<description>' . xmlText($item['description']) . "</description>\n";
    echo '<enclosure url="' . xmlText($item['image']) . '" length="0" type="' . xmlText($mime) . '" />' . "\n";
    echo '<media:content url="' . xmlText($item['image']) . '" medium="image" />' . "\n";
    echo "</item>\n";
}
echo "</channel>\n</rss>\n";
