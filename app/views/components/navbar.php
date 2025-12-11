<nav class="bg-gradient-to-r from-green-700 to-green-600 text-white shadow-xl sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">

            <!-- LOGO -->
            <a href="<?= APP_URL ?>/dashboard" 
               class="text-2xl font-bold flex items-center gap-2 hover:opacity-90 transition">
                🌱 <span>Huertas Urbanas</span>
            </a>

            <!-- BOTÓN HAMBURGUESA -->
            <button id="menu-btn" 
                class="md:hidden text-3xl focus:outline-none transition-transform duration-300">
                ☰
            </button>

            <!-- MENÚ DESKTOP -->
            <div id="menu" class="hidden md:flex items-center space-x-8 font-medium">

                <a href="<?= APP_URL ?>/parcelas" 
                   class="menu-link">🌾 Parcelas</a>

                <a href="<?= APP_URL ?>/plantas" 
                   class="menu-link">🌿 Plantas</a>

                <a href="<?= APP_URL ?>/cultivos" 
                   class="menu-link">🌱 Cultivos</a>

                <a href="<?= APP_URL ?>/personas" 
                   class="menu-link">👥 Personas</a>

                <a href="<?= APP_URL ?>/participacion" 
                   class="menu-link">🤝 Participación</a>

                <?php if(Auth::check()): ?>
                    <a href="<?= APP_URL ?>/logout" 
                       class="px-4 py-2 bg-red-600 rounded-lg hover:bg-red-700 transition font-semibold shadow">
                        Salir
                    </a>
                <?php else: ?>
                    <a href="<?= APP_URL ?>/login" 
                       class="px-4 py-2 bg-green-500 rounded-lg hover:bg-green-600 transition font-semibold shadow">
                        Ingresar
                    </a>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- MENÚ MÓVIL -->
    <div id="mobile-menu" 
         class="hidden md:hidden bg-green-600 px-4 pt-2 pb-4 space-y-3 animate-slideDown">

        <a href="<?= APP_URL ?>/parcelas" class="mobile-link">🌾 Parcelas</a>
        <a href="<?= APP_URL ?>/plantas" class="mobile-link">🌿 Plantas</a>
        <a href="<?= APP_URL ?>/cultivos" class="mobile-link">🌱 Cultivos</a>
        <a href="<?= APP_URL ?>/personas" class="mobile-link">👥 Personas</a>
        <a href="<?= APP_URL ?>/participacion" class="mobile-link">🤝 Participación</a>

        <?php if(Auth::check()): ?>
            <a href="<?= APP_URL ?>/logout"
               class="block bg-red-600 px-4 py-2 rounded-lg hover:bg-red-700 text-center font-semibold">
                Salir
            </a>
        <?php else: ?>
            <a href="<?= APP_URL ?>/login"
               class="block bg-green-500 px-4 py-2 rounded-lg hover:bg-green-600 text-center font-semibold">
                Ingresar
            </a>
        <?php endif; ?>
    </div>
</nav>

<!-- ESTILOS EXTRA -->
<style>
    .menu-link {
        position: relative;
        transition: color 0.3s;
    }
    .menu-link:hover {
        color: #d1fae5; /* verde claro */
    }
    /* Línea animada debajo */
    .menu-link::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -3px;
        width: 0%;
        height: 2px;
        background: #a7f3d0; /* verde suave */
        transition: width 0.3s;
        border-radius: 4px;
    }
    .menu-link:hover::after {
        width: 100%;
    }

    .mobile-link {
        display: block;
        padding: 8px 0;
        font-size: 1.1rem;
        transition: color 0.2s;
        color: white;
    }
    .mobile-link:hover {
        color: #a7f3d0;
    }

    /* Animación slideDown */
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .animate-slideDown { animation: slideDown 0.25s ease-out; }
</style>

<!-- SCRIPT -->
<script>
    const btn = document.getElementById("menu-btn");
    const mobile = document.getElementById("mobile-menu");

    btn.addEventListener("click", () => {
        mobile.classList.toggle("hidden");
        btn.textContent = mobile.classList.contains("hidden") ? "☰" : "✖";
    });
</script>
