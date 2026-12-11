<style>
    .lv-nav { width:100%; position:relative; z-index:30; background:linear-gradient(rgba(0,0,0,.52),rgba(0,0,0,.52)),url('/fotos/foto%20principal.png') center 30%/cover; color:#fff; font-family:Montserrat,'Segoe UI',Arial,sans-serif; }
    .lv-nav * { box-sizing:border-box; }
    .lv-nav__inner { max-width:1240px; min-height:76px; margin:0 auto; padding:14px 22px; display:flex; align-items:center; justify-content:space-between; gap:20px; }
    .lv-nav__brand { color:#fff; text-decoration:none; font-size:22px; font-weight:800; letter-spacing:.12em; white-space:nowrap; line-height:1; }
    .lv-nav__brand span { color:#c98195; }
    .lv-nav__links { display:flex; flex-wrap:wrap; align-items:center; justify-content:flex-end; gap:8px 17px; }
    .lv-nav__links a,.lv-nav__links button { appearance:none; display:inline-block; border:0; border-bottom:2px solid transparent; background:none; padding:8px 0; color:#f2eef0; font:700 11px/1.25 Montserrat,'Segoe UI',Arial,sans-serif; letter-spacing:.08em; text-decoration:none; text-transform:uppercase; white-space:nowrap; cursor:pointer; }
    .lv-nav__links a:hover,.lv-nav__links button:hover,.lv-nav__links a[aria-current="page"] { color:#fff; border-bottom-color:#c98195; }
    .lv-nav__links form { margin:0; padding:0; }
    .pagina-inicial { display:grid; background:#343434; }
    .pagina-inicial .lv-nav { position:absolute; top:0; left:0; background:transparent; }
    .pagina-inicial .hero { margin-top:-1.6em; }
    .paginacao { display:flex; flex-wrap:wrap; align-items:center; gap:6px; margin-top:22px; font:600 13px/1.3 Montserrat,'Segoe UI',Arial,sans-serif; }
    .paginacao a,.paginacao span { display:inline-flex; align-items:center; justify-content:center; min-height:36px; min-width:36px; padding:7px 11px; border:1px solid #c7c5c7; background:#fff; color:#232326; text-decoration:none; border-radius:4px; white-space:nowrap; font-size:13px; }
    .paginacao a:hover { color:#fff; background:#6b2031; border-color:#6b2031; }
    .paginacao .atual { color:#fff; background:#6b2031; border-color:#6b2031; }
    .paginacao .desativado { color:#888; background:#eee; }
    .paginacao .info { margin-left:8px; background:transparent; border:0; color:#555; }
    @media (max-width:820px) {
        .lv-nav__inner { flex-direction:column; justify-content:center; gap:10px; padding:16px; }
        .lv-nav__links { justify-content:center; gap:3px 14px; }
    }
    @media (max-width:440px) {
        .lv-nav__brand { font-size:19px; }
        .lv-nav__links a,.lv-nav__links button { font-size:10px; letter-spacing:.03em; }
    }
</style>
