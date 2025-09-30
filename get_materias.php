<?php
include("conexion.php");

header("Content-Type: application/json");

$id_curso = $_GET['id_curso'] ?? null;

if (!$id_curso) {
    echo json_encode(["ok" => false, "materias" => []]);
    exit;
}

// Obtener materias de ese curso desde cursotieneasignatura + asignatura
$sql = "
SELECT a.ID_Asignatura AS id, a.Nombre AS nombre
FROM curso_tiene_asignaturas cta
JOIN asignatura a ON a.ID_Asignatura = cta.ID_Asignatura
WHERE cta.ID_Curso = ?
ORDER BY a.Nombre ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_curso);
$stmt->execute();
$result = $stmt->get_result();

$materias = [];
while ($row = $result->fetch_assoc()) {
    $materias[] = $row;
}

$stmt->close();
echo json_encode(["ok" => true, "materias" => $materias]);
?>
