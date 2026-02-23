// Coordenadas da FCUL
const fculCoords = [38.756639, -9.156338];

let map = L.map('mapa').setView(fculCoords, 15);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 19,
  attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

let origemMarker = null, destinoMarker = null;
let origemCoords = null, destinoCoords = null;
let modoSelecao = 'origem';
let origemCircle = null;
let destinoCircle = null;

// Nunca esconder as barras!
function criarMarker(lat, lon, tipo) {
  let iconUrl = tipo === 'origem'
    ? 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png'
    : 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png';
  return L.marker([lat, lon], {
    icon: new L.Icon({
      iconUrl: iconUrl,
      shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
      iconSize: [25, 41],
      iconAnchor: [12, 41],
      popupAnchor: [1, -34],
      shadowSize: [41, 41]
    })
  });
}

// Só permite pesquisar se autenticado
function pesquisarCidade(tipo) {
  if (!window.tipoUtilizador || (window.tipoUtilizador !== 'condutor' && window.tipoUtilizador !== 'passageiro')) {
    alert("Tem de estar autenticado para pesquisar.");
    return;
  }
  let inputId = tipo === 'origem' ? 'origemInput' : 'destinoInput';
  let nomeCidade = document.getElementById(inputId).value;
  if (!nomeCidade) return;
  fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(nomeCidade)}`)
    .then(r => r.json())
    .then(data => {
      if (data.length > 0) {
        let lat = parseFloat(data[0].lat);
        let lon = parseFloat(data[0].lon);
        setMarker(lat, lon, tipo, nomeCidade);
        map.flyTo([lat, lon], 13);
      } else {
        alert("Cidade não encontrada.");
      }
    });
}

// Atualiza ou desenha o círculo do raio
function desenharRaio(tipo) {
  // Só desenha o círculo se for passageiro
  if (window.tipoUtilizador !== 'passageiro') {
    if (origemCircle) { map.removeLayer(origemCircle); origemCircle = null; }
    if (destinoCircle) { map.removeLayer(destinoCircle); destinoCircle = null; }
    return;
  }
  const raioOrigem = parseFloat(document.getElementById('raioOrigem')?.value || 10) * 1000; // metros
  const raioDestino = parseFloat(document.getElementById('raioDestino')?.value || 10) * 1000; // metros

  if (tipo === 'origem' && origemCoords) {
    if (origemCircle) map.removeLayer(origemCircle);
    origemCircle = L.circle(origemCoords, {
      color: 'blue',
      fillColor: '#3af',
      fillOpacity: 0.15,
      radius: raioOrigem
    }).addTo(map);
  }
  if (tipo === 'destino' && destinoCoords) {
    if (destinoCircle) map.removeLayer(destinoCircle);
    destinoCircle = L.circle(destinoCoords, {
      color: 'red',
      fillColor: '#f66',
      fillOpacity: 0.15,
      radius: raioDestino
    }).addTo(map);
  }
}

// Só permite selecionar origem/destino se autenticado
map.on('click', function(e) {
  if (!window.tipoUtilizador || (window.tipoUtilizador !== 'condutor' && window.tipoUtilizador !== 'passageiro')) {
    alert("Tem de estar autenticado para selecionar origem/destino.");
    return;
  }
  let tipo = modoSelecao;
  
  setMarker(e.latlng.lat, e.latlng.lng, tipo, "");
  modoSelecao = (modoSelecao === 'origem') ? 'destino' : 'origem';
});

document.getElementById('origemInput').addEventListener('keydown', function(e) {
  if (e.key === 'Enter') { e.preventDefault(); pesquisarCidade('origem'); }
});
document.getElementById('destinoInput').addEventListener('keydown', function(e) {
  if (e.key === 'Enter') { e.preventDefault(); pesquisarCidade('destino'); }
});

// Atualiza círculos sempre que muda origem/destino
function setMarker(lat, lon, tipo, nome) {
  if (tipo === 'origem') {
    if (origemMarker) map.removeLayer(origemMarker);
    origemMarker = criarMarker(lat, lon, 'origem').addTo(map).bindPopup(`<b>Origem:</b> ${nome || ''}<br>Lat: ${lat}<br>Lon: ${lon}`).openPopup();
    origemCoords = [lat, lon];
    desenharRaio('origem');
  } else {
    if (destinoMarker) map.removeLayer(destinoMarker);
    destinoMarker = criarMarker(lat, lon, 'destino').addTo(map).bindPopup(`<b>Destino:</b> ${nome || ''}<br>Lat: ${lat}<br>Lon: ${lon}`).openPopup();
    destinoCoords = [lat, lon];
    desenharRaio('destino');
  }
  atualizarBotao();
}

document.getElementById('raioOrigem').addEventListener('input', () => desenharRaio('origem'));
document.getElementById('raioDestino').addEventListener('input', () => desenharRaio('destino'));

function atualizarBotao() {
  const btn = document.getElementById('submeterViagemBtn');
  if (origemCoords && destinoCoords) {
    btn.disabled = false;
    if (window.tipoUtilizador === 'condutor') {
      btn.textContent = "Criar Viagem";
    } else if (window.tipoUtilizador === 'passageiro') {
      btn.textContent = "Pesquisar Viagens";
    }
    document.getElementById('infoMsg').textContent = '';
  } else {
    btn.disabled = true;
    btn.textContent = "Submeter Viagem";
    document.getElementById('infoMsg').textContent = 'Selecione origem e destino.';
  }
}
atualizarBotao();

function abrirModalCriarViagem() {
  document.getElementById('modalCriarViagem').style.display = 'flex';
}
function fecharModalCriarViagem() {
  document.getElementById('modalCriarViagem').style.display = 'none';
}

// Quando clica no botão "Criar Viagem"
function submeterViagem() {
  if (window.tipoUtilizador === 'condutor') {
    abrirModalCriarViagem();
  } else if (window.tipoUtilizador === 'passageiro') {
    pesquisarViagens();
  }
}

// Submissão do formulário do modal
document.getElementById('formCriarViagem').addEventListener('submit', function(e) {
  e.preventDefault();
  const origem = document.getElementById('origemInput').value;
  const destino = document.getElementById('destinoInput').value;
  const nomeOrigem = document.getElementById('nomeOrigemInput').value;
  const nomeDestino = document.getElementById('nomeDestinoInput').value;
  const preco = parseFloat(document.getElementById('precoInput').value);
  const data = document.getElementById('dataInput').value;
  const hora = document.getElementById('horaInput').value;
  const lugares = parseInt(document.getElementById('lugaresInput').value);

  console.log(
    "latitude_o:", origemCoords[0],
    "longitude_o:", origemCoords[1],
    "latitude_d:", destinoCoords[0],
    "longitude_d:", destinoCoords[1]
  );

  fetch('php/criar_viagem.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
      origem: nomeOrigem,
      destino: nomeDestino,
      preco: preco,
      data: data,
      hora: hora,
      lugares: lugares,
      latitude_o: origemCoords[0],
      longitude_o: origemCoords[1],
      latitude_d: destinoCoords[0],
      longitude_d: destinoCoords[1]
    })
  })
  .then(r => r.json())
  .then(resp => {
    if (resp.sucesso) {
      window.location.href = "projeto.php";
    } else {
      alert("Erro ao criar viagem.");
    }
  });
});


// Adiciona inputs para o raio no HTML (exemplo):
// <input type="number" id="raioOrigem" value="10" min="1" max="100" step="1"> km da origem
// <input type="number" id="raioDestino" value="10" min="1" max="100" step="1"> km do destino

function pesquisarViagens() {
  if (!origemCoords || !destinoCoords) {
    alert("Defina origem e destino.");
    return;
  }
  const raioOrigem = parseFloat(document.getElementById('raioOrigem')?.value || 10);
  const raioDestino = parseFloat(document.getElementById('raioDestino')?.value || 10);

  fetch('php/pesquisar_viagens.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
      origem: origemCoords,
      destino: destinoCoords,
      raioOrigem: raioOrigem,
      raioDestino: raioDestino
    })
  })
  .then(r => r.json())
  .then(viagens => {
    mostrarViagens(viagens);
  });
}

// Exemplo de reservar viagem (chama esta função ao clicar em "Reservar" numa viagem)
function reservarViagem(idViagem) {
  fetch('php/reservar_viagem.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
      id_viagem: idViagem,
      lugares: 1 // ou permite escolher o número de lugares se quiseres
    })
  })
  .then(r => r.json())
  .then(resp => {
    if (resp.success) {
      window.location.href = "projeto.php";
    } else {
      alert(resp.message || "Erro ao reservar viagem.");
    }
  });
}

function abrirModalViagens() {
  document.getElementById('modalViagens').style.display = 'flex';
}
function fecharModalViagens() {
  document.getElementById('modalViagens').style.display = 'none';
}

function mostrarViagens(viagens) {
  const lista = document.getElementById('listaViagens');
  if (!viagens || viagens.length === 0) {
    lista.innerHTML = "<p>Nenhuma viagem encontrada dentro dos raios selecionados.</p>";
  } else {
    lista.innerHTML = viagens.map(v => `
      <div style="border:1px solid #ccc; border-radius:8px; padding:12px; margin-bottom:12px;">
        <b>${v.origem} → ${v.destino}</b><br>
        Data: ${v.data} ${v.hora}<br>
        Preço: ${v.preco}€<br>
        Lugares disponíveis: ${v.lugares_disponiveis}<br>
        <button onclick="reservarViagem(${v.id_viagem})" style="margin-top:8px; background:#388e3c; color:#fff; border:none; padding:6px 16px; border-radius:5px;">Reservar</button>
      </div>
    `).join('');
  }
  abrirModalViagens();
}

// Oculta os campos de raio para condutores
document.addEventListener('DOMContentLoaded', function() {
  if (window.tipoUtilizador === 'condutor') {
    document.getElementById('raioOrigem').parentElement.style.display = 'none';
    document.getElementById('raioDestino').parentElement.style.display = 'none';
  } else {
    document.getElementById('raioOrigem').parentElement.style.display = '';
    document.getElementById('raioDestino').parentElement.style.display = '';
  }
});