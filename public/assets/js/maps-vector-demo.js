/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   VECTOR MAP SHOWCASE CONTROLLER
   Developed with premium UI/UX standards
   maps-vector-demo.js — Initializes the jsVectorMap world vector map with
   custom Dark Forest theme, region hover effects, and interactive server markers.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

document.addEventListener('DOMContentLoaded', function () {
    if (typeof jsVectorMap !== 'undefined' && document.getElementById('world-vector-map')) {
        const map = new jsVectorMap({
            selector: "#world-vector-map",
            map: "world",
            draggable: true,
            zoomButtons: true,
            zoomOnScroll: false,
            regionStyle: {
                initial: {
                    fill: "#1E3E33",
                    fillOpacity: 0.8,
                    stroke: "#072F1F",
                    strokeWidth: 0.8
                },
                hover: {
                    fill: "#9FE870",
                    fillOpacity: 1,
                    cursor: "pointer"
                },
                selected: {
                    fill: "#9FE870"
                }
            },
            markers: [
                { name: "Sydney, Australia (Datacenter)", coords: [-33.8688, 151.2093] },
                { name: "New York, USA (Primary Hub)", coords: [40.7128, -74.0060] },
                { name: "London, UK (Europe Gateway)", coords: [51.5074, -0.1278] },
                { name: "Tokyo, Japan (Asia East)", coords: [35.6895, 139.6917] },
                { name: "Jakarta, Indonesia (SE Asia)", coords: [-6.2088, 106.8456] }
            ],
            markerStyle: {
                initial: {
                    fill: "#9FE870",
                    stroke: "#051F14",
                    strokeWidth: 2,
                    r: 7
                },
                hover: {
                    fill: "#FFFFFF",
                    stroke: "#9FE870",
                    strokeWidth: 3,
                    r: 9
                }
            }
        });
    }
});
