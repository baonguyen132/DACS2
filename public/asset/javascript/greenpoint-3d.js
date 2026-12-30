import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

/**
 * GREEN POINT – Interactive Three.js 3D Living Eco-Ecosystem
 * Runs 100% client-side via WebGL inside Laravel Blade views (no build step required).
 */

function createRenderer(container) {
    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.12;
    container.innerHTML = '';
    container.appendChild(renderer.domElement);
    return renderer;
}

function addStudioLights(scene) {
    const hemi = new THREE.HemisphereLight(0xe0f2fe, 0x064e3b, 1.15);
    scene.add(hemi);

    const sun = new THREE.DirectionalLight(0xfffbeb, 1.85);
    sun.position.set(7, 11, 8);
    sun.castShadow = true;
    sun.shadow.mapSize.set(1024, 1024);
    sun.shadow.camera.near = 1;
    sun.shadow.camera.far = 30;
    const d = 7;
    sun.shadow.camera.left = -d;
    sun.shadow.camera.right = d;
    sun.shadow.camera.top = d;
    sun.shadow.camera.bottom = -d;
    sun.shadow.bias = -0.001;
    scene.add(sun);

    const rim = new THREE.DirectionalLight(0x34d399, 0.9);
    rim.position.set(-7, 4, -6);
    scene.add(rim);
}

function makeClayTree(scale = 1, leafHex = 0x22c55e) {
    const tree = new THREE.Group();
    const trunkMat = new THREE.MeshStandardMaterial({ color: 0x92400e, roughness: 0.8 });
    const trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.11 * scale, 0.17 * scale, 0.75 * scale, 10), trunkMat);
    trunk.position.y = 0.35 * scale;
    trunk.castShadow = true;
    tree.add(trunk);

    const leafMat = new THREE.MeshStandardMaterial({ color: leafHex, roughness: 0.52, metalness: 0.05 });
    const puffs = [
        [0, 0.92, 0, 0.46],
        [-0.24, 0.78, 0.16, 0.33],
        [0.25, 0.8, -0.12, 0.34],
        [0.05, 1.2, 0.05, 0.32],
    ];
    puffs.forEach(([x, y, z, r]) => {
        const m = new THREE.Mesh(new THREE.IcosahedronGeometry(r * scale, 2), leafMat);
        m.position.set(x * scale, y * scale, z * scale);
        m.castShadow = true;
        m.receiveShadow = true;
        tree.add(m);
    });
    return tree;
}

function makeBattery3D({ bodyColor = 0x10b981, capColor = 0xfbbf24, radius = 0.42, height = 1.25 }) {
    const group = new THREE.Group();

    const bodyMat = new THREE.MeshPhysicalMaterial({
        color: bodyColor,
        roughness: 0.22,
        metalness: 0.18,
        clearcoat: 0.85,
        clearcoatRoughness: 0.15,
    });
    const goldMat = new THREE.MeshStandardMaterial({
        color: capColor,
        roughness: 0.25,
        metalness: 0.75,
    });
    const glowMat = new THREE.MeshStandardMaterial({
        color: 0x86efac,
        emissive: 0x22c55e,
        emissiveIntensity: 0.85,
        roughness: 0.3,
    });

    const body = new THREE.Mesh(new THREE.CylinderGeometry(radius, radius, height * 0.76, 28), bodyMat);
    body.castShadow = true;
    body.receiveShadow = true;
    group.add(body);

    const topShoulder = new THREE.Mesh(
        new THREE.CylinderGeometry(radius * 0.98, radius, height * 0.22, 28),
        goldMat
    );
    topShoulder.position.y = height * 0.48;
    topShoulder.castShadow = true;
    group.add(topShoulder);

    const terminal = new THREE.Mesh(
        new THREE.CylinderGeometry(radius * 0.36, radius * 0.36, height * 0.14, 20),
        goldMat
    );
    terminal.position.y = height * 0.64;
    terminal.castShadow = true;
    group.add(terminal);

    const ring = new THREE.Mesh(
        new THREE.TorusGeometry(radius * 1.03, radius * 0.055, 12, 32),
        glowMat
    );
    ring.rotation.x = Math.PI / 2;
    ring.position.y = -height * 0.06;
    group.add(ring);

    group.userData.ring = ring;
    return group;
}

