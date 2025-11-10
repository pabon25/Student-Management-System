// Initialize Google Map
function initMap() {
    // Coordinates for APAD office in Kigali, Rwanda
    const apadLocation = { lat: -1.9441, lng: 30.0619 }; // These are Kigali coordinates

    // Create the map
    const map = new google.maps.Map(document.getElementById("google-map"), {
        zoom: 15,
        center: apadLocation,
        styles: [
            {
                "featureType": "all",
                "elementType": "geometry",
                "stylers": [{ "color": "#006400" }]
            },
            {
                "featureType": "water",
                "elementType": "geometry",
                "stylers": [{ "color": "#87CEEB" }]
            }
        ]
    });

    // Add marker for APAD office
    const marker = new google.maps.Marker({
        position: apadLocation,
        map: map,
        title: "APAD in Africa Office"
    });

    // Add info window
    const infowindow = new google.maps.InfoWindow({
        content: `
            <div style="padding: 10px;">
                <h5 style="margin: 0 0 5px 0;">APAD in Africa</h5>
                <p style="margin: 0;">Your Address Here<br>Kigali, Rwanda</p>
            </div>
        `
    });

    marker.addListener("click", () => {
        infowindow.open(map, marker);
    });
}