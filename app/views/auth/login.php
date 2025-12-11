<?php ob_start(); ?>

<div class="min-h-screen flex font-sans bg-gradient-to-br from-cyan-50 via-green-50 to-cyan-100">

  <!-- Sección izquierda: Más ancha y con espacio para imágenes -->
  <div class="hidden lg:flex lg:w-3/5 bg-gradient-to-br from-cyan-600 to-green-600 text-white p-10 flex-col justify-between rounded-r-3xl shadow-2xl relative overflow-hidden">
    
    <!-- Fondo decorativo opcional -->
    <div class="absolute inset-0 opacity-10">
      <div class="absolute top-10 right-10 w-64 h-64 bg-white rounded-full"></div>
      <div class="absolute bottom-20 left-20 w-48 h-48 bg-white rounded-full"></div>
    </div>
    
    <div class="relative z-10 space-y-10">
      <!-- Logo y título principal - Tamaños ajustados -->
      <div class="mb-10">
        <div class="flex items-center space-x-4 mb-6">
          <!-- Espacio para logo/imagen -->
          <div class="bg-white/20 p-3 rounded-2xl shadow-lg">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
              <path d="M12 14l9-5-9-5-9 5 9 5z" />
              <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
            </svg>
          </div>
          <div>
            <h2 class="text-3xl font-bold mb-1">Huertas Urbanas</h2>
            <p class="text-cyan-100 text-base">Sistema de Gestión Integral</p>
          </div>
        </div>
        
        <!-- Imagen -->
        <div class="mt-7 rounded-2xl overflow-hidden shadow-2xl">
          <img 
            src="https://uvn-brightspot.s3.amazonaws.com/assets/vixes/btg/series.batanga.com/files/The-Walking-Dead-animales-podridos-Critica-04-x-01-1.jpg" 
            alt="Huertas Urbanas" 
            class="w-full h-56 object-cover"
          >
        </div>
      </div>

      <!-- Texto destacado - Tamaños ajustados -->
      <div class="space-y-6">
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 border border-white/20 shadow-lg">
          <div class="flex items-start space-x-4">
            <div class="bg-white/20 p-3 rounded-xl flex-shrink-0">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-semibold mb-2">Acceso Rápido</h3>
              <p class="text-cyan-100 text-sm leading-relaxed">Accede a tu panel de control desde cualquier dispositivo con conexión a internet.</p>
            </div>
          </div>
        </div>

        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 border border-white/20 shadow-lg">
          <div class="flex items-start space-x-4">
            <div class="bg-white/20 p-3 rounded-xl flex-shrink-0">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-semibold mb-2">Seguridad Garantizada</h3>
              <p class="text-cyan-100 text-sm leading-relaxed">Tus datos están protegidos con encriptación de última generación.</p>
            </div>
          </div>
        </div>

        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 border border-white/20 shadow-lg">
          <div class="flex items-start space-x-4">
            <div class="bg-white/20 p-3 rounded-xl flex-shrink-0">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-semibold mb-2">Soporte 24/7</h3>
              <p class="text-cyan-100 text-sm leading-relaxed">Nuestro equipo está disponible para ayudarte en cualquier momento.</p>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Espacio adicional para más contenido -->
      <div class="bg-white/5 rounded-2xl p-5 mt-6">
        <h4 class="text-base font-semibold mb-3 text-center">¿Primera vez aquí?</h4>
        <p class="text-cyan-100 text-sm text-center mb-3">
          Regístrate para acceder a todas las funcionalidades del sistema.
        </p>
        <div class="text-center">
          <a href="#" class="inline-block bg-white/20 hover:bg-white/30 text-white font-semibold py-2 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 text-sm">
            Crear una cuenta
          </a>
        </div>
      </div>
    </div>

    <!-- Pie de sección -->
    <div class="relative z-10 mt-10 pt-6 border-t border-white/30">
      <p class="text-center text-cyan-100 text-sm">
        © <?= date('Y') ?> Huertas Urbanas. Cultivando comunidades.
      </p>
      <div class="flex justify-center space-x-4 mt-3">
        <a href="#" class="text-cyan-100 hover:text-white transition">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
          </svg>
        </a>
        <a href="#" class="text-cyan-100 hover:text-white transition">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/>
          </svg>
        </a>
        <a href="#" class="text-cyan-100 hover:text-white transition">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/>
            <circle cx="4" cy="4" r="2"/>
          </svg>
        </a>
      </div>
    </div>

  </div>

  <!-- Sección derecha: Formulario -->
  <div class="w-full lg:w-2/5 flex items-center justify-center p-4 lg:p-6">
    <div class="w-full max-w-sm space-y-6">

      <!-- Logo móvil -->
      <div class="lg:hidden text-center mb-6">
        <div class="inline-block p-3 bg-gradient-to-r from-cyan-600 to-green-600 rounded-xl mb-3">
          <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path d="M12 14l9-5-9-5-9 5 9 5z" />
            <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
          </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-1">Huertas Urbanas</h2>
        <p class="text-gray-600 text-base">Sistema de Gestión</p>
      </div>

      <div class="bg-white rounded-2xl shadow-xl p-6 lg:p-8">
        <div class="text-center mb-8">
          <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Acceso al Sistema
          </h1>
          <p class="text-gray-600 text-sm">
            Ingresa con tus credenciales para continuar
          </p>
        </div>

        <form action="<?= APP_URL ?>/login/authenticate" method="POST" class="space-y-6">
          
          <div class="space-y-4">
            <!-- Campo Email -->
            <div>
              <label for="email" class="block text-xs font-medium text-gray-700 mb-1 ml-1">
                Correo Electrónico
              </label>
              <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400 group-focus-within:text-cyan-500 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </div>
                <input
                  type="email"
                  name="email"
                  id="email"
                  required
                  placeholder="tucorreo@ejemplo.com"
                  class="w-full pl-10 pr-3 py-3 rounded-xl border border-gray-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100 focus:outline-none transition-all duration-200 text-sm"
                />
              </div>
            </div>

            <!-- Campo Contraseña -->
            <div>
              <label for="password" class="block text-xs font-medium text-gray-700 mb-1 ml-1">
                Contraseña
              </label>
              <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400 group-focus-within:text-green-500 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </div>
                <input
                  type="password"
                  name="password"
                  id="password"
                  required
                  placeholder="Tu contraseña"
                  class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-300 focus:border-green-500 focus:ring-2 focus:ring-green-100 focus:outline-none transition-all duration-200 text-sm"
                />
                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                  <svg class="h-5 w-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Opciones -->
          <div class="flex items-center justify-between">
            <label class="flex items-center space-x-2 cursor-pointer">
              <div class="relative">
                <input type="checkbox" name="remember" class="sr-only peer" />
                <div class="w-4 h-4 bg-gray-200 rounded peer-checked:bg-gradient-to-r peer-checked:from-cyan-500 peer-checked:to-green-500 transition-all"></div>
                <svg class="w-2.5 h-2.5 text-white absolute top-0.5 left-0.5 hidden peer-checked:block" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                  <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </div>
              <span class="text-gray-700 text-xs font-medium">Recordarme</span>
            </label>
            <a href="#" class="text-cyan-600 hover:text-cyan-800 font-semibold text-xs transition-colors">
              ¿Olvidaste tu contraseña?
            </a>
          </div>

          <!-- Botón de Ingreso -->
          <button
            type="submit"
            class="w-full bg-gradient-to-r from-cyan-500 to-green-500 hover:from-cyan-600 hover:to-green-600 text-white font-bold py-3 rounded-xl shadow hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200 text-sm"
          >
            <span class="flex items-center justify-center space-x-2">
              <span>Ingresar al Sistema</span>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M13 7l5 5m0 0l-5 5m5-5H6" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </button>

        </form>

        <!-- Mensaje adicional -->
        <div class="mt-8 pt-6 border-t border-gray-100 text-center">
          <p class="text-gray-600 text-xs mb-2">
            ¿Necesitas ayuda? 
          </p>
          <a href="#" class="text-cyan-600 hover:text-cyan-800 font-semibold inline-flex items-center space-x-1 text-xs">
            <span>Contáctanos</span>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
        </div>
      </div>
    </div>
  </div>

</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/auth.php';
?>