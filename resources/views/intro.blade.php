<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memory Lane</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            width: 100%;
            overflow: hidden;
            background: #071b16;
            color: #edf3ec;
            font-family: "DM Sans", sans-serif;
        }

        /* =====================================
           DYNAMIC COLOR BACKGROUND
        ===================================== */

        .background {
            position: fixed;
            inset: 0;
            overflow: hidden;
            z-index: 0;
            background:
                radial-gradient(
                    ellipse at 50% 50%,
                    #153b2d 0%,
                    #091c17 70%
                );
        }

        .color-layer {
            position: absolute;
            inset: -30%;
            opacity: 0;
            filter: blur(65px);
            transform: scale(1);
        }

        .color-green {
            background:
                radial-gradient(
                    ellipse at 30% 40%,
                    rgba(20, 180, 105, 0.55),
                    transparent 45%
                ),
                radial-gradient(
                    ellipse at 75% 70%,
                    rgba(30, 120, 80, 0.45),
                    transparent 48%
                );
            animation: colorGreen 24s ease-in-out infinite;
        }

        .color-blue {
            background:
                radial-gradient(
                    ellipse at 30% 35%,
                    rgba(35, 125, 220, 0.58),
                    transparent 45%
                ),
                radial-gradient(
                    ellipse at 75% 70%,
                    rgba(20, 90, 180, 0.48),
                    transparent 48%
                );
            animation: colorBlue 24s ease-in-out infinite;
        }

        .color-purple {
            background:
                radial-gradient(
                    ellipse at 35% 40%,
                    rgba(130, 75, 205, 0.55),
                    transparent 45%
                ),
                radial-gradient(
                    ellipse at 75% 70%,
                    rgba(90, 55, 160, 0.48),
                    transparent 48%
                );
            animation: colorPurple 24s ease-in-out infinite;
        }

        @keyframes colorGreen {
            0%, 100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }

            25% {
                opacity: 0;
                transform: scale(1.12) rotate(5deg);
            }
        }

        @keyframes colorBlue {
            0%, 20%, 100% {
                opacity: 0;
                transform: scale(1.08) rotate(-5deg);
            }

            30%, 55% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }

            65% {
                opacity: 0;
                transform: scale(1.12) rotate(5deg);
            }
        }

        @keyframes colorPurple {
            0%, 55%, 100% {
                opacity: 0;
                transform: scale(1.08) rotate(5deg);
            }

            65%, 85% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }

            95% {
                opacity: 0;
                transform: scale(1.12) rotate(-5deg);
            }
        }

        /* DARK OVERLAY */

        .background::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(
                    ellipse at center,
                    transparent 15%,
                    rgba(3, 12, 10, 0.48) 100%
                );
            pointer-events: none;
        }

        /* =====================================
           AMBIENT LIGHT
        ===================================== */

        .ambient {
            position: fixed;
            width: 600px;
            height: 600px;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);

            background: radial-gradient(
                circle,
                rgba(170, 220, 190, 0.14) 0%,
                rgba(110, 180, 160, 0.06) 38%,
                transparent 72%
            );

            filter: blur(40px);
            animation: ambientBreathing 9s ease-in-out infinite alternate;
            pointer-events: none;
            z-index: 1;
        }

        @keyframes ambientBreathing {
            0% {
                transform: translate(-50%, -50%) scale(0.8);
                opacity: 0.55;
            }

            100% {
                transform: translate(-50%, -50%) scale(1.2);
                opacity: 1;
            }
        }

        /* =====================================
           DREAMY PARTICLES
        ===================================== */

        .particles {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 2;
        }

        .particle {
            position: absolute;
            width: var(--size);
            height: var(--size);
            left: var(--x);
            top: var(--y);
            border-radius: 50%;

            background: radial-gradient(
                circle,
                rgba(255, 255, 245, 1) 0%,
                rgba(220, 247, 235, 0.95) 22%,
                rgba(150, 220, 195, 0.7) 48%,
                rgba(110, 180, 170, 0.12) 78%,
                transparent 100%
            );

            box-shadow:
                0 0 5px rgba(223, 255, 240, 0.8),
                0 0 13px rgba(164, 231, 205, 0.55),
                0 0 27px rgba(125, 205, 180, 0.28);

            opacity: var(--opacity);

            animation:
                particleFloat var(--duration) ease-in-out var(--delay) infinite alternate,
                particleGlow var(--glow-duration) ease-in-out var(--delay) infinite alternate;
        }

        .particle::before {
            content: "";
            position: absolute;
            width: 340%;
            height: 340%;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            border-radius: 50%;

            background: radial-gradient(
                circle,
                rgba(180, 245, 210, 0.3) 0%,
                rgba(120, 210, 175, 0.13) 32%,
                transparent 72%
            );

            filter: blur(6px);
            z-index: -1;
        }

        .particle::after {
            content: "";
            position: absolute;
            inset: -100%;
            border-radius: 50%;

            background: radial-gradient(
                circle,
                rgba(238, 255, 250, 0.17),
                transparent 65%
            );

            filter: blur(8px);
            z-index: -2;
        }

        @keyframes particleFloat {
            0% {
                transform: translate3d(0, 0, 0);
            }

            50% {
                transform: translate3d(var(--drift), -22px, 0);
            }

            100% {
                transform: translate3d(
                    calc(var(--drift) * -0.6),
                    18px,
                    0
                );
            }
        }

        @keyframes particleGlow {
            0% {
                opacity: calc(var(--opacity) * 0.55);
                filter: brightness(0.75);
            }

            100% {
                opacity: var(--opacity);
                filter: brightness(1.35);
            }
        }

        /* =====================================
           MAIN CONTENT
        ===================================== */

        .content {
            position: relative;
            z-index: 5;
            min-height: 100vh;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            text-align: center;
            padding: 30px;
        }

        .eyebrow {
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: rgba(208, 228, 207, 0.65);
            margin-bottom: 27px;
            animation: fadeUp 1.5s ease both;
        }

        .logo {
            font-family: "Playfair Display", serif;
            font-size: clamp(48px, 8vw, 88px);
            font-weight: 400;
            letter-spacing: -2px;
            color: #eef4e9;

            text-shadow:
                0 0 35px rgba(220, 245, 230, 0.16);

            animation: fadeUp 1.7s ease both;
        }

        .tagline {
            margin-top: 20px;
            font-size: 13px;
            font-weight: 300;
            letter-spacing: 1.8px;
            color: rgba(223, 235, 230, 0.75);
            animation: fadeUp 2s ease both;
        }

        .enter-button {
            margin-top: 55px;
            padding: 16px 36px;

            border: 1px solid rgba(211, 235, 225, 0.36);
            border-radius: 50px;

            background: rgba(220, 240, 235, 0.06);
            color: #edf4ef;

            text-decoration: none;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 3px;

            transition: all 0.4s ease;
            backdrop-filter: blur(10px);

            animation: fadeUp 2.3s ease both;
        }

        .enter-button:hover {
            background: rgba(210, 239, 227, 0.16);
            border-color: rgba(221, 244, 230, 0.75);

            box-shadow:
                0 0 35px rgba(151, 209, 190, 0.2);

            transform: translateY(-3px);
        }

        .footer {
            position: absolute;
            bottom: 35px;
            left: 0;
            width: 100%;

            text-align: center;
            font-size: 9px;
            letter-spacing: 4px;

            color: rgba(211, 229, 220, 0.42);

            animation: fadeUp 2.6s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =====================================
           WHISPERS OF MEMORY
        ===================================== */

        .quote-container {
            position: absolute;
            left: 50%;
            bottom: 105px;
            transform: translateX(-50%);

            width: min(90%, 650px);
            min-height: 65px;

            display: flex;
            justify-content: center;
            align-items: center;

            text-align: center;
            pointer-events: none;
        }

        .memory-quote {
            position: absolute;
            width: 100%;

            font-family: "Playfair Display", serif;
            font-size: clamp(15px, 2vw, 19px);
            font-weight: 400;
            font-style: italic;
            line-height: 1.8;
            letter-spacing: 0.5px;

            color: rgba(235, 245, 235, 0.82);

            text-shadow:
                0 0 25px rgba(200, 235, 215, 0.16);

            opacity: 0;
            filter: blur(12px);

            transform: translateY(18px) scale(0.97);
        }

        .memory-quote.show {
            animation: quoteAppear 1.5s cubic-bezier(.2, .7, .2, 1) forwards;
        }

        .memory-quote.hide {
            animation: quoteDisappear 1.2s ease forwards;
        }

        @keyframes quoteAppear {
            0% {
                opacity: 0;
                filter: blur(12px);
                transform: translateY(18px) scale(0.97);
                letter-spacing: 2px;
            }

            100% {
                opacity: 1;
                filter: blur(0);
                transform: translateY(0) scale(1);
                letter-spacing: 0.5px;
            }
        }

        @keyframes quoteDisappear {
            0% {
                opacity: 1;
                filter: blur(0);
                transform: translateY(0) scale(1);
            }

            100% {
                opacity: 0;
                filter: blur(10px);
                transform: translateY(-15px) scale(1.02);
            }
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 600px) {
            .logo {
                font-size: 54px;
            }

            .tagline {
                font-size: 11px;
                letter-spacing: 1px;
            }

            .ambient {
                width: 350px;
                height: 350px;
            }

            .footer {
                font-size: 8px;
                letter-spacing: 3px;
            }

            .quote-container {
                bottom: 95px;
                width: 85%;
            }

            .memory-quote {
                font-size: 14px;
            }
        }

        /* =====================================
           REDUCED MOTION
        ===================================== */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>

    <!-- BACKGROUND -->
    <div class="background">
        <div class="color-layer color-green"></div>
        <div class="color-layer color-blue"></div>
        <div class="color-layer color-purple"></div>
    </div>

    <!-- AMBIENT LIGHT -->
    <div class="ambient"></div>

    <!-- PARTICLES -->
    <div class="particles" id="particles"></div>

    <!-- MAIN CONTENT -->
    <main class="content">

        <p class="eyebrow">
            A little place to keep
        </p>

        <h1 class="logo">
            memory lane
        </h1>

        <p class="tagline">
            Every moment deserves to be remembered.
        </p>

        <!-- WHISPERS OF MEMORY -->
        <div class="quote-container">
            <p class="memory-quote" id="memoryQuote"></p>
        </div>

        <a href="{{ route('dashboard') }}" class="enter-button">
            ENTER YOUR WORLD
        </a>

        <div class="footer">
            A PLACE FOR YOUR MEMORIES
        </div>

    </main>

    <!-- PARTICLE GENERATOR -->
    <script>
        const particleContainer = document.getElementById("particles");

        const particleCount = 55;

        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement("span");

            particle.className = "particle";

            const size = Math.random() * 3 + 1.5;
            const x = Math.random() * 100;
            const y = Math.random() * 100;
            const duration = Math.random() * 12 + 9;
            const glowDuration = Math.random() * 4 + 3;
            const delay = Math.random() * -20;
            const drift = Math.random() * 70 - 35;
            const opacity = Math.random() * 0.55 + 0.25;

            particle.style.setProperty("--size", `${size}px`);
            particle.style.setProperty("--x", `${x}%`);
            particle.style.setProperty("--y", `${y}%`);
            particle.style.setProperty("--duration", `${duration}s`);
            particle.style.setProperty("--glow-duration", `${glowDuration}s`);
            particle.style.setProperty("--delay", `${delay}s`);
            particle.style.setProperty("--drift", `${drift}px`);
            particle.style.setProperty("--opacity", opacity);

            particleContainer.appendChild(particle);
        }
    </script>

    <!-- WHISPERS OF MEMORY -->
    <script>
        const quotes = [
            {
                text: "Some moments are too beautiful to be forgotten.",
                language: "en"
            },
            {
                text: "Tidak semua yang berlalu benar-benar pergi.",
                language: "id"
            },
            {
                text: "We keep pieces of the past in everything we do.",
                language: "en"
            },
            {
                text: "Ada kenangan yang diam-diam masih terasa seperti rumah.",
                language: "id"
            },
            {
                text: "The smallest moments often leave the deepest marks.",
                language: "en"
            },
            {
                text: "Waktu boleh berjalan, tapi kenangan punya caranya sendiri untuk tinggal.",
                language: "id"
            },
            {
                text: "Perhaps memories are how time learns to stay.",
                language: "en"
            },
            {
                text: "Beberapa cerita tidak pernah selesai, hanya berhenti diceritakan.",
                language: "id"
            },
            {
                text: "One day, these ordinary days will become beautiful memories.",
                language: "en"
            },
            {
                text: "Di antara banyak hal yang berubah, ada kenangan yang tetap sama.",
                language: "id"
            },
            {
                text: "Somewhere in time, we left a piece of ourselves.",
                language: "en"
            },
            {
                text: "Mungkin yang paling indah bukan saatnya, melainkan kenangan tentangnya.",
                language: "id"
            },
            {
                text: "Even the quietest moments can echo forever.",
                language: "en"
            },
            {
                text: "Ada hal-hal sederhana yang kelak ingin kita ulang sekali lagi.",
                language: "id"
            },
            {
                text: "Time passes, but the feeling stays.",
                language: "en"
            },
            {
                text: "Kita tidak bisa kembali, tapi kita selalu bisa mengenang.",
                language: "id"
            },
            {
                text: "Some memories feel like a place we never left.",
                language: "en"
            },
            {
                text: "Barangkali kenangan adalah cara hati menyimpan waktu.",
                language: "id"
            }
        ];

        const quoteElement = document.getElementById("memoryQuote");

        let previousQuote = -1;

        function showRandomQuote() {
            let randomIndex;

            do {
                randomIndex = Math.floor(Math.random() * quotes.length);
            } while (randomIndex === previousQuote);

            previousQuote = randomIndex;

            const selectedQuote = quotes[randomIndex];

            quoteElement.classList.remove("show", "hide");

            quoteElement.textContent = selectedQuote.text;
            quoteElement.setAttribute("lang", selectedQuote.language);

            void quoteElement.offsetWidth;

            quoteElement.classList.add("show");

            setTimeout(() => {
                quoteElement.classList.remove("show");
                quoteElement.classList.add("hide");
            }, 5500);

            const nextInterval = Math.random() * 7000 + 8000;

            setTimeout(showRandomQuote, nextInterval);
        }

        setTimeout(showRandomQuote, 3500);
    </script>

</body>
</html>