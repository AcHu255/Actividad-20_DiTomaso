const API_URL = './api/viviendas.php';

let state = {
  pagina: 1,
  porPagina: 5
};

const form = document.getElementById('filtros');
const tbody = document.getElementById('tablaResultados');
const btnPrev = document.getElementById('btnPrev');
const btnNext = document.getElementById('btnNext');
const pageInfo = document.getElementById('btnPageInfo');
const infoPag = document.getElementById('infoPaginacion');
const btnReset = document.getElementById('btnReset');

function buildQuery() {
  const fd = new FormData(form);
  const params = new URLSearchParams();
  params.set('pagina', state.pagina);
  params.set('porPagina', state.porPagina);

  for (const [k, v] of fd.entries()) {
    if (v !== '' && v !== null) params.set(k, v);
  }
  // Checkboxes: add if checked
  ['piscina', 'jardin', 'garage'].forEach(name => {
    const el = form.querySelector(`[name="${name}"]`);
    if (el && el.checked) params.set(name, '1');
  });

  return params.toString();
}

async function fetchData() {
  tbody.innerHTML = `<tr><td colspan="8" class="text-center py-4">Cargando resultados...</td></tr>`;
  try {
    const res = await fetch(`${API_URL}?${buildQuery()}`);
    const data = await res.json();

    renderTable(data.items);
    renderPagination(data);
  } catch (e) {
    tbody.innerHTML = `<tr><td colspan="8" class="text-center text-danger py-4">Error cargando datos.</td></tr>`;
  }
}

function renderTable(items) {
  if (!items || items.length === 0) {
    tbody.innerHTML = `<tr><td colspan="8" class="text-center py-4">Sin resultados para los filtros seleccionados.</td></tr>`;
    return;
  }
  tbody.innerHTML = items.map(it => `
    <tr>
      <td>${escapeHtml(it.id)}</td>
      <td>${escapeHtml(it.tipo)}</td>
      <td>${escapeHtml(it.zona)}</td>
      <td>${escapeHtml(it.direccion)}</td>
      <td>${escapeHtml(it.dormitorios)}</td>
      <td>$${Number(it.precio).toLocaleString('es-AR', { minimumFractionDigits: 2 })}</td>
      <td>${escapeHtml(it.tamano)} m²</td>
      <td>${escapeHtml(it.extras || '')}</td>
    </tr>
  `).join('');
}

function renderPagination(meta) {
  const { pagina, totalPaginas, total, porPagina } = meta;
  btnPrev.disabled = pagina <= 1;
  btnNext.disabled = pagina >= totalPaginas;
  pageInfo.textContent = `Página ${pagina} de ${totalPaginas}`;
  infoPag.textContent = `Mostrando ${porPagina} por página — Total: ${total}`;
}

function escapeHtml(str) {
  return String(str)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

// Eventos
form.addEventListener('submit', (e) => {
  e.preventDefault();
  state.pagina = 1;
  fetchData();
});

btnPrev.addEventListener('click', () => {
  state.pagina = Math.max(1, state.pagina - 1);
  fetchData();
});

btnNext.addEventListener('click', () => {
  state.pagina = state.pagina + 1;
  fetchData();
});

btnReset.addEventListener('click', () => {
  setTimeout(() => {
    state.pagina = 1;
    fetchData();
  }, 0);
});

// Inicial
document.addEventListener('DOMContentLoaded', fetchData);
