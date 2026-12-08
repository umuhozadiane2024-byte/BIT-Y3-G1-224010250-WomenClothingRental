let activeNavigation;

function renderOutfit(outfit, context){
  const id=Number.parseInt(outfit.outfit_id,10);
  const image=escapeHtml(outfit.image_url||'assets/images/outfit-placeholder.svg');
  const name=escapeHtml(outfit.name);
  const usd=Number(outfit.rental_price);
  const rwf=Number(outfit.rental_price_rwf).toLocaleString('en-US');
  const available=Number(outfit.available)===1;
  const price=`RWF ${rwf} (US$${usd.toFixed(2)})`;
  let action='';
  if(context.isAdmin){
    action=`<div class="outfit-actions">
      <a href="index.php?route=outfit-edit&amp;id=${id}">Edit</a>
      <form method="post" action="index.php?route=outfit-delete">
        <input type="hidden" name="csrf_token" value="${escapeHtml(context.csrfToken)}">
        <input type="hidden" name="id" value="${id}">
        <button class="link danger" data-confirm="Delete this outfit?">Delete</button>
      </form>
    </div>`;
  }else if(available){
    action=`<a class="btn rent-button" href="index.php?route=${context.isLoggedIn?'rental-create':'login'}${context.isLoggedIn?'&amp;outfit_id='+id:''}">${context.isLoggedIn?'Rent this outfit':'Login to rent'}</a>`;
  }
  return `<article class="outfit-card">
    <img class="outfit-photo" src="${image}" alt="${name}" loading="lazy">
    <div class="outfit-info">
      <div class="outfit-meta"><span>${escapeHtml(outfit.size)}</span><span>${escapeHtml(outfit.color)}</span></div>
      <h2>${name}</h2>
      <p class="outfit-price">${escapeHtml(price)}<span> / day</span></p>
      <span class="availability ${available?'available':'unavailable'}">${available?'Available':'Currently rented'}</span>
      ${action}
    </div>
  </article>`;
}

function escapeHtml(value){
  const span=document.createElement('span');
  span.textContent=String(value);
  return span.innerHTML.replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}

function initializePageInteractions(){
  document.querySelector('.nav-toggle')?.addEventListener('click',()=>{
    document.querySelector('.nav-links')?.classList.toggle('open');
  });

  document.querySelectorAll('[data-validate]').forEach(form=>{
    form.addEventListener('submit',event=>{
      if(!form.checkValidity()){
        event.preventDefault();
        form.reportValidity();
      }
    });
  });

  const search=document.querySelector('#outfit-search');
  const results=document.querySelector('#outfit-results');
  const inStockCount=document.querySelector('#in-stock-count');
  const rentedCount=document.querySelector('#rented-count');
  let timer;

  function bindImageFallbacks(){
    results?.querySelectorAll('.outfit-photo').forEach(image=>{
      image.addEventListener('error',()=>{
        if(image.dataset.fallbackApplied) return;
        image.dataset.fallbackApplied='true';
        image.src='assets/images/outfit-placeholder.svg';
      });
    });
  }

  function updateStockCounts(outfits){
    if(!inStockCount||!rentedCount) return;
    const inStock=outfits.filter(outfit=>Number(outfit.available)===1).length;
    inStockCount.textContent=String(inStock);
    rentedCount.textContent=String(outfits.length-inStock);
  }

  bindImageFallbacks();
  search?.addEventListener('input',()=>{
    clearTimeout(timer);
    timer=setTimeout(async()=>{
      try{
        const response=await fetch(`index.php?route=api/outfits&q=${encodeURIComponent(search.value)}`);
        if(!response.ok) throw new Error('Search failed');
        const outfits=await response.json();
        updateStockCounts(outfits);
        const context={
          isAdmin:results?.dataset.admin==='1',
          isLoggedIn:results?.dataset.loggedIn==='1',
          csrfToken:results?.dataset.csrfToken||''
        };
        results.innerHTML=outfits.length?outfits.map(outfit=>renderOutfit(outfit,context)).join(''):'<p class="catalog-empty">No outfits found.</p>';
        bindImageFallbacks();
      }catch(error){
        if(results) results.innerHTML='<p class="catalog-empty">Unable to search outfits. Please try again.</p>';
      }
    },250);
  });

  const paymentAmount=document.querySelector('#payment-amount');
  const paymentConversion=document.querySelector('#payment-amount-conversion');
  paymentAmount?.addEventListener('input',()=>{
    const usd=Number(paymentAmount.value);
    if(!paymentAmount.value||!Number.isFinite(usd)||usd<0){
      paymentConversion.textContent='Payment amounts are entered in US dollars; the equivalent Rwandan francs are shown after entry.';
      return;
    }
    const rwf=Math.round(usd*Number(document.body.dataset.usdToRwfRate)).toLocaleString('en-US');
    paymentConversion.textContent=`Equivalent: RWF ${rwf} (US$${usd.toFixed(2)})`;
  });

  const paymentSearch=document.querySelector('#payment-search');
  const paymentStatus=document.querySelector('#payment-status-filter');
  const paymentRows=[...document.querySelectorAll('[data-payment-row]')];
  const paymentResultCount=document.querySelector('#payment-result-count');
  const paymentNoResults=document.querySelector('#payment-no-results');

  function filterPaymentRows(){
    const query=paymentSearch.value.trim().toLowerCase();
    const status=paymentStatus.value;
    let visibleCount=0;
    paymentRows.forEach(row=>{
      const matchesText=row.textContent.toLowerCase().includes(query);
      const matchesStatus=status==='all'||row.dataset.paymentStatus===status;
      row.hidden=!(matchesText&&matchesStatus);
      if(!row.hidden) visibleCount++;
    });
    paymentResultCount.textContent=`Showing ${visibleCount} of ${paymentRows.length} payment/rental records`;
    paymentNoResults.hidden=visibleCount>0;
  }

  if(paymentSearch&&paymentStatus&&paymentResultCount&&paymentNoResults){
    paymentSearch.addEventListener('input',filterPaymentRows);
    paymentStatus.addEventListener('change',filterPaymentRows);
  }
}

