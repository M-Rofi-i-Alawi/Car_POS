import './bootstrap';
import Alpine from 'alpinejs';
import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.THREE = THREE;
window.OrbitControls = OrbitControls;
window.Chart = Chart;

// 3D Car Builder
window.createCarScene = function(containerId, options = {}) {
    const container = document.getElementById(containerId);
    if (!container) return null;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(45, container.clientWidth / container.clientHeight, 0.1, 1000);
    camera.position.set(options.camX || 4, options.camY || 2.5, options.camZ || 5);

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.shadowMap.enabled = true;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.2;
    container.appendChild(renderer.domElement);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.05;
    controls.autoRotate = true;
    controls.autoRotateSpeed = options.rotateSpeed || 1.5;
    controls.maxDistance = 12;
    controls.minDistance = 3;
    controls.maxPolarAngle = Math.PI / 2.1;

    // Lights
    scene.add(new THREE.AmbientLight(0x404060, 0.6));
    const dirLight = new THREE.DirectionalLight(0xffffff, 1.5);
    dirLight.position.set(5, 8, 5);
    dirLight.castShadow = true;
    scene.add(dirLight);
    const spot1 = new THREE.SpotLight(0x00d4ff, 2, 20, Math.PI / 6, 0.5);
    spot1.position.set(-3, 6, 0);
    scene.add(spot1);
    const spot2 = new THREE.SpotLight(0x7c3aed, 1.5, 20, Math.PI / 6, 0.5);
    spot2.position.set(3, 5, -3);
    scene.add(spot2);

    // Ground
    const ground = new THREE.Mesh(
        new THREE.CircleGeometry(8, 64),
        new THREE.MeshStandardMaterial({ color: 0x0a0e27, metalness: 0.8, roughness: 0.3 })
    );
    ground.rotation.x = -Math.PI / 2;
    ground.receiveShadow = true;
    scene.add(ground);

    const grid = new THREE.GridHelper(10, 20, 0x00d4ff, 0x1a1f4e);
    grid.position.y = 0.01;
    grid.material.opacity = 0.15;
    grid.material.transparent = true;
    scene.add(grid);

    // Build car
    const carGroup = new THREE.Group();
    const carColor = options.color || 0x00d4ff;
    const bodyMat = new THREE.MeshPhysicalMaterial({
        color: carColor,
        metalness: 0.9,
        roughness: 0.1,
        clearcoat: 1.0,
        clearcoatRoughness: 0.1,
    });

    // Body
    const body = new THREE.Mesh(new THREE.BoxGeometry(3.8, 0.85, 1.7), bodyMat);
    body.position.y = 0.62;
    body.castShadow = true;
    carGroup.add(body);

    // Front slope
    const frontGeo = new THREE.BoxGeometry(0.7, 0.5, 1.6);
    const front = new THREE.Mesh(frontGeo, bodyMat);
    front.position.set(2.05, 0.45, 0);
    front.rotation.z = -0.2;
    carGroup.add(front);

    // Cabin
    const cabinMat = new THREE.MeshPhysicalMaterial({
        color: 0x111133, metalness: 0.3, roughness: 0.1,
        transmission: 0.6, thickness: 0.5,
    });
    const cabin = new THREE.Mesh(new THREE.BoxGeometry(2.0, 0.75, 1.5), cabinMat);
    cabin.position.set(-0.15, 1.42, 0);
    cabin.castShadow = true;
    carGroup.add(cabin);

    // Wheels
    const wheelGeo = new THREE.CylinderGeometry(0.36, 0.36, 0.26, 24);
    const wheelMat = new THREE.MeshStandardMaterial({ color: 0x222222, metalness: 0.8, roughness: 0.3 });
    const hubGeo = new THREE.CylinderGeometry(0.2, 0.2, 0.27, 5);
    const hubMat = new THREE.MeshStandardMaterial({ color: 0xcccccc, metalness: 0.9, roughness: 0.2 });
    const wheelPositions = [[-1.2, 0.36, 0.9], [-1.2, 0.36, -0.9], [1.2, 0.36, 0.9], [1.2, 0.36, -0.9]];

    wheelPositions.forEach(pos => {
        const wheel = new THREE.Mesh(wheelGeo, wheelMat);
        wheel.rotation.x = Math.PI / 2;
        wheel.position.set(...pos);
        carGroup.add(wheel);
        const hub = new THREE.Mesh(hubGeo, hubMat);
        hub.rotation.x = Math.PI / 2;
        hub.position.set(...pos);
        carGroup.add(hub);
    });

    // Headlights
    const hlGeo = new THREE.BoxGeometry(0.05, 0.2, 0.4);
    const hlMat = new THREE.MeshStandardMaterial({ color: 0xffffff, emissive: 0xffffff, emissiveIntensity: 2 });
    [0.5, -0.5].forEach(z => {
        const hl = new THREE.Mesh(hlGeo, hlMat);
        hl.position.set(1.93, 0.62, z);
        carGroup.add(hl);
    });

    // Taillights
    const tlMat = new THREE.MeshStandardMaterial({ color: 0xff0000, emissive: 0xff0000, emissiveIntensity: 1 });
    [0.5, -0.5].forEach(z => {
        const tl = new THREE.Mesh(hlGeo, tlMat);
        tl.position.set(-1.93, 0.62, z);
        carGroup.add(tl);
    });

    scene.add(carGroup);

    // Hide loading
    const loading = container.querySelector('[id$="-loading"], [id*="loading"]') || document.getElementById(containerId.replace('viewer', 'loading').replace('car-viewer', 'viewer-loading'));
    if (loading) loading.style.display = 'none';
    // Also try generic selector
    container.querySelectorAll('.absolute').forEach(el => {
        if (el.textContent.includes('Loading')) el.style.display = 'none';
    });

    // Animate
    function animate() {
        requestAnimationFrame(animate);
        controls.update();
        renderer.render(scene, camera);
    }
    animate();

    // Resize
    const resizeObserver = new ResizeObserver(() => {
        const w = container.clientWidth;
        const h = container.clientHeight;
        if (w && h) {
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h);
        }
    });
    resizeObserver.observe(container);

    return { scene, camera, renderer, controls, carGroup, bodyMat };
};

