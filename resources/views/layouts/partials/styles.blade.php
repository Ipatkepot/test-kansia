<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body { font-family: 'Public Sans', sans-serif; background-color: #f5f5f9; overflow-x: hidden; }
    .layout-wrapper { display: flex; width: 100%; min-height: 100vh; }
    #sidebar { width: 260px; min-width: 260px; background: #fff; box-shadow: 0 0.125rem 0.375rem 0 rgba(161, 172, 184, 0.12); z-index: 1000; }
    .sidebar-header { padding: 1.5rem; display: flex; align-items: center; font-weight: 700; font-size: 1.5rem; color: #696cff; text-decoration: none; }
    .menu-inner { padding: 0.5rem 1rem; list-style: none; }
    .menu-link { display: flex; align-items: center; padding: 0.625rem 1rem; color: #697a8d; text-decoration: none; border-radius: 0.375rem; transition: 0.3s; }
    .menu-link:hover, .menu-item.active .menu-link { background-color: rgba(105, 108, 255, 0.1) !important; color: #696cff !important; }
    .menu-link i { margin-right: 0.8rem; font-size: 1.1rem; width: 20px; text-align: center; }
    .layout-page { flex: 1; display: flex; flex-direction: column; min-width: 0; }
    .content-navbar { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(8px); padding: 0.5rem 1.5rem; margin: 0.75rem 1.5rem; border-radius: 0.5rem; box-shadow: 0 0 0.375rem 0 rgba(161, 172, 184, 0.12); }
</style>