import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

/**
 * Full-Viewport Open Three.js Stage with Concave ("Cekung") 3D QuickSort Arc.
 * Uses camera.setViewOffset on desktop so the 3D arc sits cleanly in the right half
 * while the canvas spans 100vw x 100dvh with zero clipping seam.
 */
class QuickSortStageController {
    constructor() {
        this.container = document.getElementById('rk-stage');
        this.canvas = document.getElementById('rk-stage-canvas');
        this.statusEl = document.getElementById('rk-stage-status');
        if (!this.container || !this.canvas) return;

        this.reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.theme = document.documentElement.dataset.stTheme === 'dark' ? 'dark' : 'light';

        this.barCount = 24;
        this.arcRadius = 4.9;
        this.bars = [];
        this.values = [];
        this.targetValues = [];
        this.barStates = [];
        this.sortSteps = [];
        this.stepCursor = 0;
        this.stepAccumulator = 0;
        this.isAnimatingSort = false;
        this.isUserInteracting = false;

        this.benchGroup = null;
        this.arcGroup = new THREE.Group();
        this.floorArcMats = [];
        this.rippleRings = [];
        this.clock = new THREE.Clock();

        this.initThree();
        this.buildEnvironment();
        this.buildBars();
        this.applyScenario('random', 'desc', true);
        this.bindEvents();
        this.applyThemeColors();

        this.canvas.dataset.state = 'ready';
        this.animate();
    }

    getContainerSize() {
        const rect = this.container.getBoundingClientRect();
        return {
            width: Math.max(280, Math.floor(rect.width)),
            height: Math.max(280, Math.floor(rect.height)),
        };
    }

    updateCameraProjection(width, height) {
        this.camera.aspect = width / height;
        if (window.innerWidth >= 1024) {
            // Shift optical center to the open right half (~74% viewport width) without clipping
            this.camera.setViewOffset(width, height, -0.24 * width, 0, width, height);
        } else {
            this.camera.clearViewOffset();
        }
        this.camera.updateProjectionMatrix();
    }

    initThree() {
        this.scene = new THREE.Scene();

        const { width, height } = this.getContainerSize();

        this.camera = new THREE.PerspectiveCamera(40, width / height, 0.1, 140);
        this.defaultCamPos = new THREE.Vector3(0.8, 5.4, 13.8);
        this.defaultTarget = new THREE.Vector3(0, 1.7, 0.4);
        this.camera.position.copy(this.defaultCamPos);
        this.updateCameraProjection(width, height);

        this.renderer = new THREE.WebGLRenderer({
            canvas: this.canvas,
            antialias: true,
            alpha: true,
            powerPreference: 'high-performance',
        });
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        this.renderer.setSize(width, height, false);
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.12;

        this.controls = new OrbitControls(this.camera, this.canvas);
        this.controls.enableDamping = true;
        this.controls.dampingFactor = 0.07;
        this.controls.enablePan = false;
        this.controls.minDistance = 8.5;
        this.controls.maxDistance = 24;
        this.controls.maxPolarAngle = Math.PI * 0.47;
        this.controls.target.copy(this.defaultTarget);
        this.controls.update();

        this.controls.addEventListener('start', () => {
            this.isUserInteracting = true;
        });
        this.controls.addEventListener('end', () => {
            this.isUserInteracting = false;
        });
    }

    getConcavePosition(t, radiusOffset = 0) {
        // Concave crescent ("cekung"): center dips back (-Z), wings curve forward (+Z)
        const angleSpan = Math.PI * 0.86;
        const theta = (t - 0.5) * angleSpan;
        const r = this.arcRadius + radiusOffset;
        const x = Math.sin(theta) * r;
        const z = -Math.cos(theta) * r + this.arcRadius * 0.62;
        return { x, z, theta };
    }

