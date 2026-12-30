import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

/**
 * GREEN POINT – Detailed Isometric 3D Eco-School Floating Island (Three.js)
 * Faithfully crafted after the eco-school island diorama:
 * - Curved 2-story timber & glass eco-school, rooftop gardens, framed solar arrays, 3 roof wind turbines
 * - Multi-layered rocky soil cliff with hanging vines, winding turquoise river & animated waterfall droplets
 * - Arched wooden footbridge with handrails, cobblestone paths, raised veggie plots (cabbages & carrots)
 * - Rounded glowing Green Point battery kiosk, bike rack & bicycles, pine & broadleaf trees, birds & butterflies
 */

function createRenderer(container) {
    const w = container.clientWidth || 440;
    const h = container.clientHeight || 380;
    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(w, h);
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.08;
    container.innerHTML = '';
    container.appendChild(renderer.domElement);
    return renderer;
}

function setupLighting(scene) {
    scene.add(new THREE.AmbientLight(0xf0fdf4, 0.75));

    const hemi = new THREE.HemisphereLight(0xe0f2fe, 0x7c4a27, 0.95);
    hemi.position.set(0, 12, 0);
    scene.add(hemi);

    const sun = new THREE.DirectionalLight(0xfffbeb, 1.9);
    sun.position.set(8, 13, 9);
    sun.castShadow = true;
    sun.shadow.mapSize.set(2048, 2048);
    sun.shadow.camera.near = 1;
    sun.shadow.camera.far = 35;
    const d = 6.5;
    sun.shadow.camera.left = -d;
    sun.shadow.camera.right = d;
    sun.shadow.camera.top = d;
    sun.shadow.camera.bottom = -d;
    sun.shadow.bias = -0.0008;
    scene.add(sun);

    const fill = new THREE.DirectionalLight(0x86efac, 0.65);
    fill.position.set(-8, 5, -6);
    scene.add(fill);
}

// Helper: Framed Solar Panel Array (zero z-fighting)
function createSolarArray(cols = 3, rows = 2, w = 1.15, d = 0.68) {
    const group = new THREE.Group();
    const frameMat = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.35, metalness: 0.3 });
    const cellMat = new THREE.MeshPhysicalMaterial({
        color: 0x1e40af,
        emissive: 0x0f172a,
        roughness: 0.15,
        metalness: 0.45,
        clearcoat: 0.9,
    });

    const base = new THREE.Mesh(new THREE.BoxGeometry(w, 0.045, d), frameMat);
    base.castShadow = true;
    group.add(base);

    const padX = w / cols;
    const padZ = d / rows;
    for (let cx = 0; cx < cols; cx++) {
        for (let cz = 0; cz < rows; cz++) {
            const cell = new THREE.Mesh(
                new THREE.BoxGeometry(padX - 0.045, 0.018, padZ - 0.045),
                cellMat
            );
            cell.position.set(-w / 2 + padX * (cx + 0.5), 0.028, -d / 2 + padZ * (cz + 0.5));
            group.add(cell);
        }
    }
    return group;
}

// Helper: Sleek White Wind Turbine
function createWindTurbine(scale = 1) {
    const group = new THREE.Group();
    const whiteMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.3, metalness: 0.12 });
    const hubMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.3 });

    const mast = new THREE.Mesh(new THREE.CylinderGeometry(0.032 * scale, 0.058 * scale, 1.18 * scale, 14), whiteMat);
    mast.position.y = 0.59 * scale;
    mast.castShadow = true;
    group.add(mast);

    const nacelle = new THREE.Mesh(new THREE.CapsuleGeometry(0.055 * scale, 0.1 * scale, 8, 12), hubMat);
    nacelle.rotation.x = Math.PI / 2;
    nacelle.position.set(0, 1.18 * scale, 0.02 * scale);
    group.add(nacelle);

    const rotor = new THREE.Group();
    rotor.position.set(0, 1.18 * scale, 0.1 * scale);
    const cone = new THREE.Mesh(new THREE.ConeGeometry(0.055 * scale, 0.12 * scale, 14), whiteMat);
    cone.rotation.x = Math.PI / 2;
    cone.position.z = 0.03 * scale;
    rotor.add(cone);

    for (let i = 0; i < 3; i++) {
        const arm = new THREE.Group();
        arm.rotation.z = (i * Math.PI * 2) / 3;
        const blade = new THREE.Mesh(new THREE.BoxGeometry(0.055 * scale, 0.54 * scale, 0.016 * scale), whiteMat);
        blade.position.y = 0.27 * scale;
        blade.rotation.y = 0.18;
        blade.castShadow = true;
        arm.add(blade);
        rotor.add(arm);
    }
    group.add(rotor);
    group.userData.rotor = rotor;
    return group;
}

