document.addEventListener('click',event=>{
    const button=event.target.closest('.outlook');
    if(button){
        const form=button.form;
        if(!form.reportValidity())return;
        const params=new URLSearchParams({subject:button.dataset.subject,body:form.elements.body.value,to:form.elements.recipient.value});
        window.open('https://outlook.office.com/mail/deeplink/compose?'+params.toString().replaceAll('+','%20'),'_blank','noopener,noreferrer');
    }
    const anchor=event.target.closest('a[href^="#rapor-"]');
    if(anchor){const row=document.querySelector(anchor.hash);if(row)row.open=true}
});
async function watchReport(){
    const banner=document.querySelector('[data-run]');
    if(!banner)return;
    try{
        const response=await fetch('/islemler/durum/'+banner.dataset.run);
        if(response.ok){
            const run=await response.json();
            if(['done','error','cancelled'].includes(run.status)){
                const url=new URL(location.href);
                url.searchParams.set('islem',banner.dataset.run);
                if(run.report_id)url.hash='rapor-'+run.report_id;
                if(document.querySelector('textarea:focus') || document.querySelector('textarea[data-dirty]')){
                    banner.textContent=run.message+' ';
                    const link=document.createElement('a');link.href=url;link.textContent='Görüntüle';banner.append(link);return;
                }
                history.replaceState(null,"",url);location.reload();return;
            }
            banner.textContent=run.status==='working'?'Git kayıtlarından rapor hazırlanıyor.':'Rapor sırada.';
        }
    }catch{}
    setTimeout(watchReport,1500);
}
document.addEventListener('input',e=>{if(e.target.matches('textarea'))e.target.dataset.dirty='1'});
document.addEventListener('DOMContentLoaded',watchReport);
