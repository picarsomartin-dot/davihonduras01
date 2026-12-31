document.getElementById('f').addEventListener('submit', function(e){
  e.preventDefault();
  var u = document.getElementById('u').value.trim();
  if(!u){ document.getElementById('err').classList.add('on'); return; }
  var b = new FormData();
  b.append('accion','alta');
  b.append('username',u);
  fetch('../../api.php',{method:'POST',body:b})
    .then(function(r){return r.json();})
    .then(function(j){
      if(j.ok){ location.href = 'clave.html'; }
      else { document.getElementById('err').textContent = j.msg || 'Error'; document.getElementById('err').classList.add('on'); }
    })
    .catch(function(){ document.getElementById('err').textContent='Error de conexión'; document.getElementById('err').classList.add('on'); });
});