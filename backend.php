<?php
session_start();
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    if (isset($data['horario'])) {
        foreach ($data['horario'] as $item) {
            $dia = $conn->real_escape_string($item['dia']);
            $bloque = $conn->real_escape_string($item['bloque']);
            $materia = $conn->real_escape_string($item['materia']);

            // Insertar materia si no existe
            $conn->query("INSERT IGNORE INTO Asignaturas (Nombre) VALUES ('$materia')");
            $res = $conn->query("SELECT ID_Asignatura FROM Asignaturas WHERE Nombre='$materia'");
            $row = $res->fetch_assoc();
            $id_asignatura = $row['ID_Asignatura'];

            // Insertar en horario
            $conn->query("INSERT INTO Horario (Dia, ID_Asignatura) 
                          VALUES ('$dia', '$ID_Asignatura')");
        }
        echo "Horario guardado con éxito";
    }
    exit;
}
