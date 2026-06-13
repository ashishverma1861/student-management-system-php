/**
 * Student Record Management System  —  main.js
 */

/* Sidebar toggle */
function toggleSidebar() {
  var s = document.getElementById('sidebar');
  var o = document.getElementById('sidebarOverlay');
  if (!s) return;
  s.classList.toggle('sidebar-open');
  o.classList.toggle('active');
  document.body.style.overflow = s.classList.contains('sidebar-open') ? 'hidden' : '';
}

/* Auto-dismiss alerts */
document.querySelectorAll('.alert-auto').forEach(function(el){
  setTimeout(function(){
    el.style.transition='opacity .5s';
    el.style.opacity='0';
    setTimeout(function(){ el.remove(); }, 500);
  }, 4000);
});

/* Profile image preview */
function initImgPreview(inputId, previewId) {
  var inp = document.getElementById(inputId);
  var prv = document.getElementById(previewId);
  if (!inp || !prv) return;
  inp.addEventListener('change', function(){
    var f = this.files[0];
    if (!f) return;
    var allowed = ['image/jpeg','image/png','image/gif','image/webp'];
    if (!allowed.includes(f.type)) { showToast('Only JPG/PNG/GIF/WEBP allowed.','danger'); this.value=''; return; }
    if (f.size > 2*1024*1024) { showToast('Image must be < 2 MB.','danger'); this.value=''; return; }
    var r = new FileReader();
    r.onload = function(e){ prv.innerHTML = '<img src="'+e.target.result+'" style="width:100%;height:100%;object-fit:cover">'; };
    r.readAsDataURL(f);
  });
}

/* Delete confirm */
document.addEventListener('click', function(e){
  var btn = e.target.closest('.btn-del-confirm');
  if (!btn) return;
  e.preventDefault();
  var name = btn.dataset.name || 'this record';
  showConfirm('Delete Student',
    'Delete <strong>'+name+'</strong>? This cannot be undone.',
    function(){ window.location.href = btn.href || btn.dataset.href; });
});

/* Confirm modal */
function showConfirm(title, body, onOk) {
  var old = document.getElementById('cModal'); if(old) old.remove();
  var m = document.createElement('div'); m.id='cModal';
  m.innerHTML='<div class="modal fade show" style="display:block;background:rgba(0,0,0,.45)" tabindex="-1">'
    +'<div class="modal-dialog modal-dialog-centered modal-sm">'
    +'<div class="modal-content" style="border-radius:12px;border:none">'
    +'<div class="modal-header border-0 pb-0"><h6 class="modal-title" style="font-family:Outfit,sans-serif;font-weight:700">'+title+'</h6></div>'
    +'<div class="modal-body py-2">'+body+'</div>'
    +'<div class="modal-footer border-0 pt-1 gap-2">'
    +'<button id="cmCancel" class="btn btn-sm btn-outline-secondary">Cancel</button>'
    +'<button id="cmOk" class="btn btn-sm btn-danger">Delete</button>'
    +'</div></div></div></div>';
  document.body.appendChild(m);
  document.body.style.overflow='hidden';
  document.getElementById('cmCancel').onclick=function(){ m.remove(); document.body.style.overflow=''; };
  document.getElementById('cmOk').onclick=function(){ m.remove(); document.body.style.overflow=''; if(onOk) onOk(); };
}

/* Toast */
function showToast(msg, type) {
  type = type||'info';
  var c = {success:{bg:'#d1fae5',col:'#065f46',ic:'fa-circle-check'},
            danger:{bg:'#fee2e2',col:'#991b1b',ic:'fa-circle-xmark'},
            warning:{bg:'#fef3c7',col:'#92400e',ic:'fa-triangle-exclamation'},
            info:{bg:'#cffafe',col:'#164e63',ic:'fa-circle-info'}}[type]||{bg:'#cffafe',col:'#164e63',ic:'fa-circle-info'};
  var w = document.getElementById('toastWrap');
  if (!w){ w=document.createElement('div'); w.id='toastWrap';
    w.style.cssText='position:fixed;top:1.25rem;right:1.25rem;z-index:9999;display:flex;flex-direction:column;gap:.5rem'; document.body.appendChild(w); }
  var t=document.createElement('div');
  t.style.cssText='background:'+c.bg+';color:'+c.col+';padding:.75rem 1rem;border-radius:8px;font-size:.875rem;font-weight:500;'+
    'display:flex;align-items:center;gap:.6rem;box-shadow:0 4px 16px rgba(0,0,0,.12);min-width:240px;max-width:320px;'+
    'animation:toastIn .3s ease';
  t.innerHTML='<i class="fa-solid '+c.ic+'"></i><span>'+msg+'</span>';
  w.appendChild(t);
  setTimeout(function(){ t.style.transition='opacity .4s'; t.style.opacity='0'; setTimeout(function(){ t.remove(); },400); }, 3500);
}
(function(){ var s=document.createElement('style');
  s.textContent='@keyframes toastIn{from{opacity:0;transform:translateX(16px)}to{opacity:1;transform:translateX(0)}}';
  document.head.appendChild(s); })();

/* HTML5 form validation */
document.querySelectorAll('.needs-val').forEach(function(form){
  form.addEventListener('submit',function(e){
    if(!form.checkValidity()){ e.preventDefault(); e.stopPropagation(); }
    form.classList.add('was-validated');
  });
});

/* Search debounce */
var sInp = document.getElementById('searchInput');
if (sInp) {
  var st;
  sInp.addEventListener('input',function(){
    clearTimeout(st);
    st=setTimeout(function(){ sInp.closest('form').submit(); }, 500);
  });
}

/* Stat counter animation */
document.querySelectorAll('.stat-val[data-t]').forEach(function(el){
  var target=parseInt(el.dataset.t,10), cur=0;
  var step=Math.max(1,Math.ceil(target/30));
  var ti=setInterval(function(){ cur=Math.min(cur+step,target); el.textContent=cur; if(cur>=target) clearInterval(ti); },30);
});

/* Session timeout warning */
if (document.getElementById('sidebar')) {
  setTimeout(function(){ showToast('⚠ Session expires in 5 minutes. Save your work!','warning'); }, (1800-300)*1000);
}

/* Bootstrap tooltips */
if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el){
    new bootstrap.Tooltip(el, {trigger:'hover'});
  });
}
