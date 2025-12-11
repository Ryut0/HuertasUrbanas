<aside id="sidebar"
    class="fixed top-0 left-0 h-full text-gray-200 bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900
           shadow-xl w-64 transform transition-all duration-300 z-50">

    <!-- HEADER -->
    <div class="flex items-center justify-between px-4 py-4 border-b border-gray-700/40">
        <div class="flex items-center gap-3">
            <span class="text-3xl">🌱</span>
            <span class="text-xl font-semibold sidebar-text">Huertas Urbanas</span>
        </div>

        <!-- Toggle -->
        <button id="toggle-sidebar"
                class="text-lg bg-gray-700/60 hover:bg-gray-600/60 text-gray-200 
                       p-1.5 rounded-full shadow transition">
            ⮜
        </button>
    </div>

    <!-- MENÚ -->
    <nav class="px-3 py-6 space-y-2">

        <p class="sidebar-text text-gray-400 text-xs uppercase tracking-wide ml-2 mb-1">
            Navegación
        </p>

        <a href="<?= APP_URL ?>/parcelas" class="menu-item">
            🌾 <span class="sidebar-text">Parcelas</span>
        </a>

        <a href="<?= APP_URL ?>/plantas" class="menu-item">
            🌿 <span class="sidebar-text">Plantas</span>
        </a>

        <a href="<?= APP_URL ?>/cultivos" class="menu-item">
            🌱 <span class="sidebar-text">Cultivos</span>
        </a>

        <a href="<?= APP_URL ?>/personas" class="menu-item">
            👥 <span class="sidebar-text">Personas</span>
        </a>

        <a href="<?= APP_URL ?>/participacion" class="menu-item">
            🤝 <span class="sidebar-text">Participación</span>
        </a>

        <div class="pt-6 border-t border-gray-700/50"></div>

        <?php if(Auth::check()): ?>
            <a href="<?= APP_URL ?>/logout" class="menu-btn bg-red-600 hover:bg-red-700">
                <span class="sidebar-text">Salir</span>
            </a>
        <?php else: ?>
            <a href="<?= APP_URL ?>/login" class="menu-btn bg-green-600 hover:bg-green-700">
                <span class="sidebar-text">Ingresar</span>
            </a>
        <?php endif; ?>
    </nav>
</aside>


<!-- ESTILOS -->
<style>

    /* Items del menú */
    .menu-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 14px;
        border-radius: 8px;
        font-size: 15px;
        color: #e5e7eb;
        transition: 0.25s;
        background: transparent;
    }

    .menu-item:hover {
        background: rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(4px);
        transform: translateX(6px);
    }

    /* Botones grandes */
    .menu-btn {
        display: flex;
        justify-content: center;
        padding: 12px;
        color: white;
        border-radius: 8px;
        font-weight: bold;
        transition: 0.25s;
    }

    /* Mini sidebar */
    .sidebar-closed {
        width: 78px !important;
    }

    .sidebar-closed .sidebar-text {
        display: none;
    }

    .sidebar-closed #toggle-sidebar {
        transform: rotate(180deg);
    }

</style>

<!-- SCRIPT -->
<script>
    const sidebar = document.getElementById("sidebar");
    const toggleBtn = document.getElementById("toggle-sidebar");

    toggleBtn.addEventListener("click", () => {
        sidebar.classList.toggle("sidebar-closed");

        // Ajustar contenido
        document.getElementById("main-content").style.marginLeft =
            sidebar.classList.contains("sidebar-closed")
                ? "78px"
                : "256px";
    });
</script>