function makeWindTurbine() {
    const group = new THREE.Group();
    const whiteMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.35, metalness: 0.1 });
    const accentMat = new THREE.MeshStandardMaterial({ color: 0x10b981, roughness: 0.35 });

    const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.09, 1.55, 12), whiteMat);
    pole.position.y = 0.77;
    pole.castShadow = true;
    group.add(pole);

    const hub = new THREE.Group();
    hub.position.set(0, 1.55, 0.08);
    const nose = new THREE.Mesh(new THREE.SphereGeometry(0.09, 14, 14), accentMat);
    hub.add(nose);

    for (let i = 0; i < 3; i++) {
        const bladeWrap = new THREE.Group();
        bladeWrap.rotation.z = (i * Math.PI * 2) / 3;
        const blade = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.68, 0.025), whiteMat);
        blade.position.y = 0.35;
        blade.castShadow = true;
        bladeWrap.add(blade);
        hub.add(bladeWrap);
    }
    group.add(hub);
    group.userData.rotor = hub;
    return group;
}

/**
 * 1. HERO 3D LIVING ECO-ISLAND (Trang chủ)
 */
export function initHeroEcoIsland(containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;

    let renderer;
    try {
        renderer = createRenderer(container);
    } catch (e) {
        return; // Graceful fallback if WebGL is disabled
    }

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(38, container.clientWidth / container.clientHeight, 0.1, 100);
    camera.position.set(5.4, 4.3, 6.2);

    addStudioLights(scene);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.06;
    controls.enableZoom = false;
    controls.enablePan = false;
    controls.autoRotate = true;
    controls.autoRotateSpeed = 1.15;
    controls.minPolarAngle = Math.PI * 0.2;
    controls.maxPolarAngle = Math.PI * 0.46;

    const world = new THREE.Group();
    scene.add(world);

    // Island soil base (faceted organic low-poly clay)
    const soilGeo = new THREE.CylinderGeometry(2.85, 1.25, 1.55, 14, 2);
    const posAttr = soilGeo.attributes.position;
    for (let i = 0; i < posAttr.count; i++) {
        const y = posAttr.getY(i);
        if (y < 0) {
            posAttr.setX(i, posAttr.getX(i) * (0.92 + Math.sin(i * 2.1) * 0.08));
            posAttr.setZ(i, posAttr.getZ(i) * (0.92 + Math.cos(i * 1.7) * 0.08));
        }
    }
    soilGeo.computeVertexNormals();
    const soilMat = new THREE.MeshStandardMaterial({ color: 0x9a5b32, roughness: 0.88, flatShading: true });
    const soil = new THREE.Mesh(soilGeo, soilMat);
    soil.position.y = -0.82;
    soil.receiveShadow = true;
    world.add(soil);

    // Grass top cap
    const grassMat = new THREE.MeshStandardMaterial({ color: 0x4ade80, roughness: 0.62 });
    const grass = new THREE.Mesh(new THREE.CylinderGeometry(2.96, 2.86, 0.34, 32), grassMat);
    grass.position.y = 0.05;
    grass.receiveShadow = true;
    world.add(grass);

    // Clean turquoise stream across island + waterfall drop
    const waterMat = new THREE.MeshPhysicalMaterial({
        color: 0x38bdf8,
        roughness: 0.12,
        metalness: 0.05,
        transmission: 0.35,
        transparent: true,
        opacity: 0.88,
    });
    const river = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.08, 4.9), waterMat);
    river.position.set(-0.35, 0.2, 0.25);
    river.rotation.y = 0.28;
    world.add(river);

    const waterfall = new THREE.Mesh(new THREE.BoxGeometry(0.68, 1.35, 0.14), waterMat);
    waterfall.position.set(0.32, -0.42, 2.66);
    waterfall.rotation.y = 0.28;
    world.add(waterfall);

    // Wooden footbridge over stream
    const bridgeMat = new THREE.MeshStandardMaterial({ color: 0xb45309, roughness: 0.75 });
    const bridge = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.1, 0.56), bridgeMat);
    bridge.position.set(-0.22, 0.28, 0.65);
    bridge.rotation.y = 0.28;
    bridge.castShadow = true;
    world.add(bridge);

    // Eco-School Solar Pavilion
    const school = new THREE.Group();
    school.position.set(-1.05, 0.22, -0.85);
    const wallMat = new THREE.MeshStandardMaterial({ color: 0xfefce8, roughness: 0.55 });
    const roofMat = new THREE.MeshStandardMaterial({ color: 0x059669, roughness: 0.45 });
    const solarMat = new THREE.MeshStandardMaterial({ color: 0x1d4ed8, roughness: 0.2, metalness: 0.55 });

    const bldg = new THREE.Mesh(new THREE.BoxGeometry(1.45, 0.86, 1.05), wallMat);
    bldg.position.y = 0.43;
    bldg.castShadow = true;
    bldg.receiveShadow = true;
    school.add(bldg);

    const roof = new THREE.Mesh(new THREE.ConeGeometry(1.18, 0.58, 4), roofMat);
    roof.position.y = 1.15;
    roof.rotation.y = Math.PI / 4;
    roof.castShadow = true;
    school.add(roof);

    const solarPanel = new THREE.Mesh(new THREE.BoxGeometry(0.82, 0.04, 0.45), solarMat);
    solarPanel.position.set(0, 1.12, 0.36);
    solarPanel.rotation.x = 0.48;
    school.add(solarPanel);
    world.add(school);

    // Centerpiece: Glowing 3D Green Point Battery Recycling Tower
    const heroBattery = makeBattery3D({ bodyColor: 0x059669, capColor: 0xfbbf24, radius: 0.48, height: 1.45 });
    heroBattery.position.set(1.15, 0.92, 0.25);
    world.add(heroBattery);

    const miniBattery = makeBattery3D({ bodyColor: 0x0ea5e9, capColor: 0xfbbf24, radius: 0.26, height: 0.82 });
    miniBattery.position.set(1.78, 0.58, 0.78);
    miniBattery.rotation.z = -0.18;
    world.add(miniBattery);

    // Glowing Energy Halo Ring around Battery Station
    const haloMat = new THREE.MeshBasicMaterial({ color: 0x4ade80, transparent: true, opacity: 0.65 });
    const energyHalo = new THREE.Mesh(new THREE.TorusGeometry(0.76, 0.03, 12, 48), haloMat);
    energyHalo.rotation.x = Math.PI / 2;
    energyHalo.position.set(1.15, 0.4, 0.25);
    world.add(energyHalo);

    // Lush Clay Forest around the Eco-Island
    const treeConfigs = [
        [-2.05, 0.45, 0.95, 0x16a34a],
        [-1.85, -1.35, 0.82, 0x22c55e],
        [0.45, -1.95, 1.05, 0x15803d],
        [2.05, -0.85, 0.92, 0x22c55e],
        [-1.25, 1.78, 0.78, 0x4ade80],
        [1.45, 1.65, 0.72, 0x16a34a],
    ];
    treeConfigs.forEach(([x, z, sc, col]) => {
        const t = makeClayTree(sc, col);
        t.position.set(x, 0.2, z);
        world.add(t);
    });

    // 2 Wind Turbines
    const turbine1 = makeWindTurbine();
    turbine1.position.set(0.85, 0.2, -1.35);
    world.add(turbine1);

    const turbine2 = makeWindTurbine();
    turbine2.scale.setScalar(0.78);
    turbine2.position.set(-0.25, 0.2, -2.05);
    world.add(turbine2);

    // Orbiting Eco Fireflies / Leaves Particles
    const particlesCount = 36;
    const pGeo = new THREE.BufferGeometry();
    const pPositions = new Float32Array(particlesCount * 3);
    for (let i = 0; i < particlesCount; i++) {
        const angle = (i / particlesCount) * Math.PI * 2;
        const rad = 1.6 + Math.random() * 1.9;
        pPositions[i * 3] = Math.cos(angle) * rad;
        pPositions[i * 3 + 1] = 0.5 + Math.random() * 2.2;
        pPositions[i * 3 + 2] = Math.sin(angle) * rad;
    }
    pGeo.setAttribute('position', new THREE.BufferAttribute(pPositions, 3));
    const pMat = new THREE.PointsMaterial({ color: 0x4ade80, size: 0.13, transparent: true, opacity: 0.85 });
    const particles = new THREE.Points(pGeo, pMat);
    world.add(particles);

    // Click pulse interaction
    let pulseBoost = 0;
    renderer.domElement.addEventListener('pointerdown', () => {
        pulseBoost = 1.0;
    });

    const clock = new THREE.Clock();
    function animate() {
        requestAnimationFrame(animate);
        const t = clock.getElapsedTime();
        pulseBoost = Math.max(0, pulseBoost - 0.02);

        // Gentle island levitation
        world.position.y = Math.sin(t * 1.4) * 0.12;

        // Spin wind turbine rotors
        const spin = 0.045 + pulseBoost * 0.12;
        turbine1.userData.rotor.rotation.z -= spin;
        turbine2.userData.rotor.rotation.z -= spin * 1.15;

        // Rising battery charge halo
        const cycle = (t * (0.65 + pulseBoost)) % 1;
        energyHalo.position.y = 0.35 + cycle * 1.35;
        energyHalo.scale.setScalar(0.85 + cycle * 0.45);
        haloMat.opacity = (1 - cycle) * 0.8;

        particles.rotation.y = t * 0.22;

        controls.update();
        renderer.render(scene, camera);
    }
    animate();

    window.addEventListener('resize', () => {
        if (!container.clientWidth || !container.clientHeight) return;
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });
}

