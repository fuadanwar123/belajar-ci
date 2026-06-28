<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link <?= (uri_string() == '') ? '' : 'collapsed' ?>" href="<?= base_url('/') ?>">
                <i class="bi bi-grid"></i>
                <span>Home</span>
            </a>
        </li><li class="nav-item">
            <a class="nav-link <?= (uri_string() == 'keranjang') ? '' : 'collapsed' ?>" href="<?= base_url('keranjang') ?>">
                <i class="bi bi-cart-check"></i>
                <span>Keranjang</span>
            </a>
        </li><?php if (session()->get('role') == 'admin') : ?>
            <li class="nav-item">
                <a class="nav-link <?= (uri_string() == 'produk') ? '' : 'collapsed' ?>" href="<?= base_url('produk') ?>">
                    <i class="bi bi-receipt"></i>
                    <span>Produk</span>
                </a>
            </li><?php endif; ?>

    </ul>

</aside>```

---

## 🔍 Penjelasan Detail Penerapan Logika

### 1. Highlight Menu Aktif dengan Ternary Operator
Kunci dari *highlight* menu pada template NiceAdmin terletak pada ada atau tidaknya class `collapsed`.
* Jika `uri_string()` cocok dengan halaman yang sedang dibuka, kita mencetak string kosong `""` (artinya menu sedang aktif/terbuka, sehingga teks dan ikon akan menyala biru).
* Jika tidak cocok, kita mencetak `"collapsed"` (artinya menu tidak aktif, sehingga visualnya meredup/abu-abu).

### 2. Sintaks Alternatif Kontrol Hak Akses (`if : endif;`)
Pada baris menu Produk, penulisan kurung kurawal bawaan PHP digantikan dengan gaya alternatif:
```php
<?php if (session()->get('role') == 'admin') : ?>
    <?php endif; ?> 