"use strict";

/* Điều hướng và tài khoản */
document.querySelectorAll(".dismiss-notice").forEach((button) => {
  button.addEventListener("click", () => button.closest(".notice").remove());
});

// Native details menus remain usable without JavaScript.
const menus = [...document.querySelectorAll(".lb-head details")];
menus.forEach((menu) =>
  menu.addEventListener("toggle", () => {
    if (menu.open)
      menus.forEach((other) => {
        if (other !== menu) other.open = false;
      });
  }),
);
document.addEventListener("click", (event) =>
  menus.forEach((menu) => {
    if (menu.open && !menu.contains(event.target)) menu.open = false;
  }),
);
document.addEventListener("keydown", (event) => {
  if (event.key === "Escape")
    menus.forEach((menu) => {
      if (menu.open) {
        menu.open = false;
        menu.querySelector("summary").focus();
      }
    });
  if (
    event.key === "/" &&
    !event.ctrlKey &&
    !event.metaKey &&
    !event.altKey &&
    !document.activeElement.isContentEditable &&
    !["INPUT", "TEXTAREA", "SELECT"].includes(document.activeElement.tagName)
  ) {
    event.preventDefault();
    document.querySelector('[data-open="search"]')?.click();
  }
});
document.querySelectorAll(".hb-access .password-toggle").forEach((button) => {
  button.addEventListener("click", () => {
    const field = button.previousElementSibling;
    field.type = field.type === "password" ? "text" : "password";
    button.setAttribute("aria-label", field.type === "password" ? "Hiện mật khẩu" : "Ẩn mật khẩu");
  });
});
;