// Helper: Curved Two-Story Timber & Glass Eco-School (matching Image 2)
function createEcoSchool() {
    const school = new THREE.Group();

    const creamWall = new THREE.MeshStandardMaterial({ color: 0xf5efe0, roughness: 0.65 });
    const warmWood = new THREE.MeshStandardMaterial({ color: 0xc2854c, roughness: 0.55 });
    const darkWood = new THREE.MeshStandardMaterial({ color: 0x8c5828, roughness: 0.65 });
    const glassMat = new THREE.MeshPhysicalMaterial({
        color: 0x7dd3fc,
        roughness: 0.1,
        metalness: 0.15,
        transmission: 0.25,
        clearcoat: 0.9,
    });
    const doorGreen = new THREE.MeshStandardMaterial({ color: 0x4d9c68, roughness: 0.45 });
    const stoneMat = new THREE.MeshStandardMaterial({ color: 0xd6d3d1, roughness: 0.8 });
    const leafMat = new THREE.MeshStandardMaterial({ color: 0x4ade80, roughness: 0.55 });

    // Central Entry Hall
    const centerBox = new THREE.Mesh(new THREE.BoxGeometry(1.1, 0.95, 1.05), creamWall);
    centerBox.position.set(0, 0.48, -0.05);
    centerBox.castShadow = true;
    centerBox.receiveShadow = true;
    school.add(centerBox);

    // Arched Green Door + Wood Frame + Steps
    const doorFrame = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.54, 0.08), warmWood);
    doorFrame.position.set(0, 0.31, 0.48);
    school.add(doorFrame);

    const door = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.48, 0.1), doorGreen);
    door.position.set(0, 0.29, 0.49);
    school.add(door);

    const step1 = new THREE.Mesh(new THREE.BoxGeometry(0.54, 0.07, 0.26), stoneMat);
    step1.position.set(0, 0.035, 0.58);
    school.add(step1);

    // Left & Right Curved Panoramic Wings (like Image 2's rounded classroom wings)
    [-0.82, 0.82].forEach((xPos, idx) => {
        const wing = new THREE.Group();
        wing.position.set(xPos, 0, 0.12);

        const baseCyl = new THREE.Mesh(new THREE.CylinderGeometry(0.62, 0.62, 0.24, 24), creamWall);
        baseCyl.position.y = 0.12;
        baseCyl.castShadow = true;
        baseCyl.receiveShadow = true;
        wing.add(baseCyl);

        const glassCyl = new THREE.Mesh(new THREE.CylinderGeometry(0.605, 0.605, 0.44, 24), glassMat);
        glassCyl.position.y = 0.44;
        wing.add(glassCyl);

        // Wooden window vertical mullions
        for (let a = 0; a < 8; a++) {
            const ang = (a / 8) * Math.PI * 2;
            const bar = new THREE.Mesh(new THREE.BoxGeometry(0.035, 0.45, 0.04), warmWood);
            bar.position.set(Math.cos(ang) * 0.605, 0.44, Math.sin(ang) * 0.605);
            bar.rotation.y = -ang;
            wing.add(bar);
        }

        const topFascia = new THREE.Mesh(new THREE.CylinderGeometry(0.65, 0.63, 0.16, 24), warmWood);
        topFascia.position.y = 0.74;
        topFascia.castShadow = true;
        wing.add(topFascia);

        const roofDeck = new THREE.Mesh(new THREE.CylinderGeometry(0.61, 0.61, 0.05, 24), creamWall);
        roofDeck.position.y = 0.83;
        wing.add(roofDeck);

        // Flower planter box in front of wing
        const planter = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.14, 0.18), darkWood);
        planter.position.set(idx === 0 ? 0.25 : -0.25, 0.09, 0.58);
        wing.add(planter);
        for (let b = -1; b <= 1; b++) {
            const bush = new THREE.Mesh(new THREE.SphereGeometry(0.08, 10, 10), leafMat);
            bush.position.set((idx === 0 ? 0.25 : -0.25) + b * 0.12, 0.2, 0.58);
            wing.add(bush);
        }

        school.add(wing);
    });

    // Left Wing Rooftop Terrace Railing + Rooftop Veggie Planter
    for (let i = 0; i < 7; i++) {
        const ang = Math.PI * 0.35 + (i / 6) * Math.PI * 1.1;
        const post = new THREE.Mesh(new THREE.CylinderGeometry(0.02, 0.02, 0.2, 8), darkWood);
        post.position.set(-0.82 + Math.cos(ang) * 0.56, 0.94, 0.12 + Math.sin(ang) * 0.56);
        school.add(post);
    }
    const railArc = new THREE.Mesh(
        new THREE.TorusGeometry(0.56, 0.022, 8, 24, Math.PI * 1.15),
        warmWood
    );
    railArc.rotation.x = Math.PI / 2;
    railArc.rotation.z = Math.PI * 0.32;
    railArc.position.set(-0.82, 1.03, 0.12);
    school.add(railArc);

    // Right Wing Rooftop Solar Panel + Garden Planter
    const rightSolar = createSolarArray(3, 1, 0.78, 0.42);
    rightSolar.position.set(0.84, 0.92, 0.22);
    rightSolar.rotation.x = 0.24;
    rightSolar.rotation.y = -0.18;
    school.add(rightSolar);

    const roofPlanter = new THREE.Mesh(new THREE.BoxGeometry(0.55, 0.1, 0.28), darkWood);
    roofPlanter.position.set(0.68, 0.89, -0.2);
    school.add(roofPlanter);
    for (let p = -1; p <= 1; p++) {
        const sprout = new THREE.Mesh(new THREE.DodecahedronGeometry(0.09, 1), leafMat);
        sprout.position.set(0.68 + p * 0.15, 0.98, -0.2);
        school.add(sprout);
    }

    // Upper Second-Story Loft with Sloped Timber Roof & Large Solar Array
    const loft = new THREE.Mesh(new THREE.BoxGeometry(1.18, 0.62, 0.92), creamWall);
    loft.position.set(-0.05, 1.18, -0.12);
    loft.castShadow = true;
    school.add(loft);

    const loftWindow = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.34, 0.05), glassMat);
    loftWindow.position.set(-0.22, 1.16, 0.35);
    school.add(loftWindow);

    // Sloped Roof Slab over Loft
    const mainRoof = new THREE.Mesh(new THREE.BoxGeometry(1.36, 0.1, 1.12), warmWood);
    mainRoof.position.set(-0.02, 1.54, -0.1);
    mainRoof.rotation.z = -0.18;
    mainRoof.rotation.x = 0.14;
    mainRoof.castShadow = true;
    school.add(mainRoof);

    // Main Rooftop Solar Panel Grid (mounted cleanly ABOVE roof slab)
    const upperSolar = createSolarArray(3, 2, 0.88, 0.66);
    upperSolar.position.set(0.14, 1.62, -0.06);
    upperSolar.rotation.z = -0.18;
    upperSolar.rotation.x = 0.14;
    school.add(upperSolar);

    // Rooftop Green Garden Box on upper roof left side
    const topGarden = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.08, 0.65), darkWood);
    topGarden.position.set(-0.46, 1.66, -0.12);
    topGarden.rotation.z = -0.18;
    topGarden.rotation.x = 0.14;
    school.add(topGarden);
    for (let g = -1; g <= 1; g++) {
        const gp = new THREE.Mesh(new THREE.SphereGeometry(0.085, 10, 10), leafMat);
        gp.position.set(-0.46, 1.73, -0.12 + g * 0.18);
        school.add(gp);
    }

    return school;
}

