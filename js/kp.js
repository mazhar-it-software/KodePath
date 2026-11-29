(function(){var d=document,b=d.querySelector('.burger'),n=d.querySelector('nav');
b.onclick=function(){var o=n.classList.toggle('open');b.setAttribute('aria-expanded',o)};
var t=d.querySelector('.dd>a');t.onclick=function(e){if(innerWidth<=860){e.preventDefault();t.parentNode.classList.toggle('open')}};
var f=d.getElementById('quoteForm');if(!f)return;var m=d.getElementById('msg');
f.onsubmit=function(e){e.preventDefault();m.style.display='none';
fetch('/send_email.php',{method:'POST',body:new FormData(f)}).then(function(r){return r.json()}).then(function(r){var ar=d.documentElement.lang==='ar';m.className=r.status==='success'?'ok':'err';m.textContent=ar?(r.status==='success'?'تم إرسال رسالتك. شكرًا لك!':'تعذّر إرسال رسالتك. حاول مرة أخرى أو راسلنا عبر واتساب.'):r.message;m.style.display='block';if(r.status==='success')f.reset()}).catch(function(){m.className='err';m.textContent=d.documentElement.lang==='ar'?'حدث خطأ. حاول مرة أخرى أو راسلنا عبر واتساب.':'Something went wrong. Please try again or message us on WhatsApp.';m.style.display='block'})}})();
