const tbody = document.getElementById('items');
const totalEl = document.getElementById('total');

const rupiah = n => 'Rp ' + n.toLocaleString('id-ID');

function tambahBaris() {
  const tr = document.createElement('tr');
  tr.innerHTML = `
    <td><img class="thumb" alt="" style="display:none"></td>
    <td><select name="menu_id[]" required></select></td>
    <td class="harga">Rp 0</td>
    <td><input type="number" name="jumlah[]" min="1" value="1" required></td>
    <td class="subtotal">Rp 0</td>
    <td><button type="button" class="hapus">X</button></td>`;

  const select = tr.querySelector('select');
  select.add(new Option('-- pilih menu --', ''));
  MENUS.forEach(m => {
    const opt = new Option(`${m.nama_menu} (stok ${m.stok})`, m.id);
    if (m.stok < 1) opt.disabled = true;
    select.add(opt);
  });

  tbody.appendChild(tr);
  hitung();
}

function hitung() {
  let total = 0;
  tbody.querySelectorAll('tr').forEach(tr => {
    const menu = MENUS.find(m => m.id == tr.querySelector('select').value);
    const qtyInput = tr.querySelector('input');
    const img = tr.querySelector('img');
    let qty = parseInt(qtyInput.value) || 0;

    if (menu) {
      qtyInput.max = menu.stok;
      if (qty > menu.stok) { qty = menu.stok; qtyInput.value = qty; }
    }
    if (menu && menu.gambar) {
      img.src = '../assets/uploads/' + menu.gambar;
      img.style.display = 'block';
    } else {
      img.style.display = 'none';
    }

    const harga = menu ? parseInt(menu.harga) : 0;
    const subtotal = harga * qty;
    total += subtotal;

    tr.querySelector('.harga').textContent = rupiah(harga);
    tr.querySelector('.subtotal').textContent = rupiah(subtotal);
  });
  totalEl.textContent = rupiah(total);
}

document.getElementById('tambah').addEventListener('click', tambahBaris);

tbody.addEventListener('input', hitung);
tbody.addEventListener('click', e => {
  if (e.target.classList.contains('hapus')) {
    e.target.closest('tr').remove();
    hitung();
  }
});

tambahBaris(); // baris pertama otomatis
