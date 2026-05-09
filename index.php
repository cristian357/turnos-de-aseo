<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Control de Aseo - Cristian</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <div class="logo">
                    <i class="fas fa-broom"></i>
                    <span>Cristian</span>
                </div>
            </div>
            <div class="nav-links">
                <a href="./index.php" class="nav-link active">
                    <i class="fas fa-home"></i>
                    Inicio
                </a>
                <a href="./pruebas.php" class="nav-link">
                    <i class="fas fa-search"></i>
                    Buscar Horarios
                </a>
            </div>
            <div class="nav-user">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <?php
        include("conexion.php");

        $numeroSemana = date("W");
        $semana = ($numeroSemana % 2 == 0) ? 2 : 1;

        $dias = [
            "Monday" => "Lunes", "Tuesday" => "Martes", "Wednesday" => "Miércoles",
            "Thursday" => "Jueves", "Friday" => "Viernes", "Saturday" => "Sábado", "Sunday" => "Domingo"
        ];
        $diaActual = $dias[date("l")];
        $esFinDeSemana = ($diaActual == "Sábado" || $diaActual == "Domingo");

        $resultados = [];
        if (!$esFinDeSemana) {
            $sql = "SELECT u.nombre, h.dia, h.semana
                    FROM hora_de_aseo h
                    INNER JOIN usuario u ON h.id_usuario = u.id
                    WHERE h.semana = $semana AND h.dia = '$diaActual'
                    ORDER BY h.dia";
            
            $result = mysqli_query($db, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                $resultados[] = $row;
            }
        }
        ?>
        <!--
        Ante Dios y el mundo, el más fuerte tiene el derecho de hacer prevalecer su voluntad ¡Al que no tiene la fuerza, el derecho en sí no le sirve de nada! Toda la naturaleza es una formidable pugna entre la fuerza y la debilidad, una eterna victoria del fuerte sobre el débil 
        -->
        <div class="dashboard-header">
            <div class="greeting">
                <h1>¡Buen día! 👋</h1>
                <p class="date"><?php echo date('l, d F Y'); ?></p>
            </div>
            <div class="week-indicator">
                <div class="week-badge">
                    <span class="week-label">Semana</span>
                    <span class="week-number"><?php echo $semana; ?></span>
                </div>
            </div>
        </div>

        <div class="card glass-card main-card">
            <?php if ($esFinDeSemana): ?>
                <!-- === MENSAJE FIN DE SEMANA MEJORADO === -->
                <div class="weekend-card">
                    <div class="weekend-content">
                        <div class="weekend-icon">
                            <i class="fas fa-sun"></i>
                        </div>
                        <div class="weekend-text">
                            <h2>¡Fin de Semana!</h2>
                            <p>Los fines de semana no hay turnos de aseo programados.</p>
                        </div>
                        <div class="relax-illustration">
                            <i class="fas fa-umbrella-beach"></i>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- === DÍA NORMAL === -->
                <div class="card-header">
                    <div>
                        <h2 class="day-title">Hoy es <span class="accent"><?php echo $diaActual; ?></span></h2>
                        <p class="card-subtitle">Personal encargado del aseo</p>
                    </div>
                    <div class="status-dot active"></div>
                </div>

                <div class="table-container">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th width="140">Semana</th>
                                <th>Personal Encargado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($resultados) > 0): ?>
                                <?php foreach ($resultados as $fila): ?>
                                    <tr>
                                        <td>
                                            <span class="week-tag">Semana <?php echo $fila['semana']; ?></span>
                                        </td>
                                        <td class="person-cell">
                                            <div class="person-info">
                                                <div class="avatar-small">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <span class="person-name"><?php echo htmlspecialchars($fila['nombre']); ?></span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="2" class="empty-row">
                                        <div class="empty-state">
                                            <i class="fas fa-info-circle"></i>
                                            <p>No hay turnos asignados para hoy.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Stats -->
        <div class="stats-grid">
            <div class="stat-card glass-card">
                <div class="stat-icon blue">
                    <i class="fas fa-calendar-week"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Semana Actual</p>
                    <p class="stat-value"><?php echo $semana; ?></p>
                </div>
            </div>
            <div class="stat-card glass-card">
                <div class="stat-icon cyan">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Día</p>
                    <p class="stat-value"><?php echo $diaActual; ?></p>
                </div>
            </div>
        </div>
    </main>
</body>
</html>