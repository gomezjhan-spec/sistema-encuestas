document.addEventListener('DOMContentLoaded', () => {
  const mapElement = document.getElementById('requestMap');
  if (!mapElement || typeof L === 'undefined') return;
  const latInput = document.getElementById('latitud');
  const lngInput = document.getElementById('longitud');
  const status = document.getElementById('mapStatus');
  const center = [Number(mapElement.dataset.lat || 3.4516), Number(mapElement.dataset.lng || -76.5320)];
  const map = L.map(mapElement).setView(center, 12);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);
  let marker = null;
  const setPoint = (lat, lng) => {
    latInput.value = Number(lat).toFixed(7);
    lngInput.value = Number(lng).toFixed(7);
    if (marker) marker.setLatLng([lat, lng]); else marker = L.marker([lat, lng]).addTo(map);
    status.textContent = `Ubicación seleccionada: ${latInput.value}, ${lngInput.value}`;
  };
  map.on('click', e => setPoint(e.latlng.lat, e.latlng.lng));
  if (latInput.value && lngInput.value) {
    const lat = Number(latInput.value), lng = Number(lngInput.value);
    if (Number.isFinite(lat) && Number.isFinite(lng)) { setPoint(lat, lng); map.setView([lat, lng], 16); }
  }
  const locate = document.getElementById('locateMe');
  if (locate) locate.addEventListener('click', () => {
    if (!navigator.geolocation) { status.textContent = 'Este navegador no permite geolocalización.'; return; }
    status.textContent = 'Solicitando ubicación al navegador…';
    navigator.geolocation.getCurrentPosition(pos => {
      const { latitude, longitude } = pos.coords;
      map.setView([latitude, longitude], 17); setPoint(latitude, longitude);
    }, () => { status.textContent = 'No fue posible obtener la ubicación. Puedes marcarla haciendo clic en el mapa.'; }, { enableHighAccuracy: true, timeout: 10000 });
  });
});
document.addEventListener('DOMContentLoaded',()=>{const el=document.getElementById('pointsMap');if(!el||typeof L==='undefined')return;const map=L.map(el).setView([3.4516,-76.532],12);L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'&copy; OpenStreetMap contributors'}).addTo(map);const bounds=[];for(const p of JSON.parse(el.dataset.points)){const xy=[Number(p.latitud),Number(p.longitud)];const label=document.createElement('div');label.textContent=p.nombre+' · '+(p.direccion||'');L.marker(xy).addTo(map).bindPopup(label);bounds.push(xy);}if(bounds.length)map.fitBounds(bounds,{padding:[30,30],maxZoom:15});let selected=null,preview=null;document.querySelectorAll('[data-locate-point]').forEach(button=>button.addEventListener('click',()=>{selected=button.closest('form');document.querySelectorAll('[data-locate-point]').forEach(b=>b.textContent='Ubicar en mapa');button.textContent='Haz clic en el mapa';const lat=selected.elements.lat.value,lng=selected.elements.lng.value;if(lat&&lng)map.setView([Number(lat),Number(lng)],16);el.scrollIntoView({behavior:'smooth',block:'center'});}));map.on('click',e=>{if(!selected)return;const {lat,lng}=e.latlng;selected.elements.lat.value=lat.toFixed(7);selected.elements.lng.value=lng.toFixed(7);if(preview)preview.setLatLng([lat,lng]);else preview=L.marker([lat,lng],{opacity:.65}).addTo(map);selected.scrollIntoView({behavior:'smooth',block:'center'});});});
