<?php
$base = 'https://kodepath.online';
$canonical = $base . '/';

// img = background image for the card (set to null for a plain gradient). Swap in any image you like.
$services = [
 ['Website Development','webservices.html','WordPress, Shopify and Wix sites that look sharp, load fast and turn visitors into customers.','img/art/card-web.jpg'],
 ['SEO Services','seo-services.html','Technical SEO, content optimisation and search visibility for businesses.','img/art/card-seo.jpg'],
 ['Guest Posting & White-Label SEO','seo-services.html#publisher-outreach','Relevant publisher research, editorial outreach, content preparation and transparent campaign reporting.','img/art/card-seo.jpg'],
 ['Brand Identity','brandservices.html','Logo, colours, voice and guidelines that make your business instantly recognisable.','img/art/card-brand.jpg'],
 ['Content Writing','contentservices.html','Blog posts, web copy and marketing content written to rank and to persuade.','img/art/card-content.jpg'],
 ['Social Media Marketing','socialmediaservices.html','Content, community management and targeted ads that grow your audience and engagement.','img/art/card-social.jpg'],
 ['Virtual Assistance & Admin Support','vaservices.html','Reliable day-to-day support so you can spend your time growing the business.','img/art/card-va.jpg'],
 ['Graphic Designing','graphicdesignservices.html','Social posts, brochures and visuals that stand out in a crowded market.','img/art/card-graphic.jpg'],
 ['IT & Cybersecurity','itandcyberservices.html','Protect your data and infrastructure with practical, tailored security.','img/art/card-cyber.jpg'],
 ['Data Science','datascience.html','Analytics, machine learning and AI that turn your data into decisions.','img/art/card-data.jpg'],
 ['CCTV Installation','cctvservices.html','Professional surveillance setup and maintenance for homes and businesses.','img/art/card-cctv.jpg'],
 ['PHP/MySQL Development','PHPMYSQLservices.html','Custom, secure and scalable web applications built to your requirements.','img/art/card-php.jpg'],
 ['IT Support','ITsupportservices.html','Remote and on-site troubleshooting, maintenance and network management.','img/art/card-it.jpg'],
 ['Mobile App Development','mobileappdevelopmentservices.html','Secure, scalable iOS and Android apps from concept to launch.','img/art/card-mobile.jpg'],
];
$slides = [
 ['Website & Web App Development in Dubai','Fast, mobile-friendly websites, online shops and custom web apps for businesses in the UAE and USA.','img/art/hero-web.jpg','webservices.html','web development services'],
 ['Mobile App Development','Fast, intuitive iOS, Android and cross-platform apps your users will keep.','img/art/hero-mobile.jpg','mobileappdevelopmentservices.html','mobile app services'],
 ['SEO & Digital Marketing','Get found, attract the right traffic and turn it into sustainable growth.','img/art/hero-seo.jpg','seo-services.html','SEO and marketing services'],
 ['IT Support','Network setup, maintenance and round-the-clock support that keeps you running.','img/art/hero-it.jpg','ITsupportservices.html','IT support services'],
 ['Brand Identity','A distinctive voice and look that your audience remembers.','img/art/hero-brand.jpg','brandservices.html','branding services'],
];
$team = [
 ['Muhammad Nisar','Core IT Support Manager · Networking Specialist','nisar.jpg'],
 ['Rabeea Malik','Content Manager · Marketing Head · SEO Specialist','rabeea.jpg'],
 ['Muhammad Tuaha','Full Stack Web Developer · Software Engineer','tuaha.jpg'],
 ['Bilal Ahmed','Lead Developer · Backend Systems Architect','bilal.jpg'],
 ['Mawra Asim','Social Media Manager · Digital Marketing Expert','mawra.jpg'],
 ['Muhammad Majid','Sales Head · Project Manager','majid.jpg'],
 ['Shawaiz Amir','Chief Accounts Manager · Financial Software Specialist','shawaiz.jpg'],
];
$steps = [
 ['Talk','Tell us your goals on WhatsApp, email or the form. We ask the right questions and reply with a clear plan and quote.'],
 ['Plan','We agree scope, timeline and deliverables before any work starts, so there are no surprises.'],
 ['Build','We design and develop in stages and share progress, so you can give feedback along the way.'],
 ['Launch and support','We launch, train you if needed, and stay available for maintenance and IT support.'],
];
$faq = [
 ['How long does a project take?','It depends on the scope. A simple business website is much quicker than a custom PHP/MySQL system or a mobile app. You get a timeline in your quote.'],
 ['Can I combine services?','Yes. Many clients combine a website with branding, SEO and ongoing IT support. We can bundle them into one plan.'],
 ['Do you support us after launch?','Yes. We offer maintenance, updates and IT support, remote or on-site, so your systems keep running.'],
 ['How do I get a quote?','Send us your requirements through the contact form or WhatsApp. We reply with a clear plan and price.'],
 ['Which platforms do you build websites on?','We build on WordPress, Shopify and Wix, and we create custom sites and web applications with PHP and MySQL when you need something tailored.'],
 ['Will my website work on mobile phones?','Yes. Every site we build is responsive, so it works on phones, tablets and desktops.'],
 ['Do you help with SEO?','Yes. We optimise page structure, speed, content and metadata, and we can write the content and run ongoing SEO and digital marketing.'],
 ['Can you redesign or fix my existing website?','Yes. We can redesign, speed up, secure or repair an existing site without starting from scratch if it is not necessary.'],
 ['Do you build mobile apps for both iOS and Android?','Yes. We build for iOS, Android or both, using native or cross-platform approaches depending on your goals and budget.'],
 ['Can you create a logo and full brand identity?','Yes. We design logos, colour palettes, typography and brand guidelines, plus the social media and print designs that go with them.'],
 ['Do you offer IT support and cybersecurity?','Yes. We provide troubleshooting, network setup and management, maintenance and security services for businesses, remotely or on-site.'],
 ['Do you install CCTV cameras?','Yes. We plan, install and maintain CCTV systems for homes and businesses, tailored to the space you need to cover.'],
 ['Who owns the website and its content?','You do. We hand over what we build for you, and we explain hosting, domain and access details clearly.'],
 ['Can you manage my social media accounts?','Yes. We create content, schedule posts, manage your pages and run targeted ads to grow your audience.'],
 ['Do you work with clients outside Dubai?','Yes. Most work can be done remotely, and we communicate through WhatsApp, email and calls.'],
 ['Where can I find KodePath on Google?','Visit the KodePath Google Business Profile using the Google Maps link in our contact section. You can also contact us directly for website development, SEO and IT services.'],
];
$e = fn($s) => htmlspecialchars($s, ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Web Development &amp; IT Services Dubai | KodePath</title>
<meta name="description" content="KodePath builds websites, mobile apps and PHP systems, with SEO, branding and IT support for businesses in Dubai, the UAE and USA.">
<meta name="keywords" content="web development Dubai, mobile app development, SEO services, digital marketing, brand identity, IT support, cybersecurity, PHP MySQL, KodePath">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta name="theme-color" content="#0b1d33">
<meta name="p:domain_verify" content="986ac5bf3938d548e84403ff54987a4c">
<link rel="canonical" href="<?= $canonical ?>">
<link rel="alternate" hreflang="en" href="<?= $base ?>/">
<link rel="alternate" hreflang="ar" href="<?= $base ?>/ar/">
<link rel="alternate" hreflang="ur" href="<?= $base ?>/ur/">
<link rel="alternate" hreflang="ml" href="<?= $base ?>/ml/">
<!--<link rel="alternate" hreflang="x-default" href="<?= $base ?>/">/">-->
<link rel="alternate" hreflang="x-default" href="https://kodepath.online/">
<meta property="og:type" content="website">
<meta property="og:site_name" content="KodePath">
<meta property="og:title" content="Web Development &amp; IT Services Dubai | KodePath">
<meta property="og:description" content="KodePath builds websites, mobile apps and PHP systems, with SEO, branding and IT support for businesses in Dubai, the UAE and USA.">
<meta property="og:url" content="<?= $canonical ?>">
<meta property="og:image" content="<?= $base ?>/img/art/og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="preload" as="image" href="<?= $slides[0][2] ?>" fetchpriority="high">
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"Organization","@id":"https://kodepath.online/#business","sameAs":["https://www.google.com/maps?cid=12960679191329898663"],"name":"KodePath","alternateName":"KodePath Technologies","url":"<?= $base ?>","email":"support@kodepath.online","telephone":"+971551746782","areaServed":[{"@type":"Country","name":"United Arab Emirates"},{"@type":"Country","name":"United States"}],"description":"Web development, mobile apps, SEO, branding, IT support and cybersecurity."}
</script>
<script type="application/ld+json">
<?= json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($q)=>['@type'=>'Question','name'=>$q[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$q[1]]],$faq)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?>
</script>
<style>
:root{--ink:#0b1d33;--ink2:#14304f;--paper:#f5f6f2;--line:#dfe3da;--teal:#16c2b0;--text:#1d2b3c;--mute:#5b6a7b;--r:14px}
*{box-sizing:border-box;margin:0}
html{scroll-behavior:smooth;scroll-padding-top:70px}
body{font:16px/1.65 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:var(--text);background:var(--paper)}
h1,h2,h3,.logo{font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;font-weight:800;letter-spacing:-.02em;line-height:1.2;color:var(--ink)}
a{color:inherit}img{max-width:100%;display:block}
.wrap{width:min(1140px,92%);margin:auto}
section{padding:84px 0}
.sec-head{max-width:620px;margin-bottom:40px}
.sec-head h2{font-size:clamp(1.7rem,3.4vw,2.4rem)}.sec-head p{color:var(--mute);margin-top:10px}
.btn{display:inline-block;background:var(--teal);color:#042a26;font-weight:700;padding:13px 26px;border-radius:999px;text-decoration:none;border:0;cursor:pointer;font-size:1rem;transition:transform .2s}
.btn:hover{transform:translateY(-2px)}.btn.ghost{background:transparent;color:#fff;border:1.5px solid rgba(255,255,255,.6);margin-left:10px}
:focus-visible{outline:3px solid var(--teal);outline-offset:3px}
/* header */
header.top{position:fixed;inset:0 0 auto;z-index:50;background:rgba(11,29,51,.92);backdrop-filter:blur(8px)}
header .wrap{display:flex;align-items:center;justify-content:space-between;height:66px}
.logo{color:#fff;font-size:1.5rem;font-weight:700;text-decoration:none}.logo span{color:var(--teal)}
nav ul{list-style:none;padding:0;display:flex;gap:26px;align-items:center}
nav a{color:#e6edf5;text-decoration:none;font-weight:500;font-size:.95rem}nav a:hover{color:var(--teal)}
.dd{position:relative}.dd>ul{display:none;position:absolute;top:100%;left:-12px;background:var(--ink);border-radius:10px;padding:10px 0;min-width:300px;flex-direction:column;gap:0;box-shadow:0 12px 30px rgba(0,0,0,.35)}
.dd:hover>ul,.dd:focus-within>ul,.dd.open>ul{display:flex}
.dd>ul a{display:block;padding:8px 18px}
.burger{display:none;background:none;border:0;color:#fff;font-size:1.8rem;cursor:pointer}
/* hero */
#hero{position:relative;min-height:100svh;padding:0;display:grid;color:#fff;overflow:hidden}
.slide{position:absolute;inset:0;background:var(--ink) 80% center/cover no-repeat;opacity:0;transition:opacity 1s;display:flex;align-items:center}
.slide.on{opacity:1}
.slide::before{content:"";position:absolute;inset:0;background:linear-gradient(100deg,rgba(11,29,51,.93) 15%,rgba(11,29,51,.45))}
.slide .wrap{position:relative;padding-top:66px}
.slide h1,.slide h2{color:#fff;font-size:clamp(2.2rem,5.4vw,4rem);max-width:15ch}
.slide p{max-width:52ch;margin:18px 0 28px;font-size:1.1rem;color:#d3deea}
.dots{position:absolute;bottom:28px;left:50%;transform:translateX(-50%);display:flex;gap:10px;z-index:3}
.dots{gap:0}.dots button{position:relative;width:32px;height:32px;border:0;background:none;cursor:pointer;padding:0}.dots button::before{content:"";position:absolute;top:50%;left:50%;width:11px;height:11px;transform:translate(-50%,-50%);border-radius:9px;background:rgba(255,255,255,.45);transition:width .25s}.dots button.on::before{background:var(--teal);width:26px}
.trust{background:var(--ink);color:#c9d6e4;padding:22px 0;font-size:.95rem}
.trust .wrap{display:flex;flex-wrap:wrap;gap:12px 40px;justify-content:space-between}.trust b{color:#fff}
/* services */
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(310px,1fr));gap:22px}
.card{position:relative;min-height:290px;border-radius:var(--r);overflow:hidden;color:#fff;background:linear-gradient(135deg,var(--ink2),var(--ink)) center/cover no-repeat;display:flex;align-items:flex-end;text-decoration:none;transition:transform .25s}
.card::before{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(11,29,51,.15),rgba(11,29,51,.92) 72%)}
.card:hover{transform:translateY(-5px)}
.card div{position:relative;padding:24px}.card h3{color:#fff;font-size:1.2rem;margin-bottom:6px}.card p{font-size:.93rem;color:#cfdbe8}
.card em{display:inline-block;margin-top:12px;color:var(--teal);font-style:normal;font-weight:700}
/* ceo */
#ceo{background:#fff}.ceo{display:grid;grid-template-columns:1.3fr 1fr;gap:50px;align-items:center}
.ceo img{border-radius:var(--r);width:100%;max-width:380px;margin-left:auto;aspect-ratio:1;object-fit:cover}
.ceo p{margin-top:14px;color:var(--mute)}
/* team */
.team{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:24px}
.member{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:22px;text-align:center}
.member img{width:110px;height:110px;border-radius:50%;object-fit:cover;margin:0 auto 14px}
.member h3{font-size:1.02rem}.member p{font-size:.85rem;color:var(--mute);margin-top:4px}
/* process + faq */
#process{background:var(--ink)}#process h2,#process h3{color:#fff}#process .sec-head p{color:#9fb2c8}
.steps{list-style:none;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:20px;counter-reset:s}
.steps li{counter-increment:s;background:var(--ink2);border-radius:var(--r);padding:26px;color:#cfdbe8}
.steps li::before{content:counter(s);display:grid;place-items:center;width:38px;height:38px;border-radius:50%;background:var(--teal);color:#042a26;font:800 1rem system-ui,sans-serif;margin-bottom:14px}
.steps h3{font-size:1.1rem;margin-bottom:6px}
.faq{max-width:780px}
.faq details{background:#fff;border:1px solid var(--line);border-radius:12px;padding:16px 20px;margin-bottom:12px}
.faq summary{cursor:pointer;font-weight:600;color:var(--ink)}.faq p{margin-top:10px;color:var(--mute)}
.fpage{display:none}.fpage.on{display:block;animation:fin .35s}
@keyframes fin{from{opacity:0;transform:translateX(24px)}to{opacity:1;transform:none}}
.fnav{display:flex;align-items:center;gap:16px;margin-top:18px}
.fnav>button{width:42px;height:42px;border-radius:50%;border:1.5px solid var(--ink);background:#fff;color:var(--ink);font-size:1.1rem;cursor:pointer}
.fnav>button:hover{background:var(--ink);color:#fff}
.fdots{display:flex}.fdots button{position:relative;width:32px;height:32px;border:0;padding:0;background:none;cursor:pointer}.fdots button::before{content:"";position:absolute;top:50%;left:50%;width:11px;height:11px;transform:translate(-50%,-50%);border-radius:9px;background:#c5ccc0;transition:width .25s}.fdots button.on::before{background:var(--teal);width:26px}
/* contact */
.contact{display:grid;grid-template-columns:1fr 1.2fr;gap:50px}
.contact ul{list-style:none;padding:0;margin-top:22px;display:grid;gap:14px}.contact b{display:block;color:var(--ink)}
form{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:28px;display:grid;gap:14px}
input,textarea{width:100%;font:inherit;padding:13px 14px;border:1px solid var(--line);border-radius:10px;background:var(--paper)}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
#msg{display:none;padding:12px 14px;border-radius:10px;font-weight:600}.ok{background:#dcf7ee;color:#0a6b4f}.err{background:#fde3e3;color:#a02525}
footer.main{background:#06121f;color:#9fb2c8;padding:48px 0 22px;font-size:.93rem}
footer.main .cols{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:30px}
footer.main h3{color:#fff;font-size:1.05rem;margin-bottom:10px}footer.main a{color:#c9d6e4}
.copy{border-top:1px solid #16293f;margin-top:30px;padding-top:18px;text-align:center}
@media(max-width:860px){
 section{padding:60px 0}.burger{display:block}
 nav{display:none;position:absolute;top:66px;left:0;right:0;background:var(--ink);padding:14px 5%}nav.open{display:block}
 nav ul{flex-direction:column;align-items:flex-start;gap:12px}.dd>ul{position:static;display:none;box-shadow:none;padding-left:12px;min-width:0}
 .ceo,.contact{grid-template-columns:1fr}.ceo img{margin:0 auto}.row2{grid-template-columns:1fr}
 .btn.ghost{margin:10px 0 0}
}
@media(prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important}}
.lang>a{border:1.5px solid rgba(255,255,255,.45);border-radius:999px;padding:4px 14px!important;font-size:.85rem!important}.lang>ul{min-width:150px}
</style>
<meta name="google-site-verification" content="R4jCdS-O2rROt4fIzxRjoEinKh966iCccyYgF6Dfl88" />
</head>
<body>

<header class="top">
 <div class="wrap">
  <a class="logo" href="/">Kode<span>Path</span></a>
  <button class="burger" aria-label="Open menu" aria-expanded="false">&#9776;</button>
  <nav aria-label="Main">
   <ul>
    <li><a href="/">Home</a></li>
    <li class="dd"><a href="#services">Services</a>
     <ul><?php foreach($services as $s): ?><li><a href="<?= $s[1] ?>"><?= $e($s[0]) ?></a></li><?php endforeach; ?></ul>
    </li>
    <li><a href="about-us.html">About us</a></li>
    <li><a href="#contact">Contact</a></li>
    <li class="dd lang"><a href="#" aria-haspopup="true">EN</a><ul><li><a href="/" hreflang="en" lang="en" aria-current="true">English</a></li><li><a href="/ar/" hreflang="ar" lang="ar">العربية</a></li><li><a href="/ur/" hreflang="ur" lang="ur">اردو</a></li><li><a href="/ml/" hreflang="ml" lang="ml">മലയാളം</a></li></ul></li>
   </ul>
  </nav>
 </div>
</header>

<main>
<section id="hero" aria-label="Featured services">
 <?php foreach($slides as $i=>$s): ?>
 <div class="slide<?= $i==0?' on':'' ?>" <?= $i==0 ? 'style="background-image:url(\''.$s[2].'\')"' : 'data-bg="'.$s[2].'"' ?>>
  <div class="wrap">
   <<?= $i==0?'h1':'h2' ?>><?= $e($s[0]) ?></<?= $i==0?'h1':'h2' ?>>
   <p><?= $e($s[1]) ?></p>
   <a class="btn" href="#contact">Get a free quote</a><a class="btn ghost" href="<?= $s[3] ?>">Explore <?= $e($s[4]) ?></a>
  </div>
 </div>
 <?php endforeach; ?>
 <div class="dots"><?php foreach($slides as $i=>$s): ?><button aria-label="Show slide <?= $i+1 ?>"<?= $i==0?' class="on"':'' ?>></button><?php endforeach; ?></div>
</section>

<div class="trust"><div class="wrap">
 <span><b>12 services</b> under one roof</span><span><b>Dubai-based</b> team</span><span><b>Fast replies</b> via WhatsApp and chat</span><span><b>Custom-built</b> not templated</span>
</div></div>

<section id="why" style="padding:56px 0 0"><div class="wrap"><div class="sec-head" style="max-width:760px;margin-bottom:0"><h2>Technology partner for small businesses in the UAE and USA</h2>
<p>KodePath is a Dubai-based team that builds <a href="webservices.html">business websites</a>, <a href="mobileappdevelopmentservices.html">mobile apps</a> and <a href="PHPMYSQLservices.html">custom PHP and MySQL systems</a>, then keeps them running with <a href="ITsupportservices.html">IT support</a> and <a href="itandcyberservices.html">cybersecurity</a>. We also help you get found with <a href="contentservices.html">SEO content</a> and <a href="socialmediaservices.html">social media management</a>. Clear scope, clear prices and fast pages, from your first message to launch.</p></div></div></section>

<section id="services">
 <div class="wrap">
  <div class="sec-head"><h2>What we build and run for you</h2><p>From your first website to ongoing IT support, pick one service or combine several.</p></div>
  <div class="grid">
   <?php foreach($services as $s): ?>
   <a class="card" href="<?= $s[1] ?>"<?= $s[3] ? ' data-bg="'.$s[3].'"' : '' ?>>
    <div><h3><?= $e($s[0]) ?></h3><p><?= $e($s[2]) ?></p><em>Read more</em></div>
   </a>
   <?php endforeach; ?>
  </div>
 </div>
</section>

<section id="ceo">
 <div class="wrap ceo">
  <div>
   <div class="sec-head" style="margin-bottom:0"><h2>A message from our CEO</h2></div>
   <p>Welcome to KodePath. Our vision is simple: top-notch web design, development and digital solutions that move your business forward. We take the time to understand what you need and turn it into digital experiences that work.</p>
   <p>We build long-term relationships through dependable service and continuous support. Thank you for trusting us with your projects. We are committed to exceeding your expectations.</p>
   <p><strong>Mazhar Iqbal Rana</strong>, CEO</p>
  </div>
  <img src="Mazhar.jpg" alt="Mazhar Iqbal Rana, CEO of KodePath" width="380" height="380" loading="lazy">
 </div>
</section>

<section id="team">
 <div class="wrap">
  <div class="sec-head"><h2>Meet the team</h2><p>Developers, marketers and support specialists who work on your project.</p></div>
  <div class="team">
   <?php foreach($team as $m): ?>
   <article class="member"><img src="<?= $m[2] ?>" alt="<?= $e($m[0]) ?>" width="110" height="110" loading="lazy"><h3><?= $e($m[0]) ?></h3><p><?= $e($m[1]) ?></p></article>
   <?php endforeach; ?>
  </div>
 </div>
</section>

<section id="process">
 <div class="wrap">
  <div class="sec-head"><h2>How we work</h2><p>A simple process from first message to launch and beyond.</p></div>
  <ol class="steps">
   <?php foreach($steps as $st): ?><li><h3><?= $e($st[0]) ?></h3><p><?= $e($st[1]) ?></p></li><?php endforeach; ?>
  </ol>
 </div>
</section>

<section id="faq">
 <div class="wrap">
  <div class="sec-head"><h2>Questions we often get</h2><p>Browse the answers, or ask us directly if yours isn't here.</p></div>
  <div class="faq" aria-live="polite">
   <?php foreach(array_chunk($faq,5) as $pi=>$page): ?>
   <div class="fpage<?= $pi==0?' on':'' ?>">
    <?php foreach($page as $q): ?><details><summary><?= $e($q[0]) ?></summary><p><?= $e($q[1]) ?></p></details><?php endforeach; ?>
   </div>
   <?php endforeach; ?>
  </div>
  <?php if(count($faq)>5): ?><div class="fnav">
   <button type="button" class="fprev" aria-label="Previous questions">&#8592;</button>
   <span class="fdots"><?php foreach(array_chunk($faq,5) as $pi=>$p): ?><button type="button" aria-label="Page <?= $pi+1 ?>"<?= $pi==0?' class="on"':'' ?>></button><?php endforeach; ?></span>
   <button type="button" class="fnext" aria-label="Next questions">&#8594;</button>
  </div><?php endif; ?>
 </div>
</section>

<section id="contact">
 <div class="wrap contact">
  <div>
   <div class="sec-head" style="margin-bottom:0"><h2>Tell us what you need</h2><p>We reply quickly with a clear plan and price.</p></div>
   <ul>
    <li><b>Service coverage</b>UAE and remote international clients</li>
    <li><b>WhatsApp</b><a href="https://wa.me/971551746782">+971 55 1746782</a></li>
    <li><b>Email</b><a href="mailto:support@kodepath.online">support@kodepath.online</a></li>
   </ul>
  </div>
  <form id="contactForm" method="post">
   <div id="msg" role="status"></div>
   <div class="row2"><input name="name" placeholder="Your name" aria-label="Your name" required><input type="email" name="email" placeholder="Your email" aria-label="Your email" required></div>
   <input name="subject" placeholder="Subject" aria-label="Subject" required>
   <textarea name="message" rows="5" placeholder="How can we help?" aria-label="Message" required></textarea>
   <button class="btn" type="submit">Send message</button>
  </form>
 </div>
</section>
</main>

<footer class="main">
 <div class="wrap">
  <div class="cols">
   <div><h3>KodePath</h3><p>A Dubai tech company building software, brands and IT systems that help your business grow.</p></div>
   <div><h3>Contact</h3><p>UAE · Remote services internationally<br><a href="https://wa.me/971551746782">+971 55 1746782</a><br>support@kodepath.online<br><a href="https://www.google.com/maps?cid=12960679191329898663" target="_blank" rel="noopener noreferrer">KodePath on Google Maps</a></p></div>
   
   
<div>
  <h3>Popular services</h3>
  <p>
    <a href="webservices.html">Website Development</a><br>
    <a href="mobileappdevelopmentservices.html">Mobile Apps</a><br>
    <a href="ITsupportservices.html">IT Support</a>
  </p>
</div>

<div>
  <h3>Legal</h3>
  <p><a href="/privacy-policy.html">Privacy Policy</a><br><a href="/terms-of-service.html">Terms of Service</a></p>
  <p>
    <a href="/amazon-affiliate-disclosure.html">
      Amazon Affiliate Disclosure
    </a>
  </p>
</div>

  </div>
  
<p style="margin-top:20px;">
  <strong>Amazon Affiliate Disclosure:</strong>
  As an Amazon Associate I earn from qualifying purchases.
  We may earn commissions from qualifying purchases made
  through affiliate links, at no additional cost to you.
  <a href="/amazon-affiliate-disclosure.html">
    Read our full disclosure.
  </a>
</p>

<p class="copy">
  &copy; <?= date('Y') ?> KodePath. All rights reserved.
</p>

 </div>
</footer>

<script>
(function(){
 var d=document;
 // mobile menu + dropdown
 var b=d.querySelector('.burger'),n=d.querySelector('nav');
 b.onclick=function(){var o=n.classList.toggle('open');b.setAttribute('aria-expanded',o)};
 d.querySelectorAll('.dd>a').forEach(function(t){t.onclick=function(e){if(innerWidth<=860){e.preventDefault();var u=t.nextElementSibling;u.style.display=u.style.display=='flex'?'none':'flex'}}});
 // hero slider
 var s=d.querySelectorAll('.slide'),dt=d.querySelectorAll('.dots button'),i=0,t;
 function go(k){s[i].classList.remove('on');dt[i].classList.remove('on');i=(k+s.length)%s.length;
  var x=s[i];if(x.dataset.bg){x.style.backgroundImage="url('"+x.dataset.bg+"')";delete x.dataset.bg}
  x.classList.add('on');dt[i].classList.add('on')}
 function play(){clearInterval(t);/* Keep the hero stable; visitors can choose slides manually. */}
 dt.forEach(function(el,k){el.onclick=function(){go(k);play()}});play();
 // faq pages
 var fp=d.querySelectorAll('.fpage'),fd=d.querySelectorAll('.fdots button'),fi=0;
 function fgo(k){fp[fi].classList.remove('on');fd[fi].classList.remove('on');fi=(k+fp.length)%fp.length;fp[fi].classList.add('on');fd[fi].classList.add('on')}
 var fv=d.querySelector('.fprev');if(fv){fv.onclick=function(){fgo(fi-1)};d.querySelector('.fnext').onclick=function(){fgo(fi+1)}}
 fd.forEach(function(el,k){el.onclick=function(){fgo(k)}});
 // lazy backgrounds for service cards
 var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){var c=e.target;c.style.backgroundImage="url('"+c.dataset.bg+"')";io.unobserve(c)}})},{rootMargin:'250px'});
 d.querySelectorAll('.card[data-bg]').forEach(function(c){io.observe(c)});
 // contact form
 var f=d.getElementById('contactForm'),m=d.getElementById('msg');
 f.onsubmit=function(e){e.preventDefault();m.style.display='none';
  fetch('send_email.php',{method:'POST',body:new FormData(f)}).then(function(r){return r.json()}).then(function(r){
   m.className=r.status==='success'?'ok':'err';m.textContent=r.message;m.style.display='block';if(r.status==='success')f.reset()
  }).catch(function(){m.className='err';m.textContent='Something went wrong. Please try again or message us on WhatsApp.';m.style.display='block'})};
 // third-party scripts load after the page is interactive, so they never block rendering
 function late(){
  if(late.d)return;late.d=1;
  var g=d.createElement('script');g.async=1;g.src='https://www.googletagmanager.com/gtag/js?id=G-EY3EWHDF6M';d.head.appendChild(g);
  window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','G-EY3EWHDF6M');
  var a=d.createElement('script');a.async=1;a.src='https://analytics.ahrefs.com/analytics.js';a.setAttribute('data-key','mJCSqnUxpyFaKVXgt+ymGw');d.head.appendChild(a);
 }
 ['scroll','pointerdown','keydown'].forEach(function(ev){addEventListener(ev,late,{once:true,passive:true})});
 addEventListener('load',function(){setTimeout(late,3500)});
})();
</script>
<script src="/assets/kp-chat.js" defer></script>
<script>if(navigator.sendBeacon){navigator.sendBeacon('/api/view.php',new URLSearchParams({path:location.pathname,referrer:document.referrer,utm_source:new URLSearchParams(location.search).get('utm_source')||'',utm_medium:new URLSearchParams(location.search).get('utm_medium')||'',utm_campaign:new URLSearchParams(location.search).get('utm_campaign')||'',paid:new URLSearchParams(location.search).has('gclid')?'1':''}));}</script>
</body>
</html>