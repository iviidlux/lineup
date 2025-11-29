<?php $viewPath = __FILE__; ?>

<!-- Cropper.js CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Galería de Imágenes</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('barberia/panel') ?>">Panel</a></li>
                    <li class="breadcrumb-item active">Galería</li>
                </ol>
            </nav>
        </div>
        <a href="<?= base_url('barberia/panel') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje_tipo'] ?? 'info' ?> alert-dismissible fade show" role="alert">
            <?= $_SESSION['mensaje'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']); ?>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Formulario de subida -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-cloud-upload me-2"></i>Subir Nueva Imagen
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('barberia/subir_imagen') ?>" method="POST" enctype="multipart/form-data" id="form-subir-imagen">
                        <div class="mb-3">
                            <label class="form-label">Seleccionar imagen</label>
                            <input type="file" 
                                   name="imagen_original" 
                                   class="form-control" 
                                   accept="image/jpeg,image/png,image/webp"
                                   id="input-imagen">
                            <div class="form-text">
                                JPG, PNG o WEBP. Máx 5MB
                            </div>
                        </div>

                        <!-- Input oculto para la imagen recortada -->
                        <input type="hidden" name="imagen_cropped" id="imagen-cropped">

                        <!-- Vista previa de imagen recortada -->
                        <div id="preview-cropped" class="mb-3" style="display: none;">
                            <label class="form-label">Vista previa:</label>
                            <div class="position-relative">
                                <img id="preview-imagen" src="" alt="Vista previa" 
                                     class="img-fluid rounded border" style="max-height: 150px; width: 100%; object-fit: cover;">
                                <button type="button" class="btn btn-sm btn-light position-absolute top-0 end-0 m-1" 
                                        id="btn-change-crop" title="Editar recorte">
                                    <i class="bi bi-pencil"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Título (opcional)</label>
                            <input type="text" name="titulo" class="form-control" 
                                   placeholder="Ej: Interior del local" maxlength="100">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción (opcional)</label>
                            <textarea name="descripcion" class="form-control" rows="2"
                                      placeholder="Breve descripción de la imagen"></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary" id="btn-subir">
                                <i class="bi bi-upload me-2"></i>Subir Imagen
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-info bg-opacity-10">
                    <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Consejos</h6>
                </div>
                <div class="card-body">
                    <ul class="mb-0 small">
                        <li>La imagen principal aparece en los listados</li>
                        <li>Usa imágenes horizontales (16:9) para mejor vista</li>
                        <li>Muestra tu local, equipo y trabajos</li>
                        <li>Puedes recortar y ajustar antes de subir</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Galería de imágenes -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-images me-2"></i>Imágenes de la Barbería
                        <span class="badge bg-secondary ms-2"><?= count($imagenes ?? []) ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($imagenes)): ?>
                        <div class="row g-3" id="galeria-sortable">
                            <?php foreach ($imagenes as $img): ?>
                                <div class="col-md-6 col-lg-4" data-id="<?= $img['id_imagen'] ?>">
                                    <div class="card h-100 imagen-card <?= $img['es_principal'] ? 'border-primary' : '' ?>">
                                        <div class="position-relative">
                                            <img src="<?= asset_url($img['ruta']) ?>" 
                                                 class="card-img-top" 
                                                 alt="<?= e($img['titulo'] ?? 'Imagen') ?>"
                                                 style="height: 150px; object-fit: cover;">
                                            
                                            <?php if ($img['es_principal']): ?>
                                                <span class="position-absolute top-0 start-0 badge bg-primary m-2">
                                                    <i class="bi bi-star-fill me-1"></i>Principal
                                                </span>
                                            <?php endif; ?>

                                            <div class="position-absolute top-0 end-0 m-2">
                                                <div class="btn-group btn-group-sm">
                                                    <?php if (!$img['es_principal']): ?>
                                                        <a href="<?= base_url('barberia/imagen_principal/' . $img['id_imagen']) ?>" 
                                                           class="btn btn-light" title="Marcar como principal">
                                                            <i class="bi bi-star"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <a href="<?= base_url('barberia/eliminar_imagen/' . $img['id_imagen']) ?>" 
                                                       class="btn btn-danger"
                                                       onclick="return confirm('¿Eliminar esta imagen?')"
                                                       title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body p-2">
                                            <?php if (!empty($img['titulo'])): ?>
                                                <h6 class="card-title mb-1 small"><?= e($img['titulo']) ?></h6>
                                            <?php endif; ?>
                                            <small class="text-muted">
                                                <?= date('d/m/Y', strtotime($img['fecha_subida'])) ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-images" style="font-size: 4rem; opacity: 0.3;"></i>
                            <p class="mt-3 mb-0">No hay imágenes en la galería</p>
                            <small>Sube imágenes para mostrar tu barbería</small>
                        </div>
                    <?php endif; ?>

                    <!-- Imagen principal actual (de la tabla barberias) -->
                    <?php if (!empty($barberia['imagen']) && empty($imagenes)): ?>
                        <div class="mt-4 pt-4 border-top">
                            <h6 class="text-muted mb-3">Imagen anterior (migrar a galería)</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <img src="<?= barberia_img($barberia['imagen']) ?>" 
                                             class="card-img-top" 
                                             alt="Imagen principal"
                                             style="height: 200px; object-fit: cover;"
                                             onerror="this.src='<?= asset_url('assets/img/barberia-hero.avif') ?>'; this.onerror=null;">
                                        <div class="card-body">
                                            <p class="small text-muted mb-2">Esta es tu imagen actual. Sube nuevas imágenes para crear tu galería.</p>
                                            <a href="<?= base_url('barberia/migrar_imagen') ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-arrow-repeat me-1"></i>Migrar a galería
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.imagen-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.imagen-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.imagen-card.border-primary {
    border-width: 2px;
}
.cropper-container {
    max-height: 400px;
}
.img-container {
    max-height: 400px;
    background: #f8f9fa;
}
.img-container img {
    max-width: 100%;
    display: block;
}
.crop-preview {
    overflow: hidden;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    background: #f8f9fa;
}
</style>

