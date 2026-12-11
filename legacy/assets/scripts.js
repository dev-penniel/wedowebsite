// Motion provides consistent scroll reveals. If its CDN is unavailable,
      // the native IntersectionObserver fallback below still reveals content.
      const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
      ).matches;
      const revealItems = [...document.querySelectorAll("[data-reveal]")];
      const setVisible = (el) => {
        el.classList.add("is-visible");
        el.style.opacity = "1";
        el.style.transform = "translateY(0)";
      };
      if (reducedMotion) {
        revealItems.forEach(setVisible);
      } else {
        import("https://cdn.jsdelivr.net/npm/motion@11.15.0/+esm")
          .then(({ inView, animate, stagger }) => {
            revealItems.forEach((el) => {
              const delay = Number(el.dataset.delay || 0) / 1000;
              el.style.opacity = "0";
              el.style.transform = "translateY(22px)";
              inView(
                el,
                () => {
                  animate(
                    el,
                    { opacity: [0, 1], y: [22, 0] },
                    { duration: 0.72, delay, easing: [0.22, 0.75, 0.25, 1] },
                  );
                  el.classList.add("is-visible");
                  return () => {};
                },
                { amount: 0.12, margin: "0px 0px -35px 0px" },
              );
            });
          })
          .catch(() => {
            const observer = new IntersectionObserver(
              (entries) =>
                entries.forEach((entry) => {
                  if (entry.isIntersecting) {
                    setVisible(entry.target);
                    observer.unobserve(entry.target);
                  }
                }),
              { threshold: 0.12, rootMargin: "0px 0px -35px 0px" },
            );
            revealItems.forEach((el) => observer.observe(el));
          });
      }

      // Three.js: restrained particle field inside the hero growth visual.
      // The graphic is decorative and automatically disabled for reduced motion.
      if (!reducedMotion) {
        import("https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js")
          .then((THREE) => {
            const canvas = document.getElementById("hero-canvas");
            const host = canvas?.parentElement;
            if (!canvas || !host) return;
            const renderer = new THREE.WebGLRenderer({
              canvas,
              alpha: true,
              antialias: true,
            });
            renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.6));
            const scene = new THREE.Scene();
            const camera = new THREE.PerspectiveCamera(42, 1, 0.1, 100);
            camera.position.z = 8;
            const count = 420;
            const positions = new Float32Array(count * 3);
            const phases = new Float32Array(count);
            for (let i = 0; i < count; i++) {
              const radius = 1.4 + Math.random() * 3.2;
              const angle = Math.random() * Math.PI * 2;
              positions[i * 3] = Math.cos(angle) * radius;
              positions[i * 3 + 1] = (Math.random() - 0.5) * 5.2;
              positions[i * 3 + 2] = (Math.random() - 0.5) * 2.2;
              phases[i] = Math.random() * Math.PI * 2;
            }
            const geometry = new THREE.BufferGeometry();
            geometry.setAttribute(
              "position",
              new THREE.BufferAttribute(positions, 3),
            );
            const material = new THREE.PointsMaterial({
              color: 0xfb5c18,
              size: 0.022,
              transparent: true,
              opacity: 0.72,
              depthWrite: false,
            });
            const points = new THREE.Points(geometry, material);
            scene.add(points);
            const resize = () => {
              const rect = host.getBoundingClientRect();
              renderer.setSize(rect.width, rect.height, false);
              camera.aspect = rect.width / Math.max(rect.height, 1);
              camera.updateProjectionMatrix();
            };
            resize();
            const resizeObserver = new ResizeObserver(resize);
            resizeObserver.observe(host);
            let frame = 0;
            let raf = 0;
            const render = () => {
              frame += 0.003;
              points.rotation.y = Math.sin(frame * 0.45) * 0.08;
              points.rotation.x = Math.cos(frame * 0.3) * 0.035;
              material.opacity = 0.56 + Math.sin(frame * 1.4) * 0.08;
              renderer.render(scene, camera);
              raf = requestAnimationFrame(render);
            };
            render();
            document.addEventListener("visibilitychange", () => {
              if (document.hidden) {
                cancelAnimationFrame(raf);
              } else if (!reducedMotion) {
                render();
              }
            });
          })
          .catch(() => {
            /* CSS artwork remains the graceful fallback. */
          });
      }