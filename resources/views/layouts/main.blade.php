<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
       html, body {
    margin: 0;
    padding: 0;
    min-height: 100%;
    width: 100%;
    overflow-x: hidden;
}

canvas {
    display: block;
    position: fixed;   /* selalu nempel */
    top: 0;
    left: 0;
    z-index: -1;       /* di belakang konten */
    background: #0f172a; /* biar ada warna dasar */
}


        /* Transisi Halaman */
        .fade-enter {
            opacity: 0;
            transform: scale(0.95) translateY(20px);
        }
        .fade-enter-active {
            opacity: 1;
            transform: scale(1) translateY(0);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .fade-exit {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
        .fade-exit-active {
            opacity: 0;
            transform: scale(0.95) translateY(-20px);
            transition: opacity 0.4s ease, transform 0.4s ease;
        }
    </style>
</head>

<body class="text-gray-100">

    <!-- Particle Background -->
    <canvas id="particleCanvas"></canvas>
    <!-- Navbar -->
    <nav class="text-white px-6 py-2 bg-gray-900 rounded-2xl shadow-lg flex justify-between items-center">
    <!-- Logo Kiri -->
    <a href="{{ url('/') }}" class="flex items-center space-x-2">
        <img src="{{ asset('images/loggg3.png') }}" alt="Logo" class="h-8 w-auto">
    </a>

    <!-- Animasi Kanan -->
    <dotlottie-wc
        src="https://lottie.host/16de1f3c-052d-4d60-a9d1-49d22fd51d84/p1TYJ1Er1f.lottie"
        style="width: 80px; height: 80px"
        speed="1"
        autoplay
        loop>
    </dotlottie-wc>
</nav>


    <!-- Main Content -->
    <main class="container mx-auto p-6 min-h-screen relative z-10">
        <div id="page-transition">
            @yield('kontent')
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-white px-6 py-4 bg-gray-900 p-6 rounded-2xl shadow-lg relative z-10">
        <div class="flex justify-center space-x-6 mb-3">
            <dotlottie-wc
                src="https://lottie.host/83663e46-6390-431e-9c46-0d6ea95db791/xWMgXTqKIc.lottie"
                style="width: 300px;height: 300px"
                speed="1"
                autoplay
                loop
            ></dotlottie-wc>

            <!-- Instagram -->
            <a href="https://instagram.com/miza._ki" target="_blank" class="hover:text-pink-500 flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-6 h-6" viewBox="0 0 24 24">
                    <path d="M7.5 2A5.5 5.5 0 0 0 2 7.5v9A5.5 5.5 0 0 0 7.5 22h9a5.5 5.5 0 0 0 5.5-5.5v-9A5.5 5.5 0 0 0 16.5 2h-9ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm6-1.25a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5ZM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/>
                </svg>
                <span>@miza._ki</span>
            </a>

            <!-- WhatsApp -->
            <a href="https://wa.me/6281371908080" target="_blank" class="hover:text-green-400 flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-6 h-6" viewBox="0 0 24 24">
                    <path d="M20 3.5A10.5 10.5 0 0 0 3.4 18.6L2 22l3.5-1.4A10.5 10.5 0 1 0 20 3.5ZM12 20a8 8 0 0 1-4.1-1.1l-.3-.2-2.6 1 .9-2.7-.2-.3A8 8 0 1 1 20 12c0 4.4-3.6 8-8 8Zm3.7-5.9c-.2-.1-1.2-.6-1.3-.7s-.3-.1-.5.1c-.1.2-.6.7-.7.8-.1.1-.3.2-.5.1a6.5 6.5 0 0 1-3-2.6c-.2-.3 0-.4.1-.5l.4-.4.2-.4c.1-.2 0-.4 0-.5s-.5-1.2-.7-1.7c-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.5.1-.7.3-.2.2-1 1-1 2.4s1.1 2.8 1.3 3c.2.2 2.2 3.4 5.3 4.5.7.3 1.2.5 1.6.6.7.2 1.3.2 1.7.1.5-.1 1.2-.5 1.4-1s.2-1 .2-1.1-.2-.2-.4-.3Z"/>
                </svg>
                <span>+62 813 7190 8080</span>
            </a>

            <!-- Email -->
            <a href="mailto:ahmdmizaki@gmail.com" class="hover:text-blue-400 flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-6 h-6" viewBox="0 0 24 24">
                    <path d="M2 5.5A2.5 2.5 0 0 1 4.5 3h15A2.5 2.5 0 0 1 22 5.5v13a2.5 2.5 0 0 1-2.5 2.5h-15A2.5 2.5 0 0 1 2 18.5v-13ZM20 6l-8 5-8-5v-.5c0-.3.2-.5.5-.5h15c.3 0 .5.2.5.5V6Z"/>
                </svg>
                <span>ahmdmizaki@gmail.com</span>
            </a>
        </div>
        <p>© {{ date('Y') }} My Portfolio. All rights reserved.</p>
    </footer>

    <!-- Script Transisi -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const container = document.getElementById("page-transition");

            container.classList.add("fade-enter");
            requestAnimationFrame(() => {
                container.classList.add("fade-enter-active");
            });

            document.querySelectorAll("a").forEach(link => {
                link.addEventListener("click", (e) => {
                    if (link.hostname === window.location.hostname && link.getAttribute("href") !== "#") {
                        e.preventDefault();
                        container.classList.remove("fade-enter", "fade-enter-active");
                        container.classList.add("fade-exit");
                        requestAnimationFrame(() => { container.classList.add("fade-exit-active"); });

                        setTimeout(() => { window.location = link.href; }, 400);
                    }
                });
            });
        });
    </script>

    <!-- Particle Script -->
    <script>
        const canvas = document.getElementById('particleCanvas');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = Math.max(window.innerHeight, document.body.scrollHeight);
        }
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        const particles = [];
        const numParticles = 600; // tambah jadi 300 partikel
        let lastMouse = { x: canvas.width / 2, y: canvas.height / 2 };
        let velocity = { x: 0, y: 0 };

        document.addEventListener('mousemove', (e) => {
            velocity.x += (e.clientX - lastMouse.x) * 0.1;
            velocity.y += (e.clientY - lastMouse.y) * 0.1;
            lastMouse.x = e.clientX;
            lastMouse.y = e.clientY;
        });

        document.addEventListener('click', () => {
            particles.forEach(p => {
                const angle = Math.random() * Math.PI * 2;
                const speed = Math.random() * 10 + 5;
                p.x += Math.cos(angle) * 5;
                p.y += Math.sin(angle) * 5;
                p.speedX = Math.cos(angle) * speed;
                p.speedY = Math.sin(angle) * speed;
            });
        });

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 3 + 1;
                this.speedX = 0;
                this.speedY = 0;
            }

            update() {
                this.x += velocity.x * 0.05 + this.speedX;
                this.y += velocity.y * 0.05 + this.speedY;

                this.speedX *= 0.95;
                this.speedY *= 0.95;

                if (this.x < 0) this.x = canvas.width;
                if (this.x > canvas.width) this.x = 0;
                if (this.y < 0) this.y = canvas.height;
                if (this.y > canvas.height) this.y = 0;
            }

            draw(hue) {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fillStyle = `hsl(${hue}, 80%, 60%)`;
                ctx.fill();
            }
        }

        for (let i = 0; i < numParticles; i++) {
            particles.push(new Particle());
        }

        function connectParticles(hue) {
            for (let a = 0; a < particles.length; a++) {
                for (let b = a + 1; b < particles.length; b++) {
                    const dx = particles[a].x - particles[b].x;
                    const dy = particles[a].y - particles[b].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);

                    if (dist < 120) {
                        ctx.beginPath();
                        ctx.strokeStyle = `hsla(${hue}, 80%, 60%,${1 - dist / 120})`;
                        ctx.lineWidth = 1;
                        ctx.moveTo(particles[a].x, particles[a].y);
                        ctx.lineTo(particles[b].x, particles[b].y);
                        ctx.stroke();
                    }
                }
            }
        }

        let hue = 0;
        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            hue += 1;
            if (hue > 360) hue = 0;

            for (let p of particles) {
                p.update();
                p.draw(hue);
            }

            connectParticles(hue);

            velocity.x *= 0.97;
            velocity.y *= 0.97;

            requestAnimationFrame(animate);
        }

        animate();
    </script>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
      AOS.init({
        duration: 1000,
        once: false,
        mirror: true
      });
    </script>
</body>
</html>
