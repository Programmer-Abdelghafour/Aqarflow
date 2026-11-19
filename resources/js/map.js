import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const MOROCCO_CENTER = [31.7917, -7.0926];

const readJson = (value, fallback) => {
    try {
        return value ? JSON.parse(value) : fallback;
    } catch {
        return fallback;
    }
};

const priceIcon = (price, featured) => {
    const pill = document.createElement('span');
    pill.className = featured ? 'aqar-price-pill aqar-price-pill-active' : 'aqar-price-pill';
    pill.textContent = price;

    return L.divIcon({
        className: 'aqar-price-marker',
        html: pill,
        iconSize: [0, 0],
        iconAnchor: [0, 0],
    });
};

const popupContent = (marker) => {
    const link = document.createElement('a');
    link.href = marker.url;
    link.className = 'aqar-map-popup';

    if (marker.image) {
        const image = document.createElement('img');
        image.src = marker.image;
        image.alt = '';
        link.appendChild(image);
    }

    const body = document.createElement('span');
    body.className = 'aqar-map-popup-body';

    const title = document.createElement('span');
    title.className = 'aqar-map-popup-title';
    title.textContent = marker.title;

    const meta = document.createElement('span');
    meta.className = 'aqar-map-popup-meta';
    meta.textContent = marker.location;

    const price = document.createElement('span');
    price.className = 'aqar-map-popup-price';
    price.textContent = marker.price;

    body.append(title, meta, price);
    link.appendChild(body);

    return link;
};

const buildMap = (element) => {
    if (element.dataset.mapReady) {
        return;
    }

    element.dataset.mapReady = '1';

    const markers = readJson(element.dataset.markers, []);
    const center = readJson(element.dataset.center, null);
    const zoom = Number(element.dataset.zoom || 5);

    const map = L.map(element, {
        center: center ? [center.lat, center.lng] : MOROCCO_CENTER,
        zoom,
        zoomControl: false,
        scrollWheelZoom: false,
    });

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);

    markers.forEach((marker, index) => {
        L.marker([marker.lat, marker.lng], {
            icon: priceIcon(marker.price, index === 0),
            title: marker.title,
            riseOnHover: true,
        })
            .bindPopup(popupContent(marker), { closeButton: false, offset: [0, -4] })
            .addTo(map);
    });

    const bounds = L.latLngBounds(markers.map((marker) => [marker.lat, marker.lng]));

    if (bounds.isValid() && markers.length > 1) {
        map.fitBounds(bounds, { padding: [56, 56], maxZoom: center ? 13 : 11 });
    }

    const shell = element.closest('[data-map-shell]');

    shell?.querySelectorAll('[data-map-zoom]').forEach((button) => {
        button.addEventListener('click', () => {
            button.dataset.mapZoom === 'in' ? map.zoomIn() : map.zoomOut();
        });
    });
};

const observe = (element) => {
    if (element.clientWidth === 0) {
        const observer = new ResizeObserver(() => {
            if (element.clientWidth > 0) {
                observer.disconnect();
                buildMap(element);
            }
        });

        observer.observe(element);

        return;
    }

    buildMap(element);
};

const ready = (callback) => {
    if (document.readyState !== 'loading') {
        callback();
    } else {
        document.addEventListener('DOMContentLoaded', callback);
    }
};

ready(() => {
    document.querySelectorAll('[data-map]').forEach(observe);
});
