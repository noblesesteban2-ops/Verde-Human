// js/controladores/CategoriaControlador.js
//
// CONTROLADOR: es el único que conoce tanto al Modelo como a la Vista.
// Reacciona a los eventos de la Vista y decide qué operación pedirle al Modelo.

class CategoriaControlador {
  constructor(modelo, vista) {
    this.modelo = modelo;
    this.vista = vista;

    // Las categorías se conservan solo durante la sesión actual.
    this.vista.render(this.modelo.listarTodas());

    // Cuando el usuario envía el formulario...
    this.vista.onCrear((nombre, tipo) => {
      if (!nombre.trim()) return; // validación mínima
      this.modelo.crear(nombre, tipo);
      this.vista.render(this.modelo.listarTodas());
    });

    // Cuando el usuario da clic en "Eliminar"...
    this.vista.onEliminar((id) => {
      this.modelo.eliminar(id);
      this.vista.render(this.modelo.listarTodas());
    });
  }
}
