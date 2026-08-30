// Requires three.js loaded globally as THREE (see script tag in index.php)
(function () {
    const wrap = document.getElementById('hero3d');
    if (!wrap || typeof THREE === 'undefined') return;

    const width = wrap.clientWidth;
    const height = wrap.clientHeight;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 100);
    camera.position.set(0, 0, 7);

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(width, height);
    wrap.appendChild(renderer.domElement);

    // Lighting
    const ambient = new THREE.AmbientLight(0xffffff, 0.5);
    scene.add(ambient);
    const key = new THREE.PointLight(0xff7a59, 3, 20);
    key.position.set(4, 3, 5);
    scene.add(key);
    const rim = new THREE.PointLight(0xa78bfa, 2.5, 20);
    rim.position.set(-4, -2, -3);
    scene.add(rim);

    // Signature object: faceted icosahedron "gem" with a wireframe shell
    const coreGeo = new THREE.IcosahedronGeometry(2, 0);
    const coreMat = new THREE.MeshStandardMaterial({
        color: 0xff9a76,
        metalness: 0.4,
        roughness: 0.15,
        flatShading: true,
        emissive: 0x3a0f14,
        emissiveIntensity: 0.4,
    });
    const core = new THREE.Mesh(coreGeo, coreMat);
    scene.add(core);

    const shellGeo = new THREE.IcosahedronGeometry(2.5, 1);
    const shellMat = new THREE.MeshBasicMaterial({ color: 0xffb199, wireframe: true, transparent: true, opacity: 0.25 });
    const shell = new THREE.Mesh(shellGeo, shellMat);
    scene.add(shell);

    // Floating particles
    const particleGeo = new THREE.BufferGeometry();
    const count = 60;
    const positions = new Float32Array(count * 3);
    for (let i = 0; i < count; i++) {
        positions[i * 3] = (Math.random() - 0.5) * 10;
        positions[i * 3 + 1] = (Math.random() - 0.5) * 10;
        positions[i * 3 + 2] = (Math.random() - 0.5) * 10;
    }
    particleGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    const particleMat = new THREE.PointsMaterial({ color: 0xffffff, size: 0.045, transparent: true, opacity: 0.6 });
    const particles = new THREE.Points(particleGeo, particleMat);
    scene.add(particles);

    let mouseX = 0, mouseY = 0;
    wrap.addEventListener('mousemove', (e) => {
        const rect = wrap.getBoundingClientRect();
        mouseX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
        mouseY = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
    });

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function animate() {
        requestAnimationFrame(animate);
        if (!reduceMotion) {
            core.rotation.x += 0.004;
            core.rotation.y += 0.006;
            shell.rotation.x -= 0.002;
            shell.rotation.y -= 0.003;
            particles.rotation.y += 0.0008;
        }
        camera.position.x += (mouseX * 1.2 - camera.position.x) * 0.03;
        camera.position.y += (-mouseY * 1.2 - camera.position.y) * 0.03;
        camera.lookAt(0, 0, 0);
        renderer.render(scene, camera);
    }
    animate();

    window.addEventListener('resize', () => {
        const w = wrap.clientWidth, h = wrap.clientHeight;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
    });
})();
