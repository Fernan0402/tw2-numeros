<!-- Tabla de números generados -->
<div class="table-responsive mb-4">
    <table class="table table-hover table-striped">
        <thead class="table-dark">
            <tr>
                <th><i class="bi bi-sort-numeric-down me-1"></i>Índice</th>
                <th><i class="bi bi-dice-5-fill me-1"></i>Número aleatorio</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $index = 1;
            foreach ($numbers as $num):
            ?>
            <tr>
                <td class="fw-bold">#<?php echo $index; ?></td>
                <td><span class="badge bg-primary"><?php echo $this->escape((string)$num); ?></span></td>
            </tr>
            <?php
                $index++;
            endforeach;
            ?>
        </tbody>
    </table>
</div>

<!-- Tarjetas de estadísticas -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <i class="bi bi-calculator-fill"></i>
            <h3><?php echo $this->escape(number_format($stats['sum'], 0)); ?></h3>
            <p>Suma Total</p>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stats-card">
            <i class="bi bi-graph-up"></i>
            <h3><?php echo $this->escape(number_format($stats['average'], 2)); ?></h3>
            <p>Promedio</p>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stats-card">
            <i class="bi bi-arrow-down-short"></i>
            <h3><?php echo $this->escape((string)$stats['min']); ?></h3>
            <p>Valor Mínimo</p>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stats-card">
            <i class="bi bi-arrow-up-short"></i>
            <h3><?php echo $this->escape((string)$stats['max']); ?></h3>
            <p>Valor Máximo</p>
        </div>
    </div>
</div>

<!-- Información adicional -->
<div class="alert alert-info">
    <i class="bi bi-info-circle-fill me-2"></i>
    <strong>Resumen:</strong> Se generaron <?php echo count($numbers); ?> números aleatorios
    <?php if(isset($previousInput['min']) || isset($previousInput['max'])): ?>
        en el rango de 
        <?php echo isset($previousInput['min']) ? $previousInput['min'] : '1'; ?> 
        a 
        <?php echo isset($previousInput['max']) ? $previousInput['max'] : '10000'; ?>
    <?php endif; ?>
</div>