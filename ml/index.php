<?php
$base = 'https://kodepath.online';
$path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$canonical = $base . htmlspecialchars($path, ENT_QUOTES);

// img = background image for the card (set to null for a plain gradient). Swap in any image you like.
$services = [
 ['വെബ്സൈറ്റ് ഡെവലപ്മെന്റ്','webservices.html','വേർഡ്പ്രസ്, ഷോപ്പിഫൈ അല്ലെങ്കിൽ കസ്റ്റം കോഡിൽ വേഗതയുള്ള വെബ്സൈറ്റുകൾ — അന്വേഷണങ്ങളും വിൽപ്പനയും കൊണ്ടുവരുന്നവ.','/img/art/card-web.jpg'],
 ['ബ്രാൻഡ് ഐഡന്റിറ്റി','brandservices.html','വ്യക്തമായ ലോഗോ, നിറങ്ങൾ, ശൈലി — നിങ്ങളുടെ ബിസിനസ്സ് പ്രൊഫഷണലും ഓർമ്മയിൽ നിൽക്കുന്നതുമാക്കാൻ.','/img/art/card-brand.jpg'],
 ['കണ്ടന്റ് റൈറ്റിംഗ്','contentservices.html','ഗൂഗിളിൽ റാങ്ക് ചെയ്യുകയും സന്ദർശകരെ ബോധ്യപ്പെടുത്തുകയും ചെയ്യുന്ന വെബ്സൈറ്റ് കോപ്പി, ബ്ലോഗ്, പ്രൊഡക്റ്റ് വിവരണങ്ങൾ.','/img/art/card-content.jpg'],
 ['സോഷ്യൽ മീഡിയ മാർക്കറ്റിംഗ്','socialmediaservices.html','സ്ഥിരമായ കണ്ടന്റ്, സജീവ പേജുകൾ, ടാർഗെറ്റഡ് പരസ്യങ്ങൾ — ഫോളോവേഴ്സിനെ അന്വേഷണങ്ങളാക്കി മാറ്റുന്നു.','/img/art/card-social.jpg'],
 ['വെർച്വൽ അസിസ്റ്റന്റ് & അഡ്മിൻ സപ്പോർട്ട്','vaservices.html','ഇമെയിൽ, ഷെഡ്യൂളിംഗ്, ഡാറ്റ എൻട്രി, ഗവേഷണം — വിശ്വസ്തനായ റിമോട്ട് അസിസ്റ്റന്റിനെ ഏൽപ്പിക്കൂ.','/img/art/card-va.jpg'],
 ['ഗ്രാഫിക് ഡിസൈനിംഗ്','graphicdesignservices.html','എല്ലായിടത്തും നിങ്ങളുടെ ബ്രാൻഡ് ഒരുപോലെ നിർത്തുന്ന വൃത്തിയുള്ള, പ്രൊഫഷണൽ ഡിസൈനുകൾ.','/img/art/card-graphic.jpg'],
 ['ഐടി & സൈബർ സുരക്ഷ','itandcyberservices.html','വലിയ കമ്പനികളുടെ ചെലവില്ലാതെ നിങ്ങളുടെ ഡാറ്റ, ഉപകരണങ്ങൾ, നെറ്റ്വർക്ക് എന്നിവയ്ക്ക് പ്രായോഗിക സംരക്ഷണം.','/img/art/card-cyber.jpg'],
 ['ഡാറ്റ സയൻസ്','datascience.html','വ്യക്തമായ ഡാഷ്ബോർഡുകൾ, റിപ്പോർട്ടുകൾ, പ്രവചനങ്ങൾ — നിങ്ങളുടെ ബിസിനസ്സിൽ എന്താണ് ഫലിക്കുന്നതെന്ന് അറിയൂ.','/img/art/card-data.jpg'],
 ['സിസിടിവി ഇൻസ്റ്റാളേഷൻ','cctvservices.html','പ്രധാന ഇടങ്ങൾ ഉൾക്കൊള്ളുന്ന, നിങ്ങളുടെ ഫോണിൽ കാണാവുന്ന ക്യാമറ സംവിധാനം ഞങ്ങൾ ആസൂത്രണം ചെയ്ത് സ്ഥാപിച്ച് പരിപാലിക്കുന്നു.','/img/art/card-cctv.jpg'],
 ['PHP/MySQL ഡെവലപ്മെന്റ്','PHPMYSQLservices.html','നിങ്ങളുടെ ബിസിനസ്സ് പ്രവർത്തിക്കുന്ന രീതിക്കനുസരിച്ച് നിർമ്മിച്ച മാനേജ്മെന്റ് സിസ്റ്റങ്ങൾ, പോർട്ടലുകൾ, ഡാഷ്ബോർഡുകൾ.','/img/art/card-php.jpg'],
 ['ഐടി സപ്പോർട്ട്','ITsupportservices.html','നിങ്ങളുടെ കമ്പ്യൂട്ടറുകളും നെറ്റ്വർക്കും സോഫ്റ്റ്വെയറും പ്രവർത്തിക്കാൻ വേഗത്തിലുള്ള പരിഹാരവും മുൻകരുതൽ പരിപാലനവും.','/img/art/card-it.jpg'],
 ['മൊബൈൽ ആപ്പ് ഡെവലപ്മെന്റ്','mobileappdevelopmentservices.html','ഉപയോഗിക്കാൻ എളുപ്പമുള്ള, സുരക്ഷിതമായ, നിങ്ങളുടെ ബിസിനസ്സിനൊപ്പം വളരാൻ തയ്യാറായ iOS, ആൻഡ്രോയിഡ് ആപ്പുകൾ.','/img/art/card-mobile.jpg'],
];
$slides = [
 ['ദുബായിൽ വെബ്സൈറ്റ് & വെബ് ആപ്പ് ഡെവലപ്മെന്റ്','യുഎഇയിലെയും യുഎസിലെയും ബിസിനസ്സുകൾക്ക് വേഗതയുള്ള, മൊബൈൽ-ഫ്രണ്ട്ലി വെബ്സൈറ്റുകൾ, ഓൺലൈൻ ഷോപ്പുകൾ, കസ്റ്റം വെബ് ആപ്പുകൾ.','/img/art/hero-web.jpg','webservices.html','വെബ്സൈറ്റ് ഡെവലപ്മെന്റ് സേവനങ്ങൾ'],
 ['മൊബൈൽ ആപ്പ് ഡെവലപ്മെന്റ്','നിങ്ങളുടെ ഉപയോക്താക്കൾ ഇഷ്ടപ്പെടുന്ന വേഗതയേറിയ, എളുപ്പമുള്ള iOS, ആൻഡ്രോയിഡ് ആപ്പുകൾ.','/img/art/hero-mobile.jpg','mobileappdevelopmentservices.html','മൊബൈൽ ആപ്പ് സേവനങ്ങൾ'],
 ['SEO & ഡിജിറ്റൽ മാർക്കറ്റിംഗ്','സെർച്ചിൽ ദൃശ്യമാകൂ, ശരിയായ സന്ദർശകരെ ആകർഷിച്ച് സ്ഥിരമായ വളർച്ചയാക്കൂ.','/img/art/hero-seo.jpg','socialmediaservices.html','മാർക്കറ്റിംഗ്, SEO സേവനങ്ങൾ'],
 ['ഐടി സപ്പോർട്ട്','നെറ്റ്വർക്ക് സജ്ജീകരണം, മെയിന്റനൻസ്, തുടർച്ചയായ സപ്പോർട്ട് — നിങ്ങൾ ജോലിയിൽ ശ്രദ്ധിക്കൂ.','/img/art/hero-it.jpg','ITsupportservices.html','ഐടി സപ്പോർട്ട് സേവനങ്ങൾ'],
 ['ബ്രാൻഡ് ഐഡന്റിറ്റി','നിങ്ങളുടെ ഉപഭോക്താക്കൾ ഓർക്കുന്ന ശബ്ദവും രൂപവും.','/img/art/hero-brand.jpg','brandservices.html','ബ്രാൻഡിംഗ് സേവനങ്ങൾ'],
];
$team = [
 ['മുഹമ്മദ് നിസാർ','കോർ ഐടി സപ്പോർട്ട് മാനേജർ · നെറ്റ്വർക്കിംഗ് വിദഗ്ധൻ','/nisar.jpg'],
 ['റബീഅ മാലിക്','കണ്ടന്റ് മാനേജർ · മാർക്കറ്റിംഗ് ഹെഡ് · SEO വിദഗ്ധ','/rabeea.jpg'],
 ['മുഹമ്മദ് തുഹ','ഫുൾ സ്റ്റാക്ക് വെബ് ഡെവലപ്പർ · സോഫ്റ്റ്വെയർ എഞ്ചിനീയർ','/tuaha.jpg'],
 ['ബിലാൽ അഹമ്മദ്','ലീഡ് ഡെവലപ്പർ · ബാക്കെൻഡ് സിസ്റ്റംസ് ആർക്കിടെക്റ്റ്','/bilal.jpg'],
 ['മാവ്ര ആസിം','സോഷ്യൽ മീഡിയ മാനേജർ · ഡിജിറ്റൽ മാർക്കറ്റിംഗ് വിദഗ്ധ','/mawra.jpg'],
 ['മുഹമ്മദ് മജീദ്','സെയിൽസ് ഹെഡ് · പ്രോജക്റ്റ് മാനേജർ','/majid.jpg'],
 ['ഷവൈസ് ആമിർ','ചീഫ് അക്കൗണ്ട്സ് മാനേജർ · ഫിനാൻഷ്യൽ സോഫ്റ്റ്വെയർ വിദഗ്ധൻ','/shawaiz.jpg'],
];
$steps = [
 ['സംസാരിക്കുക','വാട്സ്ആപ്പ്, ഇമെയിൽ, താഴെയുള്ള ഫോം വഴി ആവശ്യം അറിയിക്കൂ.'],
 ['പ്ലാൻ','ജോലി തുടങ്ങും മുമ്പ് പരിധിയും സമയവും വിലയും ഉറപ്പിക്കുന്നു.'],
 ['നിർമ്മിക്കുക','ഘട്ടം ഘട്ടമായി കൈമാറുകയും പുരോഗതി പങ്കിടുകയും ചെയ്യുന്നു.'],
 ['ലോഞ്ചും സപ്പോർട്ടും','ലോഞ്ച് ചെയ്ത് കൈമാറി, സഹായത്തിന് ലഭ്യമായിരിക്കും.'],
];
$faq = [
 ['ഒരു പ്രോജക്റ്റിന് എത്ര സമയം എടുക്കും?','പരിധിയെ ആശ്രയിച്ചിരിക്കും. ലളിത ബിസിനസ് വെബ്സൈറ്റ് കസ്റ്റം സിസ്റ്റത്തെക്കാൾ വേഗം തീരും. സമയക്രമം ക്വോട്ടിൽ അറിയിക്കും.'],
 ['പല സേവനങ്ങൾ ഒരുമിച്ച് എടുക്കാമോ?','അതെ. പലരും വെബ്സൈറ്റ്, ബ്രാൻഡിംഗ്, SEO, ഐടി സപ്പോർട്ട് എന്നിവ ഒരു പ്ലാനിൽ എടുക്കുന്നു.'],
 ['ലോഞ്ചിനു ശേഷം സപ്പോർട്ട് തരുമോ?','അതെ. മെയിന്റനൻസ്, അപ്ഡേറ്റ്, ഐടി സപ്പോർട്ട് — റിമോട്ടായും ഓൺ-സൈറ്റായും.'],
 ['ക്വോട്ട് എങ്ങനെ ലഭിക്കും?','കോൺടാക്ട് ഫോമിലോ വാട്സ്ആപ്പിലോ ആവശ്യങ്ങൾ അയക്കൂ. വ്യക്തമായ പ്ലാനും വിലയും ഞങ്ങൾ മറുപടി നൽകും.'],
 ['ദുബായ്ക്ക് പുറത്തുള്ള ക്ലയന്റുകളുമായി പ്രവർത്തിക്കുമോ?','അതെ. മിക്ക ജോലികളും റിമോട്ടായി ചെയ്യാം; വാട്സ്ആപ്പ്, ഇമെയിൽ, കോൾ വഴി ബന്ധപ്പെടാം.'],
];
$e = fn($s) => htmlspecialchars($s, ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="ml">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ദുബായിലും യുഎസിലും വെബ്സൈറ്റ്, മൊബൈൽ ആപ്പ്, ഐടി സേവനങ്ങൾ | KodePath</title>
<meta name="description" content="KodePath വെബ്സൈറ്റുകൾ, മൊബൈൽ ആപ്പുകൾ, കസ്റ്റം PHP സിസ്റ്റങ്ങൾ എന്നിവ നിർമ്മിക്കുകയും യുഎഇയിലെയും യുഎസിലെയും ചെറുകിട ബിസിനസ്സുകൾക്ക് ബ്രാൻഡിംഗ്, SEO, ഐടി സപ്പോർട്ട്, സൈബർ സുരക്ഷ നൽകുകയും ചെയ്യുന്നു.">
<meta name="keywords" content="web development Dubai, mobile app development, SEO services, digital marketing, brand identity, IT support, cybersecurity, PHP MySQL, KodePath">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta name="theme-color" content="#0b1d33">
<meta name="p:domain_verify" content="986ac5bf3938d548e84403ff54987a4c">
<link rel="canonical" href="<?= $canonical ?>">
<link rel="alternate" hreflang="en" href="<?= $base ?>/">
<link rel="alternate" hreflang="ar" href="<?= $base ?>/ar/">
<link rel="alternate" hreflang="ur" href="<?= $base ?>/ur/">
<link rel="alternate" hreflang="ml" href="<?= $base ?>/ml/">
<link rel="alternate" hreflang="x-default" href="<?= $base ?>/">/">
<meta property="og:type" content="website">
<meta property="og:locale" content="ml_IN">
<meta property="og:site_name" content="KodePath">
<meta property="og:title" content="വെബ്സൈറ്റ്, മൊബൈൽ ആപ്പ്, ഐടി സേവനങ്ങൾ | KodePath">
<meta property="og:description" content="വെബ്സൈറ്റുകൾ, ആപ്പുകൾ, SEO, ബ്രാൻഡിംഗ്, ഐടി സപ്പോർട്ട് — നിങ്ങളുടെ ബിസിനസ് വളർത്താൻ.">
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
[lang=ml] body,[lang=ml] h1,[lang=ml] h2,[lang=ml] h3{font-family:"Noto Sans Malayalam","Nirmala UI",Kartika,Manjari,system-ui,sans-serif;letter-spacing:0}[lang=ml] body{line-height:1.85}
</style>
<meta name="google-site-verification" content="R4jCdS-O2rROt4fIzxRjoEinKh966iCccyYgF6Dfl88" />
</head>
<body>

<header class="top">
 <div class="wrap">
  <a class="logo" href="/ml/">Kode<span>Path</span></a>
  <button class="burger" aria-label="മെനു തുറക്കുക" aria-expanded="false">&#9776;</button>
  <nav aria-label="Main">
   <ul>
    <li><a href="/ml/">ഹോം</a></li>
    <li class="dd"><a href="#services">സേവനങ്ങൾ</a>
     <ul><?php foreach($services as $s): ?><li><a href="<?= $s[1] ?>"><?= $e($s[0]) ?></a></li><?php endforeach; ?></ul>
    </li>
    <li><a href="about-us.html">ഞങ്ങളെക്കുറിച്ച്</a></li>
    <li><a href="#contact">ബന്ധപ്പെടുക</a></li>
    <li class="dd lang"><a href="#" aria-haspopup="true">ML</a><ul><li><a href="/" hreflang="en" lang="en">English</a></li><li><a href="/ar/" hreflang="ar" lang="ar">العربية</a></li><li><a href="/ur/" hreflang="ur" lang="ur">اردو</a></li><li><a href="/ml/" hreflang="ml" lang="ml" aria-current="true">മലയാളം</a></li></ul></li>
   </ul>
  </nav>
 </div>
</header>

<main>
<section id="hero" aria-label="പ്രധാന സേവനങ്ങൾ">
 <?php foreach($slides as $i=>$s): ?>
 <div class="slide<?= $i==0?' on':'' ?>" <?= $i==0 ? 'style="background-image:url(\''.$s[2].'\')"' : 'data-bg="'.$s[2].'"' ?>>
  <div class="wrap">
   <<?= $i==0?'h1':'h2' ?>><?= $e($s[0]) ?></<?= $i==0?'h1':'h2' ?>>
   <p><?= $e($s[1]) ?></p>
   <a class="btn" href="#contact">സൗജന്യ ക്വോട്ട് നേടുക</a><a class="btn ghost" href="<?= $s[3] ?>">കാണുക: <?= $e($s[4]) ?></a>
  </div>
 </div>
 <?php endforeach; ?>
 <div class="dots"><?php foreach($slides as $i=>$s): ?><button aria-label="സ്ലൈഡ് കാണിക്കുക <?= $i+1 ?>"<?= $i==0?' class="on"':'' ?>></button><?php endforeach; ?></div>
</section>

<div class="trust"><div class="wrap">
 <span><b>12 സേവനങ്ങൾ</b> ഒരു കുടക്കീഴിൽ</span><span><b>ദുബായ് ആസ്ഥാനമായ</b> ടീം</span><span><b>വേഗത്തിലുള്ള മറുപടി</b> വാട്സ്ആപ്പ്, ചാറ്റ് വഴി</span><span><b>കസ്റ്റം നിർമ്മിതം</b>, ടെംപ്ലേറ്റല്ല</span>
</div></div>

<section id="why" style="padding:56px 0 0"><div class="wrap"><div class="sec-head" style="max-width:760px;margin-bottom:0"><h2>യുഎഇയിലെയും യുഎസിലെയും ചെറുകിട ബിസിനസ്സുകളുടെ ടെക്നോളജി പങ്കാളി</h2>
<p>ദുബായ് ആസ്ഥാനമായ KodePath ടീം <a href="webservices.html">ബിസിനസ് വെബ്സൈറ്റുകൾ</a>, <a href="mobileappdevelopmentservices.html">മൊബൈൽ ആപ്പുകൾ</a>, <a href="PHPMYSQLservices.html">കസ്റ്റം PHP, MySQL സിസ്റ്റങ്ങൾ</a> എന്നിവ നിർമ്മിക്കുകയും <a href="ITsupportservices.html">ഐടി സപ്പോർട്ട്</a>, <a href="itandcyberservices.html">സൈബർ സുരക്ഷ</a> എന്നിവയിലൂടെ അവ പ്രവർത്തിപ്പിക്കുകയും ചെയ്യുന്നു. <a href="contentservices.html">SEO കണ്ടന്റ്</a>, <a href="socialmediaservices.html">സോഷ്യൽ മീഡിയ മാനേജ്മെന്റ്</a> എന്നിവയിലൂടെ നിങ്ങളെ കണ്ടെത്താനും സഹായിക്കുന്നു. വ്യക്തമായ പരിധിയും വിലയും വേഗതയുള്ള പേജുകളും — ആദ്യ സന്ദേശം മുതൽ ലോഞ്ച് വരെ.</p></div></div></section>

<section id="services">
 <div class="wrap">
  <div class="sec-head"><h2>ഞങ്ങൾ നിങ്ങൾക്കായി നിർമ്മിക്കുകയും നടത്തുകയും ചെയ്യുന്നത്</h2><p>ആദ്യ വെബ്സൈറ്റ് മുതൽ തുടർച്ചയായ ഐടി സപ്പോർട്ട് വരെ — ഒരു സേവനം തിരഞ്ഞെടുക്കൂ അല്ലെങ്കിൽ പലതും ചേർക്കൂ.</p></div>
  <div class="grid">
   <?php foreach($services as $s): ?>
   <a class="card" href="<?= $s[1] ?>"<?= $s[3] ? ' data-bg="'.$s[3].'"' : '' ?>>
    <div><h3><?= $e($s[0]) ?></h3><p><?= $e($s[2]) ?></p><em>കൂടുതൽ വായിക്കുക</em></div>
   </a>
   <?php endforeach; ?>
  </div>
 </div>
</section>

<section id="ceo">
 <div class="wrap ceo">
  <div>
   <div class="sec-head" style="margin-bottom:0"><h2>സിഇഒയുടെ സന്ദേശം</h2></div>
   <p>KodePath-ലേക്ക് സ്വാഗതം. ഞങ്ങളുടെ കാഴ്ചപ്പാട് ലളിതമാണ്: നിങ്ങളുടെ ബിസിനസ്സിനെ മുന്നോട്ട് നയിക്കുന്ന മികച്ച വെബ് ഡിസൈൻ, ഡെവലപ്മെന്റ്, ഡിജിറ്റൽ പരിഹാരങ്ങൾ. നിങ്ങളുടെ ആവശ്യം മനസ്സിലാക്കാൻ സമയമെടുത്ത് യഥാർത്ഥത്തിൽ പ്രവർത്തിക്കുന്ന ഡിജിറ്റൽ അനുഭവമാക്കി ഞങ്ങൾ മാറ്റുന്നു.</p>
   <p>വിശ്വസനീയ സേവനത്തിലൂടെയും തുടർച്ചയായ സപ്പോർട്ടിലൂടെയും ദീർഘകാല ബന്ധങ്ങൾ ഞങ്ങൾ വളർത്തുന്നു. പ്രോജക്റ്റുകൾ ഞങ്ങളെ ഏൽപ്പിച്ചതിന് നന്ദി; നിങ്ങളുടെ പ്രതീക്ഷകൾക്കപ്പുറം പോകാൻ ഞങ്ങൾ പ്രതിജ്ഞാബദ്ധരാണ്.</p>
   <p><strong>മസ്ഹർ ഇഖ്ബാൽ റാണ</strong>, സിഇഒ</p>
  </div>
  <img src="/Mazhar.jpg" alt="മസ്ഹർ ഇഖ്ബാൽ റാണ, KodePath-ന്റെ സിഇഒ" width="380" height="380" loading="lazy">
 </div>
</section>

<section id="team">
 <div class="wrap">
  <div class="sec-head"><h2>ടീമിനെ പരിചയപ്പെടൂ</h2><p>നിങ്ങളുടെ പ്രോജക്റ്റിൽ പ്രവർത്തിക്കുന്ന ഡെവലപ്പർമാരും മാർക്കറ്റർമാരും സപ്പോർട്ട് വിദഗ്ധരും.</p></div>
  <div class="team">
   <?php foreach($team as $m): ?>
   <article class="member"><img src="<?= $m[2] ?>" alt="<?= $e($m[0]) ?>" width="110" height="110" loading="lazy"><h3><?= $e($m[0]) ?></h3><p><?= $e($m[1]) ?></p></article>
   <?php endforeach; ?>
  </div>
 </div>
</section>

<section id="process">
 <div class="wrap">
  <div class="sec-head"><h2>ഞങ്ങൾ പ്രവർത്തിക്കുന്ന വിധം</h2><p>ആദ്യ സന്ദേശം മുതൽ ലോഞ്ചും അതിനു ശേഷവും ലളിതമായ പ്രക്രിയ.</p></div>
  <ol class="steps">
   <?php foreach($steps as $st): ?><li><h3><?= $e($st[0]) ?></h3><p><?= $e($st[1]) ?></p></li><?php endforeach; ?>
  </ol>
 </div>
</section>

<section id="faq">
 <div class="wrap">
  <div class="sec-head"><h2>പതിവ് ചോദ്യങ്ങൾ</h2><p>ഉത്തരങ്ങൾ നോക്കൂ, അല്ലെങ്കിൽ നേരിട്ട് ചോദിക്കൂ.</p></div>
  <div class="faq" aria-live="polite">
   <?php foreach(array_chunk($faq,5) as $pi=>$page): ?>
   <div class="fpage<?= $pi==0?' on':'' ?>">
    <?php foreach($page as $q): ?><details><summary><?= $e($q[0]) ?></summary><p><?= $e($q[1]) ?></p></details><?php endforeach; ?>
   </div>
   <?php endforeach; ?>
  </div>
  <?php if(count($faq)>5): ?><div class="fnav">
   <button type="button" class="fprev" aria-label="മുൻ ചോദ്യങ്ങൾ">&#8592;</button>
   <span class="fdots"><?php foreach(array_chunk($faq,5) as $pi=>$p): ?><button type="button" aria-label="പേജ് <?= $pi+1 ?>"<?= $pi==0?' class="on"':'' ?>></button><?php endforeach; ?></span>
   <button type="button" class="fnext" aria-label="അടുത്ത ചോദ്യങ്ങൾ">&#8594;</button>
  </div><?php endif; ?>
 </div>
</section>

<section id="contact">
 <div class="wrap contact">
  <div>
   <div class="sec-head" style="margin-bottom:0"><h2>നിങ്ങൾക്ക് വേണ്ടത് പറയൂ</h2><p>വ്യക്തമായ പ്ലാനും വിലയുമായി ഞങ്ങൾ വേഗം മറുപടി നൽകും.</p></div>
   <ul>
    <li><b>വിലാസം</b>KodePath Technologies, യുഎഇയും അന്താരാഷ്ട്ര ഓൺലൈൻ സേവനങ്ങളും</li>
    <li><b>വാട്സ്ആപ്പ്</b><a href="https://wa.me/971551746782" dir="ltr">+971 55 1746782</a></li>
    <li><b>ഇമെയിൽ</b><a href="mailto:support@kodepath.online">support@kodepath.online</a></li>
   </ul>
  </div>
  <form id="contactForm" method="post">
   <div id="msg" role="status"></div>
   <div class="row2"><input name="name" placeholder="നിങ്ങളുടെ പേര്" aria-label="നിങ്ങളുടെ പേര്" required><input type="email" name="email" placeholder="നിങ്ങളുടെ ഇമെയിൽ" aria-label="നിങ്ങളുടെ ഇമെയിൽ" dir="ltr" required></div>
   <input name="subject" placeholder="വിഷയം" aria-label="വിഷയം" required>
   <textarea name="message" rows="5" placeholder="ഞങ്ങൾ എങ്ങനെ സഹായിക്കണം?" aria-label="ഞങ്ങൾ എങ്ങനെ സഹായിക്കണം?" required></textarea>
   <button class="btn" type="submit">സന്ദേശം അയയ്ക്കുക</button>
  </form>
 </div>
</section>
</main>

<footer class="main">
 <div class="wrap">
  <div class="cols">
   <div><h3>KodePath</h3><p>യുഎഇയിലെയും യുഎസിലെയും ബിസിനസ്സുകൾക്കായി വെബ്സൈറ്റുകൾ, ആപ്പുകൾ, ബ്രാൻഡുകൾ, ഐടി സിസ്റ്റങ്ങൾ എന്നിവ നിർമ്മിക്കുന്ന ദുബായ് ടെക്നോളജി കമ്പനി.</p></div>
   <div><h3>ബന്ധപ്പെടുക</h3><p>യുഎഇയും അന്താരാഷ്ട്ര ഓൺലൈൻ സേവനങ്ങളും<br><a href="https://wa.me/971551746782">+971 55 1746782</a><br>support@kodepath.online<br><a href="https://www.google.com/maps?cid=12960679191329898663" target="_blank" rel="noopener noreferrer">Google Maps · KodePath</a></p></div>
   <div><h3>ജനപ്രിയ സേവനങ്ങൾ</h3><p><a href="webservices.html">വെബ്സൈറ്റ് ഡെവലപ്മെന്റ്</a><br><a href="mobileappdevelopmentservices.html">മൊബൈൽ ആപ്പ് ഡെവലപ്മെന്റ്</a><br><a href="ITsupportservices.html">ഐടി സപ്പോർട്ട്</a></p></div>
  </div>
  <p class="copy">&copy; <?= date('Y') ?> KodePath. എല്ലാ അവകാശങ്ങളും നിക്ഷിപ്തം.</p>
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
 function play(){clearInterval(t);if(!matchMedia('(prefers-reduced-motion:reduce)').matches)t=setInterval(function(){go(i+1)},6000)}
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
  fetch('/send_email.php',{method:'POST',body:new FormData(f)}).then(function(r){return r.json()}).then(function(r){
   m.className=r.status==='success'?'ok':'err';m.textContent=r.status==='success'?'നിങ്ങളുടെ സന്ദേശം അയച്ചു. നന്ദി!':'എന്തോ പിഴച്ചു. വീണ്ടും ശ്രമിക്കുക അല്ലെങ്കിൽ വാട്സ്ആപ്പിൽ സന്ദേശമയയ്ക്കുക.';m.style.display='block';if(r.status==='success')f.reset()
  }).catch(function(){m.className='err';m.textContent='എന്തോ പിഴച്ചു. വീണ്ടും ശ്രമിക്കുക അല്ലെങ്കിൽ വാട്സ്ആപ്പിൽ സന്ദേശമയയ്ക്കുക.';m.style.display='block'})};
 // third-party scripts load after the page is interactive, so they never block rendering
 function late(){
  if(late.d)return;late.d=1;
  var g=d.createElement('script');g.async=1;g.src='https://www.googletagmanager.com/gtag/js?id=G-EY3EWHDF6M';d.head.appendChild(g);
  window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','G-EY3EWHDF6M');
  var a=d.createElement('script');a.async=1;a.src='https://analytics.ahrefs.com/analytics.js';a.setAttribute('data-key','mJCSqnUxpyFaKVXgt+ymGw');d.head.appendChild(a);
  window.Tawk_API=window.Tawk_API||{};window.Tawk_LoadStart=new Date();
  var w=d.createElement('script');w.async=1;w.src='https://embed.tawk.to/683dcceeb22d89190f248984/1isomh1ed';w.charset='UTF-8';w.setAttribute('crossorigin','*');d.head.appendChild(w);
 }
 ['scroll','pointerdown','keydown'].forEach(function(ev){addEventListener(ev,late,{once:true,passive:true})});
 addEventListener('load',function(){setTimeout(late,3500)});
})();
</script>
</body>
</html>