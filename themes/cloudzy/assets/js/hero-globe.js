/*
 * Cloudzy theme — public homepage hero globe.
 *
 * PNLCS renders <canvas id="heroCanvas"> from sections/hero.blade.php and
 * initializes it inside the core welcome view. This theme overrides that view
 * (to render a Cloudzy Studio freeform page when one is saved), so the globe
 * setup has to be carried here for the PNLCS-sections homepage as well.
 */
(function () {
    'use strict';

    function initHeroGlobe() {
        var canvas = document.getElementById('heroCanvas');
        if (!canvas || typeof window.THREE === 'undefined') { return; }

        var cs = getComputedStyle(document.documentElement);
        function themeColor(name, fallback) {
            var value = cs.getPropertyValue('--theme-' + name).trim();
            return value || fallback;
        }

        var colPrimary = new window.THREE.Color(themeColor('welcome-primary', '#2563eb'));
        var colAccent = new window.THREE.Color(themeColor('welcome-accent', '#10b981'));
        var colSecondary = new window.THREE.Color(themeColor('welcome-secondary', '#7c3aed'));

        var W = canvas.clientWidth || 480, H = canvas.clientHeight || 400;
        var renderer = new window.THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.setSize(W, H, false);

        var scene = new window.THREE.Scene();
        var camera = new window.THREE.PerspectiveCamera(45, W / H, 0.1, 100);
        camera.position.z = 4.5;

        var globeGeo = new window.THREE.IcosahedronGeometry(1.5, 3);
        var globeMat = new window.THREE.MeshBasicMaterial({ color: colPrimary, wireframe: true, transparent: true, opacity: 0.18 });
        var globe = new window.THREE.Mesh(globeGeo, globeMat);
        scene.add(globe);

        var glowGeo = new window.THREE.SphereGeometry(1.48, 32, 32);
        var glowMat = new window.THREE.MeshBasicMaterial({ color: colPrimary, transparent: true, opacity: 0.04 });
        scene.add(new window.THREE.Mesh(glowGeo, glowMat));

        var dotCount = 120;
        var dotGeo = new window.THREE.BufferGeometry();
        var dotPos = new Float32Array(dotCount * 3);
        var dotCol = new Float32Array(dotCount * 3);
        for (var i = 0; i < dotCount; i++) {
            var phi = Math.acos(2 * Math.random() - 1);
            var theta = Math.random() * Math.PI * 2;
            var r = 1.52;
            dotPos[i * 3] = r * Math.sin(phi) * Math.cos(theta);
            dotPos[i * 3 + 1] = r * Math.sin(phi) * Math.sin(theta);
            dotPos[i * 3 + 2] = r * Math.cos(phi);
            var dotColor = [colAccent, colPrimary, colSecondary][i % 3];
            dotCol[i * 3] = dotColor.r;
            dotCol[i * 3 + 1] = dotColor.g;
            dotCol[i * 3 + 2] = dotColor.b;
        }
        dotGeo.setAttribute('position', new window.THREE.BufferAttribute(dotPos, 3));
        dotGeo.setAttribute('color', new window.THREE.BufferAttribute(dotCol, 3));
        var dotMat = new window.THREE.PointsMaterial({ size: 0.04, vertexColors: true, transparent: true, opacity: 0.85 });
        var dots = new window.THREE.Points(dotGeo, dotMat);
        scene.add(dots);

        function makeRing(radius, color, tilt) {
            var ringGeo = new window.THREE.RingGeometry(radius - 0.005, radius + 0.005, 128);
            var ringMat = new window.THREE.MeshBasicMaterial({ color: color, transparent: true, opacity: 0.2, side: window.THREE.DoubleSide });
            var ring = new window.THREE.Mesh(ringGeo, ringMat);
            ring.rotation.x = tilt;
            return ring;
        }
        var ring1 = makeRing(2.0, colAccent, 1.2);
        var ring2 = makeRing(2.3, colSecondary, 0.6);
        scene.add(ring1, ring2);

        var satGroup = new window.THREE.Group();
        var satCount = 6;
        var sats = [];
        for (var s = 0; s < satCount; s++) {
            var sg = new window.THREE.SphereGeometry(0.035, 8, 8);
            var sm = new window.THREE.MeshBasicMaterial({ color: s % 2 === 0 ? colAccent : colSecondary });
            var sat = new window.THREE.Mesh(sg, sm);
            sat.userData = { radius: 1.9 + Math.random() * 0.5, speed: 0.3 + Math.random() * 0.4, offset: (s / satCount) * Math.PI * 2, tilt: 0.5 + Math.random() * 1.2 };
            satGroup.add(sat);
            sats.push(sat);
        }
        scene.add(satGroup);

        var lineCount = 20;
        var lineMat = new window.THREE.LineBasicMaterial({ color: colAccent, transparent: true, opacity: 0.12 });
        var lineGroup = new window.THREE.Group();
        for (var l = 0; l < lineCount; l++) {
            var a = Math.floor(Math.random() * dotCount);
            var b = Math.floor(Math.random() * dotCount);
            var lg = new window.THREE.BufferGeometry().setFromPoints([
                new window.THREE.Vector3(dotPos[a * 3], dotPos[a * 3 + 1], dotPos[a * 3 + 2]),
                new window.THREE.Vector3(dotPos[b * 3], dotPos[b * 3 + 1], dotPos[b * 3 + 2])
            ]);
            lineGroup.add(new window.THREE.Line(lg, lineMat));
        }
        scene.add(lineGroup);

        var mouseX = 0, mouseY = 0;
        var motion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)');
        function onMouseMove(e) {
            mouseX = (e.clientX / window.innerWidth - 0.5) * 2;
            mouseY = (e.clientY / window.innerHeight - 0.5) * 2;
        }

        var time = 0;
        var frame = null;
        function animate() {
            if (!motion || !motion.matches) {
                frame = requestAnimationFrame(animate);
                time += 0.005;
            }
            globe.rotation.y = time * 0.3 + mouseX * 0.15;
            globe.rotation.x = Math.sin(time * 0.2) * 0.1 + mouseY * 0.1;
            dots.rotation.y = globe.rotation.y;
            dots.rotation.x = globe.rotation.x;
            lineGroup.rotation.y = globe.rotation.y;
            lineGroup.rotation.x = globe.rotation.x;
            ring1.rotation.z = time * 0.15;
            ring2.rotation.z = -time * 0.1;
            for (var k = 0; k < sats.length; k++) {
                var d = sats[k].userData;
                var t = time * d.speed + d.offset;
                sats[k].position.x = d.radius * Math.cos(t) * Math.cos(d.tilt * 0.3);
                sats[k].position.y = d.radius * Math.sin(t) * Math.sin(d.tilt);
                sats[k].position.z = d.radius * Math.sin(t) * Math.cos(d.tilt);
            }
            lineMat.opacity = 0.08 + Math.sin(time * 3) * 0.06;
            renderer.render(scene, camera);
        }
        function applyMotion() {
            if (frame !== null) {
                cancelAnimationFrame(frame);
                frame = null;
            }
            if (motion && motion.matches) {
                document.removeEventListener('mousemove', onMouseMove);
                mouseX = mouseY = 0;
            } else {
                document.addEventListener('mousemove', onMouseMove);
            }
            animate();
        }
        if (motion && motion.addEventListener) {
            motion.addEventListener('change', applyMotion);
        }
        applyMotion();

        window.addEventListener('resize', function () {
            var w = canvas.clientWidth, h = canvas.clientHeight;
            if (w && h) {
                renderer.setSize(w, h, false);
                camera.aspect = w / h;
                camera.updateProjectionMatrix();
                if (motion && motion.matches) { renderer.render(scene, camera); }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeroGlobe, { once: true });
    } else {
        initHeroGlobe();
    }
})();