// Helper: Broadleaf Fluffy Tree (multi-sphere clay canopy + warm trunk)
function createBroadleafTree(scale = 1, leafHex = 0x56ab49) {
    const group = new THREE.Group();
    const trunkMat = new THREE.MeshStandardMaterial({ color: 0x7c4d2b, roughness: 0.82 });
    const leafMat = new THREE.MeshStandardMaterial({ color: leafHex, roughness: 0.58 });

    const trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.09 * scale, 0.16 * scale, 0.72 * scale, 10), trunkMat);
    trunk.position.y = 0.35 * scale;
    trunk.castShadow = true;
    group.add(trunk);

    const crowns = [
        [0, 0.92, 0, 0.42],
        [-0.25, 0.78, 0.15, 0.31],
        [0.26, 0.8, -0.12, 0.32],
        [0.08, 0.82, 0.24, 0.29],
        [-0.12, 0.82, -0.22, 0.28],
        [0.02, 1.18, 0.02, 0.3],
    ];
    crowns.forEach(([x, y, z, r]) => {
        const puff = new THREE.Mesh(new THREE.SphereGeometry(r * scale, 16, 16), leafMat);
        puff.position.set(x * scale, y * scale, z * scale);
        puff.castShadow = true;
        puff.receiveShadow = true;
        group.add(puff);
    });
    return group;
}

// Helper: Layered Conifer / Pine Tree (like behind the school in Image 2)
function createPineTree(scale = 1) {
    const group = new THREE.Group();
    const trunkMat = new THREE.MeshStandardMaterial({ color: 0x6e4223, roughness: 0.85 });
    const pineMat = new THREE.MeshStandardMaterial({ color: 0x3d8b40, roughness: 0.6 });

    const trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.08 * scale, 0.13 * scale, 0.55 * scale, 10), trunkMat);
    trunk.position.y = 0.27 * scale;
    group.add(trunk);

    [
        [0.62, 0.48, 0.55],
        [0.95, 0.4, 0.5],
        [1.24, 0.3, 0.45],
    ].forEach(([y, r, h]) => {
        const tier = new THREE.Mesh(new THREE.ConeGeometry(r * scale, h * scale, 16), pineMat);
        tier.position.y = y * scale;
        tier.castShadow = true;
        group.add(tier);
    });
    return group;
}

