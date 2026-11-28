// js/modelos/CategoriaModelo.js
//
// MODELO: solo guarda y consulta datos.
// No conoce el DOM, no sabe cómo se ve nada, no maneja eventos.

class CategoriaModelo {
  constructor() {
    this.categorias = [];
  }

  listarTodas() {
    return this.categorias;
  }

  crear(nombre, tipo) {
    const nueva = {
      id: Date.now(),
      nombre: nombre.trim(),
      tipo: tipo
    };
    this.categorias.push(nueva);
    return nueva;
  }

  eliminar(id) {
    this.categorias = this.categorias.filter(c => c.id !== id);
  }
}