    buildEnvironment() {
        this.ambientLight = new THREE.AmbientLight(0xe4f7fb, 1.45);
        this.scene.add(this.ambientLight);

        this.keyLight = new THREE.DirectionalLight(0xffffff, 1.75);
        this.keyLight.position.set(6, 14, 12);
        this.scene.add(this.keyLight);

        this.rimLight = new THREE.PointLight(0xa6e45a, 16, 30, 1.5);
        this.rimLight.position.set(-5, 6, 5);
        this.scene.add(this.rimLight);

        this.aquaLight = new THREE.PointLight(0x20b8c4, 15, 30, 1.5);
        this.aquaLight.position.set(5, 5, -4);
        this.scene.add(this.aquaLight);

        this.stageGroup = new THREE.Group();
        this.stageGroup.position.set(0, -0.35, 0);
        this.scene.add(this.stageGroup);

        // Concentric concave orbital floor arcs (no hard-edged square grid)
        const radii = [this.arcRadius - 0.85, this.arcRadius, this.arcRadius + 0.85];
        radii.forEach((rad, idx) => {
            const pts = [];
            const segments = 64;
            for (let s = 0; s <= segments; s++) {
                const t = s / segments;
                const theta = (t - 0.5) * Math.PI * 0.94;
                pts.push(new THREE.Vector3(
                    Math.sin(theta) * rad,
                    0.01,
                    -Math.cos(theta) * rad + this.arcRadius * 0.62
                ));
            }
            const geo = new THREE.BufferGeometry().setFromPoints(pts);
            const mat = new THREE.LineBasicMaterial({
                color: 0x0f6070,
                transparent: true,
                opacity: idx === 1 ? 0.34 : 0.18,
            });
            this.floorArcMats.push(mat);
            this.stageGroup.add(new THREE.Line(geo, mat));
        });

        // Subtle radial tick lines along the concave arc
        for (let i = 0; i < 9; i++) {
            const t = i / 8;
            const inner = this.getConcavePosition(t, -0.85);
            const outer = this.getConcavePosition(t, 0.85);
            const geo = new THREE.BufferGeometry().setFromPoints([
                new THREE.Vector3(inner.x, 0.01, inner.z),
                new THREE.Vector3(outer.x, 0.01, outer.z),
            ]);
            const mat = new THREE.LineBasicMaterial({
                color: 0x20b8c4,
                transparent: true,
                opacity: 0.16,
            });
            this.floorArcMats.push(mat);
            this.stageGroup.add(new THREE.Line(geo, mat));
        }

        const pivotGeo = new THREE.BoxGeometry(0.4, 0.14, 0.4);
        this.pivotRingMat = new THREE.MeshBasicMaterial({
            color: 0xa6e45a,
            transparent: true,
            opacity: 0.92,
            wireframe: true,
        });
        this.pivotMarker = new THREE.Mesh(pivotGeo, this.pivotRingMat);
        this.pivotMarker.visible = false;
        this.stageGroup.add(this.pivotMarker);

        this.stageGroup.add(this.arcGroup);
    }

    buildBars() {
        const boxGeo = new THREE.BoxGeometry(0.28, 1, 0.28);
        boxGeo.translate(0, 0.5, 0);
        const edgeGeo = new THREE.EdgesGeometry(boxGeo);

        for (let i = 0; i < this.barCount; i++) {
            const t = i / (this.barCount - 1);
            const { x, z, theta } = this.getConcavePosition(t);

            const mat = new THREE.MeshPhysicalMaterial({
                color: 0x20b8c4,
                roughness: 0.18,
                metalness: 0.08,
                transmission: 0.18,
                transparent: true,
                opacity: 0.84,
                clearcoat: 0.65,
                clearcoatRoughness: 0.15,
                emissive: 0x0f6070,
                emissiveIntensity: 0.16,
            });

            const mesh = new THREE.Mesh(boxGeo, mat);
            mesh.position.set(x, 0, z);
            mesh.rotation.y = -theta;

            const wireMat = new THREE.LineBasicMaterial({
                color: 0xeafffb,
                transparent: true,
                opacity: 0.48,
            });
            const edges = new THREE.LineSegments(edgeGeo, wireMat);
            mesh.add(edges);

            this.stageGroup.add(mesh);
            this.bars.push({ mesh, mat, wireMat, baseX: x, baseZ: z, theta });
            this.values.push(1.0);
            this.targetValues.push(1.0);
            this.barStates.push('idle');
        }
    }

