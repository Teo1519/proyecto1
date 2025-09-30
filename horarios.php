<?php
include("conexion.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Horario Semanal</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>HORARIO SEMANAL</h1>

  <table id="horario">
    <thead>
      <tr>
        <th></th>
        <th>Hora</th>
        <th>Lunes</th>
        <th>Martes</th>
        <th>Miércoles</th>
        <th>Jueves</th>
        <th>Viernes</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql = "SELECT ID_Hora, Nombre, Duracion FROM horas ORDER BY ID_Hora ASC";
      $result = $conn->query($sql);

      if ($result && $result->num_rows > 0) {
          $inicio = strtotime("07:00");

          while ($row = $result->fetch_assoc()) {
              $id = (int)$row['ID_Hora'];
              $nombre = $row['Nombre'];
              $duracion = (int)$row['Duracion'];

              $hora_inicio = date('H:i', $inicio);
              $hora_fin = date('H:i', strtotime("+$duracion minutes", $inicio));

              if (strtolower($nombre) == 'recreo') {
                  echo "<tr>
                          <td colspan='2' class='num'>{$nombre}</td>
                          <td colspan='5' class='hora'>{$hora_inicio} - {$hora_fin}</td>
                        </tr>";
              } else {
                  echo "<tr>
                          <td rowspan='2' class='num'>{$nombre}</td>
                          <td class='hora'>{$hora_inicio}</td>
                          <td rowspan='2' data-dia='1' data-hora='{$id}'></td> <!-- Lunes -->
                          <td rowspan='2' data-dia='2' data-hora='{$id}'></td> <!-- Martes -->
                          <td rowspan='2' data-dia='3' data-hora='{$id}'></td> <!-- Miércoles -->
                          <td rowspan='2' data-dia='4' data-hora='{$id}'></td> <!-- Jueves -->
                          <td rowspan='2' data-dia='5' data-hora='{$id}'></td> <!-- Viernes -->
                        </tr>
                        <tr>
                          <td class='hora'>{$hora_fin}</td>
                        </tr>";
              }

              $inicio = strtotime("+$duracion minutes", $inicio);
          }
      } else {
          echo "<tr><td colspan='7'>No hay horas cargadas en la BD</td></tr>";
      }
      ?>
    </tbody>
  </table>

  <button id="guardarBtn">Guardar Horario</button>

  <div class="formularios">
    <!-- Formulario Materias -->
    <div class="formulario">
      <h2>Agregar Materia al Horario</h2>
      <label for="dia">Día:</label>
      <select id="dia">
        <option value="1">Lunes</option>
        <option value="2">Martes</option>
        <option value="3">Miércoles</option>
        <option value="4">Jueves</option>
        <option value="5">Viernes</option>
      </select>

      <label for="bloque">Bloque:</label>
      <select id="bloque">
        <?php
        $resHoras = $conn->query("SELECT ID_Hora, Nombre FROM horas ORDER BY ID_Hora ASC");
        while ($h = $resHoras->fetch_assoc()) {
            echo "<option value='{$h['ID_Hora']}'>{$h['Nombre']}</option>";
        }
        ?>
      </select>

      <label for="materia">Materia:</label>
      <select id="materia">
        <option value="">Seleccione un grupo primero</option>
      </select>

      <button id="agregarBtn">Agregar Materia</button>
    </div>

    <!-- Formulario Grupos -->
    <div class="formulario">
      <h2>Seleccionar Grupo</h2>
      <label for="grupo">Grupo:</label>
      <select id="grupo">
        <?php
        $resGrupos = $conn->query("SELECT ID_Grupo, ID_Curso, Nombre FROM grupo ORDER BY Nombre ASC");
        while ($row = $resGrupos->fetch_assoc()) {
            echo "<option value='{$row['ID_Curso']}' data-idgrupo='{$row['ID_Grupo']}'>{$row['Nombre']}</option>";
        }
        ?>
      </select>
      <ul id="listaCursos"></ul>
    </div>
  </div>
</div>

<script src="lol.js"></script>
</body>
</html>