// Helper: Arched Wooden Bridge with Handrails & Balusters
function createArchedBridge() {
    const bridge = new THREE.Group();
    const plankMat = new THREE.MeshStandardMaterial({ color: 0xc48246, roughness: 0.7 });
    const railMat = new THREE.MeshStandardMaterial({ color: 0x9a5e2a, roughness: 0.65 });

    const numPlanks = 9;
    for (let i = 0; i < numPlanks; i++) {
        const u = i / (numPlanks - 1) - 0.5; // -0.5 .. 0.5
        const x = u * 1.05;
        const y = Math.cos(u * Math.PI) * 0.16;
        const plank = new THREE.Mesh(new THREE.BoxGeometry(0.11, 0.04, 0.52), plankMat);
        plank.position.set(x, y, 0);
        plank.rotation.z = -Math.sin(u * Math.PI) * 0.28;
        plank.castShadow = true;
        bridge.add(plank);

        if (i % 2 === 0) {
            [-0.23, 0.23].forEach((zSide) => {
                const post = new THREE.Mesh(new THREE.CylinderGeometry(0.02, 0.02, 0.22, 8), railMat);
                post.position.set(x, y + 0.11, zSide);
                bridge.add(post);
            });
        }
    }

    // Top curved handrails
    [-0.23, 0.23].forEach((zSide) => {
        for (let s = 0; s < 8; s++) {
            const u1 = s / 8 - 0.5;
            const u2 = (s + 1) / 8 - 0.5;
            const x1 = u1 * 1.05, y1 = Math.cos(u1 * Math.PI) * 0.16 + 0.21;
            const x2 = u2 * 1.05, y2 = Math.cos(u2 * Math.PI) * 0.16 + 0.21;
            const len = Math.hypot(x2 - x1, y2 - y1);
            const seg = new THREE.Mesh(new THREE.BoxGeometry(len + 0.02, 0.03, 0.03), railMat);
            seg.position.set((x1 + x2) / 2, (y1 + y2) / 2, zSide);
            seg.rotation.z = Math.atan2(y2 - y1, x2 - x1);
            bridge.add(seg);
        }
    });

    return bridge;
}

// Helper: Glowing Rounded Green Battery Recycling Kiosk (front-right in Image 2)
function createBatteryKiosk() {
    const kiosk = new THREE.Group();
    const bodyMat = new THREE.MeshPhysicalMaterial({
        color: 0x38a169,
        roughness: 0.28,
        clearcoat: 0.7,
    });
    const trimMat = new THREE.MeshStandardMaterial({ color: 0x86efac, roughness: 0.35 });
    const glowMat = new THREE.MeshStandardMaterial({
        color: 0xdcfce7,
        emissive: 0x4ade80,
        emissiveIntensity: 1.25,
        roughness: 0.2,
    });

    const box = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.68, 0.42), bodyMat);
    box.position.y = 0.34;
    box.castShadow = true;
    kiosk.add(box);

    const cap = new THREE.Mesh(new THREE.CylinderGeometry(0.23, 0.23, 0.42, 20, 1, false, 0, Math.PI), bodyMat);
    cap.rotation.z = Math.PI / 2;
    cap.rotation.y = Math.PI / 2;
    cap.position.y = 0.68;
    cap.castShadow = true;
    kiosk.add(cap);

    // Glowing front eco panel
    const panelFrame = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.42, 0.04), trimMat);
    panelFrame.position.set(0, 0.38, 0.21);
    kiosk.add(panelFrame);

    const screen = new THREE.Mesh(new THREE.BoxGeometry(0.25, 0.34, 0.05), glowMat);
    screen.position.set(0, 0.38, 0.215);
    kiosk.add(screen);

    kiosk.userData.screen = screen;
    return kiosk;
}

// Helper: Raised Vegetable Garden Beds (front-left in Image 2)
function createVeggieGarden() {
    const garden = new THREE.Group();
    const soilMat = new THREE.MeshStandardMaterial({ color: 0x6b4423, roughness: 0.92 });
    const cabbageMat = new THREE.MeshStandardMaterial({ color: 0x65a30d, roughness: 0.55 });
    const carrotMat = new THREE.MeshStandardMaterial({ color: 0xf97316, roughness: 0.5 });
    const topLeaf = new THREE.MeshStandardMaterial({ color: 0x22c55e, roughness: 0.5 });

    const offsets = [
        [-0.28, -0.22, 'cabbage'],
        [0.28, -0.22, 'cabbage'],
        [-0.28, 0.22, 'carrot'],
        [0.28, 0.22, 'cabbage'],
    ];

    offsets.forEach(([ox, oz, crop]) => {
        const bed = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.06, 0.34), soilMat);
        bed.position.set(ox, 0.03, oz);
        bed.receiveShadow = true;
        garden.add(bed);

        for (let r = -1; r <= 1; r += 2) {
            for (let c = -1; c <= 1; c++) {
                if (crop === 'cabbage') {
                    const cab = new THREE.Mesh(new THREE.SphereGeometry(0.065, 10, 10), cabbageMat);
                    cab.position.set(ox + c * 0.13, 0.09, oz + r * 0.08);
                    cab.castShadow = true;
                    garden.add(cab);
                } else {
                    const car = new THREE.Mesh(new THREE.ConeGeometry(0.035, 0.09, 8), carrotMat);
                    car.rotation.x = Math.PI;
                    car.position.set(ox + c * 0.13, 0.07, oz + r * 0.08);
                    garden.add(car);
                    const tuft = new THREE.Mesh(new THREE.SphereGeometry(0.04, 8, 8), topLeaf);
                    tuft.position.set(ox + c * 0.13, 0.11, oz + r * 0.08);
                    garden.add(tuft);
                }
            }
        }
    });

    return garden;
}

