<?php
$base = 'https://kodepath.online';
$path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$canonical = $base . htmlspecialchars($path, ENT_QUOTES);

// img = background image for the card (set to null for a plain gradient). Swap in any image you like.
$services = [
 ['تطوير المواقع الإلكترونية','webservices.html','مواقع سريعة ومتوافقة مع الجوال على ووردبريس أو شوبيفاي أو وكس أو ببرمجة مخصصة، تجلب لك الاستفسارات والمبيعات.','/img/art/card-web.jpg'],
 ['الهوية البصرية للعلامة التجارية','brandservices.html','شعار وألوان وأسلوب واضح يجعل عملك احترافيًا وسهل التذكر.','/img/art/card-brand.jpg'],
 ['كتابة المحتوى','contentservices.html','نصوص مواقع ومقالات ووصف منتجات تُكتب لتتصدر نتائج جوجل وتقنع الزوار.','/img/art/card-content.jpg'],
 ['التسويق عبر وسائل التواصل','socialmediaservices.html','محتوى منتظم وصفحات نشطة وإعلانات موجّهة تحوّل المتابعين إلى استفسارات.','/img/art/card-social.jpg'],
 ['المساعد الافتراضي والدعم الإداري','vaservices.html','سلّم البريد والجدولة وإدخال البيانات والبحث إلى مساعد عن بُعد يمكن الاعتماد عليه.','/img/art/card-va.jpg'],
 ['التصميم الجرافيكي','graphicdesignservices.html','تصاميم نظيفة واحترافية تحافظ على اتساق علامتك في كل مكان يراها فيه العملاء.','/img/art/card-graphic.jpg'],
 ['تكنولوجيا المعلومات والأمن السيبراني','itandcyberservices.html','حماية عملية لبياناتك وأجهزتك وشبكتك دون تكلفة بحجم الشركات الكبرى.','/img/art/card-cyber.jpg'],
 ['علوم البيانات','datascience.html','اعرف ما ينجح في عملك عبر لوحات معلومات وتقارير وتوقعات واضحة.','/img/art/card-data.jpg'],
 ['تركيب كاميرات المراقبة','cctvservices.html','نخطط ونورّد ونركّب ونصون نظام كاميرات يغطي ما يهم ويعمل من هاتفك.','/img/art/card-cctv.jpg'],
 ['تطوير PHP وMySQL','PHPMYSQLservices.html','أنظمة إدارة وبوابات ولوحات تحكم مبنية تمامًا على طريقة عمل شركتك.','/img/art/card-php.jpg'],
 ['الدعم الفني IT','ITsupportservices.html','حلول سريعة وصيانة استباقية لتبقى أجهزتك وشبكتك وبرامجك تعمل.','/img/art/card-it.jpg'],
 ['تطوير تطبيقات الجوال','mobileappdevelopmentservices.html','تطبيقات iOS وأندرويد سهلة الاستخدام وآمنة وجاهزة للنمو مع عملك.','/img/art/card-mobile.jpg'],
];
$slides = [
 ['تطوير المواقع وتطبيقات الويب في دبي','مواقع سريعة ومتوافقة مع الجوال ومتاجر إلكترونية وتطبيقات ويب مخصصة لشركات الإمارات وأمريكا.','/img/art/hero-web.jpg','webservices.html','خدمات تطوير المواقع'],
 ['تطوير تطبيقات الجوال','تطبيقات iOS وأندرويد سريعة وسهلة الاستخدام يتمسك بها مستخدموك.','/img/art/hero-mobile.jpg','mobileappdevelopmentservices.html','خدمات تطبيقات الجوال'],
 ['تحسين محركات البحث والتسويق الرقمي','اظهر في نتائج البحث واجذب الزوار المناسبين وحوّلهم إلى نمو مستدام.','/img/art/hero-seo.jpg','socialmediaservices.html','خدمات التسويق وSEO'],
 ['الدعم الفني','إعداد الشبكات والصيانة ودعم متواصل يُبقيك في صميم عملك.','/img/art/hero-it.jpg','ITsupportservices.html','خدمات الدعم الفني'],
 ['الهوية البصرية','صوت ومظهر مميزان يتذكرهما جمهورك.','/img/art/hero-brand.jpg','brandservices.html','خدمات الهوية البصرية'],
];
$team = [
 ['محمد نيسار','مدير الدعم الفني الأساسي · متخصص شبكات','/nisar.jpg'],
 ['ربيعة مالك','مديرة المحتوى · رئيسة التسويق · متخصصة SEO','/rabeea.jpg'],
 ['محمد طه','مطور ويب متكامل · مهندس برمجيات','/tuaha.jpg'],
 ['بلال أحمد','مطور رئيسي · مهندس أنظمة خلفية','/bilal.jpg'],
 ['ماورا عاصم','مديرة التواصل الاجتماعي · خبيرة تسويق رقمي','/mawra.jpg'],
 ['محمد ماجد','رئيس المبيعات · مدير مشاريع','/majid.jpg'],
 ['شواز عامر','كبير مديري الحسابات · متخصص برامج مالية','/shawaiz.jpg'],
];
$steps = [
 ['تواصل','أخبرنا بما تحتاجه عبر واتساب أو البريد أو النموذج أدناه.'],
 ['خطّط','نتفق على النطاق والجدول والسعر قبل بدء أي عمل.'],
 ['نفّذ','نسلّم على مراحل ونشارك التقدم لتبدي رأيك.'],
 ['أطلق وادعم','نطلق ونسلّم ونبقى متاحين للمساعدة.'],
];
$faq = [
 ['كم يستغرق المشروع؟','يعتمد على النطاق. الموقع التجاري البسيط أسرع بكثير من نظام PHP مخصص أو تطبيق جوال، وتحصل على جدول زمني في عرض السعر.'],
 ['هل يمكنني الجمع بين عدة خدمات؟','نعم. يجمع كثير من العملاء بين الموقع والهوية والـ SEO والدعم الفني المستمر، ويمكننا دمجها في خطة واحدة.'],
 ['هل تقدمون دعمًا بعد الإطلاق؟','نعم. نقدّم الصيانة والتحديثات والدعم الفني، عن بُعد أو في الموقع، لتبقى أنظمتك تعمل.'],
 ['كيف أحصل على عرض سعر؟','أرسل لنا متطلباتك عبر نموذج التواصل أو واتساب، ونرد بخطة وسعر واضحين.'],
 ['على أي منصات تبنون المواقع؟','نبني على ووردبريس وشوبيفاي ووكس، ونطوّر مواقع وتطبيقات ويب مخصصة بـ PHP وMySQL حين تحتاج شيئًا مفصّلًا لك.'],
 ['هل سيعمل موقعي على الهواتف؟','نعم. كل موقع نبنيه متجاوب ويعمل على الهواتف والأجهزة اللوحية وأجهزة الحاسوب.'],
 ['هل تساعدون في تحسين محركات البحث؟','نعم. نحسّن هيكل الصفحات والسرعة والمحتوى والبيانات الوصفية، ويمكننا كتابة المحتوى وإدارة SEO والتسويق الرقمي باستمرار.'],
 ['هل يمكنكم إعادة تصميم موقعي الحالي أو إصلاحه؟','نعم. نعيد التصميم أو نسرّع الموقع أو نؤمّنه أو نصلحه دون البدء من الصفر إن لم يكن ذلك ضروريًا.'],
 ['هل تبنون تطبيقات لـ iOS وأندرويد معًا؟','نعم. نبني لـ iOS أو أندرويد أو كليهما بنهج أصلي أو متعدد المنصات بحسب أهدافك وميزانيتك.'],
 ['هل يمكنكم تصميم شعار وهوية كاملة؟','نعم. نصمم الشعارات ولوحات الألوان والخطوط ودليل الهوية، مع تصاميم التواصل والمطبوعات المرافقة.'],
 ['هل تقدمون الدعم الفني والأمن السيبراني؟','نعم. نقدّم حل المشكلات وإعداد الشبكات وإدارتها والصيانة وخدمات الأمن للشركات، عن بُعد أو في الموقع.'],
 ['هل تركّبون كاميرات المراقبة؟','نعم. نخطط أنظمة المراقبة للمنازل والشركات ونركّبها ونصونها بما يناسب المساحة التي تريد تغطيتها.'],
 ['من يمتلك الموقع ومحتواه؟','أنت. نسلّمك ما نبنيه لك، ونشرح بوضوح تفاصيل الاستضافة والنطاق والوصول.'],
 ['هل يمكنكم إدارة حساباتي على التواصل الاجتماعي؟','نعم. نصنع المحتوى ونجدول المنشورات وندير صفحاتك ونشغّل إعلانات موجّهة لتنمية جمهورك.'],
 ['هل تعملون مع عملاء خارج دبي؟','نعم. يمكن إنجاز معظم العمل عن بُعد، ونتواصل عبر واتساب والبريد والمكالمات.'],
];
$e = fn($s) => htmlspecialchars($s, ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>تطوير المواقع والتطبيقات والدعم الفني في دبي وأمريكا | KodePath</title>
<meta name="description" content="تبني KodePath المواقع وتطبيقات الجوال وأنظمة PHP المخصصة، وتقدّم الهوية والمحتوى والدعم الفني والأمن السيبراني للشركات الصغيرة في الإمارات وأمريكا.">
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
<meta property="og:locale" content="ar_AE">
<meta property="og:site_name" content="KodePath">
<meta property="og:title" content="تطوير المواقع والتطبيقات والدعم الفني في دبي | KodePath">
<meta property="og:description" content="مواقع وتطبيقات وSEO وهوية ودعم فني لتنمية عملك.">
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
[dir=rtl] body,[dir=rtl] h1,[dir=rtl] h2,[dir=rtl] h3,[dir=rtl] .logo{font-family:"Segoe UI",Tahoma,system-ui,-apple-system,Arial,sans-serif;letter-spacing:0}
[dir=rtl] .logo{direction:ltr}[dir=rtl] .dd>ul{left:auto;right:-12px}[dir=rtl] .btn.ghost{margin-left:0;margin-right:10px}
[dir=rtl] .slide::before{background:linear-gradient(260deg,rgba(11,29,51,.93) 15%,rgba(11,29,51,.45))}[dir=rtl] .slide{background-position:20% center}
[dir=rtl] .ceo img{margin-left:0;margin-right:auto}[dir=rtl] .fpage.on{animation-name:fin2}@keyframes fin2{from{opacity:0;transform:translateX(-24px)}to{opacity:1;transform:none}}
@media(max-width:860px){[dir=rtl] .dd>ul{padding-left:0;padding-right:12px}[dir=rtl] .btn.ghost{margin-right:0}}
</style>
<meta name="google-site-verification" content="R4jCdS-O2rROt4fIzxRjoEinKh966iCccyYgF6Dfl88" />
</head>
<body>

<header class="top">
 <div class="wrap">
  <a class="logo" href="/ar/">Kode<span>Path</span></a>
  <button class="burger" aria-label="فتح القائمة" aria-expanded="false">&#9776;</button>
  <nav aria-label="Main">
   <ul>
    <li><a href="/ar/">الرئيسية</a></li>
    <li class="dd"><a href="#services">خدماتنا</a>
     <ul><?php foreach($services as $s): ?><li><a href="<?= $s[1] ?>"><?= $e($s[0]) ?></a></li><?php endforeach; ?></ul>
    </li>
    <li><a href="about-us.html">من نحن</a></li>
    <li><a href="#contact">اتصل بنا</a></li>
    <li class="dd lang"><a href="#" aria-haspopup="true">AR</a><ul><li><a href="/" hreflang="en" lang="en">English</a></li><li><a href="/ar/" hreflang="ar" lang="ar" aria-current="true">العربية</a></li><li><a href="/ur/" hreflang="ur" lang="ur">اردو</a></li><li><a href="/ml/" hreflang="ml" lang="ml">മലയാളം</a></li></ul></li>
   </ul>
  </nav>
 </div>
</header>

<main>
<section id="hero" aria-label="الخدمات المميزة">
 <?php foreach($slides as $i=>$s): ?>
 <div class="slide<?= $i==0?' on':'' ?>" <?= $i==0 ? 'style="background-image:url(\''.$s[2].'\')"' : 'data-bg="'.$s[2].'"' ?>>
  <div class="wrap">
   <<?= $i==0?'h1':'h2' ?>><?= $e($s[0]) ?></<?= $i==0?'h1':'h2' ?>>
   <p><?= $e($s[1]) ?></p>
   <a class="btn" href="#contact">احصل على عرض سعر مجاني</a><a class="btn ghost" href="<?= $s[3] ?>">استكشف <?= $e($s[4]) ?></a>
  </div>
 </div>
 <?php endforeach; ?>
 <div class="dots"><?php foreach($slides as $i=>$s): ?><button aria-label="عرض الشريحة <?= $i+1 ?>"<?= $i==0?' class="on"':'' ?>></button><?php endforeach; ?></div>
</section>

<div class="trust"><div class="wrap">
 <span><b>12 خدمة</b> في مكان واحد</span><span><b>فريق في دبي</b></span><span><b>ردود سريعة</b> عبر واتساب والدردشة</span><span><b>مبني خصيصًا</b> وليس قوالب جاهزة</span>
</div></div>

<section id="why" style="padding:56px 0 0"><div class="wrap"><div class="sec-head" style="max-width:760px;margin-bottom:0"><h2>شريكك التقني للشركات الصغيرة في الإمارات وأمريكا</h2>
<p>تبني KodePath، وهي فريق من دبي، <a href="webservices.html">مواقع الشركات</a> و<a href="mobileappdevelopmentservices.html">تطبيقات الجوال</a> و<a href="PHPMYSQLservices.html">أنظمة PHP وMySQL المخصصة</a>، ثم تُبقيها تعمل عبر <a href="ITsupportservices.html">الدعم الفني</a> و<a href="itandcyberservices.html">الأمن السيبراني</a>. كما نساعدك على الظهور عبر <a href="contentservices.html">محتوى SEO</a> و<a href="socialmediaservices.html">إدارة وسائل التواصل الاجتماعي</a>. نطاق واضح وأسعار واضحة وصفحات سريعة، من رسالتك الأولى حتى الإطلاق.</p></div></div></section>

<section id="services">
 <div class="wrap">
  <div class="sec-head"><h2>ما نبنيه ونديره لك</h2><p>من موقعك الأول إلى الدعم الفني المستمر، اختر خدمة واحدة أو اجمع عدة خدمات.</p></div>
  <div class="grid">
   <?php foreach($services as $s): ?>
   <a class="card" href="<?= $s[1] ?>"<?= $s[3] ? ' data-bg="'.$s[3].'"' : '' ?>>
    <div><h3><?= $e($s[0]) ?></h3><p><?= $e($s[2]) ?></p><em>اقرأ المزيد</em></div>
   </a>
   <?php endforeach; ?>
  </div>
 </div>
</section>

<section id="ceo">
 <div class="wrap ceo">
  <div>
   <div class="sec-head" style="margin-bottom:0"><h2>كلمة المدير التنفيذي</h2></div>
   <p>أهلًا بكم في KodePath. رؤيتنا بسيطة: تصميم وتطوير مواقع وحلول رقمية عالية الجودة تدفع عملك إلى الأمام. نخصص الوقت لفهم احتياجاتك وتحويلها إلى تجارب رقمية تعمل فعلًا.</p>
   <p>نبني علاقات طويلة الأمد عبر خدمة يُعتمد عليها ودعم مستمر. شكرًا لثقتكم بنا في مشاريعكم، ونلتزم بتجاوز توقعاتكم.</p>
   <p><strong>مظهر إقبال رانا</strong>، المدير التنفيذي</p>
  </div>
  <img src="/Mazhar.jpg" alt="مظهر إقبال رانا، المدير التنفيذي لـ KodePath" width="380" height="380" loading="lazy">
 </div>
</section>

<section id="team">
 <div class="wrap">
  <div class="sec-head"><h2>تعرّف على الفريق</h2><p>مطورون ومسوّقون ومتخصصو دعم يعملون على مشروعك.</p></div>
  <div class="team">
   <?php foreach($team as $m): ?>
   <article class="member"><img src="<?= $m[2] ?>" alt="<?= $e($m[0]) ?>" width="110" height="110" loading="lazy"><h3><?= $e($m[0]) ?></h3><p><?= $e($m[1]) ?></p></article>
   <?php endforeach; ?>
  </div>
 </div>
</section>

<section id="process">
 <div class="wrap">
  <div class="sec-head"><h2>كيف نعمل</h2><p>عملية بسيطة من أول رسالة حتى الإطلاق وما بعده.</p></div>
  <ol class="steps">
   <?php foreach($steps as $st): ?><li><h3><?= $e($st[0]) ?></h3><p><?= $e($st[1]) ?></p></li><?php endforeach; ?>
  </ol>
 </div>
</section>

<section id="faq">
 <div class="wrap">
  <div class="sec-head"><h2>أسئلة نتلقاها كثيرًا</h2><p>تصفّح الإجابات، أو اسألنا مباشرة إن لم تجد سؤالك.</p></div>
  <div class="faq" aria-live="polite">
   <?php foreach(array_chunk($faq,5) as $pi=>$page): ?>
   <div class="fpage<?= $pi==0?' on':'' ?>">
    <?php foreach($page as $q): ?><details><summary><?= $e($q[0]) ?></summary><p><?= $e($q[1]) ?></p></details><?php endforeach; ?>
   </div>
   <?php endforeach; ?>
  </div>
  <?php if(count($faq)>5): ?><div class="fnav">
   <button type="button" class="fprev" aria-label="الأسئلة السابقة">&#8594;</button>
   <span class="fdots"><?php foreach(array_chunk($faq,5) as $pi=>$p): ?><button type="button" aria-label="الصفحة <?= $pi+1 ?>"<?= $pi==0?' class="on"':'' ?>></button><?php endforeach; ?></span>
   <button type="button" class="fnext" aria-label="الأسئلة التالية">&#8592;</button>
  </div><?php endif; ?>
 </div>
</section>

<section id="contact">
 <div class="wrap contact">
  <div>
   <div class="sec-head" style="margin-bottom:0"><h2>أخبرنا بما تحتاجه</h2><p>نرد بسرعة بخطة وسعر واضحين.</p></div>
   <ul>
    <li><b>نطاق الخدمة</b>الإمارات العربية المتحدة وخدمات عن بُعد دولياً</li>
    <li><b>واتساب</b><a href="https://wa.me/971551746782" dir="ltr"><bdi dir="ltr">+971 55 1746782</bdi></a></li>
    <li><b>البريد الإلكتروني</b><a href="mailto:support@kodepath.online">support@kodepath.online</a></li>
   </ul>
  </div>
  <form id="contactForm" method="post">
   <div id="msg" role="status"></div>
   <div class="row2"><input name="name" placeholder="الاسم" aria-label="الاسم" required><input type="email" name="email" placeholder="البريد الإلكتروني" aria-label="البريد الإلكتروني" dir="ltr" required></div>
   <input name="subject" placeholder="الموضوع" aria-label="الموضوع" required>
   <textarea name="message" rows="5" placeholder="كيف يمكننا مساعدتك؟" aria-label="الرسالة" required></textarea>
   <button class="btn" type="submit">إرسال الرسالة</button>
  </form>
 </div>
</section>
</main>

<footer class="main">
 <div class="wrap">
  <div class="cols">
   <div><h3>KodePath</h3><p>شركة تقنية في دبي تبني البرمجيات والهويات وأنظمة تقنية المعلومات التي تنمّي عملك.</p></div>
   <div><h3>اتصل بنا</h3><p>الإمارات العربية المتحدة<br><a href="https://wa.me/971551746782"><bdi dir="ltr">+971 55 1746782</bdi></a><br>support@kodepath.online<br><a href="https://www.google.com/maps?cid=12960679191329898663" target="_blank" rel="noopener noreferrer">Google Maps · KodePath</a></p></div>
   <div><h3>خدمات شائعة</h3><p><a href="webservices.html">تطوير المواقع الإلكترونية</a><br><a href="mobileappdevelopmentservices.html">تطبيقات الجوال</a><br><a href="ITsupportservices.html">الدعم الفني IT</a></p></div>
  </div>
  <p class="copy">&copy; <?= date('Y') ?> KodePath. جميع الحقوق محفوظة.</p>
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
   m.className=r.status==='success'?'ok':'err';m.textContent=r.status==='success'?'تم إرسال رسالتك. شكرًا لك!':'تعذّر إرسال رسالتك. حاول مرة أخرى أو راسلنا عبر واتساب.';m.style.display='block';if(r.status==='success')f.reset()
  }).catch(function(){m.className='err';m.textContent='حدث خطأ. حاول مرة أخرى أو راسلنا عبر واتساب.';m.style.display='block'})};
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