    setStatus(text) {
        if (this.statusEl) {
            this.statusEl.textContent = text;
        }
    }

    generateDistribution(scenario, order) {
        const arr = [];
        for (let i = 0; i < this.barCount; i++) {
            const norm = (i + 1) / this.barCount;
            arr.push(0.55 + norm * 3.85);
        }

        if (order === 'desc') arr.reverse();
        if (scenario === 'sorted') return arr;
        if (scenario === 'reversed') return [...arr].reverse();

        if (scenario === 'nearly_sorted') {
            const copy = [...arr];
            for (let i = 1; i < copy.length - 1; i += 4) {
                [copy[i], copy[i + 1]] = [copy[i + 1], copy[i]];
            }
            return copy;
        }

        const copy = [...arr];
        let seed = 4219;
        for (let i = copy.length - 1; i > 0; i--) {
            seed = (seed * 16807) % 2147483647;
            const j = seed % (i + 1);
            [copy[i], copy[j]] = [copy[j], copy[i]];
        }
        return copy;
    }

    applyScenario(scenario = 'random', order = 'desc', instant = false) {
        this.clearBenchColumns();
        this.isAnimatingSort = false;
        this.pivotMarker.visible = false;
        const dist = this.generateDistribution(scenario, order);
        this.targetValues = dist;

        if (instant) {
            this.values = [...dist];
        }
        for (let i = 0; i < this.barCount; i++) {
            this.barStates[i] = 'idle';
        }
        this.rebuildPartitionArcs([
            [0, this.barCount - 1],
            [0, Math.floor(this.barCount / 2) - 1],
            [Math.floor(this.barCount / 2), this.barCount - 1],
        ]);
        this.setStatus(`${scenario.toUpperCase()} · ${order.toUpperCase()}`);
    }

    playSortPulse(algo = 'both', scenario = 'random', order = 'desc') {
        this.clearBenchColumns();
        const work = this.generateDistribution(scenario, order);
        this.values = [...work];
        this.targetValues = [...work];

        const steps = [];
        const compare = (a, b) => (order === 'asc' ? a <= b : a >= b);

        const partition = (arr, low, high) => {
            const pivot = arr[high];
            let i = low - 1;
            steps.push({ type: 'range', low, high, pivotIdx: high });

            for (let j = low; j < high; j++) {
                steps.push({ type: 'scan', low, high, pivotIdx: high, scanIdx: j });
                if (compare(arr[j], pivot)) {
                    i++;
                    [arr[i], arr[j]] = [arr[j], arr[i]];
                    steps.push({ type: 'swap', i, j, snapshot: [...arr], pivotIdx: high, low, high });
                }
            }
            [arr[i + 1], arr[high]] = [arr[high], arr[i + 1]];
            steps.push({ type: 'pivotPlaced', idx: i + 1, snapshot: [...arr], low, high });
            return i + 1;
        };

        if (algo === 'iterative') {
            const stack = [[0, work.length - 1]];
            while (stack.length > 0 && steps.length < 220) {
                const [l, h] = stack.pop();
                if (l < h) {
                    const pi = partition(work, l, h);
                    if (pi - 1 > l) stack.push([l, pi - 1]);
                    if (pi + 1 < h) stack.push([pi + 1, h]);
                }
            }
        } else {
            const qs = (arr, l, h) => {
                if (l < h && steps.length < 220) {
                    const pi = partition(arr, l, h);
                    qs(arr, l, pi - 1);
                    qs(arr, pi + 1, h);
                }
            };
            qs(work, 0, work.length - 1);
        }

        steps.push({ type: 'done', snapshot: [...work] });
        this.sortSteps = steps;
        this.stepCursor = 0;
        this.stepAccumulator = 0;
        this.isAnimatingSort = true;
        this.setStatus(`SORTING (${algo.toUpperCase()})`);
    }

