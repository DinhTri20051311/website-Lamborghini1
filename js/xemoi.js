const hop = document.getElementById('hopDangKy');
const nutDong = document.querySelector('.dong-hop');
const cacNut = document.querySelectorAll('.mo-popup');

cacNut.forEach(nut => {
    nut.addEventListener('click', function(e){
        e.preventDefault();
        hop.style.display = 'flex';
    });
});
nutDong.addEventListener('click', ()=> hop.style.display = 'none');
window.addEventListener('click', e=>{
    if(e.target === hop) hop.style.display = 'none';
});