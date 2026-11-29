(()=>{'use strict';
const init=()=>document.querySelectorAll('.wpc-whatsmyip-network-helper').forEach(root=>{
 if(root.dataset.ready)return;root.dataset.ready='1';root.querySelectorAll('*').forEach(el=>el.classList.add('wp-exclude-emoji'));const make=tag=>{const el=document.createElement(tag);el.classList.add('wp-exclude-emoji');return el;};const form=root.querySelector('form'),out=root.querySelector('dl'),error=root.querySelector('.error'),download=root.querySelector('.download');let result=null;
 const dotted=n=>[24,16,8,0].map(shift=>(n>>>shift)&255).join('.');
 function calculate(){out.replaceChildren();result=null;download.disabled=true;try{
  const address=form.elements.address.value.trim(),p=form.elements.prefix.value.trim();
  if(!/^(0|[1-9]\d{0,2})(\.(0|[1-9]\d{0,2})){3}$/.test(address))throw new Error('Enter four decimal IPv4 octets, without leading zeroes.');
  const octets=address.split('.').map(Number);if(octets.some(n=>n>255))throw new Error('Each IPv4 octet must be between 0 and 255.');
  if(!/^\d{1,2}$/.test(p)||Number(p)>32)throw new Error('Prefix must be a whole number from 0 to 32.');const prefix=Number(p);
  const ip=octets.reduce((v,n)=>v*256+n,0),mask=prefix===0?0:(0xffffffff<<(32-prefix))>>>0,network=(ip&mask)>>>0,total=2**(32-prefix),last=network+total-1;
  const firstUsable=prefix>=31?network:network+1,lastUsable=prefix>=31?last:last-1;
  result=[['Network',dotted(network)+'/'+prefix],['Subnet mask',dotted(mask)],['First address',dotted(network)],['Last address',dotted(last)],['Total addresses',String(total)],['Usable addresses',String(prefix>=31?total:total-2)],['Usable range',dotted(firstUsable)+' – '+dotted(lastUsable)],['Broadcast',prefix>=31?'Not applicable for /31 or /32':dotted(last)]];
  result.forEach(([label,value])=>{const div=make('div'),dt=make('dt'),dd=make('dd');dt.textContent=label;dd.textContent=value;div.append(dt,dd);out.append(div);});error.textContent='';download.disabled=false;
 }catch(e){error.textContent=e.message;}}
 form.addEventListener('submit',e=>{e.preventDefault();calculate();});form.addEventListener('input',()=>{result=null;out.replaceChildren();download.disabled=true;error.textContent='Recalculate after changing inputs.';});
 download.addEventListener('click',()=>{if(!result)return;const url=URL.createObjectURL(new Blob([result.map(r=>r.join(': ')).join('\n')+'\n'],{type:'text/plain;charset=utf-8'})),a=make('a');a.href=url;a.download='ipv4-network.txt';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);});calculate();
});if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();})();