    stepSortPlayback(delta) {
        if (!this.isAnimatingSort || this.sortSteps.length === 0) return;

        this.stepAccumulator += delta;
        const stepInterval = this.reducedMotion ? 0.01 : 0.036;
        if (this.stepAccumulator < stepInterval) return;
        this.stepAccumulator = 0;

        const step = this.sortSteps[this.stepCursor++];
        if (!step) {
            this.isAnimatingSort = false;
            this.pivotMarker.visible = false;
            return;
        }

        if (step.snapshot) {
            this.targetValues = step.snapshot;
        }

        for (let idx = 0; idx < this.barCount; idx++) {
            if (step.type === 'done') {
                this.barStates[idx] = 'sorted';
            } else if (idx === step.pivotIdx || idx === step.idx) {
                this.barStates[idx] = 'pivot';
            } else if (idx === step.scanIdx || idx === step.i || idx === step.j) {
                this.barStates[idx] = 'active';
            } else if (step.low !== undefined && idx >= step.low && idx <= step.high) {
                this.barStates[idx] = 'range';
            } else {
                this.barStates[idx] = 'idle';
            }
        }

        if (step.pivotIdx !== undefined && this.bars[step.pivotIdx]) {
            const pb = this.bars[step.pivotIdx];
            this.pivotMarker.visible = true;
            this.pivotMarker.position.set(pb.baseX, this.values[step.pivotIdx] + 0.35, pb.baseZ);
            this.pivotMarker.rotation.y = -pb.theta;
        }

        if (step.low !== undefined && step.high !== undefined) {
            this.rebuildPartitionArcs([[step.low, step.high]]);
        }

        if (step.type === 'done') {
            this.pivotMarker.visible = false;
            this.isAnimatingSort = false;
            this.setStatus('TERURUT · SELESAI');
        }
    }

    showBenchmarkResults(rows) {
        if (!Array.isArray(rows) || rows.length === 0) return;
        this.clearBenchColumns();
        this.isAnimatingSort = false;
        this.pivotMarker.visible = false;

        for (let i = 0; i < this.barCount; i++) {
            this.targetValues[i] = 0.14;
            this.barStates[i] = 'idle';
        }

        const maxMs = Math.max(
            0.05,
            ...rows.map((r) => Math.max(Number(r.iterative_ms || 0), Number(r.recursive_ms || 0)))
        );

        this.benchGroup = new THREE.Group();

        rows.forEach((row, idx) => {
            const t = rows.length > 1 ? idx / (rows.length - 1) : 0.5;
            const inner = this.getConcavePosition(t, 0.36);
            const outer = this.getConcavePosition(t, -0.36);

            const iterH = Math.max(0.3, (Number(row.iterative_ms || 0) / maxMs) * 4.5);
            const recRaw = row.recursive_ms;
            const isLimit = recRaw === null || recRaw === undefined;
            const recH = isLimit ? 4.8 : Math.max(0.3, (Number(recRaw) / maxMs) * 4.5);

            const iterGeo = new THREE.BoxGeometry(0.34, iterH, 0.34);
            iterGeo.translate(0, iterH / 2, 0);
            const iterMat = new THREE.MeshPhysicalMaterial({
                color: 0x20b8c4,
                emissive: 0x0f6070,
                emissiveIntensity: 0.35,
                roughness: 0.2,
                transparent: true,
                opacity: 0.9,
            });
            const iterMesh = new THREE.Mesh(iterGeo, iterMat);
            iterMesh.position.set(inner.x, 0, inner.z);
            iterMesh.rotation.y = -inner.theta;
            this.benchGroup.add(iterMesh);

            const recGeo = new THREE.BoxGeometry(0.34, recH, 0.34);
            recGeo.translate(0, recH / 2, 0);
            const recMat = new THREE.MeshPhysicalMaterial({
                color: isLimit ? 0xff6a55 : 0xa6e45a,
                emissive: isLimit ? 0xff6a55 : 0x6fbf2b,
                emissiveIntensity: isLimit ? 0.72 : 0.35,
                roughness: 0.24,
                transparent: true,
                opacity: isLimit ? 0.56 : 0.9,
                wireframe: isLimit,
            });
            const recMesh = new THREE.Mesh(recGeo, recMat);
            recMesh.position.set(outer.x, 0, outer.z);
            recMesh.rotation.y = -outer.theta;
            this.benchGroup.add(recMesh);
        });

        this.stageGroup.add(this.benchGroup);
        this.rebuildPartitionArcs([[0, this.barCount - 1]]);
        this.setStatus(`BENCHMARK ${rows.length} TITIK`);
    }

