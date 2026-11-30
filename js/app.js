document.addEventListener('DOMContentLoaded', function () {
    cargarMaterias();

    var inputBuscador = document.getElementById('searchInput');
    if (inputBuscador) {
        inputBuscador.addEventListener('keyup', filtrarMaterias);
    }
});

var todasLasMaterias = [];

async function cargarMaterias() {
    var grid = document.getElementById('materiasGrid');

    try {
        const respuesta = await fetch('/api/materias.php');
        const json = await respuesta.json();

        if (json.status === 'success') {
            todasLasMaterias = json.data;

            dibujarTarjetas(todasLasMaterias);
        }
    } catch (error) {
        console.log("Error en fetch:", error);
        grid.innerHTML = "<font color='red'><b>Error al conectar con la API de materias.</b></font>";
    }
}

function dibujarTarjetas(arregloMaterias) {
    var grid = document.getElementById('materiasGrid');

    if (arregloMaterias.length === 0) {
        grid.innerHTML = "<p>No se encontraron coincidencias.</p>";
        return;
    }

    var htmlFinal = "";
    for (var i = 0; i < arregloMaterias.length; i++) {
        var mat = arregloMaterias[i];
        var semestre = mat.semestre ? mat.semestre : "N/A";

        htmlFinal += "<div class='tarjeta'>";
        htmlFinal += "<h3>" + mat.nombre_materia + "</h3>";
        htmlFinal += "<p>Semestre: " + semestre + "</p>";
        htmlFinal += "<a href='#' class='btn'>Ver Detalles</a>";
        htmlFinal += "</div>";
    }

    grid.innerHTML = htmlFinal;
}

function filtrarMaterias(evento) {
    var texto = evento.target.value.toLowerCase();

    var materiasFiltradas = [];
    for (var i = 0; i < todasLasMaterias.length; i++) {
        var nombre = todasLasMaterias[i].nombre_materia.toLowerCase();
        if (nombre.includes(texto)) {
            materiasFiltradas.push(todasLasMaterias[i]);
        }
    }

    dibujarTarjetas(materiasFiltradas);
}
