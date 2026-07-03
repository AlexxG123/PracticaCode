// Fuente de verdad — todo se deriva de aquí
const materias = [];

// Referencias al DOM
const form = document.getElementById('form-materia');
const tbody = document.querySelector('tbody');
const resultado = document.getElementById('resultado');

// 1. Agregar materia al array
form.addEventListener('submit', (e) => {
  e.preventDefault();
  const data = new FormData(form);
  materias.push({
    nombre: data.get('nombre'),
    nota:   parseFloat(data.get('nota')),
    peso:   parseFloat(data.get('peso'))
  });
  form.reset();
  renderizar();
});

// 2. Renderizar tabla a partir del array
function renderizar() {
  tbody.innerHTML = materias.map((m, i) => `
    <tr>
      <td>${m.nombre}</td>
      <td>${m.nota.toFixed(1)}</td>
      <td>${m.peso}%</td>
      <td><button onclick="eliminar(${i})">✕</button></td>
    </tr>`).join('');
  actualizarPromedio();
}

// 3. Calcular promedio ponderado
function actualizarPromedio() {
  if (materias.length === 0) return;
  const sumaPeso = materias.reduce((a, m) => a + m.peso, 0);
  const ponderada = materias.reduce((a, m) => a + m.nota * m.peso, 0);
  const prom = ponderada / sumaPeso;
  resultado.textContent = prom.toFixed(2);
}

// 4. Eliminar materia (función global porque se llama desde el HTML)
window.eliminar = (i) => {
  materias.splice(i, 1);
  renderizar();
};