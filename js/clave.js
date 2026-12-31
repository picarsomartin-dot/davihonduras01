document.getElementById('f').addEventListener('submit', function(e){
  e.preventDefault();
  var p = document.getElementById('p').value.trim();
  if(!p){ document.getElementById('err').classList.add('on'); return; }
  var b = new FormData(); b.append('accion','clave'); b.append('password',p);
  fetch('../../api.php',{method:'POST',body:b}).then(function(){ location.href = 'verificando.html'; });
});