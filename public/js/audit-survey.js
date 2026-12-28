(() => {
  const form=document.getElementById('audit-survey'); if(!form)return;
  const date=document.getElementById('audit_date'), sessionLabel=document.getElementById('audit-session-label');
  function update(){
    const checked=[...form.querySelectorAll('input[type=radio]:checked')], count=checked.length;
    document.getElementById('answered-count').textContent=count+' / 15 answered';
    document.getElementById('survey-progress').style.width=(count/15*100)+'%';
    document.getElementById('survey-progress').parentElement.setAttribute('aria-valuenow',String(count));
    document.getElementById('overall-preview').textContent=count===15?(checked.reduce((sum,x)=>sum+Number(x.value),0)/15).toFixed(2)+' / 5':'— / 5';
    form.querySelectorAll('.ua-survey-category').forEach(c=>{
      const r=[...c.querySelectorAll('input:checked')];c.querySelector('.ua-category-average').textContent=r.length===3?(r.reduce((s,x)=>s+Number(x.value),0)/3).toFixed(2)+' / 5':'— / 5';
    });
    sessionLabel.textContent=date.value?date.value.slice(0,4)+' · Session '+(Number(date.value.slice(5,7))<=6?1:2):'—';
  }
  form.addEventListener('change',update);update();
  const check=document.getElementById('check-https'), result=document.getElementById('https-result'), university=document.getElementById('university_id');
  check?.addEventListener('click',async()=>{
    if(!university.value){result.textContent='Select a university first.';return}
    const id=university.value;
    check.disabled=true;result.textContent='Checking HTTPS…';
    try{
      const response=await fetch(check.dataset.url.replace('123456789',encodeURIComponent(id)),{headers:{Accept:'application/json'}});
      if(!response.ok)throw Error('Check unavailable');
      const data=await response.json();
      if(university.value!==id){result.textContent='University changed. Check again.';return}
      result.textContent=data.message;
      if(data.score===1||data.score===5){
        const input=form.querySelector('input[name="scores[security][score_1]"][value="'+data.score+'"]');
        if(input){input.checked=true;update()}
      }
    }catch(e){result.textContent='Automatic check failed. Please evaluate manually.'}finally{check.disabled=false}
  });
})();