// Helper: Tiny Stylized Bicycle Rack + Colorful Bikes
function createBikeStation() {
    const group = new THREE.Group();
    const metalMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, metalness: 0.6, roughness: 0.3 });
    const wheelMat = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.7 });
    const colors = [0x0ea5e9, 0xf59e0b, 0x10b981];

    colors.forEach((col, i) => {
        const x = (i - 1) * 0.22;
        const loop = new THREE.Mesh(new THREE.TorusGeometry(0.11, 0.015, 8, 16, Math.PI), metalMat);
        loop.position.set(x + 0.09, 0.11, 0);
        loop.rotation.y = Math.PI / 2;
        group.add(loop);

        const bike = new THREE.Group();
        bike.position.set(x, 0, 0.04);
        const w1 = new THREE.Mesh(new THREE.TorusGeometry(0.08, 0.018, 8, 16), wheelMat);
        w1.position.set(0, 0.09, -0.11);
        w1.rotation.y = Math.PI / 2;
        bike.add(w1);

        const w2 = w1.clone();
        w2.position.z = 0.11;
        bike.add(w2);

        const frame = new THREE.Mesh(
            new THREE.BoxGeometry(0.025, 0.11, 0.2),
            new THREE.MeshStandardMaterial({ color: col, roughness: 0.4 })
        );
        frame.position.set(0, 0.14, 0);
        bike.add(frame);
        group.add(bike);
    });
    return group;
}