async function navigateTo(url,options={}){
  if(activeNavigation) activeNavigation.abort();
  const controller=new AbortController();
  activeNavigation=controller;
  const requestedUrl=new URL(url,window.location.href);
  const main=document.querySelector('main.container');
  document.body.classList.add('is-navigating');
  main?.setAttribute('aria-busy','true');

  try{
    const response=await fetch(url,{
      headers:{'X-Requested-With':'XMLHttpRequest'},
      signal:controller.signal
    });
    if(!response.ok||!response.headers.get('content-type')?.includes('text/html')){
      throw new Error(`Page request failed (HTTP ${response.status}).`);
    }

    const html=await response.text();
    const nextDocument=new DOMParser().parseFromString(html,'text/html');
    const nextMain=nextDocument.querySelector('main.container');
    const nextNav=nextDocument.querySelector('.navbar');
    const nextFooter=nextDocument.querySelector('footer');
    const currentNav=document.querySelector('.navbar');
    const currentFooter=document.querySelector('footer');
    if(!nextMain||!nextNav||!nextFooter||!main||!currentNav||!currentFooter){
      throw new Error('The requested page did not contain the expected layout.');
    }
    if(controller.signal.aborted) return;

    const finalUrl=new URL(response.url);
    if(!finalUrl.hash) finalUrl.hash=requestedUrl.hash;
    if(!finalUrl.hash&&requestedUrl.searchParams.get('route')==='outfits'&&finalUrl.searchParams.get('route')==='home'){
      finalUrl.hash='#outfit-catalog';
    }
    if(options.pushHistory){
      history.replaceState({...history.state,scrollY:window.scrollY},'');
      history.pushState({scrollY:0},'',finalUrl.href);
    }else{
      history.replaceState(options.historyState||history.state,'',finalUrl.href);
    }

    currentNav.replaceWith(nextNav);
    main.innerHTML=nextMain.innerHTML;
    main.removeAttribute('aria-busy');
    currentFooter.replaceWith(nextFooter);
    ['role','page','usdToRwfRate'].forEach(attribute=>{
      const value=nextDocument.body.dataset[attribute];
      if(value===undefined) delete document.body.dataset[attribute];
      else document.body.dataset[attribute]=value;
    });
    document.title=nextDocument.title;
    document.body.classList.remove('is-navigating');
    initializePageInteractions();
    if(options.scrollY>0){
      window.scrollTo(0,options.scrollY);
    }else if(finalUrl.hash){
      document.getElementById(decodeURIComponent(finalUrl.hash.slice(1)))?.scrollIntoView();
    }else{
      window.scrollTo(0,options.scrollY||0);
    }
  }catch(error){
    if(controller.signal.aborted) return;
    console.error('Client-side navigation failed; loading the page normally.',error);
    window.location.assign(url);
  }finally{
    if(activeNavigation===controller){
      activeNavigation=undefined;
      document.body.classList.remove('is-navigating');
      main?.removeAttribute('aria-busy');
    }
  }
}

document.addEventListener('click',event=>{
  const confirmation=event.target.closest('[data-confirm]');
  if(confirmation&&!window.confirm(confirmation.dataset.confirm)){
    event.preventDefault();
    return;
  }

  const link=event.target.closest('a[href]');
  if(!link||event.defaultPrevented||event.button!==0||event.metaKey||event.ctrlKey||event.shiftKey||event.altKey) return;
  if(link.target||link.hasAttribute('download')) return;

  const url=new URL(link.href,window.location.href);
  if(url.origin!==window.location.origin||url.pathname!==window.location.pathname||!url.searchParams.has('route')) return;
  const route=url.searchParams.get('route');
  if(route==='google-auth'||route==='google-callback') return;
  if(url.hash&&url.pathname===window.location.pathname&&url.search===window.location.search) return;

  event.preventDefault();
  navigateTo(url.href,{pushHistory:true});
});

window.addEventListener('popstate',event=>{
  navigateTo(window.location.href,{historyState:event.state,scrollY:event.state?.scrollY||0});
});

initializePageInteractions();
