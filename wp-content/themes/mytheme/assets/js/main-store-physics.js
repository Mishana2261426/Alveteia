document.addEventListener('DOMContentLoaded', function () {

    if (typeof Matter === 'undefined') {
        console.error('Matter.js not loaded');
        return;
    }

    const { Engine, Runner, Bodies, Body, Composite, Events } = Matter;

    const root = document.querySelector('.main-store-physics');
    const row  = document.querySelector('.main-store-row');

    if (!root || !row) return;

    let engine = null;
    let runner = null;
    let bodies = [];
    let rafId = null;
    let started = false;

    function init() {
        if (started) return;
        started = true;

        const rect = root.getBoundingClientRect();

        const containerWidth = Math.max(1, rect.width);
        const height = Math.max(1, rect.height);

        // ограничиваем ширину мира
        const worldWidth = Math.min(containerWidth, 1200);

        // центрируем мир внутри контейнера
        const offsetX = (containerWidth - worldWidth) / 2;

        // mobile-настройки
        const isMobile = window.matchMedia('(max-width: 1279px)').matches;

        engine = Engine.create();
        engine.gravity.y = isMobile ? 0.7 : 1.1;

        runner = Runner.create();

        const thickness = 120;

        const floor = Bodies.rectangle(
            offsetX + worldWidth / 2,
            height + thickness / 2,
            worldWidth + thickness * 2,
            thickness,
            { isStatic: true }
        );

        const leftWall = Bodies.rectangle(
            offsetX - thickness / 2,
            height / 2,
            thickness,
            height * 2,
            { isStatic: true }
        );

        const rightWall = Bodies.rectangle(
            offsetX + worldWidth + thickness / 2,
            height / 2,
            thickness,
            height * 2,
            { isStatic: true }
        );

        Composite.add(engine.world, [floor, leftWall, rightWall]);

        const items = Array.from(row.querySelectorAll('.main-store-item'));

        bodies = items.map((el, i) => {
            el.style.position = 'absolute';
            el.style.left = '0';
            el.style.top = '0';
            el.style.willChange = 'transform';
            el.style.pointerEvents = 'none';

            const r = el.getBoundingClientRect();
            const w = Math.max(30, r.width);
            const h = Math.max(30, r.height);

            const startX =
                offsetX +
                worldWidth * (0.15 + 0.7 * (i / Math.max(1, items.length - 1))) +
                (Math.random() - 0.5) * 80;

            const startY = -200 - i * 140;

            const body = Bodies.rectangle(startX, startY, w, h, {
                restitution: isMobile ? 0.15 : 0.25,
                friction: 0.2,
                frictionAir: isMobile ? 0.08 : 0.03,
                density: 0.002
            });

            // Если хочешь совсем без "вверх тормашками":
            // 1) либо полностью запретить вращение:
            // Body.setInertia(body, Infinity);
            // Body.setAngularVelocity(body, 0);
            // Body.setAngle(body, 0);

            // 2) либо оставить вращение, но не давать переворачиваться:
            Body.setAngle(body, (Math.random() - 0.5) * 0.6);
            Body.setAngularVelocity(body, (Math.random() - 0.5) * 0.08);

            Body.setVelocity(body, { x: (Math.random() - 0.5) * 2.5, y: 0 });

            body.el = el;
            Composite.add(engine.world, body);

            return body;
        });

        // Не давать элементам становиться "вверх тормашками" (ограничение до ±90°)
        Events.on(engine, 'beforeUpdate', () => {
            for (const b of bodies) {
                let a = ((b.angle + Math.PI) % (2 * Math.PI)) - Math.PI; // [-PI..PI]

                if (a > Math.PI / 2) {
                    Body.setAngle(b, b.angle - Math.PI);
                    Body.setAngularVelocity(b, 0);
                } else if (a < -Math.PI / 2) {
                    Body.setAngle(b, b.angle + Math.PI);
                    Body.setAngularVelocity(b, 0);
                }
            }
        });

        Runner.run(runner, engine);
        render();
    }

    function render() {
        bodies.forEach(body => {
            body.el.style.transform =
                `translate(${body.position.x}px, ${body.position.y}px)
                 translate(-50%, -50%)
                 rotate(${body.angle}rad)`;
        });

        rafId = requestAnimationFrame(render);
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    init();
                    observer.disconnect();
                }
            });
        },
        { threshold: 0.3 }
    );

    observer.observe(root);

});