<!-- Modal de recorte -->
<div class="modal fade" id="cropModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-crop me-2"></i>Ajustar Imagen
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="img-container">
                            <img id="crop-image" src="" alt="Imagen a recortar">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <h6 class="mb-3">Vista previa</h6>
                        <div class="crop-preview" style="width: 100%; height: 150px;"></div>
                        
                        <div class="mt-4">
                            <label class="form-label small text-muted">Proporción</label>
                            <div class="btn-group w-100 mb-3" role="group">
                                <input type="radio" class="btn-check" name="aspect" id="aspect-16-9" value="1.777" checked>
                                <label class="btn btn-outline-primary btn-sm" for="aspect-16-9">16:9</label>
                                
                                <input type="radio" class="btn-check" name="aspect" id="aspect-4-3" value="1.333">
                                <label class="btn btn-outline-primary btn-sm" for="aspect-4-3">4:3</label>
                                
                                <input type="radio" class="btn-check" name="aspect" id="aspect-1-1" value="1">
                                <label class="btn btn-outline-primary btn-sm" for="aspect-1-1">1:1</label>
                                
                                <input type="radio" class="btn-check" name="aspect" id="aspect-free" value="NaN">
                                <label class="btn btn-outline-primary btn-sm" for="aspect-free">Libre</label>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <label class="form-label small text-muted">Herramientas</label>
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-rotate-left" title="Rotar izquierda">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-rotate-right" title="Rotar derecha">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-flip-h" title="Voltear horizontal">
                                    <i class="bi bi-symmetry-vertical"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-flip-v" title="Voltear vertical">
                                    <i class="bi bi-symmetry-horizontal"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-reset" title="Restablecer">
                                    <i class="bi bi-arrow-repeat"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <label class="form-label small text-muted">Zoom</label>
                            <input type="range" class="form-range" id="zoom-range" min="0.1" max="3" step="0.1" value="1">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btn-apply-crop">
                    <i class="bi bi-check-lg me-2"></i>Aplicar Recorte
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Cropper.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let cropper = null;
    const cropModalEl = document.getElementById('cropModal');
    const cropModal = new bootstrap.Modal(cropModalEl);
    const inputImagen = document.getElementById('input-imagen');
    const previewCropped = document.getElementById('preview-cropped');
    const previewImagen = document.getElementById('preview-imagen');
    const imagenCroppedInput = document.getElementById('imagen-cropped');
    const btnSubir = document.getElementById('btn-subir');
    const btnChangeCrop = document.getElementById('btn-change-crop');
    const cropImage = document.getElementById('crop-image');
    const formSubir = document.getElementById('form-subir-imagen');

    // Validar formulario antes de enviar
    formSubir.addEventListener('submit', function(e) {
        if (!imagenCroppedInput.value) {
            e.preventDefault();
            alert('Por favor selecciona una imagen y recórtala antes de subir');
            return false;
        }
    });

    // Cuando se selecciona una imagen
    inputImagen.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        // Limpiar imagen anterior
        imagenCroppedInput.value = '';
        previewCropped.style.display = 'none';
        
        // Validar tipo
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            alert('Solo se permiten imágenes JPG, PNG o WEBP');
            this.value = '';
            return;
        }
        
        // Validar tamaño
        if (file.size > 5 * 1024 * 1024) {
            alert('La imagen no debe superar los 5MB');
            this.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(ev) {
            cropImage.src = ev.target.result;
            cropModal.show();
        };
        reader.readAsDataURL(file);
    });

    // Cuando se abre el modal
    cropModalEl.addEventListener('shown.bs.modal', function() {
        // Destruir cropper anterior si existe
        if (cropper) {
            cropper.destroy();
        }
        
        // Inicializar Cropper
        cropper = new Cropper(cropImage, {
            aspectRatio: 16 / 9,
            viewMode: 2,
            dragMode: 'move',
            autoCropArea: 0.9,
            restore: false,
            guides: true,
            center: true,
            highlight: true,
            cropBoxMovable: true,
            cropBoxResizable: true,
            toggleDragModeOnDblclick: false,
            preview: '.crop-preview',
        });
    });

    // Cuando se cierra el modal sin aplicar
    cropModalEl.addEventListener('hidden.bs.modal', function() {
        if (cropper && !imagenCroppedInput.value) {
            inputImagen.value = '';
        }
    });

    // Cambiar proporción
    document.querySelectorAll('input[name="aspect"]').forEach(radio => {
        radio.addEventListener('change', function() {
            if (!cropper) return;
            const value = parseFloat(this.value);
            cropper.setAspectRatio(isNaN(value) ? NaN : value);
        });
    });

    // Rotar izquierda
    document.getElementById('btn-rotate-left').addEventListener('click', function() {
        if (cropper) cropper.rotate(-90);
    });

    // Rotar derecha
    document.getElementById('btn-rotate-right').addEventListener('click', function() {
        if (cropper) cropper.rotate(90);
    });

    // Voltear horizontal
    document.getElementById('btn-flip-h').addEventListener('click', function() {
        if (!cropper) return;
        const data = cropper.getData();
        cropper.scaleX(data.scaleX === -1 ? 1 : -1);
    });

    // Voltear vertical
    document.getElementById('btn-flip-v').addEventListener('click', function() {
        if (!cropper) return;
        const data = cropper.getData();
        cropper.scaleY(data.scaleY === -1 ? 1 : -1);
    });

    // Restablecer
    document.getElementById('btn-reset').addEventListener('click', function() {
        if (cropper) cropper.reset();
    });

    // Zoom
    document.getElementById('zoom-range').addEventListener('input', function() {
        if (cropper) cropper.zoomTo(parseFloat(this.value));
    });

    // Aplicar recorte
    document.getElementById('btn-apply-crop').addEventListener('click', function() {
        if (!cropper) return;
        
        // Obtener la imagen recortada como base64
        const canvas = cropper.getCroppedCanvas({
            maxWidth: 1200,
            maxHeight: 800,
            fillColor: '#fff',
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });
        
        // Convertir a base64
        const croppedData = canvas.toDataURL('image/jpeg', 0.9);
        imagenCroppedInput.value = croppedData;
        
        // Mostrar vista previa
        previewImagen.src = croppedData;
        previewCropped.style.display = 'block';
        
        // Habilitar botón de subir
        btnSubir.disabled = false;
        
        // Cerrar modal
        cropModal.hide();
    });

    // Botón para editar recorte nuevamente
    btnChangeCrop.addEventListener('click', function() {
        cropModal.show();
    });
});
</script>