/* Tìm kiếm, giỏ hàng và chi tiết sản phẩm */
(() => {
  'use strict';
  const one = (s, el=document) => el.querySelector(s);
  const all = (s, el=document) => [...el.querySelectorAll(s)];
  const panel=one('#lb-panel'), search=one('.lb-search'), input=search.elements.q;
  const money=n=>Number(n).toLocaleString('en-US')+'₫';
  const node=(tag,text='')=>{const el=document.createElement(tag);el.textContent=text;return el};
  const titles={menu:'MENU',cart:'GIỎ HÀNG CỦA BẠN',search:'TÌM KIẾM',sizes:'BẢNG SIZE'};
  function openPanel(key){
    if(key==='sizes'){one('#size-chart').showModal();return}
    panel.className=key==='menu'?'mobile-nav':'';
    all('[data-panel]').forEach(s=>s.hidden=s.dataset.panel!==key);
    one('#panel-title').textContent=titles[key];
    if(key==='cart') renderCart();
    panel.showModal();
    panel.scrollTop=0;
    if(key==='search')input.focus();
  }
  all('[data-open]').forEach(btn=>btn.onclick=()=>openPanel(btn.dataset.open));
  one('.lb-close').onclick=()=>panel.close();
  panel.onclick=e=>{
    const box=panel.getBoundingClientRect();
    if(e.clientX<box.left||e.clientY>box.bottom)panel.close();
  };
  function mobileNav(source,target){
    for(const item of source.children){
      const link=item.matches('a')?item:one('a',item),sub=one('ul',item);
      if(!sub)target.append(link.cloneNode(true));
      else{
        const group=node('details');
        group.append(node('summary',link.textContent.trim()));
        const parent=link.cloneNode(false);
        parent.textContent='Xem tất cả';group.append(parent);
        mobileNav(sub,group);target.append(group);
      }
    }
  }
  mobileNav(one('.lb-nav'),one('[data-panel=menu]'));
  let timer,controller;
  input.oninput=()=>{
    clearTimeout(timer);controller?.abort();
    const query=input.value.trim(),results=one('#suggestions');
    results.replaceChildren();
    if(!query)return;
    timer=setTimeout(async()=>{
      controller=new AbortController();
      const url=new URL(search.action);
      url.search=new URLSearchParams(new FormData(search));
      try{
        const response=await fetch(url,{signal:controller.signal});
        if(!response.ok)throw Error();
        const doc=new DOMParser().parseFromString(await response.text(),'text/html');
        const cards=all('#catalog-results article',doc);
        if(input.value.trim()!==query)return;
        if(!cards.length){results.textContent='Không tìm thấy sản phẩm.';return}
        for(const card of cards.slice(0,5)){
          const link=node('a'),name=one('.store-product-name',card),image=node('img');
          link.className='lb-line';link.href=name.getAttribute('href');
          image.src=one('img',card).getAttribute('src');
          link.append(image,node('span',name.textContent),node('b',one('.store-product-price',card).textContent));
          results.append(link);
        }
        const more=node('a','Xem tất cả kết quả →');more.href=url.href;results.append(more);
      }catch(err){if(err.name!=='AbortError')results.textContent='Nhấn Enter để xem kết quả.'}
    },225);
  };
  let bag=[];
  try{const saved=JSON.parse(localStorage.getItem('producthub.bag'));if(Array.isArray(saved))bag=saved.filter(i=>i&&Number.isInteger(i.qty)&&i.qty>0&&i.qty<=99&&Number.isFinite(i.price))}catch{}
  function save(){
    one('#bag-count').textContent=bag.reduce((s,item)=>s+item.qty,0);
    try{localStorage.setItem('producthub.bag',JSON.stringify(bag))}catch{}
  }
  save();
  function renderCart(){
    const lines=one('#bag-lines');
    lines.textContent=bag.length?'':'HIỆN CHƯA CÓ SẢN PHẨM';
    one('#bag-status').textContent='';
    for(const item of bag){
      const row=node('div'),img=node('img'),info=node('span'),name=node('a');
      row.className='lb-line';
      const imageUrl=new URL(item.src,location.href);
      if(imageUrl.origin===location.origin)img.src=imageUrl.href;
      name.href='index.php?route=detail&id='+encodeURIComponent(item.id)+(search.elements.preview?'&preview=store':'');
      name.textContent=item.name;
      info.append(name,node('div',[item.color,item.size].filter(Boolean).join(' / ')));
      function change(label,delta){
        const btn=node('button',label);
        btn.onclick=()=>{
          item.qty=Math.min(99,item.qty+delta);
          bag=bag.filter(r=>r.qty>0);save();renderCart();
        };
        return btn;
      }
      info.append(change('−',-1),' '+item.qty+' ',change('+',1));
      row.append(img,info,node('b',money(item.price*item.qty)),change('×',-item.qty));lines.append(row);
    }
    one('.bag-total span').textContent=money(bag.reduce((sum,r)=>sum+r.qty*r.price,0));
  }
  one('#review').onclick=()=>{
    panel.classList.toggle('expanded');
    one('#panel-title').textContent=panel.classList.contains('expanded')?'GIỎ HÀNG ('+one('#bag-count').textContent+')':titles.cart;
    one('#bag-status').textContent=bag.map(i=>i.qty+' × '+i.name+' · '+money(i.price)).join(' / ');
  };
  one('#checkout').onclick=()=>one('#bag-status').textContent=bag.length?'ProductHub chưa hỗ trợ thanh toán trực tuyến. Giỏ hàng được lưu trên trình duyệt này.':'Giỏ hàng đang trống.';
  function put(item){
    const found=bag.find(row=>row.id===item.id&&row.size===item.size);
    if(found) Object.assign(found,item,{qty:Math.min(99,found.qty+item.qty)});
    else bag.push(item);
    save();openPanel('cart');
  }
  all('.lb-quick button').forEach(btn=>btn.onclick=()=>{
    const data=btn.parentElement.dataset,img=one('img',btn.closest('.lb-tile'));
    put({id:data.id,size:btn.textContent,qty:1,color:data.color,price:Number(data.price),src:img.src,name:img.alt});
  });
  if(one('#add-item')){
    const add=one('#add-item'),qty=one('.lb-qty input'),opts=all('.lb-options button');
    const clamp=()=>qty.value=Math.max(1,Math.min(99,parseInt(qty.value,10)||1));
    qty.onchange=clamp;
    all('.lb-qty button').forEach((btn,i)=>btn.onclick=()=>{qty.value=Number(qty.value)+(i?1:-1);clamp()});
    for(const option of opts){
      option.onclick=()=>opts.forEach(el=>el.setAttribute('aria-pressed',String(el===option)));
    }
    const chart=one('#size-chart');
    chart.onclick=e=>{if(e.target.tagName!=='IMG')chart.close()};
    const quick=one('.lb-buy input');
    if(quick){
      const sync=()=>{clamp();quick.value=qty.value};
      quick.onchange=()=>{qty.value=quick.value;sync()};
      qty.addEventListener('change',sync);
      all('.lb-qty button').forEach(btn=>btn.addEventListener('click',sync));
      one('.lb-buy button').onclick=()=>add.click();
    }
    add.onclick=()=>{
      clamp();
      const id=add.dataset.id,size=one('.lb-options [aria-pressed=true]')?.textContent||'';
      put({id,size,qty:Number(qty.value),color:one('#color-name')?.textContent,price:Number(add.dataset.price),src:one('.lb-photo img').src,name:one('.lb-info h1').textContent});
    };
  }
  one('#subscribe').onsubmit=e=>{
    e.preventDefault();
    one('#subscribe output').textContent='Chức năng đăng ký bản tin chưa được kết nối.';
  };
  const translations={'SẢN PHẨM':'PRODUCTS','BỘ SƯU TẬP':'COLLECTIONS','VỀ HuMi':'ABOUT HuMi','Tất cả sản phẩm':'All products','Áo':'Tops','Quần':'Bottoms','Phụ kiện':'Accessories','Đồ bơi':'Swimwear','Đầm & Jumpsuits':'Dresses & Jumpsuits','TÌM KIẾM':'SEARCH','GIỎ HÀNG CỦA BẠN':'YOUR CART','BẢNG SIZE':'SIZE GUIDE','THÔNG TIN SẢN PHẨM':'PRODUCT INFORMATION','THÊM VÀO GIỎ HÀNG':'ADD TO CART','Sắp xếp theo:':'Sort by:','Giá tăng dần':'Price low to high','Giá giảm dần':'Price high to low','Mới nhất':'Newest','Cũ nhất':'Oldest','Bán chạy nhất':'Best sellers','Kích thước:':'Size:','Màu sắc:':'Colour:','Số lượng:':'Quantity:','Vật liệu:':'Material:'};
  function language(lang){
    const en=lang==='en';
    const summary=one('.lb-lang summary');
    summary.replaceChildren(one('[data-lang="'+lang+'"] img').cloneNode(),en?' ENG ':' VN ',node('i'));
    one('.lb-lang').open=false;
    const walker=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT);
    while(walker.nextNode()){
      const t=walker.currentNode;
      if(translations[t.data.trim()]){t.vi=t.data;t.data=en?translations[t.data.trim()]:t.data}
      else if(!en&&t.vi)t.data=t.vi;
    }
    for(const k in titles)titles[k]=en?translations[titles[k]]||titles[k]:Object.keys(translations).find(v=>translations[v]===titles[k])||titles[k];
    input.placeholder=en?'Search products, SKU...':'Tìm kiếm sản phẩm, mã sản phẩm...';
    try{localStorage.setItem('producthub.language',lang)}catch{}
  }
  all('[data-lang]').forEach(btn=>btn.onclick=()=>language(btn.dataset.lang));
  try{if(localStorage.getItem('producthub.language')==='en')language('en')}catch{}
})();
