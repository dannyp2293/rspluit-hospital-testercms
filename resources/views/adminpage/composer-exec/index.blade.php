@extends('layouts.base-adminpage')
@section('title','Composer Runner')

@section('content')
<div class="container my-3">
  <div class="card shadow-sm">
    <div class="card-header"><strong>Run Composer Command</strong></div>
    <div class="card-body">
      <div class="mb-2">
        <label class="form-label" for="composerCommand">Command</label>
        {{-- <input id="composerCommand" class="form-control" type="text"
               placeholder='composer require barryvdh/laravel-snappy'>
        <div class="form-text">Hanya perintah yang diawali <code>composer </code> yang diizinkan.</div> --}}

        <input id="composerCommand" class="form-control" type="text"
            placeholder='composer require barryvdh/laravel-snappy atau php artisan make:export McuRecordsExport'>
        <div class="form-text">Hanya perintah yang diawali <code>composer </code> atau <code>php artisan</code> yang diizinkan.</div>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="bgMode" checked>
        <label class="form-check-label" for="bgMode">Run in background (disarankan)</label>
      </div>

      <button id="btnRunComposer" type="button" class="btn btn-primary">Run</button>

      <div class="mt-3">
        <strong>Status:</strong> <span id="composerStatus" class="badge bg-secondary">Idle</span>
      </div>

      <pre id="composerOutput" class="mt-2"
           style="height:360px;overflow:auto;background:#111;color:#eee;padding:12px;border-radius:8px;">
(output akan tampil di sini)
      </pre>
    </div>
  </div>
</div>
@endsection

@push('script-js')
<script>
(function(){
  const btn = document.getElementById('btnRunComposer');
  const cmd = document.getElementById('composerCommand');
  const bg  = document.getElementById('bgMode');
  const elS = document.getElementById('composerStatus');
  const elO = document.getElementById('composerOutput');
  let timer = null;

  function setStatus(html){ elS.innerHTML = html; }
  function poll(){
    fetch(`{{ route('composer.log') }}`).then(r=>r.json()).then(j=>{
      if(j.ok){
        elO.textContent = j.log || '(empty)';
        elO.scrollTop = elO.scrollHeight;
        if(j.done){ clearInterval(timer); timer=null; setStatus('<span class="badge bg-success">Done</span>'); btn.disabled=false; }
      }
    }).catch(()=>{});
  }

  btn.addEventListener('click', async () => {
    const val = (cmd.value || '').trim();
    if (!val) { cmd.focus(); return; }
    // if (!val.startsWith('composer ')) {
    //   setStatus('<span class="badge bg-warning text-dark">Invalid</span>');
    //   elO.textContent = 'Command must start with "composer ".';
    //   return;
    // }

    if (!val.startsWith('composer ') && !val.startsWith('php artisan')) {
        setStatus('<span class="badge bg-warning text-dark">Invalid</span>');
        elO.textContent = 'Command must start with "composer " or "php artisan".';
        return;
    }

    btn.disabled = true;
    setStatus('<span class="badge bg-info text-dark">Starting…</span>');
    elO.textContent = '(executing...)';

    try {
      const res = await fetch(`{{ route('composer.run') }}`, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        },
        body: JSON.stringify({ command: val, background: bg.checked })
      });
      const raw = await res.text();
      let j=null; try{ j=JSON.parse(raw); }catch(e){}
      if(!res.ok){ setStatus('<span class="badge bg-danger">HTTP '+res.status+'</span>'); elO.textContent = (j?.error||raw); btn.disabled=false; return; }

      if(bg.checked){
        if(j.ok){
          setStatus('<span class="badge bg-warning text-dark">Running (PID '+(j.pid||'?')+')</span>');
          if(timer) clearInterval(timer);
          timer = setInterval(poll, 1500);
        }else{
          setStatus('<span class="badge bg-danger">Failed</span>'); elO.textContent = j.error || '(no output)'; btn.disabled=false;
        }
      }else{
        if(j.ok){ setStatus('<span class="badge bg-success">Success</span>'); }
        else{ setStatus('<span class="badge bg-danger">Failed</span>'); }
        elO.textContent = (j.output || j.error || '(no output)');
        btn.disabled = false;
      }
    } catch (err) {
      setStatus('<span class="badge bg-danger">Request error</span>');
      elO.textContent = String(err);
      btn.disabled = false;
    }
  });
})();
</script>
@endpush