    clearBenchColumns() {
        if (!this.benchGroup) return;
        this.benchGroup.traverse((obj) => {
            if (obj.geometry) obj.geometry.dispose();
            if (obj.material) obj.material.dispose();
        });
        this.stageGroup.remove(this.benchGroup);
        this.benchGroup = null;
    }

    pulseNewStudentNode(finalScore = 85) {
        const idx = Math.floor(Math.random() * this.barCount);
        const h = 0.8 + (Math.min(100, Math.max(0, Number(finalScore))) / 100) * 3.8;
        this.targetValues[idx] = h;
        this.barStates[idx] = 'pivot';

        const bar = this.bars[idx];
        if (!bar) return;

        const ringGeo = new THREE.RingGeometry(0.25, 0.34, 48);
        ringGeo.rotateX(-Math.PI / 2);
        const ringMat = new THREE.MeshBasicMaterial({
            color: 0xa6e45a,
            transparent: true,
            opacity: 0.92,
            side: THREE.DoubleSide,
        });
        const ring = new THREE.Mesh(ringGeo, ringMat);
        ring.position.set(bar.baseX, 0.06, bar.baseZ);
        this.stageGroup.add(ring);
        this.rippleRings.push({ mesh: ring, mat: ringMat, age: 0 });
        this.setStatus(`NODE BARU · SKOR ${finalScore}`);
    }

    rebuildPartitionArcs(ranges) {
        while (this.arcGroup.children.length > 0) {
            const child = this.arcGroup.children[0];
            if (child.geometry) child.geometry.dispose();
            if (child.material) child.material.dispose();
            this.arcGroup.remove(child);
        }

        ranges.forEach(([l, h], idx) => {
            if (l < 0 || h >= this.bars.length || l >= h) return;
            const start = this.bars[l];
            const end = this.bars[h];
            const midT = ((l + h) / 2) / (this.barCount - 1);
            const midPos = this.getConcavePosition(midT, -0.35);
            const span = Math.abs(h - l) / this.barCount;

            const curve = new THREE.CatmullRomCurve3([
                new THREE.Vector3(start.baseX, 0.2, start.baseZ),
                new THREE.Vector3(midPos.x, 2.5 + span * 2.4, midPos.z),
                new THREE.Vector3(end.baseX, 0.2, end.baseZ),
            ]);
            const geo = new THREE.BufferGeometry().setFromPoints(curve.getPoints(36));
            const mat = new THREE.LineBasicMaterial({
                color: idx === 0 ? 0xa6e45a : 0x20b8c4,
                transparent: true,
                opacity: idx === 0 ? 0.65 : 0.34,
            });
            this.arcGroup.add(new THREE.Line(geo, mat));
        });
    }

    setTheme(theme) {
        this.theme = theme === 'dark' ? 'dark' : 'light';
        this.applyThemeColors();
    }

