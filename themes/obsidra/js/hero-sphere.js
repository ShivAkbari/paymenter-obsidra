import * as THREE from 'three';

let cleanupSphere = null;

function buildFibonacciSphere(count, radius, jitter = 0.02) {
    const positions = new Float32Array(count * 3);
    const phases = new Float32Array(count);
    const speeds = new Float32Array(count);
    const colorMix = new Float32Array(count);
    const sizes = new Float32Array(count);

    const goldenAngle = Math.PI * (3 - Math.sqrt(5));

    for (let i = 0; i < count; i++) {
        const y = 1 - (i / (count - 1)) * 2;
        const rAtY = Math.sqrt(Math.max(0, 1 - y * y));
        const theta = goldenAngle * i;

        const r = radius + (Math.random() - 0.5) * jitter;
        positions[i * 3] = Math.cos(theta) * rAtY * r;
        positions[i * 3 + 1] = y * r;
        positions[i * 3 + 2] = Math.sin(theta) * rAtY * r;

        phases[i] = Math.random() * Math.PI * 2;
        speeds[i] = 0.8 + Math.random() * 1.4;
        colorMix[i] = Math.random();
        sizes[i] = 0.7 + Math.random() * 0.9;
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geometry.setAttribute('aPhase', new THREE.BufferAttribute(phases, 1));
    geometry.setAttribute('aSpeed', new THREE.BufferAttribute(speeds, 1));
    geometry.setAttribute('aMix', new THREE.BufferAttribute(colorMix, 1));
    geometry.setAttribute('aSize', new THREE.BufferAttribute(sizes, 1));
    return geometry;
}

function buildOrbitalRing(count, radius) {
    const positions = new Float32Array(count * 3);
    const phases = new Float32Array(count);
    const speeds = new Float32Array(count);
    const colorMix = new Float32Array(count);
    const sizes = new Float32Array(count);

    for (let i = 0; i < count; i++) {
        const angle = (i / count) * Math.PI * 2 + (Math.random() - 0.5) * 0.08;
        const r = radius + (Math.random() - 0.5) * 0.08;
        positions[i * 3] = Math.cos(angle) * r;
        positions[i * 3 + 1] = (Math.random() - 0.5) * 0.06;
        positions[i * 3 + 2] = Math.sin(angle) * r;

        phases[i] = Math.random() * Math.PI * 2;
        speeds[i] = 1.0 + Math.random() * 1.2;
        colorMix[i] = 0.45 + Math.random() * 0.55;
        sizes[i] = 0.65 + Math.random() * 0.75;
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geometry.setAttribute('aPhase', new THREE.BufferAttribute(phases, 1));
    geometry.setAttribute('aSpeed', new THREE.BufferAttribute(speeds, 1));
    geometry.setAttribute('aMix', new THREE.BufferAttribute(colorMix, 1));
    geometry.setAttribute('aSize', new THREE.BufferAttribute(sizes, 1));
    return geometry;
}

function createGlowMaterial(basePointSize, opacity) {
    return new THREE.ShaderMaterial({
        transparent: true,
        depthWrite: false,
        blending: THREE.AdditiveBlending,
        uniforms: {
            uTime: { value: 0 },
            uPixelRatio: { value: Math.min(window.devicePixelRatio || 1, 2) },
            uBaseSize: { value: basePointSize },
            uOpacity: { value: opacity },
            uColorA: { value: new THREE.Color('#7C3AED') },
            uColorB: { value: new THREE.Color('#D2BBFF') },
            uColorC: { value: new THREE.Color('#4C1D95') },
        },
        vertexShader: `
            attribute float aPhase;
            attribute float aSpeed;
            attribute float aMix;
            attribute float aSize;

            uniform float uTime;
            uniform float uPixelRatio;
            uniform float uBaseSize;

            varying float vAlpha;
            varying float vMix;
            varying float vDepth;

            void main() {
                vec4 mvPosition = modelViewMatrix * vec4(position, 1.0);
                float dist = -mvPosition.z;

                // True 3D perspective & depth attenuation (camera at z = 4.6, sphere radius ~ 1.65)
                float depthNorm = clamp((5.8 - dist) / 3.2, 0.15, 1.0);
                float shimmer = 0.78 + 0.22 * sin(uTime * aSpeed + aPhase);

                // Subtle Fresnel rim highlight for 3D spherical contour
                vec3 viewDir = normalize(-mvPosition.xyz);
                vec3 normalDir = normalize(normalMatrix * position);
                float rim = 1.0 - abs(dot(viewDir, normalDir));
                float rimBoost = 1.0 + pow(rim, 2.2) * 0.45;

                gl_PointSize = uBaseSize * aSize * uPixelRatio * (1.0 / max(dist, 0.5)) * (0.65 + 0.65 * depthNorm) * shimmer;
                gl_Position = projectionMatrix * mvPosition;

                vAlpha = depthNorm * shimmer * rimBoost;
                vMix = aMix;
                vDepth = depthNorm;
            }
        `,
        fragmentShader: `
            uniform vec3 uColorA;
            uniform vec3 uColorB;
            uniform vec3 uColorC;
            uniform float uOpacity;

            varying float vAlpha;
            varying float vMix;
            varying float vDepth;

            void main() {
                vec2 uv = gl_PointCoord - vec2(0.5);
                float d = length(uv) * 2.0;
                if (d > 1.0) discard;

                // Soft glowing particle falloff + crisp bright core
                float glow = exp(-d * d * 4.2);
                float core = smoothstep(0.38, 0.0, d) * 0.55;
                float intensity = glow + core;

                vec3 col = mix(uColorC, uColorA, smoothstep(0.0, 0.65, vMix));
                col = mix(col, uColorB, smoothstep(0.6, 1.0, vMix));
                col = mix(col, vec3(1.0), core * vDepth * 0.5);

                gl_FragColor = vec4(col, intensity * vAlpha * uOpacity);
            }
        `,
    });
}

export function initHeroSphere() {
    if (cleanupSphere) {
        cleanupSphere();
        cleanupSphere = null;
    }

    const canvas = document.getElementById('obsidra-hero-sphere');
    if (!canvas) return;

    const container = canvas.parentElement;
    if (!container) return;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({
            canvas,
            alpha: true,
            antialias: true,
            powerPreference: 'high-performance',
        });
    } catch {
        return;
    }

    const pixelRatio = Math.min(window.devicePixelRatio || 1, 2);
    renderer.setPixelRatio(pixelRatio);
    renderer.setClearColor(0x000000, 0);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(42, 1, 0.1, 100);
    camera.position.set(0, 0, 4.65);

    const globeGroup = new THREE.Group();
    globeGroup.rotation.z = 0.22;
    globeGroup.rotation.x = 0.14;
    scene.add(globeGroup);

    // Outer primary 3D Fibonacci dot sphere
    const outerGeo = buildFibonacciSphere(3600, 1.62, 0.025);
    const outerMat = createGlowMaterial(24.0, 0.92);
    const outerPoints = new THREE.Points(outerGeo, outerMat);
    globeGroup.add(outerPoints);

    // Inner volumetric shell for 3D depth
    const innerGeo = buildFibonacciSphere(1100, 1.18, 0.03);
    const innerMat = createGlowMaterial(16.0, 0.42);
    const innerPoints = new THREE.Points(innerGeo, innerMat);
    globeGroup.add(innerPoints);

    // Subtle tilted orbital ring
    const ringGeo = buildOrbitalRing(320, 2.02);
    const ringMat = createGlowMaterial(18.0, 0.45);
    const ringPoints = new THREE.Points(ringGeo, ringMat);
    ringPoints.rotation.x = Math.PI * 0.36;
    ringPoints.rotation.y = 0.25;
    globeGroup.add(ringPoints);

    function resize() {
        const width = container.clientWidth || window.innerWidth;
        const height = container.clientHeight || 640;
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
        renderer.setSize(width, height, false);
        const pr = Math.min(window.devicePixelRatio || 1, 2);
        renderer.setPixelRatio(pr);
        outerMat.uniforms.uPixelRatio.value = pr;
        innerMat.uniforms.uPixelRatio.value = pr;
        ringMat.uniforms.uPixelRatio.value = pr;
    }
    resize();

    let targetMouseX = 0;
    let targetMouseY = 0;
    let currentMouseX = 0;
    let currentMouseY = 0;

    function onPointerMove(e) {
        targetMouseX = (e.clientX / window.innerWidth - 0.5) * 0.28;
        targetMouseY = (e.clientY / window.innerHeight - 0.5) * 0.18;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reducedMotion) {
        window.addEventListener('pointermove', onPointerMove, { passive: true });
    }
    window.addEventListener('resize', resize, { passive: true });

    let isVisible = true;
    let io = null;
    if ('IntersectionObserver' in window) {
        io = new IntersectionObserver((entries) => {
            isVisible = entries[0]?.isIntersecting ?? true;
        }, { threshold: 0.02 });
        io.observe(container);
    }

    let rafId = null;
    const clock = new THREE.Clock();

    function renderFrame() {
        if (!isVisible) {
            rafId = requestAnimationFrame(renderFrame);
            return;
        }
        const elapsed = clock.getElapsedTime();

        outerMat.uniforms.uTime.value = elapsed;
        innerMat.uniforms.uTime.value = elapsed;
        ringMat.uniforms.uTime.value = elapsed;

        currentMouseX += (targetMouseX - currentMouseX) * 0.04;
        currentMouseY += (targetMouseY - currentMouseY) * 0.04;

        outerPoints.rotation.y = elapsed * 0.11 + currentMouseX;
        outerPoints.rotation.x = Math.sin(elapsed * 0.22) * 0.06 + currentMouseY;

        innerPoints.rotation.y = -elapsed * 0.07 + currentMouseX * 0.6;
        innerPoints.rotation.z = elapsed * 0.04;

        ringPoints.rotation.z = elapsed * 0.08;

        renderer.render(scene, camera);
        rafId = requestAnimationFrame(renderFrame);
    }

    if (reducedMotion) {
        renderer.render(scene, camera);
    } else {
        rafId = requestAnimationFrame(renderFrame);
    }

    cleanupSphere = () => {
        if (rafId !== null) cancelAnimationFrame(rafId);
        window.removeEventListener('pointermove', onPointerMove);
        window.removeEventListener('resize', resize);
        if (io) io.disconnect();
        outerGeo.dispose();
        outerMat.dispose();
        innerGeo.dispose();
        innerMat.dispose();
        ringGeo.dispose();
        ringMat.dispose();
        renderer.dispose();
    };
}
