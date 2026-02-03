/* assets/js/main.js */

document.addEventListener('DOMContentLoaded', () => {
    const nav = document.querySelector('nav');
    const reveals = document.querySelectorAll('.reveal');

    // Navbar Scroll Effect
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });

    // Search Overlay Logic
    const searchToggle = document.getElementById('search-toggle');
    const searchOverlay = document.getElementById('search-overlay');
    const closeSearch = document.getElementById('close-search');
    const searchInput = document.getElementById('search-input');
    const productCards = document.querySelectorAll('.product-card');

    if (searchToggle) {
        searchToggle.addEventListener('click', () => {
            searchOverlay.classList.add('active');
            searchInput.focus();
        });
    }

    if (closeSearch) {
        closeSearch.addEventListener('click', () => {
            searchOverlay.classList.remove('active');
        });
    }

    // Real-time Search Filtering
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase();
            productCards.forEach(card => {
                const name = card.querySelector('h3').textContent.toLowerCase();
                const category = card.querySelector('p').textContent.toLowerCase();
                if (name.includes(term) || category.includes(term)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }

    // Close on Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            searchOverlay.classList.remove('active');
        }
    });

    // Reveal Animations on Scroll
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, { threshold: 0.1 });

    reveals.forEach(reveal => revealObserver.observe(reveal));

    // AOS Animation Initialization
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            easing: 'ease-in-out',
            once: true,
            mirror: false
        });
    }

    const mapContainer = document.getElementById('checkout-map');
    const addressInput = document.getElementById('checkout-address');
    const latInput = document.getElementById('checkout-lat');
    const lngInput = document.getElementById('checkout-lng');

    if (mapContainer) {
        // Default coordinates (can be updated based on user location if needed)
        const defaultLat = 28.6139;
        const defaultLng = 77.2090; // New Delhi

        const map = L.map('checkout-map').setView([defaultLat, defaultLng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        let marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

        // Initial values
        if (latInput) latInput.value = defaultLat;
        if (lngInput) lngInput.value = defaultLng;

        // Update address on drag
        marker.on('dragend', async () => {
            const position = marker.getLatLng();
            if (latInput) latInput.value = position.lat;
            if (lngInput) lngInput.value = position.lng;

            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${position.lat}&lon=${position.lng}`);
                const data = await response.json();
                if (data.display_name && addressInput) {
                    addressInput.value = data.display_name;
                }
            } catch (err) {
                console.error("Geocoding failed:", err);
            }
        });

        // Click on map to move marker
        map.on('click', async (e) => {
            marker.setLatLng(e.latlng);
            if (latInput) latInput.value = e.latlng.lat;
            if (lngInput) lngInput.value = e.latlng.lng;

            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${e.latlng.lat}&lon=${e.latlng.lng}`);
                const data = await response.json();
                if (data.display_name && addressInput) {
                    addressInput.value = data.display_name;
                }
            } catch (err) {
                console.error("Geocoding failed:", err);
            }
        });
    }

    // Quick View Modal Logic
    const quickViewBtns = document.querySelectorAll('.quick-view-btn');
    const quickViewModal = document.getElementById('quick-view-modal');

    if (quickViewBtns && quickViewModal) {
        quickViewBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                // Populate Modal Data
                document.getElementById('qv-img').src = btn.dataset.image;
                document.getElementById('qv-name').innerText = btn.dataset.name;
                document.getElementById('qv-price').innerText = '₹' + btn.dataset.price;
                document.getElementById('qv-cat').innerText = btn.dataset.category + "'S COLLECTION";
                document.getElementById('qv-desc').innerText = btn.dataset.desc;
                document.getElementById('qv-link').href = 'product_details.php?id=' + btn.dataset.id;

                quickViewModal.classList.add('active');
            });
        });

        // Size Selection Logic
        const sizeBoxes = document.querySelectorAll('.size-box');
        const addToCartBtn = document.getElementById('add-to-cart-btn');

        if (sizeBoxes.length > 0 && addToCartBtn) {
            // Default select first size
            sizeBoxes[0].classList.add('active');
            const baseUrl = addToCartBtn.href;
            addToCartBtn.href = baseUrl + '&size=' + sizeBoxes[0].innerText.trim();

            // Update active class and URL on click
            sizeBoxes.forEach(box => {
                box.addEventListener('click', () => {
                    // Remove active from all
                    sizeBoxes.forEach(b => {
                        b.classList.remove('active');
                        b.style.borderColor = 'var(--glass-border)';
                        b.style.color = 'white';
                    });

                    // Add active to clicked
                    box.classList.add('active');
                    box.style.borderColor = 'var(--primary)';
                    box.style.color = 'var(--primary)';

                    // Update Link
                    const selectedSize = box.innerText.trim();
                    addToCartBtn.href = baseUrl + '&size=' + selectedSize;
                });
            });
        }

        const closeQuickView = quickViewModal.querySelector('.close-modal');
        if (closeQuickView) {
            closeQuickView.addEventListener('click', () => {
                quickViewModal.classList.remove('active');
            });
        }
    }

    // GSAP Hero Animations
    if (typeof gsap !== 'undefined') {
        const tl = gsap.timeline({ defaults: { ease: "power4.out", duration: 1.2 } });

        tl.from(".hero-content h1", {
            y: 50,
            opacity: 0,
            delay: 0.5
        }).from(".hero-content p", {
            y: 30,
            opacity: 0
        }, "-=0.8").from(".hero-btn-group .btn", {
            y: 20,
            opacity: 0,
            stagger: 0.2
        }, "-=0.6");
    }

    // Homepage Delivery Map
    const homeMapContainer = document.getElementById('home-delivery-map');
    if (homeMapContainer) {
        const hMap = L.map('home-delivery-map').setView([28.6139, 77.2090], 11);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(hMap);

        const deliveryZone = L.circle([28.6139, 77.2090], {
            color: 'var(--primary)',
            fillColor: 'var(--primary)',
            fillOpacity: 0.1,
            radius: 15000 // 15km
        }).addTo(hMap);

        let hMarker = L.marker([28.6139, 77.2090], { draggable: true }).addTo(hMap);

        const updateStatus = (latlng) => {
            const distance = hMap.distance(latlng, deliveryZone.getLatLng());
            const overlay = document.getElementById('delivery-status-overlay');
            const icon = document.getElementById('status-icon');
            const title = document.getElementById('status-title');
            const desc = document.getElementById('status-desc');

            overlay.style.display = 'block';
            if (distance <= deliveryZone.getRadius()) {
                icon.innerHTML = '<i class="fas fa-check-circle" style="color: #00ff88;"></i>';
                title.innerText = "Fast Delivery Available!";
                desc.innerText = "Great news! Your location is within our prime delivery zone.";
                overlay.style.borderColor = "#00ff88";
            } else {
                icon.innerHTML = '<i class="fas fa-exclamation-circle" style="color: var(--secondary);"></i>';
                title.innerText = "Outside Standard Zone";
                desc.innerText = "We can still deliver here, but it may take a bit longer (2-3 days).";
                overlay.style.borderColor = "var(--secondary)";
            }
        };

        hMarker.on('dragend', (e) => updateStatus(e.target.getLatLng()));
        hMap.on('click', (e) => {
            hMarker.setLatLng(e.latlng);
            updateStatus(e.latlng);
        });

        window.searchHomeAddress = async () => {
            const query = document.getElementById('home-search-address').value;
            if (!query) return;
            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`);
                const data = await res.json();
                if (data.length > 0) {
                    const { lat, lon } = data[0];
                    const pos = [parseFloat(lat), parseFloat(lon)];
                    hMap.setView(pos, 13);
                    hMarker.setLatLng(pos);
                    updateStatus(L.latLng(lat, lon));
                }
            } catch (e) { console.error(e); }
        };
    }
});
