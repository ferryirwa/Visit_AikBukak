(() => {
  const container = document.getElementById('destinationMap');
  const data = document.getElementById('destinationData');
  if (!container || !data) return;
  if (!window.L) {
    container.classList.add('map-unavailable');
    return;
  }
  container.replaceChildren();
  const destinations = JSON.parse(data.textContent);
  const map = L.map(container, { scrollWheelZoom: false, minZoom: 7, maxZoom: 18, zoomSnap: 0.25 });
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
  }).addTo(map);
  const markers = destinations.map(([name, lat, lng, side]) => {
    const icon = document.createElement('div');
    icon.className = 'map-marker-content label-' + side;
    const dot = document.createElement('span');
    dot.className = 'map-marker-dot';
    const label = document.createElement('span');
    label.className = 'map-marker-label';
    label.textContent = name;
    icon.append(dot, label);
    const popup = document.createElement('div');
    const title = document.createElement('strong');
    title.textContent = name;
    const link = document.createElement('a');
    link.href = 'https://www.google.com/maps/search/?api=1&query=' + lat + ',' + lng;
    link.target = '_blank';
    link.rel = 'noopener';
    link.textContent = document.documentElement.lang === 'id' ? 'Buka di Google Maps ↗' : 'Open in Google Maps ↗';
    popup.append(title, document.createElement('br'), link);
    return L.marker([lat, lng], {
      icon: L.divIcon({ html: icon, className: 'map-destination-icon', iconSize: [18, 18], iconAnchor: [9, 9] }),
      title: name, keyboard: true
    }).bindPopup(popup).addTo(map);
  });
  const bounds = L.latLngBounds(destinations.map(([, lat, lng]) => [lat, lng]));
  map.fitBounds(bounds, { padding: [24, 24], maxZoom: 11 });
  function updateLabels() {
    container.classList.toggle('map-compact', container.clientWidth < 650 && map.getZoom() < 10.5);
    const occupied = [];
    markers.forEach(marker => {
      const label = marker.getElement()?.querySelector('.map-marker-label');
      if (!label) return;
      label.style.visibility = '';
      const box = label.getBoundingClientRect();
      const overlaps = occupied.some(other => box.left < other.right && box.right > other.left &&
        box.top < other.bottom && box.bottom > other.top);
      if (overlaps) label.style.visibility = 'hidden';
      else if (box.width && box.height) occupied.push(box);
    });
  }
  map.on('zoomend', updateLabels);
  map.on('moveend', updateLabels);
  updateLabels();
  window.addEventListener('resize', () => { map.invalidateSize(); updateLabels(); });
})();
