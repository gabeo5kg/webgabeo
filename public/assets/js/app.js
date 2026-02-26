document.addEventListener('DOMContentLoaded', () => {
  const snowContainer = document.getElementById('snow');
  function makeSnow(){
    const flake = document.createElement('span');
    flake.className = 'snowflake';
    flake.textContent = ['❅','❆','❄'][Math.floor(Math.random()*3)];
    flake.style.left = Math.random()*100 + 'vw';
    flake.style.setProperty('--size', (10+Math.random()*20)+'px');
    flake.style.setProperty('--dur', (4+Math.random()*4)+'s');  // rơi nhanh hơn
    snowContainer.appendChild(flake);
    setTimeout(()=>flake.remove(), 9000);
  }
  // tăng mật độ: 40 bông/giây
  setInterval(makeSnow, 60);
});
