<?php
include("conexion.php");

// 1. Captura de variables
$semana = $_GET['semana'] ?? '';
$dia = $_GET['dia'] ?? '';
$nombre = $_GET['nombre'] ?? '';

// 2. Construcción de la consulta con filtro mejorado
$sql = "SELECT u.nombre, h.dia, h.semana
        FROM hora_de_aseo h
        INNER JOIN usuario u ON h.id_usuario = u.id
        WHERE 1=1";

if ($semana != '') {
    $sql .= " AND h.semana = " . intval($semana);
}

if ($dia != '') {
    $sql .= " AND h.dia = '" . mysqli_real_escape_string($db, $dia) . "'";
}

if ($nombre != '') {
    $nombreLimpio = mysqli_real_escape_string($db, $nombre);
    // Filtro inteligente: busca coincidencia parcial O sonidos similares
    $sql .= " AND (u.nombre LIKE '%$nombreLimpio%' 
    OR SOUNDEX(u.nombre) = SOUNDEX('$nombreLimpio'))";
}

$sql .= " ORDER BY h.dia, h.semana";
$result = mysqli_query($db, $sql);

// 3. Consulta para las sugerencias del buscador (Autocompletado)
$res_sugerencias = mysqli_query($db, "SELECT DISTINCT nombre FROM usuario ORDER BY nombre ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de Horarios - Cristian</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <div class="logo">
                    <i class="fas fa-broom"></i>
                    <span>Cristian</span>
                </div>
            </div>
            <div class="nav-links">
                <a href="./index.php" class="nav-link">
                    <i class="fas fa-home"></i>
                    Inicio
                </a>
                <a href="./pruebas.php" class="nav-link active">
                    <i class="fas fa-search"></i>
                    Buscar
                </a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="search-header">
            <h1>Buscador de Horarios</h1>
            <p>Encuentra turnos de aseo por semana, día o persona</p>
        </div>

        <div class="card glass-card search-card">
            <form method="GET" class="search-form">
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-calendar-alt"></i> Semana</label>
                        <input type="number" name="semana" class="input-modern" 
                            placeholder="Ej: 1" value="<?= htmlspecialchars($semana) ?>">
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-calendar-day"></i> Día</label>
                        <select name="dia" class="input-modern">
                            <option value="">Todos los días</option>
                            <?php 
                            $opciones_dias = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes"];
                            foreach($opciones_dias as $d): ?>
                                <option value="<?= $d ?>" <?= $dia == $d ? 'selected' : '' ?>><?= $d ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
<!-- dios ha muerto y nosotros lo hemos mandado -->
                    <div class="form-group full-width">
                        <label><i class="fas fa-user"></i> Nombre</label>
                        <!-- Se añade el atributo list para las sugerencias me sonprende que funciones  -->
                        <input type="text" name="nombre" class="input-modern" 
                            placeholder="Escribe un nombre (ej: Cristian)..." 
                            value="<?= htmlspecialchars($nombre) ?>" 
                            list="lista-nombres" autocomplete="off">
                        
                        <datalist id="lista-nombres">
                            <?php while($sug = mysqli_fetch_assoc($res_sugerencias)): ?>
                                <option value="<?= htmlspecialchars($sug['nombre']) ?>">
                            <?php endwhile; ?>
                        </datalist>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                    <a href="pruebas.php" class="btn-secondary">Limpiar Filtros</a>
                </div>
            </form>
        </div>

        <div class="results-container">
            <?php
            $ultimoDia = "";
            if (mysqli_num_rows($result) > 0):
                while ($row = mysqli_fetch_assoc($result)):
                    if ($ultimoDia != $row['dia']):
                        if ($ultimoDia != "") echo "</tbody></table></div></div>";
                        $ultimoDia = $row['dia'];
            ?>
                        <div class="day-section">
                            <h3 class="day-header">
                                <i class="fas fa-calendar-day"></i>
                                <?= htmlspecialchars($ultimoDia) ?>
                            </h3>
                            <div class="table-wrapper">
                                <table class="modern-table">
                                    <thead>
                                        <tr>
                                            <th>Semana</th>
                                            <th>Personal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
            <?php endif; ?>
                        <tr>
                            <td><span class="week-tag">Semana <?= $row['semana'] ?></span></td>
                            <td class="person-cell">
                                <div class="person-info">
                                    <div class="avatar-small">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <span><?= htmlspecialchars($row['nombre']) ?></span>
                                </div>
                            </td>
                        </tr>
            <?php 
                endwhile;
                echo "</tbody></table></div></div>";
            else:
            ?>
                <div class="empty-state big">
                    <i class="fas fa-search fa-3x"></i>
                    <h3>No se encontraron resultados</h3>
                    <p>Intenta escribiendo el nombre de otra forma o ajustando los filtros.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
            <!-- video es plicasion https://youtu.be/dQw4w9WgXcQ?si=-r6NYC5VwMmT8YCU-->
</body>
</html>