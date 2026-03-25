<form method="POST" action="./index.php" class="needs-validation">
    <div class="mb-4">
        <label for="n" class="form-label fw-bold">
            <i class="bi bi-hash me-1"></i>Cantidad de números (n)
        </label>
        <input type="number" 
               class="form-control form-control-lg" 
               id="n" 
               name="n" 
               min="1" 
               max="1000" 
               value="<?php echo isset($data['n']) ? $this->escape($data['n']) : ''; ?>" 
               required 
               placeholder="Ej: 10">
        <div class="form-text">Ingresa un número entre 1 y 1000</div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <label for="min" class="form-label fw-bold">
                <i class="bi bi-arrow-down-circle me-1"></i>Mínimo (opcional)
            </label>
            <input type="number" 
                   class="form-control" 
                   id="min" 
                   name="min" 
                   value="<?php echo isset($data['min']) ? $this->escape($data['min']) : ''; ?>"
                   placeholder="Por defecto: 1">
        </div>
        
        <div class="col-md-6 mb-4">
            <label for="max" class="form-label fw-bold">
                <i class="bi bi-arrow-up-circle me-1"></i>Máximo (opcional)
            </label>
            <input type="number" 
                   class="form-control" 
                   id="max" 
                   name="max" 
                   value="<?php echo isset($data['max']) ? $this->escape($data['max']) : ''; ?>"
                   placeholder="Por defecto: 10000">
        </div>
    </div>
    
    <div class="text-center">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="bi bi-lightning-charge-fill me-2"></i>Generar Números
        </button>
    </div>
</form>