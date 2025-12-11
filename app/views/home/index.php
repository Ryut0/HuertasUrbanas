<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Huertas Urbanas - Inicio</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
  <!-- NAVBAR -->
  <nav class="fixed top-0 left-0 w-full bg-white shadow z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
      <h1 class="text-2xl font-extrabold text-green-600">🌱 HuertasUrbanas</h1>
      <div class="space-x-6 hidden md:flex">
        <a href="#hero" class="hover:text-green-600 font-medium">Inicio</a>
        <a href="#features" class="hover:text-green-600 font-medium">Características</a>
        <a href="#huertos" class="hover:text-green-600 font-medium">Huertos</a>
        <a href="#contacto" class="hover:text-green-600 font-medium">Contacto</a>
      </div>
      <a href="<?= APP_URL ?>/login" class="hidden md:block px-4 py-2 rounded-xl bg-green-600 text-white font-semibold hover:bg-green-700 transition">Entrar</a>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <section id="hero" class="pt-32 pb-20 bg-gradient-to-b from-green-100 to-white">
    <div class="max-w-6xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center">
      <div>
        <h2 class="text-5xl font-extrabold text-gray-800 leading-tight">
          Agricultura urbana <span class="text-green-600">inteligente</span> al alcance de todos
        </h2>
        <p class="mt-4 text-lg text-gray-600">
          Gestiona parcelas, huertos, cultivos y mucho más desde una plataforma moderna con un diseño impecable.
        </p>
        <div class="mt-6 flex space-x-4">
          <a href="<?= APP_URL ?>/huertas" class="px-6 py-3 bg-green-600 text-white font-semibold rounded-xl shadow hover:bg-green-700 transition">Empezar ahora</a>
          <a href="#features" class="px-6 py-3 bg-white border border-gray-300 font-semibold rounded-xl shadow hover:bg-gray-100 transition">Saber más</a>
        </div>
      </div>
      <div>
        <img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6" class="rounded-3xl shadow-xl" />
      </div>
    </div>
  </section>

  <!-- FEATURES -->
  <section id="features" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
      <h3 class="text-4xl font-extrabold text-center text-gray-800 mb-12">¿Qué puedes hacer?</h3>

      <div class="grid md:grid-cols-3 gap-10">
        <div class="p-8 bg-gray-100 rounded-3xl shadow hover:shadow-xl transition">
          <div class="text-green-600 text-4xl mb-4">🌿</div>
          <h4 class="text-2xl font-bold mb-2">Gestionar Huertos</h4>
          <p class="text-gray-600">Controla huertos urbanos, parcelas y cultivos de manera organizada y visual.</p>
        </div>

        <div class="p-8 bg-gray-100 rounded-3xl shadow hover:shadow-xl transition">
          <div class="text-green-600 text-4xl mb-4">📊</div>
          <h4 class="text-2xl font-bold mb-2">Panel Inteligente</h4>
          <p class="text-gray-600">Estadísticas en tiempo real, gráficos e información clave sobre tus cultivos.</p>
        </div>

        <div class="p-8 bg-gray-100 rounded-3xl shadow hover:shadow-xl transition">
          <div class="text-green-600 text-4xl mb-4">👥</div>
          <h4 class="text-2xl font-bold mb-2">Usuarios y Roles</h4>
          <p class="text-gray-600">Administra propietarios, gestores y visitantes con diferentes niveles de acceso.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- HUERTOS GALERÍA -->
  <section id="huertos" class="py-20 bg-green-50">
    <div class="max-w-7xl mx-auto px-6">
      <h3 class="text-4xl font-extrabold text-center text-gray-800 mb-12">Galería de Huertos</h3>

      <div class="grid md:grid-cols-3 gap-8">
        <img src="https://i.ytimg.com/vi/IVIAJJpuuk0/maxresdefault.jpg" class="rounded-2xl shadow-lg hover:scale-105 transition" />
        <img src="https://img.freepik.com/fotos-premium/huerta-agricultores_24883-2578.jpg" class="rounded-2xl shadow-lg hover:scale-105 transition" />
        <img src="https://f.hubspotusercontent00.net/hubfs/7215307/Pros%20y%20contras%20de%20la%20instalaci%C3%B3n%20de%20huertos%20urbanos%20en%20empresas.jpg" class="rounded-2xl shadow-lg hover:scale-105 transition" />
      </div>
    </div>
  </section>

  <!-- CONTACTO -->
  <section id="contacto" class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
      <div>
        <h3 class="text-4xl font-extrabold mb-4 text-gray-800">Contáctanos</h3>
        <p class="text-gray-600 mb-6">¿Tienes preguntas? ¿Quieres integrar tu huerto al sistema? Escríbenos.</p>

        <form class="space-y-4">
          <input type="text" placeholder="Nombre" class="w-full p-3 rounded-xl border border-gray-300" />
          <input type="email" placeholder="Correo" class="w-full p-3 rounded-xl border border-gray-300" />
          <textarea placeholder="Mensaje" class="w-full p-3 rounded-xl border border-gray-300 h-32"></textarea>
          <button class="px-6 py-3 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition">Enviar</button>
        </form>
      </div>

      <div>
        <img src="https://fotografias.lasexta.com/clipping/cmsimages01/2022/04/22/AA189049-C6F8-4FC6-86FF-1D0177E5ECC3/chernobil-invadida-vegetacion-mas-30-anos-despues-accidente-nuclear_104.jpg?crop=3107,3107,x703,y0&width=1200&height=1200&optimize=low&format=webply     " class="rounded-3xl shadow-xl" />
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="py-8 bg-gray-900 text-center text-gray-400">
    © 2025 HuertasUrbanas — Todos los derechos reservados.
  </footer>
</body>
</html>
