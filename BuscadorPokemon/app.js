const btn       = document.getElementById('btn-buscar');
const input     = document.getElementById('input-nombre');
const resultado = document.getElementById('resultado');

btn.addEventListener('click', () => buscarPokemon(input.value.trim().toLowerCase()));

async function buscarPokemon(nombre) {
  if (!nombre) return;

  resultado.innerHTML = '<p>Cargando...</p>';

  try {
    const resp = await fetch(`https://pokeapi.co/api/v2/pokemon/${nombre}`);

    if (!resp.ok) {
      throw new Error('Pokémon no encontrado');
    }

    const data = await resp.json();
    mostrar(data);
  } catch (err) {
    resultado.innerHTML = `<p class="error">❌ ${err.message}</p>`;
  }
}

// Función adaptada para generar el diseño de la imagen
function mostrar(p) {
  const img    = p.sprites.other['official-artwork'].front_default;
  
  // Generamos las "badges" de tipos con colores individuales
  const tiposHtml = p.types.map(t => 
    `<span class="tipo-${t.type.name}">${t.type.name}</span>`
  ).join(' ');

  // Extraemos las estadísticas exactas
  const stats  = p.stats.reduce((acc, s) => ({ ...acc, [s.stat.name]: s.base_stat }), {});

  resultado.innerHTML = `
    <article class="poke-card">
      <div class="img-box">
        <img src="${img}" alt="${p.name}">
      </div>
      <div class="info">
        <h2>${p.name}</h2>
        <div class="types">${tiposHtml}</div>
        <div class="stats-grid">
          <span>HP: <strong>${stats.hp}</strong></span>
          <span>ATK: <strong>${stats.attack}</strong></span>
          <span>DEF: <strong>${stats.defense}</strong></span>
          <span>SPD: <strong>${stats.speed}</strong></span>
          <span>Peso: <strong>${(p.weight / 10).toFixed(1)} kg</strong></span>
          <span>Altura: <strong>${(p.height / 10).toFixed(1)} m</strong></span>
        </div>
      </div>
    </article>`;
}