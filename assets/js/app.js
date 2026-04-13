(function () {
  // ===== Horizontal scrollers (index.php) =====
  document.querySelectorAll('[data-scroller]').forEach(function (sc) {
    var track = sc.querySelector('.scroller__track');
    var prev = sc.querySelector('[data-prev]');
    var next = sc.querySelector('[data-next]');
    if (!track) return;
    var step = function () { return Math.max(260, Math.floor(track.clientWidth * 0.75)); };
    if (prev) prev.addEventListener('click', function (e) { e.preventDefault(); track.scrollBy({ left: -step(), behavior: 'smooth' }); });
    if (next) next.addEventListener('click', function (e) { e.preventDefault(); track.scrollBy({ left: step(), behavior: 'smooth' }); });
  });

  // ===== Delete confirmations =====
  document.querySelectorAll('[data-confirm]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      if (!confirm(btn.getAttribute('data-confirm') || 'Підтвердити дію?')) e.preventDefault();
    });
  });

  // ===== Toast system =====
  function ensureContainer() {
    var c = document.querySelector('.toast-container');
    if (!c) {
      c = document.createElement('div');
      c.className = 'toast-container';
      document.body.appendChild(c);
    }
    return c;
  }
  window.toast = function (message, type, timeout) {
    type = type || 'info';
    timeout = timeout || 3500;
    var c = ensureContainer();
    var t = document.createElement('div');
    t.className = 'toast ' + type;
    t.innerHTML = '<span>' + String(message).replace(/[<>&]/g, function (s) {
      return ({ '<': '&lt;', '>': '&gt;', '&': '&amp;' })[s];
    }) + '</span>';
    c.appendChild(t);
    setTimeout(function () {
      t.classList.add('hide');
      setTimeout(function () { t.remove(); }, 300);
    }, timeout);
  };

  // ===== CSRF token helper (для майбутнього AJAX в Етапі 3) =====
  window.getCsrfToken = function () {
    var m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.getAttribute('content') : '';
  };

  // ===== Auto-show flash from ?toast=...&type=... =====
  var qs = new URLSearchParams(location.search);
  if (qs.has('toast')) {
    window.toast(qs.get('toast'), qs.get('type') || 'info');
    qs.delete('toast'); qs.delete('type');
    var newUrl = location.pathname + (qs.toString() ? '?' + qs.toString() : '') + location.hash;
    history.replaceState(null, '', newUrl);
  }
})();

(function(){
  document.querySelectorAll('form[data-ajax-cart]').forEach(function(f){
    f.addEventListener('submit',function(e){
      e.preventDefault();
      var fd=new FormData(f);fd.append('ajax','1');
      fetch(f.action,{method:'POST',body:fd,headers:{'X-Requested-With':'XMLHttpRequest'}})
        .then(function(r){return r.json();})
        .then(function(d){
          if(d&&d.ok){
            window.toast('Товар додано в кошик','success');
            var chip=document.querySelector('.nav .pill .chip');
            if(chip){chip.textContent=d.count;}
            else{
              var pill=document.querySelector('.nav a.pill[href*="cart.php"]');
              if(pill) pill.insertAdjacentHTML('beforeend',' <span class="chip">'+d.count+'</span>');
            }
          }else window.toast('Помилка','error');
        }).catch(function(){window.toast('Помилка мережі','error');});
    });
  });

  var si=document.querySelector('.search input[name="q"]');
  if(si){
    var box=document.createElement('div');
    box.style.cssText='position:absolute;top:44px;left:0;right:0;background:var(--surface);border:1px solid var(--border);border-radius:12px;box-shadow:var(--sh-lg);z-index:60;display:none;max-height:420px;overflow:auto';
    si.parentElement.style.position='relative';
    si.parentElement.appendChild(box);
    var t=null;
    si.addEventListener('input',function(){
      clearTimeout(t);
      var q=si.value.trim();
      if(q.length<2){box.style.display='none';return;}
      t=setTimeout(function(){
        fetch('api_search.php?q='+encodeURIComponent(q))
          .then(function(r){return r.json();})
          .then(function(items){
            if(!items.length){box.innerHTML='<div style="padding:16px" class="muted">Нічого не знайдено</div>';box.style.display='block';return;}
            box.innerHTML=items.map(function(i){
              return '<a href="'+i.url+'" style="display:flex;gap:12px;padding:10px 14px;border-bottom:1px solid var(--border-soft);color:var(--text);align-items:center"><img src="'+i.image+'" style="width:40px;height:40px;object-fit:contain;background:var(--surface-3);border-radius:8px"><div style="flex:1"><div style="font-weight:600;font-size:14px">'+i.name+'</div><div class="muted" style="font-size:13px">'+i.price+' ₴</div></div></a>';
            }).join('');
            box.style.display='block';
          });
      },300);
    });
    document.addEventListener('click',function(e){if(!si.parentElement.contains(e.target)) box.style.display='none';});
    si.addEventListener('focus',function(){if(box.innerHTML) box.style.display='block';});
  }

  document.querySelectorAll('form[data-validate], form.form form, .form form').forEach(function(){});
  document.querySelectorAll('input[type="email"]').forEach(function(i){
    i.addEventListener('blur',function(){
      if(i.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(i.value)){
        i.classList.add('invalid');
      }else i.classList.remove('invalid');
    });
  });
  document.querySelectorAll('input[name="phone"]').forEach(function(i){
    i.addEventListener('blur',function(){
      if(i.value && !/^[\d\+\-\(\)\s]{7,20}$/.test(i.value)) i.classList.add('invalid');
      else i.classList.remove('invalid');
    });
  });
  document.querySelectorAll('input[type="password"][name="password"]').forEach(function(i){
    i.addEventListener('blur',function(){
      if(i.value && i.value.length<6) i.classList.add('invalid');
      else i.classList.remove('invalid');
    });
  });
})();

(function(){
  var f=document.querySelector('form.filters');
  if(!f) return;
  var apply=f.querySelector('button[type="submit"]');
  if(apply) apply.style.display='none';
  var reset=f.querySelector('a.btn.secondary');
  var t=null;
  function submit(){clearTimeout(t);t=setTimeout(function(){f.submit();},120);}
  f.querySelectorAll('input[type="checkbox"], select').forEach(function(el){
    el.addEventListener('change',submit);
  });
  f.querySelectorAll('input[type="number"], input[type="text"]').forEach(function(el){
    el.addEventListener('change',submit);
  });
})();

(function(){
  document.querySelectorAll('.slider-arrow').forEach(function(btn){
    btn.addEventListener('click',function(){
      var id=btn.getAttribute('data-target');
      var dir=parseInt(btn.getAttribute('data-dir'))||1;
      var wrap=document.getElementById(id);
      if(!wrap) return;
      var track=wrap.querySelector('.products');
      if(!track) return;
      var item=track.querySelector('.product-tile');
      var step=item?(item.offsetWidth+20):300;
      track.scrollBy({left:step*dir*2,behavior:'smooth'});
    });
  });
})();
