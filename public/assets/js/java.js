document.querySelectorAll('form[onsubmit]').forEach(function (form) {
    form.onsubmit = null;
    form.removeAttribute('onsubmit');

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const kotak = document.createElement('dialog');
        kotak.style.cssText = 'margin:auto; padding:25px; width:320px; max-width:90%; border:2px solid #c81e93; border-radius:12px; background:#fdf2fa; text-align:center;';
        kotak.innerHTML = '<p style="font-weight:bold; color:#ad1280;">Yakin ingin menghapus data ini?</p>';

        const tombol = 'margin:5px; padding:9px 22px; border-radius:6px; border:1px solid #c81e93; cursor:pointer;';

        const ya = document.createElement('button');
        ya.textContent = 'Ya, hapus';
        ya.style.cssText = tombol + 'background:#c81e93; color:#fff;';
        ya.onclick = function () { form.submit(); };

        const batal = document.createElement('button');
        batal.textContent = 'Batal';
        batal.style.cssText = tombol + 'background:#fff; color:#c81e93;';
        batal.onclick = function () { kotak.close(); };

        kotak.addEventListener('close', function () { kotak.remove(); });
        kotak.append(batal, ya);
        document.body.append(kotak);
        kotak.showModal();
    });
});