    applyThemeColors() {
        const isDark = this.theme === 'dark';
        if (this.ambientLight) {
            this.ambientLight.color.setHex(isDark ? 0x7fe3e0 : 0xe4f7fb);
            this.ambientLight.intensity = isDark ? 1.1 : 1.45;
        }
        this.floorArcMats.forEach((mat, i) => {
            mat.color.setHex(isDark ? 0x20b8c4 : 0x0f6070);
            mat.opacity = i === 1 ? (isDark ? 0.42 : 0.32) : (isDark ? 0.22 : 0.16);
        });
    }

    resetCamera() {
        this.camera.position.copy(this.defaultCamPos);
        this.controls.target.copy(this.defaultTarget);
        this.controls.update();
    }

    handleResize() {
        const { width, height } = this.getContainerSize();
        this.updateCameraProjection(width, height);
        this.renderer.setSize(width, height, false);
    }

    bindEvents() {
        if (window.ResizeObserver) {
            const ro = new ResizeObserver(() => this.handleResize());
            ro.observe(this.container);
        } else {
            window.addEventListener('resize', () => this.handleResize());
        }
    }

    updateBarVisuals(elapsed, delta) {
        const isDark = this.theme === 'dark';
        const idleHex = isDark ? 0x20b8c4 : 0x168091;
        const rangeHex = isDark ? 0x7fe3e0 : 0x20b8c4;
        const pivotHex = isDark ? 0xa6e45a : 0x6fbf2b;
        const activeHex = 0xffb84d;
        const sortedHex = isDark ? 0x7fe3e0 : 0x0f6070;

        for (let i = 0; i < this.barCount; i++) {
            this.values[i] += (this.targetValues[i] - this.values[i]) * Math.min(1, delta * 10);
            const bar = this.bars[i];
            const breath = this.reducedMotion ? 0 : Math.sin(elapsed * 1.4 + i * 0.28) * 0.04;
            const h = Math.max(0.15, this.values[i] + breath);
            bar.mesh.scale.y = h;

            const state = this.barStates[i];
            let targetColor = idleHex;
            let emissiveIntensity = isDark ? 0.28 : 0.16;

            if (state === 'pivot') {
                targetColor = pivotHex;
                emissiveIntensity = 0.85;
            } else if (state === 'active') {
                targetColor = activeHex;
                emissiveIntensity = 0.7;
            } else if (state === 'range') {
                targetColor = rangeHex;
                emissiveIntensity = 0.42;
            } else if (state === 'sorted') {
                targetColor = sortedHex;
                emissiveIntensity = 0.35;
            }

            bar.mat.color.setHex(targetColor);
            bar.mat.emissive.setHex(targetColor);
            bar.mat.emissiveIntensity = emissiveIntensity;
            bar.wireMat.color.setHex(state === 'pivot' ? 0xc6f27d : (isDark ? 0xeafffb : 0x0b4552));
            bar.wireMat.opacity = state === 'pivot' ? 0.9 : (isDark ? 0.42 : 0.32);
        }

        for (let r = this.rippleRings.length - 1; r >= 0; r--) {
            const item = this.rippleRings[r];
            item.age += delta;
            const scale = 1 + item.age * 5.5;
            item.mesh.scale.set(scale, 1, scale);
            item.mat.opacity = Math.max(0, 0.92 - item.age * 0.85);
            if (item.age >= 1.1) {
                item.mesh.geometry.dispose();
                item.mat.dispose();
                this.stageGroup.remove(item.mesh);
                this.rippleRings.splice(r, 1);
            }
        }
    }

    animate() {
        requestAnimationFrame(() => this.animate());
        const delta = Math.min(0.05, this.clock.getDelta());
        const elapsed = this.clock.elapsedTime;

        this.stepSortPlayback(delta);
        this.updateBarVisuals(elapsed, delta);

        if (this.pivotMarker.visible) {
            this.pivotMarker.rotation.y += delta * 2.5;
        }

        if (!this.reducedMotion && !this.isUserInteracting) {
            this.stageGroup.rotation.y = Math.sin(elapsed * 0.25) * 0.06;
        }

        this.controls.update();
        this.renderer.render(this.scene, this.camera);
    }
}

window.QuickSortStage = new QuickSortStageController();