// Helper: Flapping Butterfly / Bird
function createButterfly(colorHex = 0xf472b6) {
    const b = new THREE.Group();
    const wingMat = new THREE.MeshStandardMaterial({
        color: colorHex,
        side: THREE.DoubleSide,
        roughness: 0.4,
    });
    const lWing = new THREE.Mesh(new THREE.CircleGeometry(0.085, 10), wingMat);
    lWing.position.x = -0.06;
    lWing.scale.set(1, 1.3, 1);
    const rWing = lWing.clone();
    rWing.position.x = 0.06;

    const lwWrap = new THREE.Group();
    lwWrap.add(lWing);
    const rwWrap = new THREE.Group();
    rwWrap.add(rWing);

    b.add(lwWrap, rwWrap);
    b.userData.lw = lwWrap;
    b.userData.rw = rwWrap;
    return b;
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
        return;
    }

    const scene = new THREE.Scene();
    const w = container.clientWidth || 440;
    const h = container.clientHeight || 380;
    const camera = new THREE.PerspectiveCamera(34, w / h, 0.1, 100);
    // Framed with generous margin so the ENTIRE floating island fits cleanly!
    camera.position.set(6.8, 5.6, 8.2);

    setupLighting(scene);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.target.set(0, 0.15, 0);
    controls.enableDamping = true;
    controls.dampingFactor = 0.06;
    controls.enableZoom = false;
    controls.enablePan = false;
    controls.autoRotate = true;
    controls.autoRotateSpeed = 0.85;
    controls.minPolarAngle = Math.PI * 0.22;
    controls.maxPolarAngle = Math.PI * 0.45;

    const island = new THREE.Group();
    scene.add(island);

    // === MULTI-LAYERED TERRACED CLIFF & LUSH MEADOW ===
    const meadowMat = new THREE.MeshStandardMaterial({ color: 0x7ac74f, roughness: 0.68 });
    const rimGrassMat = new THREE.MeshStandardMaterial({ color: 0x62b33b, roughness: 0.72 });

    const meadow = new THREE.Mesh(new THREE.CylinderGeometry(3.05, 3.12, 0.28, 40), meadowMat);
    meadow.position.y = 0.02;
    meadow.receiveShadow = true;
    island.add(meadow);

    const grassLip = new THREE.Mesh(new THREE.TorusGeometry(3.04, 0.14, 12, 40), rimGrassMat);
    grassLip.rotation.x = Math.PI / 2;
    grassLip.position.y = 0.04;
    grassLip.receiveShadow = true;
    island.add(grassLip);

    // Sculpted 3-tier earthen cliff tapering downward (like Image 2)
    const cliffLayers = [
        { rTop: 2.98, rBot: 2.45, h: 0.55, y: -0.35, color: 0x9c6639 },
        { rTop: 2.48, rBot: 1.65, h: 0.62, y: -0.88, color: 0x7f4f28 },
        { rTop: 1.68, rBot: 0.42, h: 0.65, y: -1.42, color: 0x633b1c },
    ];
    cliffLayers.forEach((cl, idx) => {
        const geo = new THREE.CylinderGeometry(cl.rTop, cl.rBot, cl.h, 18, 2);
        const pos = geo.attributes.position;
        for (let i = 0; i < pos.count; i++) {
            const ang = Math.atan2(pos.getZ(i), pos.getX(i));
            const jitter = 0.92 + Math.sin(ang * 5 + idx * 2) * 0.08 + Math.cos(ang * 3) * 0.05;
            pos.setX(i, pos.getX(i) * jitter);
            pos.setZ(i, pos.getZ(i) * jitter);
        }
        geo.computeVertexNormals();
        const mesh = new THREE.Mesh(
            geo,
            new THREE.MeshStandardMaterial({ color: cl.color, roughness: 0.9, flatShading: true })
        );
        mesh.position.y = cl.y;
        mesh.castShadow = true;
        mesh.receiveShadow = true;
        island.add(mesh);
    });

    // Hanging Green Vines around the cliff edge
    const vineMat = new THREE.MeshStandardMaterial({ color: 0x4d9c3f, roughness: 0.7 });
    for (let v = 0; v < 16; v++) {
        const ang = (v / 16) * Math.PI * 2;
        const vLen = 0.35 + (v % 3) * 0.22;
        const vine = new THREE.Mesh(new THREE.ConeGeometry(0.08, vLen, 6), vineMat);
        vine.rotation.x = Math.PI;
        vine.position.set(Math.cos(ang) * 2.98, -0.12 - vLen / 2, Math.sin(ang) * 2.98);
        island.add(vine);
    }

    // Soft grassy rolling mounds
    const mound1 = new THREE.Mesh(new THREE.SphereGeometry(0.68, 18, 14), meadowMat);
    mound1.scale.set(1.2, 0.32, 0.95);
    mound1.position.set(0.25, 0.14, 1.85);
    mound1.receiveShadow = true;
    island.add(mound1);

    // === WINDING RIVER & ANIMATED WATERFALL ===
    const waterMat = new THREE.MeshPhysicalMaterial({
        color: 0x38bdf8,
        roughness: 0.12,
        metalness: 0.05,
        clearcoat: 0.95,
        transparent: true,
        opacity: 0.9,
    });
    const riverPts = [
        new THREE.Vector3(-2.45, 0.16, -0.75),
        new THREE.Vector3(-1.35, 0.16, -0.15),
        new THREE.Vector3(-0.35, 0.16, 0.55),
        new THREE.Vector3(0.55, 0.16, 1.45),
        new THREE.Vector3(1.18, 0.15, 2.75),
    ];
    const riverCurve = new THREE.CatmullRomCurve3(riverPts);
    const riverGeo = new THREE.TubeGeometry(riverCurve, 36, 0.34, 12, false);
    riverGeo.scale(1, 0.14, 1);
    const riverMesh = new THREE.Mesh(riverGeo, waterMat);
    riverMesh.position.y = 0.14;
    island.add(riverMesh);

    // Waterfall sheet cascading off front-right edge
    const fallGroup = new THREE.Group();
    fallGroup.position.set(1.18, -0.58, 2.82);
    fallGroup.rotation.y = 0.38;
    const fallSheet = new THREE.Mesh(new THREE.BoxGeometry(0.62, 1.48, 0.1), waterMat);
    fallGroup.add(fallSheet);

    // Animated waterfall foam & falling droplets
    const foamMat = new THREE.MeshStandardMaterial({ color: 0xf0f9ff, roughness: 0.3 });
    const droplets = [];
    for (let d = 0; d < 14; d++) {
        const drop = new THREE.Mesh(new THREE.SphereGeometry(0.055 + (d % 3) * 0.02, 10, 10), d % 2 === 0 ? foamMat : waterMat);
        drop.position.set(((d % 5) - 2) * 0.12, 0.7 - (d / 14) * 1.9, 0.06);
        drop.userData.phase = d / 14;
        fallGroup.add(drop);
        droplets.push(drop);
    }
    island.add(fallGroup);

    // Cobblestone Sandy Pathways
    const pathMat = new THREE.MeshStandardMaterial({ color: 0xe7cba9, roughness: 0.85 });
    const pathPts = [
        new THREE.Vector3(-0.15, 0.17, -0.2),
        new THREE.Vector3(0.05, 0.17, 0.42),
        new THREE.Vector3(-0.45, 0.17, 0.92),
        new THREE.Vector3(-0.75, 0.17, 1.85),
    ];
    const pathGeo = new THREE.TubeGeometry(new THREE.CatmullRomCurve3(pathPts), 24, 0.24, 8, false);
    pathGeo.scale(1, 0.06, 1);
    const pathMesh = new THREE.Mesh(pathGeo, pathMat);
    pathMesh.position.y = 0.16;
    island.add(pathMesh);

    const kioskPathGeo = new THREE.TubeGeometry(
        new THREE.CatmullRomCurve3([
            new THREE.Vector3(0.02, 0.17, 0.35),
            new THREE.Vector3(0.85, 0.17, 0.65),
            new THREE.Vector3(1.65, 0.17, 1.15),
        ]),
        16,
        0.2,
        8,
        false
    );
    kioskPathGeo.scale(1, 0.06, 1);
    const kioskPath = new THREE.Mesh(kioskPathGeo, pathMat);
    kioskPath.position.y = 0.16;
    island.add(kioskPath);

    // === ARCHED WOODEN FOOTBRIDGE ===
    const bridge = createArchedBridge();
    bridge.position.set(-0.22, 0.18, 0.72);
    bridge.rotation.y = -0.65;
    island.add(bridge);

    // === CURVED TWO-STORY ECO-SCHOOL + 3 WIND TURBINES ===
    const school = createEcoSchool();
    school.position.set(0.08, 0.16, -0.95);
    school.rotation.y = -0.18;
    island.add(school);

    const turbines = [];
    [
        [-0.85, 1.0, -0.82, 0.78],
        [0.08, 1.72, -1.25, 0.72],
        [1.18, 0.98, -0.92, 0.75],
    ].forEach(([tx, ty, tz, sc]) => {
        const tb = createWindTurbine(sc);
        tb.position.set(tx, ty, tz);
        island.add(tb);
        turbines.push(tb);
    });

    // === VEGETABLE GARDEN (Front-Left) ===
    const garden = createVeggieGarden();
    garden.position.set(-1.45, 0.16, 1.05);
    garden.rotation.y = 0.25;
    island.add(garden);

    // === GREEN BATTERY KIOSK & BICYCLES (Front-Right) ===
    const kiosk = createBatteryKiosk();
    kiosk.position.set(1.85, 0.16, 1.15);
    kiosk.rotation.y = -0.45;
    island.add(kiosk);

    const bikes = createBikeStation();
    bikes.position.set(1.22, 0.16, 0.85);
    bikes.rotation.y = -0.45;
    island.add(bikes);

    // === TREES & FLOWERING BUSHES (Balanced around perimeter like Image 2) ===
    const tFrontLeft = createBroadleafTree(0.95, 0x5ab546);
    tFrontLeft.position.set(-2.28, 0.16, 0.35);
    island.add(tFrontLeft);

    const tCenterFront = createBroadleafTree(0.75, 0x6ac454);
    tCenterFront.position.set(0.32, 0.22, 1.65);
    island.add(tCenterFront);

    const tRight = createBroadleafTree(0.88, 0x52a842);
    tRight.position.set(2.35, 0.16, 0.32);
    island.add(tRight);

    const pineLeft = createPineTree(0.98);
    pineLeft.position.set(-1.72, 0.16, -1.55);
    island.add(pineLeft);

    const pineRight = createPineTree(0.88);
    pineRight.position.set(1.75, 0.16, -1.42);
    island.add(pineRight);

    // Small round sapling & flower bushes
    const flowerColors = [0xf472b6, 0xfacc15, 0xfb7185];
    [
        [-1.15, 2.05],
        [-2.05, 0.95],
        [2.15, 0.95],
        [0.65, 2.15],
        [-1.4, -0.95],
    ].forEach(([bx, bz], idx) => {
        const bush = new THREE.Mesh(
            new THREE.SphereGeometry(0.18, 12, 12),
            new THREE.MeshStandardMaterial({ color: 0x4ade80, roughness: 0.6 })
        );
        bush.position.set(bx, 0.26, bz);
        bush.castShadow = true;
        island.add(bush);

        const dot = new THREE.Mesh(
            new THREE.SphereGeometry(0.045, 8, 8),
            new THREE.MeshStandardMaterial({ color: flowerColors[idx % 3] })
        );
        dot.position.set(bx + 0.08, 0.38, bz + 0.08);
        island.add(dot);
    });

    // === ANIMATED BUTTERFLIES & FLOATING GLOWING LEAVES ===
    const bf1 = createButterfly(0xf472b6); // Pink butterfly
    const bf2 = createButterfly(0xfbbf24); // Yellow butterfly
    const bf3 = createButterfly(0x38bdf8); // Bluebird-colored flyer
    island.add(bf1, bf2, bf3);

    // Floating 3D Leaf & Sparkle Orbs
    const floatingLeaves = [];
    const leafGeo = new THREE.ConeGeometry(0.09, 0.22, 4);
    leafGeo.scale(1, 1, 0.35);
    const glowLeafMat = new THREE.MeshStandardMaterial({
        color: 0x86efac,
        emissive: 0x22c55e,
        emissiveIntensity: 0.5,
        roughness: 0.3,
    });
    for (let l = 0; l < 8; l++) {
        const lf = new THREE.Mesh(leafGeo, glowLeafMat);
        const ang = (l / 8) * Math.PI * 2;
        lf.userData = { ang, rad: 2.3 + (l % 3) * 0.45, baseY: 1.5 + (l % 4) * 0.45 };
        island.add(lf);
        floatingLeaves.push(lf);
    }

    let pulse = 0;
    renderer.domElement.addEventListener('pointerdown', () => {
        pulse = 1.0;
    });

    const clock = new THREE.Clock();
    function animate() {
        requestAnimationFrame(animate);
        const t = clock.getElapsedTime();
        pulse = Math.max(0, pulse - 0.02);

        // Smooth gentle island hover
        island.position.y = Math.sin(t * 1.3) * 0.1;

        // Spin roof wind turbines
        const speed = 0.045 + pulse * 0.12;
        turbines.forEach((tb, i) => {
            tb.userData.rotor.rotation.z -= speed * (1 + i * 0.1);
        });

        // Animate waterfall droplets cascading down
        droplets.forEach((drop) => {
            const p = (drop.userData.phase + t * 0.75) % 1;
            drop.position.y = 0.72 - p * 1.85;
            const s = p > 0.85 ? (1 - p) * 6 : 1;
            drop.scale.setScalar(Math.max(0.2, s));
        });

        // Pulse kiosk glowing screen
        kiosk.userData.screen.material.emissiveIntensity = 0.95 + Math.sin(t * 3) * 0.35 + pulse;

        // Flapping butterflies orbiting gently
        [bf1, bf2, bf3].forEach((bf, idx) => {
            const flap = Math.sin(t * 16 + idx) * 0.75;
            bf.userData.lw.rotation.y = flap;
            bf.userData.rw.rotation.y = -flap;
            const a = t * (0.45 + idx * 0.1) + idx * 2.1;
            const r = 2.25 + Math.sin(t + idx) * 0.35;
            bf.position.set(Math.cos(a) * r, 1.35 + idx * 0.35 + Math.sin(t * 2.5 + idx) * 0.18, Math.sin(a) * r);
            bf.rotation.y = -a;
        });

        // Floating glowing eco leaves
        floatingLeaves.forEach((lf, idx) => {
            const a = lf.userData.ang + t * 0.25;
            lf.position.set(
                Math.cos(a) * lf.userData.rad,
                lf.userData.baseY + Math.sin(t * 1.8 + idx) * 0.16,
                Math.sin(a) * lf.userData.rad
            );
            lf.rotation.z = Math.sin(t + idx) * 0.5;
            lf.rotation.y = a;
        });

        controls.update();
        renderer.render(scene, camera);
    }
    animate();

    const onResize = () => {
        const nw = container.clientWidth;
        const nh = container.clientHeight;
        if (!nw || !nh) return;
        camera.aspect = nw / nh;
        camera.updateProjectionMatrix();
        renderer.setSize(nw, nh);
    };
    window.addEventListener('resize', onResize);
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
    const w = container.clientWidth || 320;
    const h = container.clientHeight || 240;
    const camera = new THREE.PerspectiveCamera(35, w / h, 0.1, 50);
    camera.position.set(0, 2.4, 5.8);

    setupLighting(scene);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.enableZoom = false;
    controls.enablePan = false;
    controls.autoRotate = true;
    controls.autoRotateSpeed = 1.6;

    const stage = new THREE.Group();
    scene.add(stage);

    const pad = new THREE.Mesh(
        new THREE.CylinderGeometry(1.85, 2.0, 0.22, 36),
        new THREE.MeshStandardMaterial({ color: 0xa7f3d0, roughness: 0.45 })
    );
    pad.position.y = -0.9;
    pad.receiveShadow = true;
    stage.add(pad);

    const makeBat = (col, r, ht) => {
        const g = new THREE.Group();
        const body = new THREE.Mesh(
            new THREE.CylinderGeometry(r, r, ht * 0.78, 28),
            new THREE.MeshPhysicalMaterial({ color: col, roughness: 0.2, clearcoat: 0.85 })
        );
        body.castShadow = true;
        g.add(body);
        const cap = new THREE.Mesh(
            new THREE.CylinderGeometry(r * 0.98, r, ht * 0.2, 28),
            new THREE.MeshStandardMaterial({ color: 0xfbbf24, metalness: 0.65, roughness: 0.25 })
        );
        cap.position.y = ht * 0.49;
        g.add(cap);
        const tip = new THREE.Mesh(
            new THREE.CylinderGeometry(r * 0.35, r * 0.35, ht * 0.12, 18),
            new THREE.MeshStandardMaterial({ color: 0xfbbf24, metalness: 0.7, roughness: 0.25 })
        );
        tip.position.y = ht * 0.64;
        g.add(tip);
        return g;
    };

    const aa = makeBat(0x10b981, 0.44, 1.48);
    aa.position.set(-0.62, 0.02, 0.15);
    aa.rotation.z = 0.08;
    stage.add(aa);

    const aaa = makeBat(0x0ea5e9, 0.33, 1.2);
    aaa.position.set(0.62, -0.1, 0.32);
    aaa.rotation.z = -0.12;
    stage.add(aaa);

    const phoneBat = new THREE.Mesh(
        new THREE.BoxGeometry(0.82, 1.3, 0.2),
        new THREE.MeshPhysicalMaterial({ color: 0x8b5cf6, roughness: 0.25, clearcoat: 0.8 })
    );
    phoneBat.position.set(0.05, -0.05, -0.62);
    phoneBat.rotation.y = 0.35;
    phoneBat.castShadow = true;
    stage.add(phoneBat);

    const clock = new THREE.Clock();
    function animate() {
        requestAnimationFrame(animate);
        const t = clock.getElapsedTime();
        aa.position.y = 0.05 + Math.sin(t * 2) * 0.07;
        aaa.position.y = -0.08 + Math.cos(t * 2.1) * 0.07;
        phoneBat.position.y = -0.02 + Math.sin(t * 1.7 + 1) * 0.06;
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