/**
 * 2. 3D BATTERY SHOWCASE (Trang Thu gom pin)
 */
export function initBatteryShowcase3D(containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;

    let renderer;
    try {
        renderer = createRenderer(container);
    } catch (e) {
        return;
    }

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(36, container.clientWidth / container.clientHeight, 0.1, 50);
    camera.position.set(0, 2.2, 5.2);

    addStudioLights(scene);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.enableZoom = false;
    controls.enablePan = false;
    controls.autoRotate = true;
    controls.autoRotateSpeed = 1.8;

    const stage = new THREE.Group();
    scene.add(stage);

    const pad = new THREE.Mesh(
        new THREE.CylinderGeometry(1.85, 2.0, 0.22, 36),
        new THREE.MeshStandardMaterial({ color: 0xd1fae5, roughness: 0.4 })
    );
    pad.position.y = -0.85;
    pad.receiveShadow = true;
    stage.add(pad);

    const aa = makeBattery3D({ bodyColor: 0x10b981, capColor: 0xfbbf24, radius: 0.46, height: 1.55 });
    aa.position.set(-0.62, 0.05, 0.15);
    aa.rotation.z = 0.08;
    stage.add(aa);

    const aaa = makeBattery3D({ bodyColor: 0x0ea5e9, capColor: 0xfbbf24, radius: 0.34, height: 1.25 });
    aaa.position.set(0.62, -0.08, 0.35);
    aaa.rotation.z = -0.12;
    stage.add(aaa);

    const phoneBat = new THREE.Mesh(
        new THREE.BoxGeometry(0.85, 1.35, 0.22),
        new THREE.MeshPhysicalMaterial({ color: 0x8b5cf6, roughness: 0.25, clearcoat: 0.8 })
    );
    phoneBat.position.set(0.05, -0.02, -0.65);
    phoneBat.rotation.y = 0.35;
    phoneBat.castShadow = true;
    stage.add(phoneBat);

    const clock = new THREE.Clock();
    function animate() {
        requestAnimationFrame(animate);
        const t = clock.getElapsedTime();
        aa.position.y = 0.08 + Math.sin(t * 2) * 0.08;
        aaa.position.y = -0.05 + Math.cos(t * 2.1) * 0.08;
        phoneBat.position.y = Math.sin(t * 1.7 + 1) * 0.07;
        controls.update();
        renderer.render(scene, camera);
    }
    animate();

    window.addEventListener('resize', () => {
        if (!container.clientWidth || !container.clientHeight) return;
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });
}

