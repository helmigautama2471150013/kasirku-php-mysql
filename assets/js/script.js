
let keranjang=[];

function tambahKeranjang(id,nama,harga,stok){
let i=keranjang.find(v=>v.id==id);
if(i){if(i.qty<stok)i.qty++;}
else keranjang.push({id,nama,harga,stok,qty:1});
render();
}

function render(){
let total=0;

keranjangList=document.getElementById("keranjang-list");

keranjangList.innerHTML=keranjang.map((x,i)=>{
let sub=x.qty*x.harga;
total+=sub;

return `
<div class='cart-item'>
<div>${x.nama}</div>
<div>
<button type='button' onclick='qty(${i},-1)'>−</button>
${x.qty}
<button type='button' onclick='qty(${i},1)'>+</button>
</div>
<div>Rp ${sub.toLocaleString('id-ID')}</div>
</div>`;
}).join("");

document.getElementById("total").value="Rp "+total.toLocaleString("id-ID");
total_hidden.value=total;
data_keranjang.value=JSON.stringify(
keranjang.map(x=>({id:x.id,jumlah:x.qty,subtotal:x.qty*x.harga}))
);

hitungKembalian();
}

function qty(i,v){
keranjang[i].qty+=v;
if(keranjang[i].qty<=0)keranjang.splice(i,1);
render();
}

function hitungKembalian(){
let t=+total_hidden.value||0;
let b=+bayar.value||0;
let k=Math.max(0,b-t);
kembalian.value="Rp "+k.toLocaleString("id-ID");
kembalian_hidden.value=k;
}

function siapkanDataTransaksi(){
if(!keranjang.length){alert("Keranjang kosong");return false;}
if((+bayar.value)<(+total_hidden.value)){alert("Bayar kurang");return false;}
return true;
}
