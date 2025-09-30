<?php
include("conexion.php");

// Obtener todos los horarios con sus materias
$sql = "SELECT hor.ID_Hora, hor.ID_Dia, a.Nombre AS Materia
        FROM horario hor
        JOIN asignatura a ON hor.ID_Asignatura = a.ID_Asignatura
        ORDER BY hor.ID_Hora ASC, hor.ID_Dia ASC";

$result = $conn->query($sql);

// Crear matriz: $tablaHorario[ID_Hora][ID_Dia] = Materia
$tablaHorario = [];
while ($row = $result->fetch_assoc()) {
    $idHora = (int)$row['ID_Hora'];
    $idDia  = (int)$row['ID_Dia'];
    $tablaHorario[$idHora][$idDia] = $row['Materia'];
}

// Obtener todas las horas
$resHoras = $conn->query("SELECT ID_Hora, Nombre, Duracion FROM horas ORDER BY ID_Hora ASC");

// Array de nombres de días (ID_Dia => Nombre)
$dias = [
    2 => "Lunes",
    3 => "Martes",
    4 => "Miércoles",
    5 => "Jueves",
    6 => "Viernes"
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Horario Semanal</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 5px; text-align: center; }
        th { background-color: #eee; }
    </style>
</head>
<body>
<h1>HORARIO SEMANAL</h1>
<table>
    <thead>
        <tr>
            <th>Hora</th>
            <?php foreach ($dias as $diaNombre) {
                echo "<th>$diaNombre</th>";
            } ?>
        </tr>
    </thead>
    <tbody>
        <?php
        while ($hora = $resHoras->fetch_assoc()) {
            $idHora = (int)$hora['ID_Hora'];
            $horaNombre = $hora['Nombre'];
            echo "<tr>";
            echo "<td>$horaNombre</td>";

            // Mostrar materias por día, si existe
            for ($dia = 2; $dia <= 6; $dia++) {
                $materia = $tablaHorario[$idHora][$dia] ?? "";
                echo "<td>$materia</td>";
            }

            echo "</tr>";
        }
        ?>
    </tbody>
</table>
</body>
</html>
