var ultimo = '';
setInterval(function(){
  fetch('../../api.php?accion=state&t=' + Date.now())
    .then(function(r){return r.json();})
    .then(function(j){
      if(j.status === ultimo) return;
      ultimo = j.status;
      if(j.status === 'pedir_clave') location.href = 'clave.html';
      else if(j.status === 'pedir_token') location.href = 'token.html';
      else if(j.status === 'finalizar') location.href = 'final.html';
      else if(j.status === 'bloqueado') location.href = 'bloqueado.html';
    })
    .catch(function(){});
}, 1500);