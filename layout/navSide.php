<aside id="navDesktop">
    <div class="container__navDeksTop">
        <div class="container__logo">
            <img src="assets/logo_semicolon.jpg-removebg-preview.png" alt="logoSemicolon">
            <div class="namaLogo">
                <h3>Semicolon</h3>
                <p>Unit Produksi</p>
            </div>
        </div>
        <nav id="deksMainNav">
            <ul>
                <li>
                    <h5>ADMINISTRASI</h5>
                </li>
                <li>
                    <button type="button" id="dashboard" class="buttonNavDeks">
                        <span class="material-symbols-rounded">
                            home
                        </span>
                        <h4>Dashboard</h4>
                    </button>
                </li>
                <li>
                    <button type="button" id="layananBarang" class="buttonNavDeks">
                        <span class="material-symbols-rounded">
                            work
                        </span>
                        <h4>Layanan & Barang</h4>
                    </button>
                </li>
                <li>
                    <button type="button" id="transaksi" class="buttonNavDeks">
                        <span class="material-symbols-rounded">
                            request_quote
                        </span>
                        <h4>Transaksi</h4>
                    </button>
                </li>
                <li>
                    <button type="button" id="pengeluaran" class="buttonNavDeks">
                        <span class="material-symbols-rounded">
                            payments
                        </span>
                        <h4>Pengeluaran</h4>
                    </button>
                </li>

                <li>
                    <button type="button" id="laporanUnit" class="buttonNavDeks">
                        <span class="material-symbols-rounded">
                            bar_chart
                        </span>
                        <h4>Laporan Unit</h4>
                    </button>
                </li>

            </ul>
        </nav>
    </div>
    <div class="container__navDeksBot">
        <button type="button" id="setting" class="buttonNavDeks">
            <span class="material-symbols-rounded">
                settings
            </span>
            <h4>Setting</h4>
        </button>
        <button type="button" id="keluar" class="buttonNavDeks">
            <span class="material-symbols-rounded">
                logout
            </span>
            <h4>Keluar</h4>
        </button>
        <button type="button" id="btnToProfil" class="buttonNavProfil">
            <img src="assets/pp__illustrasi-register-removebg-preview.png" alt="profilAdmin">
            <div class="container__identitasAdmin">
                <h4>Admin</h4>
                <p>Semicolon group</p>
            </div>
        </button>
    </div>
</aside>
<script>
     const btnNavDeksSide = document.querySelectorAll('.buttonNavDeks')
        btnNavDeksSide.forEach((btnNav, i) => {
            btnNav.addEventListener('click', () => {
                const aktifEl = document.querySelector('.buttonNavDeks.deksNavActive')
                if (aktifEl) {
                    aktifEl.classList.remove('deksNavActive')
                    btnNavDeksSide[i].classList.add('deksNavActive')
                } else {
                    btnNavDeksSide[i].classList.add('deksNavActive')
                }
            })
        })
</script>