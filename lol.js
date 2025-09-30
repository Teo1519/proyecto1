document.addEventListener("DOMContentLoaded", () => {
  const agregarBtn     = document.getElementById("agregarBtn");
  const diaSelect      = document.getElementById("dia");
  const bloqueSelect   = document.getElementById("bloque");
  const materiaSelect  = document.getElementById("materia");
  const tabla          = document.getElementById("horario");
  const guardarBtn     = document.getElementById("guardarBtn");
  const grupoSelect    = document.getElementById("grupo");

  // =========================
  //  Materias por curso
  // =========================
  async function cargarMaterias(idCurso) {
    if (!idCurso) {
      materiaSelect.innerHTML = `<option value="">Seleccione un grupo primero</option>`;
      return;
    }
    materiaSelect.innerHTML = `<option value="">Cargando...</option>`;
    try {
      const res = await fetch(`get_materias.php?id_curso=${encodeURIComponent(idCurso)}`, { cache: "no-store" });
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const data = await res.json();
      if (data.ok && Array.isArray(data.materias) && data.materias.length) {
        materiaSelect.innerHTML = data.materias
          .map(m => `<option value="${m.id}">${m.nombre}</option>`)
          .join("");
      } else {
        materiaSelect.innerHTML = `<option value="">Sin materias para este curso</option>`;
      }
    } catch (e) {
      console.error("Error cargando materias:", e);
      materiaSelect.innerHTML = `<option value="">Error cargando materias</option>`;
    }
  }

  // Cambiar grupo => recargar materias
  grupoSelect.addEventListener("change", (e) => {
    const idCurso = e.target.value;
    cargarMaterias(idCurso);
  });

  // Cargar materias del grupo seleccionado al entrar
  if (grupoSelect && grupoSelect.value) {
    cargarMaterias(grupoSelect.value);
  }

  // =========================
  //  Agregar materia a la celda
  // =========================
  agregarBtn.addEventListener("click", () => {
    const dia = parseInt(diaSelect.value, 10);
    const bloque = parseInt(bloqueSelect.value, 10); // ID_Hora
    const materia = materiaSelect.value;
    const materiaTxt = materiaSelect.options[materiaSelect.selectedIndex]?.text || "";

    if (!materia) {
      alert("Elegí una materia.");
      return;
    }

    const celda = document.querySelector(`#horario td[data-dia='${dia}'][data-hora='${bloque}']`);
    if (celda) {
      celda.textContent = materiaTxt;
      celda.dataset.id = materia; // ID_Asignatura
    } else {
      alert("Celda no encontrada para ese bloque y día.");
    }
  });

  // =========================
  //  Quitar materia con doble click
  // =========================
  tabla.addEventListener("dblclick", (e) => {
    const celda = e.target;
    if (celda.tagName === "TD" && celda.hasAttribute("data-dia") && celda.hasAttribute("data-hora")) {
      if (celda.dataset.id) {
        celda.textContent = "";
        delete celda.dataset.id;
      }
    }
  });

  // =========================
  //  Guardar horario completo
  // =========================
  guardarBtn.addEventListener("click", () => {
    const celdas = tabla.querySelectorAll("td[data-dia][data-hora][data-id]");
    let horario = [];

    celdas.forEach(celda => {
      horario.push({
        dia: parseInt(celda.dataset.dia),
        bloque: parseInt(celda.dataset.hora),
        materia: parseInt(celda.dataset.id)
      });
    });

    if (!horario.length) {
      alert("No hay materias para guardar.");
      return;
    }

    fetch("guardar.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `accion=guardarHorario&horario=${encodeURIComponent(JSON.stringify(horario))}`
    })
    .then(res => res.text())
    .then(msg => alert(msg))
    .catch(err => console.error("Error al guardar:", err));
  });
});