// Create chart helper
window.createChart = function(canvasId, config) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;
    return new Chart(ctx, config);
};

Alpine.start();

// Auto-init 3D viewers on page load
document.addEventListener('DOMContentLoaded', () => {
    // Dashboard viewer
    if (document.getElementById('car-viewer-dashboard')) {
        window.createCarScene('car-viewer-dashboard', { rotateSpeed: 1.5, color: 0x00d4ff });
    }
    // Vehicle detail viewer
    if (document.getElementById('vehicle-3d-viewer')) {
        window._vehicleViewer = window.createCarScene('vehicle-3d-viewer', { rotateSpeed: 1, color: 0x00d4ff, camX: 5, camY: 3, camZ: 6 });
    }
    // POS viewer
    if (document.getElementById('pos-3d-viewer')) {
        window.createCarScene('pos-3d-viewer', { rotateSpeed: 2, color: 0x10b981 });
    }

    // Dashboard chart
    const salesChartEl = document.getElementById('salesChart');
    if (salesChartEl && window.__salesChartData) {
        window.createChart('salesChart', {
            type: 'line',
            data: {
                labels: window.__salesChartData.map(d => d.date),
                datasets: [{
                    label: 'Revenue (jt)',
                    data: window.__salesChartData.map(d => d.revenue / 1000000),
                    borderColor: '#00d4ff',
                    backgroundColor: 'rgba(0, 212, 255, 0.1)',
                    borderWidth: 2, fill: true, tension: 0.4,
                    pointBackgroundColor: '#00d4ff', pointRadius: 4,
                }, {
                    label: 'Transaksi',
                    data: window.__salesChartData.map(d => d.count),
                    borderColor: '#7c3aed',
                    backgroundColor: 'rgba(124, 58, 237, 0.1)',
                    borderWidth: 2, fill: true, tension: 0.4,
                    pointBackgroundColor: '#7c3aed', pointRadius: 4,
                    yAxisID: 'y1',
                }]
            },
            options: {
                responsive: true,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { labels: { color: '#94a3b8', font: { size: 11 } } } },
                scales: {
                    x: { ticks: { color: '#64748b', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: { ticks: { color: '#64748b' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y1: { position: 'right', ticks: { color: '#64748b' }, grid: { display: false } },
                }
            }
        });
    }

    // Reports charts
    if (window.__revenueChartData && document.getElementById('revenueChart')) {
        window.createChart('revenueChart', {
            type: 'bar',
            data: {
                labels: window.__revenueChartData.map(d => d.month),
                datasets: [{
                    label: 'Revenue (jt)',
                    data: window.__revenueChartData.map(d => d.revenue / 1000000),
                    backgroundColor: 'rgba(0, 212, 255, 0.3)',
                    borderColor: '#00d4ff', borderWidth: 1, borderRadius: 6,
                }, {
                    label: 'Transaksi', type: 'line',
                    data: window.__revenueChartData.map(d => d.count),
                    borderColor: '#7c3aed', backgroundColor: 'rgba(124, 58, 237, 0.1)',
                    borderWidth: 2, tension: 0.4, fill: true, yAxisID: 'y1',
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { labels: { color: '#94a3b8' } } },
                scales: {
                    x: { ticks: { color: '#64748b', font: { size: 9 }, maxRotation: 45 }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: { ticks: { color: '#64748b' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y1: { position: 'right', ticks: { color: '#64748b' }, grid: { display: false } },
                }
            }
        });
    }

    if (window.__paymentChartData && window.__paymentChartData.length > 0 && document.getElementById('paymentChart')) {
        window.createChart('paymentChart', {
            type: 'doughnut',
            data: {
                labels: window.__paymentChartData.map(d => d.payment_method.charAt(0).toUpperCase() + d.payment_method.slice(1)),
                datasets: [{
                    data: window.__paymentChartData.map(d => d.total),
                    backgroundColor: ['#00d4ff', '#7c3aed', '#f59e0b'],
                    borderColor: '#0a0e27', borderWidth: 3,
                }]
            },
            options: { responsive: true, cutout: '65%', plugins: { legend: { position: 'bottom', labels: { color: '#94a3b8', padding: 15 } } } }
        });
    }
});

// Color change for vehicle detail
window.changeCarColor = function(color) {
    if (window._vehicleViewer && window._vehicleViewer.bodyMat) {
        window._vehicleViewer.bodyMat.color.setHex(color);
    }
};
