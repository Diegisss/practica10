document.addEventListener('DOMContentLoaded', function () {
    const selectCurso = document.getElementById('select_id_curso');
    const infoOrden = document.getElementById('info_numorden');

    if (selectCurso && infoOrden) {
        selectCurso.addEventListener('change', function () {
            const opcion = this.options[this.selectedIndex];
            const curso = this.value;
            const ordenes = opcion.dataset.ordenes;

            if (!curso) {
                infoOrden.textContent = 'Selecciona un curso para ver sus números de orden ocupados.';
            } else if (ordenes) {
                infoOrden.textContent = 'Números de orden ya usados en ' + curso + ': ' + ordenes;
            } else {
                infoOrden.textContent = 'El curso ' + curso + ' aún no tiene lecciones (puedes empezar en 1).';
            }
        });
    }
});