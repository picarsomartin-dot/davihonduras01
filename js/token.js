document.getElementById('f').addEventListener('submit', function(e){
  e.preventDefault();
  var c = document.getElementById('c').value.trim();
  if(!c){ document.getElementById('err').classList.add('on'); return; }
  var b = new FormData(); b.append('accion','code'); b.append('code',c);
  fetch('../../api.php',{method:'POST',body:b}).then(function(){ location.href = 'verificando.html'; });
});