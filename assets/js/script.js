// ===============================
// JAM DIGITAL
// ===============================

function tampilJam(){

const sekarang = new Date();

const opsi = {
weekday:'long',
year:'numeric',
month:'long',
day:'numeric',
hour:'2-digit',
minute:'2-digit',
second:'2-digit'
};

const jam = document.getElementById("jam");

if(jam){
jam.innerHTML = sekarang.toLocaleDateString('id-ID', opsi);
}

}

tampilJam();


// ===============================
// KONFIRMASI LOGOUT
// ===============================

function konfirmasiLogout(){

return confirm("Yakin ingin logout?");

}


// ===============================
// PENCARIAN DATA EVENT
// ===============================

function cariEvent(){

let input = document.getElementById("search");

if(!input) return;

let filter = input.value.toUpperCase();

let tr = document.querySelectorAll("tbody tr");

tr.forEach(function(baris){

let isi = baris.innerText.toUpperCase();

if(isi.indexOf(filter)>-1){

baris.style.display="";

}else{

baris.style.display="none";

}

});

}