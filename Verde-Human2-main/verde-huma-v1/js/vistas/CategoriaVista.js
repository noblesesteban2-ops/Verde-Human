// js/vistas/CategoriaVista.js
//
// VISTA: solo manipula el DOM y avisa por eventos.
// No guarda datos, no decide qué hacer con ellos.

class CategoriaVista {
  constructor() {
    this.contenedor = document.querySelector('#categorias-lista');
    this.form = document.querySelector('#form-categoria');
  }

  render(categorias) {
    this.contenedor.innerHTML = '';

    if (categorias.length === 0) {
      this.contenedor.innerHTML = '<p class="vacio">Todavía no hay categorías registradas.</p>';
      return;
    }

    categorias.forEach(c => {
      const fila = document.createElement('div');
      fila.className = 'fila-categoria';
      fila.innerHTML = `
        <span>
          ${c.nombre}
          <span class="etiqueta-tipo ${c.tipo}">${c.tipo}</span>
        </span>
        <button class="btn-eliminar" data-id="${c.id}">Eliminar</button>
      `;
      this.contenedor.appendChild(fila);
    });
  }

  onCrear(handler) {
    this.form.addEventListener('submit', (e) => {
      e.preventDefault();
      const nombre = this.form.nombre.value;
      const tipo = this.form.tipo.value;
      handler(nombre, tipo);
      this.form.reset();
    });
  }

  onEliminar(handler) {
    this.contenedor.addEventListener('click', (e) => {
      if (e.target.classList.contains('btn-eliminar')) {
        const id = Number(e.target.dataset.id);
        handler(id);
      }
    });
  }
}
