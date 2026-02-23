
	<!DOCTYPE html>
	<html><head>
	  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
		integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
		crossorigin=""/>
	  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
		integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
		crossorigin=""></script>
		<script> function flyCoord(lat,lon,map) {
		  map.flyTo([lat, lon], 15, {
			animate: true,
			duration: 2 // in seconds
		  });
		  return null;
		}</script>
	</head>
	
	<body>
	
	  <h1>As minha iniciais em duas cidades</h1>
		<h3>Altere o presente ficheiro  <code>3duasCidades.html</code> por forma a que passe a ser iniciado com os poligonos centrados
		em duas cidades cujas iniciais são iguais ao seu primeiro e último nome, respectivamente.
	
	<form name="minhaCheckBox">
	  <fieldset>
		<legend>As minha iniciais em duas cidades</legend>
		<div>
		  <input type="checkbox" name="cidade" id="cidade1" value="cidade1" checked="false">Cidade com inicial do 1o nome<br>   
		  <input type="checkbox" name="cidade" id="cidade2" value="cidade2" checked="false">Cidade com inicial do último nome<br>
		</div>
	  </fieldset>
	</form>
	</h3>
	
	<div id="mapa" style="width:90%;height:600px;"></div>
	
	<script>
	
	/* locais fixos - calculados a partir do lab na FCUL  */
	
	  $('#cidade1').prop('checked', false);
	  $('#cidade2').prop('checked', false);
	
	
	  /* primeiro local: lab na FCUL */
	  var centrarLat=38.756639;
	  var centrarLon=-9.156338;
	
	  /* desenho de um triângulo */
	  var incCoord=0.001;
	  var map = L.map('mapa').setView([centrarLat, centrarLon], 15);
	  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
		maxZoom: 19,
		attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
			}).addTo(map);
		var popup = L.popup();
	  var poligonoLat=centrarLat;
		var poligonoLon=centrarLon;
		var poligono = L.polygon([
			[centrarLat+incCoord, centrarLon+incCoord],
			[centrarLat+incCoord, centrarLon-incCoord],
			[centrarLat-incCoord, centrarLon+incCoord]]);
	
	/* segundo local 10*incCoord a norte e 10*incCoord a leste do primeiro.*/
		var circuloLat=centrarLat+10*incCoord;
		var circuloLon=centrarLon+10*incCoord;
	
	  /* desenho de um círculo */
		var circulo = L.circle([circuloLat, circuloLon], {
			color: 'red',
			fillColor: '#f03',
			fillOpacity: 0.5,
			radius: 100});
		
		var rad = document.minhaCheckBox.cidade;
		var prev = null;
		for (var i = 0; i < rad.length; i++) {
			rad[i].addEventListener('change', function() {
			if (this.checked)
			{ if(this.value== "cidade1")
			  { flyCoord(poligonoLat,poligonoLon,map);
				poligono.addTo(map)
				poligono.bindPopup("Cidade com inicial do 1o nome");
			  }else
			  { flyCoord(circuloLat,circuloLon,map);
				circulo.addTo(map);
				circulo.bindPopup("Cidade com inicial do último nome");
				
			}}
			else
			{ if(this.value== "cidade1")
			  { flyCoord(poligonoLat,poligonoLon,map);
				poligono.remove();
			  }else 
			  { 
				flyCoord(circuloLat,circuloLon,map);
				circulo.remove();
			}}
			console.log(this.value);
		})};
	
	</script></body></html> 