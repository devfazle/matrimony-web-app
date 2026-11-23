/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   GOOGLE MAPS / LEAFLET MAP CONTROLLER
   Developed with premium UI/UX standards
   maps-google-demo.js — Provides a reusable global window.initSparkMap()
   function to initialize an interactive Leaflet map for any location or coordinates.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

window.initSparkMap = function (containerId, options) {
    options = options || {};
    const element = document.getElementById(containerId);
    if (!element || typeof L === 'undefined') return null;

    const coords = options.coords || [-33.8688, 151.2093]; // Default to Sydney CBD
    const zoom = options.zoom || 13;
    const title = options.title || "Sydney CBD Hub";
    const description = options.description || "Primary Regional Datacenter (ap-southeast-2)";

    const map = L.map(containerId, {
        center: coords,
        zoom: zoom,
        zoomControl: true
    });

    // Tile layer
    L.tileLayer('../%7bs%7d.tile.openstreetmap.org/%7bz%7d/%7bx%7d/%7by%7d.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Custom Styled Pin Marker
    const pinIcon = L.divIcon({
        className: 'custom-map-pin',
        html: `<div class="badge bg-forest text-lime p-2 shadow border border-lime"><i class="bi bi-geo-alt-fill me-1"></i> ${title}</div>`,
        iconSize: [160, 36],
        iconAnchor: [80, 18]
    });

    L.marker(coords, { icon: pinIcon }).addTo(map)
        .bindPopup(`<div class="p-1"><strong>${title}</strong><br><small class="text-muted">${description}</small></div>`)
        .openPopup();

    return map;
};

// Default Auto-Initialization for maps-google.html
document.addEventListener('DOMContentLoaded', function () {
    if (document.getElementById('sydney-interactive-map')) {
        window.initSparkMap('sydney-interactive-map', {
            coords: [-33.8688, 151.2093],
            zoom: 13,
            title: "Sydney CBD Hub",
            description: "Primary Regional Datacenter (ap-southeast-2)"
        });
    }
});
