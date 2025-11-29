<?php $viewPath = __FILE__; ?>

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="tarjeta-fondo p-4 p-md-5">
          <h1 class="h4 text-center mb-4">Iniciar sesión</h1>
          
          <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
              <?= e($error) ?>
            </div>
          <?php endif; ?>
          
          <form method="post" action="<?= base_url('auth/login') ?>">
            <div class="mb-3">
              <label class="form-label">Correo electrónico</label>
              <input type="email" name="email" class="form-control" placeholder="tucorreo@ejemplo.com" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Contraseña</label>
              <input type="password" name="password" class="form-control" placeholder="Tu contraseña" required>
            </div>
            <button type="submit" class="btn btn-degradado w-100">Entrar</button>
          </form>
          
          <p class="text-center mt-4 mb-0">
            ¿No tienes cuenta? <a href="<?= base_url('auth/signup') ?>">Créala aquí</a>
          </p>
  
        </div>
      </div>
    </div>
  </div>
</section>
