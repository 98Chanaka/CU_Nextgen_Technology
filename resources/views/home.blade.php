<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CU NextGen Technology — Innovate. Develop. Deliver.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg: #0a0d13;
            --bg-alt: #10141b;
            --surface: #141922;
            --surface-2: #1a2029;
            --line: #232a35;
            --blue: #3a63ea;
            --blue-bright: #5c85ff;
            --blue-deep: #16266b;
            --steel: #7b8593;
            --text: #eef1f6;
            --text-mute: #9aa3b3;
            --text-faint: #616b7a;
            --radius: 3px;
            --display: 'Chakra Petch', sans-serif;
            --body: 'Inter', sans-serif;
            --mono: 'JetBrains Mono', monospace;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--body);
            line-height: 1.6;
            overflow-x: hidden;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            * {
                animation-duration: 0.001ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.001ms !important;
            }
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            display: block;
            max-width: 100%;
        }

        .wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 32px;
        }

        h1,
        h2,
        h3,
        h4 {
            font-family: var(--display);
            font-weight: 600;
            letter-spacing: 0.01em;
            line-height: 1.15;
        }

        .eyebrow {
            font-family: var(--mono);
            font-size: 12px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--blue-bright);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .eyebrow::before {
            content: "";
            width: 18px;
            height: 2px;
            background: var(--blue-bright);
            display: inline-block;
        }

        ::selection {
            background: var(--blue);
            color: #fff;
        }

        :focus-visible {
            outline: 2px solid var(--blue-bright);
            outline-offset: 3px;
        }

        /* ---------- global page-wide ambient background ---------- */
        .global-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background:
                radial-gradient(circle at 20% 25%, rgba(58, 99, 234, 0.16), transparent 45%),
                radial-gradient(circle at 82% 70%, rgba(92, 133, 255, 0.13), transparent 45%),
                radial-gradient(circle at 50% 100%, rgba(123, 133, 147, 0.09), transparent 55%);
            background-size: 180% 180%, 180% 180%, 160% 160%;
            animation: globalDrift 28s ease-in-out infinite alternate;
        }

        .global-bg::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1.4px);
            background-size: 30px 30px;
            animation: globalDust 70s linear infinite;
            opacity: 0.55;
        }

        @keyframes globalDrift {
            0% {
                background-position: 0% 0%, 100% 100%, 50% 100%;
            }

            50% {
                background-position: 30% 40%, 68% 55%, 60% 78%;
            }

            100% {
                background-position: 58% 18%, 40% 82%, 48% 60%;
            }
        }

        @keyframes globalDust {
            from {
                background-position: 0 0;
            }

            to {
                background-position: 300px 300px;
            }
        }

        main {
            position: relative;
            z-index: 1;
        }

        /* ---------- pixel canvas signature element ---------- */
        .pixel-field {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }

        canvas.pixels {
            display: block;
            width: 100%;
            height: 100%;
        }

        /* ---------- NAV ---------- */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: rgba(10, 13, 19, 0.78);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--line);
        }

        nav {
            max-width: 1180px;
            margin: 0 auto;
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 6px;
        }

        .brand-name {
            font-family: var(--display);
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        .brand-name span {
            color: var(--blue-bright);
        }

        .brand-tag {
            font-family: var(--mono);
            font-size: 9px;
            letter-spacing: 0.16em;
            color: var(--text-faint);
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            gap: 34px;
            align-items: center;
        }

        .nav-links a {
            font-size: 14px;
            color: var(--text-mute);
            font-weight: 500;
            position: relative;
            padding: 4px 0;
            transition: color .2s ease;
        }

        .nav-links a:hover {
            color: var(--text);
        }

        .nav-links a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -2px;
            width: 0;
            height: 1px;
            background: var(--blue-bright);
            transition: width .25s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-cta {
            font-family: var(--mono);
            font-size: 12px;
            letter-spacing: 0.04em;
            padding: 10px 18px;
            border: 1px solid var(--blue);
            border-radius: var(--radius);
            color: var(--text);
            transition: all .2s ease;
            white-space: nowrap;
        }

        .nav-cta:hover {
            background: var(--blue);
            box-shadow: 0 0 24px -6px var(--blue);
        }

        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px;
        }

        .menu-toggle span {
            width: 22px;
            height: 2px;
            background: var(--text);
        }

        /* ---------- HERO ---------- */
        .hero {
            position: relative;
            padding: 180px 0 120px;
            overflow: hidden;
            border-bottom: 1px solid var(--line);
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 900px 500px at 82% 8%, rgba(58, 99, 234, 0.22), transparent 60%),
                radial-gradient(ellipse 700px 500px at 10% 90%, rgba(58, 99, 234, 0.10), transparent 60%);
            pointer-events: none;
        }

        .hero-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 64px;
            align-items: center;
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 62px);
            margin: 22px 0 24px;
        }

        .hero h1 em {
            font-style: normal;
            color: var(--blue-bright);
        }

        .hero p.lede {
            font-size: 17px;
            color: var(--text-mute);
            max-width: 46ch;
            margin-bottom: 36px;
        }

        .hero-actions {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 52px;
        }

        .btn {
            font-family: var(--mono);
            font-size: 13px;
            letter-spacing: 0.03em;
            padding: 14px 26px;
            border-radius: var(--radius);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all .2s ease;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .btn-primary {
            background: var(--blue);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--blue-bright);
            box-shadow: 0 0 30px -6px var(--blue-bright);
            transform: translateY(-1px);
        }

        .btn-ghost {
            border-color: var(--line);
            color: var(--text-mute);
        }

        .btn-ghost:hover {
            border-color: var(--steel);
            color: var(--text);
        }

        .btn-primary:focus-visible,
        .btn-ghost:focus-visible,
        .nav-cta:focus-visible {
            outline-offset: 3px;
        }

        .capabilities {
            display: flex;
            flex-wrap: nowrap;
            gap: 10px;
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: visible;
            padding: 4px 2px 10px;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .capabilities::-webkit-scrollbar {
            display: none;
        }

        .cap-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 16px 9px 10px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: var(--surface);
            flex: 1 1 0;
            justify-content: center;
            overflow: hidden;
            animation: capFloat 4.5s ease-in-out infinite;
            transition: border-color .3s ease, background .3s ease, transform .3s ease, box-shadow .3s ease;
        }

        .cap-card:nth-child(1) {
            animation-delay: 0s;
        }

        .cap-card:nth-child(2) {
            animation-delay: .35s;
        }

        .cap-card:nth-child(3) {
            animation-delay: .7s;
        }

        .cap-card:nth-child(4) {
            animation-delay: 1.05s;
        }

        @keyframes capFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-4px);
            }
        }

        .cap-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: -60%;
            width: 50%;
            height: 100%;
            background: linear-gradient(115deg, transparent, rgba(255, 255, 255, 0.14), transparent);
            transform: skewX(-20deg);
            animation: capShine 5s ease-in-out infinite;
            pointer-events: none;
        }

        .cap-card:nth-child(2)::before {
            animation-delay: .6s;
        }

        .cap-card:nth-child(3)::before {
            animation-delay: 1.2s;
        }

        .cap-card:nth-child(4)::before {
            animation-delay: 1.8s;
        }

        @keyframes capShine {
            0% {
                left: -60%;
            }

            35%,
            100% {
                left: 130%;
            }
        }

        .cap-card:hover {
            border-color: var(--blue);
            background: var(--surface-2);
            transform: translateY(-5px) scale(1.03) !important;
            box-shadow: 0 18px 34px -18px rgba(58, 99, 234, 0.6);
            z-index: 2;
            animation-play-state: paused;
        }

        .cap-icon {
            position: relative;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(58, 99, 234, 0.14);
            color: var(--blue-bright);
            flex-shrink: 0;
            transition: transform .35s cubic-bezier(.2, .8, .2, 1), background .3s ease, color .3s ease;
        }

        .cap-icon::after {
            content: "";
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 1px solid var(--blue);
            opacity: 0;
            animation: capPulse 2.6s ease-out infinite;
        }

        .cap-card:nth-child(2) .cap-icon::after {
            animation-delay: .65s;
        }

        .cap-card:nth-child(3) .cap-icon::after {
            animation-delay: 1.3s;
        }

        .cap-card:nth-child(4) .cap-icon::after {
            animation-delay: 1.95s;
        }

        @keyframes capPulse {
            0% {
                opacity: 0.55;
                transform: scale(0.8);
            }

            80%,
            100% {
                opacity: 0;
                transform: scale(1.55);
            }
        }

        .cap-icon svg {
            width: 14px;
            height: 14px;
            position: relative;
            z-index: 1;
        }

        .cap-card:hover .cap-icon {
            transform: rotate(-10deg) scale(1.15);
            background: var(--blue);
            color: #fff;
        }

        .cap-label {
            font-family: var(--mono);
            font-size: 12px;
            color: var(--text-mute);
            white-space: nowrap;
            position: relative;
            z-index: 1;
        }

        .cap-card:hover .cap-label {
            color: var(--text);
        }

        .hero-visual {
            position: relative;
            aspect-ratio: 1/1;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid var(--line);
            background: var(--bg-alt);
        }

        .hero-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-visual .pixel-field {
            mix-blend-mode: screen;
            opacity: 0.9;
        }

        .hero-visual::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 55%, rgba(10, 13, 19, 0.85));
            pointer-events: none;
        }

        .hero-visual-caption {
            position: absolute;
            left: 20px;
            bottom: 16px;
            z-index: 3;
            font-family: var(--mono);
            font-size: 11px;
            color: var(--text-mute);
            letter-spacing: 0.06em;
        }

        /* ---------- SECTION shared ---------- */
        section {
            padding: 110px 0;
            position: relative;
        }

        .section-head {
            max-width: 640px;
            margin-bottom: 64px;
        }

        .section-head h2 {
            font-size: clamp(28px, 3.4vw, 40px);
            margin-top: 16px;
        }

        .section-head p {
            color: var(--text-mute);
            margin-top: 16px;
            font-size: 15.5px;
        }

        .divider {
            height: 1px;
            width: 100%;
            background: repeating-linear-gradient(90deg, var(--line) 0 6px, transparent 6px 11px);
        }

        /* ---------- SERVICES ---------- */
        #services {
            position: relative;
            overflow: hidden;
        }

        .services-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background: rgba(16, 20, 27, 0.85);
        }

        .services-bg-svg {
            width: 100%;
            height: 100%;
            display: block;
            opacity: 0.9;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .service-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 32px 28px;
            position: relative;
            overflow: hidden;
            transition: transform .35s cubic-bezier(.2, .8, .2, 1), border-color .35s ease, box-shadow .35s ease, background .35s ease;
        }

        .service-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(58, 99, 234, 0.14), transparent 55%);
            opacity: 0;
            transition: opacity .35s ease;
            pointer-events: none;
        }

        .service-card::after {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            height: 2px;
            width: 0;
            background: linear-gradient(90deg, var(--blue), var(--blue-bright));
            transition: width .4s ease;
        }

        .service-card:hover {
            transform: translateY(-6px);
            border-color: var(--blue);
            background: var(--surface-2);
            box-shadow: 0 18px 40px -20px rgba(58, 99, 234, 0.45);
        }

        .service-card:hover::before {
            opacity: 1;
        }

        .service-card:hover::after {
            width: 100%;
        }

        .service-num {
            font-family: var(--mono);
            font-size: 11px;
            color: var(--text-faint);
            letter-spacing: 0.1em;
            position: relative;
            z-index: 1;
        }

        .service-icon {
            width: 40px;
            height: 40px;
            margin: 20px 0 18px;
            border: 1px solid var(--blue);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue-bright);
            font-size: 18px;
            position: relative;
            z-index: 1;
            transition: transform .4s cubic-bezier(.2, .8, .2, 1), background .35s ease, color .35s ease;
        }

        .service-card:hover .service-icon {
            transform: rotate(-8deg) scale(1.12);
            background: var(--blue);
            color: #fff;
        }

        .service-card h3 {
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: 600;
            position: relative;
            z-index: 1;
        }

        .service-card p {
            font-size: 14px;
            color: var(--text-mute);
            position: relative;
            z-index: 1;
        }

        /* ---------- PROCESS ---------- */
        .process {
            position: relative;
            overflow: hidden;
            background: rgba(16, 20, 27, 0.88);
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }

        .process-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        .process-bg-svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .flow-diagram {
            position: relative;
            margin: 8px 0 44px;
            z-index: 1;
        }

        .flow-svg {
            width: 100%;
            height: auto;
            display: block;
            overflow: visible;
        }

        .flow-path-anim {
            animation: flowDash 2.2s linear infinite;
        }

        @keyframes flowDash {
            to {
                stroke-dashoffset: -32;
            }
        }

        .flow-node circle {
            transition: r .3s ease;
        }

        .process-steps {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            counter-reset: step;
        }

        .step {
            position: relative;
            padding: 28px 22px 26px;
            border-radius: 8px;
            transition: transform .35s cubic-bezier(.2, .8, .2, 1), background .35s ease;
        }

        .step:hover {
            transform: translateY(-4px);
            background: rgba(58, 99, 234, 0.06);
        }

        .step-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            border: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue-bright);
            margin-bottom: 16px;
            transition: transform .4s cubic-bezier(.2, .8, .2, 1), border-color .35s ease, background .35s ease, color .35s ease;
        }

        .step-icon svg {
            width: 20px;
            height: 20px;
        }

        .step:hover .step-icon {
            transform: scale(1.1) rotate(-6deg);
            border-color: var(--blue);
            background: var(--blue);
            color: #fff;
        }

        .step-index {
            font-family: var(--display);
            font-size: 44px;
            font-weight: 700;
            color: transparent;
            -webkit-text-stroke: 1px var(--steel);
            display: block;
            margin-bottom: 18px;
        }

        .step h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: var(--blue-bright);
        }

        .step p {
            font-size: 14.5px;
            color: var(--text-mute);
            max-width: 34ch;
        }

        .step-line {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--line);
            overflow: hidden;
        }

        .step-line::after {
            content: "";
            position: absolute;
            inset: 0;
            background: var(--blue);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .6s ease;
        }

        .step.in-view .step-line::after {
            transform: scaleX(1);
        }

        /* ---------- WHY US ---------- */
        #why {
            position: relative;
            overflow: hidden;
        }

        .why-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        .why-bg-svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .why {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 70px;
            align-items: start;
        }

        .why-copy p {
            color: var(--text-mute);
            font-size: 15.5px;
            margin-bottom: 18px;
            max-width: 48ch;
        }

        /* Code-card graphic in the "why" column */
        .code-card {
            margin-top: 28px;
            border: 1px solid var(--line);
            border-radius: 10px;
            overflow: hidden;
            background: var(--surface);
            box-shadow: 0 24px 50px -30px rgba(0, 0, 0, 0.6);
            max-width: 440px;
            animation: codeCardFloat 6s ease-in-out infinite;
        }

        @keyframes codeCardFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .code-card-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            background: var(--surface-2);
            border-bottom: 1px solid var(--line);
        }

        .dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            display: inline-block;
        }

        .dot-r {
            background: #ea5a5a;
        }

        .dot-y {
            background: #e8b84b;
        }

        .dot-g {
            background: #4bc97a;
        }

        .code-card-title {
            font-family: var(--mono);
            font-size: 11px;
            color: var(--text-faint);
            margin-left: 8px;
            letter-spacing: 0.04em;
        }

        .code-card-body {
            padding: 18px 18px 20px;
        }

        .code-line {
            font-family: var(--mono);
            font-size: 13px;
            line-height: 1.9;
            white-space: pre;
            opacity: 0;
            animation: codeLineIn .5s ease forwards;
        }

        .code-line:nth-child(1) {
            animation-delay: .2s;
        }

        .code-line:nth-child(2) {
            animation-delay: .7s;
        }

        .code-line:nth-child(3) {
            animation-delay: 1.2s;
        }

        .code-line:nth-child(4) {
            animation-delay: 1.7s;
        }

        @keyframes codeLineIn {
            from {
                opacity: 0;
                transform: translateX(-6px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .tok-com {
            color: var(--text-faint);
        }

        .tok-kw {
            color: var(--blue-bright);
            font-weight: 600;
        }

        .tok-str {
            color: var(--steel);
        }

        .tok-ok {
            color: #4bc97a;
        }

        .tok-cursor {
            color: var(--blue-bright);
            animation: blink 1s step-end infinite;
        }

        @keyframes blink {
            50% {
                opacity: 0;
            }
        }

        .why-list {
            display: flex;
            flex-direction: column;
            gap: 0;
            position: relative;
            z-index: 1;
        }

        .why-item {
            display: flex;
            gap: 20px;
            padding: 22px 18px;
            border-top: 1px solid var(--line);
            border-radius: 6px;
            margin: 0 -18px;
            transition: background .3s ease, transform .3s ease;
        }

        .why-item:last-child {
            border-bottom: 1px solid var(--line);
        }

        .why-item:hover {
            background: rgba(58, 99, 234, 0.07);
            transform: translateX(6px);
        }

        .why-item .mark {
            font-family: var(--mono);
            color: var(--blue-bright);
            font-size: 13px;
            padding-top: 2px;
            transition: transform .3s ease;
        }

        .why-item:hover .mark {
            transform: translateX(4px);
        }

        .why-item h4 {
            font-size: 15.5px;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .why-item p {
            font-size: 13.8px;
            color: var(--text-mute);
        }

        /* ---------- STACK MARQUEE ---------- */
        .stack {
            padding: 64px 0;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
            background: rgba(16, 20, 27, 0.88);
        }

        .stack-label {
            font-family: var(--mono);
            font-size: 11px;
            letter-spacing: 0.18em;
            color: var(--text-faint);
            text-transform: uppercase;
            text-align: center;
            margin-bottom: 30px;
        }

        .marquee {
            overflow: hidden;
            -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
            mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
        }

        .marquee-track {
            display: flex;
            gap: 56px;
            width: max-content;
            animation: scroll 32s linear infinite;
        }

        @keyframes scroll {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        .marquee-track span {
            font-family: var(--mono);
            font-size: 15px;
            color: var(--text-mute);
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 56px;
        }

        .marquee-track span::after {
            content: "◆";
            color: var(--blue);
            font-size: 9px;
        }

        /* ---------- CTA BAND ---------- */
        .cta-band {
            position: relative;
            padding: 100px 0;
            text-align: center;
            overflow: hidden;
            border-bottom: 1px solid var(--line);
        }

        .cta-band h2 {
            font-size: clamp(28px, 4vw, 44px);
            margin-bottom: 22px;
        }

        .cta-band p {
            color: var(--text-mute);
            margin-bottom: 38px;
            font-size: 16px;
        }

        .cta-band .btn-primary {
            padding: 16px 34px;
            font-size: 14px;
        }

        /* ---------- CONTACT ---------- */
        .contact-grid {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 70px;
        }

        .contact-info dl {
            display: flex;
            flex-direction: column;
            gap: 26px;
            margin-top: 30px;
        }

        .contact-info dt {
            font-family: var(--mono);
            font-size: 11px;
            letter-spacing: 0.1em;
            color: var(--text-faint);
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .contact-info dd {
            font-size: 15px;
            color: var(--text);
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .field label {
            font-family: var(--mono);
            font-size: 11px;
            letter-spacing: 0.08em;
            color: var(--text-faint);
            text-transform: uppercase;
        }

        .field input,
        .field textarea {
            background: var(--surface);
            border: 1px solid var(--line);
            color: var(--text);
            padding: 13px 14px;
            border-radius: var(--radius);
            font-family: var(--body);
            font-size: 14.5px;
            transition: border-color .2s ease;
        }

        .field input:focus,
        .field textarea:focus {
            outline: none;
            border-color: var(--blue);
        }

        .field textarea {
            resize: vertical;
            min-height: 110px;
        }

        .form-note {
            font-size: 12.5px;
            color: var(--text-faint);
            margin-top: 4px;
        }

        /* ---------- FOOTER ---------- */
        footer {
            padding: 56px 0 40px;
            position: relative;
            z-index: 1;
        }

        .footer-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 40px;
            flex-wrap: wrap;
            padding-bottom: 40px;
            border-bottom: 1px solid var(--line);
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .footer-brand img {
            width: 34px;
            height: 34px;
            border-radius: 5px;
            object-fit: cover;
        }

        .footer-links {
            display: flex;
            gap: 48px;
            flex-wrap: wrap;
        }

        .footer-col h5 {
            font-family: var(--mono);
            font-size: 11px;
            letter-spacing: 0.1em;
            color: var(--text-faint);
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .footer-col a {
            display: block;
            font-size: 13.5px;
            color: var(--text-mute);
            margin-bottom: 10px;
            transition: color .2s ease;
        }

        .footer-col a:hover {
            color: var(--text);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            padding-top: 24px;
            font-size: 12.5px;
            color: var(--text-faint);
            flex-wrap: wrap;
            gap: 10px;
        }

        [data-reveal] {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity .7s ease, transform .7s ease;
        }

        [data-reveal].visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width:900px) {
            .hero-grid {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 150px 0 80px;
            }

            .hero-visual {
                max-width: 420px;
            }

            .services-grid {
                grid-template-columns: 1fr 1fr;
            }

            .process-steps {
                grid-template-columns: 1fr;
            }

            .why {
                grid-template-columns: 1fr;
            }

            .contact-grid {
                grid-template-columns: 1fr;
            }

            .nav-links {
                display: none;
            }

            .menu-toggle {
                display: flex;
            }
        }

        @media (max-width:560px) {
            .wrap {
                padding: 0 20px;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }

            section {
                padding: 76px 0;
            }

            .footer-links {
                gap: 30px;
            }

            .capabilities {
                flex-wrap: nowrap;
                overflow-x: auto;
                justify-content: flex-start;
                margin: 0 -20px;
                padding-left: 20px;
                padding-right: 20px;
            }

            .cap-card {
                flex: 0 0 auto;
            }
        }
    </style>
</head>

<body>

    <!-- Page-wide ambient background: fixed behind every section, drifts slowly
     for the whole scroll length. Purely CSS (cheap to run), sits below all
     content, and each section's own local motion (pixel canvases, SVGs)
     layers on top of it. Edit colors/speed in .global-bg / @keyframes globalDrift below. -->
    <div class="global-bg" aria-hidden="true"></div>

    <header>
        <nav>
            <a href="#top" class="brand">
                <img src="data:image/jpeg;base64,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"
                    alt="CU NextGen Technology logo">
                <div>
                    <div class="brand-name">CU <span>NextGen</span></div>
                    <div class="brand-tag">Technology</div>
                </div>
            </a>
            <div class="nav-links">
                <a href="#services">Services</a>
                <a href="#process">Process</a>
                <a href="#why">Why Us</a>
                <a href="#stack">Stack</a>
                <a href="#contact">Contact</a>
            </div>
            <a href="#contact" class="nav-cta">Start a project</a>
            <button class="menu-toggle" aria-label="Toggle menu"
                onclick="document.querySelector('.nav-links').classList.toggle('open')"><span></span><span></span><span></span></button>
        </nav>
    </header>

    <main id="top">

        <section class="hero">
            <div class="pixel-field"><canvas class="pixels" id="heroCanvas"></canvas></div>
            <div class="wrap hero-grid">
                <div>
                    <p class="eyebrow">Software development studio</p>
                    <h1>We build the software<br>that runs your <em>next</em> move.</h1>
                    <p class="lede">CU NextGen Technology designs, engineers and ships web, mobile and cloud products
                        for teams who need to move from idea to production without cutting corners.</p>
                    <div class="hero-actions">
                        <a href="#contact" class="btn btn-primary">Start a project →</a>
                        <a href="#services" class="btn btn-ghost">See what we build</a>
                    </div>
                    <div class="capabilities" data-reveal>
                        <div class="cap-card">
                            <span class="cap-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.6">
                                    <rect x="3" y="4" width="18" height="13" rx="2" />
                                    <path d="M8 21h8M12 17v4" />
                                </svg></span>
                            <span class="cap-label">Web Platforms</span>
                        </div>
                        <div class="cap-card">
                            <span class="cap-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.6">
                                    <rect x="7" y="2" width="10" height="20" rx="2" />
                                    <path d="M11 18h2" />
                                </svg></span>
                            <span class="cap-label">Mobile Apps</span>
                        </div>
                        <div class="cap-card">
                            <span class="cap-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.6">
                                    <path d="M17.5 19H7a4.5 4.5 0 0 1-1-8.9A6 6 0 0 1 17.7 8H18a4 4 0 0 1 1.5 7.7" />
                                </svg></span>
                            <span class="cap-label">Cloud &amp; DevOps</span>
                        </div>
                        <div class="cap-card">
                            <span class="cap-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.6">
                                    <circle cx="12" cy="12" r="3" />
                                    <path
                                        d="M12 3v3M12 18v3M4.2 7.5l2.6 1.5M17.2 15l2.6 1.5M4.2 16.5l2.6-1.5M17.2 9l2.6-1.5" />
                                </svg></span>
                            <span class="cap-label">AI Integrations</span>
                        </div>
                    </div>
                </div>
                <div class="hero-visual" data-reveal>
                    <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAQDAwMDAgQDAwMEBAQFBgoGBgUFBgwICQcKDgwPDg4MDQ0PERYTDxAVEQ0NExoTFRcYGRkZDxIbHRsYHRYYGRj/2wBDAQQEBAYFBgsGBgsYEA0QGBgYGBgYGBgYGBgYGBgYGBgYGBgYGBgYGBgYGBgYGBgYGBgYGBgYGBgYGBgYGBgYGBj/wAARCAOEA4QDASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwD5BX8896cELHmge2KevA710GCHAdABUyp3qJRmTjgDrVhQSQKAHAYHJzn0qVcFsEfSo1HzHoanRfm4A/woGOReAf0qZcbTkHrTFQ4BB/CrEXzNg4Bx1pAOQDkHOalCjdhe/SlWM45BP0qeCMdQCc/pSAVYzsAxzU8cZxuCg4pAmGP16VNErAcnGentQA8MoQKckqeanDbgMkg9sDrRGqiP5ufXjrTWJIXH3m6HPAoGSnawA4BHbPWrEa/3evvVSFR5vzH8T0rRVV8kHgAn8qAHoACecqeuasRdS20bR07UsShF6AcZyKsKMMo25z6d6BkTojHcSqtjg5+XNT2R3x+aCQW4A7H3FI2xEKmEOpOGB6Vdt2SSCN1hEaqMBe9AD187lto2nq2MHFOKhgIXOATnZ1496Vw0mzLKFA5wfvVatI4gQSenc+lAC+TIqDOcEjA9T9KVIHUEMfvdMdRVjyixQscADG7Pf0xU5hKIp5IPHzdzQBWWHkDcARgjIyCPc1OuUBidEKqPvE9ff6U9rVducHavJGadGiDhCSDgKCuOPrQBZjjyDuA2EYPGfxFKEiKYCyevpVq3iDAjcNowOCSPpVyO3UDaCQ7cAAd6QynawFvm2g4Gc4wKtyxbgzLGzSA/c6YBqRYPs4O1cMPv5PU9qsIJBHGshb5TtXj155oApCGVdgK/MvAAPFPVWSRI4wV6ndjkjv8AlV6ZIlaNoyp3An7vPsxp4gMSuQpDbQoPX8fyoAqwREXaMzNsbnaeRj1qz5cQuZVG5m7dwff/AOtSfZwgMiLsbGQOgYe4oLSCNC0WJMknJww/L0oAGEaAiIYkIOFbgZHoD/Kq8ytuMzqEUDPB+Ue31q/5aRksCxnEbZ79OScnisy5IngkeZmIX51VTglj0z2HrQMbEkcURZFzlwzFjypIzx/hQ7STTb2J2N8o+X9PanSW7hhDywX5s5wDxkn6irJj8mAu5HJDqo4GD0NMRQiKR3A3ARMfvYUkkdOtSySOsBXy8gEAluc9wDU8yrAofaTkFgTySPWqqoJ4mdcyOvyqpbk/59aQCmIm7VY4QQxO4KMnPX8hUUrxQSrLtxwVwy8n39sVdw0Ns+yR4ywOzaAMgAcD0PX61mwMJ0d4QVUDO9lzkDr1z9KAIVEkjlNw4AJyud3pSzHy0I3B/mDE7c4PoPpVplaKErDAwUsD55IBye+B69h7VGIV81SygM2Tktxgf09/amgM+VCzqqkuGP3u+cZxV63VreMpuI3YLHPCn3/PmozFEWJ/eBBw5zzz71ZMTiTaxCDhffHrQBEkebZxkGYN8rYJB98+lTojrESZQARgnaeMcEe1MTzCGT5yT8wZuOn0qV7bzDGj5TDHOSAcHqcelICvCPOJ2AAElmyCAB7UgQx3CRqdzf3exGe5/wAmplxvcpkMpxnt07Z7Y5ppxGJJBlzzsJHYDqR/T6CmBTMaedFJDHhkYojMufm9KRP3Nu4ZWBDA/Lgk9efb3pfMuNwJ3qDjDMR1zngdqheG8kuFAyHkb5TgD5fT3OfzFACM5kO7yzEpyDjov07k4/qaY4WeURAOc9Gz8wx6VMAYrh1aUMw6F+c59P8APWo5WBQRxrgJgbT/ABY6gn6UgIJUfG98EM2CfQY//V+tQAJFHjaQ5+7tOOOx/wDrVYlH2eBywVihJB67Qe31zVe4jGIgX3H7wVRwp9c+tACqHkdCowp5CZwOOue9WAqtMDKQAOcYwQcevbIqtHFtKkSne/Vm7/T9anMXmKx+Q+YP4sksfcd+n6UwIHzPFuxwD8pA5I9fxqgrxrO0kfTOcuMbv8Oea0boHbGq7gOAdvTkdCfwOKqvGwgYmIqIh8y4AJJ7j17D2oEU1h+9KzkksR5j9Tjrio44d7FkI2jnkZ3E/wBKstASihM9MY+8M9cZ/U1FNhQEgVim0EEdiffrQBEzALhF3SbiGbHFVJJyweMKBluq/Nx1xmrsoYb449igEKR6Hpwe2M1WZCqbiRhTuXHJYA+lAEMjmJdrhcDJbA5Hpx6Y/U1CcFAuSMgEg8k4Of8AP0qxLGVBTaA33t2d2c9PzzUEgx8uQCOPUr65NAEc6hZwdzNn7pCkjGOKg8tWKLuZmGcozDipiGMgUFTk8nOe3ApnzHIlclAMjaOrd/rz3oAqTmRlQBQScYHqPX/D1quS5Y4xuU7ck9KsiCTlhklSd7g8DH9aVbcRQ7HUbh1znJ/D1piI4olRXlkYKAOoUn3JqFGDgBiwyDiPHTPvUkjMUMbZX5yFU9enXNRqgVgx2tx0Xv8A/roAZceUHWNdzKpyCf6getVsCM70ySo+mR2q+sLou3BZsfNj3PT3qNlhKyS8qy8ADnHHHP1/qaAKSwsVLvkuc5DckUwkImdxLA4I78/5/ClnYDMa8MMZbJ69fzpGUkbVKoAP4QTz6dP0oASQDy28vLEj5UI5zTRDKGDty3PzZGB7fhVsKqgDa0jYJ3dhnqcf1qByZI0cZIAyuB9weuPX/wCtRYRnTR7IwC+AeRnrj1J/pURVpJxhG7sFJxj61fkiLkRlWbaQdmOp7UxkXJ3BD1H/AOv8aYFMowlQuc5AHzcY/wDre1P8o44y7McjPGBUoVi5nJ3HHBfrk8UFT5uSo3DtnpSAqsBneBv9D6mo5B1BI3EcsB0q1Om0/e5znjoaquCqFEweMgd2pjGSbVfkbeME+lQSlzyF2r3NSkbZB8xySSD/AJ/SmMCSVGSMdAKBFY5BIJ5HbvTSuGIY9+3apX+VyAMqRzx0qPy3EvzHnHAHagBOBhm2/Q96aSSpxkjoakYbWA6gcDNMb7hGevtjNAEYYBiQoB6VEclS+Pl6DnvUrKSvHTHIzUbDGM9Ox9aAIc8EAYPtTWA6jPXp609kULxx/s03BAJwce/egCJjkkEH/Gk6DjAA7+tOB/ipjYA5NAhkvA+lREMzc8H3qbG4ZAPr9ajKnrjn60AJgYBP1+tRFTxUrYCAAj/GozyOfpTENPQHP0zTOjfyp/bqKQjpzkUgEP50beSQB708ZC5IHrTWDknJ/AdKBiA4/KkyBkAk5pSvPA4PrSHg9R9RQAnVMHP0poU9+o7CnYz2I5o6A8UCAZC8daYwJGB2/WnA8Ed/WkJAU549zQMjYHqR+Io5AyOB/OlI4JOfp6UnQ8jAHSgQmCOhFFKCe2aKBm0F4GevrUgXjHP1oAyQMdKkUDHAoAagIz0qxHzxj8aiHL59asxqoUe/agBUBzniplDEjA+uKjVeeOtWU+9tPXFAx6/N6cVPHHu69qiRMNk4B9asp864BK/SkBJGMtwSD61biIGF2/N0YVTQ/KF3Z9MGpd5VuMjHP1oAtf8ALVh0x0HpUiKXPyuenA6YqKL5grunykfkanJ3/cyDjuKQE6nZGN4BB6c1IwyQy7QR+Oaj2bogpYbh0OO9PjPA4wTwcc0DJEUltvBIOcVbVtqhHQdM4HWoQ4UjamD3qxFt8znHP8VAFyM5RSOcj8qmiLowwCxxxkZ/CoouTt3lQDx6fhU+VZ+ByTxk4waBlgbCq70C7cHapp5YKhKhuD06ZHtUC5WQblDADDc4JqdA3mLyg7hSM4FAFrbmFgGYqvIAHT/GrFkuC2VGCn05pkMYwcFcKOu7IJqyrBHyF3ccrnj60AWoUdCoclm7DdjJ9KnKK+Mg8gkHtmoI2UsQ6ljnGCPyqzGAy4GAGIwCc7f/AK9AxUw8m1RhhxnPBH9aciPOW4BB45GVI/pUsUSszjk5yM919achVh5MCszDg5+XbQBbjGwOyq2RjIHGffHpV+PYZQSSQV3EkbiCOwAqqWLSopPBUgFRwfrUmNmRGmJFAGQfu57Y70gLEjOC2ZGLEDJj5AFNjZ4bZnELsFOQCpyMdDnpTo4xJdM9wJF24QkDIz7+tWkmkjkWNAGIbaHVdqknnPuQPwoGOtnEsIllGCAGC47ep/Gp5UbzpNv3sYYqMZH+eM0kUWFbHygfKFYAYz2pFwzxySxmJ95GNx3qaAI3ixFiQHLDbuRiCPrUQNxJIvluzkOQRwPzNWsnayqoBznaecHPJz71F9lJlkMe4iQ4VTxgAc8etAFaeWTYrlAYHX5iQQV9sVXZVZVjmKpghmOQMn8avGLYigsU4O/Iyfpz7VUEW3PnPmNfvE9vY9/T86BCEMjfuwnIONpxgjqPrip1XDq6PKGAJwxyCMf5NTRmHypNwKAHhfvZbtz7VGoklLzusaLwhUEgSY7+34UDKf74tyGVRjaTjnPb6UsZeK3X5toJI3KR9OPTv1qw/wC5R2jT5ixK9wD6DP4n8KUoSQk5BQYxGAOW7kn0FADFX7XaSFRlThS78rnoceg/xqLyUklO6J18oEKFbgEKTx6j3q0JNki7FJUMzvu7474HvVCaQmZtqsz7AoJwB3/Ic9KBFd53aWNDGoUD5ggzgkdev/6qhKTyEh8ct90cLx29vx71ahgkwARHsIA3qMbie+T/ACqIKfK8lyuQxI3nbk/r+tMAhXeP9JdmOSeBwR74/nU6xeTGZnZwAfmOMZ/DvUMUwij2LlpDyQfunBqxI6FGuJCDHlVMcfQY6/p1NADEV3KnYAWQ7QR8zA9s9PfFFxGghbCAurgkue46nJ6/WpmmJnEvzeV1KYH5DuRiqzFfJD5baeWLc8egHoKAGsd0HnxhsvklGYKW7D8KjWRVhxJcgtgK64xz74/rQVeJFiygQAEEt94ep7jjt3pTO8mVijJGcbWAP4nvn2+goABBbrG8jKeeMkc8H069apOWDEnOc5J6Z7fhirLMw8uJmA3ABWX5sge/61HscEZIQE4USAbiew9qAKZWeSTaPkZQRuHIUj+6PWmRxSRk7JAMnnah446nPfrVmVljkG1gcjoD+v58VXDHfKVLnjqWxz/h/hQAwxu7NGzNKQA3zP0UdCeOPbNIh3S7YUwO2BjIIxk0+EO/nGU7V4BcLnPtj1qRQnkEFXViDktkY5zgD64oEVJo2ii3n5sA4c8cjpx1qPzJYIxHKSshO3BPPP8ALr+tXrnaI4t5BldeVIyBx6989arBIt4aV97sAq84AI5/OgZC4fyNipjC+YR0GfYfTH51F5Ki3UpkkfNkDkE9ien/AOurk5Bhl3hQGHfgEDg4xzjoKjIjBITK7VBGT6en+JoEVJWeK3CMo3Hqobj6dOntVeQBrvYRzk9BkjjjpzVmYIHLbSpUblzgjj/69QTEAAJESS2cDr7c/rQMgk2mTYAW9ARxjpj61E29UO3ruxnOPyHf+VWWQIoLkDcMEcjAH0+lQMR/rlDEAHGeMZ6Z7n3oERyRII2wvz98nPXofr6VUZSsm8dep45J+nt3q1Ixh4iJBDYXbgAZHOD+NVyF8guHdgRhW6YG7gep9c0AVpVZIdu8sVJ5K8H/ABqDzMyEhj1A3HjFWHV2DLkpu6KvTA/WmSNtRmjLDptyOcHufTP6/hQBXVj575bJYngdh6j3z/I0jh/tBjiXaoXcRnP41IjCFSRt8wYKnrjP9TSgqYwhQBpG+6TwPQE9/p6mmIqmFnkkaVH++FBODnA/hx2waQWwSIEuRk7WweCPb3q0yu9zkK2DlWbOMA9/pUU5DkhEOWIwBzx04HqaAKbhvKdBwuQCq55/GoJJ3QCFflHQBeg49fWrUm0bo94I5DMT39B/n2qoQS65TJJIA9D6/wD1qAIHiGCu35eigsP8+9Pt/MKlQ7ctw3qffNTlYkk4XKqcgk/e/Ae9NICzfM+4cEjOCM8/lTAj8tWk2g7ApO5gMsfYHt9aZIGdgHBxkd+D9PU1ICDvdHUjcAGPI+lV5JJAxZBy6lB3I9Tk/wCelAh0mzZsWPCL8/PGT680woMb27kYAGc+v4U5sA/M6lxg5PTp29fT8DSsQfvfe4DHp37+nrQBWkUyEqxJ45GepJ61G7HaBxwOBt6H/H3q043qCpKgnhsDnt0/pUTqmW2uSo7nv7n/AAoApurbQCG4xn2qMgkqxC7iuAetTFwH3LjkY55OT/XtTVwHct82egXAzigCs+0SDKgHHIPfjoP51G4CrnOckEseT+FSzKvmbcdeSTzk9fy/nVcsxC46Dpnr60AMbb/vED+L/PFRNvDjaGwOx71IA+4ccnnBpz7TywOBzgdTQBAfnGS3FNY5UBicY7fypcFiGAAz0HoKTqevfr6UCGnJbnA7ZqEn+Jeg45HNShhu3MCf50yRsFgU28cAdqAGMoxt5BH86gkDF8N1z0qRyR1PakYZzz9DQBXJw23t9KQjsRx6VIxyM47Y4qM8rx6c0AM+ULg00qMZOSfSnNgAkZJ+lNJPbp70ANK8YA9qjYev1wKkJG3OOKbjJz157UxDD90dj2pOMnt7Gndz/nFNyAeueOtIAUkH0zTRuaQ4Jz3pTnv1PrSLwMDqf1oAUDkljSEDGADj0peOaMfMOcUDGY5PrSEen507v16UEg8UARtlV+lMY5AyfwqRv7uATSMg+6OvrQA3J7Uxsg4yc1J257U3HJpiGByO9FSKCRxgCikM6EADk4owPfHrSqMjBpTweATQAqjLfjVpBgEEZwajjQADdz7VN8oIGCRQA/buPaplTp2+lMCgqMflU0aNnnigYqKThhjn8atLtZ8Hg+o7U0fKmQMj6dKlRNwJPGeppAKiI0fUAg8EDipVjHBweO/aiGNVYsOe+PWp/u4APXtQAu99v3Qc/wAJqwgDKdvUN92oGb94HxyTipoz/FxxxnHNIB8aSMXwDj06ZqWFZMAKRuB6kfzpoO5yMbR2x0NWYl2HOBkjpnORQMVM4JYfXnmp4gRMp2gsOQQcimFlZVARhk8qKkigVFb7wGcgk9KALSD5cDkgcEnnNSpG0UZdmY/hTEc78jLk9wMg+1WVUvhVGAOAQelAxYWTYqFGYL83HU/jV2OPHVcnqpPUD0xUCpgfu9o7c9vcVa2sSNxRccjb3pASoyIDiNgp9Rip9+4Bgx2r8rE88VHESwyZPl6DA7e9WBlI3iX5TnO5h1+nvQBctyoiRvMxnqNvIHY1ZZ5CNqIxJ+70OAP5GqUMbiZWLEqfQ88VeRUKgL99W3BvWgY6JjLM3mAjBGd3BXHoe9aAMRkKjBBOA54x+NUipS3Y7dq4zuU5wSecehp8UhZhDgEkZQnk8fShAaJLCJ33BkbggNk/44qVxLbrGoVcM2cn5jgDIH0qGNoVVJWB3dG45H+7/wDXq0Y45plILsmwjk7ce/Hf2oYC2fmrcGVwgZzvIXgqfX/EGrZcmZpisnIIDMMZP17ZqD7NIWTKbdy7kYt1A4yTUyW0lvI0zT5WRMHgjYfb/GkMljWPIkmWRcoQVZcjJI/ip7yv9sjlPzAlQpkORnt9Kltl8qzKznC5DHuc9Bx3zQ9xG+HuElV9xVVZcq2Oeo6e9MBZLdfs/wC8CzFTk/Jgj6t6075FaT92qnPzuWwDx0X1qIS3Bl81W9D0+/6n0HtU8UEYkQYZ8AspY5LlutAFYWJIdxIFBG4hhwFHpjk1TS1YhjM0YwWwBw6g9BjvkY/yK2IpFiUkO0n8BcrhgP7vpVMNHPeO0kIDBgow2Tgd8/j/AEoAqwxAROSu3dwVD7c9sE+nvU4JlcLORuU8nGTnHH8sVoR2UUMEcbGTy3y2HwN/v7jrVDm3DZjDADYBH820Zzk/pgfjQAjAi7RowqozBnIX+P0B9MfrVaWVoblSLZEKvvZRwCOuCfU8mp47pzEbm4QOXyUA4DAdBgdPpUCBZxF8u55CSrjohbjJH6e2KAHq2HbfcRKcFmkduSD2Y9vYetZ8ULS3My/M4QYZOfnPZT9OevpUtwLlVlARFic7T5h5JH8WB+HXrxUyoPIMPmYbZjzC2MAdvw/x9aBCnySDGo2nb8pYgtyecY6cdKpzpM0S7y6xs3yptyGPqSelSMttGwYxyszP8pDqm09sg9B79qZJFdSSZBAUtkhH3bFzyBnqKAKPktC5zMsirKU85QQCT7/nV9YJEJt3dRtjLdAR16HHt3omsd1y8cijbH8qxYPy+vXjnuaVX2RJJj5WYhUDED2B/vYpgEsG0KTjcuSoQ5Cr9e/PWq7t5EJPzIyrhpGXBxnPPv6/pU7rMZkCPjywQCThceox6Gq0akvhd0qn5t2CAT+PX6+1AD8JMsjCIsTllCjc5bHf6/pRF5fyPJNmNWwiFOT7n0P/AOqhyWmy2QrqEG3HJ6gLzk0yVZYP9YM4G5hncST/AD/xpARSTOmDCmwqME5Cnn+X/wCuop5fNJMkTBySfmGN2OuD6VJ5YLBXcqSOW6t9T+HemwmNUEe1GTyzhh1JJ7fhgfU0wKyJwHm27tu/5/vGofLXcSjKGZsll4Ax2H9TVt2UTTTMf3hAAJI3dMAcVXEZaRc5ywwNpwRz69OaAGxRNy2AhbD8nBP+FPdUkXCSkBGDBfvbu1HWRVRnZT8x244P40jkEkgKAMfxEg/54/I0AMkRZAAUcAc4VeBjpj9earSwuJPOmKKqj7oXgD279h9anVfvyyYbAwFboCTjJ96SZXdQGTLDkuwJHv8AjjHNAiIRqWZSF3CPnIAIHv68/wA6rFds7bX/AHaxHJC98/oKsTOzuY96qpOPTH44/wA4qqebZvKO+QgAMTyQPYd/rQBE6maHcY96cBi/zAD196gbmKTKqG5AQgcHt7+lXBIVjESkhCPnJ+6B/nr+FVSoRWTy2KgZ2jHr69hQASInngbW3twB1HT9KpSgEKyg7M5JIJHHHHpVs+dI29pgDjJI4JPb8BVCQkRljK0m1sDavA9sen86AGuF2HDFPwxnj39qhdHlkJkYkJg8qQPfA/Snb2AaR2lVsfKHA+Y+uP8AGmzsSSGKqqAZIbPI/lyc/WmBVU8kMVZgvO7jAz057YzzSFc7mK/NjIA469P0705oX8xjJIDk4P4c46fQU7zOMJjeCNoUZGfTJ64z+ZoAhmUIpV0QluQCe3+RSsF8gM+WCEPhl+9noKUM2QXBWMDcc9cHj/GnKrNIVO12UZ+Xop7Z7HigRXdFWYlywZiCMjGeev0FCurA4yeqkhcZPoPQdqsblSVnA8w4wu4jDY9/1FRPnydsZzls5KnIPpxx/hQMy5UmYq7ZxwuNpGPpxgD3qSOKRYlkIQAnbgN1/wAABz7nGatuiZVPJ3sCGKucbgD/ABei5P1zRcKrSFxGFKggIp455xz1oEU5H3yPs2kZxyedvoO1V2jEk7/OFVX2D5hkkDnp27fgaTbumlIZmHCnAAB+n4VJllhEcgI3N8x/hA7D6UCIJWZnPkqCCeFPPGagdAkyn5Om7PGBnqK0GVVUZDHLcnAGOPfv/TmqUsYdmMi/Meck5x7/ANPxpgM3hslgWJyGOM/TBppBHIXk9iOvc5/z7mphGfmDrtYsDgngflTN7MBHIhI3fMpwMfX1+ntQBG7ZJZCuOOAPXqc9qikBY/MRnoMdBgZxipyQzO20qCOMHn/6xqJ8BSB3G3K9qAKqqoIKsT3ODjJ9KZ5Y3Y2jpjOOAKlKux644zj+RNLkBjkMSw9OKAKbD5yQT8vH0H+NRugVDkYY9FPUVZfBfacLnk4HIHrntUEkeTjJ24wc8c+9AECquW4wT6cY9qbt+YhiAx4+lTFVVcgflUbD5eCCTzQBA3EoI5A46dahZTjJzzweetTt8pIIqNhnOTgcUxDON2VAx0yf51C6gnOTnqM1MdxbgHA44pjJtOAeg5NICJVIBzjOc81ExwSeeO/c1YGWUnJC9QQPaoimC3GTQBAcnPYAUzbx1GMcZqdumV/Wk25Hcn0/pQBAR1wD0qMr8oNTHt82cU3aG6ccd+aYiArk474prDkZxUxGGBZcZ55pABuyV980ARHoQCB25ph29Rye2alZMkjAznoKY2RxjnvSGM+XAyQDSc460/gEHtSfKT07/jQITkA8gUhwOrdfSl+bIpCcZ9jQA08Djr7UHI5/lQTzikPPYAdPrTAADgjOPejHHrnrQEIbgUgXjr74zSAQjtwcelN4xjGKeQFGc5NRtnPbFMAyM80U35vSigDpAeQc09OXzg/Wkxjmpoh8uaRRIFzjHA6k5qRMY54qIFgfxqaLBGFGfrQInTjGR+IqcMFGQetRKj8Fe3GKsxxsPmZcYPb+tIZKhJHJwAOuOtSKoLHjjjBFNQAnO7afQUqN/F39KALKRqHDbRu+tShAyDIXk8DpikiJABOSD0x2qUAFctu6+lIBqQkOVcgjH8VSKSCSOT0xilQElioxgY+lPchUUlfvd+9ABCSW5zx/CatgMwyAD6Hp+lVVAIVSBhu/pV+ONcYRssB9719qBix8ZOOOp209fmcEAkYwPWpY4sRK6ruyeD0zU4ifaXAxjrnFADVJzgJ9MVeiRvKAUBsc5x0zVOGMNwTtJ+YqDwDVyKRPMAxwRzxjFAydMszAAED+91FWlXALBSBtywHWo4YxjBBVmbAI/wAat+UDCGVnGPl44x7GgBqxpGpOflPQYqUZbaUCKhHB7Z9aXyt/+rVmMeAT3zUkJbJX745+bIO0+uKAJYwyyKTOpwpZSOTj2xV2CASPHIisFGHGRtINVEjkwzgRnkBhjn6itOzbbIVyHXldx/i+vpQMnWJPJAZ9qgEP82dx6jNLCBGu6FWLk7Syjgg9aEWKeABJPLZclWCkc+g7kGpkikUIroZAfu4fGD6HFICUqMqpJDdFZl3bgPrV1VdbUnKhQN4/2T3/AMaqxeWyEkqCDn7xwc8AHBq6iStyu5gGAYD+f/6qAGQySDy4GLsqtlkH8XuPUVfb70cDzj51IY55A7A+maqgpGBvYbGzh+Q2Qf0FKzzIzuNozgF1wAW/H+dAy4sjxusEBAkDgg4BwcY2/wBRUUauzuAWLK2Mlskke3eiNHDvLOQ5AJcYPJ7HirUcbsZHLAkqWc9Mj1z29KAIJIXMjOZWXCg7W/1i8cD0+gFNiYtGXkhKsQFfaTzjr7jPp9ae84VWXLncvybAGOOnPoPf8KkeEWNooTgldzbTgsM9Mdwf8KAImW5lt0mSJzEr4GevPf3OMCrTRbJUeGE28jD5SWDY7E4/Oqtgy480lmk6MJCQMk8cegH8quyB5LgEysURSDIBtO38e3b8aAI7jFwpWYOigCSPy8Ekj61AWWWV1VWWfzCuc8DI9PQY4/CnQoJonmeUWwLZBZsCQjjj3HGRTLh2aVY5SgGwvJnlTg4wMDn/AOvQBVuQI7NIWEivKflGBnrzgHpxznPWoBIsM0kkZ2KQEQv9+P8AD+vappVRblbhVLJt2tnuf8R/Q1DNbebdS5Crvyw+bBwD3z/ntQA2GOOa2aSaJzhcAjOCfWmzEh4WG0sSNqpglgPp+VWwouYztZIwCFO3IG3sAP6daqSxxwiRooZdxUArIRkE9cFelACSSRfZV3RqS2No+4qZPep1Chw25UUDYB1Ea9+en/16jEe7BdXKnCrlOAfTJ6frVryUW3UTbzKFyzBepHYdhTQiRYsxx7VZRjkkZwPeqEp23cVuJVmlJwrZBIHbp7/nWigmeRA42rFEHlGQc5/mOQPqaz5ELySER/NtGQD1x1P14H5igBqyeXIXdApwMxoQDkdMjsee/SmBQkyyqgZn5ADgx47jHvUsaEqzs3JG5Uyex7Ljr245NV3Xy5yTH85Yc+vc5xwMcdPbmkAxWZVeSOJWZSfmYY257j0qIFvN8x2BbaME4U4I6nPeky0kQlYiLPCO7gEEcnGOQcfnTiySRtsZSrvuIkXJP09D/wDWoGVj5bHGw43DpkKBn070oSGXdkFU272DNg+ucdquiBBGQZVDBfmYrnkcgL9OB7msyVhHKQJVCgZfHLLzxuz6n8zQISbbMrOjeW5+cjOBn39f/wBZoRl+YqzHbwDngnuT7deKaC5UkgxqrAQo65aRiOSfbHHPamWrL5RMrlt+cso4X+nOOnamA/yy2VkIVeFUE9OeQOOSeKiDI8ruQNq8YCcnnn9alkV2Z2fKjAb5gcc9sjlj/j2FRLGWzukO1TgqTyG69P6npQAoDAcBTGOpzwSfbuetRs6gtnC7QAGxnB7DB4GP/r0rOhtxghfmJO3gD3555qHBRdqwO5ABJZ+gz/8AWoAjJ2MfmXr8xx909sk9evP1FRqQ0juWJQfLsCgFj0z7d+anYHam+UA7vujtjnAz9evrUK5KhIkZP4gCw+gyfrn680CGSrI0YUKygDnK9eeMD06VFIrBQ6AsWOAQf6VOQUd1kRgWwcknntwPqP04qq6hpQkh8xRltvTA9x/ngUAVJ3jLA537jgqB1A9/QfrUF2drBVIDHnGzGSOg9quTRoJUcqAuQAc9e/0HNI0StIiESDLcsR36/ifegDKxKzb2VV8vqQuQD7enWo3yvGzB+7yRjJ459O5PetG9Qldke1NylRhs8noeOpHPT0qqwhhXaiJH3GOcdv8AH86YEDpJtCDacnAIPH5f56VC6x7WVnAB7Z+8T04/X+dW2LSvtxkd1GB7/N+eKjlAL+WzlcqCFU5JH+eaAGt8zjbt+QlQcAA+wPenK0hTom5l+cljjPqT1HFO8sRqEdmyQSgAJwPQY96aqk4jQAcgnJA49c+n0pCIgI1iTy44gOQu4dMd/wBeM1ViZ5LgRIAihixUvzn1J9farkkLfZzEJVVtvPX14xj8aiFvHBCVjQFRjAXgD/GmBHHHGAxRVCnO1v4ePr15zioGQsGw4OPl68gn/PX1ye1XEkjOS6gkYUEjgD1FVGPnySPuZACdpcFdpPGT9Ome1AFYxEOMQs6RgBAW4A9PXNQ+WsRM8gy6sdgJ6fh6+lXjtRhtYttOOBgAA/5OKreWCPMO0nJIUEnPJ5J9z/KmBF5ivGQGOB04JBzzn8MVBGpWbAAKpgkLyzH+nrU4I8vdljyMZAGBjIP5dBULBvOZ41aTIGQ3Y+tAhhKMqIp2gDHTGaiVUyWXIUcD5c/pUxXMIbcGHoOcevP5Ux9qthcY6AnqR/SgBkignhWGOVHrULJksNoGMZUdBVjYW+bB24y24/5+lRP/AKl0GeeV+p6n+goArkeWDjgHnHXioQWCD5MknjcevtVmQLuUKDgnhBzVdFj3nzG3OeTnnvQAwCIbdzDGfmO7g+/+FD8uW8sYJGEPH50wspIYDBI4ORlfwpN+8fKAO2MdfrQIhbnPzZ57HioSAe/0A6Cp5AojIBLZ71E/GN68HoPWgZAwGTzz1x61E20DheT19zUh+9sIBzxgUhC4ywzj+6DQIhOQcng+p/8Ar0xsnB645BzipivzbgOvf3prKEfOR/P/ACKAI9uVwCSc54P5CmFTyhPfkA96mwSSRwfXvTCmAwjXGT1A60AVz8pwMn2pvUkgjA/U1IyEc5684Az/AJFRyE7cLnnofSmBE4wMEkD1pg46GpmTDHcQOOfaogDkrg465oEJgkgEEr6etNzyRt/PvUvAVgxP1qI8kjr3oAiOC2SfwFMPL8jAPQVIw+Y849aaQOcDg+9ADOMZODjrk0nQ4Jx3qQgYHIGKjxkZ/D6UAIe4xwPyphGe5+lSHpz36Uw8jjNADOcZHNOA4wCCcdjS4GArc80o4Bxjn9KAI+gyeKAR9fpSEknHJ7Cjrxn2oAU4+v60wkHPHNL8wbrnPFIAfpQAmSOgGKKOlFFxnTKARnBqRcKm3v1pi/Ko71INo6cUgHpkirKKEXB5z0xVdDgDkVZiGcEHIoGTJlSWYH29qsxHKEscg1CF7DJGOpqdFZQPlA9C1ICRVQgoCFB6Y/lTxEI1GSRz0piEmXy1IOe5HFWY0YNg44oAljD7sAY9/Wp41YgEkBc44qNQ3AJ25H3R3p6Elh/e9KQyVt/IAwOPpSptL9AfbOajMh3kkcZ4JPSp4wCdxUjA+92NACqjM4ABCn+H0q7bp13KFI5Bz196gC4+421fU9//AK9WoI12nJ3cfdP9KALkMQ2qAQQOM9qnI3x7WGOcE4/zzUaxgv5ZU89e2fpU6ELFuJD59R2/xoGRGMZxnnvxzUqpuOCSQBuHHNO27ZTkKDjI47/WpIYwrbslWPXH60AWIVyAUzHu5Bzn9PWrsWHzHjb8o+8c7vrVBACR69z7eoq2hOSRJuJGMqOeKALAVQVLRseMN7fQ1YEcZUxnYhXngY3VHErMqlRkt0z/AJ/Wp1BVic+Wo5HcCgAj3u5cvkAnockD61et7ciBgVIUAhgoyTnpzVe22+YHcEryCMZyc+n9KuxsoI2uEUj5Rgnn0oGSwHe6Rz/eVQDtOOexq4HKzbAvKkMS3HX/AD3qkgJlOSWA4YE8g9j9KvwRzSjyiUYFRyf4m9fpQBLDFGEJULlxtG3kZA757+xq9DHst0kmDlgOp7gfoM1Whi2xK5VdpOVYgkE+9TAuBgs2VO35Rgnvj60hh5iEsZJJRJxuOOD7j+VQeSHkcohVyOMDcCPT/GgRhVkO5iR821mxznofQmrPlQm3+WQuwbO5l2suewA44oESIzGIbAUXG07iVK47HHU1acSRw4VxM2MFyMhCem4f596ILZYVRJmeUoGMSuRl26n3OO1OiCOHcqN2cgnkk9xx6elAyNE2AsWjQOoVwCB5mPpVeZSQu0glR8wLEkL6VeiNxISyhYy+YyQuRj0Ge3v9aheAx7csXC7ihKHYfVWPX6fSgAgaVoDLKwZ3QuAFyCCTj6VJGxktnl2qAn948hR79zmqsqzhj5ayRhxkYbAx7j0q2qwQygtM4HD+QxHz8Yzjr34NACzIxg8wRRIN4VRKQTz29M9+KpToXib95xtwYyNvAOdxHbP/ANbrVh0Js/lLCNByD0KkfeI7njtjiq7W+ZTGzxszfxDOAR1z9fb3oAgVdjuiDqoPmBcHHfvn+VPMW62kfHztkjHz8euB3p4ULCTIixNu+baTkc9u+B6mlcl532TKhV1OD13Y4OB9TximIpiOVY0Wd92xeY92ATnsexORmpRve1ESzLFGf9Y8a5bPZc9qTaBIpyPKXgp/EfovXB7H86VLiZg5ZEkMY8zcXA+Tvxx9KAEZZRGY2LICCAp5+XvjPX3P61LIqrEYCzH93nJwCV7DGM5PH4VHGVL8EOhXG/BBHv8AT/IqaIbXEh3BSoZgV4z1GT6+uO2KQyrPcuOPJkAA5ZiOD68Z6frRFFlJMx/ITtbjGAF9uop8kguLkXJgzEp2rhseYPXHb+gqKWdGgWNkmxg5VlwoGf5cfWmxDRujEflhAWJUFs7uRxkenSmul48bRIrJ82H+YOX9MY6juR3oRHd1+RSp4GG4x29yD/k09oLo3jJ5wMSk5VV6/MB9evfv9KAK8kB2/MgUjhgBwpByPz5PsBUWZIllj3MsWfvA5Un3P9elaPlSunm/INjAH5T79Md+c1CluHn8xE8xU6mReFcjg49cetICp5OBuMkZXqv8Wfp6jNUmSPeWIDFG53dznt6kHB/DFXmgVbZJjgYOFfaQTjnB9fpVEIPssYiYrl9xZW5B579M8np6+tMCEqzjz2kZBk5JI5J45z19Mf4UojGCjKY1cHKbsgAdSfpx9c1ZKx28X2WNiUBKtyCee2Tz6n3piwDZnYgYHCqFBI98n2+npQBXbCBDJKZAWztzghR2AqNomWLeXKBwSu5cEjPfv/nih2RXEquXkJILE7sDIHb07AVJIArhjONytxGpx06sfzxn1oArSMjMQwCpnYMrwQO3Hf8Az2qLcruGXbuLdHJ549B+FSHbtG0xIAdu3sBnp/8AX+tNTfs2RhssMs2cHn36+mT74FAgzIUVNrMR1CnAX/AVDu2yvh8jeFBVdobsAPbrj25qTdKx8sLGkanG9jgcf/Wz+fFRxeWELkrJL1XJyDx3x064oArPlixVcZOeG689vU/ypw5VmC4yxJbPIJ6fnwKdlfPMjfNjGWCkc+nPT+VNdt0jFkG6PBLLjJyOcenHH/66AGSRo8XmSqVjXJLAckAc/U/yzUEm5J8bjk4J3EjHfao+mCalnaOSTLlIo2XHX5VUdBn04P1qsssYBjtkLFSSGZs4A659D0/CgCsU+fb5bKTuIwBwD9fpioCvzPKFkySGLk//AF/oMVduo9luQJAs55Z8cn1Ge2B+VV5IUSNUD7iw+Ujtz3z+Q+lAEMrR275I2ZOG3H5gfy9KbFtJl2hAZMscAHAHb2HenXfmBlWHdhhuDevv7ioYQ3HAO4HBGfvEfrTAdKzkiQbiM/Mp759ulR+dvkYykMrDvwW7dPT/ACKc4kGCDH3wGBwD/wDX69e1RbDJE07MZEQHILcE+nHU/SgQiiNJj6quBlzz7fQVHMMsVDgt1AC5+uSf5U+23m4GMKCdqhhy2emO3FN8oGEu7MuC2ASOnTOaAGRIUl3uFUqeM4bHoc/UihkaQEglw3rlix9SfT+dDBmQIXd2ZiWDPknj+fPX8qVwpkbABYfx9SRjv7A9KAKzY4xh9rbguPv/AF/z+tMMLBCzg5weTj69PoD7VYKpbxDDiQkDGSSM9gPamMCM7nwWPYYOOuTTApTBsyMGZnPIbb1OP6f4VUOdpHJyO54IPr9avT/ICSFDMCxzkbfp/h71AkYXczgqAcjPAwOM+3egRCsYCbACQq4xnH1P4010JA+ZT83LZ5J9PwFTSvtUIMpzkfX6fyFRhGHzSE7guArc9T0496AEKkR/ICe3oee1V9hJZyVBPZe/sKsO+Cw2jdnHOenTioiGVhnHHygdAAO30oAhc7I2bgZXHofwx61C5JUKcbVxkLxj3NSvkyEHaSxwQe+f5VDIweR92TnGeMA/56UAVVX5yAgIY8EdhSbAF8sncTwM8cVIxyyxuFAA47k1GQqrlOp9Ouf6fWmIRwEYKevQYP8AOqzgb8YODwMCpiB1YZ7DPrUb/KAoUseSc0AVxgFiAWz3HNJknCgAEinseMZwOuB3qIkhDtBGR1I5NABnDA45H5UwBhjcOD2PGKeQoj+Vs5wTTWXcwOT07dKBERbPXnkn3JpCGwCMke9Pb5iDtwD09TUZzgszAHrzQA1wBycn6elREYwOMk9u9TSYyM4PPT2qJlDMSCMAdf8ACgCNhlOTk9evFMGRnH/6qc4IwGzgfpTcc/KPfA9aAGHk4P680hGOcfhnk088ENj8O5prjoMck8/4UARlcjA5PXAFM4289PT1qbjcQFA4xhabwAeBn26UARbd68nGabswueMA0/A288D+dBIwc9M8UgISBnHJ+lITnjgDocU9xjoKjI7dPfNMBCRnGKTt7E9aXHHH0pD04wPegCLPzYwSacowSaXYORz9acFGO+MflQA1lJAJ/AUHoe3FP289KjbdnqKAG4HfGfrRSYXJyOaKBnRg46E5qZSSASMfWowvNTIpxtJJpASR5q1GCTnGQPSq6g5APA9qsxKByOtIZZC7VyefQA1KFLEbiSPT0qMlsj5R71PDuyeAP89qAJo4ww47d+9WCAmVzg9MZqOAGMsSwP17VYETO2MYycgigB0e5eMhlqWNR2YZwR9PemRA/dK8E5qwo2kkZYg+vSkMTB27QFJzzn1qRY8qoUYI5Ip6J8gz1IPzd6EG0Da3Poe9AEoDBANp68cYq5tIiyAdnHTqKrISjBmdSOwwfyq3AI8YCgnHGDnigC0ka+WMMWcHIB54qXarIqqd2eMYxUSAiPhec9QamBdo2dgFHUkHnP0FAywitsDMuQRgerGpEQAAc99uPX0qFN5XJZmAGQinj61O3ycr82CDjOQD/Q0AKqQygAlQemVGOfep4hhRtj+bO0jPJ9xTFVHwz/KSc/MeDVu2RipCPjL4GTkN9KALAYtOJMtkfKpA4/8ArUv3yN2VCkklQeD3OKkQFCWfZjG0M3SpWlaQxlwjKOU2dAfegBIRG0TZfAYYAxkkf59KvKFkgDJtLDoC2Cw9QKql49oCqobPUH/61WLd26qjEtkDac7SPegCzGFSBGZgGJzy+7n0FW7dQr7QrBiOdz9M9wPUen41Tki37mMY2HBLLwT9TUloC90uybo3Re59c0hmnHtQN5RGGYbXU8H1pCUblFds88Z6++en1pkiypbkkxgEnJwfl464HXNXbeQzuqCZFkVdqFQSHPU5HbAHegCvIVhySoZ2GWJ5Bz/M1NakxgzLeMqqRsO3JLegwOaWZIyhi3SMScHcRwevFMedoomXzNo5ZgCMYJwAPagC5M2+Td5hVAc7SuZM9ckihRLFGT5ijcvKrggue+f4eKpLNlFjDMDtxlQVzn+far+DDbGAwugz8+R94+3qKBksbFmRgmV6rIWb5cenOKakDNNISzbpDu8wgk1H58xtsqw67TtAVgPXj+ZHPNSRRPP5bzA4yerfnyOo9aAJmmj+0b85Gc7SAAQBgZI/l05NVllK3BjaTK7PmZ8AH3B6/wCcVLbLArtN5brHg7AzBQCe/wBcdu1UZyFlMg8vdv3bEbkD8qALU8zTujMWI3ZAI2qQB1NRyICjSMyGP7wO7arZxk5pY9pjGwo7N95gSWBPQHPH+FSskbW6u+4sRtLoMMB9OQTx2oAinMSQoFx5rDG9RkP7Ank1DtVYfLj2bTlSxOdo9N31zmrUkaKzzS7FUfuwQD8oAzg+h71W8sRwkjcN2AzIuQOOgH9aAAQI1uFR3CoDGFztxzklT1HWmMm6GLchBOd4AzhQeDk+tTnzoZDNC+d3RThvMwAOD0B9+1VktpJFyxlEgxuVBlsHnHpj3+tAFkqkiqQsLgEYYIGJbnGD64/U+1NkLBHIbcm0xhX5xjjOO4xUciO+ZZJGbI+YowwewAA/QVCJNs/7vPGMZIwSe2ce3pTAlhs1RA25sLGWXbwWUdlB9c/j1qOSFxC8yFNhYqEztKjvnPXHGc/yqTPlJ8srcqXkJbHQjk+uTVd5B/aEoMaTLtAddrHb/vMD+dAiSL95boySmPcrKHCZ2kH3PP8A9cetQBjIF8vYrEltqklgDxjP+f0q1Fb/ACCNnUbDnc3JbPYH69hmoYvKS5LibGTtLk9BnH3sY/yaQxI9kI8vLHZuwuTj88/5xVeAypEUSQNlSrbJP9aSMDJHUgdMe/rU8qyKjtEwwxKoZOfoBn8cVGsCHEchY5K53nd1+vpTERG3Mox5W8bhEcE/P649sA8+1QTtaiSZ8HaD8mDgAZwM+vbH1q00yhAXjYNGpCrkZXP9Txz/AEqmGMeS6kyKQ+1+ijBwMe1ICs0QWRpbhNsjHDIeApPRRj6fzNMkTzCIyXdy24bWPX0+uKVBlmaQ7grHkY6/T9OKfMWkhBbYWznb1DDoR7Y/z2pgQvGgkVY2WJT/AKwxgAkYOQD27DPXGcUGG3CKDEVlK/eQhQn+4ev0/rTjDnEpPkKAAGOOp7gfp+dEpKNI5BTcCSNw/P2Hb6HFAFPKDJjiFyEUsQSdoI74/i49eKC5kjLyb8vhsvuBJ9wM0jq7kxMwwWCkYO0gdSfX2HuKilnEc7b55Wwm1EU7efTA4HrQIY0obAEoZiTj5MqW9uw+ntUZSVFUgIGJJMZGWYjqMdh6k+tTR7CqYBU5AyB8q+5/GonkMcBREKk5XGO5/XGOefWgCGPyt2WYgBtzNk88d/r+lMMu4NFGSF3AE5Jz34zRJ5jDa23naDxxjp8v+cdaGA3BC5Y5PAJB6DpQAk6iQhT93OSvTGDgYHQc5qMRR7xKQI9xMgGSSF7E+/oPxpz4jiYhhG6naCpAI/yKg3fusbfMUjADEjbnqc/ligBH5uDKMcEYBA+XHsODjuO9V3WRjscq7nlsnJbPTLdAe+PpU3nYuDgplhvIJ3HJPQjp9P8ACq7iaTKueHBPGWOO/wD+umAySFd7CPY29z975hg9Pqe4HTue1V1xHL8gZjj5GU8dM9/zzVsgeaD5j42/MqnoOnHt9O1QSqoOHLgnGORzjrn/AAoArznYghZC7N/DnIX2PqenT+lNY3E7BcBAuFGxcD0wAOBznp1qRgZLh3wVC5zlgOcfn0/nTEQbyvQYzjB4Pc0CEkkkRywDBkG4cbsHHp0/DsKilIWILtRCxG0KuSB/h+VSsD5uCy/f5wvHT0/zxSTL++LPuBz8u/oMjOT3ycdKYFbcROGVAMYIB6Dn9akXCo7vt246dmPboOc//qpzoI5GdFDuBtL9APfnr3wKrS3Lgt5Q2kDJLHBAHb/69ADpiI2IkKtLkEovG09f8j2phDn5s843792ck8D/AD1/Km7pFkk3s4bPCk9/U4/lT9oXazJgLyAeckj+fp6UARvGMtjPB4U8k+/+TULqqOCTng4Ab9alEisCQowF2ptB/MnoBmq7kiNCOABgYI457e2aBFVgDOGLD+6AB3+voKbuyF2qWHbJz+JqVo2UiMKGwu3B/hqAqwl2Pnd0I9v8mgBqyAplgAAOSepqPzEJGXIBI7ZFLJGd48tWDnnLjGB/n+VQpEfJDOcn+6T2/wAKYDpGKhQTnr06k+tQouACAGJORnuKnfLHcxZsckFunv6enFMVfnwQQMZwOM5Hf9KBEWd6kDO0nqR96oZgEwEByR2PIx3NWkUGJVUAA54JHP8AgKrygbnYgDPHB5IPvQBUKZG089hk/pUbqQwAHPTGcZ+tSvl3YZGBznHT/PrULHawAAwMcE4NAEboMYXnk5IGM/8A1qYVygC4IOPensCX+UgHpkjHFJ2H3gTzyen0oAiZeqAEjoTjmhwMZJ4xnbinBckDk4pjEkBj09egxQIaQMAYB9z3qKThuWyCOTjrUxAxjueMmo35AUAe9AEBYDaMgfWmccnGPb0p7KAxyQT6DpTGB3HOFH+etACHkZcY70w8c4zz0B6U/GFxjB75FNK/u+QAD39aYDGzuBJGc9qbxkt6cDNOJONuCQePrTTgjp9KQDcA9W+Y8k+lMzyec9uO1SEYPHAphB3AHHX160AMA/hwfamHdnqD2qQ53HoaZjBwMfh2oAaQp75NN7cinnAJwDmkA9emaBkfQHOabgYGMAU9sYPr+lIcBzg/SgQ0DPr+Ipc85Azx3oBO30OOB6Uh6ZyfegBGzngk+hpj9wKcQQOeTmmsMkUARn3FFOwM9RRQB1OB3qUYKfTvQF5B9Oxp4XI4OMGkUKgI+b261YiB/Ed6i4AypDH0FToGzlV49aALUbEpkgfUVKm907+2e1V1+Z1VeD6+tWY2wSpOcdaQFqJSqbX6kfnU4AyDnBUcY5warRsNx+UD6VOAVXcG/KkBZVgSfkwTzkVKMAHJyM4GRUCkEAZ2sDwRzmp0fuWxnqooGTRqRwzZ9gcZqfaSAGUEgcsOp9qrqoZy6sFQ/wB4Zz7VMu+Rs87u4oAQgiQgvtXGCM9KsRTCNjGoG3GMdM1E0Um7chXJ42ng1NHG2wSJKo/2euKALyknIJIJHQ+npU0bea2CSAvG41XhjYuGLnaOhWrKggKEQZ9x+lAy6nIJGT6k8Ej1oSNFbKFmAHpSR7A3lj5sZO08YHtVmNV2q2WY4xnHIoAljbGPlGT1yM8+1Wd6yTJBEAypz0xt/wDr1WKuG3FAF7ZHf1q1DcZtzuQLtPJTqfwoAsrHsId2BYDDBTwB/jVnBeBZApL7uc/Lx6n/AAqCMIjl5csDxgDt9Kt5BjYLKT6HigYjITKq54XILBQC3sKswRsG+VgFPOM4Ix7d6z1aTyyz8kNj5h0HtWhHK7sjBOAOhbr6/SgCy5P2dpRtO/HAbgge3riplaCBSpgbAUgYYAHI6VAD5j/ulwuAckdeeRx/OlmWOLClw4Gdikjg9higCzFbDafNbywuCGY8k/T/AD1qRZkgcOFkj3AbXUgDA6EHrn37VCHVwgjdUfGCAOR7Y9KuAolwphjG1F+6RgqSOvPf370gFb967SMzffAZtvCn1z2Jpt2iySox2Nt6MmUyO5PXPr71H5itcmMAlgM9Mn6n2/WrJk3Av/GU+Y7gR+Xp7UDGRud6CNExk7WK5JHTIHb2796c8lxI/wA9xGUjOCAc7vf3qNFmjlAGRkEnEY5HX5sdvSpQYmJAmSI53FQpIXjg+lACxXM8gWJQmxBghhyffNWSTJCQ8bAMDvUttZV/vADjB71WIhtiOfOY/OAx4Y89/SpoWE+3zUZHYFuBjBxjk9/p7UARTSsYQS5G0E7WXBYevHeq0tv5MDLNIHkYgALkZ79ewrQESSbdwfIQDcJPl464z+dV5w0ruduRkABjyffH+elAiKCR41CBCpIOBjDEgdAew/z3q7DMzxtsbMa4wMYYntj0NVyJI5PLTaQ2d/8ADu9yOo9u5qxDFJ5IGXLEYBCgbffHf+dAyxsDGJAGClmICgnOeSRn8MkmkmSOMKvOFH3ecqfX0HaqiO0Uyu8CecAzGO3J4B7t79wO1OS8JRwISU2ZUueckdx6c0CJIY1jZVkkzEM7iQV8sZzx3JJPT3pI5DMz3Msfy7flTcdzNnrn0/8A1VDIJBEqQxruzls/Lu7A4x759+1ShihZFnkkZ02GQLksBxhVH3QOR2HXvQMhYB7oFGLxxqdyIuQc4qsF3ymJvKJyVVYvujt+BOfrwatFoo7cecjgD93+9YFU9On3vYD86rqVhiUJKVmIKhApBPYHPp+vNAFaQIC0ToxAUjc7c9ef06etTibyAFSYsN2VDLswfXH6c/hUCorxnBdizA7RyFI9u/I6ClODcqZXKx8b2DFfy747UxEtxOCpMhCxon3uygdSOwGeBjk1FHM0hUQqoDKFKsd2Rjn5en88CmSgNHhQjRnKhWUdeuSefbn8qSYZh+ceXGF2eWI9zEDqecY/D2oAdLeBW3ysoX5shclixx83PQAdveo3lCyHZJIrDhsYY5Izk56deO9QsWG7ygV285Ix8vqTnrUckQVz90DZhX8sgsf5/wD1utAExnVISNo3J1J4fd3HH1FQAtJHtjiYyM2SFzhjn175OOD+NHmQxKyBAxIAyE4Azycd/T9acH3FUBkyBgFWIK854x9Me/PYUAQuhRWVdjtuydq5yc+nTGc49ajlcw3MMaqGUDlnPBbqQcDnk/0qxI7McRAHb98b/QdgP4e9VeXg8hHYbo9oESkZ6Yxnr/KgBk3+s+Z5pEhBZlCDDE9cf59qk2GO0MMavIpUMdoyX5yAT2H+FNBhiHn3dqkjByFDZwCOp9+ev6UgdpoyuFUEESSMMb/p7Drx7CgCu/MIuSzSs25QScAAnsB0xjHvmq6Q+VL+8MibjkgEc98nv/jVmZgZXQFdoTDEfeJPbHWq0oOCVkXLE4K8nn0I/nQA15FzIrsU5zsznJzjk/Tmo2cuVVCSvJwMdMdz1xUQBW3DEqwKkFIx37cnjP8AjSIBhpXJyRkDaRuPct7f/qoEMkLxqshKo7AZzzwB6GonJVsspDcAkjBHc/0/GnlIWXHnlNowDk8N16joc5P51FNcomCi5k5292X3/wA96AGyPIsRbqeWCjjAPTJqJ5djyDZuOcsAOhxwD24GOP8AGnEOsiBYt8pGSWBGM/wk9z/hQoYEkSNnBbO3dgjqSegP9fwoAZHkEhcE7cZI53Z6/X/D2pJQqgI7ylWIAVR1UdSc9qa0X7zMnmqB82SMlV79f6+tRyuJZ9iqAJCN2RuDZPHOOfy5pgR74mBl+7nDbi33T6cd+n+TTZI3x5flbh02fxAHn8v8akWU7WdURSSOcBcDPXPqaVY18v8AeIFj5IJOCMd/1/P1oArjKbFVASwbOBkD+vqarF2MrfIQCoyDxkdQOPQc1NKys+zbkP8AL8v3fXn/AGeOnfimhNwckoFzn5htGB2Iz+Pv+VAhYZpwAQqiRxtHGSec5OepFQzzsDtZgDnIYfM271JP+elMkKrIQq4+UqqsmSPcjpmoWkYxkDJkA4Yf56n9KAJXfzPLVVG5vu5B7d/1qsUBRmcAIe/cnsPrxxU6ecWGVYHb8p3Ahf8A69TFl2glyAF3DgcY9/WmBVTGzDwgDAYkthSDyPw7+9EgkkJbOQgxjGFGf8/Xikcljsi2g5HAAO32+tMfEm2JHILN95jnOB29B/hQIjlfEW0PuVhnOMfQfT+tRSEDAxk9MDpn61K5HmoI3kbkBWI/kO1QSBGnyAMkc9T+Pt1oAbtyhxhhgfL356g+1RPkKJQcZJxxj8u5NSyE9FC7V5HORxgdu9RybANu4E44PofemIrsjYy5wAS20n/JNIQht9irkEAHP+Pp7CnSyBjtVcA5yRnIx9aZIMtgckYDHGB9KAI9gcnDgY4VfU/Wmlcq2Mgg5244qZ9xG0gKrHGC3p3zQXIO2BWwDwTyx98etAEUmMeWE+X0zyfxqvcZyQQpOM9PyH8qnkCRuEeSNCDg/OFxx71FCIJHBjKyZ6CMbzx7DvTtcltLcpyRtnO3n+H/AOtUDLzliByTWvdaZqNtp4vLrT7yCCR9iyT27xozdcBmABOB0HaspsBeV468cZotYaaexA+PvIT64/z0oAZlOQcHAzxn6U7IdAuTipVh/dszfIGJP0H+e9ICAHCsHcKBkde3uaSK2mnY/ZYZpXY9IY2kP6A16D8F3WH45aHMygoEujl1BAxbSHoeOMCvTvGnxA1GNTbafrV8GxgmCdo1HHouK+iyXh+eZpyjKyXkeBm+eLL5KHJdvzPm+6s7q0byr21ntZeH23ETRuFPQ7SAeapsSVJyV9//AK1S+MNakb4o3M99dzSGeCJHkkYyEtsGCSTUXmq0QKMSB7dT615OYYX6piJ0L35Xa56uCxDxFCFZq3MkxhxuOQRTGIAye46dhTmIDFV6erHGfemMBnjnHNcZ1DTnHbHemsy53Fs9zincq27IGPxpCPm5OOceuKAI2z6++MUbjzyM47U4qhBJz06GmEccL+HSmBGQfUc0zHIwM1MxJUEcepqNgAM8+/NIBn1PBNIc9cdP0pT6H8jSZOcY59PSgBp47jr+dIT0OcgcgY60p5+Xn0phJ6Z/OgBGJz68dKbgcH8DSnuOnYUhA68DtmgBCBu70h4XAGBTsZ9vcUzHPpgUAB+7j160wkDj+dKe5pDywB/WgBu4D7wANFOAz2NFIZ1gzxup4OAB6frTYwW69qlEZL85K+vrQA6NN/OOKtpgHbnr39KijUJgNjnmp8qzfIpHqD3pDFUFJic8jpU6KQvpj9aiCjPORip4QWXBJzn1pAWFxjGVyBng1LGxZwAeOy1D9yPAXBJ9OtTLwoGzBoGTrlZAVOeKni3bgxx7qOagQKrZ34BGM+h9qmRc4YHJU9dvWgCwqxhs5wueeKlUs8vHAzjOKZGAgx6HqO+asxoSuAQgHO7r+dAEsURdy3U4yG/u/h6U8RLHgr8qlsED+dPjGwMQVyfxzU+5XQeapU+qnIoARW8xgoXjPvxVxAFKsTt3H7uM5HpUEDK7LhSq9lJxj/HNS7JDIrOxJHPTn8KAJ0DKm8RoHz65/KrKlREBk7iwyg5P/wBcVXWOR854C/M2R0H1qwyRlgYyQxGckDOP8aQycFduWIxnOFOCaUumRGgyzHLYzxUCgOQ5XDDkcZ4+tWolV2VkRs8jB/xoAus0u1VU4x8v4epqW3YRZVXxxgDjr+NUtuZchVG/BI3enrViIsZgHdnUA4B+Y/h3pjLiv5r/AMIDHBILAH3qxhgmJlGS+Tnht3+NQRshYoWcnoqscgj61ag8y3dkAYH+Ihcfh9fekBLEsgtQQDkDk7cEexx1qa3RY7MeamCzbtjY2/XiiMiYMrYBxtR15O76e1RuH8wjLB0IIGct9SO1AF5E3lVGQ+1j8uAMewpiOCyx/MXXqGGQPrkZNEPmkGWVt0hyMkZ4+tNn3GPEQZVjUAbmyRk8k+tAD4zM4/d43NwucbSAex7f0q1EjRRrLLlog52rGRkD6nt6VTj8pgsUiEqCAWUAYz3+laEZzApAUFefnYZT0BJHP4daAGBG8qRYoPmYHhc7WH+etRopilYxLHFuAQZXcV78e/8AKpp2zAzuzMG+8qruDHOetReY5hMrfIwHPmqGx+B/pQA6KJNgmLRksucLly+Pbt9e1Pa48pcJDJ83RiADj054FQxzKhVkh2qowdxwQc5I9x/Ola6e4KkRLEQw2yP1Vc56/n+dAyyLgOksDxorH5QScKPUk+x7ep9qkkC24VdyO55PIOMHtnqO3fvVCJ5EuwyW0khYEYkwVH/As8/5zU5fzGjka2EpUlQkqbSSeOPTGBzQhBKoZHkiZ/OC8hF3Antg54bOf6UsdtIyPJMF8lyF5ZsMPfnv6VZVp3iUXDoCoIGwkAKf4ucc+p9qglVFXJmWVgpC/N1Ppx69yKYxZV3EQW5WFShyzfKOv3cDv6/pVR5pklBCbELAKHcb/wD6/POKkjEU85iRWJzjlc4HQAL9SeaGD26FUcS4AGVAZiQeh9QOn50hEsZdJUYkYwWAkX759fpnqe/NJi7mljwIvn3NhEI59cZwec8VDIHEqnLKVO4uvQDv+HIqUzpCWZixLr5ZVnPOBjJXtx6UDIXuIknSRdhdOpydpzwBuPJHvUdwy+ZIY8M+7cu4ADd32Z6/jUErHeduWcnIKBSQPXHQegpy3DiQhQGEYYRHb8wGe57H+lACpB5cojnGxACq4A4wueVB65PJ+lRwI6oBJhMKcKOcDHr0H0NOutqvgFYpcbV2nBOezP2+lI1vujZBdAqDjZnPzDruIoEEc8MVsN6lSTuwqglPYE9SfX3qN5N6t5jj58kc5A5569v580jwx/uyu7B4BI4yOvzZ/XAp4dUZFt2yfmX92AS6+3oB+ppgRyqwLBXyo25QMPwOTgE9/wAqWaJURJLiTGSVxncPYfTHX+uaZFLtlHmKLofe2v8AKDjPH1z2pJTcTzlrxjHtUjZs4OeigelABvhimG1JN4UM7M2FBxgY9P0qAS/MyLvhRUK/KuTxyVOT6YxViGR4o8RqJJABgyEqWk7EEjk49j0HSklhDKUEhY9TtG8k9xyR369z7UAZ0rlWWNZR84CkKvzY98cYz2HtUsERjjZlfy2AKhsbyCD06/XH40qssCuxt9jAZKE4ZsHjB9O9Nd3mDxxKyDAXeMBee3qeOmPegCKR4Q4lWAoqkBFkctn3I9e/p0zUYedg08kbhsYjeQZ46/j3qVv3KGMRBUClFGwbcf3sDqT7+1Z1y32q7AMkkmcnG3cT2xx7Dp0oAsKWdywT5WHmMWbH4k/z/DFN+YplkVlBYZxgHjJYgc4x179BTYXkeRV2okKAlfkJHXue56f0olGxGIzGRycjBI9D9Tk4+g9aAKsp3RiYPjIyBIOGGcZx685we1NxK6B5WQIuQCeOOuTjueP5U4Hc+0u6KVzvHG3HPU8HOeaRikanktuGQx5VQe3rnv8AjQIryIgfa64CnO5sHH5dPSo3Ubw8T8r0UjAPqSfT/wDVU52GTzMbgoxheAMDv75wKiC7FwwdnxwM9geSB29KAIm8uPfITKuTxvOC3u2Og7469BxUcgWBSiRgj7uN2AwznJ/H9amnkBTCy7X3AKeFC56AZ7//AF81WlUl1fBLsD8+35V+mev1/rQBEzytMS5VWPJBbkc9CPTjP40it5uwjBQ4JOTxjoP1JJqKZXUFmQKucnBztHTPr/Wpkkdy7MqOQu4eZ8oA9/0/xpgJhHDMrFYowWY4A9hj3OfwFQMDJCQu1Ai7tueRj0H49PxpWkRoFyUCAcnBAHOSfr/jTVR1kC+YN4bKKpB2k+w/TP40gI3WFCDv8wn+78oJ9s9O36nvUUhBTImJjyAQcDPv+fr6VKSCrs4LMTwG4PJx36knp+dNI3ytl1TbxtU4UfU/59KYiBxExxGWyMqFTv8AiarWivLLvYDywdrSZwCP9n1+v86tTy+ZuyHkkfIZjGeB3AHf+VCwLJECxCKRkAdVH17H/IpgOUgWrNs2qEOCSQBg89OSelVld5cyuQB1+Ycg9AMnP+fpTpXjVGjUOMsOAeT6E/r1prnLgiLYij0zxjt/U0CGhEeIqFBGfmweMZyTmo8uhC7kHykFsAbR7f41LjHChcA7sMAAq+4qB97x+XFuYnj03enGM0AQsGKYJBPQAGm7TkBVO4tkBe2O3v8A/rNSlSGZVOEBBBHO30Pv6/WkZgDgFSF6Drj3wKYiDYTk7TgHh+gB64H+f51GF35Zgq4y3TnHv7fT1qXL+Wxy3AwCT68c1CysFbYi/wDfXb3pgV03vcnOfvZDjHAx6dMZpWwZMM6g/wCyOAMU4RKZEXcqgt0654ycCpZIzjJDBcYxigBhDuSwHyqMEDr/APWqNAyuH2DIOOD19B/n60SFzdAlW29s85I4/wDrVIApi3ZKkjOc5z9MUCZ9L+BZLHTfg/4Ulg0zSUuZ9N82e4k063llkkM0gLF3QtnAHftVfxD441qxgItdbubbHRbbbD/6ABXL22trpnww8KRBvmGmEAf9t5a4nUtWkupmeR8k9q/XcmyqgqMKkoLbsj8nzPM6rqSpxk931ZyHxh8UaxqsGk3OpavfXjxXUrx/abh5dpCDpuJxXNI8F1CkkLBlK7i+7/PFL8U9z6Jp7DoJ5P8A0AVw3hzUJEQRu7bQOBXxfF6Ucc4pW0X5I+14Wv8AUYtu+r/NnbuVWEonJI4prScKpA4HPOM1FHP5kYyFB6Yzzz3oKkjkD154GPSvlj6M29E8QJ4W1oeIGgmk+z21wEjiHzEvC0YPPQfPk+wrCn+JsJBCabK59ZJQP5CplJZDlt3OPm/zzXA6zpQgvnEO9UzkLnoK9jL88xOX03ToOybvsv1PMxeUYfGVFUrK7Stu/wBBPEWrnW9b/tHyBAzbFKBtwG0YzmtTTbpjCqkkD1rmY7UhwTk81v2ClO3QdhXmYnESxFV1Z7vc9CjRjRgqcNkb6gtyxznqB6UHAG4AfSmQj5RkdfWlZcsAc4/TFYmggUFwT16/WmnHJJyKeWG07QOTyRTWUkAE9D06UCIicp7dOKiPf/GpSuSAB7Ake9MAB4xQAgAIxgkYz1pH+8ecnNOORnsT29Kjbqo/nQAxye457004J4zmnOTuwMCk68gnI7gUAMIyen69aac7eRTunHOOuKa2GPGBnt2FAEZGW44NLg9eMZpQBjk8Uh4xyKAEJCkLyfWmseevuKcQevB75oOMdMHv2oAiOQvt6+tGMkEZxnOKGU5ILYFNPHT070AOIyT0opB0BPWigDr1DbgoPOOtWUUtk5HpUaABxnFSI2ZSATzSKJghU7QOfSp4wMBn/IU1VPlgk7Rng1IARggrn19aQAVwgLcBufpViHYQVOAGqNQAckdeBx1qSEjzyFXp1PpSGWCoADHJx0FP6bQwIAp2yTywDhiPQ9RTvkyQG+boKBAgHJK8etWvlZVUYx2Pr9arxEFslzk8Y7VbiQ+WMhdnXpzQMlGGXCgZ9exq3EsezaTyOScVFhSiBQTUgJJO0HI5IzyKAJFIjcMPnOM4HQj3qzCpmQAjaOCFzn/P0qmf9bvDZGOR0q5GcKw43Dnb1P4UDLS+UhyThc4IPOfYVKqq6Eu3bjHOB7ioosEF1X5h1y2OPrUoIEbYBIxk/wCz7k0ASKOQQNpxwO2ff/CpY2GC6jDDuvT61FuySRwOuSM5/GlQuMOGbcPlIHJ+h9aQFpAjHcGG3gHnBqeMsWHBDHKjGPzqsGKz4MgUjndgCpjlo08sYK/e3DcB9KYF2DzBcZbAIXpjH+TT2Vd24c/7S5BNRACLIIYScE55ANTJtZjvbbECQWGSAfT2oAswOFchiFXGMntjrV9JUa3YbnAICqRxnvkelZskivbK+8NuYqVU8/UipoZmiRd23axA5Gzd6A4pDL8bsmA2FyOdwyWP0HTtxT45iXCy4xyc9W9jnvVa3DE/fQDGNpJUY9h3qcOvnAAu4xjC8ZA6YH0pgWYmQ7IyshyxIVBkbvbnv1/OrZ8rysruZjwzKMnjjHpxVeNVkRiNxXOCqrweOh989+1WI2LxR28SkLt/eN/CD6f/AFqVwI0kRLohoxJsHAbvnvn2qyskrSrEJfLkAIVGbAwf0/XNRnbbqvl7cAY3YwGPfI9B2xSrDC+Iwe2G44Hf8aEgIjcSlDEFDDPTB59TnNWEKGLMxcgKTu4JH4HqKkiZDLt8t2eVioyny9OD7E+lN27sBQ4XkEDgJ/hk96YFaZ48iOFlRCAxLg8cdT6fTtTxDPFAGcLhV+ZkPJ59DgelSFFhO1DIScZLc4z/AAnFOw7yYlKyMrfLGGy7n09vrQAzy9580434OBnG4dcLVoRKqJJL8rLzn0Hpz257+1QrGp3bSNoYrlQVHoRnPb9aUYaX5AQD8ok8sBT6cE4B+tICcMbYSC4AYtw7Z+7n2P4fSmErJErzeZtYcbFDcjoAOMD37VFIr3U32eLygqvjapzuI6n6DufWnIIo7j92yOSwA2HAyB24+b/PtTAVUEcss6jecnLjAAUdh+Zz9ag5aDLSGNo8hMAkkk8EkdABjNSeZ58sm0KoXJeKNSNw9fT86ad0KytuDRjAYg5JbHH+H0oAbKwMCQRjYGJB8znOPYfn61WlMjwBo51TadzNtyM9PTJp0Ux2SoA4TjKqAoAxyfxPuKY4YsYggVQNuQQASO/PUnk4pANaIfZxtkPmMxZmbGT+PYDH69amjgQw5HJGV4AVcnjcfbv+XrStAiOWC4jOAGcAjHbJ6Uzfi3KK6BRkcZ4PTAB6ZGKYCzRRRxbWwxdscEHJA7epzznnHFQkR29qEgtwTg7m6E8gAn15z+NPADKUhAY7QMBT8vrn6elQK+yJQrDcBnYeFBHp2P1xmgCedY4W8nfuO45PVc+mB9KqlgzKkaM5xvO3gAHn7x60LsRQJCGJ6IHyBnoGx/L86aFGcSB3LfeGMbgOQcehbA/CgB0RT5nVZPlz0IPGOMdKasLIiSsDyobCnggjgn1/pQZvKaMvB+7HLyFckjt/XPHNE7/ekYBtzHqckk98fp19KAJjIwAWJBnON5Geff2+vtVOViVLFCRu3EsM7eoyfzzn6U11ZmTzmwzcspQE49cduaY3zll3FACAWkjJxn1HQHA6nJoAWSSMXMp8pW3KT5ZJBUZ4PHT09+lV4Ff7S0iEDYAcgDPpjnt7dMUodXZVhcMu4kYOc/h3GAQPqabcK7RszOQjAkKy8MRx60CIJmNwMxtuQNt2gbjk8ckcfrVSNcRNGuWXO3p1weMHr2/SrFzK3mpHnZGCMIGwNucdAO5qDjcMtFliXDkZC44P0zjnNAyRGKykHLM+Agbkc56/554FR7wqpGmD1GF5wemcjv7D3p0LMzhkWRizYAB27vQ/r+tNdDDFJh8HaSGT5B9FxzjOMHqaBDXAjZIQyqQMYUZOR16+56dOtNmlWS5k/eqo7E44APIHYmkaNowuwebIv3SOhP8AXr275pI3CwSMkbPlcBVIILA9+3FADHMiIEZXDsclWGCQTwSeo46DrnmoZhvZwEwScvICThR9en+fWpJZ9n7uJ2ZduGKkgcjqffH+elQnMSgMSGyCC3LAduB7+nTpQA3fGGd12DjaufvHjGAO3vUREhlRx90rtyo+6M/eOfyz1FSthyhEasRliuNpYHj5c8n8Krt5pmXyY1ckZ3j5F3D26nHQZ/8Ar0ANkeJHaNwdoXIBVev49u/rUGEAJ37zu+YsCvTsBjHFSSRhYwqL5kjZJx8xyT6+vH8qRoflfe21TnCrgMSOfwH1pgQRmNIRI4dnJI24xj0Ge/r9KbcGRikeCCQCQcdPX/I6daePJEcUk3O3OAD09c/4mo280yD93Id4B27scnnH06f/AFqBEJcupcr8nYKOB7e9TAlYVhj2r1VmZdx68gDueMfnUMcZMKS7tzcZP3snsPz/AExTpfMcpFCvQ5O07Rxx1H4/rQBH5SrKrtGx+bAyeQT79Pc1GNlzcqBGcHGeegzwQD+efepSq4lYjeTgAtn+v0/lQCIvLnbBHTJ4H6dffvTArTJG1zvZSqK2Nvr6Djr7n6mmEltxbqc4J4/EfT+eKcWx8xXhSQACME4/XPt6U6JHaMtIQE24yo689z1oERNukcHaoVhlfTr39R70NyxONwYfTI/wpHUvOXd2TDAZPBI6cnPHHtTCV2Z3NyOdzYz7D1/nTERyLtLIwCkcfeyBx6+tN2+ax82QhEwHyeP161LgvKg4VhyMkDLfl+leh/BC3tJ/jPYJdwW9xELa7fy54llUssDMGKsCDyMjitKdN1JKKMq1RU4Ob6HmwWNiE3QkElggcHHp0rQsfD+p6g5FppmoXKjnbDaSPnPptU/5Oa+wdT1uWxtQLCaO1GOBbQRRY/75UVwuq+M/EbMVPiPVtv8AdF5IB+QIr6XC8L1qyu5pfefOVuJacHpBnhsXwv8AiBOyyWvgbxK6k53HTpUGPqwH51l+IfDuqeGdUtbDxJZyabezwvNDazyJ5rRrwW2qxIXPrjODjODXr17rt1d5F3eXE5/6azM/8zXzv8Zrl7b4jaVeWzeXImnqysvGCJHrpxvC31TDus6l2ulv+CTguIvrNdUuSyfmXZE3S8Fs4HA5GB2/z60qBzKCBgcoMj+f41WgvIZ7QXETFtyjDEgg5H8/epsbUw6EY546DFfHH1Jm+I/ilqFjc2miLo0Ij022W3jkklY+aCxffgcAEscfSuWuvidrLtmKyso/faW/mav+M9Nh1CyS4UYljyBIoIyD2rzeSxZZCG3cepr31xJjY01TjNpLtb/I8ZZBgnNzcFd+r/U3NX8W6nrtsltqLQ+WhLIEULtJGCazdK3LtwOtUxaAEfL1rc0u3/dtwQwUkfgK8nFYyri589V3fc9KhhqeGjyUlZdjp9L+dlGMgcnOa1XBKbRjdjOMjJ9gK95Oh+CfD2j2P2PwV4aMh0+1mee7tGuHZ3gR2Yl3IyWYnpXlHxR8TzN4at1srPTLGBb6MlLGwhtt4AY4JRQSPYmvdlwtioYd4mUlZK/W/wCR4dPiTD1cQsPCLu3bpY5RyobIXBXrk5P/ANesbU7YOcnqefrW2s1u8StbTI8bDOVbp9eKpSxF42eQEYIHPGBXzJ9Gc4LIbshefcVdggVcEA46Z71aEXzkgcdwTzUgUqfTHOKQxqZ3D1p52oSuc9Rmlwf4QcDj2qNj0Gc+vtQA4tzwR0zTCRt45HU4o3HjIIz2ppbk5z0zye9AhGAYnPU88mmFWxnAP0p/QsCwpDwvJzQBG3JztJJ4BpjYD44NPOSoBOTwMUzBLEDGfbmgBpHPPOeeKY2DnnkelS43DGfxFRtwxB446CgCM5zkkUgBxinsO2Dj3PSmkAemKAEOFXP/ANeo8YGATn1p5OehOPakPQZzigBOMelIeQe57UvJPAoJx1I6enWgBuADlz0qNjuOMgetSEDBC4z/ACprAY57jigCIbdvI/SilKknOaKAO1VcsPmNWlhUrhCNw5xUcQyuNvPYmpEXBKhuRzUsoeWxnJz9e1SRlegHXqT0qMfeIYE57etSRnMoVVHSkBMHwRwCOtSrzKSpGD1pDGDGQcjHBHpTolYfLQMmBOAONvX3qdt2ANp5HeoljTcTjLAevSrVudrb5Tk4xz/DQIaibiN27PXdV1AVfnlep9ajjjRk+UMefu+tOTKttaPH92gZajTJI34z27VI6Zj3ru3D5TxxUas4BC5J7gDgj1p6El2wyup4HOADQMdGyn5Q+TjgnmplxjaUHQHOO/saZFE0ab3jAIPzYPLfSnYkMwVZGDAcDqMe4oEW1ZQ2PMJHZcdKsGYyyDaGAXsTgmoNjGMB1QBTxxhqUEvG4ZmYjuByf/rUDHmMMRlt2OwGTVhGIyqsMYznqAf51CrBWVdjA44YnINTxJIHCocFf4iMH6UATxo7kDOFK8kkf/rq2MEKMLxjtkH6+lVYmPzHcBzjJ4wauK5EZfHDg/QA/wAxQBOmx1jUuyI44YHP4H0qdJhHCF6dQoA3Z/LvVaMu6bWiHAwygYwPrUxAUrwoY8/K3SgALXQuBISsRxgMRksPrVwJIZiwGWYdXIO4e/as5cyTDaGwBxnse/8A+urisshA3IsnXPABx2AFAy6HZIVBRVJ52g859z6VK245ZZB13FSMH6f/AF6qcNlSzK687VAH45zVvMYw6BNx4O1QCPUfWgC5GERAVAcp6AHr6YNDorKXgldmbqGG0N7/AP66qsA0hUzbWHEYxt2j3xU5KoscLESSEknn5fz9f5UWAfHIkk2BwG6E8e3JJ/Wrsjss6oAMFeHzg4Ht35FVCWVF2xLtBDE46n0PtmpI5JHmcSKuCcs4O7af5fj2pAXI5ykQIQh5MkjGM/8AAs4H0xmpVRXVTNJMzn5wAmWx0x2z7frQiswwoVivWNRhk98d800SSNOsxjOQCo3nOPrntQAGJfMZ33EYwqSfwn8PzzUkZ2A7QE2/3Mc55yariUO5AZWfdhZSwH4Y7/yqa2QuDKSZFjYgFzgDHcgDGPegBhlilvDti3MoCcK20nuDyDn6VBcrClzKkaBtvIJ6Fjx+h7+1XIXKq91hU+bIlX5cNjGMdDgfjVJYre8mM6NuIOEZRggAev509wJYI7kWyRO4Xggll+9j2zTZCHDRELjbhnAOST0AzyB9Kc0LrDKEJCqy/MnJHOc56n6ioHkZbljtzldw+bcAo7EDsaAFd2KHy2RUPGxcfNjt16jrjpUMjpgymMMUwMOcHJ9x3+lRTMzgAkGQkswBAYH0wKZEvzOkUiAKcq6n5sDk59B1oAtBDJGe6lhtJAAyDnkfX69aesj+aDESmw5BZvk9Mkf480yPd5hKlsZxwhPHXPpj+dPzGHGFBJw24PjqfTH+c4oAU92I+5kAn+L8O2f6UxthRWZjHkBsn5sY9T1z17dKYwyf9UwGSTs4B9M/h26fnTtwaQgiILv4Vcq2M+o6+tAEYkLOPLYhckgEH09u/bnpTZASQJGJJ5wST8vfA64/woZY/MIRl3lhtXnAH8vYD6ml3xlWB24U7dw+Xj0AHJBx+Q5oAi2hIlhVFVmOGZmO0Z6D0GaR3kZnRyxAGcbgMY4+uO+M06VlaMyLGWKDIG7jnrjHB/L2qm7SKv7wBXck7G53AHOfbt/kUADTSNKWLhfmOVPQM2MfyyPaoNiQ+YEXDscByfm3egPrWgFKxjzIEYYJG9uCfTA/D3PsKrvNJAhVEMb7Ms3ABB689Rx2460CKzzfMphdADkEuR1GODzw3XrUEm5rgLEoYs3yDIA6cnOc/wAs0+RiI4yiHJBIOBtPbjnoMVWRXWJlUMpzgk/57+tAywAY7bzmkCrjAzxkn3GOenf2qqzqJEMlwwZjlRuwxA9PxqxcNHE4SQKpIySylsZ9B+vvVWVVjCvuMh7g/McDp+VAiKPbHcs8ETuqDOCAgx3PJH5dakE07XHnbCCckOcdBxyO1Rq7JFtaXztxGOAc+vQfTpVaaTaGby3Yb8YxySO+f1z3pgWMRQRKRIuep3En5jzj3oLSLCGTzBkYz2AX39B+VOeeBoAUEcpCcAHIPHr3/wD11AAAVEm9tqqRkBQOeBx9e/XNADvJZYzJ0BycEHceeOB/n6UlwwaAxKXDZ2ghenAz+POMCrEziSAyMEUfdRVPI/H+nT61AZJFLOoAYsDuU5HA6D346+vPpSArSrKmEjiGGO0qV5JBxj5v5DjpUUhPRpAeCTuByQO33e2TU0zLtGcoQQQSdu09+OuQOB7k1H5ZWbYWRSoAAPO0+nH1HH4UAGyaWZgs+xSQCF/i9AT1Ipp3oquuRGzY+XaSfQD14Hbgd6kkBUqDIVC7v3a4AY5wcd8n19KjWQ+WFRCFjyisDzk9RnjPQfSgCtIrxYmeR98hbDNwcDr/AD7DFV/Ld32IfvEgbV5cent/nNW3jUxo0iqrN/tZJOeue/P4UzDRwb5gqfNtAJ6nnPHYc0wGOwIALKw+6NpBJ9fx/wAMVXmZWEhBchwTwM5BODk9qfyImUlmbIbOzlQTjp36cfWlUpHHv2clQP7oGOMjPfr+tAiAooRRJswgx3wo68+/sKhkAVRklW2gdQdvrip5XBYlYHBXI+Y8529f/wBfrTVwBGybY2JyrAAEf5J/T2pgQJvxJI6ElCCEcrz+fTj8TSvgncsYDJwQAdxY84z0ofClEViAcj2bvn19+e5oIZ5EHl/3iDk8ep+nvQIg8na4J5Zh1xnv3NROQFSONuWJ+Y89Dx/U+9SyBGdQ+W4zz0Of896JQghUlvl6kE4z6ngZ6jH8qAIgH+yssZw8meQPz59/amSIyqBvUsOBtx+XFJMhkJQ8RkDnOB9BweKm2soBZcEcbiu0cDtnr1qhDIYyygDJ5JPUHH0/z0r0L4SAQ/Fu1k3gmOwviAO3+jP1P+cV58JNkahNrvj5ixzkent612PwzuTb/EBGZ2OzTb3GRjbm1kwD6mu3L482IgvM4cxdsNN+R6RqWts6YL9q5a+1AHdk1QutSygy3YVgX2pkg4NftdKgo6I/Ja1cuXWp7WPzdK8W+Lt2ZvEdjMf+fHaPwdq9AmumduteV/FKRjrGnnt9jP8A6G1eZxHJQwE/l+Z6PDsJSx0W/P8AIzfDGpvHaRw7uSuMntXYpdmWPe5K9SAD9/6jtXmmiOQqc9hXdaaHlTksF24Oz+vpX42fqvUvXeLmPYAucdeufauTu9LzKSBtzlua7MfNJhHYDqzNlgo9yfWqTwwM24vCCxHyvIAePbNFrhc45dMGRlSOeTWjbaYUifaMsVOBn2rZewCwlyrbF/jAO0/0zTYgyERtkEDnd8oPcUrWC9zs/FHxR8OS3KWsWqvLHBb29ufLhYgtHCiHt6qRXm/jDxbpet6CtlYtOZEmEuZE2ggAj1681j+I9KL3BvrcFRISXUrxu9a5s28vdyPwr6jE8VYitQ+ruKUbW0X/AATwMLw5hsPVVaLbad/60Oj8O3kghWIt8pABzXTbjLgsx4z2rj9HXynXg8dK6mGQlMgEknJY818sj6Fj3G1iFwozwaYFOQOgB49PxqcJ+7UlcFjk56mmOo8wg4LYB4oERlf4cE9znvTWU7cABe2MdqkxsyTndnB9qNvA6HPft+dMCuy55Jznjmm84Py9f0qYgdMA/Wo2zyRx6mkAwgKMng9eDTWbjgjHSnsPUfXNMxxzzk80ARkE9SPxNJgD5QBUhznqOnUUwg7SeMA9qAGkMR9Oaacg4BAz7U49M56UxzhtpHfHPagBhB+8Mnjv2pu3tz9KlORkEY7UznOP0NADMYPcrnpSMec1IFJyDzimMAG4wTjgUAR7SRkqBz/nNJkA7SM04gbuefbtSZwCcUAKSF+907gVCzDBI6E1KvK5OOepJqM8DIGAaAGHBPzckcUUjEq3CqQeeRmigZ3gkJxkj6gUoKuvLHrTFQ7eoH1p3lp8uCfekMliVvMwScdc5q3Cm0MFIJz0PpVdEHQNke3Wpt52kKhzSYFpexU4PpViNVIKgDPXJqrC4LDA2kjp2q3CeGyQTjJz2pDJ41Vc9M+/elAB+XAUdSPeo0YSMNxyOnpVpFDZwVAHB70APRyOdwweuKs8+QrKSJPQHFQRR7F2JnoeCOtSIJmBBZF7UASrIiIecduB39KsQhQSSqEfxY6VVUBiNrqWQ9T39xVkNHEiySckqR6AntigZIQHKoFK5ycqelSQRso+ZvmOeoyKqq8hLKEO0cZA5P8A9arEezzFCliQeV5AoAkQ71SIFyFPJ9BVvy4lBIyQBkHH6/SooYIyRtkBJ7HqfapkcoWSRGBAxjqeO1AERAMSghiPTBwtXYXRTneVYDHHQe+KqB5H+eFpHQHLKW5H0NWY1XYpA+Y9cknPt7UAT27Mf3jMxfqOORVuEjaT93cfvDjPtVVBGrMjqf8AgTY49M1IyqkjNLgHOzDDIHpj3oAtBioZYyisTwcHAH09acJWYAB2zyMqOnsD6GqwzPIqliMDnaSPxqYgR/KSpB+9tGSMf56UDLQbEIVMFtvBI5J9DntU0aOyIS+S3A2AfKff0qsqkBTgs2B/CCDUwZ0iG0QmNjyE4PtQBK9zviALb0UBcng9eh9at4HyuEKvkZGQQfcVWYES8CNNrcs6g/gQOhpweUoqxBXkGThcEnnqM9KALkcQkmLIQucujggfUGrMbmNwTGFkJ6EDcPxqnBHKZljOVB4xt+b9a0A8mwAYccAhgpyPXrwaAJA7MA8gRD3QDKkjv+NWG3mNw2EUjjYNp+h+maqOA0Ij2GSPkEZ24wM5z3+pp0bySuwC8lctuZsv9cfSkBPJHLtJRwoAww3cDB7egpyeX5Qkkk8xuCSFyVP+92AquIZpkdJDsYtgBhwF7jI68cClRHEnJ4UbCA3PHv6ntQA+eYfbGYSSqyqFYqVIBzwuMceuadI16N2+MyRtgK8UgPfoeOag328dssgZy7tgA8BT78cfTGasDELG4Zk3HapjQ5C+mRQA9I0iVFdxJjcS+cnPcbu+PWkzHuWSGVWB7uMZGcE/h71E8rbjE0TMp6HAXOfb/DrSC4Hmp5W0oPlDH5MnvwOnvTAkvpG+0MZM5JB3uSSnHYjkDpUbESqgDqyhhIQzd+xOP8jNMkUPP5Ly4Yk856DHO79KY28BNv7sFS2Uwd2D3z2oAQhTMixk7SxyVPHtz3FIOJRGylOCGUDHHfg/h7VHcyySxlXLBTyRgqPx/wA46U9VYBSAgZjuGxMkDvjP5fnQBJHERBJtXbuUnCHGw55we5+nrUzSIEV5p5B6liQOOmePXpUSif5kyMdPLAB/A+/6VHdFcxvuc7yWGcYc9z+HAB/SgB5JbcXw235yTleffP6VXJkCbEgjPfywpznPc56D0p8hlMMbeYArH5CSSFAHIAx1+tOmRyyoNzRgDCAfMF78e/8AnpTAUyPG2Hdtz9VPOBjrgdKQBt21i56KeNuWxz6Z6cn2pxkZp9zAbSxwsZA/L3ApjSZk3LHvO8DZjBHr35/melIBh2tII0wg5IT1A74A/TtTNu2Rvm2Jt2M2Rn1IGPy9T7VMPNLSKGTLDGAMcA9MDqKg3lU2uzp3JRsKze2Pb+tFguRTu7Ywo3FRksSce3UD8/emEvFKo43dQ3XPrwD09+9OkcsJGVGweAfvYOO5PX1/KoNmI8RsAxwpL8A8ZJ/z7mgCJVWSOSNUDqy7Sx4HPUDpnvTXBWP5XxgdPfIwPUCpS6jMcUar8uCQuCR3IzyPTFVwQGWNxiRgWAUZIA68546CgBMeRB5u5w5BGFwTzxxzSSgBArAOcZQAHr6nIx+XbtUIiQxmZ3ZVU7to6r/n+vFAkKybEJYKSxPUe7YPTk9TyaBEVwJZI0kdGAY53Z5GB046Dmqbx74OItoyR5gwMj0x6Vef9/clQ/KLwWOMd/8A65PU8VCSxRtrsQqg/N8pUdgPzpgIEEQVFJCjgblOIxngY7+vtxUb+fKMNGxYkksAV6Dp6bue3PFSLG27MUjFS+SgOcdRkk9/89qilmkIUbo8A7fmP4ngevWkBZ3YV5HZmwoAPt/nJJ71EfLlkRYtiEA/MwPy8E5/QdPTFIu6dd6hmJyQM7f8jH5e1J5e0xpGNiqRvcHcABzjP5f0oAeVjVFWOMRkMMADDA+oP14/GoZBGN7q6L1+ZQcHHPH48U/cZHKujNwSSQOAeQQO2Kg81Ag2xEBhwCRkD64yT/h2xTAbeNG8iKiuADyOcdeh9eajnkL7ZCrlFBABI454Ht2/Opdzk7iACG6oSdvHA6c9cVGiyJu3fvOmD06Z6Y696QCFJuGtwNzgcL/nr9T71HJK0Y+U5EYI3cYHPG3159aSSN5mHmAwhzlSWKlgOo5wMDvUUk0MaYMbEHlSXGNvrn1/lTArMhYKTNsUHJxkke3ufanbYo5BsjXOAu1hnn3Y9D705pfOQsuYxkKoAxgY6A9cY646+tQhC7Eo4243bQNwPuff2zQItifzYyw3IcnacjC8Yz0wfrVR1keUMvC5ADE5x7/QVZj+ZB8hwQc5AO71GM/T8DUMqED5mX5gVMSsV3fTH9evSmBEnMoZYyfcenYAHr681G+4gsuAGI5H3SPTJ6/yqZuD93K5K5HBIxz3+g4+magmXMaKQwy20KBnPfr/AJ9qAISVVUZCA+AFbqPc4/H/ADiolj2oqu2eM8N79zUwiVVZmwPvDc/Off8An+dCx75ctkBSSu0Z/H6/WmIhwFRCVXcFwBzwe5xmopdwXbt56g5wR3OCccVKAZHWNCWA6Hbl8+v+TxRKGOeCQeh65/z/AFpiY5MpBvOHLEHg9Pf/AOtW54W1mw0jWZb/AFO8jt4FsLoNLM+E3NCyr17ksB71gknDqysOij1Pqfz7Vn3VlBf28ltdqbhJwVbJyenUH1HbHpXRha3sKsatr2dznxVD29KVK9rqxfvfGnh1Vwdctm4/h3N/SsK58c+Glz/xMWb/AHYj/UivLvEGjXuj35t22zpjKyDjI+lYLNOc4jUfia+2q8azfwRS+8+TpcIUVrKcn93+R65L8Q/DqH5Xu5PogH9a4rxn4gsvEVzbT2aSIIITERJ1PJOf1rlcXB/uj8KTyp88SYPsK8fHcTV8XSdGpblfketg+H8Phaiq078y7s09HTCrzxgV3Gmvs7EsODk9TXHaRHjag6A8121gnlqsYX5mG7I5P6182j22fSujR6NZ/DLwtcDw54baabRoJ5ri40qCaWVyzgszOpJPyis298eavpzEaXdWljjgCysLaDH4rGDWTfan9m8EeFLZW4XQrcEf8CkNcbc3TO5YnrX7Pl2Aw0aEJSpxvbsj8kxmMr1K0oqTt6syfi94y8SavoWmG/1y+uvKvWlRJpiyhhH129Pb8a5uMwNALmOZZVkUOCOxNM+Iz7tAsiOouW/9ArkdA1BjbpCz8AYwTxX5/wAWqMcc1FW0X5I+84ZT+pK/d/mzpdQiDwOnOQevXj2rm30/MmQOK6cSCW2KBcLkck1VeDDblAAB/HNfKs+hM2zsFjdWPTOTWrEAE5OR2B5/CkjjCttzu2+g6H61Om04BA6dMYHrQAMzb/mwPUDpSMGDKDk96kVQRuyM5ycjAP8AhTtqqcD5iRgGgZC0ZUjcTz39KjJGxueSc9OlWHbamcknrg9AKgKEsBxnPbpQIZtPXIGO1NAwAOfcd6mK9SSVIGSP/r0xvlfJyM8j2oAgwFyenYY603aOhAwBnrTmA6jj0zxSY5PHTuaAIivzk5wc9TUZwCRgkDnPepWGV3Dr154xUJBJKnjHOKAG9WGBnI603GDzx71IVKgnqO3amsPn685/KgBgwSMn8+1KQN/IyTSkY46nPBpuH6heT0zQAhJ3gKTjvSBSM7s9KOcYLZPWkzjjOM0AMKqcjAo454HpRnHQd+9Gc8dfQmgBOegGP6U0gDJYGl4ORnimuMJxnrQAzAH3u/rRRkZ7Y+tFAHdhQBuBJJqVUOdxAbP4YpUGQDtA9h6VPgBc7cAe9IoECdNoB96mRFZTvODuwD2pnymMtsOOxoQf31IOeMGkBNGhEpIU7c/jmrKjCZB29sjvUcbCQDGffPap9js2Fx1/CkMSENuJAIHPJHH4VbjeRjwoRe47mo4IkQEB8Y5AJqckgYAyT1Pr9aAJ0ZG4fJPXGOop0YBYKoGByCRVeNGwxYHg8knHPpVtHBG0ZQg55B/yaAAxYmDJtBZeFYd/8akEUUgXcwCjkY45qGaR5FIQAgYPJ5z/AEFOhIUKhYbiOecYoAnVl84KOF/vDgZqcNyoZcKfz5quxKspIx/e4q3HnaAMk5IBPBWgZNDjG4Zx35649BUiliqlSRnuDzj0qDMjLv2A7eQCRz+VTszFF2heQOewoANyAAKm1yc4PI/P1q6hZlQHKrnjkZJqotrI0LNINvfrxVuLesYBIGVJB6r+frQBOh/dgDBHVcjg/U96CB5hLhCMlQxOSDUELKoCjegHOFP5n/61W/LWP5iW+YZyDjHbqKAJEljWEMcHbwd3OfoBSqFc+aHfYTjlgQT1BpkZfPyxfMBtC8DPv16U4Oo3OVEQcjpxzQBZKzhMIxIxztBI+lPjRI1AjCgEYbnIHpjHeqwlCsdwkKqwK5+8KsoXkJU7CWOQc/d+oNACr8sokX5dwOMfdPufQ1OjB3B8x+F3LvOSfYGo0T58oFwB8yO3Of5c1OtuzKjlSsZPyjO4qO46YoGXoWfYT9yXOdyMMLkdOQc+9PjdZYVO8qGUqDsx83oPQH3qujEDcQEcHgAn7vv7/Sng7LjEsgJLEleuc9enf2oAn80yho4csU2+YrkN3yOn86lDYuCDHt43DcCv5nv/ADqKGX5CwJycBAwAHvz61L5iKoZi8hbPynOT9T0/AdfagCRp4omcs4LKoDYG0A9epNNikiW5850VRuwMDHPoWximFo45VZiCx/u4yT78UqSIJVaRsqSVO0ZG7sT6cccUASynFqziQDOThBtJIxgE9hmmCGSVfMnJbJ3HnJYnjPqf6Usn2dlDbxtbnHOCeg4H86d9xUXzMED5VIGBz6fn9aAFMnlIyj7/AFO5cbz6/wCTTdwjYusaMoX75TG/J5AzT7hYWmVQORkglwA2fXtj3pksD/aWEO9s4HJ5I77SCcUANSRFmeUwgKoDsq9QCOMj8j2pLp8JuWMbz/FzkevA/T8aXchJMjhhk7h/dH9frk5oUgbM8nbwjDoO2SO//wCqmIrqwaIyOkzKmOVOGBB44+v4irCFhuZ02ybcN8u1j7UyV5AD5YVd3JBAAP4+/wD+umvJtgVfLRVA3c9B259/Y5oAdOPKhCvEgwAw+ZSfy9PfFAQTrFEMkEYBVsd+nPX8KjAiSJnLv+7+4TwD/tNz+n0qyJY1cNHHgfwFH2huOvIxz2Hpj1oAklRozsV0X5cBE64zySfXrVUqJIszISWHPljv29R6VZwZ4R9wLgsitkZXpzj3zx7VEmzJKyNglcsoxk+w7/1oAjSFFbzmHYEjByR26f40+RySc4k+VVDB9zDvnp2+v1oG7dtjjOCWds4JJYnseuajMuxVVpUK9SMnJPYcdcfzoC4F0km2zHCkNtCYAbueCcj6mq4eMtlYt4BG0NnA459uvAFSRAGFjMCYfunIHzH6D+VIpyCloN8pfGZUDFTnoMe3f8aAIJvMlnCZZCx5c+ncZA5/yKNzi5AVgEVHyMZJHcH3xj0AqxMcKSnDs+2NUcgjsQc8Y96V4BLZm1R127wJJIhgng/ICeo/n0oAzWf927AxMhG/GCVGOgPrn0oaNQpVpJd74Z2K4Ln+6MdhUh8uN9oEkjnjC/L0OPQgnPaiTAHnSTKGj+6FOSqgYwc9Tnv/AIUAU5o3xhVU5b5QSct04P8A9YdSKa8TiElQZMttwTwD7YxyMY4/OpoRvdprjdHsG5ssWIPUAEDk9DgdOOarbWMCyFkAZj5USYLDHHBP8z+FAEE6mFJCi7XLAl9vBOccep7cfhmoGxHCOI4yPujdnI9Rz09z+tWbpHQbXmy6hVAAz065z098+uKgMRml5DbQSAG+XkfTt9KBDFYGJAmAMYUrkkjvnFIU845JyCcjHRf84+v4VIUAJBG1cDLIcg4HTHHB/Wliw9wSuDGOmeOMdPx/z0oGLtLKxkXgjGwgEkD07en0pRkzDMQRFQlmZwcYzy3q3sMeg9ac7PvBjT5lAQF3DAd88dv/ANdRx5njUJHkeg7fUnk8Dj8SaQETESbTskXncQ7Zxjjk45PHA7VARGYgoV8cEnkH356DtxU0hUJtR9xI3E9c+g3dx7dBUQVHdWQgDHO85wO2R069vSgBhwyMGKlAeTtLH0x6f0psmdsYUAD7rEJkH0+nH+cVNKGGI1kXYHUnuW4z+Q9egqsSkTCFV+cZzycHv+P+eaAImDOSdpRhyGAII7cH1/x6U8kQ5RVcsOrEHJHqCefx79OKYHkdQZHdP7inkDJ5PHce/cj0pXmXftdvMxu4DZO76/pn8aYELZMeyHZnHDj5ssf5+/8A9aoYSGgjjba2QAVIxjb2HbNSm4BKqXyQd2cjcuOm0dz6U9RsjJVsx4GQrnAB/me/vQIrTzl7kRhFCqOpG7A44B9utSblC5VMbWP3WxweOvfjr2qGbzXKpF5QDdM8AAdSfXinYh8vc+5yW452/jnrTAEcFpWRUcAc5Gwce+MkfSoJF3GSZ8hiM4zx9foKVvnkDLktyckngnjOO9DRPGrbgFUD1z/nPTA/CgRHwgRshuwAGB9fwp6tGF3umGU5y3Y+5/w6+1BDoqu7hsYOMZOOwx0Bz/niow2dxIHmdCTggDOeO3Xv2600A1NkSAs4L8uc4A+uPT29qgVRlX+YgdiOQAPTr+f5cVt6VpN9rV9ZaZpkYmvbtvLiTIALEE4JYgDgHJOAK6+L4QeNchZ10OzjHIafV4ASfopbAranQqVPgVznq4ilS+OSR5lJkReWc8jGAODnuf0GKqtLsjIOzZ91t5+7zz09eleoz/CW9iIF74v8IWiAk4+3TS4/74h5/OvO/FWnaV4Y8W2Xh1PEtpq09zAbjzbOCSOJSCQqBpACWOCRgY49TXTPLsTCDqSptLvbQwp5jhqk1ThNOXY4PxVbNcqHX7oBzxyOcfhXESadIZCFjPtxXp1/Ak4KnaGDDhOBj6e3/wBeu++Cvg/wjrFn4nvfFXhqHWTZ/ZFto7i4mhWPzHkDHEbKTnavWssNhZ4moqUN2aYrFQw1N1Z7I+bWsJlJzG3HXikWxyRukRR7sBX21N4c+G9pza/C/wAGKB0M1pLcH85JDVCfWtK0pD/ZnhPwdZ46eToNsSPxZTX0lHg/GVOqX9eR89W4qoU9eVnyZp9tErBYpYnYc/I4Y/pXRQgookxgnhcHBGK9D+L/AI48Q6h8OWspL9YrVr2HMNrbRW6nG5hkRouQCAce1eeaVcrqmlwTlVSRh84H94enoDjp715WbZVPLaipTkm7X0PVyrMo5jS9rGNlexqar8TdKRLDTWs71pNPsorKRuFDMgOSM84y1YVz8SrMn91pkh/3pP8A61VvFmkxXVol7DxdqAsjKAAw7fXHrXAS20oYqXau9cVYyEFCLtbyRyrhvB8zk09fNnS+IfFv9u2EdoLMQBJPMDBicnGMVj6OSNuO/FZwtGLcs351sabF5Z7fQ14eOx9XG1PaVXdnsYXCU8ND2dJWR1trITFtb5s9zVspmVMkqcjoP5epqhZvjgHKkZO7+VXg6gYcMeeuetchuHzBMRgcHr/d7cU1Y/l2n+EkHJ4/CpG2qdoHGc4549qXaOgKs3fbyM+lIYh3DCk9Rjr2pAzE5PU88nOaeYyGUMDjq3qDSAfvAuAVxzjmgRGxJzknJ4OBxTNpaXC8NyKmdGMu0dPVT39KRmWOMeX8u85znt/TNAyGX5IlXOc/kKgbIYbSBzy23PP1qRx85kIJBG0HPHrmo2BPoT2BoAjJYEYHA5pjMMZI47e1LtHmYJ6d6YyksVznnGelAhpzx06dKZ04wMn24qTpxgim84J6c96AECnHP4E9qa/B3YqTJPGMioz83B9+tAERyeRjHb3pCc9T+FOIBzzg9yaOQD2BoAj9skfypvfGeTxxTx3PGSKaR8npTAiLds/QCnA9eOf0xSHAYYIP0pdw53c/SkAhBBzjHP5U1ueOPXmnnBGSCKjcYb/GgBuAR3PvRTMkdABRQB6KCQQB2/WpA0e3jjPaq4ddgAUk1NGjGMHkH3qSiwGTy1KnOOD9amiUN8sx4HG4CoIUy5VuCOcHvVpD1wh+VsH0IpASMqRplW4A6Nxmnxs4izgAfTkU0KrjcW+XHSpYtw5YEAevagCVN33uSenNS5wArlSO4HX6VGxIO5W3Ef3TTwoYiUsytjJFBRbiGRgNx6Y4WhGRnHlBv9/oKjEiRoNzAg8kgYp4YbDlsAnnA+bHuKAHIUA+6N2Me5p6EBgxDPk7fekR024XB55z1IpwZ1cY+VcduBzQBK0LPtO3PYc8VbVj5G3eoDfewc1WVZGkCLgdMY5NTMpjDS8HHHPf3oESRkj5fmyBjj/GpljyoyG3E8k8Aj+tQxoD8wJA67RwQfWraNI7FgQeMjA4/I0DJlZREmZOTkZHX2A/xpY5CyYABz13cn8KiJMgK70THAAGKbCNiFmJIU5HofXkUATRq7nazg7upxx7Zq9GWaNVUDJ4APGfaqcRSXqzJ83TIHH1qSKQK29ZC4DdRkjn69KALDxvIrMsbc4XeBkk9+lCxlU2qgDA98EHt+VKZVR9gQuAMYwdo+mOtSoY0b98PMyoBZckt7AUARrAxKIrKo6sc5A/H09qtho2fYGVWXDgpnBAPJ59KZLu3ALsVTwGUAA+2B3qe3Q5DFlK7cOwwB6jr157CgCW2jZC4I8xT/y0QEn8s/rirK4Cuu07idj+aeAfxPJ96iWeLljMvIIJwSQ3YH296CTvaJ3AIGMp8w65xxQBYXKtgzb06rGGwq/Q96kiVyzLEigZBVVBAz6ketRMrEgsSq7sdQ3XuamgdcNwQADgk8j1BxQMeitFAAqBVZuSDjcP9rPb6VLLgIzuzIwxhc4GP5c+lQxSI4HzNHkEhFPGPbPSohJHyx5ZWDbUBOcdsnrn1oET+bGskTN8ikZIxjdz1+o7Y4qeMsy/MAck7VOSQO/Tr6foKqx+ZcMmxVZF6hcEqD2w3p6VNbwvDKomdWVs45x+GB2+lMBXIxHtBhXAHzY+6DjIH1P6GrO5WmRkLDaflyuQB6HHb61C0sTLI3U7iW52hTxx6+9KN8hQrCGx12nau31zn8eaLAPAju5iryEl1PByd34dsetMUIysNzYBAXJXgHoe3WkiiLTBz8zEHGzt9fQ9896WSNnJZSGVgRhQBnvjnr9e3aiwritnZsUSFMrgqASPrxjBP5VIoP7y480KvQt/c46g9BjOKUSO5CkJ5a/OVCsmPcjv/IUxmxIqmJHwNvXCg5yPx68f/qp2C4qiZZh5T8nn922Ae2B796aY5ZrguyxSY3MEZTgfl3/X8KsJ+8Xgoi7TuZjkH15Ugge9RySbonGM7hhSMgnPUnsABgDvRYLldjDiQhIyo5Yqd3I9OOe3rSwxOzSLGBGA3zFGGMf3Rj9efapbdbhpQTHsjXILIBkDsfb+lS74XxGUbagzsXAIwMjjOB7f1oASSZfspJxHGh2khsnK9hjnHTj35qq7Sr880n3myWY9Se2Txxnj/wCtUjtGgRDKDvA3L/DgnOOnGT+JxUZup1fHmSOiggPjOR6BQOn4D+tFguOQgW4MbsBnDsvyhwO+Tnj1IxnqKQ7dpjhQCNSSqkYUk/x575Pr7UwyKhG1WDBTtBbG459ASQfQD86i8vdKGd2C7gSSMYPf/Pr60wJSwcKPKxkbd/BY9ySf147cVFvIhcwITOxw20mPaM9z3HP40kheSIQsqsrckIAcnORnHJ/+sKkMKGHZ8ix7RlWYkMw7nGemce3WiwETJI6feMa7tqDIAc+oGOP6CmTzRpDmBQYxwHUnAIOMYPI+ue9SzqZYyizbEHAwMllyOc/z54xVVEzIFjtyeWJHViCcAe5/xpWC49Q+wIqbWRyo2kYXHXPbPX04qqqszoGWRDncFVgOO3Y5zU74McizIisV43ZIUe/qRj3qGcq7bVuHUMMhOwGBj3P5c5oC5FLMMlY5M5IO5vu9ehPck56e5pAp2IrpGWAO48s+3PCr6DmhVjSRgWYsiggtjpjHGO/sOucZprI0byblkIVclQBwPr06n9fanYVyFnTeTlQVII5BPtwPpk1G0qeUjBpG2naTnO4/T9Tn37Up81/3Z8oKuZSSSdqj2/i9vX8ailDQxZbanGduFH3umccZPHsMY7UgIkmJQGZCSBgELnac9jnjPXmpSokkMkhKFR5gjPHGO3YduvWhYXkRYkDMT/djJbHvgf8A1+PerNnp+oecoTSr6a4lyFRLaR9x/LJ+nt6VapylsiXUjH4mZ7P+6SNJcksMA4w3Xvz/AJIpZnbY0YB+VWUNghcdDx+ff/CppUCOUkmX92XWbLg7GB+ZSVyMjoR2PHaq0LSPAZGORncSMnaD0qGrblp3I7driRlV41iVASxLYCgdT0/Qe1ClfLO1Pukf7JI/p6+uKeCPnByDsyc4AwDxz659OlQmXZDxGfPZcZHIHrj/AA696QxGNxLyGCkKA56KvTPH6D60x8pHKzsNu8hRuyqjruP+epqwysFitYU27QN2SAQR05/kPQVFI6RoFKYUNuG48DtyR+J44FAEDv8AfMMioGAbC84HTAFViFDfOvmMVBGDwOP8KllY+YTIBknqqkAcfpj1/wAajZvKhIjTBUgsDxjH9MnNAhiKqqhjDlpJTvCngkjg+2PQ+9OkOIHwm8MQNxBxwSMj16f4UPIqzKJHLlUzmPr19uvWlfJADzMmfmCZyD7e/wClAETmTylD5cg8ndg47Dp1pvlqkAcgK3OTjk47n/GkxEcuFMjRnPPAz6Z75/KhgHZmaUggbRnknnOW9ufxpiHMY1ZULHczBQAeuB1PpnsKryMCcljlSThWxjnpntxRIAdpEm3cxzuX2J6d6VGWR9qcruCjaoGB6f57mgCF0O6RyCSrAszH8gCe/wDhUsZQIwyT0G3sT749KmAK2wKlmkBJZweW/Ptj8+tVi8aDYFwzHdgt1OcA8c+tUI6n4eTOvxa8PKRsj+0lWDHr+7ft/k16FrHiGOz09FRgPkUcfSvMfBszW/jvRZWKbhK7/UCN8EY47VW1DV5buJFLEgKO/tX6NwXh1UozlLa/6H59xdXdOvGMd2v1N298QNck5kJ/GvEvijdofHdpO5yEs0J59HY13TXBXvXkvxPui3iOI/8ATqB/Ovf4jlCngJeqPJ4chOpjotvozsBqlnfxbrddkbndzjp/k5/KvUfhLdR2/hbxbgbSzWBwfTzJK+bvD9/KI0Eb445ya9t+Ht19n8I+Jm3D55LEcezyGvznhuPPmFNH3PEUuTAzl6fmdlqusMqkK9cxPftMxyar3d6ZX61nNPhs5r9iVobH5ZJSqvUwfiaN/gQHP/L3H/6C1eYaBqclrcywbvl3nFei/EO4D+A2Gelyh/Rq8isZD9sfBxlutfmXGrTxcWuy/U/RuEouOEafd/oegzTie2MTAHIB9TXMXdjidto5z/nNbWnyK6AluffjmppLYeY4A+YcYI46V8Uz6o5lNPbPpVy3sihB45OBWqLVVJOMn1Papkt8ycgHHbpQMZbRsGA7Hj5R0/OrqGIZCOGB5JGQc0iMvBZ8AdRjGfpUYDbw+3Cg9ByP93NAFmTDAmIlfk5PQDPT8aasZzsQhFzj5j1/z6UqZWMMQTJnO70PsKFwU3FxnPU/09aBC7G8vAOW7gf0qPbtDJgHB65/lT/OOCN5wW4XHWh2wWQBS4O0nH6CgY2RTtyegzg9B9aheYDPQYwMCpCF3KuzqBls9fb2qNwx5PyjucAACkAMNyBuFHXJ9Ki2EgyMMjPc+tPeQkKBjceOO1NdmI2Id3OAMdfwpgV3wWBzweKa4UMcZGO1SEA5Bxk5z+HYVEy8YHUdqBEfBbOePp1pG+VeRjnninD+EDHSmucjrkDk80DGksRnH4VGeCcHOOuDUpCqAcmoyGPHGBQIQ56kUh5J+vPFLgj6gflSEMB8oyM9SaAEIyBnjB79KacswwMfh1pcgDAOTn86b22n69aYEbKAck0hPIBHT9KcQc4P/wCqkwM4UcCgBCTnA3Y70xhk8Y59KkwCOeKYMFe+BQIZtAPLAUVINndcn1FFIZ3IZlHy/L7VZUnZhxx2GcVWQFictz16dqsRfIduf61LKJwR5eFyeON3JBqxG58ksz7gRjB5Iqm2TwuA3T61KwVtq5yo6AdzSAsxuXBIUE554q0JGUBsFuM88Yqj5hRQNpPH3verEbsw4U7vSgZZUsSSCpWpAGkB2EHjqf5U2NQ7DcctjjsM01gUZWUMqk4GO5oAsou/KbRkj1yfyp7RqpwHG485BpIghB2kqcjFSMhKbW2gryeOn40DFQJtOOvXr0qZQjHJ6cHaD+oqFIzkoCCT0Gcfr3qRIwAHkdR2MZzkUAWY2UPuCZBz07dvwqcEFGjfjOeOh9sVFGqkkAFQRjIP3qljbDEOqkjjGM/lQBOigqTjA9zwPrT1IRN5JwBz7U2ORkJbG0qOWIxn6DvSqdki7VUDjnOQRQA+PLSYDK56Da3y49afE23IA2ljyDx+tQlQYyDnDZGMDNPg5JK5bjON2c/hQBOOZGQqR3B2/wBamRSm1HkXgnaVH3h/WnBNwBI+XAxknGOuBSHYFLhWVSecj/CgByzKFKcsT1K/Kc+ntViBleXahxn5fVs+1V4Y1ljwERsjIBH3fr3q9aR5AwgA3Yxjn2w3pQBIMskSoBlcDGMDIPJz6mpZfKdATI6qj8PgMCW7dvpUbB1cRPuR2/d4D7mP0PcVHMyzRoksahC2AxUkZHrjoaBliJ0EbKwO44YMx27T021JEDHw0ZBI3BApz+J6EVWEZkBDM5UAbe4yPX3q5JLvxEGDbjkiTnJ9P8aBE0UkIZy4LkE8KMK3uT/hUsZPlZ3srMf4sAj257f0qtHJ8+CHVyNzGQZ2t3Ax0+tEfJ8raPLHUdv8QfegCVZUZ5CuSMksclug5OPSnhB5Ku0Yj38jBPGO4z/+qo0V1jWNlZ3PKhEBAH4HPtk0kaySu7IoZEXO1sg47/hk9KYFmHdgl7kHcCqyMOPoSOKtsSBhyFcqCG24JA6Fe9VVMaplCm4gqWKncMjuOg+lOwfLEg2lzwCQSSQPT2HaqsIlJR3Ys+djDacHk/XsfrUsSEQbViRtynoOhJ+vP0xVR5y5BkZicDEhwc+p/wDr46VfAUIoC5PVCGOW9en86LCE2HcUTDZOBtfjHTPH+fWmBjlZUQMW+QlfmY887f8ACp4LVp5fKgR5JM4WKJWZyfTYvJ+np9a67RvhP461IRzQeH7m1jZBufUJFtk6YzsJLd/T+VOwnJHExHzpDmbCKCNpAYnPoPwz+PNTBVw0KhFAC4LrnA9PQc4//XXqtv8ABu7tUQ634w0GxKjaEjVpiB6HJXP5Vbtfhj8P7IKt14y1C729Vgt1VSc5/un+dawoVJ6xi38mYTxNOGkn+KPHzEoBWSQL94FiPkXOOvvx+dWliIjJRyi7NzHBOPfb1GRx6mvYE8FfC23Hy3HiGYgluJCvJ6noKVdC+GNsP3egapcNndumuTkn/vquiOX15bQZhLMaMev5HkXl7LYyFMhfnACnOAMZPoOo5rNIhhl8yQsm9DuO5VOMdh1z256Cvcfs/gGP/VeC4WH/AE1kU/0NSDVPDtuu218H6VFjuVX+iCto5RiH0/L/ADMZZtSX9f8AAPAYhHIBGJozP1JjbkHsd2eT/P6VPBpty8aGG1uXH3cx28jdevQfr1P0r3NvE6QAi00jToP91X/owqpJ4w1IH5IbBT6i33H9WNdUMhrS62OeWdxWy/r7jx9fDutEu8ej6kQzYVfsrhsAYzkjgH0q3H4S8Ruyt/ZOoJuJBYbUwPTlv/1V6RL4w1z+C7ij/wCudtGP/ZazbnxX4hOSNavF/wBxwn8gK66fDU3vJff/AMA5p581svw/4JycfgbxVKSsOjeXEF2qvmqM/Xbmrkfwv8XiNWaBIlPLMPM4+nyAVLdeINamY+drOpOf9q6k/wAaxbu8nm/180sv/XSRm/ma76fCsH8Uv6/A5J8QVei/D/gs1R8MdaRGaa7sYCDkNKRgf99MKY/gezgjVbnxhpNuBkMfOhBOeoz5hIFcvMy8/u4/b5RWbPIR0wv0Fd9LhPD9Xf7/AP5I46nEGJ6P8v8AI62bQvCEQWK48d2GxQVCRlT/AOgo30qAwfDW1RRJ4quJtpJAggmOCe/Ea/zrhp5H7ufzrNmfOcnNehT4WwS3T/D9UzgqZ9i39r+vlY9Fl1T4UW/zqdcuW6ki3cZ/76mFZ0/ir4YwD9x4W1SbnOJDCg/VnrzqV+uKoTOc9a7qXDuCj9i/3fokcFXOMVL7b+9/5npR+Ifgy3bNr4DXI6GS6jX/ANBh/rUEnxWtF+W18IaWo7CWaZh+Sla8zc54NRk81208pwlP4Yfi/wDM4Z42tP4pX+SPRJfi1qyMXh0XQosc5Ns8mP8AvtzXBfGP4y+LV0q38F2+qrYTTR+fqg06FLVgsgBjt2ZAGwEw7jPVwp+7SC+tdI0q98RajEs1ppyCQQt0uJ2OIYf+BMMn/YR6+fdT1O81XW7nUr64a4uriVpZZm6u7Elm/EmvneIq1Gjy0aUVfqfS8O4OdRuvU2Wx3Xw38T6ho/ii20q2tzeWl/MsT2fH3jxvXPAYDr2IBz2I9ykZIoU2MuGBISNevOAcnp/OvnTwVr+maJqst9dRvLdKnlxAD7gI+Y59SOPYE+tep6Z4qj1OPcTHHEcfJvK45znd/QV+c42UZVHyn3uHTjDU7As7R7VVd2MYB4znk5/OhpgAn70Mc7tmcAYPHHUjPfgVgi/i8ySY/LGeVWRxhc9APTNWFmlZxuAYggKQdwGOefU8/SuQ6DT80ohLyL9/5j3bPJHHXPXjpSF8knBVd4LAHaCueg9e3txVWJ3dpJFdl2/LgtknPvT9whUIpCliCoHYD1z79vWkArKWIwxBBKkoPvH65qCQbkUoNxY5Ysf8555z7VJJLkeUBljgDYOCx7ZP5cVHKVRWG9jg4wTxjoaYDEWNWLSMqdfmxjav1/zkmmPNuVSd/QALu4A98dakEbJCJEyQFGFXgHnrn/PTpTP3ZLHbyvoCcccj8/5dqQEPICKNvcfIoOW559u1LLsich2Ik242787jipdoUkovIGVOfu98kdD/APqpqxqGMkxjJX+HcD9QeB3/AK0xEltCTL5mdykbVBwTg9x3Fem+Hvhv4V1jwxYa5q2u6/FczRszWtlDb+WoV2QYZ+f4c8jvXlwBEpViG6ev5cDrjmuru/FUumeD9DsLOUo4tHL84+9M5H6V9Bw9lkMwxDpT2tc8HP8AMZ4GgqlPdu34MzfijfeD/BfhO8m8O2+uXt+kkabr+6hEQDOAcrHGCTjOOcfWuT0/VLbU7OG/tH2wzp5ibhgKPRs9SCDn6VlfEO6W68B3peVS5libG4En5+a4fwh4llitf7LkJKRsUjyMgc5/rXXxPldDAVoU6C0tf53Zhw3mFfG0JTru75n91kenSazdaUq6np8C3d/ArPFDK20OxQryfxOAOuB0ry+T4mazjalhYpjjkMSMfU1263HnI0W4Nk/w9W/E9q4rx1oUP2yO5hgDSTYTCJ80j/QDLMT+Jry8DnGIwUHTpSsnqeli8qw2Kn7SrG72My4+JOvEHabRPpGP61zGsa/d63OJr+RGlVNisoA47DAqz4g8M6j4auobTWrZLS8lTzGsncefCO3moOYyeoVsNjqBxWbFbq3KqM1OLzjF4lclWba7MvDZdhaD56UEn3RuaCdgU9GHAJFd4vjG/wDDvha6htLKKZbqaJppZSTs2BtowOxLHn2AritJt3BCqCM11lnbpNAY5oQ8ZXYysCQc1y4PF1MJVVak7NG2KwtLFU3Sqq6f6amRN8S9bY/JBZIPURZ/maoTfETxE4OLmFP92NR/SsjWNJhtrpymFQnIBbH86x/Ih3YDRn/gQNelU4jx0v8Al4/vOSnkmCjtTX3GvqPi3WNTtDaX94JoCc7DgYPqPeqemqJJ2YHI3dfWmRaZNcf6m1mk/wByJm/kK3NL8OeIGkH2fw/q0o/6Z2Up/wDZa8qvi6uIfNVld+ep30sPTorlpxsvI2rBGTbkMfTacVrxRnyy2AmeSMVoab4G8YS2xkHhLWQiqZHke2MaqoGSSWIAA7k1SSMyR7w/7srlXRs5B9D3zWJoRPEc5AxxwfamhR94BioBxg1dMDAKGUgngK3f396jkQscg7VBwMkdv89KQyEhEXkAng9ckZpGVljUk544UDpnsBUwXO0EjGO/b64p6rgDrubjOBz+f86AsQjhQGQE9eR1NNc4HUDcMjBx+narAUKnLMWPUZzimbQUK7sDb260AQRuPMRUXa2c5J+7T1ZVBPXHzAM3P+TUiQosQdQSSTxj+f8AhUWxyzfLjbxkrz+dACbArhfmDEbiccgVA7KwAA5HHHSpiAu4YG4nB9ahlQiYIxHPzFe+KAGFQ0uT0HTnNNOBKTx9OuKfg7CzYUZ4UdvpTTEFAYcknIz1+tAhuw/ebOc9McimOg2dzkd6e5Cpg5LZ79WJppOBgYJPH0oAhfbv5YEk84H8qZ1/H04p4UCPnls8+1Rn5sEnGe39KBjWHqOevSmNkMuM8VLj5SeB9OajPLk9eM896BEbkKMdvSkyGAwvHbFDKc9AcdzQq4Prz1oAZwQCTxQcKOR7U4nt0479qaR+PHSgBhBB7jP60o+p4P5UuTj1wKTp93g9qYBty24AZNN2jGdwIp2e4HGKY2ST/nmgABC8Z/Kim9SeCfeigDuY8rkkn2x6VIZB5iMoPT6VHGeMYAGMc09d4zjkdM9qgosJ9wbi6jtznFPXKtnGBz75NMR8uFyR2yKmRBg78fL0HQ0gJVk3SAOFOB0FWkO1x94KTgEDpVMRBXLp2/OrO5SAvPSgCdJ137fu9idv9alWN2KbXCgNyWPSqpVg6qsZVeoHarSZL5kUZH8I9KBk8ccckhJwW/iLfyqZQpdfnBBPXPSolKxuDjAC4HPT60q7TyrA4PcfyoAtKxDlVKDjC5/z1qRlbrIM9vf8agBbcRubntjn61YHyiN2DY7jOPxoGOjVlJK46Dknip95LeYyAMOPTNRq4UsG5OeOO1OJHlkkqM8g+o9KAJU+dsFPu9icHB9M1YjjjMYVeeNwIPT05qtvSMYAYj6dvfPUUQMu4YDAqeFJ+Xn9aALMTQvuZ3O3OQScZ9KcMF/lXYcfe/ve2aWMHcylowzZAYcAH3Bp8ZC7o3BzuAbH8J9aALETCEMHzGvVmycGnCX5iqhScdGAH/6zVfOFCxrns3Ofx+tPjk3ARhcqRzkYzj1FAF1OEDENF0AbGQD3/Op1naMMdxRjw5zuP4H0qnGdx3vIMBcLnAXH0NSB13BQm7njcpzk+hHT6UACmR+I9538rwPkPqPSrsSxScqjll4DKxz/AJ/DmqEKKxLFS3QBiQCP8KuM915xZ441OdhkznawHcCmA4AGVw7lSv8AEGIxkfwj/PpUsbAF1mhdYwvLnhD+HrUI3faFVpstjBxwPwz/ACqVpAyfKFcyN8+cqSQeMZ6flQFyZzhgBhATxhRn8B3pyEkFYMl8b/MDc59/Qf57UyOSEnyzvCg8ZHI4PekMKx5kJbbgDlcAHsB1PrzTESmWSKUs5diV+UBzlh6c9e9Tgu8WSFCEjDDv757/AEqruZki813O07hsboT0xmpzHIsyFWZSq8qo+Y5PftTSFckwUlBeNBkEFWkyAPX3+tWNyS26t8kKBlyWyNvvnP45rovCPgvxJ4yvtmhWubWFz5l/O2y3iHclscn/AGRk+uK9U0nwt4D8GSCYxL4q1pTn7TcKBawt/sJ0JHryfcVvRw9Ss+Wmrs562IhSV5ux514W+HHirxWRdafpxjs+v2+8YwwjB+8rH5j/AMBGK9A074eeBPD5D6/q914ivF621kTDbqfQsDlvxb8K0NU8RatrLYvbtjF/DBH8kY/4COv45rLL8Yr3MPka3rS+S/z/AOGPGr5w3pSXzf8Al/w50cPiddLtvsvhjRdN0SD/AKd4gXP1bHWs261jU79ibzUbmbPZpDj8hxWaGwc0bq9alg6NL4Ir9fv3PMqYqrU+ORLkZ4AHvijefWogeaQviumxhckZz61Czn1pGb3qNmq0hNgzVA74705nqB2zW0ImbZHI/FV3anyNVd2966YRMpMilbFUJn5PNWJnrPnk5rqpxMJMrzN6Gs2d+TVmeT3rOnc8iuyCOeTKs78+1Z0z8HmrMz81nzPwcmuqKOabKk7cGsydutW534ODWdM/UCuiKOaTKsrdeapyHNTyv15qqxya2SOWb1Im60w5PABJPAAHWnnkGi41RPDPhu88UyhTNbEQ2CPyJLtgdnHcRgGQ/wC6o/irDE140Kcqktka4ahKvUjTjuzg/izr3lz2/g60lBj01me7ZTxJeMMP9RGuIx7+Z615a0ghhLkZx0HqamuZmuLppGdpCSTvc5LHOSSfUnJ/GqE7mW6ES/dj6+5r8jzHGyqTlWluz9XwWFjSpxpR2RPZlwd2TuJzn1NdzoN4U8tGcj0BPA/wNcZbIB/D+tb9hvGAM4NfP7npnqWnXLSQgjzRCozyxwB6r68/lWtbOhhVI/LjH+zt/X1Puea4rRpidiLkL6g/5xXW2swaIYJLNydxyD+H+NMZ0ELkK28uihdwXcMkjqcdcD3pksqhmYM6lurADBPoF/xqmsimMLLvILeykkdA2PT0/OrAYyKT5eVyAWAUZxzx7epP86QDg7gYVvmxl8kgr/TOOfbinG4WOLdHKQ2M7x8uPTHvTVlYYyY9oX1PPPUf5xxzVdpXMrqjsG9QAAq9gD157nNMC8rsFCgsWTG4k7SpHPTPGP61Gm7AU5XrgE559QO/+PWmW6RKjbsF8ZUnkr2znt3PrTlmwr7GAJkBAQYI/wA8e5pAJL5kaEEqGkB34OGxjjd+OP8ACoYhGIWDoDtHByT9SeOnXpU0vlrEwHloMdcHHqf5depquQZomDMQuATHjnPqSD/PimA6STOGAH3icR8nOP8AOO3J7155498OS/Zz4htXly3E8LSE+wZc/kR+Xeu/LLvLSZCj5QwbHHXkAdfpWfqkiXunTxzFUSQBSAuOnQY+g/zmtqVWdKXNBmdSEZq0j58kubrzThJMe7dq2fD6O0xd1xltxGa6Wz8A694p16TTfDOlS3ksQ3zOCI4rdP78sjEJEvuxHtmu6hsvhl8GrOK98QSw+N/FDLvhs1UjTbduxCNhrjB/jcLH6K1dlKhiMXr9lbt6JfP9N30OOtiaOHtHeT2S1b+X67Enhbw3ql9orazfXFvovh2IEza3qjGK2A9E43TP6LGD9RWF4j+KulaXIbL4Zw3MM6IYn8UX6AXzg9RbJytoh9VzIR1YdK4f4gfEjxR8R9a/tHxFqDyJGMQWqnEVuvYKo4H4AewFYmn2EUC/adSVmPBjt/73u3t7d+9OoqNB2j73n/l/V/QKUatZc1XTy7er6v8AD13In025uIX1CZ2Aclw7nLSsTy3PJ9yetfVvhj4A/DPX/DaeIbWdLG3jdLW5h1jWnhaKcpu2ghQHVgCykc4yCARz8wXmqSXAIkxnGOBjivsfw2yr8Jb9U4P9t2x/8k5K86cuZ8x3RVlYbbfBP4R2JxNrPhnjri9vLn/0EVe/4QH4P2g2x6lo5x/zx0a6m/VyKy3dz3P4mqz5B96i7KsbSeG/g3aSbleZ39bfwzCP1kkqcSfDC2GIbXxNKR2itrC2H8mxXLsD7VWfjBzii4HVtr/gqBv3Og+Jph2EutRRD/yHDSzeLfDvlf6N4IQ8f8vet3UufrtC1xrYIqu7Nzg0AcP+0D4pvbrTNCsLO0ttJsLqKeS4tLFpCk7JNtUuzsWbA/hztzzjNcN4Zu1k060tHyzGMlGJ6Y5I/wAK6H43APaeGCf+fe6/9KK8/wBNvG086ZOGwPmQ/QrTEduY1E/PIUEMCOM5pflYjIAKnkAcfTFRwX8ckKiONRubJDk5/nT870DI3yYwW4C/l60DBRlPlO0/xDrk0iqApIwXxyRzTwwIZcllQc7uMDvRuJCAn2x6D8KQDJHIAVVBPTAFQZk8sB1wMAgZxipn3bAS2O/Hf2xUTKwTcML3bPTFMQOyu2CyhMYApjsV+Ug46kk5FOZQi7A+e7E45/8ArVC5DkqARgY9cc/rQAn8Ybg44yxwMe9IhCbiSWZqUr+7IXJycc/xc0jBVJbPzY49eOKAEClnbCdOS3r/AIVC4BY5xjgAjvjsKcNqRk7iMjJyehprF8DK8kcY7A/1oAiyWIbYQfXP8qZnKYGcY7dh/SpAMjgE+x7+1IWzlRt9cgUCIT8q4IHr05+lNJIyTyfU04jPH8R6n3ppX5ycZ9M0AMOWUkN9KZ/CQGx6DHWldhnktjvg9aj5I3UAISC2AQcelLxnnA9cd/amhSzg4/8ArUE7j1wPSgAIA5AB9jxUfTkjin5Bbv07UjAZzjn0J4oAYRg4NJnpnGMcU4gkc9qaTjoB+FACH74A4H8qCMDceOeuKCzDjkZ55pu4H1J/pQAvOSNxFFNDgDC5/OigDtgx3Z4+tSBgMEcjuBUew4zyB6VLHg528HHNSUSxqcg78g849KnjydzHcTnHTOarg4yCCMHFW4sqmM+/ymkBIjtGoKAZBx0qbep2bV247rTN3zqCpyOQB0AoABQfKcjpk5oAtoGBU5ViRgnsKnAGcbssODtGQRVZA5Tjopztz/KplAEROTkdj1+hoGTK2UBCkEnjPTFOXCykAcetMXAiVVGCR25yKkV8rkgb/c8EUATRn5y5QL/s7jyalaVBn5m2/wB7P6VDEQzYaPk/eOM805hGsu9WGWPA6YNAFmH5kyGz7Y6CnFm6YQDOBhf51CJGCkcLxjPTP1qSKMCLBO4g/wAJ5we1AE8JCr+8LbeuRxz9asDa6FAXBPBORVb92SeCMnkkEbv/AK1Sr5cSKUIZwfl2HlTQMsLHheRkd9x+7+FSbVGFTdsB7DOD6+tRBsgbThmXqozmpFKqcFCMnDc9vagCVG2yNlyo7Egcj345p+1cFJG6N3POfQYpUDqzDbuz/Gvy4HuOlRkt9ocboogDyi9fqPWgCwHZCrSI42j+M5xU6PtRQrIuQCrHrj8elVlaWORkY7iwzuX5f59alZlJILSFmOc4wQfT3pgOLsQJCxYAnAH3T78d6elwqhhGnzHqWPBHse317VGSzRjZncx+8ODn0FSLkEBwASMc9c+p7n9KAHKoZljUrtDDg8g/j3q6oCMqPkKOFVWYcH61Sy+4EjcOhK5U+3XOPpVuFmj2gcv94tn73ueDk0xE4QGVkCFTt2qcAFh+B/MmnyIVkKgNjAYfNhie+KYuwDcy/MFzlj15/PP86u2VldateJp+nWs893M4WKBVOXb8e3qT06mrjFt2REpKKuypEGacR+S7BmAUJyXJ6KAOSc+nWvYPDfw0sLGyh1j4gmWCJhut9EibE84/6akfdX2z9T2q9oXh3S/AOLiUQan4o27TNjdDYA9VQd29T1+g4Kz3U91cvc3UzzTOctI5yT/n0r38Bk0qiU6ui/r+vy7ng43NrNwpf1/X9djc1DxFc31lHp1tDDp2lwrthsLQbI1UeuPvfy9qzA/HWqofmnhsGvpKdCFKPLBWR4U6sqj5pO7LIk96N+e9Vt1G+r5SblnfRuqANn60Fj60uUdybf60hf3NQFhSF6agLmJS/HWoi4FMZs0xm4q1ETYrNxULt3zSMxznNQs1bRiQ2Nkfmq8j8Glkc81VeTg810xiYtkMz9az5n9aszSdazp5OuDXVCJhNleZ+vpWdO+D1qxLJ1rOnk9811wic0mVp34NZ87nmrEz8/0rPmfOa6YowkyrM3Ws+V+TVqZuvNZ0xNbxRy1GQSsM4quxp8jcmoiSWrQ5gRJJZUiijaSR2CIi9WYnAA+przb4q+Ilu9ci0CwnWSw0kPbo6HKzTkjz5fcFgEU/3UHrXoGt6v8A8Ix4NudcV9l9MxstNPdZSuZJh/1zQ8H+86V4BK3mzkgEL0Ueg7V8XxPj72w0H6n2nDOAsniZr0/r+upWml8mAuPvdF+tVrdCBk/jSXD+fdYU/InA9/U1YiTGBX5tianPOy2R95TjyxL9sAfXFbNopBDEjr3rMtlwo6bq27JMj7v1IrFFM6DTV4GcKO5ODkewIrqLedmXBXhxyyqc4Hbjt9K5W0JGAASeMBeOa3bNgxKlBnPHz/nn/wCtTEdJC4ESK5VMLkYYqTzwM9vwq6vmyS7dh+VcHBOAD/TvWRA7KNvmEkvkgZ7dPw9Bmr6zMctjdtBx1wuegwetAy3uLP8AvCV3cHJ3Ejtx0HHanNDGVYqvlk/Mo+9+Bz/Oq6+Wi4f94Su4DkYPbt75OKczkgOx2gLnCncOnYDufqTzSGWJVRIzH5irgbvm44927dKjLEzBo8yFTt2ycg47nnk55wPxpFDpEqqgRuh2rvI5yST0601SnmNEJFUKT5gBA3Z5AyelFhXGTSSB2ijKs6tyBkZ4zzgc/wAqiedgimJMg/PuVe2OOfXj8MCn7yxaZiyrtCkjBQ85PXqMdq6bRfBU+p6dDrutTDQ9Ffhb67TL3WO1tDw0p9+EHdq2o0Z1pqFNXb6GNavCjFzqOyRysYnvL6KwtoLi4uZJAsUMSM8juf4VUZJNdVJ4K0nQbaSbxxft9qQb/wCxNPmXfH3P2m45WEeqpuf1K1Lr3jjw/wCCdEmj8OW50W2lBR7xnEmpX3qpkGNinuke1R3Jr5v8W/EDVPETNaL/AKJpwPy28Z+97uf4j+g7CvqIZLQy+KqZi7y6QX/tz6L0PnP7WxGYycMArQ6zf/tq6/M9gl+I0/jPxbo/wv8AAR0zSIdQvFtopVhK2cDt/wAtNgy0rcf6x9x9Kr3H7N+lXF099rnxaluppDvke00KaVmP+9K65rzL4MNLH+0B4Tu4lYiHUo3ZsZC8Hqe1e83/AIhP2cBW7V7GWYKGdRk6+kIOyjHRL+u+55eY4mWTTUcPrKSu5PWT17/pscbF8IPhdpF1uuvE/i6+dfulNPtYRn1w0jV454pjtbTxVqFtprXLWcVw8cLXLK0u0HHzlQBk+wr2m5u3uLgOTnJFeFeIp2XxPe+punz+Zrl4lybCYHDxlRjZ33u2dnD+Z4vF1pKvK6S7JFaOIuhJ64NfafhhCPhhqGen9s2//pI9fHVsivbbgM8dBX2b4fj2fCm+5POtW+c/9ej18H0PsSm429Opqs5Hoamk4Jqsx9O/epKIpO+f0qtLjnFTOee5qrKxyRQIgkfAIFRE5BGecUsh5yDUBYj/AAoA83+NZ/0bwyOwtrr/ANKa8qvpcaXYj0Y/yr1L41Puh8NjHP2a4P8A5MmvJb5v9AtB/tf0piR0uk3ZWJQzKOmPaujin81ctxzncePx/pXC6bOwAAwB35rprSbzMBn5A5J/z+lCA2kYfLtG4ckKDk//AFqkXBQBcg99v07/AI1WjlQoVKktgccGpky0bEtgfwg/oPemMlzlmKKx4xlSPTr/ADqGR1wCSDnpg9PrQ7KH5ZQpwDznj0pzTIi/u1Bbgr22n1x39hQIh2EKrMSM84AGaaVAGCwIH8LA9e/SnsrySfMOvcnk/jTAwWQEbWXHXFADd4GeSoOcc9PU01v3oXnap4GRjikfDZZiQDg4znNI5H8AUAdDjPHt6UCIipcngbe3YVGTznbwOfrUshJ528k4ye9M2gjJ444xz0oAU52nIUDgDB4FRHkkMCe5I4qTg8ty3XPUVC2VA2g56Z9e9ACHjI4yTjjrURy3BI/CpGJwc8dhk1GPUlcDt60AMbGRnI7dckU0/McenFPwM7iVOPTPWk3Mnce4A/nQA1sCPg5Ye+M0zG4AsSCB0NKem0dOw96B1Y87qAGlRgnP4Uw9CevPp1qRuhzg+3pUTEcZx055oARuxOMgUmOQMYxQc7sH8aUAYAxTAjbBJwBzxio2OeDx9KnyAuSTjPftUTD5+cjNIBueeeKKOAcZx+FFMDul+73x2qaIncGVDgcnPeq6oQ2c59qsZIQYHTsOtZlEuQFDcAipkY4+UAke9VkBOcED6cYqVQEIzgZGBQBbQ87gxHqfepUIJAK5Pr61VBBdRz/IGreFVRlmOeODQOxOnQHdx1JHanMcIct0GcYzTNryBgmWxjCqOtKrA5RtybuDu4oAso4IAVee+eMflTxzwNo5yMjBNRKhTAGVVumPWpuWTdld3Td3/CgBykDDsCGHcZAxTv3eQzgrxjB7e9ODBogGYEDpx0+tIqhmfv3wO9AE4JVVwpbHU+oqRF/eoxBCgHAPAFQRHgbcYHTFWYyAo+TknBIHQevvQMcBvKoz/NjJ68e/FBYbmY5x256mgDyxuQEkjHAwT9aImbYwYEE8MoH3vpQA8SKCwZwSOhHBB9QKuQ4cKHUkHnGc59wR/KqSFkQKqll3cDI4FXkdhwkSgDpg5NAFuBlJA3MWJw2OQ39aPLAmbHl574GAR6AUxZCGCncQeuG7+nFSh4hCHEqtt6gkcf1oAmVUHzvGzjjYsYDY9ScmkEQTOWXAGQ7nkZPTA6mohKqShlkA4G1iuM+wFSxHc5ICIuclT3z7Dv8ASmBK0e1SrIpVeSXXAB/z/wDWp6s2wZUFNxBYncRx79qa8ZCqDuyW+YAN8uehHb8KR4g6EqCeeXc7QQPb+tMRKqbi3Trl9pPXtuqclzIVZwrAd3zjjp/LioolEY3AvtLfxqOPfitCCIyuUiSTzZGwFQY3HNXCLk1GKu2TKSirsuabp0urajHYWdo81xJ8scYHUepx0/z9K9b0mztPA+mPp+lypLrEy7L3UF58of8APKI9sdz6+/TP0nT4vB+mtaRHdrU6AXc4624I/wBUp7Nzye2cdc4arYAAHFfZ5Xk0acVUqq7/AK/D8/Tf5PMc0dVunT2/r+vL12uB6eG5qoJKlD17zieQmWQ3OaXdVcSUu+o5R3J9/wD+ul34qvv9KUPRyjuTiT0oMlV99G/ijkFzE/me9IX96h30m71p8guYkL0xnphfk1EzD1zVKImx7ODUEkgprvVaWXitowIcglk61Rlk6806WX3qnK9dMYmMmNlk4PNUJ5OvNSyy8HmqE0nU10QiYyZXmkxmqE8nFTTPWfO/BrqgjnkyCZ+9Z80nFTzP71Rmfmtoo55MglkznFUJHqaZ+eKqMSea6Io46ktSN+9La2095fw2lum6aZxGgJwMk9z2Hr7Uh61R8U6unhrwFc3SOU1HUg9nakHBiix+/lHvtIjB9Xb0rnxmJWGoyqvobYLDvE1o0o9Tzn4m+JoNc8Si102bfpdhH9jsyOkiBiXl+sj7m/3do7V5/dTeTbHB+dvlX+pqw7tLKWIxnt2A9KzJX+03hZT8i/Kv09a/H8xxjm5VHuz9aweGjTioRWiHQR4Aq9EnzCoYlwMYq5BHk9Oa8NHoF22QEjcce9bdqnccDr+FZ9tHzxwB1GK2bYY+UD86tEmlar8wwATnjI/UVr2pUYCfTOSfxrNt42xkEcemc4rUhjBwG3NnuQTj0FMDXgmUICN84Jz83AH58mr0DZcM0bO5OC27OT6Ek9vbp0rLQIqDeGIHYdWPv6f0q3EX2787ti4UAckemf8AGkBeVwFL7gQSQNpyfwGe3oanEoOcYI4AUJwR/n/IqoNmS43EbQAHPJ+gHP4d6tW8TSuFihdpZjtjjiUl5CegwOp//VTSuF7bjo8uoYgsQM5HQjOPXgY6/pmtHRvD2q6/qLWuiafLeTR/PJKCI4oV/vSO2FRR6nHoK6m18E2GgQJffEC+ltJGUOmhWbhruX081/uwL9ctjoKqeIfHZk0RrGzjtNG0K3+cWlvlIVP952PMj/7TEn0Ar6fKOGMRjkqk/ch3f6f1bzPms04loYR+zp+/Psv1/q5uWFp4U8GWizSm08T66pyksqFtPtG9Y4m5nf8A23AXPRT1ryb4jfFlo9XuJrm9fVtYb5WaV9yxY6KcdMf3FwB3xXB+LPiXdXhks9GlliiOVe5ORI/0/uj9T7dK82dmkkHVmY4AAySfQD+lezWx2EyqDo5eve6ze/y/q35nmUMsxWZzVfMX7vSC0Xz/AKv+Re1bXNR1q/e81K5eaRv7x4A9AOgHsOKbY6PLfp9qnYw2o53dGk/3fb3/AJ1oWGjW9qgu9WUO/wDBbZBCn1f1/wB38/Si+1B5Gxn2AA6V8XisbKrJtu7fU+yoYeNKKjFWS6HQeBLyKx+KHh+G0Ty4o70NgeytyfU+5rvJrsyKCTjjucV4gZphLvikdJBnDoSCMjH8jVGWW4gfa7SNxwc17mRcQxy6hKk43bd97dF5M8TNsjeOrqtz2srbX6vz8z22S+ijkBa4hXB7yL/jXjfiOUSeKrx0IKtcMQRyCMms57mQ8BX/ADpBvldNwIwepOajO+IFmNJU1G1tf60N8qyb6jNz5r3Vv61Og087ISfY9+vFfZ2kHHwru/fWbf8A9I3r4ytF2wEE9uPfivsnSWA+FFyfTWoB/wCSbV8x0Pb6mdIxz/SqzNyefxp8jjNV2cD696gq4jt9KrykY4pzMBk9qryvwepNMRC5FV3Yck092qsz45oA83+Mkm8eHvQWs/8A6UGvKL7/AI8bb/e/pXqnxh5Ph/H/AD6Tf+lBryq//wCPG2/3j/Kh7AixZMcDrg966C0kYlVK9/pn3rm7NsLW9auDtJz0xyaEB0EUwaLbn5mPJ6Grysrbfn578dqybZ1BBGeO9acMpChNuBjlVPGaYEwUDsSvfzGOPqaQGMAbgOpbkdQP6UfeyAFPfoSAfbFK4HlMVZiTjggDI/w79aYhsnLbzEcscAN6fQVVZ9zk7Rx+dWWB2Dg8d2HJGKiZPl4IPGcDoKAGOXCHCjLdc8/TrUDNjarcjOPlPcVIxyhY849B1NRlQ3zdOMjjrQIcTx9wg9Cc9BTSOQuCFzjg0p6EA84yADnNRk7Rk4xn/JoAUsAOxyeKh3HaRknB7U/ls/MGz79fpTXUhjnOeg9qAI2++cnvmmsec9PXPNPZRjIPbNMO3bu6E9yelADHbA+8MkVGc5Bzk1LjL4b37UxwSTuxnuSaAGYJbJH09aUYGcgg9gD0pSAFyW+brxUZOEPBIzxxTAN244XOPp+tMb9eKUDPXj2b/PNNIBHck8/SkA3jnORn15pxC8/Nn09/8KMgeoPXik3AfeOPUdKAA/KMYGQM5qInru609ss3c56Y7Uw8cgfSmAwsq8EAfUUUbs87R+NFAHcxnLAkcVIiln+ZypB6Y61EowCMEjrxU8aZbJ5zWZROoTbn0PNOADMDjaPekUbmABAHYUiNjOD+GcUAW0xke3Y1Oh2yfMAMHIxzVNHV3YKDgeg61aQkdcsCOAe1AFoglP3YLZPzev4U5VCANwF9P8ajSVi4GApz68VYMRkWQAgqTgkjt6igYkbFuFbOeARUuMuArAsByp7VVRUyq8AA8nFWIjGzHOFH8LY6+1AEnzseIzj/AGm25qQEBsKOvGR3qMq5YHIyP4R82RT4WzzgZ9Mc/wD16Bkqbd4ABDDjpx+dWnTEgAGC3BIPeqyEAHLAY/iHb2qymJAYwyu/Qjbzj60APZmMI5yemCelL+7zuI3Y5yDxSHKkb92cbVKtndj39qfmFoxGNy44ORkj8aAHRyKhG2TcR0OetTLI4JwpVAOc8AGo8uQrE4A5DdafyCuEJC5YFcgj3BoAEdwSpYccDgf5/OrSyHeRwpQ/Lu6n/PcVGhwNnmbue3zY96a2eI/TgDO7j1oAtq5VfmZSTwwxn/I9qfuzKgZXZSchTjgVWRmIRcqB/cxxn19/rT4omMwyBkDDkEDH58/pTAtrIYnGGdFbIHGPw+n8qsI3EauckdQqgYJ9Dnr7GqcQYqCB8gzufaRjHYjnFWY4nkTzM8qMgNnA9h6fTrTEX7aCNt+wxqGT5ivOa9B8N2Q0Wwg1ydR9umT/AIl8bjmFOhuGHrxhB65P8PPKeFNGhvLyS+vVb+zbMCS4OceYxPyRL/tMRj6AntXWT3017evdXBUyPjhRhVAGAqjsoAAA9BX2fD2U3X1mqvT0/wCD+Xrp8rneYvm+r0/n/Xl+foXUlJbLMSTySTkmpRJnpVBZM1KJPevrJI+dTL6v71KGqiktSCTjrWbiUpFvf60B896p+ZnrThJRyD5i3v8AenB+1VRIfxp4f3qXEOYsbvek3VFvpVEjDKoxHrjj86LWDmJN3vTS5rOu9d0PTyV1DXtJtCO097EhH4Fs1lT+PvAUJ/feONAX/dug/wD6CDUuUVux8snsjoy/vUbSDGK5C4+KXw2hBJ8a2EntFDM/8krKn+Mvw3jJ2+ILiX/rnp8x/mBTVSHcPZ1Ox3jyjpVSWXOQK86ufjn4AT7k2rTf7lmq/wDoTisqf49+DlJ8rTtZl+vkp/7Oa1VamuovYVX0PT5JD61Ukk4615TN+0BoPPleG79/Tfexr/JDWZc/H2A58jwov/bS/Y/yjqvrdJbsX1Ss9onrksnGc1Slk7147P8AHi+f/VeG9OX/AHp5W/wrOm+N2vOP3WkaRH9Y5G/m9UsxoR6ieX130PZZmrPnb6141P8AGLxXL91NNi/3LQH+bGs6b4qeMJB/x/xJ/uWsQ/8AZTT/ALYoR7i/sivLt/XyPZpX+lUZSewz+FeMy/EbxbLndrNwP9zYv8lqhN438Ry/6zWbw/8Abdh/Iioef0I9GH9g15dUe0SLIf8Almx/A1AY5Q3+rb8q8Ql8Uaw5+bUbhv8AenkP/s1U5Ncv5Pv3JP1JP8zSfFNGO0Px/wCASuF60ndzX3f8E+gLeye5uY4BJHEXbbvkYKq+rHPYDJ/CvF/iF4lXxD4rkktCw0+FFtrNG4IgTO0kerEtIfdvasIardg8TD67F/wqtcv9ouDNu5c5f2PevCzfOnj4KEFZI9rKMl+o1HOcuZvy2M+7k8u22r9+T5R7Duarwx7QOKSST7ReM4+6PlUe1WEXua+ExNT2k9NkfYU48sbPcmjUHFaNtGcjjPoKpwplhzWvbICB8ox71iimXLdDkenTntWvAoCdQp45BP8AKqVrHkg4HoK1IozvAbPvg/zqhF21CkAMMgc8d/8A61aUY75XA5yOfwqpAu4cLlicjcM5q+iSM4ySNucAdQPwpiuWQYypVcevycknHWrkULMRnOT1DfKF/wDrf/Xpmm6Pf6vqsen2FrPdXLkYhiUuxz/L6mvT9I8K+H/CkaXHiuW31bUI23DTIXzbwt/02kH+sYf3V/EivSwGV4jGytSjp3PPx2aUMFG9WWvY5/w14J1fxDI13EYrDSkP+kapdLiFPTYOrNjgKM12g1nQfBFmbTwqsrXpUrLq9yAbmT1Cdol9hz71h+IfG+oaxOsaPsiT5YYolCJGPREHC/hz6k15N4q+IFrpTSWtgyXeoDKs5+aOE/8AszD06Dv6V+gYPh/B5VTWIxju/wCunX+vU+FxWc43NZ+wwqsvLt5v+vLsdH4q8V2mmxm81S4YvJlkgU5klPrz29WP614v4i8W6n4hn/0hxFbIcx28ZIRPf3Puefp0rG1HUrvUb2S7vriSeZzlnc5JqC2glvJMIdkYOGkI4H09T7V4mc8RVMTeEfdh27+v+R9DlHD9PCWnP3p9+3p/nuEUc93dLbW0ZkkbnA4AHqT2HvW9aW9tpI8wHz7no0uMBfZM9B79T7VCJILK1NvZjapOXZvvOfcj+XaqjzF2LZPsMV8ZWryqPyPqYU1EnubxpGwpwM+lUmJcgY61IIyx5xVmK3JPIOK5yyGGDceP0pbq0V4MkAEd61IbYAElADjPP86ma23xYPA7AU7Cuce1uQ33akjh+bpW89gWYkCkWyBwMAAH9aVh3IbaM/ZmbBwAfwr7AsB5XwtuV/6jcX/pEa+VIrXbEwIwAD+PFfVCOF+GNxjvrUX4f6GafQXUyGcEHkYqBnAJyfwqN34xzULSc4/GpKHu/B9apySc093wKqSP1/yKYhWkyMHPFQSH5SfagvjjtUTSfIQaAPOfi8xzoCn/AJ9JT/5MNXlt/wD8eduP9r+lem/Fw5n0P2s5P/R7V5hfH/Rbce9DBE9pggEjgd63IPlCkkZ61hWhHH6+1bdoMp8ykjGevWhAa1u4aPIz+VaEMrLyMBc5ycY/Gs+3+6M4A9qt7yEUNhgBTAulzsC7gcDgE5x71OWDjaAQoxgnr+X61VU7iCWwueDnr/jUnSMk7Ru6lux+tMQEFuT8qZOAT2HFDbSpVSWA9sfp/nNKEUcbVLEZyBjP0zRIVUjDc4zkN0Pt60AQuCZACGY5zgCmADqxzzyx708bSNuSD6E88/0pN3GFwe5GaAI/vDHQ46k4/lUbIQc4/AmpCScBWBHXJzjNRkYcc9O/rQAgJJPzDn3pmVJLZPTp2p55OWJ4Hzc1GfvYxz3FAgCkR/hnjtTG5JBHOOgp+c8Dae3tUTdcLz6jsKAE6LnHHXpiohuYggZz7dTUvJU4G3HB4xzUb54XJHGM+lADT2HPXmmHlcZwOvpSsMH6U1vTGPSmAw9cZOT1HahWywAGO/FGAeGzz3Pem9Dxz/SkApOM4I64NJk5JGPT3phOSBjNKvOFwOe/tTAdjcQm4HPUmonABwv51IM7cHjPXnFRtkL2HsaAGYPr+Rop4zjG7FFIDvUDBMA4PbNSZ8tBtwfaogFBxvx75oDNkgHOO4HSoKJowxIbIBPfOKjdsDIBwejHvT85jYAke45FIQXXBGfYUwLMJxhuE7Z9KtKSyjJORxjOM1ViOEUEcH8M1MrBX+Y45wDnJpDLEbbJDgAEDvyasLI20bnwp/u+tVVy21S4yejE4xVhfMVtp2/L325B96AHAdP3nT0p5VgSQM4JHPr/AIUiAqNuMktnA71MQEU+WMZ5wDwKAFwGIYrtOeSKkQAL+PUf54qJem0YBPPHb3qcr5RKsGVs5yRnNAyVVJ4VlBHPTp7VIGYYZACFPI71Eqk9Tz6E9am2rznhicBj82aAJ5G3RtlnDg/h9aQu3m4MwC/exklV+lRCTdKvzFCq52gYx7gUbsuoWUoWPILYz7GgC1CxiXzUDFWOQxB/PFWIyPLyM7f4GHA/+tVJAEckp8xPGGwRVslSNwBl7kdSKBCurb97naCMkk4/lREQVVWjwMcAngfiOtOUM6ht3LZHyg/r6U8ZR2LjzNzYJDZznqeKYEiOW+fYu3AGVB59DjmrC8vkBUwdyr6ep/xqoA7HCjZnA2jjjviptuzATMYBxxg4989qYFtEPl/6xmPVfl2Ec9fp9avW1q85jtYrYyzTOEhiQk73Y4A575qjG5X7hJcDDEHJ9vp9a6jQd1pZy667N53zWlluOSrlf3kn/AVIUH1f2r1MowDxuIUOi1f9ef8AwTzs0xqwlBz6vRG63k6dYRaHaSrJDbMWlmXpPORh3H+yPur7An+I0iSc9ayo5BgYGAO1Wo5K/VI01CKij8+cnJ3Zqxye9TrIKzEl96nWX3qHEpM0Fkx1p/m1REnpThJ+FTylXLokzUitnvVNXqnrXiHSfDeiyatrV6lpaR8bm5Z2/uovVmPoPxxUy0V2G+iNxclwqgsx6AdTXF+Mfi74J8F74L7UhfX68fYbAiRlPo7/AHU/Mn2rwH4g/HvXPEZm0zw95mk6UcqQjfvpx/tuOg/2V49Sa8fknZ2LuxZvU14mKzaEfdpas9fDZXOetXTy6nt/iH9pTxdfs8Xh6ysdGgPCybfPmx/vPwPwWvNdX8b+LNfkL614k1O9z/DLcNtH/Ac4/SuUafCklgAO5qnLqEQOE3SH/Z6fnXhV80lvOR7NHL4L4Im4bpQcl/xzR/aAHHnv/wB9GucN3cP91EQe/NJunbOZm/4DxXDLN7fCdawF9zovt8WeXY/nR/aEPox/Cue2SEczSf8AfRpDAT1d/wDvo1DzmfRF/wBnx7nRf2lEOit+VMOqoP4W/MVg/ZlJwcn6mlFqmOUqXnNXoh/2fTNs6xGDyo/FxUba1Hjjyx9XrIFqmfu/pThbL1C8Vm83rMpYCmjQOtr2eP8AU0w616Mv4KaqC3H93inCDjoKh5nXfUv6nSXQlbWGJ+834JUZ1SQ9pP8Avmk8gZ4AoMOOMVk8fWfUpYamugh1CQ/wSH8hTDeSHP7pvxapfJ4FAi9qzeLqvqWqMOxB9pmP/LED6tQZrj+4n61Y8odxRsGelS8RUfUr2cexX825I/gH4UbrkqQZAAwIOBVkR+1L5eeo/Cl7Wb+0HJHsVYYMDirKIS2MU8R89KsQxZOSKzsUS28QOBjmtaCLjp2qtbxYwcD1NasEQA5HQdev6VaJZZgiYgDOB61q20IYbVBz0wBVOCE5C4B74NdZ4c8O6r4i1CPTtGsLm/uXA/dxKTj3Y9FHua0p05TajFXZE5xguaTsihAFRiXLYByu1jzXonhrwHdX2nprev3a6JojcLPMuZJyDysEfVz79PXFa+n6P4X8EqJr42viXxAnRAd1haN9f+W7j2wvuelY+ta9qWt6k17qF5JcTkbQzcBVHRVA4VR2AAFfcZNwjOrari9F2/r+vU+MzbimML0sJq+/9f16HVzeJ9J0bTn0rwpYnT7VhtkmZt1zce8kg6Z/urx6k1xeo6iPIkuru4jht4hl5JDtRB/nt+VYuseINO0KzFxqMrFnBMVvHgyS/QHoPVjwPfpXkniXxdqPiC5BnZYraM5itoidkfv6s3+0efTAr6vGZjhMop+ypL3u3+f9fgfNYLK8VmlT2lRvl6t/p3/L8jd8V/ECa7Emn6KXt7U5V5z8skw/9kX2HJ7kdK88klz1PSmzThep+nvTIoi53zYx1VO34+tfm+Z5tUxE3OrK77dj9Hy/LaWFp8lJWX4v1JYIGuCHkJWL16Fv8B71eM4ChIwqqvACjAAqrvZjyT9KkQbuDXgTqObuz1VFLYeGJGM1PHGGxkGnQ24zWnb2y4BJGB6VAyCGHvn6VpQWpbt+A71JHaK3C4PqQavJAN/K5wcYJGKaEyGKzcgBRgE8nHf0qwtupJByOm49xirqRIAD129804xkEjLKueh7/WqAyZbcG5YlAB047U1bUA7QFxWkluS6hyNpwSByD7VK1sqttA4XnleB/WgRmm2Ox1QHGDxn2r6RYEfCyRmON2tR/wDpFXz95R8sxncBzxnk/pzXv13Jj4VKAODrMf8A6RUmNHOO+OehqB370jOM1BI9SMJJPf8AOqzN264pXkGciq7uaYCtJ71A8hwaY79qiLk8GgDgfis2640X/ryf/wBHtXmt7/x7QfWvRvimc3mjnt9iP/o5684vCfs0GfWkwRLagcA/jW3bfKAB/wB9elYlp27ZrZtuy8Zx1PNCGa9u3zDG0fjWjFgjGMDv8wGB/n8KzoBheSPb5f1q/FG2MnBBIORxketMRYVAW2gnccDA+bNLIT9xcnAxnIH/AOunkrGSjrhkODz1P8+PSmkhiQqgA9/WmIbtG3gZBOMDuKdtJ7HgdscCkVFOWYEknj/69Bf5dzNnPGTxQAwg5JA5/wA81G2N5OSzEevGKkJ3EljwD9c/SkEQwXfJJ/z1oERhyWIKsc9ulAKquSMgdqeflPyhPUZPSozIDhB8uecDvigBpK55bCjjn/PWozyDkbQeOtKwBzjByeBTSx+mOM0ABb+HJz6YyfpTGJY9flznNA/EZ60wlj8u7nrigBjZ4yeMZ47U1gCenHU07JzweT070HIDAdO5NMCMjGOOPrTSQD1/WnnqMkk9aaVyRj8OOKQDCMKOMnrTWAxwSM859ak5Kcg46+lNOANufxoAjMfy8EgH9aaFIyBzUhJGcd++KQ5Dc+vp1pgNO0Drjvk00Ku7jv604qSOdvpz3pHwrgcYpANIyThRRSblBwoGKKYHcAksMEgHvT13CPHPPXNIVTgjP5VKN3y9Wz/KoKEhVidoUj0qYIwkJH1z2pBtBHyt0xy2akwwVSWBB44GKAAEkFwQRnpUig7TuxjIyMZP4UiqA6uVwe/OM1IqhyAoIJNIZKoyoOw7u5HerUZ3EhyQVPQ54quT/ACcj1HBpwzuVumeP/r0AWiyruZF5xkc9KlDsACduD3J45qvGAWI3HGcBSP1qcbSypsPoMmgCyvcKOgHA6EUuFOQHBycDB9argscAsAR23dB6Cng7gfusx6/57GgZZXduCliewyMnPsal3M21WCkA9AOpqvuIHzMrMDzz/KnEskmTyCMKh9TQBZLfuCh5K84H8vX8Kjw0jF3G3A5HQN+FLBLIW/1cYXPUZH+RUxbzEDYAycq2M/l2oAerRo4fe2WHbBLH6dgKf8ALs4LbQcZByR7ewqGMokmZYgCRuOOCT2+lTxyt5hXBPy/MQAD7/WgRMv7sorshXH7ws35cDtT/McLyVCdQRwFHoDUKpmRmUISODnpj0NTx+WCvlsocj5vlGG9s0wHqgTaiqQM9ByacjSBAFThlI3Lzx6f5FQcM+9MsCQAcdffk/lU8RZ5QfLDgnlmyefU49PTNNCuXLdJZDHGkWZpSI0yeSxOBkfWulnnQCG1gbNvax+REf73JLP9WYs34j0rEsN0d1LdFk/cL5cZX/no4Iz9VXcfqRVpHGMc8V+ncNZesPhVVl8U9fl0/DX5nwOe432+JdNbQ0+fX/L5GnHIB3q0kgz1rKjk9asLL719A0eOmaiS4HWpll+tZaTCrCy5HFQ4lpmksue9SCTvVFJBUOp6vY6Jodzq2pzeVa2yb5GHU+ij1YngD1rNpJXZV7kfirxjpPgzw6+q6tJkcrBbqcPO/wDdX0Hq3QD8BXyT438ea1431xr7VLj90uVht48iOFf7qj09T1Pem+PPGuo+NfFEmo3jbIF/d29upysMYPCj+ZPc8+lce8mDjNfH5pmbqydOD938z6nLsuVNKc/i/Ie8nOBVOa9CEog3v+gqCe4aRjHEeO7U2OIAcCvla+Ld+WB9DToJK8gPmTNulYt7dhUiRD0qVY6lRB6Vwtt6s3RGIsmpVjHeplQZzTxHnjrSGQiMUvljvVlLdmwTge1SfZXz938aYFQJx0pfL9quraPkAk08WTse/TNIDO2cdM04IK01sJME5/ClNgfM27SD1OeKYrmaIxnJBpdg/CtNbHjJzj1pTY7eSD+XWgDL2dKaUyOK1fsf9xeMUn2IkfKu7vwKBmWE54p2zAxyDWn9jHJwcdRxij7JjtkUWEZmwnsaPLOM9vWtP7JzyQB/WpPsi554HbvTsFzI8pjwAfwpywsT9a1Ra/3lX2xQbYE4VSfoKLCuZyQZPHX6VajhwcYOaspbfNjp3q0ls3IC/l2ppCEt4Mr049q04IChLEnAHXFX/DPh3V/EmtxaZoemyXVyWBIUcKPVj2Fewad4e8L+CEEkv2bxDr6fxkbrK0b/AGR/y1cf98j1PSvZyvJMRmEl7NWj3/r/AIbzueTmWcUMDH33r2Oa8LfDuW406LW/FV2+iaOwzFuj3XN0B2ij44/2jgDuRXWXvipLXR38P+FrBdF0cjEkUbbprr3nl6v/ALowo9D1rJ1PVb7Vb97u+uXnmfgu55wOgA6ADsBwO1UGKLE8kjrGiDczuQFUDqST0Ffp+VcP4bARTteXd/1/XZM/OsyzuvjpNN2j2HmR5MDknoAK5PxP40s9D8yysvLutQHDZ5jgP+1j7zf7I/E9qwvFPj13WSw0GRooSNsl2Mq8g9E7qvv1PsK84ln54rz844kVO9LCvX+b/L/P7u56mUcOOpariVZfy/5/5ff2Leoalc317LdXdxJPPIctI5yT/wDW9AOBWZLNg7QCznooqKSVmYrHy3c9hT4ognI5Y9Se9fnGKxrk3Z3Z9/Qw8YJJKyHRxbW8xyHf9B9KsDJHJA7Uirk5/SpliJPHArzW29WdSBYsnpVuG3GASD1p8Fvg9uOTmtCKAZGevTIpWAWCDDbQCfwq8keT0U+gz/hSwwFVzggL1x2q8kJCkYYewHNMB0KMXAQc9OOSfpWjFEAo3AZ6qF6/Q1EsKoSJE+bgYXn/APVVqONQrEIeDng/4UxAmNwJY/ezx7VMYt5LOhXgdew7cCpApMZjPyDIOOmOOKUqAgVflzjtk/7XPagCrJEVA5HGD17c/nT1XK4HAJ6LVlo9zbVBJyQc8H65604JhwSV5Iwdxzx6cUxFWaIpbttQ5wQTnv8ApXtV+QPhYg/6jEZ/8kq8cYgpuZlzzjCjaPz6mvY9WZR8LEJ6nWF/9IxSY0cgz9cVC780xnGSKhZ6QxXfPU1Xd/elZ8moHcetADXk5xURkxmmu2SaiJOetAjhviYxN5peT0s//ar155eH/R4frXffEg5vtN9rP/2q1cDd/wCohx60mNE1p0Ga2IME8AAVkWmAAelbNrg4B/XpQgNa3wihvxxitCNn3YydxbJ98ev+eKzLc75QpP1atBCGABQE9iexpiLCkeXhe544P1zQo/eZ9Rgk8YpiEkgqoOOxOfxqZM7eo68kfMaYCKSegxnt249aGLAkk5I746ZpWYbyvXucDijBbGeAepxwPwoAT+EDPtjsKYwJf5iQfrTmJDZHOc4HYfQU3dgEswHA6jnFAiJmKjgHOM/WkO3IDAqe4pxGRxwevA5NNyobBVSQc88gUAMcjnHfkCoedxxg4PPvUz465PsD6U04HzM2WBzg/wCeKAIySPlOM46k/wCFMf689+KkwOD6jjbx+FQkN3xjOKYCY5zn2oOQckY9BS9c5Pzd+eg7UhxuIGMe9IBuMngd84FNIz0OOepNL1PGMDPJpOVXJH4UANY8Y3HimEgnpn6U85C9F+vemnBBHPrimAjcjIBx14700A+uP89KeASORjFG07QVHApAMckE5yPSo8knK554Bp+cZHp6UhwRz3oAQOV42qfrRTM9zxmigDuQSwAGFHU+1TDGBk9OfpVcOSen51MpCgqO/wCOKRROrDAPPPenKWC8ueTke9ViGwFyOTjGaeAVfaRnPHFICwzEMMjJ798VNE+1yTIUB4ChetVB03EEr0+U1YikJfYCzZ6H0pAWl2FCq52dmNPAXklQfQ56/WmKxIBz14wDj86cclvmycjBzg4HagY9Tkhhx2HPFTRyZViBtyPugZqugwTjdtx06VIC2OCFJ9TQBa5ZeHIGOuOTUi7Vi2hWLAdemfaoVAdf9thz7/SpAUBw+5mB6dR/+ugB6F0TO4DPQDniposOCXRMt91ccCol+QhgNp6bumanULsxuJkJ+Yg9vp60APErRuFEYK9eR8o+uKmWTf8AeRVBBOY+g/CkiQxlnKqrZ25B/l6UimMAoVZWfkEcnPrj+fNAydWXAGWyOBux8v4/0qYBiF2uoYnOe/59KrK2YcsZDu691wO+Ov4VKkXVW3DHzfLg5HpjmmImETvGMOS4OflPT+h+lPLRqdiMwAbK5+Xn1/8ArUxZQGCgKiMNr844qNW3EKT5bZ+6O/1poC0GLx+bhskZJHH4U+Ixom5wwUAkhBjBx1IPT61FGEBwwbgcnbyfYEdfSnSEtFHC4BMjCPO7lQTzkeuM114HDPE4iFFfaaRy4vELD0Z1X9lNmlCxisIIeQxBmf8A3n/wUKKnjkqi02+Vnz945qVH5FftKgopRitEflak3rJ6mksmO9TRyZOKzVfip0kFTYu5pq9Txye9ZySVZRvcVLRSZoLJ06+2K+f/AI3eN31XXR4Z0+f/AEOwYiYqeJZ+jfgv3R77jXqfjfxP/wAIr4IvNXRgLgAQ2oPeVuFP4DLfhXyjNO0rs8jlmYkszHknuTXzueYz2UPYxer39P8AgnuZNhfaS9tLZbepA74Xmsy6mLP5SHn+I+ntVm5n8uMt1PQD3qjCnJY9T3r8/wAXW+wj7ShT+0x8SYGKsInFIq1YRM1550gimrCREnjj1p8FszEACtW1smGPl49aYirBZ7uGyfoK0ILBXjyEOe/ua0YLFnXKRsQCBkDqfStKCyWFDuUiQtgqeaYGL9gVCSVxg8//AFvWpY7F3XciEj+9W41srBWYsRyNvQ/TNOS3jxiOMsM/MVXJyaAMhbDcuSuABzgZ/wD1UrWkceSVXPHTNbxiMcRXo24LgHJUjr+tRmyXGECszduvNFgMiSzBQFBwRyCOvsKctiAn3G2Adff2raFqZo96bmAPBCkkfWpPsqgAFiOeGHf8TQBhGyYFlBBBIyMH8uKUaeWJJUADse9bjWqltvllduRjoDUkcKPApyfZSOGPsfT3oQHOS2YXG1dwPr3FMazYc+WBjoDW+8G5mO3jkqCBx7VEbYlwr/McdGGM+/1piMFrUqpOAc89ab9m5Lc59McV0BswGAYAY5IIxkfSohbhQpC7mGQpPAPvj1oAxxaDJzwcenFL9lyCdhAHqe1aYg3MCxYgduMUoh8xygGT0wB1+lMRlvb5GMHGMk0gtTnaFznrWutsSQCGAztxjP4Zq/p2i3eqahFY6baSXVzI2EihXczZ4FXCEptRirtkTmoLmk7JHPfYGJIGABzk13vhX4Z3Opacuu+Irr+xNC3YF1ImZbkjqkKdWb9B3x1rtdM8K+HfAbC58RJDrniFOV0wPm2tG/6bMOXYf3FP1K9Dn6zreo65qRvdSuWmkwEUABUjUdERRwijsAMV9zknCcqtq2K27f1v+XrsfHZvxMoXpYbfv/X/AA/puXbrWbSw0Y6D4TsP7H0gjEiq2Z7v3mkHXP8AdHHru61hiViQCc0AM3AyazNe1i28OwA3Cia7dd8VqGwSP77n+BPfqewNfoCjRwVK692K/r+vwPh3Kri6tn70n/X/AA/4l6+vbHS9PN9qVwIIQdo4y0jf3UXqze354FeT+KfFt3rUhiA+zWKHKWwbOSOjSEfeb26Dtk81R1rXb3VL1ru/uDLJjaoA2rGv91F/hX9T3JrnwLnUr2OztIJbieVtkcUSlmc+gA618RnefOqnCDtH8/X/AC/M+2yXIFQaqVNZ/gvT/P8AIhnuS7E7uO5NUGdpTtQkL3Pc11HjDwRqHhLVYdF1G6ik1eOFZdQsYufsTsNyws+cNIFILAcKTtySDXNoBnHTFfA18VKpsfaU6SgPjTAAAGKsImcHvTIwD1q5DHznGR7VymoscZq5HCGHQ8eoqSGFjw3HcYrRhhUxZOckcjrTERwQLhSRgfX9a0IIcsT0yOpxSwxRnnaT77eKuxRqozJgsBwen50wHR26qMBhjtnPJqzFGm0AKMj5i3b8aVVTlVHsMckmrKQyNxJuIAztHb0NAh8cYHzKCuT8oJHSpkOAOCoI4B5I9+KRNgQfewOBkdeee/FO2OZ+EHHJJ4P0oAsqoKkbfmOD3zn8KYu51MrDGD1HB+nH8qai5Uhm3gjOA36VNCkeE81vMx97cx4HoP60AEcbsRGimRmO7K4H4AdcAevfJolCKuUPzFuQp/l6/wCetSMkWXzLuJ+8AMAfl/KmnC53nyxnJYjk/keBQBFLCvlKowCVL8fpnPT6V6vrMpHwyhyRzq4P/kmteTyligMingfcK8n0J9K9V8RnHw2tR0zq35/6IlDBHFO3Oc1CWNDP+lRM4NIYF8nGKjcgZ5prMMdaiL8nvQIa5x1qJj705ye9QFs0AcP8RTnULDn/AJdB/wCjHrgrony4h/tf0ruviCc39j7Wg/8ARjVwt392P/e/pUsaLVpnAx1rXtz8vGPcise0IwDjNbFuCGGASevuKaA04QAmWJORwM1ei3BR8mBjpk9Ko25OQGUY9CK0UcFCWyWzzkgZP0pgSI5DbArkZ6Y7VOvzruYnOcdiAKrpGxXlgeOcnj6VMoCjlugAyOlAiQqwjI2n5euf5VHIx2bcjPUgHBFS4+RQE2nrgjP40zblgCcAnOcGmBEQREBk464zSFWGAuTkYye5qQlw4PKkDqx6fnULZY5PPGPY0CFbkbc9xnHSmOOnPfv/ADpTuHAJx7HJpSwUfKOe5HWgBgXC9D7cU1hj5ecj1Gaed3c5x29KYzDb1zjsP5+9AERwc9hzgYpuzBBJGBz9KcSA2c89uetNPc7j689c0wGc9T37UjcE/Nk/Sn7do2jGfrTWGGCnj2pAR84zkfiKZknPJPrTm54H04FNJzyfyoAQnnOc0gCnqecflQDx1z3zQxPPHA7UwAg9z35PrSMcAgj3zScH72OOmaQ9D/MnrSAaMAZIJ9jxTCCQc9zUhJxycHP0/KoyeM7cc9aYCHBPOPSilKMxyD+VFAHZqxzyTkCngt2zmo1U4AySe4NOQg/KwPPTtUlEoG5QEHPfnpUqeYWUcfLyOM/nSY2kZAPtipVDZ++Bg5Ge9IBwGHBJOe47CnlVKjOcihCcHgbT6mngAcKoKsMAf1oAWM72Y5OO+OpqwpBjJJyfZsGq5y6cZz0wOpxUi7jgBWOPwx+NIZOH+bBIbI6AdaFODkhgMckU0Mo259fypyyhTjlRngDvQBcjAWHKjrgBlOCacPlVS5I9hjJqujlMYB2fxDbwv/1qlQomCgALcc84P49qAL0MagclHyDjggfSlcKiFlcvkAA7ck/TFQGRvLGQCpPUEgg+uPSrKI6qwRQWQZH8QA+lAD0MyAk+mdp5XHrjt9aermQBT823jKcEk+tNDuUjRVKliTwcAgdyacpLtuyWAzluw/D0oAcpEbfJjHTH94/XtVlXVicAx85yOc+1VQfMbcAUUkcFsg9fapR5roMjp2zkqPWmA8qjOX3BeCNreo7epzTkk3RnMiAEYKlgp+gFQj7hPTcPlLcZFOVzvd2c8YAxjGPrTEWk8mKXBdwCOsaEhf1z+Qp08ha/RWJJjjLZOM5PAzj8ahADR8Sq7DjIUH8OKqIxF9dHG0BxGB6YHP6mvqeEqCqY/nf2U3+n6nz3E1b2eD5V9ppfr+hpK/TFWUkHrWYslWEk44NfpzR8AmaAk5HNTJJ7VnLJ6mp0kpFXNJJeOTVhJsVmK/oeaswKZ7iKDdgyOEz6ZOKVh3PIvjprhn1fTfD0T/Law/aplz/y0k+6D9EA/OvHZHwK6Dxpq5134gaxqoOUmu38v2RTtUfkormbh9iM3oM1+Z5pivbV51On6I/Qcuw3saMKfX9WUp28252Z4X+dTRLjtVeFSfmPJNXE9utfKylzNyZ7iVlYkRfatK0ty2M9PSobWAuRkE1t2dqc4AII4GDRYCS1tQsvTd6VuWtkPMHmRbs/dC96jtII1OzJz6Z/rWzDBGYcMNyk9uAOOueppgJZW0ShwxVdv3iT933OP/11ajgwzARtsChhtAIJz7cjinxxbFARAiDgduatx25dPMkkyrdAq96YFSC3t5JSmU44QY4X1PpVv7OrMUER2kbk5AC/U/1/CiON1nXy0Z2c56nk/TFTKkqqd4bauciLoT9CcmgRAlvslDLuIwMfL6nr+HFSxKu0rEpQ9gSAcVcCj7OCn3emAec9enX8PapDB50pUbcKpaQEgYxyM++aBmctu3mhyeTlcc8f4GmG3/eMoQM4UkDduOPqK1XglmQ5UpkDhBkY75z0z69aaihYiI1yrDGVPAA/ukdaAMuO1Z1IUbc8Ln0/xpCo3hRng9cZ2/XPWtRQyx/Lh3Hy7iO3sT/OopIN0yMQAewPy5x1zQIzfJQud+1cY4Y/d9+MAe3rTQgDl8oGBIXPfPetIRQooLtv3EkgcAfU+/pTEjYJw3HJbYfvfTtTBlB0VU8teMno2Bkev0pphCsHU85zzgj61eMZBODtZf4sYH0qPyQUbawyOgBxj3H4+tMRmpbjceepHJyce9CxbGDKOewPateC1M0gLEhvu4xyfbH5122n+CrHSbaDWPGbPFAw8y20pT/pF0OxOfuR/wC034BulduBy+tjZ8lFXOLG4+jg4c9VnOeFfCF74hgkuFaGw06DBuNRuTthhH17k9gMknoCeK646/pnh3TZNI8EQS2yPlbjV5hi6uux2/8APJD6D5iOpA+WqGs6/daqkVvsitbC3z9msbcbYoR6gd29WPJ9hxWP96v1LJ+HKGBipTV5/wBf1bb10Z+cZrn9XGNxhpH+v6/yHFi1EaNIwCgkngYpY4i+5mKoigszscKoHUkngD3rifEnjZZIXsdBmeO2IKyXqkq847iPuif7fU9sDmvbxWNp4WHNU36LueRhMJUxU+SkvV9F/XY1vEPjGDRRJY6SYpr9TtluGAeK2PoB0eT26L39K8q1LVpZ5pZZZZJJJG3u8jbnkb+8zdz/AC6DAqre6gNoRMKqjCqvAA9AK2PAvw98Q/EPWhBp0UkVksgjmvTGWAY9I0UffkPZR+OK/OM3zyVaV2/Rdv67/wDDH6JlOSU8NHRa9X1f9dF+t28jQtA13xj4gXSdDtTPKRvkdjtjhTu8jdFUevfoM19Mab4N8N/Az4f3fiJmj1Lxf9iM9qs8WTk42yOh/wBTACQyofnmIGcJ16Kys/DHwk8Pjw14fs7a611DunkbbNHayD+KZuk9wP7n+rj9zwPPvF7XuoeCfElzLPJcXUlq9xNNM5Z3O9SzMx5JNfHVa0qrvJn00YKCsjwy8uZ7nVJ7u6nkuLiZmlmnlbc8rsxLOx7kkkn61gXAaTUp8c/N/QVrXbeVJz1I5rCMpOoyN2z/AErJlIvwQ4PPWtGCMAAY5H61BbfMM47VqwJ0ONwH6UIZLBAOQE59T2rTii+6CBxjgcVWjjBIBwozke9aNujBfugDrn0pgSx25CrgZ7ZI6/SrMcIC7cA9sqc5PvSKGU7lGSeDgDj6HrmrK8IRjOBzg4470CEgXDkqeT1Pt/SpwSp3MiKq9DjJJ9f89KRNvAVOAOBwMj61InPziRFO3gnk/lQMdszNhiWOO3Q/59aeSI1+QEADnnkce/54pYcAnJBJzgk/y7k1KFUFWOeeeAM/5/yaBBGN0m7cOuSCD/nNSMm7BO6PKkbfQdSPwx/KmjlhlwuOTuHY9D6nvSqH7Kcn/Yzu7cUADndIqKpJ6HYRz9PaoxIsr/fZwG2rjpwf16ZpGYPlYu5xuyV46Y47f/rPpUaKXlVI0OE+T+8D6kDHH/1qAFuDGybgjEfNnPBP5fnmvTfEUwPw5tE/6ih/9JErzAshRwOgyNxAPA+nfNei6+//ABb+0yRzqbZx/wBeqUAjkXbPFQu+DxSu+KhbntSGKXyO5qJnpSRnrULN2zQIV5DjrUDNxjmnMfU81ETz1oA4vx8c6hZ+1ov/AKMauHvOkf8Avf0rt/HnOpWvtaL/AOhtXEXn/LPjndSY0TWtbNsOMHGTWPadjxWxBnAAP4UkNmtD8qdOOpq7Hv6gYHHIHFZsOVxhzjpnoatK5wGYk/TpVCNJSAw69/u4PNOVfmBJCnrk1UjkbcBhRjtjirAY5J3cEEZxTETb88gDA656/jTWlJUsc8ccnpTWkVU4J5OfXH17UzOUccg0AI2GywGB/F6U1s+UoHHfgZqRVyAdygHnOM0jqCQQjEDnvzQIYd6qcsG7H3/Ko9vzEdh2NSpkMAc+ppGIWUdM9880ARkggAYXPcmmfKDtwCaexG7kYz27mmkruLKp9Ac9aYDGYjp8rY7dqYTjPIJ6GpTgv3Pr2xTHXnGOvPXtSAjJBUjAPvTWO5hz7nFKf973HFNOfL9Affv3oAjY8kcHNRkjgAnHripGBwPQdOKYSCAAKAEJ+Xqc9KTvgAE8c9qQgEHJH4U1s9M8deuaAHBR2H6UYY9D0o3kLhvTgUoY7Oc57UANYgnG38hTeNp6+x61LtOMevaoDzkKBj0FMBCxz1I+tFM6e9FIDtx2PXHB9c1LGHZ8lAF6EYpgJXjC4/nTw5yewFIon3AKNy9ONvXFKF28pyT79KiQtk5bgjjHepI8t8wGOwJPFAEq5IAZQW9R2qcFG+R1bBGc/wD1qjRV3ZTIx1qVSAdxCgj+9SAlHEa5LDsOO1J86tsySXPQ8fTNIAA3ViSeBin4O8swLHrgenpQMDuXGQOOoB4P0qQbguSu3PXnH5U4+XgfKAccKT0oRVXc7MSGOAccigCVSisqkliQOQv8j3qcDc6h2QYHK+lVo3w7hjgnoO5FSrlmCOnO3JU9x659KALUKKSysWJJxz0/A1LHHsjXYAEwMAt0qBiGTbuAQgDGcY/OnqpachyE46jrQItoshG48ryTggf5+lAQby7D5iMg4JwPrQgUH5Rlz0O7g/gP5UPtYkLIV7so4JYdueg9aQwUs3WRgDyd3b8/5VIREw3qCxX7uT8uPf3pIzl2mGA45xn5R7cdqlVg0QwQXz5mCxGT70wGFpTn5Y5WIGMqQU/PFEQdZMvheSoJyMn6+tSM54UowDD5lbDHPufTFP8AMUFgsjAnGSxBBH0A6e9MAiVWk/f5fBCsFYNk/X6d6y7aQGJ3UEBpXYA88buK196K5LfJhcgqd2cc8CufsWzYQnPJBP6mvu+Coe9Wn6L8z47iyXuUo+bNNG561OsnFUVY4FTK/FffHxly6klWEk5rPV8DBNSpJzSHc00lwetOuL37BpWoaiDzaWVxcg+6xNj9SKpI/PXmqXieUp8N/E7g4I0t0/76kjX+tYYmXJRnJdEzfDxU6sIPq1+Z82EEIA3JA5+tZ96x8oL/AHjWnOMMfrWReczIPqa/I8a7QZ+n4fWVxYV6Cr8ERJ/pVaFOBxWvZw5bpxXkpHYXrK3YAHGcda3rKF9uAmR6e9U7SPhVC5zxW7awOcMgB9SB/WqSFcsW1k2VYnaNp568fTrWxDaj5c5zjjIyTz29ar20I3KFkbc3ygL+XPvWhbWyBI3Py9gDwB7/AEoAe0ewtLgqVGzLYwO5/Wnx75yCiAErtDsCQR16DpVowwWxOApfI3ADPPryMZqZRM7KrYVD8iknGT3/AJ/hQBVjCtJ5YR5HK8tgjZj3Pc9PpUrQF4wfLdWB+70GPX2+lT2sbksY4wqbigznn3z2qxCFPyqpeQjI+THruwe2B3A70DKQlCvGgSNsk4D4bJA5OP05pylNhJhhbI+XKjoM9PT3xVhfKETLEyZnOM8jA9ORxTmjjRQu0OyALuUn8SAep+vHpQIrR+YqJCIgpIyW+6Sf97vTvLZWYpyByODkA9zipXeKLCm3YhRuVUYk49/b3pkiYkCOTnB4ZcFs9MAfyoGROrKw3MT7kZx3yPzH6VE6LvwIlYk9c55/z0qaSXzEO87cYUFef16596hLrvG515OBgYz7e5piGsDt+cMxB+9nP4DHT+VM8sPIwQ8KuTg52VI2BGAu3ZjkHIIGenoP1p4RmUts3ksMHJx15/HPb/CmJkDQKcEoxyTxjpx1FXdL0PUtb1JLLT7WWedyAqqPyGAP8+9buh+GLrWle5aWK1sIPnub6c7I4l+vc9sDOTxgnitXU/FNlYabJoXhCKSzsnXZPesNtxd+uT1RD/d6n+I4+UfR5Nw/Vx8lKWkP6/rz6d18/m2eU8FFxjrL8v6/4fzSD+xvA5YQC11fxAo2tIwEltZHuB2lcf8AfI7lug5y91C71LUJr6/uZbi5mbfJLK25nPqTVUnA6UAEmv1PA5fRwdNQpK39f1+tz83xmNq4ubnUY7BNJNJbWVjLfX1wltbRDMksnRfQe5PYDk03UL+y0TTf7Q1SQpETtjjXmSZv7qDufU9AOTXk/iPxRd65fLPdFYoIifItY2ykPvn+Jz3c/QYFY5jmlPBrlWs+3bzf+XX8TXLcsq42V1pDq/0X9WX4PT8T+LpdZQ2USPbaYpyLdvvTEdGl9fZOg75NcLfagWcgNn1NQ3l+XBAOFHevX/hD8DLrxTKviLxYqWmkxR/aRBdN5aeX/wA9rhuqReij5nOABzz+aZrnEqkm73b/AK+4/ScuyunQgoxVkv6+8wfhR8INW+IurwXd3FPBpBYldhCSXe3ltjHhIwPvSngDP4fRl94i0fwjoi+Gvh/5MZjjMEuq2ilUjQ8NFaZ5CnndOfnfnGAcmr4h8S2g05/DnhdHttHwI55mQRzX+3pvA/1cQ/hhHHQtk8DkG3EEn1r5mUnN3ke2kkrIcqrtCgBR7cYqLxAFX4Za+FBDHT5NzHv86Uu4qfX3qv4juVHwy19D94WLj85I6QHzvqjf6Uw9M1hj/j8kPvWtqD77lz7mslP+Pp+M81DHE29PY524PIrftAWAHBGOevH1rnrLBbOD9RzW/aE5HygH1PaqQGxBGgwdrOCP4R+X0q/Gi7SPvenO4D2qnbkj7xXJ4Ix/hWlDtYj5CF4PUnj/AApiFjjcsD5e7HJ6AD8c1MsQIUllGc45/wDr06PhQcbjnqVHFSAMZM7MDIHzN1HvQA+NAoJUuTj05X9PSnorFzgtk/ePXI7e/wCdKoJOSUAxn5uc/wAyTT1+Zd7cgHIUfKcfyoAYiMASQASMPjjj0z/npUkSblLDsCORyeeh9BSc7Qu4gOx+YfMM+nvTjnytqI4/hHQ59/Y//WoGObeYyfkXuTuGGPpx/KmupTcA55UL+6yAPYH+ZpjyAKuCvoD6gegH+eKE3OC+/gDIBweP8+9CECs0cQCu5LZDE85+gppkYq3zEKeePlB+ppUVvM4JIAJ38jn6d6j3FhujRtp4G4/L+P8A9amIPmeMqhPQnnHFd9rrMfAln051Fz/5LR1wO4KudkPCZAYH5fy713OtyD/hA7IZyDqD/wDpPHSBHKP1zUROKczY5xULNzikUKx981C7UrOMVExOM+1AgJxTCc9elNLcc1GX+lAzj/HRB1O3/wCvRP8A0Nq4q7P+r/3j/Kuz8atu1KA46Wif+hNXGXh4j47n+VJgtye0OMdfatm3JBABx25rGtOwGa2rYA4yVA+tJDNGAcg5wcdv8auIvy7huGOpJyc1WjxwcHr14q9ErY6ttHUk4H51QhVG0A55/wBrkdetWlOcY68Y9u/BpEWNuQrKdvGSDu/H0pyr8mMgk8n2/GmIQBtpJ2ljn6/WkIAj2E4Yc5H8zUh+UlUUkAdfeg4PAXHGT6e2aAGD5eFDEencim4ywIyBninEoEAZFbHXPrSrnr8uB3H+FAiPkDGCvOcHGelRMCBubAIHQ9qmlAAJ28AdewFRtl8EYYdAT/OmBEQQ2RnOOBjpSbs/eGeh5NObr6jPAoGTn5VUew60gIySGBJ69O2KZlcE8kfnUhODu4C4446/SmnJfOeMjgdqAItrMFJ7nuablevJ9OKceZSCMgdvSmMFI4Ix39qAG8E5zkdlJphKkYyB2yO1PwOMEj6Cj5Q2R0HegCJSVbOR+VRksx47dBipSCTuYEDr/k0hPy/Kp9/UUAM2bfmP4+1ICoPIzj2pxOU+7kjqfSkOQOnegBcgjOOg9OtRfMCeopxyCAetNYnd8o69cUAM4HBz/OinbT/eIopgdiHXjC9u3SpgQVypJI7etV2bbtIUdKnRWbbyCRzj1qSiRY8fOcEY6dMVPtGQSQPao1GSBngnp6VIEjBGCMDr70ATiPbtYEN25PanqgyHJJxwOOtMXbt+VsYPUDmpEZtwA5+nrSAkHyrgDcrcHjrSkhCFJK5GRk/pTVI3ZIOSePrTvlMzHA2/57UAWE3NnaPmPGAMmn7FMCsAT6jPU1CkjKAioQAM5HarHHl7yGAIALDv/wDXoGKr8bPk44HP86ekjK5VY84OD7/j6UwrmMNwoJ5GMZ/z1qUEFScrxwTk5/LoKAJg3zdSWA5wc1KXySA3zHqGGCR9arrnI3OpJGCvT8anRFA+8rEjqMkAjsaAJ4ACq7GGAOWUjgfWnne+FAbcvBycZ9MjvUUanAdlAGeCecDv71IyuIAT8rMcjBH5+tADdw2GJQcqcMwQ8fh1p8mCBtDDH3iFyefQU1pWEGSSX7vjO76+/vT4vLAIAkOOCW6k/wCFMBETYSXJyeuznP1qcbsrvWQdQG4IA7c/SoQfmHDNnqCAOexHr9KelzE5ZWYeYB17n+hoAWUpHbySBskIyjb8x+6eprBsG/4lluc/wCt+Z0kLyLgBYmUjJwPlPHrXNaa4bSLY/wDTMCvv+Cn7tVen6nxnFi0pv1NFX5qVXqqGwaer4r7s+LLivUytzxVJX71Kr80Bcvxv6VB4gjNx8NPFaA8rpnmfgtxETSRv61et7X+09L1zSxy13o17Go9WWLzVH5x1y41N0JpdmdOEklXg/NfmfNN4mG/GsS7H+lqP9n+tdLfx5UOBwefzrnrxNt4hx1GP1r8pzSm4o/TcHO5YtUJYA9q3bOPBxg/41kWa8jgc10VkmQvOfoM4rxkjuZq2ULYDAMBkcj/Gt+2jIUFgN2cc8kVmWYVQNpJOeo5ret4yYyjABsbcHt3zx1qgJ4Io2ToMgkEqOcD3q5AQsa4fBzuDYwWGe5psEUYjwQBgdzgE++On0qwi5AKxuVcbmO0df/1UgLMAjU7ldpTu3biSMfj1P8qso4DvGAqBAPmGFXntn+Z/rVa3hH2c5XcGOMFsnj1/T9MVatY1w6wEbhjcMZA9cA8t6HHAoGSxqGkzGyujYCmRh8vvjIxznikWSNmUBo8FfmVjhTg5+Y/yFSeWpjZpIwHk7AknjrhfTOOaZKpDNJvAC9ckY+n1P4/lQMHJfO4MSDkSzcBV9j9T0/nUrQqJgkTzSn7imQ7VGevbgfWnwHIQEFUfkHau4jtk98fz9agMkEv76YLKobf5Ak+8R1DAcA8c/lQIZErDzcBVbnaD8p49z+pqH94gYhkXv8hAOT24P/6vWpNyNIxjwFJJwSec84X6en+FRsQoL4ZmJwCuSFPTHTHHuaAK7IRuDSbtvRVUnaD/ADpODMvLEIP4gDk+ppwVnnOSGweS3OanCElUWIuZMEBR8x9AAOv/ANamk27IltLVhCiCfuoAGCevTuT3rq9H8M6fb6aNf8UzPa2G4+TbLzNeMOqoCeR6k4A7n+EyRaZYeDbePUfEEIu9WkUSW2lliPLBGRJMeqj0H3j2wPmrl9U1i/1jVHv9RuDNMwCjACrGo6IijhVHZRx+PNfc5Dwu6lq+LWnb+v8Ahl5vRfH5zxCoXo4d69/6/wCH7d3reIfElzrXlWscMdlptuf9HsYD8kZ6bif43x/EfoABxWBk9qb5mTipEANfotOlGCUYKyPgqk5SfNNguc89KraxrmneG9OW7vgZp5QTb2ittaXH8RP8KA9W/AZNM8ReILHwpYK86R3OpSpvt7JjwoPSSXHIX0Xq3sOa8W1fWb3UtSm1DUbl7i4mOXkfqfQADgAdABwB0rxM2zuOETpUtZ/l/wAE9jKclnjWqlTSn+fp5ef3d1d13xBfazqT3+oTh5CNqqowka9kRf4V/U9Tk1ztxdFzjJ5OAByTVW5vTnk59q+hvg/8IbK10OP4ieK7yBbePaySRFZhbswyscag/vLlh0XogyzEYJH5njsylNuzuz9IwuCjSiklZIg+EXwWznxf45Edna2gWXyrpN6WufumRP8AlpM38EI5J5OMHHpniLxV/acA0zTYJbLR4pPMS3dg0k8g486dhw8noB8qDhe5NLX/ABNNrZhtYYBZaXaE/ZbFH3CMnq7t/wAtJW/ic9egwoArDY5/OvFd27s9DToOZs8596az8cn8KaWP4VC7UCHM4POay/FL4+Hmu4J/48yP/IiVcLc1m+KWP/CvdbH/AE6/+1EoA8Gu+ZHP+0azY/8Aj5fHrWndY3McfxGsyM/6S/1qWUjZs/vDn9a3bM4bgA+x6fjXP2Zy4GOK3rQ45Iz06VSEzbtxkD5Cc84YYFakO5jgErjliBn88VlWzKoy2MZ+uR6VpxSbmC7QMZPJOKoRbjZflAJLjjAyDz6e1WIginJVcrxnOc/59vSqgZCNuclhyDxgf48f41YAUEjdn+LJUj+Q9KQFhc5aMM2DjPy+vqaeEDNwo2rycMOMevpUKsvKIjfOOhJJxnmp0ZFJU7WAAxuPGfQf0oAZEWBDKAxAIDD09AegH+etIxjWLDYLkbSCN2Fz056fzPenlmHGQB3wAAPbrnNRqY/N2OxGeACM49+PWgBV3Fsv82eigZ/KlG9ywP8AFzgj0/nT1AaUCPa+QT16e5H+NRsUJIbaNwwN3GPrjj/9dAyOUDATgMCMliBtz6UqIBtY46dFHQf4nrSK8bSlYwqjBBJB5Pr7fSnkrk7SpUEDBOcnHYnr9OKZIh2bSoSViQSq7Rn8f55rr9XlV/Aljgj/AI/5Pw/cR1xz/KCvC/eGO4AHGa6O+Dr8PtOLH719Ng+uIogf50mBhyMBwKrs3fmkbOfamOe9IoC2Tgn8qYT8tJzk01jzigQMf8mojw1PJx1pnQigZx3jPnUYv+vVP/Qmrjrvqg9zXYeND/xNIx6W0f8ANq4+7GSnrk0mCJrQ4x0rat8L1+6O/Ssa061sW2Q4Cn6c5pIZqW4OeBgjrVtDh8LxnAqrA2QAM5+vNaEcQQNh1wDyCeT+A/GqETK3XjjGMnqalBBxlhjHfBP5VDGAQMDP0PUelTZ3nG1uTwAfu/40xCEfPubGcdOufwpQqlwTgA8565peWBO7jOcHp/hR90sSwOc89jQAjEMeqn6nGD60jZGOAPfNOJbON2QRzg5x6U05BDYB9hQIa3HAAxngkdajPUsAM4xkmlwSMkjjJzjOfwpjZY7cD04oATAKgFhTdx4BP6cmnkbkOOV9TTNpBHyYJ/U0ANkZB0zwOM9RUbYJ4IGOuae6bmy3TocdKjYDac9OeByaAI8gHqCx6Z6UjDDde3GeaUxtnn1BAFNJOfujk8460AAOAf5njmmMcjNPJ5xtOep9hUZUlxk54zgd6YDWwSckcYpMcnAHTOacTgjAprDg56+w6UAGcjcQByPxpp5ft06mnENgdOehpnQZ7+4pANILZORj1FRkhT1xUm0jac8nsKaxwM7uepOKYEZJz97HsKKQtg425xRSA7MOzYOzFW0w+DwTj0qorHoB9asAZAIBwTgY7UiibgMFUgd8Dt9akj2nkkcdwOKhUqPY9G+tTRAiTcWGfQ9TQBOgUkNlQBwaA5LblwFznHc0ihXY5X3oDeW+7gZ6jGfyoAk8zdMNyg444GKlCB0I7+mepqIMZGxGHOepp6KY8cnJzg9aQEseUGMZYdgMk1cBYjiUheCccbTUCSBSQQWUHII6KadHtGN2WPqVxxQMmMimX5f4f4lPJo3bcAqUJ53ZqMNwuRtIOdx7D2p6N8wVDgjrg8kUATRgBdq5LHkHHQfXvUiupbylBBPAwckfjUGSwyRkdNvv+Hemsd3ylh6gA9aANAOE+4c/Ly0gwTj+VOaRmjIxuHUD09h/jVUFeFZQW6KOM0iOwuF3YIHGT3+lMReV3wOdmOpzgY9v609Zgq5bEi45HIGPTPeoAykZkHKnORnilEhLBVLM/wCYI/rQMncFSFXKqTnAGePTNIiEuQJM7W4AJH4ioVZFk/hBwRknH/6+KnBZMF1JyPukY49aBEyJvl8tioDBo9xXPrnn+tcno77tFgB/h3KfwY104Bk5K+aqgZwN30rltMUwm/tTx5F7KoHoCcivteDKtq1Sn3S/A+V4qp3own2Zo5pwaou9OU1+inwdiYNipFbtUANPDCncktJJg5rW8PanFpvirTr6c/uIrlPO942O1/8Ax1mrCVqkGGBVuQQQfpUyipRcX1BScWmuh5z4v8MzaB4i1TQ5VIewuZbY+4RiAfxGD+Nef6tCVEMgHRsH8a+mPiHo41zTdH8YxKGbULX7Jekdru3AjbPu8flP75NeBa5pzhJ4AvzrkqPccivz/OMA3Rcl/TX/AAT73LMcnU5W/wDhmZNguQvGT6V0tkm1s8rjpiuc00qyBgM5Ga6ewjwRlc49TwOK+JSPp2dDYRYVRGwAJySD0/CtyLaqtGwiJzzkHJB9Tng1iWZYqqhh6ZPfFbcCg5KZUHHA7/THWnYEX4t+eSAnAPIzkdM+v0qRDuc+YMAcHPyjOc0xRCGLPlTnAx2Ppx0q2iBAAjbec4AycY/TJpWKJZHk5ClhgjaCf85/HpTvLOVWRVwrZDtHsw2PXPpSKu6TeYwOMFieF9MnuPapFt5dvmGMMgGF3fMPfKnqP1pDQmGnjQHbyc7oAdo/u4PX8aUQTPuKhAQPlJKkD2P1qMvvKQblcEggJtOT24/zipYFViH5ddxAAbv7Z/X/AOvQAjqIlJjics4A3Fvlz6HPXHTsBT2jt0JBWMMcszI2B7jPT8c/TmmxwkO0aRlgDhiGB59T2/OmrIsrtIBjcMh/TsDj/PNADQ6PHhEARAec4H1HoOnPemEl8CLCjb1yOcfp7VZREJ8ssc4BMfXPv7/59avaNpVxqupx2dtbm5unYggnCjg/MSOi4yew4PQZNaUqU6slCCu2Z1KkacXObskZ9vp93e3MdrYxPPOzqAuwsTnjg9ev5n8q66W70zwHbm3szb3/AIn5WS4wHh0/1VR0eUfiqnrk8CnqHiLTvDdpLpHhSYTXTgx3WsqeSOhS39F7GTqei4HLcVuHbgdsV+k5Dw3HD2rYjWX9f13fkt/g85z2Ve9KjpH+v6/rSzc3c93dSXFzNJNNIxeSSRizOx5JJPJPvUIOaZyTUsKb2AzgdzX2cV0R8nLTVjkiaQ4UZrI8ReKrbwtB5MQjn1ZgDHEw3LAD0eQdz/dXv1PHWXxV4ug8KWZtLIRy6vIuVVhuW2BHDuO7d1U/U8YB8WvLya4nkubiZ5ZpGLu7nczE9ST3NfOZ3nawydGg/e6vt/wfy9T3clyaWLtWrr3Oi7/8D8/TebUNRuLy8mvLueSa4lcvJJI25nY9ST3NYt1c468segpLm628dWPQVTUMW3Mcsa/M8ZjXJ8q3P0bD4dRQhQuCznJxX0p4NKp4WlRcDNxG2B6+RjNfN7fcP0r6F8IykeG35/5bp/6JFeZHc6mdGz4JznGabvphYdc1GXGMU7iJi+eB+FRM/YVGXPrTSecg/jQIUnb3+vFZvif5vh/rgByfsmf/ACIlXS2Ko6qjXHhzVbUcmSylAHuF3D/0GkM8Ln5Lg+v9KzYh/pL/AFrUlXeWPqMis5FAvHB9aljRqWgOQcZIrctTyucjJ9cZrFtR2HOe9bNq2ApPbscEVSBm1bAs4P3sccnH5GtODO0KpDKeoXgA/Xqay4QHUAso4yQ1acZypCAnjOB7f0piLqMVwI0+cd+n4mpQMgkOQM87+TVeJ5FOFLL/AHtx457U5FjKlmYlhkBg3b+dAFrdGOp3AHG0EjAPr9e5p42KgLR7yAfvDcMewNRYTAjUsew3MSKfiNnIIYDpjNAD9zMwG4E9SMA/pREEjKlyp/i+Yckev09/yoBBdzlVB+8Cc/r3p5UJsR1UbVztx8zHsff2/OgAaRmty2Nvdm39SO+O1V9xVdrSKxYYJPRRjv6VMMSOAW4+9tI/AdP60NIw+RFJ5yffP9KAIgikKQS6rjaOenfig7vlUAAAHHGMZ7gH+f0pHVdu0hWJOAecgenp/WkkG6Q8kFuuR0/rmmIWBBJNGgKh2IAUKSB7n6+/NdZ4lj+x+DvDtt0MrXlzj23pGP8A0W1YehQLJrEUjyK6xoZWxnjHHOeO/wClbvxIfyPE9joy9dM0u2tpP+urqZ5P/HpsfhSY0cizfNURORSge9NbGTk0hjWbHTpURcmlZqjJzQIcW9abvx1pC351EWODigDkPF0m/WWBP3IY1/r/AFrlrvpH9T/Kt3xHKZNcuueBIE/75AFYN2f9WD6mpY0WLX+da1uMkdu2aybX7vPetaA4GcqOPShDNaBiqkdBjB5/StCJgF6gHGcZ/lxWdbLlcqMKOrVoxNtj2orEjk+uKoRaTcqkkHPr3H0pwR2PLLgDqTx75psbN8hVlH8W5+aVFPlhmP0xzimIUru4VgCeV+nrikOc7d4Ge4GKcQSjFmAUDkgjk1GyZc4AC5wN3fHU0AOC5BIwMew6mgFNhQyNIc5z0yfX6U1Rzt5xzxSlwCF6AH86AEYBQzHGcD3FQZG0FiAOhJ6CpWdCg3KMY4GKYxCjB4PQexoAjYgkgBgOnJxx64pGdsbckDGTk07jaWJOfQimHDljgHH8RoQDcqHxz1xgdc/h3ppJ9e/IXv7Zp2cAqpP5cVEcAYBPGaBDckt14HXimkc9AMrgAc4HvSnOAMc4pCQpy2SQOBTAMclRtAPpUfYjr6gf40pLYJ5APOM9aQdD37cnpQAhyuQevemH1OB9KcQAO31BpHX5ecg+lIBmc5J6+mc0ijnGMdie9LwOgOaaQCO3rQArYPAGPao2A45//XTgQBx+tI3cE5JoAYCAuCAKKXah5br9KKAOwj4XDAZPfrT0YhsbmzimnkqMBfWn5xgEYye1IonR8upGB67e9PEoByQd3Ynmq6nAOTwD/DTx84LHA9TQBZDnPAZeOmOpqVMs4Xacnofeqo3bN28Fc4BqWNduBk46DFICwib2OGOD1x/WpAGA2k9eV+bpTQyhNxlIOTgdaUuThS3Tk44waYEyuGjbB8sE8MDkE1JDL8+4sASM5z/Oqw2uQCoBJz0yB71NhkQYJXHU9qQE6jg/Jy3XPAPvn/CnI6ElCASemQFzTVC7SSSzZ5XH9aGAUNlD/ujBoGSl3zk5wf8AgWKcibsu3QdwMkD1P+FNjRMszYLNjG7PX6VNISNoKA5PJ6c0xCoEHz/IZCfm4xgdhipAAWZ8MFIGMnHtUWTH3I4ySex+gp5kZ8AuqqcHg5P0AoAfw3LFgvsdo/HrSFW4BYDjcAvJb8KapAPzMAFJ6YJp4O5R0KnnkED8xigB6uwJZVLEc4Cjj6VKpPB5UgAgHg9f51CnmebtRyMc5+7j/wDVT/PYAqMEsejODn37UAS7Fb7yl8nO/aSM+hFc0HEXjDUbcIUWZEuFUjHOAD/WuhJz84bbuGNyt1Hpx2rm9Txb+J9LuxsVH32sgXoM8j+de/w3iPY46F9noePntD2uDmu2po0n40jHnFJnnFfrFz80SJt2O9IGqPJ70obvmmmKxMrU8PUAajcadyeU7zwLNBrC3ngi/kRItWKPYySHCw3yZEWT2EgLRE/7SntXnfxA8E3WlXn2traSNSSrq64KMDggjsQcg/Sr0UhR85I9wcGve9Jn034u+Arr7aEbxBaxAalGcBp14VbtR78LJ6OA3R68zGQjG/Ovdl+D7+j29fU7sNUno4fFHp3X+a/L0Ph6axOm6u0W3EUv7yPPTHcfgf51u2ARuNw5GevH4V0/jnwNqGk6lLpV3GUkjfzLaZhgN+PoehrldNjYkxzo6SISrKw+6R2PvX5vnGWywda6Xuy2/wAv66H3+V4+OKpLX3lv/X9am/bI6MHCkHHQnOfpWzbZ8vbnjA5LbR+B9azrVQqbcgA4zjjNaEEWNzZQDPzbRgACvIZ6aLsThsglVQHA2qTj39auxouVCglD1UDBx6+2fSq8bqHDSSoCMlSy4I+vYn9TUqSHeFkUsD94SEZz7g/1qbFJlr92JZM7UA4AK7Cp9AO/1PekMnV4pW3Jj5whVV/I8fXHWozM0aPuAIU5BGRt9uM/l1qZwARh2Rs4xv8AUemM5+vNKxVyWEgRoxDybmKHqd/c4H9M80+QBk2pGzg8b1Gwjvjgccc+wqBwBhZfmaPruBJz2A7A+wpzPuXymd8MnKqAAVzkgj8M/hzSsFxV3bCIkQAY2ndn8mz0PpjmmqyBypKkI2doGdvuSf8ADP0qCYySqyYQqSCVbncOSM9s/wAq3NG0uTV76QtceRaQLvnu5yBHbxjuWx+Q5OT0JIB2w+HnXmqdNXbMq9eFCDnUdkO03RrnWbkw2gjEaqZJ5nbbFGg5LsScAAdz07+hTW/Edla6a/h/ww7iyfi7vSCr3p9BnlYuPunlurYGFFXxL4pgnsP+Ee8PxyW2jI26RnGJb1weHl9FB+6nbqctyOU8w+tfpmS5FTwUeeesv6/Dy+b1sl8DmmbVMW+WOkf6/H+l3drfnnNOU5NVg2alRsnFfUKR8/KNi0ozWH4n8UxeHLX7Pasr6pIuVQjIgU9HYev91fxPGMu8R+Jrfw5p4WPZLqEy5hjbkRj/AJ6OPT0Hc+w58hvLuW5uJLm4leSWRi7u5yWJ6kn1rwM7ztYVOhRfv9X2/wCD+R7OTZO8VL21Ze50Xf8A4H5hc3ck87zzyvLK7Fndzksx6knuazLm628Dlj0FNubrbwOWPQVWRSzFick96/MsXi23yp6n6HQoKKuwRSWLNyT1NTKvHtQFHpUqJ+NeYdRHsJBHtXu3gqUSeG5cHkSQt+cRH9K8WjgJX616t8PrjOnXNuT1t4nA/wB19p/9CpolnaF8D1qMvjvUbMc0zd3pgSFuaTfiowwA/pTC/vTAeze9LG6LMnmfcLYbP908H9CahLce9N3Bsgjg9qBHkGqaZJpet3WnyrhreZ4D+BwP6VgTxmLU2HqAf6V6r8QNJM0trrkK5W7i8qYjtPEAp/76XY34mvNtSiykV0OCjbH/AB6H86llIkt2IAIx+XSt2zVmwSxAHQ1hWowVbBPfmt6zHHOBz0HX/wDVTQjVt4lU4K7Tj1yPzrRjQYUYy2cDHIY+uaoWoCEYcIBxjGc1djcBG/eIq/7TYGPSmBZjaQjJyp6ZxjmritghRt5XaMAfiaqIo8wBcrgY3MuB9PpUsarnc7qQDzgc8egoAnXiMAhlzkhU4yP5/wCNOX92gCFtw+8ijBx7ntUBDvKqhcludwHOPrU67kxsZkOcgnGAB+mf0oAf8vVV4Tg8j5c+vHX2qQkIFRI/Kxzjbub6k1H5wDHcSxBJzIc/j/KmIxI8wKG55ZhnJP8AXigCU5Q7yhYKfm5xnPb1qNmVov3oUdQT/F9Pp+tMaQDByucfexz+fWmq25yR8oAwCB0+tAAWHlbmddmPXj8KmGF3Kw7Y6bSR71FuyxGc84wo6D6GrenWE2o38NnbELJK3LAfcXqzH6AE/hTEdx8NdAt73UlutQHl2G5ri5c9EtYFMkrfiFYD3IritY1O41zxBf63eDFxfXEl1Iv90uxbH4AgfhXpfia6h8KfCldMtl8q88QKIkU/ej0+J/mJ95ZVC+6xP615IzlnJ7mpKBj2BqJjSk88VGTigBr/AFxUZpzHnjFMJzQA0nmkXG9dx+XOT9OppW6dKz9VuTbaLdzg4YRlF+rfKP5mgRwV9OZ7ppicmR2k/M1n3JzOg9BmrMh/fbR0UYqnKd123oMCoZSL1rxg5rXg6qOnuKx7bgg1r2w3YBA46c1SA1YSEwSD6gAVegyQvXPYDj9aoRE4DFiT6e1XY2ARuvpg4xTEW12qh4yx5JY5/Cn9YwXLDHRT3qESjYNh29OoBz/hSqSFyHJOeQecmgRLtcjCxnaRxx19frS4x8pUk9MdcCkA2HAICg59cmg8AjtjBB5H0pgKFB3A4yeOnamMpJIwSpPUDrS5yCx4JHJ6U9cIpZdoJ7jk4/oKAIWYoudpA6HJPA9Kruzu6heDjv6etTTL8xJ47YGOBUbDIA4xjHPegCNmwQud3HWgsdp+ftxQEUgZGfbuak24wV2jj6mgRGTtG1TgkcnpxUP3VAU59TT3kwxC8djjkmmEnYcZByST6UANIGDuJ9jnrSZGRgDg5GRQ3Awc9M+tADDqMfzpgMIbPf3FB4IYkep7098qex54qPZkevHHoKQDeWXBHH0pfqf6UjfUkew60cjn2+tACEYP9e5ph4JGcepPPNOLcZxz60w8knGAPSgBG6ZOQOtNxyTgkd/elJ5xyKQ4L4wcGmA3nsoPv0oo3H/9VFIDsx86huCc5zinbQMHPHfH8qT584AC49O9RnJLDHTnikMlzgkYHXOcdKsIU8s/NjAzg1TiRWXHXnPBqccYQnIPJHagZZXIXg/L7D+lKS2Mr6jk9xSRggbduQRkN0p4YOSpVmx09qADzSFPyjHp60/LmJVO7k8sP0FNIDIWIBI68804Id6sxHHtQBMAwYLuXn2wc1YBYOQy7j3APWq8QA5KHH8OOv8A9epFkUMQ7FT0PsKQFhHCYB5ODwf6mnhh8qeUckcDGAfeoFZgnI2r3AXt9KcZNsecAE9flzn3pgXUkRV+UsfYjqaMBIxJnLdBuGMe9Qoy4LOSCw55x9Pek3MdyYAKnop6+/oDSGSuWDjduAB+8Dk59qWN0VuSePlPbH+NRr91QwUBeCQeAPY+tPVwGDIwX0HXJ9Dn+lMRMRlclQFH90E/nQCoAIO49yTkE+/pTUkV+WBPHfjnNSZQKAoIGSScYGfxoAeruBtLsdq88ZP609iqJt5DEZbdgjPtUKyzAAnGNvUcED2pTnzAN59sjg/nQAjM7KAY22YwecF/x7VmeIreW58MTskm94MTx5JJUrzgZHpn8q0XY+Xu6hTgEjLfn1xUcrOUEexTtG1hjr655/StaNR05xnHdEVIKcXF9SlBdJeWkN5HjbMgce2eo/PNPzWLoZezkvtDlzvs5spnvG3I/wA+9bFfsuDxKxFCFWPVH5XisO8PWlSfRjwaUGos0u7ium5zcpLml3YqMHijJ71VxWJd9a/h3xBqnhrxHaa3o10ba+tW3RyAZByMFWU8MrDIKngg1h5pQ+DUyUZJxkrpji5RalF2aPqa0tPBPx08IyfZbeOx1m3Tfc6aDl4D3khJ5eE/mvRuxr50+I/wl8ReFbprtLbzAPkE6DKTL2Vv7rDsT9D2xT0rWb/R9Wt9S029ns7y3cSQ3EDlHjb1BHT/ADmvoDwv8efD3iCzXSfiVYLbzMNjaraweZDKPWaAcqfVkyP9kV4OMwU403Sa9pSfT7UfTv8An66s9XDYhOoqtN8lRf8AgL9e35fgj5Ns5TtYlnVs4KFMEMOobuD9a24GwFwRzzskBAwO9fT3iv8AZ08KeN9M/t/wFqtvG7r8l1YSC4t39mwcj6HBHtXi2u/B74jeEEkl1Xw/PcWyAkX2nobiL2LKBuX8Rj3r4LFYH2b/AHT5o/j81/w6Ps8NmKmlGsuWX4P0ez/PyOUg7ShDIAo75wfUn0q2zFQI5JNz5yUc4AOOv+elVUeKTAidHKjJAIyD3BB79qsRpKv74hMDlQxIx6kDpn615zR6SZIrPI/yKwZWzkqAR6cDPHuf0pSybd0j5AHAK85z3/nn/GnxopkVVRpAp+6eBz9f51C0S20SCVEBILKd33lz1IH5Z70homabcygR7VX5QVU459AeCT35pQJPMOw5C5yvAUcZyQOp/T3qvGyu4kUFSBgZBwPYnp+HFbelaY1+ZD50NvaQx+ZcXTnEcKDksx/Ee5JAwSQDpQw8681Tpq7ZnWrwowdSbskP0jTJNSZmmuI7WxgTzLq8k4SJOOScZJ6ADkk4AGSBWb4l8UpqESaPo0T2miW7BkibiS4ccebLj+Lk4XooPcksYvEXiSK+gTSdJSS30i3bdGjjD3D/APPWT/a5OF6KD3JJPMM+Sea/TMpymngaae8nu/6/BfPfb4XMMwni59l0X9de7+Wxb8zI96aG5xUAf3qRTkZr3Oa55PJYnVqq6zrdvoOl/aZQslxICLeBv4z/AHm/2B+p4HfEd/qVrpGmPf3gLIDtjiBwZnxkKD29Sew98V5Xqmq3eqalLe3ku6Rz2GFUDoqjsAOAK8jNs3WDhyQ+N/gu/wDl/V/SyzK3i580/gX4+X+f9WS/1C5v72W7vJmlmkbc7t1J/wA9u1ZVzcbenJPQUs84Vcn8B61TUM7735Jr81xeLbb1u2ffUKEYpWWiBVLPubknvVlEAxTVXvipkBJHFeYdTHKlWYoc88YoiiBwOavRRcZ600IIoOBxkdq63wTdGHxDFbZwJleD/vpcj/x4CsCJMnBA9etSwzPY6pBdRN8ykOD/ALSnIpiPWy+QDjrTM45/OgPHKBNEcxSKJE91YZH6GmE84pgKW9qiLc0pNMJoAXd+NKD3PcVFnmgscYoAuW9vHq1tceH5yqi82tbO5wEuVzs57BwSh/3l9K8u1rRXsbmWKeJljfKMpGCp7g+4P8q9COCpDcg++K3L/S4fHGizXSEf2vbR7r2LHM6Dj7So79hIOxw3RjgEeAwB43MDn51OCR39D9K2rRmRc5bp1U4INXNY8NXdhdMDEwmTgD++PT6+lULc/Iu0DOeSc9vX0oGbMLO2DsT+9kjAH0rQhklXaFBDf7XzED2z396yoS/y5wADnk4/WtGIYXcR1J5AwPrmmIvo/wByM7uF6MM4/DvUkRjEg3HIA7ttz+XSqIb94RuCluTnnJqZZAVIBAXgnPRj+NIZeUqQAqRNvJIUDr+vT270/eVU+UwIxkswGfpj+gqFZHLhRt8tRkgDA6ZznvTt0jruO/eSMEkAgemKBDzlo/NkO1RgA7cjr2x/KkZhsPCgZ4AOKTeQGyAoBxjGdp98U12aUEKQFB4Vcc++B+pNMBzjd8p3beDjGOcfzprFuQM4xtPJAH5UHbuViDx7EH9SeafGqsQzleCQcZ4/H+VAEf3QCdyjkFiQa9g+HnhW2sdHvNb8SSvY2Vtbi51K4x89rbZ+WFfWaVtqqvXO0dmqr4A+Gd/camNQ1SKGGSKM3Oy7OyKxiXk3NyTwgUchTz0J+bC1kfEzx7aa6IfDHhppk8NWMvnCSVdkmpXGMG6lHbgkRofuKefmY1Nx2Ob8XeJ7rxZ4rutbuoUtxJtjgtIzlLWBBtihX2VQBnucnqawc45HWmbuaQucdaBji2evFRMaUnGc1GzZoADimE0pPHNNPegAziue8V3KpaW9mDyzGd/oOF/XNdCOW25Az3rz7XL77bqc06H5HOyP/cXgfn1/GkxGXnksfqapxne7OepOanuG225HduBUcS9MVPUpbF23HNasBOAQcH2rMgyenFatuMEHg/jVIRowkjAPIHJ74NXIwJVIAAPB4H6e1VIcDAJDdwDV2MsgDZA44z/SmBYCKMAbfU47VMrbuDlgffH+fSoQ+ZAQSecYJ61L91cAdeOOcGmIUH5ApGOM4HTH+NDMVc7s47Z9fTinOygAn5uQMAccUu0lxv7ngEYxQAxB1689wcY980pAByCAD19aRgzPwO3JPWlAJyQw46c9/b1oAjUZBbHTC8ikKpngFhnvj+RpxwCTklRySDjNRlz5ZJzz2pAI20HGdpPAYnpTWjVQMEjihVwQ7Dnpz0pGG/OQPb2FMRDgDLDHHQCo2Py4HB7irJQbcdOn4H2qswAJxnGc4PFADcgYwM4GaFzk9uoFKuCemMdz60uN6Eg8DkntTAYWyw25xjjI5pu5UHHOOM0EfTP86QdB8q5HvQAvU89fQ0EdAB29OtG7pt4/wphyO2B70gEbGODnPJNMPcZxjpTs8Z7jofSkOAcYP+FADGB4447UwnPp+FSfp+FRtnpzjPGBQBGQSeCcUU4jJz1oosFzsy3YKMdxnk05V3OCHyT2x/OowzE+npmnh/3gPIxx9aBokXaHOMfhT04lLnGMdKaCOST8xPWnMWA2jjPBIpASqwKjJKA9e5FWFYICuWJ4BP8Ae+lVFJY4PJ9RwTUqksDj7gOSuMkmgZLyGJCbQDjBqVTs+cKQOzDAOfc0yNQuBtYntkcf/Xpy7S3KgKFIBxSAGyyFsjevTk4+lSRqxjBYAADOSff1pinkqMcjIK85P1qZWyu1VJJ4ILcgd6YxyqTF94kk8D0qSPAjyVO3+Irz+VRYKxHadxB3Bm7+lOQjdwdvbnkE+oHakIeBglGlDKRnJHNEbLGS+/aV65Xv7+1G5lkJJAJ5wpxn60oG9zksDjqo4U+w7igZIwCrlXII+6pXAH+AqRLlByQUcjAO3GB3qrmNVyHbAP8ADyAadHGruG+RSeT2H5560xF0MzSrujTgcfLzj+tODEliQpJG7Azj05qGIhAuGDMeqjkD647VIVZsl2Tk87SQT7AelACnBIKsSvYLn5f0p2WKF+RzwBkZJ/hOKaW3HIwFUZBDDGfrTlZv9Y8QLg4yDtH+fpQAuR5aOH25PU/KPpUMsj+aXiKhkHDAdAae+dhZ3Kj+Lb0T09zUTmQRM5BEZ4Jz+WQOmaYHM6mz6dr1rrMjAxsfs9xgk/KejHPp/QVuHg7eD9KzNTh+1201rMfkkTBJOfp+R5pnh+8e40prW4P+lWZ8qTnqv8Lf0/AV95wnmClF4Wb1Wq/U+O4lwVmsTH0f6GoTRnmkY46Ume9fZtnytiTNLn3pmeKM+9FxWHFqQn1qMsM0m6jmHykm6k81geDURb/IpjNk9alyKUDa0XxJrXh3UhqGg6ve6ZdDnzrOZomP1wefxzXrOhftUfE7So1h1KXSddiGB/xMLQLJj/rpEVP4kGvCd/vTWeuPEYTD4j+LBP5a/edVGvWpaU5NL8PuPom//aD+HfiQl/GvwO0m/lP3p7S7COffLIG/8erntT8a/s1T2TzzfD/xpo6L8xFjq6sAfQB2OSewxXijSKsbO7hEUZZmOAB3Jrhtf1iS7u/KQssSfdQ8Ef7R/wBo/oPcmvAzDLcFQhzWd+mr/wAz2svxWJqz5VZLrojudU+KHh0ay0fhzwvqFppylkzfamLiZ17ZAjVBj0Gee9aWi67p+uiaWxilJi2hxNEVCk9MYJB+g+teN2ttLf38dnAyIznl3OFQd2PsK9c8H2yTTW3h3QoC0gyWcsPmP8UjHt/TGOgr5KrTjOSpUo3k9j6ZT9nF1KkrRR09jpkuoXnkxssMaIWlkbCxxRjlnJ7DHOTWb4g8TpdWy6JpAMOkQPvyRh7px/y0f25O1e2ST8xOF8T+ILb7KfD2hzb7FCDdXY630g7/APXJT90dz8x/hA5LdX2uUZbHBU7y1k9/8l5fnv2t8pj8bLFz7RWy/V+f5feWjLnoaTfVYNjinbvevb9oed7OxZVjUzzwW1pJdXUvlQRLukfrgegHck8AdzVRTnHT6k4rivE/iA6hMtnbPiygOVx/y0boXP8AIe3PeuXGZjHB0nN6vojbDYGWKqKC26sp6/rc+taiZ5R5cSDZDBnIjX09yepPc/QVgzSgAnPApZJgRgHpVF2Msn+yOlfm+NxsqknOTvJn3WFw0acVCKskGWlk3N07D0qwicUxFx0qwi5HSvJ1e52MFTircMBPXpRDDkg4rQihxj5eKdhXEii47VehiB/PgUkUXP6ZFXEiAAJA/maqwriJGBn/APVSXsTGw87aAYiJPcjof0OauxKc4Bwccg1MUjK+UcsHG1hntjmgR0fhTUBeeHI4ScyWp8o/7h5Q/wDoQ/Cthz3rzrwtfHR/EBtrl9sTn7PKT2Gflf8AA4P0Jr0Fid20jBB5HvSGLnmmM3vQTgetM3UDFzzTSaCeaQnigQhOeOlTWV7d6bqMOoWNzJb3UD74po+GQ9M+/GQQeCCQeDVegkdKAO/hstI+IdoIYLeG01sD59PTgT9y9tnr7xfeX+HcvTzrxB4BurKdpYkw/wDz0A4f2Ydj79frUolKEEEggggg4II5BB7EetdzpfxGa4iFn4yspNWiwF/tCFgt4o7b8/LNj1bDf7RpiseMPBLaT+VcQtE54ywzuHsehFWI8jhiPcbsEV7ufCvhvxXEy+GtRsdVL8tZPiO4H1gfDE+67vrXKap8K5bOZogLrTZP+ecicfk2D+tFwPOlD/MSQcj5jnINWVDh9wySOMg5GMdM9q6GT4ea9G58t7SbjghjG2PT5hj9aik8GeI0bA0aeQcZaJomz69HpgZCuzLk7cddydc9hn0pyO5OWEgCnbuUnPvWy3hHxPK/y6Bd4J/jZAQPxar1v4D8VXBUNp8MOTj9/cxLgfQMTSuBzyrJKdqw4wclCD0+opWJRmDbOG/g4wfU49K77SvhPqk92iXGqW4ZsAW9hA9y55yOPlGfzru4vg5oXhuyTUfFb2ekxDkT+KLpYi3+5aIN7/Ta1FxpXPHNG8Oav4jkJ0y18xAcNOxCQxj1LngfQZPtXrvhn4daT4X0NPFXiLU4LCzjfjWbqM7S4/gsoPvTS/7Xb/Y61FqnxW8H+HYfsvhPR38RXkY2x3+rxfZ7GH3itFOX9vMKj/ZrynxJ4s17xZrTat4j1W51K7K7FkmI2xJ2SNBhY0H91QBSu2GiOu8ffFB/EGmnwx4btJdI8MrIJGgdw1zqEg6S3Tj7xzyIx8i+55rzKRgSevWnMxY5zUbdKAGjhhQTg0H14pjHFAxrMSeaYTzSsaYSM8UAGTnrQTijIx0pDgkkkAAHJPQD1oEZut3v2XSnVXxLPmNcdh/E35cfjXAyN5kpI4A4H0rV13UPtl4zrnZjZGPRB3/HrWLI/lxF/wAqTGivO2+42jlVqWMcc1BGpJye9WohzzmpRTLduOa1bcccYP8ASs6AEHAHJrUtgAQTgjPOapCL8YXgsRuzn8P6VcUKr7dpPHT29apR8OME+2KtIQRjBIwaYi1EoLAuW5OTgYCgfjU4J/uhfTGBj61BGjE52hscYH9KsAkspUdjz6jvmgQ4HDhlIBA45z+IprH533Zz0+bGRT8kjahywXqRwD9ajIwTtUqvfFABjGScnsTjjHvURBXoSd38WMfhUgY7SSOp4B601hh9wHb3z9aAGDBcgDr1I5/Klbb1ViMDjPrSrgtg84544qMjL5yvPJOOlMBS6jvnjjPNM3fxHAB9OKVifvk5PfH+eKiduOM4xySaBA7lpCwPP1PFQtyxJ7epzTucZ+6cH2xQOvAHA6nj8KAGgYIGc56UrECPG4gjjp27U7JB3Dr1zUeNrYOM9cd6AI1BOWYY9M0mOM4IGeMCnscseRxz9KjJ4IxkHqT1pgAGVztA78U1s88/1zTlf5cAYz05oOQCB1Pp2oAj4zjHXjBPSgY5UYOO9Kccbs47470meo5xnnjk0gEYnOf8ioiScnA9+c1IQOpA55FMbvgUAMJOeuPaiglFPJxnmigDrUyW5GD6Cn8cHOCPxqIFT0HXrT9pwSDx+tAyVW4XOSaeNoOB+e2oQx3eoqRXI4yMH1pDLEStuOVOT3PXH0qdXVJN+7JA4wOv+NVckYwWPH0z7VIh+Xeeo7Z/pQBYkfK535PbtSZ2AlcqR6jrUTSANuxu4xzQPmODlSOOB0oAlVtoBHB65X/PFWx024x3XK5qnGyqBsHzHv3/ABqZXYncc7j0CngUAWSpwDkMRyTnH4U13CFlDAnHIIxj6U0NFv27zgnLHPGfaiNtsJYPtyeMkdPSgCRHB+cYfHvj+fpUqyAqQeS38TAn+VQxrx87gD+LBHHpz0qVXOwIFyTk7cZ4+tAEhaMryFJHQFsZ+nrSAQnO1QRnqxGM1GFO4BkLknJBGc0mxJE3fMCTxyDz7k9qALCNlSduec9h+nSrEZKfvH2jnk98fSqkMc0cgBB65wfl49qux4VzgtnIOW4P40AOCgwhA4DEdCOn6daY8r7lgUngEbzznpg47d6QEByFUAKCQpPP596aUDfIgDt1Yg7MfnyaAFP+uUBlAXKg7skn6VHIGMYALkjliccen/6qcuzYQ2wjPA4GT/WkaX5GXy4xtPBTnJ9CD/8AroAyrgMHdti9l3dVzXOX1y2lazDqtupYL+6uEHAkT/H/AOtXS3pTAG0pzkA9D+Fc/forKUKq27I5OBit8NiZ4arGrB6oyr0I1qbpzWjOjWSOWFJoXEkUih0cfxA9DRnvXKeHNRa1vDoty+YnJa2c9ieq/j29/rXUFutfrWCxkMXRVWHU/NsXhJYWq6cv6RJux0pu73qPdkUFuOtdTkc6iPLUwtTS2KYW4qeYpRHlqYXz3phaoy/PNS5GigSFqbu5xUe6szWdTSytGXeQxHzFTyAegHuf0GT6VhWrRpxcpbI2pUXUkox3KOv6yI0MELAjPH+2w7/7oPT1PsK4uaf7zMxPcknrTru7a4mLuRk8ADoB2A9qy5pGllEUYLc4wBkk+lfBZnmbqyb+4+1wGBjRgo/eauipqGpaxDp+mQPNc3DhI0Tqf89a9kn8jwnoEvhfT5hLfTcareKfvHvAp/ug/e9cbegbOV4a05Ph94eE5Uf8JPfxZL9TYQt6ekjdj25P92qG/PHavdyjLPqsPaVv4kt/JdvXv93e/hZhjfrc+Wn/AA1t5vv6dvv7E5fJ60b+ah3mjdxXt855/ITbqUN71Bvz1oczlCtqkbTHhBI4RcnuzHgAdTSlUsrhyXdjI8T6v5EB06BsOw/fEdh2X8e/t9a4aefcSAa9Hi+Fl3fSGa/8deE7dnO5h9v3tk+vy4q0vwX008yfEzwyPpPn+lfJY+ljMZNzULL1S/Nn0uDqYXCwUea78k3+h5HI5Y7R+NPjQ8V7AvwT8Or1+KWgE4/hYn/2WrEXwW8MYG74oaQPorH/ANlryv7Bx0nflX/gUf8AM65Zxho9X/4DL/I8eVTuwAauQwk4JH1r2CH4MeEAw8z4p6b/AMBgc/8AtOtCP4O+BlOW+K1jj/ZtZT/7Rqv9Xsd/J+K/zMnneG7v7n/keQxRYHQ5q9DCxYDbgnt1r1kfC34dR/f+KiZH92wmb/2jTl+Hvw1iGH+JspP+xpkx/wDaVNZBjP5Rf21hu7+48vEahQTndjpVuOL5sfKAOcHrXo3/AAhnw0iIA+IV4y55I02QZ/8AIdUNf0nwBpnhu4m0DxDqetanxsh+zm3jjXu7F1y/oFXHXJPYjyDFxV2v6+4qOcUJOyv9xx4UbipyPf1qdUVHVTy2DyRkex4qrbXdrPIirJsZuAjDBJ9M9KtFwsg459FWvJqU5U3yyVmelCamrxMHW4vKuor3H7tv3UvXj+6T/L8q7bQdR+36SqyNuuIAEkyeWXor/wBD7j3rBmhS7tpIZ9wjdcMBkcVkaNfXGl6p9kchriAkKCcLMh/hPsRjHofpWTLR6OzfmKjPTpTYJ4rm1S5t2LRyDIz1HYg+4PBoY4oGLuHc0hbH1phPGKZuxQIk3e/5Uxm4603PFNJoGKTk80bjg4pmc96AeOCaBCk7iCwDBTkZ7e4rqNK+I/jjRbdbfT/FOpC2HAtrlxdQ49PLlDDFcoTzRk0AejQfGHWto/tDw14R1Bu7vpzWzH8YJEH6VKPi7asc3Hw50Nj/ANMtQvIx+rNXmZbmk3UAepr8X9Pi5i+GeiN/121O8cfoy0x/jTqS7m0/wV4Nsm6Bms5boj6ebKR+leYFuOTTc/lQM7+++MnxJvrZ7X/hLbzT7dhtNvpSR2KY9P3KqcfU1w808s9091NNJNO/LSysXdvqx5NVyefrRmkBI0hOM/rTM03PNNZutMB5PFNJ57UwtTS9ADmPPSoWNOzzUbGgQ12560wvSt61G3B60APDfNg1k+IdRW3s2tY25I/en27L+PU+1W7q5NtCWBAbGQT0Huf881xF7dNd3BOWKAkjPUnuTQBVd2lkLt1JqncPvl2L91f1qxcyeVHgffb+VVI1Oc96h9il3JI1wKsxjB71EoFWYV+bkce1CAuwL0JHtWjGDnGRn86pQLzwBmtCMHHAI9yapCLMYyM468VbjYeXjI989/pVOPk5APPSrsS7QGxwOeaYE65DZAbGB3xj1qdM7P7gxk46e1VwoMYYZ7ZGPX3qQD7oO1QOT3J/xpkk2UJPy7gfU4pjMCSeMdN3f6UEhYVYOc9Dx09h7U0ufLyWznPboKBi5U8/Kep4AFCneWJIz3Of5U1dvUg46AAdfc05uwH6j8OKAE2qoIDAcHPOSfYCkIB+VQFXGaNyoNzcdBioW3FhnrnNAClg2eT+VRkAdBxnt2pz/Kck8dMZzTCx5I69zwc0CGkHIBOM9vShf9lcqtI271x680j4C7V7dSOaAFZwMAE/UUwAk5IGDk5PSgnAK7Sc8U3Bz1znjLGgBrZzu5HPpUbAl8Y+b3qTox3HtxzUbAgj5s9+aADhTntjH0pwI7N7Yxmo8nnkcHrilyBkqOfWmArZzkEnHQ4/SmYwwJ4/H9aVvl6EjPamZw2MDrz60ABxzg/Q+tNOdpyMj6U7tu4HHSm7gOBuz60gGbGPLAA+9FKTkk4IooA6kHBGQeKeuCOv5/0qJR759wetPQc8jGKQx+QBjpjvUo+dh0xj6Z/+vUYzgA/WnjBxnkeoNAx+VBC5K+56mn53YPOSecUkb7UIGcnk89Pxp6MMhc7j0wP6CgCQKAnc84OAMk07lGUbdrY71HgBtzZGP7uR+dTLtZhhWVRzyc5+lIYm6QoOF+uP1NOBOQzLuI7npn8KQH94x6Z5JJ60obny9wAPfpmmIlEqMu4hUBOOBzUjP+7O3IYjoehHvVdEZlIwFHXdnPFP7Abj9TzSAsB9udrDIx8pIyB709djLllBOeHyRg1CvCbcDvgYB4/z3qVAY8sMk9CDg/8A6qYFhWO0kr8wGCBkjP1FJ5i8hgNp4Axnt/nrUfyrHtVsj73GeBTi5ZxhA4J4DZ5/KgZOwZlJRWAB4fOfpkdqejMBuUrtI6c/L9f/AK1RBo1ckMPNGSzEfy/xpU/eJmNixI6E8CkImEiqPnCknA9KZhtrDcCM7Tsw2B7kdKiSXax3swBP3OR+NSL2wDsA644P+TTAcu4MWdW2AcEjGT/h71GwaSTO8qv8RBwAf51L5RQO/wB4Y5CnaRjrgf4VEXAk8wggbRg9SPxPegZWughjwzMxJ4J56Vg3cY3HfgkHBBHGfw7VvyAyykAkYHVjggfWs+4QAY+X35ySO2P60gOR1K3DJgkh1+6fQ1u6FrJ1GD7NdMRexjkn/lqB3/3h39evrWfeR8sPL4GeOhrEmWW3nS5idlkB3ArwRjoRXtZLm0sDVs/he55WaZdHF09PiWx6AelNJ96qaPq0WsWgGVW7UfMg4Enuvv6j8uOlluvNfpkKsasFODumfCSpypycJqzQhbmmlqQnFRs1Q5FJCs/NRlsU0tzmmMwAJYgADJJ7Vk5mqiMubpbaAucFjwqk4BPv7DqfYVwGrak15dM28lASQT/Ee7H6/oMCtHxBqhlfykYgMOnQqnb8W6n2wK5eaQAFifwr5POMw5v3cXoj6jKsDyL2klqyGeUjKr1P6V6B4C8PwaZpo8aazAsgDFNMtJBxPKP+WhH9xev/AOsVzXg/w8Nf1tpb+Qw6Zajzryf+6n90f7TdAK7rU9TOo3okWIW9vEoitrZfuwxDoo9+5Pc1jkeB5n9erLb4F5/zei6efoGb4pv/AGOk/wDE/L+X1fXsvVDbi6nu72W6upmlnlYvJI3Vie/+fpTA1QA04NX0ymeNyJaIn30m+o93NNLU+cXKTh6QOc5qHdk0u6lzByljzWI6n86YZG7E1FupN3FNzBQJPNI7mjz37OR+NQ5ppNT7RotQRP8AaJP+ejfnR9plx/rG/Oqxam7ql1pdyvZosm5lPHmN+dN+0Sf32/Oqxbmm7qh15dylTRZa4cjG4/nUlrcCC6WWTJT7rj1U9f8AH8Ko7sCkMnbNJV2ncbpJqxW1dGs9RkjRsYYOjD65BrS0y8a7sy2SC3LKvQHP61U1GP7VpCzAZkt/lPuvb/PtWPYXLW96U42Seo718tndC0+dbfp/wD28sqXhyvf+vzOzD75PmKsgOeSRn3xWJrlk11i8tCRcQ52AYG8dSP6jP9auRTgwdSf4V+X8zTxkknaDkYyRjmvnz1kHhvXd0JkUNIGx9ogUZY448xB/eHcfxD3ArrBJHLEksMiyRuNyupyGHqK871G1ns7v+1LJSD1lVQRn/aH9fzrY0bWlkXzLfLbzultgcbj3dOwb1HRvrUjOpY457UnX/Go4po7mFZ4XDxt0YfqPY+3ank4pgBOKaetITzmmk5NAhcmgnFICKM89aAE5B9aM8daTPPWmk0DFJPPNJmkzx25pCaBC7uaM0zPJ5oz3oAdu9xRnv2qMGjdxQMeW7etMPHekLccCmk55oACeaaT60pyaYaAFz0FMc880H600k5oAQtSKhdiFxkAsSxwqgdWJ7Af/AFutKVBVz5iRpGMyyyHCRD/a9/RRya53WNaW5hNhYB47QHLu/Dzn1b0HovagRT1rUlupjBbMTADy5GDIfX2HoKx3KQwGaTp0Uf3j6fT1qwyKkBuJyViBwAOrn0H9T2rGnnkuptzcKOFUdAPQVLY0rjGZppTI5JJNSIMUijFSqKSRQ5RzVyFenHFV4lyRxV+JOnvTJLECgEEmr6jIAJxVSJT39eTV+Pg+nYgVQFiFNo4/nVnIJw5LdCcnGBUUfIxlQOrE9OKmQdx+aimIlVgT8y/IOgHFIdxBYj/6woMo+6DgH1Hf1oWIuwJOE6Dtk0AKTyQdpI/hB60oQbR8uTnOBxT8IkYCYyfVv1/pTmbflj27Z6UgIyy5+8VAGcDFNcg4A2+nHNPKgsAuCB6U0bU+ZmU4HB9aYDW4OC2AepphT5id2PqelSPkqdw575qM8UCGE5OVz1znAoOQSAvPceopcAZwRx70mSFIXAGcgf40AMLOcngHv7Uw/eBJFPIxgHg55J9aZs9z7ZFAASC4646k03kkAAAD8aa/J+poyOi49cmgBpXnqc+wzimkEYB6Z/Gn9FOOB+h9qQkHBAGOmQOtAERIxk9fYU3AJ6Zqcghc9vTP9Kj24A/PnnigBhJHyqOvc03GRjP4084K9/SkIGzPTj86AIxnbjqD69KXcBwvyilYAAAjk+lMY4IBHJ4NABn8KKZyTyVX2ooA6kfKmBgH1qRMnqc/WoVHTntzz/SpVYlgCuB0z60DJFYg4VeB+dSo+VJPQenQVGcFMHHHB56CmbgrAjGOgwOKQFlQACDjB7Dv+NOUHaVB5Y9BUKkq2V6H17/hUyMdxAQ89SRQMlU4QKHIB4yw6U4AKuI888EDioiRgkyAsD6ZGKGJG4bwc4zzigCUMwChMDIzycfnUoDH74Ycc9OKrKCqkEcjnr2/xqQMFQIuRnkqDn8xQBZj8socYPtnkUqJhPmweoA/+vUauiDGzBPccCpduOcgDHIBzz2oAVPmmUDPHHBGfpVglgchPmbk4/zzVVVCDLLjacfjUgkcyFVyq4+6BjPt60ATHdKCDj0HXFORAgZQM7hgkd/pUQZ87wRkdgCRTszbckhAxxuHf/d9/pQBKcoxcDbjuvGO34UzzSwORkN1HHShW2Js5bjABAJFCxKrbFQgAchjx+VAEqRgMCGBXjJ5z9fcVOgaOCNkQkMSMfy6dKiVwCQJNsg4yuRj6DuKVjGHZAruo4UgjB/DPFADiyNln+XAG1im78uajk2bwY1XIA52n8z70hRlxlCxXg55FN+dCygcdMHqKAGPkMETeRnp6/U1UuMvCrfwk8HPf/GrTSFjgHaG6Nt2/l/jUDqGcPjcqnI2+tIZiXkahSA2Djgdx71hXceGPy9ffrXTzxFtxI467mrGuoNnyhTkZzx0oEc6J5rC8E0LFcHJGcfiPeux0zXItVhHmELPjk9A3+B/T6Vyl1bkjJAyeKzVlnsrgSwkg9SBXuZTnU8G+SWsDysxyyGKXMtJHpTcEgjkdqiY1jaV4hhuoFjmPzjjngj2H+B/A1qGQMuVOR0r7uliadaCnTd0fI1MPOjLlmrCuewNY+tX621q0Z5GAXX+8T91Px6n2HvWnLIIoWl27scBf7xPQVwmt3v2i8KB96oTlh/E3dv6D2ArgzLFexpPuzuy7De2qa7Izp5nklaSR9zMcknuap29vcanqkNlaRtLLK4jjQdyabcS/wAA6nrXceErA6Jop1uVdt/eoY7TPWKLo0v1P3R+Jr5DC4Z5hifZN+6tZPy/zey82fT4musJR50veeiXn/l1fkbDQ22j6PF4esHDRQtvuZl/5bzdz/ur0FUu9NB547U7NfZSktFFWS0S7JdD5mMWt3dvVvuxwNP3c1FmlzSUhtEhbmjNM/GjOKfMKw/dRmmZ5pN1PmDlJN1ITimZ70m6lzDUR5amFqaWppapcilEdu5ppNNLUwtWcpGiiPLUwtzTSaQnis3IpIcWpue5ppNITzUOZaiWYJQsuH+442N9DWFfWzW1y0QyCpyv9K1QRUWpr51ok/8AGnyv7j1/z71zYuCrUWnuv6Zrh5OnUTXUdpt15qArjnsefzrZVx5Xz4zjoTzXJWMxguyhOFb5hx37109vNujUDnA5z0zXx04uLaZ9DGV1dDpgZGO7cc85IweK5m8tZbSf7VaZCE5ZF7e4rp5NzqWifkfd4wAaozwgFiuGx/EeeKzZQml+ImVxIXCyNjex5WX/AHx6/wC0OfrXV2d9DfL+7JEmM+WTk49VP8Q9x+OK82urRopPOg6knKdj/gadaalLE/7pyrKclG7H19j7ilcD04kNTc4Nc9p3iuFgI9SQk9PNH3vx7H9DXQxGG7h8y0mSVOvB5H1qgAk/hSFse9NcsnVSPcioi4NAiXPvTd3NMLUbqBji1JuphY560mfegB+40ham7jTWORQIdn3oJwMVHk5pNxoGPDfhRmmZGaUEnp3oAdnjFI3WjoCTgADkngD61lXviLTrQFYnFzL0wh+QfVv8M0CNEkKpZiAo5JJwBWbeazawLxIwHbZ99v8Adz0H+0fwFc3e65eXzfOwVQchFGFX8O/1NUFLyy8Au7fiTSuM0b7Vri+Co5EcCElIEPyqfU+p9zzVd3ht4RPd52kZSIHDSe/svv8AlVSa8gtVwhWef80T/wCKP6fWs6R5biZpZnZ2Y5JJ60rgoj7u8mvrjdIQFAwqgYCj0A7CmKuBTlQAdKeBSKEAp6jNAXOOKniTnpQIlhTvitCOPjp0qCKP86uxR5HcntVIRIi9CAeeATVqEEHrk54Hb601E5GP1qdFygzjPUD1pgShQyKpywBwe3NS5CrtAAHcdqhRmPAyDnHHFSDaqkYBOMZx0/xoESKAi7zjk8CpUQkliCAOoFVwS7DIBBOckdashsoEVQq5znHUUwHA7WyAMKcleTT2O7CswwTk571EeTjr344FICPTdz064pAKzE4BX7v0ow+CXBXbz/hSMccA9vmP9c+lNXJ6tnngE4H5UxCHJUYGB+maawGPvd/zpXPTnv6YzTSwCncM/TpQA1jnAYnJPPHWo9w2nkZHXnmnEsW6nnk4pNqseh4PQfzzQAYA6n8+ppCAQcfTPpS9VPAJJ/KkdsZ3E5/OgCFu3bH403AA6ggdSKe+eeDj3pCeu4Mcc8CgBhbGOTnPakY9eOfShiu7oPQYpp+XsB2wRQA4DIYkcjqT0puQVPy4IPT1p2QOyj0BOTTc8sTyPamAdtw4A4yKbtySpPPpmjcSMCkLYHfHpmkAMAGBDHPXntUbBc5yPbFODDgnr0HJpD6k55oAYFzyeaKcev8AhRQB0iBcEnJ/nTwfRSc01SCeR+XalbABAySfwpDHKxLdefY9KP8AloTuPFMUFSDtyPT1qQDOc5OaAJEG8hc5xz05qQEDrk59aiUlQQcjnOMU/coOAy+uMUDJAfUcEce1KHbjBBXsaam7qMZPUAUE8ghFAxgk80AWAVb2yOAp5H50oYZJ2jd3bHINQhyF3LnK+tPRiQSqnGP4ev40AWwRldwU5OTnkf8A1qkUIT13Y6EjH41DHnywF2nuTnO2hsgsrs3PTI60ASPhiAxHTHIpyFWXBkAz1XaTkD3qNQMtuwo9z29aUqQQq4APUtyDQA9X3RqF5xyCfSpizIOSx75Yc/r2qAlBj5lOOcjj8qcCzOTngjPJ5PtQA5HbfmOMdMnHGatiUpCI1byznOMHaR9Kg3KowoYkdPUe/wBaVZFBbBB4+bk80gHnJViHyDweOo+nUCnc7Q0cmBjjByfzxSFP3gGMIOuMDHvnmmh8HkEZHC/e/HI4pgS4fK7lycDgMOf9r6UyV1RihiKkHB3HPXHGPwp4U5jyME9ick+mR/SmSFywyAx5G8ZY+vU9vbtQA3azORnbk5OByfYHtUcm0IMNuPOOeg96kIeIlZABx0Pb8vqahnCnau1t+MlR3yO5/pikBVkXONq7QRwo5P15rOuLcuCSpxjcDnNbEmInOwbs8YHGB3571RuWDDIBwAOB0+mKAOcurcAZYHOPoKxbqH0645rp7qMsD069KyprbI+6SMfl+NFgOZeOSOUvE20/zra0vxK1sRFeLlOmc9vqf5H86gnt/b8qy54TnIFdeDx1bCS5qb+Rz4jC08RHlmjq/EGqQjTYZ7OQFW3IADyrnvzyPlziuGnkwpbtUpMqR7FY7Cc7DyKrupduQAByQO9dmOzR4v3no+xjg8EsMuVamh4Y0ZNa1hmvCyWNuvn3TjqEB4Uf7THCj6+1dle3TXd407IsecKsafdjUDCqPYDAqrp1tb2mgQ2FpNE7SMJ7mRHB3vjhR/sqDj6kmtGLTGkALSMv1SvpcrwToYdQirylq3+S+X5tnh47FKrWc5PRaL/P5/lbzKa0EmtVdFLD5bpPxQ/41IPDkzdLyEfVGr1PqlbpH8jheKpLd/mY3elB9a1n8PyoMm8h/wC+WqB9JkT/AJeIz9FNS8JWW8RrE0pbMoZ70Z4qw9g6/wDLRT+BqM2zj+IVDo1FujRTi9mRZNJmpDC4phjapcZLoUmhM0hPvSlGx0ppU46VLuUrCFvSmE804hvQ0whves3ctIQtTc8UHPoab26GsmzRIdmmk0hz6GmnPpWbkUkGfWjNN79KQ5rNsuw8mlRwzGJ/uyDaf6VCSab9aXO0w5TPnjkgnI5DoeK17G6DxZOWPqP881Wvl82JLgD5vuv9fX/PrVawl8uYxnA7jJxXz+ZUOSfMtj1cJV5o2Z1UP7xcDksDjaeRn68VHJCFUooYn26Y9aS2YtF1G3q3HHtx3+lWCybSCM8YJI5//XXlncYV1EQrLgHnJPvWNcW4c7/usOjDgiummjLsTgEk/MM4x+NZVzCUJUgd+lSwMYTyRHbKMj+8B/MVdtb+4tnWazuGQjup4qKaLAzjn0qg0bK2UJRvbigZ21n4yuQNt7CsvbevBrZt9Z0i7wBKI3PZuDXmaXckZ/eR7x6rwfyqzFeW0hx5oU+jcUXFY9Q8uFgDHMp/EU1oXHfI+lefwzzR/wCpmdR/stxVuPVb+MYE+fqP8KdwOzMcg9DSFHH8Ncquu6io/wBe/wCDf45pT4h1IDH2h/yU/wBKLgdPhgeRSEE1yb+IdT/5+WH/AAFf8Kgk1/ViOL6VfpgfyFFwOyKsein8qY2IlzK6Rj/bYL/OuCm1PUZs+bf3LexkNU2dycs7E+uaLgd7NrGmW4O+6Dkdohu/+tWRd+LcfLY2v/A5Tn9BXLdT6n86DleW+X6nFK4WLl5qd/fn/Srl3Xsg4UfgKq9cYyT7VA1zCnQlz6DgVC1zM/yphF9FpXHYtvJHF/rXwf7q8n/61VpLuWVDHH+7jPYd/qe9RLGSeealCYoHsRLH3NShMCngfSlx2osJjVB9aeq5OKXGeOKlijz06/SmAqRg4PWrMcfHA6ULHz0PFWYkxQIdFGeuM57VfiUbTjP+J9qhjTHDDj2qdA3XuOAMVQEqgg7iQB7VKqlkGQR6g+tMTIJI4/HnPrVhRiPIB9MAfnQIQlQz9Mdj6fSnBQc4H1OaTBIzzweKmCM0eQfc+hoAEVgdxXJ6n0H1p+9QcYOT97PNREMZMjgg854AqXp1HsDjrTABhupznnpz+ApxKk4Ixk9etIWGC2446D1pAwMmefx4waAAhlJDNk9Dt/lSNln+cgA8kcmnDqX6Ad92PxzSAlRnByOnPegAYZUkHAPHTPFVyQWBxnPqac7HYAeMds1EwB7nFAEpYFNoGOdwxTc54Zjjrx3ppIHGDjHfFIQcH5c49+KBAXGd3OfTrUecnduH8804kM3bGeOc03cT1A60AIOw5xjvTTjAwwGAQDS7s9OeeBjFNZiw4PvzQAnRc5B9+1IQ2MFu3X0oJ5AAB780NkpyevIxQAzuScZ7DFKQcHIOfelCqDy3A74pGwvVjjoQOKAGsTjAJ96Tqc5PPP4UE56DGOpzQO+cDHrQAw4xnPPt2oYgHoM/Wn/KvTkj9ajyQc4APXPWmAgYqMY96KADjgce9FAHTKWJwByOxPBpQWDDJxmol6ZX6GpASB8oAz61IyQHb0xn0NLuJYqCAx5BxUeSOTk9sAU7IwO2O9AEnVcMAO/rTkGCOAAfwpBwSQTnpx0FPVQTudCeMdaAHZye2R70rruXhWGOx6GkHOfvfTb0pxAC7s5z1P8ASgY5CgGzZg/TpT0deNg3DGDgfyphXK/Lkr3zxTgcAKrcgcHsKALKMG+bIQnA6cEfT1oIw2ScjGAOo+tQqFUkM2B/ERzk1KpBXaPLyw75/OgB6sSQrsQSO4/lTgx3gouQenGAB70ny/dLk46cHj2pQQq4yM89AMYoAVWYRgqBjPHGc/j6VJwQzZIJOME9ahRgVy7jHUjrj8Kl+ZY/LJOCMlj97HbrQAp2gjaxAIwSeB/9epMgqVUkHjpgHj1FVzubOCPfOAR/n2pyEsu04VScFyuNvtxQBY3sDuB+YcgBgwH+FMLsGDqxGOAGIDfj2qPchXhcqflABxzTt5CbFVSpOdxB5+ntQBONrYTaWJ5zuwD9fWn5wy4TdkcHBP14quSmGIMj56BVzT43/dZTIBbJbpz9aAGoDuynyBs7cEYH50kigKQYy2eAW+Y1JuKys5ABPtwPwprlgwdeCw28NnP5UAVzESTgjaMAhvlz2/nVdogY8KcjB4X+XNWpR8gBXfkfdx0FRyMBknPrjJyfpQBlz243BCoJIzkd6ozQhW25HHOP8a22Vc7z254XP4c1RliwPnAUgYA9aAMK4gDA4HJ6Csq4tvQHB9K6aSEbjjt6dDVG4ts9VxSA5WWAg8CqxgPX866Ga0JYkDge9VHtCMnAosBRt7f5xkECtqBry0TfZ6hcQEc7d5I/z+FV4Ygv3uo6ZqeUgxlOQelbUsRUou9OTRnUpQqK01cafF2vQPhrmOUDvJAj/wBAatw/EK/jH7y00uQ/7UDL/wCgsK5qdT5h79qrOnOSK9GnnuNh/wAvGcU8pwk/sL7jtv8AhYzn7+jaM31Mo/8AalNb4gK3/MC0Uf8Af0/+1K4VohzTfJz2rb/WPGPeRmslwq2j+Z3B8dRnroeiflJ/8cpv/Cbxf9APRP8AvmT/AOLriPJ9qaYvapfEOK7/ANfcX/ZGH7fiztn8aRN00bRR9Ff/AOLqM+L0P/ML0cf8Ab/4quOEI64o8oelL+38V3/r7gWUYft+L/zOu/4S1e+n6T/3w3/xVIfFaE/8eGlfgh/+KrkvJ46UeT7VP9u4nv8A19xX9lUOx1R8Uof+XHS/++D/APFUw+J0z/x5ab/3wf8AGuX8r6UeT7Uv7cxPf+vuGssodjp/+Elj/wCfPTv++P8A69IfEkf/AD66eP8AgH/165ryhR5QPal/bWI7lf2dR7HSHxJGR/x7WH/fH/16YfEKH/lhY/8AfH/1653yueRSiEenFS84xD6h/Z9Hsbra+D0jtB/wH/69MOvH+5bf98//AF6xfKGaBCPSo/tau+pawNJdDYOtkjpb/wDfNA1sD+C3P4Vj+UBS+UOlL+1K/cf1Ol2NdtcDRtGY7cK3BxmoFvIPMWRJAGU5wT+lZ/kgnpU0VuNwLLWVTHVKqtPUqGGhDWJ2VjMWUNgnPtV9m35LglBycclh9axbCdxEq54rYiwVIDFj3zwMVym4jqMKoOFB7HHPqapyW6tye4yCwrRP4dMggcn65qF0DoOckdj2pAc/PFktjJxWfLDg4K++K6KaEZYgDmqEtv6c574pMDDePj3qF4geq/nWrLbkdjVV4juwRSsMz9jx/NE7of8AZNSLeXsf/LfcP9oZqdo+3eoygz0osFxw1S6X70cbfhThqrfxQD8CagKD86aUGelGoaFg6mhGDEfzpp1GM/8ALNvzqvsHbFIYx1pahoTG/Q8CAn6tTGvH/hgQfUZpvl80oTvjNPUeg1ri5fjeVHtxTPLZjliT+NTbDmlCUrBciWICnhAOM1KFox607CGKMCnAcU4KO3504IWosA0L3pQmT0qVIs4qwsQ60wIFhIIOM1aSPA7Z7inonIIxz61MiDGP596BDVQEVZVMYBAB6ULGQOKnRMEkDtxTAckZyNwANShGY7QeOv0pVXpwAAPrUyqM5YHb2/wpgMCjpnoOR/KpACUXkgdCRxke1HybSF/Onclx945IxmgQuFxjPXnr0qwPug7toPc8/p61ABk9uD65zUmRk5UfKe5xTECgAcD3/wDrmnLhiuMdeWpCUC4yMZ6n/PNJ0Qjgk89P880DEbA6gke56Uq4TjaM46HmglMcnkd80gKjIAwM9fU0ASEK3zdCvXIpgY7iQCOeaTeQMDIz396TO3HO49eTgmgBrbscHrznFNJPOSMd+lPGFXJGD09KZx1z244oARj+g7nimk+vzfXilO0jGMbvbpSELnGenUCgQ0suPujH070wZJJ/nQ2AMjj2JoOQOcjPUY7UANfOMrkj17U0txxgAcnFD5JxjA9M0mD04HPAHJFABn+EZJx0xTl3bs9T7npUfp2z60obI+6cdD34oAGUjnOBjr6U3P8AdPsPanHAOcFeO1NbPQkZ9BQAnGOR75o4CnjH44pwPHHA9TSEcZzgdRQAMVwQPzqJlI4JyR3pwKkjB/EUhKkcdB29KAGGRxwuMUUoJPIBooA6OPPAXk/SnbsHjIqIEA54OOOKkDYOQAcdxQMeCx4/Ud6dtBA38A9COOaiByT6dwKl3YJPHPf1oAlUDbgsenOacCoOSMe/OBUXO4E5I9R0FORhwCPwPWkBODn5icjOABUmWBBA56DnOarqWIXoMDHWn8qMIMc9MfrQMk2jfkkZ9u9KAygk5Knjr3pFBJ2Fuh5zTyRzuJ5PSgQqt0YjjqccZqRSxj+Xlf4snp6YqHzPmxgKAejc7alTLpycKPXigCYKcMSQST/Dzj86Zg9SoB6cjnH1o3DA3HL9sGkBBPyj5h1J44oGO3MRy5IGAVI6e5oO5TgdCfrT4y+BtYED+IHj/wCvQSd2WYkk4LH+L24oAacmP5up4/8A1UuVJ2E/Me+7pTAyjsT9T+lSBRtGDhc9f/1UAKCgIGAeMg46fnUylSFOdu7pIeTTERg2FbC98jP407yQyhnYt6MR29DQAAIm5hIAVPykZ5HrmnRKXbqNq/dPQEd+TxQiMMoAS2Mk7elNZmT5lGA3A3cc/h1oAnLIFZsn0wPT6+lRDG4ync3A6HBY/wBaQ7thdmwgwM89f/r+gprSjyztHA559fr/AEoARgpfICKBnC/dB/xqJBhwWIx6kHn6/wCNEZLAsQM429eB9PSmEru4JbOOvFAA3mOxYZKqfmJ7/jULwszMuTjOMhep9PYVbA3Ar5hCgEgAZx7Ypm0McMOMdFPP5+tAGc6jBYdF59CKryRdQcE9TznmtGVCMHJYngA8ZqJouQRuL9Rx0/8Ar0AY8tuM7uOOyiqj2xPRSPwrbkjABJAIxkDPJ96heMluSzYoAxvs44Ix9cdKr3MRGQ3f0rcaLO4bQOOQP61UmgB4H3SOtAHMyQnPTHNVzG3QiuhlgBGSM49eapvanPzUrAY2z5umKPL/AANaRtODnFM+zZJosBnGL2pDF6dK0vs3GO3rTPs4PaiwGf5dHl+1XzbnsOnpSfZ+eKLAUfL4560hj9qv/Zj70n2bn3osBS8sY5pDH7c1e+z/AJ0ptz6YosBQ8s+nWlMZ9Ku/Z+M45pfIJyAKQGf5eKBGeKvi2ZjyMGj7OQORTsBREfNHl1e+z+3FAtzjnOKLAUfLwKXy+OlXfsxHr7Uv2cjHB59qQFJY+elWI1qYQNu6cetTJAT0UdOadgJrM4IHrwMVtWuXC9SAePasuCPB7jjqK1LbC8tnIHGeQKYF5Y2ZVY5VSM7sUrRBsjPOcEYB/wD1U5V3KzHPA5BHepNq7PmyB2GM5/GgChNEN5ypBA5A64qnLb4baRtOcVrmPEjEnceuSTkn0qu0Z2tuGMcZPagDDktsjOMj1xVOW3+bnp9K3pIwcBDx9OapTQgZ469KQGHJCx5AxUDRHPHWtqSEgYIxjqDxVZ4R2HFIZlGPvimlOK0mhPpn6VEYSTSsBn7eKQqPSrjQ8dKa0GODTAq7eelKAeDU/k08QnOMUAVtvel257VZ8rjp9KUQ5HSgCsU4z1pVjJ69KtiL5TwKeseD0xQIrLEalSHkcYqdYxjvn0qZYj3I+tAyBIs9eKmCdM/nUqpnnGfepVjyR3PbjrQIgWPHapUQ85H5U9Y8DOPyp4jAHpj0pgKqjb0znmpkXJ3ds44pgC7f5VOi5J3HFMBQoxnOPoKlAHIIOSeB1JpByRjIxwOO9LgEkYbP1/zxQIXABAONxB49qUDD4z2xwKaF4zhh6t7/ANKVeMEPyeOaAJQp27iSPfP+eaQA4BGM+mc5ppIJIGWHv0FSA4yRnk+n60wE6ncRwB1J60mMEDJwD0HagkhVyVPcZFL8oXGOcYoEGwkZU5Y/jSA4bkAk/wAXXP40ZTGUIJHTjgU3OVJPPtnGKAEAKt6+lI+RgAn6ClO4KSP4T19BSHOFPC7hgY/XmgAY7UPQemabxkc4PqaUgY3Hcw6DtmmsQWJwSenWgBpyuOOvpSdRhTxim5JYKMZ9KHILDkEZwMUAJgA5zye9NbaDjO31z3pc4OSRxzTGzjkjPvQAqsSc89erHpR0wDkD0JpM4OMkH0x29acpBYL1PbNAEYUHOM7vT0pQuegHp60N94nOMenNLzjaTnnt0oAYwOM/L64pOeg/LNPIOPmzjrk9qYx4z7/nQAZUnjkZ70EDo2E74xSLkcknp+VLt4459TQAhAX+7kdcCmOwI+UY9AaexIYEH8qjyw4K4OKAGde9FPA464ooA2y2DjA+lPycYHy8dqYBhc9u9A+7wMA9zQBMrMCMNgjoDUqhSu/IJJ5BNV03E8fpUyg9OlIY9hngLz6U+Pgg7cEcmkVvn6kYPanj73BHPQjr9aYEmPlIYbQee4B9qQ/KrEDGfU05eCeh4596cGGQCM5GMkUARq3QhhjoQOOfSpFyznO4fTtSBVyeSfUcUjMSSvJA60AShl34UDHp0qRciPvuzyDwAKr7skDByP5VJxkDOecj1piJlAVexJ56ZNSjlGALEZz1Bx9RUAGSNwPJ6nnj1qwqYKrvHPJBFACkOZA23GOQMcn3ocHdgAEk5PHQ1IVATzASecFulIqFcoo5PJ+X+tFguRDk8hsZ+n61LFHyOBz/AHjgH+tKVZRg4J56nBz600bw+QMk9QOposFx5bGGwRk4+9wKNoEp2x8Njqc8epp0YaQ7m29T97+H296PLYbmm/d/3i/6UWC48JDu2cYOMrv5z/ntSEIZDIjHIznC7c9gP/10oQGMhctxyOAB/Wo5mXzGJxgcDdzjPcf40rAKSBENsZJ6HK/y5/Woike4OcMRx8vOD9akaRiiDBIzwQeh/rUe0ySqUcsTkAYxn/63WgYHcUwgY+mO3qaaMh1Ck9c88nPt6UFMOpbcUGRk8rTVkzMWxgYzk5P6djiiwFjacY2hU243O3K+3/16YcknaCcDAHUg9zjvSbpCBufajevU/r+op5IKgKmDxlAeW7cUWC5Vc/OVbBHBJHBIo8vOSD90Z6ZAqZ4yS42theCoIPPqTUZUqRk5J5GeAKLBcrOuMYcEf7Iz+OKiMZwSFZvTdzk1Ykx8uWcN0+lRsjEkfeJGCoB6elICAw8FR1xyMjg/SqskAL4KcnsBzV8ru4OOMDFMPdWO0ccE8D/GgZmPbru+6B61We3yfukk9a2pIlLEcEjB+nriqrRNuChTuwOF560CMprdC27acdR9KjkgjGABnHfrWq0IViMgnpjvmomjXaTkbvYdqBmUYRu2gDNJ5HIwg+nrWmYOqAAd8jvxTWhwcYIJHTGKAM7yAQMDBHU+lH2c56Z9uma0VTLDdgDNP8oZwT3/ACoAyjbcnIORQtseeufStLycscsB3GOwpDGNpwMY/L86AM4W46YDDOOKDAB8wBB7mtFIMthmKseemPwpxhAXnvzzigDK+zkHnt+lKYD1wO1a3kqQNoHvjnFH2YlcgYU9yOtAjI8nPIXnNCwZXoc+9aptV2k4B79elL5KnoVoAyRbc9Pf2pfs/IUjP6VpCEMpHf8AX8qPJPoORkZ6Af40AZvkdsZPtR9nAPTvzzWmYDuJK8YpPLXf2znB4oAzhACwyO/4U8QjHC4x6mrojG3gfL1wRSlABnGeadguVlRcdyParsCYOMYOPX+VMEeWwSAf88VLGq7fu4/pQBdjC444OM4POferAVSu5osgcev9OKgiZxHksT+OTmrIBkPzNtOBkdMe3WkBAwHmsQAFDfdAxk+w9KgdCVHU9uDx71eKnzAFPAbAVQMj04qGeNlYiXblex7epPvQMplRz04JwD1NV3QbeFBzz0/pV11ViVUgjrkf0qGVQq7j2IG0YH8qAM2SLAJI3VVaMHPH6VsNEDjcSPUY5NQNGNpIwCTx7e9KwGaYflPBx0qJ4ABwOD0rTMXzbTx7moXQk/j6UAUGtzkgjoKYYATkDkVoiJcEYIPWmrEg64JHoKAM/wAgggkHB56U0xHOCD+NaDRgKCFBB68daZ5XBGOB+lICj5eDnbQIh+FXBEd3KknqRSmAlOTwf1oAqiI7gOTTxCOSRkelWREUGMHjj1pQnIHJpgVhEOpJ+tSLHjGTxU4jzliPr3pQnIAHPpQBGqDOSvP6VIEGR8px1qTaAOpz+FPVQSRkc9qAIdjE8ADtUgQ5yMj8MVLsJz+gp7ID97k/54pgRKnQBdx7Y5p6qwGduAT26n6U8IQxGAM9qCMZAbg8cDrQITlQQc+9OwrHjnsc84pqAlRwdtSIu9Qw591pgMbBJAYZzyetKFAYMrEHqfYU/d82wjcAO/rSEEfMv8XOcYoARjztEhOOgIzmlXZkrwWzklhk0ozuIyR6joaVQD97ao6bjkCgBuCzAByM5Jo6kAZCgYwDyfenRqCTJhdo6g8kf/XoA+Tb1Y8nmkAgAZuoPbp19BSlcksxB7c8/hSqFCZk4Y85HHA7YpJAWkAK4boQOw9MUANlJOF+U5+YnHJ9uajZsNuwAR+OKcAwbcygd+fT3po9Sfug9B37UxDGLsR1Y9+aa33sEkdsnjNK5BByTnHA9aaBkAKME9+vFAAB8gJY4/lSN8udvJ7kdvxpflDg4x3xyfxqMgnqWweeTQAnA5B47D0o5LdPwzS4yPU49Kcqgkg8Y5oAYykLjLbj15/nQoycHoTjGaeV+Utxgnp14pM5bAwOOQB/KgBuMYBwCfehiVYbevQAcmnEYQhc44zUYHJ2tnAyaAFbhiM89geMVHjO3aBjPpTxgAMVByMAdhUZICYOcDj3oAFYKMD6UHk4OTz0BoG5EBHB6gmmjk9sL07UAOYHII+vXpUeDgnOAPenn5j8x/EUzGOMn0NMBu0HG4nIoo3D3PuDRSA3N2Pc05VzwB+dRdDjOR/KpgQFPy59zSGOA57HPan4wvJwOwpgIUDvj2qQHON3X04oAehy2NvFSIyKOTiq4IYZ4xUgPGB07+v4UwJgzMfmORjoKUSHHK5zxxxUYBY5O7PqOKkJyAOODgHFADxyxOB6D0oxkZO4g9+tNDDgj/vqn5Jfg9vu4xTESIFfIw2R6/1pVTAJLAADOW4qS3ikuJo4rdC8rttVVHJNdhpEljojiW3gtb7UF5+13EYkjiP/AEyQ8E/7bA57AV6+VZNXzKTVLSK3b2/4LPLzPNqOAiufWT2S/rRf0rmXoXg7xXr4DaJ4Z1nUIz/y1trRin/fZwP1rpv+FOfE5cgeBtY28cYjP/s9JfeJNZ1R86lq17d+glnYqPoucD8BVdboGvrocE07e9V19P8Agny0+Lq19Kat6lwfCH4l5IXwJrjnHGY0P4ff6U9vg58UOf8Ai3fiF0bqPJUj6YD1SF1jocfQ1J9ubbgO/wD30ap8EUulX8P+CSuL63WmvvLB+D3xSbkfDvxLnPT7N2/76rM1v4eeN/C2ltq3iHwrqWk2SsENxfosMe48BQSwyfYc1aW9kByJX/76Ncf8VrwyeB7FXdm/4mBbDHI/1Xv9a5MZwfDDUZVnVuora3/B/Q68FxRPE140fZ25utyby41iyjpwRhklUgfkTmug0r4bfETXtMh1XQfA2v6ppsuWiurSwaSKTBIJUjg4II/Ovnu1uFt9TtrhVUGOZGyAB/EK+hvCmtXy+DrF4by4hRg7BIpnVRl27A14mU5LHMsRKjCXLZX79beR7Ga5rLL6Maso813bt0v59i7/AMKl+J0MJmn+HPiqMJlnebTnVQOpLMeAB1yeK40LvG1XV1BO4rIG/kTxXX6zrWqS+F9Xjl1O9eJrCcMjXDsrAp0IJwa+blIVfurnHYCts2yCOXSjGU+a/wAv8zPK85lj4ylGNrfP/I9fnY+YCZeMYHP3j9f8KiLw+WqfMQ3JAbuO+awNI1IXGl2pkCsyRBBkHPA9a2FuGKBwikEcEjJ/L/GvmD6Al2o2CGOTz1zToymMnqR1PPApkbAJvyjknAB6e/40/OBs24APG3vnnqaAOmg+HHjq9tor2z8E+JJ7eZBJHLBpczLIpGQysFIII6HpSt4B8eWlvJNc+CvEsMcQLs0mmTLHGo5JJK8Dvmuh0HxZ4jsfD9la2niHVraFLdFWOG9lRVGOgAbArN8f+J/EF98MtdgvvEWrXEMluqtFNeyurDzE4ILEGvunwa1Rdb2uiV9vK58dDipSrKj7PVu342OU+wyyAyfZW2dQ208++egqmQPPGAFHY7eD/wDXrynzzFGxRinH8Jx/KvRLS+t7m1jlDZbAO3d1PfpXxlelGm0kfWUpuS1LrgeWAOMdOef/ANdMMQzhQXUDqOR9T6UgbfJ5nJRSQOODRvLMcNyeM4xk/Suc2HxooU7gXAOeePxxW4PBXi2W2ivLfwl4gmjkUSRSQ6XO6OpHBBCkYxyCKwWDhW5JHoSOtfRWh+LvEtt4W0u1tfEmsW8MVhAiRQ30qKuI14ADYFJgjwyPwT4wKZbwb4k3YPDaTcnn/visSexvLW8aC5sbqGWNijxvCysrA8ggjII9D0r6bj8Y+LuCfFuvDP8A1EZv/iq82+LXggeItLuPH2jBl1SABtZgiJUzL0F4oHc8CQdjhujHAmFjyRomZdzKqliSNxB79ahMSqeQWPRT61lW9/NBciG4csOiO/J+hrUWRH+btxyKYDEi35B4Y5Hv+VPMIMeRtyBz7fjUwOSoUAKc56/NUTB2hfEJ27TkHsMehpAWhoOtlQ66Jq2zGVYWMpDe/wB3pQuk6qWEQ0XVWIHT7FMcfhtr6q0Xx34ws/Dem2sPi7XIYorK3RI0vZAqgRJwBngVgfE/xz41ufg14njfxlrzo1gylWvpMMC6Ag4PcEikmOx81G0Y7W8tgpGd5QgY/wAKjFvcTEx2sM0zYyywwNIQOn3VB49zXCR6hcWmzZcTBQ65QSNjGRxjOK+mP2adbu7Hx1rmoaXe3NlL/Y2Gkgk2MQbiPjI7U7hY8th0m/8ALV5dOvxnsbaUD6n5ahewug2Psd2MHG5oJB/SvuOb4ieLVyq+KdVx73H/ANaoF+IviwnJ8Taofbzh/hSuFj4kNpc8b7W6HXAML8Dt2pnkFTl4pxzxmJxj36fpX3C3xJ8XAceJtR+hkX/4mmf8LF8Wt18SX5/4Gv8A8TRcLHw8xRTjcVHY+W2c/lTGeILhnDE98Hj36V9xj4geKj97xDe499h/9lpJPiF4mCnGu3J+qRH/ANkouFkfESpCUysiHcegyce3vQ8O1yGTa3TBGPzzX1v4s+I/i9PBOuND4guUZdPuGV0SNWUiNiCCEBBHqDmvgpNW1FriF2v7lxvUsHlZg3POcnmncLHaS3Fuj/MwDZ6EgU5ngEW77RH6jLjmvY/hH8afEmjWFv4Pu9ddNP8Au6bJNDDJ5J/54MzoTtP8OTweOhGPW3+InjCRsHV1wDj5rK2OP/IVFwsfIUJhmz5MqPzyVbODUjRx543YU89+a+g/iXY6r8Q9EhEl+51qxDGwMaRwLNuxuhYIqjc2AVYjO4bTw3HzVDfXUF69vqG9iHIBcbWB6FSOxH+IppisaZjUJ0UZAYjpinRwluQvTk9gPxqMSs4AB2huh6k1YVxnA+76jv8AWgBVwsi4Jz2571ILhEBDTwLxyJGUfoec10PhLwpdeMdb/s+CZbK1ijNzfag6747K3UgNK3qeQqr1dyqjqce0WPi6TQrSPSPDenabY6PbDy7S2udMtbqUKP45ZJI2Z5GOWY5xkkDAApXBI+dY7iEruee3HGQC6kk+/NKpjk+WKeOQgZGHH8hX0HqPxC1e0tJb65Xw7HBEpkkkfQLEhVHX/llXzZ8QvjB4n8c6h5Sy2un6dC+6C20+wt7TcRwGfykXe31JA7Clcdi6zKCY2njTgYQuq8f4VDutjgmeDhtoXeu7j15r1n4IeI9X0j4TSPJHpl1LLrEwka/023u2AEERABkQkdeg4r0aTx7qWzI0/wAMH/uXbH/41QB8tyNA0Dl7i35JwolHXPfmoWlgdsLJCNo5PmLz9Oa+n5PHWqEn/iV+FSffw5Y//Gqrt41v2J36N4Qb6+GrH/43RqB8xs0RPE0YBIBG9f8AGmBrdnfbND6AFwfxNfTb+Nb3bj+wvBx/3vDNj/8AG6h/4TS5/j8OeCT9fC9j/wDG6NQ0PmbehJIli6n+ID+tKfLxkyIeeoYfn1r6Uk8YuOf+EV8Cn6+F7L/4ikHi+N+H8H+AWPv4Xs//AImjUD5pARj8rIe3UE/WnCIFiOG7cGvpCXxLbAEjwT8P847+F7T/AOJr5/8AiZ4lvZvibqRjttM06GEJHHa6bYxWsCKFB4RFxkkkknJOetAGWUKgAA4/OnIgIxgkd8GplMc8YdDw345ruvBnwzvvEGmr4i17VofDnhnzDGl/cRGaa9dfvR2kC4MzDu2RGp6tnimBwf2WQKTgkdcAdKiKLv2kjjqK+jbC2+FehosWk/DiLXJF/wCX/wAWXcly7n1FvCUiQe2W+tXZPEOj5zH8NPhui/3R4ciOPxLZpAfNSrHtPKk56A0m3PQLk/wjj8K+jz4j0fo/w1+HB/7lyMfyao/7c8PBtx+GHw5Y++gL/R6APnXyzgkJwev+FSIjnb+6YknqT+lfQh1zw2xwfhV8Nj3/AOQGR/KWom1fwxnJ+FHw5x7aO4/9rUBY8FWFh821h+fPsKcqZI3hv5ba95XWvChXafhJ8OT7/wBlSj/2tXmnxd1qyh0zSodE8HeFfD/mTu8s+k2DRySbQMKWd3wvJOBjPGelAHIOI48luSw4C9OvemLuJAjGTnuvSqlrf/bLCOWUqZOcheMkfyr1v4dyeHLX4eC51nwD4b8QXUuqTxfaNTWcuiLFEwVTFKgxlj1BpiPMFMhcYBXIyAOT9cVL97CIrADjk8Yr3d7/AMAFAf8AhS/gYH1Bvh/7cVUbUPAKsf8AizXg38Jr8f8AtxRcLHiAWVQeuTyRntSbCcbwwJ65OD+Ne3HUPh63X4M+Ef8AgN3qA/8Aa9QNe/Dvdn/hTXhgf7uoaiP/AGtRcLHjUkT7SWBHckDpSqjJHkqAx7kc59K9j+3fDraR/wAKd8PAHqBquoD/ANq0x7v4cHBPwg0TPtrGof8Axyi4WPIGi4+6QMfdx1pNrDCCP3wRXrv274cZP/FotJyf+o3qH/xdcn8RdU8MWfg1D4d+H+maPdzXAjN6uo3d0yKBkhUlbaCcYyQeKLhY5Dy9q7cgsVz0zgnoPaoi6BugJ6AYOahsdSF1p8cjom5uWOcAHpxXqOm2/gC08G6DPqngGfU9Qu7Izz3kWuz2odvOkQfu1RgOEHQ0wPN2V23YQkknOO34VCQ20k5Pce9etK/wvaHB+Gd4vHbxNcf/ABquQ8ZWukT28Vz4Q8Mvpa2qs1zbPqEl49wvXerOowVAPygcgk9sUCORccDjbgZ4GCT/AIVHwpLjnaep7VDDcJOokDg7uSSefpUjEt8uM8UDE3YXk/RQe1AyV3DgZ6kUwED7x9zg8VKCdhOOMdvWgQmGPHoeaUYCkByT6DtTMgyBG3dRwO9elwaZ8Obbw9osmoeGfEE95dabDdXE1trKRRs7FgSqNESo+Xpk9aLgealQSAF5yeg/nQPvFjkAc4xXokkfwxTPl+FfE/8A4O4v/jNcN4lvdGXxU1roOlXVjZRoq7bu7+0ys5XcWLBVAHYADoO5pDsU89QRk+3NN4J2nAAPpUfmEtnaE9BQzADaMYpgPz8w25B+vSmHcSDk4HSgBivP1o+7kNnJPOaBAAzDHX6etIRgnJBzxk04vwdowOmM8Uw8k45+tAB3LHk9OKY2AMbfzp7EgfjxTCfcYPfFMBoA5zx9KKTeF4xmikBtMOvb8aeMBQSwPtmm/eX5iMjtQG2rgrnmkNEqtjBAJH0pwAYnBC46io92R1xTxx15oAkznjGQegHan5OSVGajUk9Bx6infd79B0HQ0ASBuoboeeaczcYByfzqNSQBjGT2NOyQclc98djTAkQYALZGeMY/rUy8qAQfb1xVdVJPPb07VY3jIGH4GfemI07Ii3tmkXIklymT/Cnf8zx9B71ajuSGAGc1mpJhVHoAKoeIL57Hw7cTxsVdsRqR1G7r+gNfrGCUMvwUUtoq79d2fnuKjLGYpt7t2Xpsi7qnjXS9LJjG+6lHaM4X8+/4Csf/AIWjCvXSmA/67f8A2NecSTMXLO2SeSapljI+5vwFfJYzizGc16bSXay/U+iw/DWEUbVFd97v9D1ZPitZbfm01vwm/wDsaUfFSxzzpzf9/v8A7GvK1FPCiuVcW5j/ADL7kavhrAfyP73/AJnqh+Kun4409z/22/8AsawvFHje18SaNDYJB9nMM5nDGTduyu3HQY9a4rZz0pdnqKyr8TY6vB06kk4vyNKGQ4OhNVKcWmvNkpZSQFYE5GAPrXuXhKcjwHpAz/ywJ/8AH2rw2IfvAcV7P4abb4J0kf8ATvn/AMeavY4NquWLqS/u/qjzOKoXw9Nf3v0Zsa1PjwpqxB/5cpB+eK8GJwK9o1yb/ik9V5/5dH/mK8UY/LXZxfO9Wn6P8zDhenalU9f0NbQ7102cnpg8Z4rsrO8yu8ZzjB+bqPSuB0xsKmM59q62wkXIGeCO55/Svz9H2B0UUqHJXcoXndgDFWEeNnwvXjcXbIP+fWqELGQnBbb7YGf8+lTMyKDvB24GTnnNMDs7eUJp9uFxxEo46dKxvGc+74e6uCescY/8iLVm3mzZQ5P/ACzX+QrG8YzZ8B6kueojH/kQV+14mdsDL/A/yPyfDUv9tg/76/8ASkePyMRE30roNDu2SJBgHIxg8ke9c5L/AKpvpWlprHy0x1x0FfjWJfvI/VaS0O7hn8xQOhxjG0ZPvVyEMFzuxjrg4rCsJgCpOSo/ujp+dbsTqXVVIIJzgAYxWBoSEAozbtzgEeoP/wBavZ7CQJpdkvTFrB/6KWvFnIKknkgHsf8AP516/bv/AKBagH/l2h/9FrUsaNYSDI5q7aalLYXMd1AwEkfZ13KwIwVZf4lIJBB6gkVxviPXz4d8J3utiETizCO0RONymRVYA+uCce9XbLWLLVLCC/sbhZ7WdBJFIvcH1HYjoR2IqRnnnxX8BWmmXMXiLw9Cy6DqDlVi3bmsLgDc1ux9APmRj95PdWrz2zudjeXPgSIMHC9fevpi1lsp7W603VbdrvSr5BDeWynDOoOVdD/DIh+ZG9eDwxrwXx54QvfCPih9PeVbiMoLiyvUGI7y3bO2RfQHBBHVWVlPIqgKccpdwA4Unlt3f8auFA0LkgsOeF57dc/1rIsJlnTcdwI4Ixj8Dir/AJoSBiEBwp4Ye3pQB9FQOBplmCc/6LB/6KSuZ+It4B8J/EKA9bUD/wAiJWtFcBrK2APS2hHP/XJa5f4iZPwr14/9Ow/9GJSQHy/csCpx7fzr1j4NeO9F8F6jq93r9zNFFcWKW8IhiMjM3nK54HQAL1PtXkU/AINXbFn3qQxAHcGkNH1PJ8b/AIfygOmqX3/gGf8AGmj41eACOdXux/25t/jXzZqUK3MaSbBvC4PArDeAbsY5psR9Xn4y+Am5XWp8/wDXo9Sx/GDwI3P9tyf+Az18keUp/hoMS+lF0FmfXv8AwtzwOeV11vxt3qJ/iv4Mf7muH1/1D/4V8jeSvpQIl/uii6Cz7n1LrXxL8F33hnVLOHXVee4s5oY0MMi7nZCAMkYHJ6mvl0h4htIIKkcH60CFe4pyxgnJBwKTYI6fT7hpYVQkHI7k1778PvGa61pn9lalJ/xM7ZMhmPNxGO/uw7+o59a+drKQrGDjAHcVpQ6jeadfW99YSvDcQvvjdeOf8P50wPqGabzG68dK8++KXg1dVsZvFunRZu403apEvWVeguQPUcCT8H7tW34W8SW/iXQFv4sRzKdlxAOsUn+B6j/61bB1OSCQNCwDr6gMOmCCDwQQSCO4JFAHzjZXLQymGQlXA6j+IetdDpemX2tarZ6ZpdjNeX93IILe3j4MrseB/Uk8AAk8A1Z+IXhCPRZxr+lRGPSZ3wq5LfY5cZMLH+6QCUJ6rkdVNek+DtGk8DeGW/tCEx+J9UtttyG+9plo4z9n/wBmaVcGTuiFY+rPRcLGzapY+F/DSeEdHuY7mJZFn1K/i+7qN0AQCp6+RHlljHfLSHlhiq7l3BQcmqkzDduHH0rz/wCInjY6TYPoeny/6bOuJnHWJD/D9T39uPWgDn/iZ44bVLltA06bNlC376RTxM4/9lHb8680ikKziRP4elMlkLtgEk/xGnIAAOKVxnu/wy8S6NY/CpbbU9ZsrW4fVp5RFNKFbb5MS7semQR+FdT/AMJX4bI+XxHpmPecV8z2+3zfmQEe9JNvSQhZZAp6DdTuI+mv+Em8OkHb4h0z/wACFqF/Eeh71WPWtPcsQoC3CkknoAK+ZS8w6yyfnW54M3t8SPD4Z2YHUrfg8/8ALRaVx2Porzicg9RwQar3V7bWtv511cQ28WQu+Vwi5PQZPeomkO92Y5Jdj+prjfiTMX+HtynX9/Ef1NUI6n+29Kc8avp5/wC3lP8AGkOr6YP+YrYH/t4T/Gvmfe6twzD8alFxPjiZ/wA6nmHY+lRrWmng6pY4/wCvhP8AGvGfiU8c3j/UZ7eRJI5NpV0OVYbQMgjr0rkvtFzjHnyfnT/OmlULLM7gcDcc4ovcLHo/wi0S28TeKmfXzMPD+lQ/btS8ltsk0YIVLeM9nlcqgP8ACCzfw17PrWt3Ouakb66WGLEawQW1uu2G0hXhIIV/hjUcAd+Sckk1558N7ZbD4UNLHgPqepPJIe5S3QIg+m6WQ/UCul8wgDJppCbLS3DIwGScnipGvoFXElzChHZ5FB/LNeX/ABB8XXNpdHRNNlMRVc3EinBJI+7nsAP88V5a93cPISJnJz1JobsCR9Nvf22f+Pu3P/bVf8aj+22//P1B1/56r/jXzSLm6/5+JPzpwursf8vMmPrS5h2PpI3cPa5h/wC/i/40n2qEjH2iL1/1i/4183fa7sD/AI+JPzpVvb1fu3Ugo5gsfR/2mMf8to/wdf8AGuF+KkqTaZpJV0bDyfdYH+76V5d9v1Ajm7c0n229kjMT3LNGSCVPIJFPmQrF7SLoxSFDyCSK9y8HkH4V2rIoAOrXWBn/AKYw14Fb/I+Tzzk1srK08SoZZEVQSuG+7nrx0oQHuRlcDkGomLk8BvXpXz4+oahDMyrOQAcfdFKNY1VRgXR/75FO6CzPoAiTujflUbGXJ+RvpivA/wC29WHS7P0wKQ63q55N2fyouhWZ7wS+futn6U0l+m1s/Q14SNc1b/n7b8KX+3NX/wCft/zP+NF0OzPcW35ztb8jXMfECRj4RtwQf+PodR/sGvNxrur/APP035n/ABqKXVtRniMU83mIeock0XQrMs6VclJdh5AY4H417bbTK/gjw0T205gP/AiavBrVismT1znivZdLmL+B/DgzwLBh/wCTEtERsttIc8ZpY5GSQOjkMCCGHUH1qEkYxQWwM0COZ8S6Gto0mt6ZGBbsc3dugx5DE/fUdkJ/75Jx0IrEilUx7RJnP8JPFegRTNHJuG1uCrK4yrAjBUjuCOCK4rxBoy6RdJe2audMnfCrnJt36+WT39VPce4NAXIFwBwc8dfWl3Aqc9M/iagSUFdwcdOMd/zqQHkdxjPHQ/WmBImTMCRjJB4+vSu9v5B/YfhwD/oC23/oUlcAH5UDgk5OPX1rtrtydD8Pf9gaDn1+eSkBWIBJrhPE7+V4juCDzvj/APQBXdZwMV574wJ/4SW4x3Kf+gChghYLvcuP1q2hBcHLYB6CsC2lxjPPataKUsoXdxj8KEBc8xQnQg/ypDxjGFB71Gp5BLAcemafnJzn8qYh+FCg7se/rTNyjOBx2BpTgZ5/AdKTHOcYx2oAcDhSVGSenHNRNkZbdnPSnqw3cA+uSOtRyHjJ4yKAGH/OBRS444aiiwG0Tzj9adgbRzUQJxweKkTJU5HANADgWHygfLmpFCnHX396YODx9akQZGD1oAlixu4wo9D3p7qw4wPY4pihkcAKRx0p+4BgWA4PpyaBiKCMsuSB15p6gEnJ6dSBzRjkkHIHHFLlS2NwPuOlAh6NgkoePepQcoTgnuO1RAk4AOB7VOAcs29gcYPqeKa3BjlfAHPYVi+L3DeFCM8/aE/k1X/N/lWP4ofd4cx/08J/I1+nZhU/2Wa8j4jCU/8AaIPzOBkyAee1RoMipph8jfSiFM49K/Mqy94+5i9BUjJqYREjpVqGIcZFWVh9qhITZnCJsdKcIj6Vpi3GD+tOEAA/+tRYLmakRyDtr1nQJNvhHS1Jxi2X+Zrz6OAEjArvNNPl6HZKOMQKP519fwe+XEVH/d/VHzfEi5qUF5/oyfXJP+KW1PnObYj/AMeWvH3Py5r1bWpf+KX1IZ/5dyP/AB5a8oYfuz9K6eKpc1Wn6fqZ8Ox5aU/X9EWtOb5E+ldTY/dGGH865bTseWgJ7V0tkSVCsM18Uj6Z7m/bvgAH/wCuP6GrJ3EY2d8hTyRVK3UtGS20DpnIxVtFwNm5QeoGMD/9dMRuRSEQRgnoi/yrH8WyZ8EX49TH/wCh1eEnyKM9FA/SsfxVJnwdej1aP/0Kv17FVP8AY5r+6/yPznDU/wDaoP8AvL80eYy/6pvpWhp/CLjg4rOl/wBU30rRsWwi+uK/JcR8R+i09jpLN2wACCf9k1v2kjKFUKPm4BZeCK56yIUD5hnpz/hWzBtOCenTAOSKxLL8hLRkuSRg5bG0dPavVllK28CjHEEQ/wDIa15GwJif90xLAkEnkD0r1FnACDOMRxj/AMhrSYGF8RZS3wt1texhQf8AkRa8s+F/jY6Dqo0bU5yNMun+Vm6QSH+L/dPQ/nXpXj+XHwx1kdcxIB/38WvnKQ4JNQy49j7EE3ljGcetN1DTrLxh4bbwxqk0du6u0+mX8pwtncNjKue0MuAH/usFfs2fJvhj44fUrNPDmqTFryBcWsrHmaMfwH/aXt6j6V6bHMuPm5z/ACpoTPENTsL7QdbubPULSW0uraUw3dtIMPGynByPUfqPwpxuYpbWQI4YbSQQx544r1Txzof/AAmWjfbLNM+IdPg6D72o2yL933miUcd3jGOqDPilu/2XeGI8p1JU9gSOn0PamI+kY3YQwbuvkQ5H/bJa57x/Nn4Xa4CRzAo/8iJW1JKu2MA8CKMf+Q1rk/H03/FttZXrmJf/AEYtIZ863IHNd98NPA9h42udQgvvF9l4dW0iSRZLqznuRNuYjA8oErjGeeua4CfPOa67wHrf9iay3nHFrcqIpm/uYOVb6Ann2NdmW0qFXFQp4l2g3Ztfh+Nr+Ry4+pWp4eU8OrzW1/x/A9W/4UjogjCD4w+HSO5bSNQBP/jlVJfgLojnI+MnhlT6HS9QH/tOtCS7KnAOffNV2u2OecV+jT4Py1ac0vvX+R8RHiXHvW0fuf8AmZz/AAD0wt8nxi8JH/esb9f/AGjTG+AFtjK/F7wWR/tQX4/9oVo/aW65oN02PvGsf9Ucv/ml96/yNVxHje0fu/4JnL+z2hXcvxe8BfRvtw/9t6pyfAedZNi/FDwExJxnzrxR+Zt62/tb/wB4/nTTclwQWNS+EMD0lL71/kWuI8X1ijxzVtHudF1e4sLh45TA5XzYwwVsHGQGAPbuAaoqMV6/4o0231vQXvI1H9oWwzIO8qAY3fUcZ/A+teVJD5V1sbleq18nnWT/AFCfuaxZ9HleZLGQ97SS3LFqp2DrgmtFYhgd/pUMEeTxyPSrwXC7QOPQkDNeEesWfD/iO78Ma2L6AF4X+SeDP+sX/EdQa9ssL621GyivbWQSwTLvRx3B/r6ivAZIc5GOa9F+GEGtpo2o3BjQaJHKsSyysQWuCMlIhj5iF+Z+gUbSTlgCAel2181o+6OOCUZVjHPEJULIwdGKtwSrBWGehA985txNI9zJcSyvJLIxd5HO5nYnJYk9SSSSfU0xpT3NN3Bh8xX/AIEdo/E84HvQBgeK/FcHhzQmn3K15JlbeI+v94+w/U/Q18/Xt5PdXklxPIZJpWLMzHJJPetzx3Pro8bXsHiG2NteQP5f2cHKouMrtPQqQQQw4IIPeuaTJbcetS2NIkjTj3qULzSLzViKLJFIBYVw2QOfepJ4cqCc5qzDDgDg1MYvlxjimIxmTFbngoD/AIWV4e4/5iVv/wCjBVN7cHOFrY8GW+34keHiRx/aVuf/AB8UDR7HI/3jnGWP865D4gHPgS4Gf+W0X8zXUsw7+p/nXK+PWB8DXA/6ax/1qiTxd/8AWYpy/WkkH778Kei5FZo0HKBjmn45FOSM5qVYjnAFMk9p8EOw+GWjKy4BFwy++Z25/StjeN4GepFYvhn918NfDwyc+RP/AOlElX/NJlX6irRLPEPFM0knjHVGckk3Lj/x6slRWp4lH/FVakfW5f8A9CNZi1HUvoPArWtvDHiO9sIr6z8P6rcWsufLnhs5XR8HBwwXBwQRxWaibiM19DeCfEev6P8ACbw3b6X4g1ixi8m4JitL+aFc/aX52qwFFmxXseFP4b8RRnEmg6ovrus5R/7LULaJq6nnSb9frbSf4V9KHxx40J/5HLxH/wCDW4/+Lpy+N/GwPy+NfEn/AINJ/wD4qnysLo+Zzpt+pw1hdL7GBx/SmGzukBdrWcKv3iYmAH144r6fHj/x1Gfl8b+JD/3E5v8A4quI+KvizxPrPgOK01XxNrN7bm9RjDc3kkiEhWwSpOCRQosLo8biALAgYrQgbaBhG29CVFUrTa4ZSeQxGTXsvwt8feI/DPha70jRvEF9YJ9rNy0EEu1W3Kq7sf8AAcV6OV4B47EKgpKLd9/I4sfi/qlF1eW9jx+7twf3h7jpWc21e4/Gvqif4u+OHGG8U6i3+8yn+a1Sf4p+MCctr1w3+8kZ/wDZa+llwZNf8vl+J4UeJr/8un9//APmI7Om5fzpp2f31/Ovpl/ih4rb72rs3+9BCf8A2SoT8SfEhHzX0bf71nbn/wBp1k+D5/8AP5fczRcR/wDTp/f/AMA+bMoTy6fnSkxj+NPzFfRzfELXmHNxaH66fan/ANpVUm8c63IctLZH/uHWv/xqpfCM1/y9X3f8EP8AWJval+P/AAD58BXP31/MU7Z3Br3DUfEd3q2nS6bqTWhtJxtkMVjbxsB67kjDcdcZ5rx7U9Ll0vVpbOUYCt8p6gj69+OR7V5WZZJUwMVPm5l+R6OAzRYqTi48r9b3/BFOM4kBr2HRyB4E8ON3Nk//AKUS15IsAJBBr1jTG2+BPDg9LJx/5MS14yPULbt8pHHFctH4hWz8c3+kXj4t5ZFaFyeI2KjI+h/Q/WugZ8qa8t8YH/isrsg91/8AQRRJ21COp6sXwcd+hprGKSGSC4iWaCVdksTHAdevXsQeQex5rjvCfiI3kK6beP8A6QgxE5/jHp9RXVBuKa1Ezj9V0uXRL5UDmazny1tORjcO6t6MOhH0PQimRyZHDc+wzXZTx2t7p0unXys1rKQSVGWicdJE9x6dxkemOFurS50jVG0+92l1AZJE5SZD911PcH/PIoAtqyebxjGR17c967e6YHQ/Dx/6hEI/8fkrz6J2Lhu5NdzI5Ph/QPbS4x/5EkoAZurz/wAYHPiOU+yf+giu73cVwfi7/kY5Pon/AKCKTGtzJhO08VpQycAZxWWhxjmrkT8ADj9KEBqpJn+I56ZIzmpl54WqUTDGM5HtVpfu4BxxVEkgPoe/0oHOcEcc03cBx0780obIBwfxoAU8A44HTmmkZHcnvx2p2B1OFpjEA4HB75HSgBCQDjbux3opATj71FAGuOWweMelPDc5HNR7jjmnBAPmA/DrQBKrcdjj1p6YYYYA+xNRg7iMDGOBkVKCSuxSOv8ACOtAEgJX6dODilVwCQpJ/GmEkAEjcCOpHSk3ZzkAfQdaALILhOm0dT607cCACCQOhPHNQJwMj0+tO3c5Yj8P8KALCkAcnDA4zjpTs4O1OGIOSKiX5227cjPIIzU4LMcdSD90jgUAUFOQD7VDqlhJqHhi+EKlpLYJclR/cB2sfw3A1JIPKleIkZU9vTtVvR9WuNH1221K2jhmaFjuhuF3RTIRteNx3RlJUj0PHIFfo0akMRR8pL80fHyhOlU03T/L/M8xnt5AjgqelPtYwVB7Gveb34deCvE9oNT8HeIbLS5JfmfQteuPIltz/djuCPLmT0YlGxjIzzXJS/Bjxdbzt9ifQpos8Aa5Z5H0/ecivlsZk1eNpQV/zPdpZpRek3Y4mGLIGAPeriQdCF4712UXwl8cDCjT9MYdfl1myP8A7Vq6vwl8ekcaJbOf9jVLM/8AtauD+z8Qt6b+5mv9oYb/AJ+L70cIIsDA7UoizjA6+td+PhD8RHB2+GGPst9akf8Ao2svXvBHifwnp0d94l0gabbSv5Ubz3Vv+8fGcKFkJPHJ4rOWDrR1cH9zLhjKE3aM0/mjmEiO4ELXTWkw/s63UHhUArnhcWpxGlzbszHACyBjn2rT0+T/AEcxn+A/oef8a9zhubpYmUHpdfqjz85gqlFSXRl+7t5L/SryzhyXkgYgDvjDY/IGvMjBIVxt7V6jZX0lhqUF9AEMkEgkUSDKtjsw7g9D7E12Enwj0zxmr6z8NrqG8jlHmTaDLMqX1ix5KBGI86MH7siZyMZCmvczfBrEuMk7PbyPMy7EvDqSaut/6/A8F00HYh+ldNaqOOcfia6e5+CPxM0+7ZrXwPr9xEW+7HYSl0/DbyPpVhPhl8SIVG7wB4oBGOulT/8AxFfF1cFWoycJR/U+ihjKVRcykjHt/rgemat7QH2gZP0zmtiHwD48BEf/AAhfiZmJGV/sm4B/9Aq5faFd+GYFm8QQG0vRzb6bI4M+7s8qgny0HXDYZjgYAyavC4GriKipxW/4eZFfG0qMHNu/6mI5ZHZD1Xg/hWL4pn2+FZ14+d0Xn8TWmZARyST6muV8Y3mLSCzU8sxkb+Q/rX6DmlZUsLN+Vvv0PlMBRdTEQ9b/AHanIyEGNhntWjZ/dAH5VjyMcYz1OK2LQjYv9K/Ma0ryPuYqyN+yC55zjuRzW9aKUI5KsORgf1NYNoQoU7TnpuJwPzrats5G8cnOQF6fUVmMvOMq4kVgAMgY/wA816LK534PGFUY/wCACvNyPkJYqxA4GRyPxr0GZsSsCTxjn8BQwOf8eNu+G2rDP8Mf/oxa+fZhgHNe+eOnz8OdTHtH/wCjBXgs44xUSKiTWcsttcxXNvI0csTB0dTgqR0Ir37wn4sj8SaEJn2pfQgLcxjjns49j+hrwK3XIrb0PVLvQtYi1GzOSnDxn7sinqp9jQhs+hLWaRLyOeKWSKSNg6SRnDIwOQwPYg8iuR+K/ha2XQZvGujQIltK3lapaRLhbS4cHbKq9oZSDjsjhk6FM7um6naanpEOo2L5hmGQD1U91PuDVmK/MEzrLAl1aTxNbXVpKfkuIX4eNvTOAQRyrKrDlRVCHR3xmghbsYYv/Ra1geOJS3w91RfVF/8AQ1rSRYo/3Vs0zQRgJE0+PMKKMKWxxuwBnHGaxvGx/wCLfalj+6nP/AxQI8JuOlXbRiuAO9Urj7v4irlmM4z1qVuO2h1sHiHWYLBIobiFljQBQ6AsQOnJqm3jzV0cq0ERI/2VH9KhhU7BtUkn0FZt9ZuH3bG/I16qzrHRioqq7I4HlmEk7umvuNb/AIT/AFT/AJ9oT+C/4Un/AAsDU+9rD+Q/wrmjEf7pH4Unln0P5Uf25j/+frD+ysH/AM+0dMPH+o97SL8hTh4/vh/y5x/kK5fyzj7p/Kk8tv7p/Kms+x6/5ev8Bf2ThP8An2jqh8Qr9JRIlnEGXpkf/XrnZb8zXLyrEULOWCjovPQe1VxGc9P0qVY8EcVhiMzxWIVq07o2o4GhQd6cbHRWzqyLggcdelXYwxToB3Hv9aybJlKqp4x3NdJoem6lrusWujaRbm4vrl9kSZCgnGSWY8KqgFmY8KoJPAriOkueG/C9x4m15rVJxbWVvH9pvr4rvW1hBALY/iYkhUT+JmA9SPT5ry3aC1sdPtfsWm2UfkWdpu3eUmdxLN/FI7ZZ3/iY+gUCJhpuj6HH4Z0KYTWUbia6vQpU6jcgEedg8iJQSsSnopLH5nOKxddnYY5yTigdyw7qE3FlXJC8ngk8AfjUbTbe9eO+OvF8uqXyWGnTsllayBw6HBkkH8f4dvz7123hHxSniTRt0zKt/AAJ0/vejgeh7+hpXCxc8W+G4/GOiJBDEp1i0XFk/Tz05JtyfXqY/Q5Xowx4RLBJbT+W6kc45GPwPvX0Ru561ynj3wwmsWc/iK0jxdoN2oRqPvjp9oHvnAcepDdzgaBM8phUE4rUghGOBVS3jKSmOThlOD7+9a0KLjPQdeaSQD0i4xjn2FS+TkYXPpU0SBuoHSpjGAOmT271QGe8K9uc1p+E4tvj7Qm2Ef8AEwgOf+BioWXJJUfkK0PCsZ/4TvRc42rfQnIPP3xSA7pn5PPc/wA65nxySfBU/wD11j/rXRE/Kfqf51zXjY58GT/9dU/rTYjyKT/XfhViBcgcVXk/1/XtV22XIH8qhFssRxjHTNTiL2AHanRr17VZRBnJAwKok9J0GQr4D0KP+7BN/wClElXoz+9X6isrQnEnhHTlHHk+dH/5ELf+zVohtpz6UxHjXiYEeJ9QBHP2h/8A0I1mRjPeuh8aWktv4qunZCEnPnIexB6/rmsOBc81D3KWxZhTkV6jo3izQLLwZo2m3F24uLaCRZVERIVmmdgM9+CK8zjGFH1qfd8hUjI6U0I9Kl8aeHV5F8//AH6NSWPizRb+/hs7S7aWaVgiIsTZY15DPCqvjGRW94Bt93xJ0dVGMzEf+ONTuwSR65vVgCp49RXJfETjwhEw/wCfpf8A0E1vQsyxLnso/lXN/EB8+EIlP/P0p/8AHTTEecWspS4OPWuk0y7ezu47qLGV7E/eHdTXKwHE55HWtm3k77uKqjVlSmpwdmtUKpTjOLhJXTO2bW7AvhbtPXBzkexpf7Stm6XKE/jXD31v58Of41/i6H8axyjK2CWyPc19N/rVW+1BHif2DS6SZ6gL6BjxOhP1p32uHH+uT868rIOOrfmaT5x/G4/4Eaf+tM/+ff4i/sKP8/4HqbXkI6Tp+dMN1ERxMn515fucH/WP/wB9GlDyAcSyf99Gl/rRL/n3+I1kUV9v8D003EJ4M0f/AH1Wb4iFvd6B5geJp7fABDDJTP8A7Kf0J9K4USS54lk/76NDPN3mk/76rOtxF7WnKnKnuu5pSyf2c4zU9jQtX81enPTFenWB/wCKJ0AelrIP/JiSvKLU7HwSeTmvUNPfPgvQv+veX/0okr5pHskxbg15r4vz/wAJXck9yp/8dFeikkjNedeLQf8AhJ7gn1X/ANBFKWwR3MaJ3jlWSNijqcqwPSvStA11NVswJSBdRj94v94f3hXmgq1Z3U9lepdW7lXQ5+tJaFPU9WZx9Kgu7O01qw/s67lWB1y1rdN0gc9m/wCmbHr6H5vXNPTtTi1OyWeM4PR0/umrajODirIONaO5sdRksr6F4bqB9kkb9VI/z/Wu5D7vDegH/qGr/wCjZaoatph1q0iMGP7Tt1C27H/lug6RMfUfwn/gPpU8BY+GND3ZBFjgrjpiaTigCXPHWuE8W/8AIwv/ALqfyFdtu4rifFeTrjE+i/yFJjRjL+dW4eTiqicfjVuEjHekgZehxx396tqSeOvOfrVSNh1BzU6ScZyff3qhE21QcfeIPPp+dLuPbBx+VMU8HnrUmQFI9OOlMQc4G7v+FNYgLz375pfujOMHrTWOARwT9ehoAbnHX9aKYWAJBGT3ooA2B1BJ+lTHJAweahwBwR+tSqcNx9KAHqcE5G7PWnlwGAycZ6Co97btzcfjTlbLdcE8cCgCQ7h179jThj046cGo1PXJwBTy3TaQKAJQpxjPGadjL4IJxzjOKiUAnCjIPQ9/wqQfMvygk0AODN1xgdM5qdWLY7qBz6/jUOF6bTwOtNEjnA3MR+ntQAl6hfa8YJkUfd4G4emfX/PeoLcq43IcgHB9j6H0pZWZpCoBIHJG7JrLu98bGaBzFKBjehwfofWvYy7NXhfcmrx/I8/GYFV/ejozpRdMECjpT1ucfwj8q4geJNQgcpNFDLjvjBP5VJ/wl0o62Kn8T/jX1EOIsK1dyt8meHLJ660UfxO3FyP7q/8AfIp4uf8AYT/vkVw6+MmU86ePzP8AjUg8aKDzp36n/GuiPEWF/wCfn5mTyjEfyfkduJ1PWOP/AL5Fct47ZDY6eQig75OgA7LVP/hN0H/MP/U1ma34gi1q3gQwPCYWJGASDnr/ACrkzPO8NXw06UJ3b/zRvgcsr0sRGpKNkv8AJmPFK0V5FIvVXBrsbK7MZExbcCMMo649v8+tcWPmdQuT8w7V0VozIiqxznpXxdOvKjVVWm9UfTVaUakHCWzOpSZXCurBlbkEdDV+CfZg8ZHTPauVWWaF91u+wk5ZSMqfw/rT18SxRHy7u3ZSP4oycGvssFn1Cf8AEfK/P/M+axOU1Y/Aro7aLXNRib93qN4gH924cY/I1oReMdcjXC6zqQ+l3IP/AGavPB4o0nu8o/4DTh4n0fvcOP8AgNepHN8L0nH70cUsurveL/E9Dk8b+IJYzG+u6oyHgqbyUg/hurDurrzs578/WuaHiXR/+fsj/gJpkninS0HyO8p9hj+dOWcYfl/iR+9Exy2rf4GbEtwkELSythQM9etef6revqGoPcMeDwo9qsalrf20kF8R/wDPNOc/U9/5VkOzSnAXav6mvk83zWNf3IPRfifRZdgHR9+a1GD95OMfdHStiz+U4yazokwRxitK1XByDg181e7uewzcs1LOM8+wrateCuXLEdfb8axbUBjk8D1xWvb5AO0Ar9cD8zVEmmGXyd8ayLkEb9wDdOnt/Ou3uSftUoHZsfpXA+Y5i/dHgjbn1z2rfufGvh77RM7SXqKXJBe0ZQRSAr+Njn4f6gD3MY/8fFeJTrhelep+JPEuj6t4Xu7GxuXeeTaVV4ygODk8nivMLhWC4ZcHIqZFIktlyK0YoyRVW1Tpkc1qQx4XPf2oQGx4X199C1BopmY2M5AlUc7D2cfTv6ivT0YSKGVlZSAQwOQQe/0rxposnv8AWur8K+I4rC2OnanOEgQEwzPnCeqn29KYHf52rkVz3jOXd4F1BfUJ/wChCrCeJNClTC6va/m3+FYvinUtOvfCl5bWN/DcTvt2xx53HByeo9KYjyW4HygH1Fet/Ba7trL+35ptB8PaufJtgqa1pkd8iZkbJUP90n1FeQy7iOQRyOor0z4Y3dpYWesveXlvbCQW6J50gTcQzk4z1wKhbj6HsEviHTWbD/Db4an6eGYV/k1M/tjQmHz/AAx+HD5/6gIH8pK5ltT0tuU1WxOf+m6/40n9oWJ+7qFmT7Tp/jVWBM6NtR8LyD958Kvh4f8Ad0mRP5TCoXl8GP8Af+E3gQ/7trcr/KesMXlqeReWp/7bJ/jTvtUBP/H1bn6TJ/jS5UF2a5j8BMPm+EPgo/T7cv8AK4qI2nw6J+b4P+FP+A3eoL/7cVni4ibpPD+Eq/40jTIORNF9PMX/ABp2QXZavrX4cQ6Rezw/CLw4k0dvI6N/aGoEBgpwSDPg4POK+eZ7jEgZYoUBYZ2KR/Wvc9SkDaBqG2RD/oso4Yf3T714I3zJhj3FJhr1N/Tl851SIO7sQqqilmYk4AAHJJJAA75r23TNJHgfRLjRXCtr96nlavMCG+zJkH7DGR6EAzMPvMBGPlRt2L4C8MSeC9GtvFd8AviG8jEmmW5xu06FhxduD0mcZESnlVJkPJjrSLZACrwOKFqBLuLNkHrXC+PfFBtIH0Sxk/fOMXDg/cH90f1/KtjxP4mXw/ppEZ3XsoxEv9z/AGj/AE//AFV43d3Ek8zSO5eVzlmPWhiRBI+47R+NXdH1S70XV4dQs2w8Z5U9HU9VPsaoqmMVKo7YqSz3fTNStNX0qLULN/3cg5UnlG7qfcVdjuZLeZZYSA6njI3A8YII7ggkEdwSK8e8La9LoOo/OWazmIE0Y7ejD3FeqCVXhSWNt6Ou5WXoQe9WmQcZ4z8LwWEqazpEZWwnbaIs5+zSYyYif7p5KHuPdTXP2zCQA7sY6+v0r1KOaNvNt7u3+02c6eVcW+dvmJnPB7MD8yt2I9Ca8/8AEWizeHNb2JL9otZVEsFwq4E8ROA2OzDlWXsQR6UWBDovu5Cg4xUxC84JJHbpVeDaxD5+XGevX6VcRSULFh649TTAhKZIJGD0yBx+VafhlAvjTSOf+XyLjufmqkApI4AGeSR0rR8Ohj4z0rGAftceMdevrSA6JpDjrzXOeMm3eEZx/wBNE/rW6T8o9MVz/i75vCU2Mf6xP60MEeVuP9I/Cr9quMVScf6Tj2rQtxxjrmpRTNCIADP4VaSPgkDOBnFQQADrnHp0q9GoLAgYXpn/AOtVCOl8OXqpp0li7AESCRO2dwwwH5LW0WyK4j5hnaSpHKkH9a39N1iO8cWtw6pdDoDwJfdff1FAjb+x6Hq1mdM8RWE1xaFt8VxaMq3No/QtGW+VgRjdG3BwCCpGay5vhBoDyb9K+KWhRRk8Ratp95bSL7HZHIv5Ma0gfL4PFMMhY9xQ0NMpR/B3A+T4n+AW/wB66u0/nb0p+D1zu+X4h/Dxh2/4m0q/zgq+JCOMmmmRj/EaVguZk/wZ1CTlfHnw9b3GuY/nEKt+HPhhqPh7xPa65ceLPBdzBZFpnitNbjklYBGGETALHngDk1Kztn7xpoJznNFg5iZCVhUN1Cj+Vcz48bPhiH/r4H/oJrolfJwSDXO+O1/4piEj/n4H/oJpiR5rGB5rdetd54V+HPi7xZoTaxoUOmS20c7WzC51W2tZN4UMcJLIpIww5HFcNCM3DD3r1TwnbQyfDmIPGjY1OfG5Qf8AllFUpXKbLQ+C3xI8s7dCsG/3NasGP/o6s24+B/xOZzs8Kls/3dQtG/lNWw0VsgwIIf8Av2P8KheG3J/494f+/Y/wp2Fcw3+BvxVX/mTbtv8Acngb+UlRt8EfizjI8Bau3+4it/Jq3DBb97eL/vgUhihA4hQfRcUrBc55/gv8V0HPw88Qkf7NoW/lVSX4U/EyE4k+H/iRSP8ApwkP9K6wBV+6oB9iRSFiBw7j/gbf40WC5xrfDX4hp9/wJ4kH/cOl/wDiap33g3xbpdk95qfhjWLK2j+/Nc2kkSL6ZZgBXf8AnTjgXM4+krf41ieLpJn8MKsk80i+epCvIzDODzgmnYLnCquGBJr0vTD/AMURoXH/ACwm/wDR715nbvk7COhNemaaf+KK0T/rjNx/23ehAyUmvPvFvPiOc4/u/wAq79jxiuC8Wj/ioJT/ALv8qJbBHcwlFTBSajQc1ZQfL/jUobZa0y/l029E0fKHh09RXd291Fc2qzwNuRhxz09q892Ej69q0dI1F9Pudj5MDn5h6e9UhbnabiD1/KrF3eteeUZIkV0Qq7r/AMtGLFi5HYnPOOD17mqYdJI1dGDK3IIpCfamSS54rjPFP/IZc/7v8hXX5wtcd4nJOrNn0X+QpMpGOtWYieo4quDxVmIfKD+gpAy5EWPrirKZ25wcA8mqsePXn2FWQ2VGc8dAapCJVOGGeB25qQFQee+OB2qEE9Bj2FSLnsxHuOtMQoI3A8dPrSOADk46Y5NL83OOD0GP8KjYnvznjHpQA3CjhhzRSZ/CigDbzlsj8qTODnrTR6cUZyeCBQBIGOcZBHSpFYdeRz2qFeOQKlTLMQcAH8KAJGyRk59qci8DnnrkU1TtO7OQOMVKGOQVGB1NACjIxzwe4qRcFgM8+9NweOxB554pwC8ZUn8eKAHDAOA2T6Z6/jTWDdTgjHbNLuwCPlAPcikZWG5gwZe+09PxpgVZWbHDEAe3IqhcY2EDHFXpOR90/n1qlOCwP3eevtSAwr2IFyQKoEc81tzRDnjJPJrPlgw3ApWGmUyppNvGanKN3FN8ts8jmkMi2e1GypghPal2H0oAZGg3itS1kwADyBVFEJbpVy2BDcjIzTQmaYKlOV6Csu+iDEsPzrUBOznFV5YgRyxyabEYJXt0pm2r00BDHg/jVYoR1BFSURbaPL5zT9vtS7fagCPYM04Lz7U/b7U4Rk9qACNc9BWlax4IyfwNVooDu6fhWlBFtwf5imhM0bVBwQW9jgHH0rRgYoVGDv8A7vcVStgCQMZzzxVxU+TaQPvYHc5qhFpZHYBiFUYIGQT/APWpsxDWcsTEt5iFTk9M1HhwCRuOOuP88U2ZvkYEjJ469B70gOHurJFnYbBjOOlVPIAYbVH1revYyzHHPPWs7y/m7VNirj7ZBj1xWnFGMAgHPpiqEKkHArTgXOe3HPamIkWEDkjp2NQTp06Y9MVo7Btywz7DFQyIAhG3knBNAHO3dvgl0yvsOKosjE8u/wD30a6CeEkH2HSsuePB+7ilYZR2AtksSfc1qWyqygOit6AjNU/LxjPNXrfgDjIoQDL23G3zIvk7FVOBWaRKGP71x+Nbco3xkDp0rPkixnihoEVP3o6Sv+dJ++/56v8AnVgp+VN288UgIQ9wD/r3pRLcg/69/wBKk2/5NG0UAAur1WDC6dSOhGKiYSSvukbJJyeAM/lU20elKB60WAvxu90zPPPO8zcs7SElj7k9aqPPfwPtEw/ECrEB29BTblMtu5/GmBSmuLqcr5zqxUYBKjioBHgkkknvVkocnim7OKQyILU0cfenxxAkEjiriRAHAxQkIiSL1q4uoarbwqlvfzxogwqByFA/A01Y8HpTmUAf0zxTARvE+uBCv2x8+7t/jTJPFOv3GnfYLi6E1uJPNWOUbwj4wSpPKkjg464GegqtNECxOOag2c+9IEbGj3bSlo5UVST8oXOB61vrtVTgk4/h9T7VydmTFMHHBrpbe4zGBtbefvMDg1SEy3wI92SOR24/DNLb3s1lqCXUJWOWF/MifaG2EdDg9aY43kMXy3oORj0/zzTSgVclSDnvTApahr3iGyiTbqBnQ9yig/jxWRdeKNTvrJrS8AlibkjhSCOhyBW1fxRyWpiByADzmuVmi2ScCpGVPL3T7sEDGME5q7bgA55qDGGNWoByP50kBpRgdeDk4xVxNycr9cjjFU4CQvAzV1MkcjPsKoRL155yR0xUU8O+Ej7w4xxyD61YVAG5G4AcDrk++KjfLIy4AUZ6nv8AT1oGUR4m1nTmELTGeJeB5mG/n/jVqPx24/1tmM/7K/8A2VZl9EHycfgO1ZDpgnilqB1p8frn/jy4+h/+Kpf+E/i/58v0P+NcYRxTSoJpXY7I7X/hPoD1s/0b/Gj/AIT22P8Ay5/+hVxJSjbii7CyO3Hjy27Ww/8AHqo614ptdY0gWRHklZPMDfMQTjGOnFctgDtRtHcUXYWHQjM7MOmeK7XRvFEOleF49Oe1mlYXUtwzqwC4ZEUDoeflJrjYhhs4q8jcdKEJnVnxtp5PzW7r/wBtR/hSf8Jnph6xSD/tov8AhXE3EWHLDnvVbHFO4WO/HjDSjyRL/wB9LS/8JZpB/jk/Na8/K+gpNo6YpXA9C/4SrSf78n/jv+NJ/wAJPpJ/jl/Jf8a8+Kj0pNg9BRcdkeiL4k0nP+tk/wC+R/jWfr+q2eoaIYLSUs6uH2sNvHtzya4zYuOgo2Lx8oNHMKyHwN+93Z713trrmmweGtJtHuf30UUnmKqk7N0rMAffHP41wSfK3A4qztDxYIz6cUIGdwNa0xv+Xlv+/Zrk/E8iXGqm4hJaN9u1sdcDFZbJim7enJx6ZobBaAg596sxrkc1Eo9BViMDGRn8qaAeBj/69IRxUir3NO28ZPNMRd0nVDayC2mJMLHCn+6a3f7Qsv8An7h/76rkXQd/5VVlDq3yyOufekB3JvrIj/j7h/76rl/EjJJfiSNwyMBhlOQcVk7ps/61/wA6QtIyhWkZhnOCaTY0KOnSrMWQOCarrViLIFNAW4844NTqOfT61Cg46danXA67T+HWmIkHyn6dOOtOUkjpnP60wHOB93j8qeNvt7GmIeM5GcHPYetRsOn1p5IPQY7DvUbnAAz27CgBhwTk5NFHJ6nn60UAbHUAClCZIJOO1ImAMcCpFzjBFACDk/SpVz5eOQBz9abt7Fe/Ge9OY/MMDn1NADwrZ+Y/TNPDnIwMVFxtBbqe3TFPXOAV59zQBMGwrHccUqvkjGeO+cfnUQILYOM9KcTsPQfiev0FAyQMOOuMcZOaaxXaGz34I6GkXHfHqfehipwOgPtnFAiKQqfugn0zVaRQ2TVpx6H34quUbqcEHuaYijKm5uOnrVV4sk/zrUkUYAJ49emagkXGQDjPX0pDMx4Pb/GkEOW6fnV8w4APTnnmmbMtnGe9FguVPJH4igwAD7v61eMYB6ZPfIpuwMMAD1osBVjh56Yq0kQB6Hj9DU0UZz7j1p23qMdPTtTFcFXdwScih0BGCcnpUyw4AY9COlIwIA+8eKBlCWMHkiqzW6lj0J9BWk0ZJ6c0+zhj/te1E0aSRefHvVx8rDeMg+xGQfbNOEHKSiuopS5U2ZBtSCco2B7UfZeSdh/KvcpL/wAAyzOv/Cu/BLfMeImuE7+1xULx+BH+dvhl4e24zujvL1Rj1yJ8V9J/qnjnquV/M8NcQ4XrdfL/AIJ4mbUDkqR6cVKkAHJGMV7Qlt8PJdqt8OtJxkcJq96v/tavF9c1BIfEt8tlZw2lqty6xwRlnEabsBQzEk8dycmuDH5JiMDBTrWs+zudmDzSli5OFO90SpFjkZHPJq3EhKk4Ix6VXgKy4cdCOlX03IoIwDjrjivJSPQbJ4xtAwck/wAPpV6OPeQS3fBxj+XrXp//AAjvw3L7P+Ec8TZXAYxa8vJxzgG3PFTnRPhhGnyaL4wjfGP+QzA387avov8AVTM/+fX4x/zPD/1jwP8AP+D/AMjzJ7cohyCAMHqOlU5EwmzPyjnGMA+4rp/H0ng/QtBt7jRdP8QtdTT+WRqN/C8W0Lk8RxKSenfFcbp2pf2lE0jRKhDEbQSwrycZgK2Dn7OurPsephcXTxUPaUndFa5txzgDmqDWwrckjJbcdpI5OaqNGAeDz781xWOkz4oMNtwM/wAqvwxlQMAE+hFdd4c+HV9q+mQ63qeoWuiaRKx8m6uUaWS5wcN5EK/NIAcguSqZ43E5FdZH4E+H3k+WfFHiknvKulWwX67fN3Y/GvTwuTY3FQ9pRptrv/w55+IzXC4eXJVmkzy/J2Zyc44HXimSIBgDODyK7vWPhu9vZTX3hnxBBrlvCu+WH7O1tcxL3ZoiSSPVkLAd8Vw74DFSCWAxj0rDE5fiML/GhY2w+No4j+FK5TmjBU8Y/Ws6W2JOWHJGcelarY4zgngZHFQyIMM2CQOcCuOx1GT9l5yD07VNDB1wT6V32pfDldO8HyeIrjxfoTpHbJctZpHcmb5guE/1e0t8wB+bHB5rireeGWVhCxYr7Fev1ror4OtQs6sHG/fQwo4qlXv7KV7dhvlDlc4NVZ4PmIArpdA0C48QaqdPt7uwtCsTTGa+lMUYAxxuCscnPAxVbxXo6+F9TSxu9V0u7laIS50+Z5lVScAElFweOlJYWq6ftVF8ve2n3lPEU1P2fMubt1OaNs3XmmG3bBrTGwoGUg5700opGB1rnsbXMswnNN8ps8VuWOl3Gpara6faLG1xcyrDEHkWNNzHAyzEBR7k4Fb+vfDbxR4Y0r+1NWt7BbQyeT5ltqNvc4bBIBEbsRnBwTwa1p4epUV4RbXkjOdenB2lJJ+pwwhb0pwjINXFRX2lG3A85FbGgeFPEHii5uIvD+lS3z2yK8wjeNNgJwD87DOSD0zURg5PlS1Lc4xV27Iw4kIOD1qWSLK45z61p6vo2oeHtWfTdbtvsV6m3dBJIhYbhkZ2seo5qsVzjj8D605QlB2krCjOMleLujKeAg0zysDkE1pyRg8+p7CojED1/SosVcrxpwMircajdzmnW9vJNcxwQxvLLIcJFEpd3PsoyT+Arql+HPj5bP7WPAnijyQMmT+yrjGP++Kai3sTKaW7OZWPkA9fakMe4+mOtWXHlXDW80bRSr8rRyqVZT6FTyKeUwvoueKbi1oxp3MySL5aqmDB471sPGRzgk9s+lV5EAPPFTYdyjGrhhgc1r2pyAOM1TCIg3u6oo7sQBWhZmKUqYnjdgeqkN/LpTSE2aqAjARVBIzgf54pCjgDPPGdrd6akZwAflxzgck05vKXd5YYnGTx29etAFOX51bHHHJGDj6VgXUPzkgd/wAq6CQ/e5B7HaOnfOazpIwzd+eaQzE8s49amhXAyattEA2CKFh64UmiwXJ4OG6jP8qvJwwI4OOgGRVOKPb90H8OatqhGAcjHYCmK5YUEoQW7ck9xUToxbao69z3+tKu7G4qfXnpT9ispyMdjQMzJ4uMZzyetZU8GW4zW7Mu7GB+HWqcsQIOBjHGe5pWC5hsjDgj8qjKnOcVqNBuHIx26VG0GOtKw7mftJpNuOtXjBxyBTDD/kUWAqY54FGParJiGelIYvp+FFgI0HOeasoCB6GmJHhuelTYxgHFCQEcylxnNU2Qq3FaO0HtUDw8k0WAp7fWkxzVkxEHpTfL7Y4pWAg2+9GPlqbyzR5Y9M0AQ45ox8tS7PajbxyKAIwMGrCAjNMCcYNSBcH1poCN15qMirRXK8VG8R9aLAQrnNWo+nPPtUQTGMVMikYosBOo4GR704rkf1oTGDxwKfgYOVpiIWX0FQSJkEc9elW2UdTjFRuvODQFzPZCCabgg9KtugyDUJQ+lIZF0OKsx8YzmoQpyamjxx/OhAWUPrmrC+34VWQj1qypBGcjIpkkgwDhjwPSlDBWzklh09qYDt68duaeMg4x+fWmAqhz0bn1zUe3Lcnv+dSZGD3xxxTC3zNjFABgZ5J/KimkgHn9KKANdTlg34U8McZBBpgxn5uvtTlxzj8BQBKH3Z4zj1pNwIOTn6VGWJJy35Uqr8pY9/SgCZdvJU8/pT1bJ2nnPByagAUnCnnH508k4CgjPc4oAnOVGeMfXkUgOR8w3cdzimIWPUDPqKlwo5zjuAe9ACdOBnB70oYcA5HPfrTWOD0GOpx1NBDj7oB9Mc4oA6Wy8M6beadBcT+LLG0aVA5gksbmQpnsWQYJ+lPbwVYM5KePNB6cbrO8XH/kM1yUqkk5uJ4yB/BMw/AAGsaafUIZWC6peqO370nFezHEZbypSpSv11PKnh8a5Nxqq3ov8j0RvAKP83/Cd+FWz2Iu1/nDUb/D6Rh8vjHwk31uZ1/nDXmzavrMZ+XWbzj/AG6B4i8QocLrNz+OD/Sr9tlT3hP70T7DMFtUi/l/wD0N/h5qJI8vxF4Qcjp/xNduf++oxSD4ba//AAan4UfP93XoB/PFef8A/CUeJB/zF5Tj1VT/AEo/4SnxHnJ1Hd9YlP8ASlz5S+lT/wAl/wAyuTMV1h+J6B/wrXxQTiJvD78/wa9aH+bij/hWXjEnC6fp8p9I9Ws2/wDatcCPFniED/j7hP8AvQLTv+Eu17u9m31t1otlL+1NfKI7Zh2h+J6Cnwu8fFtyeGmk/wBy+tW/lLTh8LPiCq5Pg++PHVJYG/lJXnq+MdbU/wCrsD9bcVMvjbWl4+y6cfrDj+tHJlT/AOXkv/Af+CJvMP5Y/ezux8N/Hq8f8IbrDD0WFW/kxrm72B7G/lsL2M29xG5je3dhvRu4Iz1rOTx5q6OGGn6fkHPCsP61zxuZZ9VNwyKjPKZDtPQk5OK5sVDAxj+4m5PzVjowzxUpP20Ul5HVmMgBcEjsDTCgJI4+vrRCzSR5J7dRTypIycknpxXnHaY+pWUbQmURIHX0AzXoUDRj4WIhH/MKOf8AviuPuEDQEYyPWumnJi+HxXHA03H/AI5X13CUuSWIf9xnz2fx51RX948kkBWRQpIHsalVS2CST9TTZBmVasQx5YelfI1PiaPo1sjY09yAAc4Poa2lQMmf4QMCse0Xbt4+prZgG5MADqOpwTzRHczlsdl8Rrny/CbeTO0Ti7j+ZHKEcHuK8cbV9VDn/icXeM/8/Lf417jfa7a6Fd/b7qaKFfNMatLAswyQf4WVh0zzilk+J+jSxhZNT0Rv9/S7c/8AtGv0riLASxmJU414wskrN2Z8VkmLWGw/K6Mp3e6Vzw1ry/ukCz6hcTKDkLJKXAPrgmtXRJmjDIW6nJ461q/ELXrXWdVt5dPm05oUtgp+xW0cA3biTkIq5PTmue04kMDzzX5/jqLoVnTc+e3W918j7DC1FVpKajy36HXCUvjHXqOc4q5pFhDqevWljcg/Z5JN8xU4YxqNzjPbIBH41l28hVMgnOMZzXSeGQia3uJAbyJCBnntWmWUI4jF0qU9nJJ+l9TLMK0qOGqVI7pO33Gp468bXOl2yTKkRvbgCK3j2/u7eJAAAq9AqjCqvT9c+Wnxv4re7Mya9eLz0DDH5YxWx8TnaTxDag/dW0BH4u2a4eD7o4r3eJc0xMMW6FKbjCOiSdui7Hl5Jl1CWFVWpBSlLVtq/wCZ2k/xD1i78PyWMyILpjtN5D8jFCPmXA6E8cjtkVz2mXFwt+zM7FWGNpJwKhjhY84/KrFuhjkB5FfP4vMcTjOX6xNytoexh8HRw11Rja50sPlFdw/IVIY1aJieMg8VVtnJhHA49OtTyE+UcE5AIA9sVyHQd/4xZl+Gd6B0+xwj9ErxaxuzFqZHYgAg9694kgsdT0VdO1KOeS0khiWVIJBG7KFU4DEEA8dcGsn/AIQj4ZiQsdB8TK395NZjP84K/ReJMqxeNnTnh43XKuq8z4fh/MMPhKU4VnZuV/wRheEZT/bErRcA2zdPqtcz8RHc+LV3En/RI+v/AAKvVLXRfB+kxPNosHiCK5ZfLxf3UM0QUkE/djVs8DHNeX/Ekr/wli7f+fSP+tcuIwdXCZH7Oto+c7MNiqeJzXnp6rlMfTpPMs0VuSBV5VHQL17Vi6e5AUVuQfMRxz7nFfBn1jNjw6FHizTDjI+1R9uOteiztbXFvNa3UPm206GOZFwCyn0PqDgg9iBXnOjKU8Uabkkn7SnQ8da1/FWtSaJNpGoIpeMXEiSoP44yoyPrxke4r77hfFQw2ArVKnw8yv6Oy/U+Oz7DTxGMpwhvbT1V3+hx+raVcaB4hksZ23wsQ0cyj5XU8hh6Ajt2II7V23gSKFYtUJUNlYPvAH+Jq0ta0q08R+HFNuRNKE860kX/AJaKeSg+vUejD3NYHga5dotVif76CAE+vLYNOjlX9n5xRqR1hK7X/gLFVzF43LKkZaTjZP8A8CWpynxAkUePtQeNQuGjxtGP4FpbWbzoQxOdw9ar+OefGmok92T/ANBFQ6c+IwDz6V8pnUr46q/7z/Nn0uWq2EpL+6vyRpEHnkAe9WNL0m51rWbXSrFV+0XUgiQyHaq56sx7KoBYn0BqJMkYP6V0nhEGDWZ7kHBS1cKR23YQ/ozfnWGX4X61iYUL25nb/MvG4h4ehOqt0vx6Hcr4h0rwLoUlp4cuW0qwQBJ9TVdl7qLf3ncfMqnnbChCqMZ3HJrk/wDhcdmt18lzrinP+vErZ+v381ynxLvnkv7OzQkJHCZSB/eY4z+Qrh4hnrX1GaZ3PLKzwWBjGMY+V2/X+rnh4LKIY6ksTipNyl52sfRUviSDxpoIGuTRazAy7YL+dd9zbn2c/Myjuj59sHBry67xZ6zLYTAjymKgZzgjsCeoI5B9Kl+H106X17ZZ/dvCJsejKwGfyP6CofHuLfX4p04aSBXP1UkfyArTMXSx+VxxiilLrbvt+P6kYBTwmPlhea8baCEgEY+vrUTrufHBz6+tQW9wJ0Vs4yKuooJyeB05NfDH1J0/w4v7/RfGEuoadcm3uVsp1EgVWwDtyMMCP0qv8W/Fmv6rq2mnUdUmnEduxVdqIv8ArPRFAPQdaTws5TWbg9/skn0HKVgfEUltSsic/wDHu3/odfYUadNZDKpyrm5t+u66nzkpTebqLfu22+TJbG9WWLzGAy3J5q8r5iyTuB5PH/1q5nSJsQhcrkc8mt+OYFc9s9B0Br5A+jEkUFsfKB1B7D2qrKCTwAO+P6VaY56OGwMk4x+lMdVyAcdBzQA7RPDt/wCI9ej0rT/KRnVpJJ522RW8SjLyyN/CijknGTwACSBXoNnbeB/Dg2Wfh2y1ySMfPqniFWZXPqlsGEca+gcu3qc8DE8OSiz8P30kZw95Mtu7dzHGA+36FypP+6K4HxvrEl5rUlgsh8i3OwKOhbHzMfU9q+swmCw2BwKx+JjzyltHp/Wh89XxFbGYl4Wi+VR3Z7H/AMJV4ZvD5B8K+Abz/plDpscTfg0TKw/A1zGv6Ho9xZy6l4fhnsXjBebT5pTMoXu0bnkqO4PI68jJHjSoSQy8EHgjivWfCOsyX3h1HuH8y5t5PJdz1cYyCfwOD9K68txeDzacsPVoKDtpb+tH1ObG4XEZclXp1XJX1v8A1Ywo3BUgk5/uk0pY4BCn3Iz/AJ/Cs+9IsvFtxac+UrlUyeg6r+hxVzeSRyxB6EjoPavkMVQ9hWlS7Ox9LQqe1pxn3Q1lwhLffPv0qCdFRDI2FAHJJ7VYY7jxkmt7wgkcXiRdSmhjn/s+I3SRyLuRpQQsW4HggOwbHfZjpSw2HliKsaMN27CxFeNCnKpLZF7TfAOmWNrHeeNdSvLOaRRJHounIrXm0jKtM7/JbgjBCkM+CCVXIqzNpfgNwUt/B+qBOzza5K0n/jsYX9K5nxlr93pcf7q4eS9u2aV55Dufk/M5J6sxJ5PvXAC/vZZDJJe3Bc858xs/zr6Ou8uyufsJ0/aTW7e39fL5nj0o4vHQ9qp8kXta/wClj0nUPCuh3BJ0e7vLCToIb8ieM+3mIAw/FTXFzRtDcyW8jIXjYq2xw4/AjrUcHiPW4rCa0NyZkkXaHk5dPo3Wsy2JSUknk9a8rM8Rgaqi8LTcX1/rX8LHfgaGJpOSrz5l0/4f/O5pkcZxmk28HgZPSnRlW+npT8cfKv4E15B6B3Fl4a8A3ulw3Sax4pRnT5l+yWrBHxyM7wcA+3SuHmhktNSmsp1w8bEfX3rZ8PXxtr/7NMQIZyBk/wAL9j+PT8qt+L7DzbBdRgUCa34k907H8Dx9D7V9O8Bh8XgPrGHjacd1d/Pf7zw44qrh8X7Gs7xlt/X4HPw2l1e3kFpZRNPPM6xRRr/G7HAH5966+98H+FbO3mkm8aXWIQd7Jo5ZCR12t5vIzkA4GeDjml8FwLZeH5PEc4K3NyHtNPU9VGMTT/gD5an1Zz/DXM+L9VAmGm25G2M5kx0Ldl/D+dZ4XL6FLBSxmKV7/Cr2/r/JF1sVVq4lYei7W3en6p7fmY5eKSV1iLFVOAXGDj3FG0//AK6o25KtnPJrSQhgCcAY61843d3PZtYj2/8A66TbVjbk/wCFIU7Hj8KQyuVo2YHtU+wd/wBKQKPUf4UAR7MfWlC9xx9KkA46/nTtozjj86YhgUbcc0vlg9afgZ607GB83XvmgRBsABAGTT1QZ6U8AZ6fjTguMc0ANA4znoKdgDgn/wCtR7gH60DBPzYNMBGHcYI96RgevXNPA56H/wCtTSPmOP50gISnGT+GKiKYPtVor82cfhTCvU5FAFbZzQFxU5XPPHNG0AZHX0oGNQDIB/WrCcd+1Rqpz92njOOtAiQnkZxzTlwe/wCdMC846n0qRcjkDHPGBTAUk8DlfQelM7D+p6U4c4yCecACozzxnNADvlPUc/Wioyy565oouM2QQDzzSbwc5xj3o4Ue4pFx3xSESLuwCRj0pQRnAyD2zTdxLcHFKpOcfzpgSrgIR1pykZzgY9aj3cD19u9OTIYg5FICXIKgdfQkU9WODuPHYjvUQ4IUcfU08kYA+Uf4UwHDIJB4IHANMUFiSwBx79adwQMDIPcHNBO0begH8OKAIJmwNmOffmsa855xj2rXkBZchs56Y4z7VRuLfnnH0oGYrqc571GVrSaAAnjiozCCelTYZQ28YxSbT6VoeSCOlN8gZ4FFgKO3JxSbTjpV7yFPG2j7Pz0oApbT0/KgKcVeNsMkY96PswzwDiiwFILz0NSIo3g1Z+y/nThb4b0+tFgNG0cGPBzkdjV8HcOF46k9KzbVCpx+ea1YVB5IAFUiRkse6Mp/Kuh1MbfA04HbTwP/ABwVjMgK5KnJ6e9Q6pqmpHRZIVeF4TGIWjMWCFxjg59q9/I8xo4NVlVv70bKx5WZYOpiHTcPsu7OEI/0hPxrUt4xgHoPeqKRF7gEgDFa9uvyjivBk05No9ZbFy3jGBkf/XrQgTDAkDkj+dVrcEcHBOcVdQAFW4yD0H1px0epMtUdN4u0bVvEFgthomm3OoXQufM8m3TcwUKcn6c1wx+FvxJQ5PgjXm/3bRm/lW5feMby0l3z6VBIjk/cmPH5iqo+ICKMjRWH+7MB/Svss4rZZmdf2zxDj5cr/wAj5rLqePwVL2SpJr1X+Zh6n4L8WaNai61nwtrGnwFgglu7Ro13HoMkYz7VBZQAgYH1rR1/xemu6RHafYZ4WSUSZaUOOhGMfjWbpLHBHIyeBXy+No4elPlw8+dd7W/A97C1K04XrR5X2OgtsptAIGeoxnFaOmXX2PWoLiQbUOVf/dPGazYRxkYB7n0q6nzDlieBjpWWHrSoVY1Ybxaf3F1qUatOVOWzVvvNjxN4TvfE0cLaZC1xfwgqLdOWmQ84QfxMOuByQeM15bcafc6ZfG0voJIJgcbJFKn8j/KvRofFL6TAIbyB7i3U/K8ZHmRDsOfvAdu4roI/jC4t8HxTqfTAEqM7j6MwJ/WvsMfTy/OLV6dZU5vdS0/4f5HzuDqYzLk6M6bnFbNf1+ZwkfhDX4PCT+IrrSprbT1ZFD3GI3fdnDLGfmKcfextzgZOayliBw6nIPeug1v4leetwlik1xNcKUlubr5ywPXgk5/4Ea5TT7yZ7siQhVPYfzr5vMcPhKHLDD1OeXV20+R7OCrYmreVaHKunf5m1bqBjeBgccirygFXDd1JAqOAKAH4Pue9SyKxQhAdxB7da81Hcdf4xYx/D+/MbFSIIgCDgj7leL/2hqCyMq390P8Ats3+NeneKdf0qfwnfWEV/E87oiqmCC2CucZHPQ15Yqh7liMV9ZxXi4Va1OVGd7RS0fm+x87w5hpU6M41Y297qvJdzr/AN5ezeIbkXF1cSqtsWAkkZgDuUdCah8fsz+KRn/n0j/rU3gyW1sdWuZrm4igVrYrukbaCdy8fpVHxrcw3fiMzW88c0f2dFDRsGHAOeRS9pfI0nK75u+prGnbNHJKy5f8AIzLAcCty35xjGfpWLYr8oPtW3bqpIyMjFfJo95mppBP/AAk+m5Xpcpz+NTfEQD+xdPH/AE3f/wBBpmj4Gv2RPIE6ck9Oah+IM+/TrBVYMBK/Q5/hr63K5KOT4m/df+2nz2Mi3mVH0f6kfgHxI4H9gXEhAyZLVifunqUH8x75rtbSyig1a/1CIIq3ixGRAQNsisxJA9DnPsc+1eLWEb+cksbMjowZWXqpHQ17FpOppq2kpcqoE6/JOi/wv6/Q9R/9avS4XzD63COGrv3qesfTa3yv93ocGf4L2M3WpbT0l63v+Nvv9Tzvx0R/wmV9j1T/ANBFZ9icAAVb8Zlj4wvif7yf+giq9kowMmvk86d8dV/xP82fSZcrYWmvJfkjYt2Bz16cZrf8NsV1WaI8GWEge+CDWFCvIXj3rQtZ2tLlLiLaHQ5Xd39j7HpWWW4lYbFU60tk9fTqPG0HXoTprdr8ehR+Itoyana3WMpJBtz7q3I/UVyVvFuPFetSHSvEFmIb6B57bOWWNwksLYxkEgjOOxGCPzqCP4c+DImE8XjXV44zybdtEV5F9gwnCn68V9Dn2UVcRiPrOFXNGWuh5GV5lCjRVCv7somJ4ItHS/vLoqQqW4jz7s4wPyVvyrN+IFwH1uKLPMdsM/ixNd5f3miaRpS2+nQzWmmwkuXuHDz3EhGC7kAAsQAAq/Ko4GeSfItWvpNW1qa7cYMjZC/3VHAH5U8wX1DKoYSb9+Tu12/rT8QwS+tY+WJS91Ky/r7y7pkhEag9hW8kmVyfToR0rnLHKrya2bfqDjNfHI+iZ0nhcMdZncjA+ySY9OqVifEUgahZD/p3b/0Ot7wyFTUrlv8Ap0kyf+BJTdf8KXHim6ilg1nR7AQxmMjUJ2iLEtn5cK2RX22GpyqZDKFNXblsvVHzNSUYZspSdlb9GcLpjgEd66KEEDOSSBwV4NaFn8L9TgYOvirwe+P+ooV/mlR6rpp8PyQQXmp6XNJOMothd+fxnHJAAHPqa+VlgcTCPPOm0l3R70cVRlLljJNjNhUZIKk9OaiYkjanA6Hvx61KCrDLLx0A/pTSxfB27R2+v4Vym5uaSCdGC5OEnf8AUL/hXmXiONo/Fd8HHPnuf1zXoOl3ixSPasQFkI2nPG8f4j+VZ3iDwle69qQuNIEUl4wAa3eRYzIQMZQsQCcds544zX2Nek8dk1P2CvKG6/r5M+doTWEzCftdFLZ+uv8AmcLAoY8iu+8GWzRaReP/AAtcIB+CHP8AMVU0/wCF3j1pAtx4WvrKL+K6v9trAg9WlchQPz/Guoli07QrGPTrO9W6t7VWkuL1VKJPIeXdAeQgwqrnBIXJAzgcXDGGmsX7WaajFPX5WOjOa8ZUPZwd22v8zz/xVOF8YXBU8qyZ/wC+RVq0m8xBnqexPFc9qN01/rM12RjzHL/T0H5VpWL4AzzXi5hWVbE1Jx2bf5nqYWl7OjCD3SRspyTjnntW/wCH3UR3yrnJjj/IOc/0rnofmUfLk1paZctBekuVWOVNh7Y5BH6j9a6skrRo42nOW17ferfqcuaUnVw04r1+5pmB49Zj4hgB6fZ1x/301P8ABWkaNqN1ff2zZXd3HHArRrbXPkEMXAyTtbIx2xWr4q0O51eCK4sYmmuYQVMSDLOuc8DuRzx71yFqwiLwzSeS33WVm2EfUcV15tT+r5k6teHNB6rz0/RmOBl7bBKnSlaS09Nf1PSV8L+BRHzpevxk/wDUTjP84a4DxHaWFj4pmtdMiuI7Zdu0XEokfO0E5IAHU+lbfhFZ1sr6ZmkeMzIqSNkqeGzg9D2rC8TOW8V3GeuV/wDQRW+Z08NPL4YijSUHJ/5/5GeBdaOLlSqTckl/kRwZAwf0q2gBU5HNVbdsoBn8RV5FJUAV8ue2I6gqTz/Wuo0q9/tXSmjnOZUUxS5/iBGAfxH61zgUnpznjpzWv4bhAvbtioytuSPY71/xNe7w/iJU8Wqa+GWjR5ebUYzoOb3jsaXiLU1sNNSeCJYY4YktLK3ByEVRxz36sxPcsa8vdmmlMjsWJPU9z3NdR42kY3dquTgQtx/wKuYQU+IcS5Yj2EdIw0SHlFFRo+0e8h6cMMVoQkkc4/GqcaAkVehXHFeAj1Cwi54GB9a1/D2kWWra/HZahd3NrblJHaW2iWaQbVJGFJUHJ96yowA3AFTBiASGKsf7pI/lWtGUIzTmrq+q7mVVScWoOz6M7I+CfCRHHizWUP8At6NG38p6hfwT4bwdni+9P+/opH8pq4S6NzFITFd3AU9MSGqv23UV6X91/wB/DXsfXMt/58P/AMCPOWFxv/P78F/kegnwNouMr4zVf+umkTj+TGoj4J04nCeM9P8A+B6fdL/JTXB/2lqn/QQuP++zSjVtWXpqE350fWsrf/Ll/e/8x/Vsb/z+/Bf5HcnwTbqPl8ZaGf8Aegu1/wDadH/CEHblfFvhwj/aa4X+cVcUNd1gdL+Q/UA/0p3/AAkWtj/l9OPdRQq+Vf8APuX9fMn2GP6VF+H/AMidefBU/wDD4j8Nv/29yL/OOmnwbf5+XV/DrfTUgP5rXKf8JJrS/wDLyp+sYpf+Em1n/ntEfqgp+0yp/Zkvu/zF7HMFtOJ1B8Gax1W60Nz7apF/WmjwXr2cIumMP9nU4Of/AB6ucHinV+/2c/WOl/4SnUe8Nsf+AU/+Eh9Zr7v8hcuZLrH7n/mjoT4K8SDGLC1cf7N/bn/2emnwb4pA/wCQQzf7lxCf5PWCPFF7j5rO1P4GlHii476fbH/P0o5Mof25f1/26H/Cmv5fuf8A8kbP/CI+JlXnQ7o/RkP/ALNVG/0jVNLWNtS0+e0EhIQygDcR1xzziq//AAlMv/QOh/Bv/rVT1DV21HydtqsDRsTlTnOaxxNPLlTboTk5dL//ALKNqDxzmlVUeXyX/wBs/wAic4x0xn1pQMnpyfSokfcARUynn5uorxz0g2+4OKQDJHJPpTi2QAP/ANdJjJ68etADh6fhzT8HaSOMY69KQn6DH407juc89etMQHcB6cYqN+Bx6U5vvYyfcZprjt/M0AMCj1opeT0AopAapyWAz2pSQBjtSDrg0q88EUwHAbk70oywHPNIOhx06YpRz3xSAeuRgA08N7UxOeTn2pwPrwfWmBJwB8359aXkYI69s0xXIBxTlJJ+9g+3egBQ5IJ5JzzzS5OdoAx+eKCpAOAAc00kjgkH1HegBjhiev4+tQSKScHJ47VYYnJOeDxgCkKjHQc/pQMovCME4wPSmNHzwfzq7twmQc9+aaY1POCaQFPZjnGMU3y+1XDGAeSPSmlPQYJoAqiPsacI+cAVYWMZ6An37VIEYrz09aYFQRAHkUvlei1Z2cc807b6nmgRUMWOP0xQIyz9+vpVrYc7fbvSiPJyTyO4oGNjjCnr07nvV2IE/eAxjr/SoUVQSRxU6YA+Zj7YoEPyMbVAGBzg1XuP3kRVj69e1WSQyZUAdgfaoG3M2Mg47n0oA51rcLLnHWrUKADnr6Vde3VskDkGmrDzlgB9aEMfFgDr07mreW2gDPHRQagjQKAQMd+vSpwj43FTs9exoEUdQQS2+CDx0rAaHDH0rppUJUA9PzrOkt134IpMaMcw+tXLJCjD061Ya1HpU0cAQYwc9zQBfhK4DNj1OKvIqlSVbAxkjk81Tt8hflB49u9WgWZOB06knvTEVL6PzAwK9uOwrmbi22OcDj6V1kis5wccnoO351lXVtuJxk0mNHPGL5ulWrRNsgJzmrT2fcA4z6VLBagHPelYdzUs2YoVbJGOnp/hV9GB6554wBzVC1DKAo6flVsHg+oPOOAKskpavALi05yQvJNc0LcJJwuBXVzbnBB6e/Ss17PMnHT+dJq40yikJ28n8KqXFmqyZC8HkcVtLDt7Y5702aHdH2yTikBStF2AYzx2rVixtz/KqMcTowOK0YQO4wcdxTQMmB3DDDhuvcEVi6xYx+d5sa4DDkKMDNbq4Axj5sdqqXaB1Ix07elAjAtI9nAHTtV1xJsYRyOuecqxX+VAgKyZwasiIsgJByT1oi3HVA0nuYk0cjyZlkdz3LEk1oWa4UY78U+WDJzjFSW6bD9KG23djWmxpRHbggEdj34qyoyQzDAA9elV4SN3K8+gOatDocEEnmgRVvPNjTzbWWSGVB8rp8p/PvWU/iPxFGdn9oE47mNSfzxWzMhK7TznnrWJdWwyeBW9LF16KtTm0vJtGc8PSqO84p+qM28u9Qv5d95dSynsWPT6elRRxBasmMgUqRFjWE5yqPmm7vzNIxjFWirIkto+Qa2ICAPU469MVRgjYLyBitKL5T0z296Q2Xra5urYyNbskbuhjJdd2ASD0/AVmT+KNatpniYWrYPUIRn9at4AznI4H41lajArtuA/Gu2jmOJoQ5KU2kc1TCUasuacU2Sr401lWwYbY/8AfX+NZ2r6zd6xJC80McbRKVBQnkZz3quYsHpR5fOMU6uaYutB06lRtMKeCoU5KcIWZ0ljK0tuGJyR1z/jVsAbQzPlifu4yT7+lZFg5VAp55/KtWPGD34xn29K4rnSLIqFeY88YBJ61DL4huLJRHeW5u4sYDZw49jng/jVhixQEgbT3GBWZeRK6HoSfbpXVhcbXwkuajK1/wAfVGFbDU66tUVy2fGGmrGMafcFh0B2jFYOreI7zVY/IWMQW+c7Ac59ye9VpoCHPHFQMmK6sTnmMxEPZzlp5KxjRy7D0pc6WvmRJHjrya0rTqAc1VRfar1um3DV5KO41UYYGMcc+lSnbImST9MVBFwuRgnvz/SrPzFRle2c4qiSePXzYKqXgkdBjEqfeX6jv9eta6fEWVVAHiAMO32iJJGH4uhP61yt7H5qn5RyOawJ7faxBXpXuUuIcVCmqc7SS77nm1MpoTlzLT0O71Tx5BeRL9q1G51B0zsToq59BwB+ArgtRvG1HVXvDEIy5zgfTH9KYY8DigIRziuTHZvXxsVCpZRXRI3wuApYZuUNy1bc4rTjywI4GOMdfwrNt+DkVoxZC8ccdQcV5qOxlgBQSwGPwrT0WaOG6u2kkSNTBtBdguTvXjn6Vmgkp91T7U2RAy4kCsPTr+FdWDxLw1eNZK9jDEUVWpum3uQ+MSktxbSRurqIiMqcj71c8i9KtXVosUrBAduegqNAN2AKMdivrVeVa1rjw1H2FNU73sTRLlulW0Xp6/0qFEBwKtIvHpjiuU2HqDg8k45FPbOMZP8AhThgtgc8dcU4g/w8Ht3oEUJwGyDz/OqLrzWq8eRzxxnFU5Ief1oaGUCOelG3mrJhApvlDmpsMrke1GKn8sCk8qiwEGOvekx2qfy6aYyKLAQ4owKl2evFJsNFgI8c0e1SbDnpRsoAZg04D3pdhx0pQnOOtAE8L8cmrakFep+lUkBBFXIvUjj0NUIkXP19TTwpwM9vUUnUYJxxSrnuT1piHdARz/jRyBwcd6M460HrzjPqRQAjMce1NbPfn9KcRycfXmmt0wByKAG5OeWopM0UAa23gZNOwRjHIpoPHzU4Y9aAHYGc9PSlHA4A56Gm+xPNB6jHSkMeehwePbvSqe2Rz6U3dkAdB60vU/L2GaAJAfmxxThgkgADPTNR5w4OPwp249h+JpgSjcAPm3gcgGkDFTwBz696QHru5P8AShT8nUZPTPagAHzE8jJ9aRlH3hkfUUhATGd2CKNwK46d6QCLk8kAjsO9OPC4I5Pt1pRg/dOc8cUEKc5B3emKYDCpxggH8OlIV4A5NSEZ469yB2pOpPPSgQwA45A/AU/aDyOP0oAPUCnLzjv3PvQAwpjr6flQUwACpB9KkwD97HsOtTWKxS6vaRTRmWNp0V03FdylgCMjkZ6ZFAFXZ8wwMjpyaFQg449M1Z8fajZab44Ww0bR4NPsxHEWjWeScknOTukJPpx7Vc8LWljqPiaGDUYp57Rkdmjt5/JYkLkfPtbH5UJ3HYzAvQdcn8alJKgjk56/WtnxfY2eha7DJp0EyaXdxh4PPl82RDnDKzgAFgwI4A42n+KqviuTR9E8KaNd6fBez319GXlaedPKXCqflVUDfxd2PSi4rFIMSArNhcZ69KG5GPmIA/ACjSAmpajZRu7pFcSxpIYwC4DEA4zxn0zXQeNNAtvDj2l3pkt/c6ZKWila8WNZIpFP3SI8rgrhgc8jPTFFwsc0yrsyv6VEUPJwM9PQVu3djo9v8O5vEc19efaUmMMdpFbo0b/MFBMhcEZz2U4rnbK6W9gW4EZG7gr6UXHYsIpBwOCeAM4NTY4xnPtjr9K6XRfBk2pacuq3+p2ek2MoPkvOjzSTgHBZIkGdgII3sVUkEAnBq3qPgWdNLkvtE8QafqyQoZJYFiktZ1QdXCSZDqO5Vjjvgc0CONKrk/KORwD/AFqtKnOSfwqRptiNwdynp3BHb61s6voa6N4bstak1jTb23u2UKtkZWeMld3z7kUDuOCeQaBnPeUcgY5744qUJjgjj34rX0nQLzXdRFlpz2kTmNpDJdTiKNQOpLnpnIA9Saz9RWDS9em0STULO7u4CVka0m86MMOCofABx7UCFgTPABPbgZqYrsG09enHQ07S7a41LUrfTbNVmuJ32RrvVAW68sxAA4PJIHrWlrGlXWh6qumaosMN28QlWGOeOYMpzg7kZl7HvnigDJcD5sHPPXrULRFtwC9OTnsKvQW8t1eQ2dvE0k0rrEka9WZiABn1JwK6CT4dePY3Kv4N1jr/AAwb8fTBOaAOKeH5ugPoelJ5GF5PNdJqnhLxJoenPqWr+HNV0+zTCtcXVq8cYJ6ZZhjmsm2glvJ47e3ilmmkIWOKFC7OT2CjJJ+lAFaJGBJAzjjPrVoKXG0KOvUg8VoNoGtQ5zomqxEckSWMwP6rVWWCe0cC5tpoCRkLPG0ZPbOGAP40AVJVycKSMHndxUbQdcjpwTjipySV4IJPHA5/Wgr8nU9OvrQBT8r5uO3Yc0jR8YOPQYHarQQMflB2r1z6f40xo8juSe/SgCn5eHHUnp161YjX5MYP09KQoS5wW69fap41+XBJAPfv+lAB0AwuAfWo2QAYOcjjBPSrJUxjdhifQ1HkAADbjHcUAUXh2kgDPfNIIjnGBk9BVs8sGIz+H6U5YwRkkYHPI60hlJ4Dk+/oKYsZVvcdsVfOxmOVPI7Ux0RWwBjjkd6YhkIIwf0x1q2AACMqD78/r2qCMkfMTwCMAc4qfb8i455PXvQBE2z0OSD1qnLDmM8d+npWiy4Too7dOn0NROoC7QecdqAMiS1H93HtSJbgE8Z/CtF4RgtyPembAGwPzPpSHcgSP5sYIPsKtRggDnjpmkQLu3EE47Z6VOozhgQB2B6/XimIQgHC52nr0wB71VuYQy7gR1q9sDKGbIAPr36/lTXi+THXJPXjmgDCktyDz1pot884xWrNHgbiCPw71GI+e1IdyGCEq2P09a1IySpG5gOn19qrIoVeRnntU8R6jaCQM4xwPwpiHSfMxx8oz2HA+lVpl38DHTP+TV4rkE4xx6H/APXULKSflbKjlSO9AGLPAcE+tVGtyeRxW3LEDknnn61VeIjkrj2pDKCQDPTFW40A608R/wCzgetSImTkDFAEkYYYbPfHFWDx29+aiTOc4/I4qQ4Knr6kelMRDIpC5wCcdjn8qzLiHLHIHHpWuQOmMenNV5Yskg9e9AzFaEg8ZpgiNaTx9u1R+UPT3pWAgjiI56VejTgYOP61GsZH9MVOoO0Dp2PFAEqZz93fgcdvyobdz0HsOKUA4PvwCRinkAEcEDpimIz7qLdycY7Vn+X8+O1bbrujyeRnjNVHiOc4H+FIZBCOB2xxmrSqGx9frzTFTafUfTpUy8OBg/gaAHgDO0Z98c0vCjoN3cikXG0sM4HTHFKVGeTwcdM8fhTEMI/vYHeoXTLAdD/KrPOchRz3J6VEw+UZP4CkNFNo/wAajKc+n1q6yDvx7GotnHNAFYx4H40hiJ4zVkJzg0FMHrQBV8vjH60bP5dKs7RngfSmFO3P1xmgCtsyemPrSGPA5FWgoI5H500qOwoAr7O2KNntU+z1/wD1UbM45xQBXKjOKPLAx71Y29Mf/rpCnPU0ARAYOamTj1/OmhfWn7cYwePWgLkqnnBIA605euOPzqNc9duR9alUfu8d+ufSmIcxOO1N3HccjI64FLjGB2HrSrnaCV2g9aAGk5GTyfQim4OMdM045Lfd49M01sk579qAG55ooPuRRQBo57ZqQHI6HpUS+1PXGASMUgJAOOtAyTnBOOaYSBkEnPrRn5eh/CgZJ8pGOKd+QqItnHIpy9cnJB9qAJAc+lKGw2QT6ZpmR34+tOB9ATimA8Hsx6U8YbHp2570xR8uWzjHalHbHPFIBXPGQSPUj+lIpZyc547+lDOCMLk49KFG04I96AH9gBjr6c04Zx3IPX1ppwRkc98+lHGc5/CmIXaCOcevI/nSYJ9h9aCcAHGePTmlzkdCaAEBxxuOPpTgCOg69qaeOn5UZHUnr9aAHkYBGfb2qxpmTr1h0wbmMY9fmFVR9/n1/HFWbOYW+p290yl1hkWQqvBIBzgZ4oAyviSQPiBJg5xFD/6DWv4FuyPE0Ix0ikP14Fcz4vvP7X8YSXkdvLCGWNdshBI2rjqOK2vCl3a6VrAvbxZDGImXEa7jk47Z9jUrcpmtp1+3i3SNV8NXUo+2W1xJJbO3HRyFP0OAh/4Ae1U/iBaPaeEvDUc6Mksdu6ujDBUhEyCPWuUtdUn0/wAZy6tYA5E7yKGGNysxypHuDitnx94jstcisVspJWMQk3pIhUru24GT16UB1H+DboLrmlxN0+0x/wDoQru5PEFrq3irWfBeqOBBPGklu5HKHywSR7qfm9xvHevNvDDpb65YXVwxSKKVXZsE4A9hUXiTUBJ8R5NV0q5J2GNopQCMFVA6HnqMUXYI7PWLCWw+CEttdLsni1ExuvuJO3qOMg+hFcVositapAWwXcJnPTJxn9a67xZ4q0/WPh0kEV1Gt20kTvasfmjwTkDPYfyIrhNLVjbDBwTyD3HvQKx2Xxa1C8ivrHR4XaKzEG7y0OAwUlEB9QqqAB7ml+Et/cJrVxpzys1u0HnKhPCOGAyPTIYg+ta0ieGvHlpaQ61qcul6lChUSxor8nqdjFd6k8/KwYEng0yaPwr8O7CaWx1Z9V1KVdodoxFuxyqrGGYqucEsxycAADuW1uO+ljkzLGPE99ZFv3aSuqn/AHWIH6Y/KusiB1X4Y6npK5aW2/fQg9eMuv8A7OPxrzKylmfUTcSMWd2LEnuSck/mTXoPhPUWg16JGIK3KmIhiOvVc/iMfjT3DYueCNUbRPhnqPiW5A3HMdvnuqcD85HA/wCA15pZFpdU+0O292bJY9z3/Umu4+IlzaaT4c0zwrpu9YUUSkNjOATjOPVmc/gK4rToirqwBYDqB1pAekeFraOx0XWPEd0mILW3aKM+rFdzY/AKv/A6oeLJpNU8H6L4qtkxIq+XLt/hJ5/RlcfiK6rXNT0Twd4J0jQtf0r7aZULz2rKSrSHDuWAZTwSqjn+Gs7TdT8O+LNG1DQdD0tNMjFvuW2RGVdxbIcbnY53bc80AjmdM1Ih4bmJgHQiRSRnkcjg8fnXU+HNR1LVb/VU1F4JltokeFhbohBO7rgc9BXm+mzvHI8DDaUO3B7e1egeCnJXV3K4H2ZOc+709xbHnl/4v1nXtMOm3v2Uw71k+SEIcjpyPrXT+A/NbxZo5jZhIkowysQRhW6Y6VwltHichR2Fd14IYweL9OIPSRjx/uNUpdxtnXav4u+J2n+I7q30XQdY1CwiYCK5jiu3DfKCfnRsHBJFefa/rev6v45fUdfgube9VFhkguWk3RgLjBEh3D1wfWu213Uvia2uXKeHNB1K80yMqI5bfT5ZVPyjPzr15zXnGpQa9F4ouLnxFYXVne3J854rmF4mOehCtzj0oT1H0N2JlZQMn1IHGasxRvIoIU4JwABkk+gHc1n2jKYwcEf41q2Ey2upQXm3IilWTjrwf5963pRU5xjJ2Te/YxqScYuUVdo6HUPh/wCJdJ0N9UvYrEpEoeaCHUIZbi3BOB5kSsWTkge2ecVyuTIqkAOD36iup1zxJptn4duJxdwSeZE8caI4JcspGMde/Oa810K8kaJ4ZHJXdkc/nXt57lmGy+UIUanM2rvb9DzMpxtfFxlOrDlSem5u7ABnI+orU0KOGTxJYRTIjxtcxhkkGQw3DII7g+lZ+cAE4x145x+VXNELf8JZpp7fakP614B6x1ev+NfA+i+IJNI1LwVohcKrNLFprAEMMjBSUMPwrJ8UWegNoMHiTw3C9vZvgSQCZpo+SQGRm+YDIwVbJU45IPHGfEZVl+JcwY4Hkw9eP4K6a2s5NN+At19uDIJ90sCvxlXkXYR7EqxHtzUJsu2hlRlZrMyxycMhYH14yK7/AF64+HXh82Y1fwukPnxgo8V9eYYhV3EgOcHJz+NeU6TqAGjvDnoGx9K9O8Zah4Lt10//AISzSnvyY2FvtllQJgLuz5bDOeOuap7Erc4/xf4n8FjSrQeELBYrozkzs13PNiMDgBZAAMnvyeKs+ERomreIFtNZivpIJY28r7JcLA+8fMMlkcEEBhjA5xzXH+J5vC13qNqfC2m/Y4QhEw8yV9zZ4/1hPb0rQ0a5eylhuoiTLA6yR/UHP/1vxpJsbSL99Iln4z1LRmiaOGGUm3y+4tH1Us2Bk7SDnA78V0uq6foWi/DMa9qI1RtUnAFvFDLEsJ3ZK7wUL8KNxwecgDFV/GGg/wBr+NfDt/YHZHqDLBJIP4Vxu3H6Rlv++awPibr632uwaPAcQ2y7inozYwPwUKKdxWG6VdxahLYiQOgmkSOTaASm5gpxnqecivQZfBfg2O4aKXxZq8UvUJNZ2wYjPXHnivM/C6h9TsowMf6TFz/20Wu58Z+GvDOsa+txrHiSXTrhIhHHAkUL7l3Md3zyKep7DtSY0jF8W2+i+HtQsLbTdVutQ+0qxZpIEiEQBwPuyPnJ+lN0HS49Y1iLT5rsWSMjyGYxGYrtXP3QQTnp1rkNX0zS9H8SJZ6ZqEl9B5av57oiHcc5GEZhxj1rtfCE6v4ii/veRMc+vyU0xMxNRa3sfFN9o0F2919lfZ5xiMQk45IQkkY9zTkcGQ5wM9MisrX94+J+pyqcYuG/pWlES43H8xgChMGjoNE8O6pr7SjThCkUADT3lzKIYbdScDe7cAkg4AyxwcA1rzeA75IybHWdF1KYDAggllikf/d86NA59gcnsDWfretXvhz4TWYsH8qWVw+8fwySZLSf7wRVQHsB9a4DQvEWr2WswXDahcXEUsirNFNIXWRSQDkHvz1pOWo0tDduFZJXjdGWRCQysOVPTkHpU2k6Rea1qQ0/TxA05RpP308cKBVGSS7kKPz5qz42mFr4stpyf+PmMiQ92KsVyffhean8KRk+IWZWPNrNjH0FUSaC/Dvxe0Z8rTILjaPu2uo2s7n6KspJPsBXOSW0tteSW91C8EsbYkjlUoyEdQQeQafcT+OR43uIdNsb67svtBCRtal4SgPPzFcAAZ5zxS+Ob8x+LLJmkLtJAFk3Nk4yQpP4AfhUp3KaIt6sOCOeuO1MbbwFznvjmmh1dBt5X6960dI02TVtat9MglhgeZsPNcPtjiUDLOxHRQAScAk9ACSBWkYOclGKu2Zykopyk9EZrA7sc8dQB/WoWQAc8Cuw8SeHtG06xe40PxDNqawLmX7RYG1LerR/O2QPRtre3auQVlYBgQynnPrXRi8DXwjUa8eVsyw+KpYhN0nexHtAI9e1OULgljjHtT1QkbtvHqa2vCNxeWPjO0u7K5mt5o1lKyxMVZT5TdCK5TcxFmgB/wBdFu9C4/xp5IIHr2ya7LVfjR4l03X7rRrm4u72GIhSZZlk3ZAPKyIw71m69HZal4dTxTp1vDCCA0iQxiNHBODlBwrA8HHHQ4pXHYwFBaPcFPOTknrj0qOQbmxkA46dxSCeJrcyKc5UkEemK73XfF0OhaNp8txo+kTxvFFEP+JTaM3+qU5JaPLE9yTkmhsErnnxhJUk/hxUTptfBHOPWtLX/HNpqugSWlho2n2Vw0iMJodMghfAOSN6DIz7dayI2M8Hmj5WKkk+hxRcLWJREd3IwB+tOWMDqw44x/8AWrqPiJc6Zp/9nR6ZoWk6aPNZJWsonVpQFGNxZ29zxjk1y6srkMvTFAEiptHIX69c0uzOCMgdDxWh4chtbjxVaQX9sbq3ZmMkXmtH5gCMQNy8jkDpTNfurGHxrcWNlYixtURDHF57zFSVBPzPycmgCmck4x04x0Aquy7WOFJzzk811HhtPD17Hd2mr2N/LcDbJBLb3ogCr0O5TG+7kg9RxXKQOZJ5oLnKSwsY3A6DB/lQAoXJAB5NO2qOCDyPTOa39Y0bR9C8HJf3k+qf2m0KMIUEXk73G5UOTvGFIJ689K5q2u0nMLBSqMVBz2ycUAWMEAgDBAzyP1zQWxGWPPYgj9a7efwp4ZE0kEfiHVMo5X59OiwcEjOPO9qwPEWi2Gi6Yl3b6tPdF5li2PZeTtBBO7cJGHbpjvQBiptzy+e+cdTQwXnBB96WAiSaKIuqB3VN7c4yQM/rXWy+B4Y5pYl8U6Y7I7JuNpdKODg/8sz6UwON4HJ59qaFYnIHT9K2tU8P3mlATvPaXVsW2ie1kLKG9GVgrKfqBmsrbzk5496QERRuDggdiaNgJ6celSbSD90bvSggYORzTEQbcLx+namsvqcGpTjGSOB+lN25HSgCEjj0Ppikxn+WalIB/LtSbT3xSAjwMcYFBUEc8/1qTB644FAHAGT1oAj24H+eKME9iakI4HOecZpuB0GeOtMCPHHT86djnBpdozk07HvQA0Lg5P6VIDzgjI64pAcA5470nIHSgB5z6Ed/pRn5hjBGOeOBTM89Of1oJ9CPWgBxxjrjt0ph57HHTmjI3dSRR7ZHrQA3Az0opTknNFIZeGc8DmnIcZ6Gmg846UA4OMc9jQIlOCeo+npSdGGelNBAPAH1p6c0ANIOc/lTgzA8Hg9KcuMFc++M0hzzyPcCgYL3yTT1IA4yaRVOCP5ilAIUAEH1PpQBIh+XG7FLyVyxxxwPWoQwPHP1qUAc8AD3NADvlz0wM8Cg8rhRgZ6HrSAqGyMY9vWjJK89fWmAoOSOPpTgW3bs/him4565p2SBjIx1NAhQWBxnB9ScZoBIXpimkHdkAc+9KMgZzxQA8HI5xnHWmkZPBOaGU9Rx6Uu1VX5hwfxoAFwDwcj+dOLfKVzz3xQRgfdGaAGC8EDP60AZV9CGlDlfpSx8L6n+VXZY97dqjEfzYwP8aQzIe3UXZYD9KW4tdyBsZNahhy+TzQYc5OKLAUrRWj6Cory3zdecBya0RAB04H8qa8O7HHeiwGXNb+ZACQOO1T2Ue1Rnirxt8/KFJ45pFg2sO1ADL23WW1KMAcdBisI2qq5AA/KunZCUI4xjnvVJ7QM/Tp14oaBGbbRHzgccit+FcISBzjODwKqx2ypyauoCEKselFgOev7LF4W+ZgOhLE4HpzV7T18pgwBVgc5Hard1AHP3g3v6UyGHZ6/hRYGVNaWa7uUnlnnmwOPNkZ8dzjJPWoLCW9sZDPp93PazFdnmQttbHpn8BWpNFvU8ZHbmoVgHOAKLAZ9obiTUpJbqVpZJDlnbqTnJP61vQ6hqGn2s66beSWpkXD7ADvxng5B9T+dUkgAk3YwD3q3tLKRnt3FCQGBZQkXB3dTxXS2E9xY3Ed1asqTR52OVDdQQeDweCazhb+XPu6H6VciXA5J560APk8e+LrKcwia0ZR90+TtyPwNYd/qF9revDUr8r5pUKduccDA6k1o3tsJFDAH2zVJICkmfQ+lKwGnbIwQcAnGQQOlaAIIzwx7DPSqNuQwH86tttCHrk9SOc1QjC1qxR7ozGNQ5+9gd/eq1ghiuAQCBW5cx7lOfQYz2FUBDtkpWHc0Y2YkMSRx6cVf0y6Wx1q2vpIjJ5MqyeWGA3Y7ZPSs2BTn3/wA9KtElV+YjnkDGPzoA35fiP4fgunebwbA90Gy0tzZ21xJkdPndTwO1cj4x8cat4wl8uZTDb795Vm3M7YxuY98DgAcAdKqanCzz+YB165qiITjJXHekMZYoQjoDjIxXoWo+KPAWpXca6/ps955IIiWZZotoOMn924znA61xVrCQ2cY9qkv4FkRH28jjNFgL/im88Cvplv8A8IrpSW1z5h81vNuG+XHAxIxHX8ap2XzKCAdpFZRgyRwK07QnZt/T1oQM9A0TxTo2neHYrfVbuFJYC6RCRSxKEfwnGAcFl9cGvI7iebU9budQmBLzyNIfxOcf0rpriBZbV0AyD09OO9ZC2wSQcce1DQJmt4d22+rWMkrqqpcRFi3AUBwSSa7DX9J8HeLdXF/qHih4JEjESJaCGUEAk5O6RTnmuMgBwFOMDiqGoWMf2kyhBluvA60NX0BOxc8U6F4f8OyWR0bVrvUBMW8wzQxxiPGMY2O2evtWz4HYnxRGGOMQTZJP+yK4v7HGJMhBnPYVt2yoYtkih1I5BFCBneXnw0h1PXbjWH8WWNm1zKZBbyWc8hQHsWQY/KuU1WO20jxJeaNHfR3rWpAM8UbxpISAflD4bjOMkVzc1u8UxCSSAZ4wxpttGwvhKzFieCWOSaEB38EVt4s8F/8ACOz3K293AQY2YE8KSVbA5IwSDjkdar6P8M5dNv4rzWdZ0qa3hYSrBZStLJMQchSCoCLkcliDjoCaw5EElv8AIdrL8ysvBz6g9qzru+1a4jMF3qd5NH3R5SQaLdwvYueNNZg1PxIi2sglitk8vzB0ZtxZiPbJx+Fbvga8Da3huv2aTk/hXCmAdFHWt3S5rizBltZpYJShj3pjOD1HSmmKxreIPiB4ltNdvtHt5YjaxStGiSBmAXPpuwfyri5Z7u/1Jr6/naadzksanu/tNxqstxdSGWaRsu5Ayx9eKljthkcc0rDNW0kLxAHOfXFaVncyWd0tyg34BDDPVW68+tZdqu3gcY71f6ggbQMfT/JrajVlSmqkHZp3XyMqlONSLhLZlnV/FmmppFxbW8ry3MqGPYYyuzPBzn+lczpFy5hEUh4UnHtT9TtB55kVee+e9VrVCkwzwK7cyzWvmE4yrW0VlYwweBp4SLjT69zejIJALDr+FbvhnYPFEQY4/dy/Ljp+7asBGUoBwMD14q5ZX8un6kLyOFZWVHUIz7cllK9QD615x1nPeLo8/EbUBGdxMigKOSTtHGK7O6huvD3wiudO1WB7W7ZDuglG142kcFVYdm24JB5GeaLf4uarZQG2trG5ttuRiG62EHv8wUN+tcNr2t6l4guQbnbFArFliQkjJ6kk8k+9RsPcZpskklmyZ4w35V6ZrOq2OjaTp91qWk2+oRvHFGsc0KShT5SnOH47YrzTTl2IykgZBA/Ku0u/GeibLe3v9Ee7SKNVUXEKSpkKFLAE9eKfQOpheKPE+javp0EGmaBZac6S73khs44WYYIxuU8jPOKy7aVjAwTuprV17xB4bv8AQZ7XTtAtLS6crsmjs1jKgHJAIJxmsjT8fZgTw2MYpLsD7nS/EpWIs3OeZ5P/AEEVg2MgMQ6Zxiu01LxF4I1DUAurQG8jiZikUwmiAJxzmMg9vWsPxFqfg9dHQeGrCCG6Mq7itxcPhMHICyEjnjnrT63Dc0fCxVfFlmvGfn7dP3TVznjFtnxCuCv92P8A9AFXfDl7DbeILa7uJkhhQOWdugzGwGfxOKyfE13Bf+MZbq1nSaJ0TDocjhQKGCNTQ7wW2s21yw/dhtsn+6eD+hz+FbWoaDv+KFpAF/0a9/eTsOgWPmQ/io/WuWtWwmDnpjNd/pWsWEmmW91e3VsLiOB4m3yAOo4DED/aCimI5P4iay19rcdn0KZnkX0Z+g/BcCsLTvmeJcDh1x+YqlfXL6lrVzqD9ZpSw9h2/TFXbAMksOOfnX+YpJ3GzufEPh211zWC95rA07yWkCj7OZd+XJJ4YYxxXKeItBs9BitBb64dRE5YFfs7Q7NuPVjnOf0rsvE/hm28R6jl9USz+ztIo/0dpd5Lk/wnjpXFa/4Pj0LShejWoro+aEEQt5YzznnLDHapejvYa16jbGUtNBk8iRB/48K6fxhoWvazrsbaLbTSiIyK5jkVMEuSOrDtXIWG4SwH/ponP/AhXUeONWv9M1e1NrJtV2kaSNlBD4foc1T2Etya+tL/AEb4eSwa5cxyXZjPyiUSsmT8qMwJG4YzjJxkVy1hdma3UucuBg5rT8UW/wDa3h+212yeQwoo8yDOVUHjOOxB4P4Vz9gSuD2oTA2RgLkEAn1prEngDI+n601GJxyxHYU4DI6cdzTEMIwckn3pu3k4JzjkCpWT5SeSOwzTcALg/wA+lAhhB9/wo2kA8VIQezZz0IHWmAd8imA3HBOMikwS3qSfWpMAYHfp9KaQvQg0AM6ccfhSc4PSndOSMUDGaAG4znmk/nTyBnoMU0rx0zjtSAbkDvSZGelOxyOmMUAHvj6elMBOxB/HtRwf/wBVLjL9cUhHJ4oAQ0uc857UoBI2jn+tKRjI7+1AEeCf/rUU7Gf4qKALeSOozS7scU1enzU7OQB2pDHc+wpAex4I70qjd1peB6GgBQQCRznrTx97kY4pgO0ZJ/KjJHTqaAH59P0pSR0AwB15qNcbick+9OC+vXPrQBIvTnvTxk9OSOhAqIMF5zx0wKdkHBHOKBD8kHhefUc0o4xkdRnHvTV7kYFAHHPX+dAx/IGQozj86AeMnk+tJnJwxz7elGeME4I/KmA8DPzHj39acAAM+lNB+XjOBSn/AGsHtQIfjPJ5NAIGeoGKTk8FeB70EAc8Z96QCgrweo9KcScBsEj6U11PY4GfWl3EHByD7mmA0gtkge/FNEfOOvrUud4wAMemKQjJyxDAc4oGR7Q2RjI6ZxQRgnAwKkIxxwB6jnNJk5zlSe2RQIaFGPYde1OCdR70pUlh9OgFKvAGMHFAEYUY6detHlgDkZ+nfNPPGWB6/hTSdoz8wPvQAgXCkFT9aa645J6n9alUDAIBx9cClZQOCpBPQ0ARIBvAzg/nTyCBtAwc07B6AYBOOO9Jj5c9R069qAGBcHPIPamhADnHFPx8oO3jPenkbc8ED64oAiCDIYAe2aPLXsMduakXO7hf/r07GCN3JoArlOvHHenKCOCG+lSBQecfl3ox6YHb60AMMYyM5ye3c0ojK8bSMH61IFHTqc9acoBT5T9Dj+VAEMilhxgmoWgAJ7+tW9p3EE/gO9MC9RtHHegCKKMYAxj+tXOq85J65J5FRKDnCjr6cVJHggkvnue9AEcikysWzk9umarmIseh69AM1afJ5xhTwRjg0iplASO/Bb+QFAFdEJyxzx3PHNS8sM53e4HFOIUsFHfuM4py5GTj6nPSgCnPAHY/KfUf/Xqs0G0dRmtIjPIx8w4J61GY8cdSDQMqRxegyfbqKc0YKlcHOPSrJT5c5GPak2FhjBJ+ooEZ5tR0x+FSQw7CP61c8oAA8Y/MUoTPIwKQDWClcEDmqr2/zZIwfSrwXGMnr3NIyehJHucYpgVYk2kHB/wp1xEHiwBkjtVgRlQGHH607y9w4z6fX8KAMb7Od/TP9KsQqUHqOlWzGBkAce5ppQls4GR2PFIZTng3ncOaiS3KyDuBWmY+PnyM+nFMIIIBA/HvQAJny8e/YVSntd7ZAIB6VfUHJJ6/ypdikdBntntQBkLbFW3Y79auxAouBj3qYx5xwOO2KRV2g56e1AFGWDdIGAyfWpooskDHXrVhkUKAee+KAmO3GKAFjjIOdvIqYBueMdunrSjCpu4z6kdKApxucjP86YiCeAMpABOPX0qgYNsmR+tazLnCoowOvPSq0iLuz1P0pANh6/55qwRkfLg561EsZz0HT0qQAnBPfoBTAyL23AnLoAB1qoYuMYrcniBGcd/x/GqvkjHA+Y0hla3j2N7jvT7mLzosdSPbpUojIPPGf1qYpuXbj25oAw2gCnBGas2gMZ4xn6VZeFckjNCRgEYGfc0WAivoBIqvgbhwTWd5IBwRW4U3R5IGOnNVXtzu4FADINyqMYzVeW3VbksoAzyauxoR0pzRZCjFFguJAMIOM+1R38CzL8y5YHIJHSp0XB5Gaey5GO5FAGIkODjFaFuuABz17UPCA+RnFSoCvQUAUry1VJTLESueoU4qpIkkibGlkZfQsSK2po967ev9KpmAg5HFKw0xLUlFXnBXoaj1Frm5nD3F1NOBkjzHL7c9cZqdFIIxT5I9yY4otoBDFc38Fn5drezQoc5jVvlbPXIqO0QIoU9qsLGfLx0NNEe2QGiwFxBkdDgCpRyoHPHP0qBCSAMjHXp0qdTtUc49KYmIygdePrSY5wBnPrTi3PPXuO9IWPfG32FMQ38B06g0EZH+FKTyB17n3pDg5HPJ5oATAGSMntkUwg7j70/IAyvI7e9M6HHGPpQA04PHBoIx260pwTnFJjJ4yaAA8Z/wo+bJZvw7CjGF7ZP50ZAOAevegBNo600c5PbpTs4BzSYwemOeKAE9hmgDPbPtSHPp1PGOlKe9AB24bikycZpT93HXtSMcHgYFACHcTwCKKTe44GKKQFvOOPxoBO04poHQAClzjp0+lAyQE8Z/KndQOn+NRqec08sTgdKAHMSaQ5xxim7j04oIAb+lAD1I24FGCcYYD1pcfXNG3ccHHXmgB4Jxzz708Y681EDg/KD7U9TwQSfqOtADt7A4C85ycUISRlhn6UEYIyMk0hJHGMYoAcrNuOBg08n1APcVEvoD+HSnZwPv4+vSgCQHOR0HXFO7DbnHXPSmA4HIBHUinAknJPyjkk0APUfNgcf4UEjOc8fSkJXpj8e9MdzgAkZz+VAEm4HnJHbFKMFcEn60zGSD1/HrTjjPBx6ZoAfnC9eo4NAIwSeT6UmTnacgDqDRuNAg7449aXIGRj8aTPIXB+ucUi5BznP17UxkgA6ZHBpCRjJPHcUiZOFHHYUpOWIJx2PtQAhLEE9fc0AA/MSPT1zSYJ56D1PalG3gY7emP1oEOACkAsCB70HLAHAUZ7Ck2gnp9BTs/Ntx83Tgfp7UAIwUY9gMc5oIIGD3pwGSAe/vSMOcDk9yB/nigBhUHGM5FGSRhc8e1LjPXk9qXHBOTjoKYCjuQcAUnQHAP0oALdTgDjntSgZQE8e/SgBpODwRx09qXhsDA/AUuCxIAIH+etOCjJIPHfNIBcH+EA8cY5owVIOD9T0FBZlPHUcc0KMNnPOOO2BQAdEyW56+tKFwRll+vrTsADcSAPQnrTycoMFeegzmgCM4PHU+o5z9aQjkquzI9f4ff3p23DKoPGePSgiNkyQQBQA0rl8l/lAyWpu1jjkAfeOOfyp4BU7WVc9+/wDOhmJIVipPvyT9f8KAGEsVGBtHXGMZ+tA4XaOB6daUHK5GMDk8YpWB6bRk+poAbgr0ypx97OKjXaG6g+g9aftBPUcnBGM/hTdpJyPlpgIVbJOBjoD2oVQrY+6c9WpzDaQQBjsM8mm5ABH48ikAEYY45Oe/emr93nHrmlJKocdSfTGKVc4J7+xoACBwQN3HQ0Rgk8fkKXoeDj27/nSbsgjrkdD2oAdgnGGBPPvSK205yM47cUo3sCMZx7daT+PKnHvj+VMBCowfT09Kj7/KvA9akJZlYlz/AJ70YGCQGJxknPFIBmM+hwO5pu0bRg4J65qUA4yPXP0+tKP9rA9fagCDZt4wTnnNPQbmz1I7nrn6U8qVGR3PQDt9aa2CO2Rxt9B6UDG7e5Xr70wIT0Gc8AgZzUjEg4G0Y4HFKQS+eeBnHoKBEJUEjA3envTlUAcnAPFOJJI4OOnTFLt9ep4yOMUAKCCOwHbjnjtSsSVBYqPYjgD2oHGGxkdBnv8AT0pASpwyj1wTnFAByFOWXjpgdajcAZI6jv2FSEkcjAx0J5x7AVE2cYyWJ/L/APXQAAdMggelNwMDPI7/AOfSlBU5GOD29aMjacAk4780AIeckggDjpUflknPGD2qU4HQjrjmmkYbPGPcUDIPLIJPO3p0pyj5sY69qkwemfp7UoBDcA9Oe2aBETRfMDjHHSojGByRz7VaKHIJA6dKjYkAnO3sQBQAwKBycHnp1pHQZ5GCOTTtxPJxz69qU5PO7IzQBX2dPy4p6LxnseMmnHnqAPehQ2TjOe9ADdgzjpkdKMDjPI7fSnZA4HTvmjjJPr+FAERQD04703aAMnFSk+g/ACkI557cdKQxoU4+b86YyAqTj8MVKev+fyppDHp0x3oAh8rn9acFU89j6dqXHOc4+pqTJGB6CgCLy/lJbimmPOSBUpA6HH0xRjHB60AMVSDxTvmDcelAxjB/HHFLt5wec0xB1ALHv0HagsN3cZoC84zgD1FNOclRwO9AB7gdOtHY8cmmnJfnr70pJOMHAHSgBCcjOckd6TAB/Cn8AdRxTc5JDEH0yetADcY/hOfXpmgDjtzxt9aVshT0/Gmg/LigBM7edvOaTdj8KXj15pOhPFABuyeCOOopM4xyM+lJ3PbPanbRu5oAYeWNOwAe/JoK9+OO3amknGaAFOeoqJic9+lPb0zTcY+lADMntRT8Y45/CikUXACD2pwP4+5ppU8c0Z5HX0oJHHA5PalI5GM0mcngU7APXrQMFODz196XIyTge9NGMjFB56Z96AHbsrxTgMnt+FRinggdKAJMkD29KTPfH1pCM9WAFLxjdjp2HegB+QRwcfUUpxng475NMBGOR+dO4LHI/XmgBQSf/rClx16Zpo6k7h7U5QBzmgYoweP0PanZbcTmlUADrx6CgcHJGQPwoEHbBOPf1pUUK3Iz60BgAT+g5pwPy7u/rmgB2ctyTzRlhyOecZoB2/4mmkjkqevbFAD88nJJpRjOSenHBpgIwCcKoOOBzSlufug989c0xC8AcHr0p2enbJ6npUZPY/KfY9qUMO5J59KAJQVUsVwp/nTRgZ9fT/8AXRwRyDj0HFGVGdwBIHTOKAEOe4AOcZ7UvO0gYK56EYoUHAbH0PelZQMnOB6kUDE4DYwQO1OHJ+Xr14pisFPpjuPSnFycAnCjpnt+FADskNluO4pzHKjg/XAFREZOOAo5z3oLYOR17n1oAdgZyQuB9RTsAgYKjHao85cDOPrTicYHPqKBCjBOc9val3DJAwB780w4wRwMc4x0pd4IwABnsaAHAjGTk4pwJB28bvcZpuc4Cg47HP8ASk4/iAA7CmBIBg4VtrdiOwNGzrhs+hPTNRlgCNnPHTGMj1p4I65HA5xzmkA5vl+9wegx1/GkY4PzLnA68fypBIFc8DIGAP8AGlK5IODnvu7UDHB2CAKSCevq1DODzjlTwWqLdwV2jHcAUu7A6kADp/npQICPmw2foDQW3A9x0z2pNxDZxyRjA/n9acAduckenrQAgYKAMHHXryaAck8dR3oAAG7gD3ppJxyTxz1yKBjiM5z+eeKTcivxuznr1/Gk3/XI5GB1pC2BkjGD35/SgQp79Ovr0pgySSCO5B9KcVIxz179M/40pbDEL39OP0oAYMMBnHrmpMZI68dQOppBnG5mHPXI60nOMAbj7UAB+UBs5z3NBRhkt1J7Hj/9dAPHQFumeopr4IwP8+9ADxIQMA8Dt2PvTOCvU8H8KRmKrtDexFOBDN6qD/F3+gpgOIJA+6APUU3JwCeg6Glwh5wSw49R9KdxjliPb0/+tSAjL4UDqfcUm75s5/rmhguTnPsMfzpmG2kjHNAD8kYJXrS9857dRTBgAgYJ+vSnrg85AGeaAG4weQuewPNIcAdDgHr704kAZHB7f40hUseDgk498fSgAUbsA96cSVbHBOOxzilVRnGM54zRlN3yglBwc9D7UAGAPlBOR+f59KCvyj5AB0OB+tGcYO7BH5D8KMkJySfTNADG/vA7l6ZxxTHHXAX+QFP4JJUZ46scU1iCuRx6E9fyoAYQc45+opO3Xn2qR+n3Mc4JAzig/K5+Qhjx70ANzxnoD2IppBB67j0qT5sbicd8+tJtXkrz254wKAItmWxzz1xQOGGNuR1NSMiggZy3sKjbAbjk56+tADstnAJx78Ux17DoOOe9PyMEjPtjmmEksQOnT0oAjxxn9PajBxkbc+9KSOv+TRk49+h70ANI9Dn2pucnbTjyOoyewpeeduMflQA3blMtRggcZ+mKeECgc/XNIRg4JwKAGE9sYx60nQ5x788UpB6YAPUAUEcDn8xQAnqc8d6RgcYPboKecjghSelIQFXBPPoOKQxgUdSRR9foAKdjB5BOevfFI3zZwSKYgxgdD+ApD6HAJpcjaeQB/s01SCSSD+FADe+c04BepGfbNBB5wMe9AGOtACMGICjPpim4AB5IHtTy2T046jNNOBjP446UAMyNxz6/jTsnjkGkAwRkk+lKOT1GRzzQAE56rTAfU4BPcU9gM8nBz3pnJ4JI9OOtACNyM4wKaPQjGO1KSOgA/wAaQcDkj6UAISMY9KQ5x6jsKXjJwaToAcmgAVSSMk4/OlOOSRn2zSjuBn6mg89sUAB560nP/AutKBxzjGfzpDjdwOKAEIH932NMI5OAfen9MZBzRkHHGMfjQAzCjquaKcDRSGWf4cdqaT2Pag/Wm9uTg0CHg4H1p2faoxwaXIz3oGSZ49DS5AGKjyKdnnPH1oAX6Uo96aMZzmnE5HJoAepx659aeBzngn+VRDg4JOak47GgBSWBxtyKXjp0pOWOBmkPHBycUAO6Cn5J/H1qI7ulKr5ByaBk4J7fSlY8HBII9e1RB+3r2FIGHrnHTFAh4bIHXA9KkBxjAP0qLrgHj8acWG3PXPvQBIDg+2e1J9f/ANdRjaO/PandTtCnr3oAeDhcnOPSjd1x0/AGmkjcMn65FMJJI/8A10ASFhzuIx3+tLkYzxTBkcnBP0ozggE/pTAkB+ccj3PrTmYsRyB6+lMQsRt6D1p4J3c4J64PegB24KMEHnjr1puc8kj0J/wqMsGO0nkHHPFOZlCheoHfvQAoJDFtwODkkf0o3DOOee/c0xcc4zj+VKCoOT1I4x2pAShyBnccdc+n0pVIC/Lj6AVEG6AfjmnhiDk9P88UwJMYUFcYPWgAYLHJ9qRSBjoB60Ejd1OMfnQIM4GOxPWmo3J5I9zTSD1JHtSgjJ5xjt6UASAYP4du1G49emO+OT9aRTk4OCOuDz+tML5yMkD370AP+XO5jknrTkC43Fj+XNMA4weM+opfkDexHY9aYEo27dxHPp/U009ySCc+nWmZ4OQB6+tJkj+LHf0pAOG1fmxk56k4/Ok3AHJyBmk7gAZHXrxSZ4A4+vvTAkB5J5XqR0707OOFIPpwagI2/h+VP3AcDIz3xSAecgb+hPqKT5gSPp2H50qhC2NxJ65IyPypOGB+8Aeme9AC9snP1A6/X0ph5Y45pxIUluR9aaWGc7xkDgnjAoAbkFgMYPPApR7Z9z60ox5YLHtkZPA9qaWJBwBgnvQBINxOQQOwPrTTz7npx0FKC2ArswPX6Uxuu3IGeQMUAODcjOCM9TxmhicncOcd+T9ajByfm9Oh9aQnA+ZfoRxn8aAHBeSXxjselKpw2TwOuCM03cc5IJzycjJo3DoMYxnFADzIMnjGB0BzTVZgAN3P0pvAXdwPc0oJ5Jz0654oAXALfMTnpRsXJ5/E03ABxjLYx0peOD7cZoACO3Jz7VIp446dc1Hkdjx608EEEBQQPXn8qADgHge4yKGK5+8QAcYx0pg9eMdT60oYbgQeSew/pQAuTztBB6f5zSK4/LofWmuwHyq2QOAT/OkBO4K2PXr/AJxQA85UcNx255pBk4IXrzkUm488A56CjcSckmgBT2JXGeh680hPrg8c4FB/769+wpM/N97kep6UAKCeMHJJ5z0pQQzMaTomecdTSblA4IB9aAAuCSQTnvgdP8aUnuefX603AwMKv/Ah1oyv3Dw2fTpQAHJbdk/WmdcgDI7jOKV2BwAxb8KYrKTnAPvigBSzA9vTgU1s9e/bHSlbknB4HekPYfL+fFADRk5PI9KDnAGOnf0owFXg5J/Sl6kn8MkUANLD+6T/AFpcHnggnge9IBhhnA+p4pykF8d/YUAI3ynPt060gAPb8PejJ68j3oycbhu68DNACEc4xznoTSDuSeKDj+H+dAxnPzAdMUAGBz0GPWkJ7ZP4jtSk5Tg5HY4ppGWyc4z1zQAZ6449TSdT60h6YAzznpSEgHFACnB5XH09aB6c0mVAwCM+lAfnr+FADmyPemMOgHHrSkgjPb8qQkZ/kSaAAZ6jH0oGAuT+lKuNvU80hPp8oxjk0AMHzNjINKMHv+dNPufrzQc49Rj1oAd6jtmmH8enSlGQpOR9aQZ/iJoAQnAyTj+lN5Dc9u1KdwYdvpxSdT3xQAdSfWm8jrR27ijJxgmgBT0zzihjx+tJnn+gNJ06UALnOew60uRgD1qP8KUE47enXpQArEZ4+nNNLEHGf0oDZOcCmE85A6UAKW5NFMPJziigC8emRxSZGKMgnpzSZGOTSAC3QjrTc9waUkdAKRQckdKBj1II54py4I44qMflTh1oAfjH+FKO/Sgc9OaUD3x9aAHqeflP/wBelBw3TjvTVHalGdww1ADgfXNKSGye/wBab9e3Wm9KBju3HH9aVQfrn9KYG7U9cbuTxjpQAP8ANhVB/wAKFABGf0peOeaTPzelAiRXUDAwKQvz0I+vUU3cqkev0p2NwyO/60AOQ4PBGB69qXccn5jz+tMI25A7UvIHJxQA8jcOh4oxtbbx+HakB2jcCcnpilB5ICt9OtADiPmJ28HtTTg/nzxmnA/KTgc4pG5ICnH9KYCqQBjP4U7HzdcD0FMUEDuQO+OtLksOCBk8UgAgF+p49O1DE7uDn8MUo+uPekxnjrz0piAE8E04kep3ehpM4bGTxSqBjnHWgBzYA4X2NLgH7wG4+vakDc/MRn0J60D5jkD2AA60DH5AHPP070oJPc4PWkwRjAz6+1OO5cn7v4UCGnpwMds56UdGweQB1waUkc5AIHPpTctk/MM0AL8pHTIPag8YyB/jSKx2gHr784/wpCwHAP6/yoAkAHAX8/WkONwwvB/Sm5zgHkdxmjPHXH1PSgBwAxkdO5xQMk8d+M56fnTGJBHQAe/T60u7GODzQA4jnAzz1poHtg9qOq5woJ7H+lIck8AnnnigBwwRk8ehFGBng/8A1qbuOfw57UoOV9uwzQA7JKnjgjoaXeQTxn1qMkZ5IJx2NO7HeBjgCgB5YHAOOnUdvf3NM+UsCVb8RyaBnGTnB9BSgZUHlcHr60AL1b6dc0FmPbryT0/CmfwADA+v+elAbPfHNAClgGxxg+lN7jkj/PrRldzZ6+h5prjcS2QMjovagBSTn7xxnk0hOexHqT0FG4AZbn2NM3FjkE8c0ASBic/14JpSRg4AP8jUe4BAACe9PXOMBiQBjjoaAFUZ64459KCSBx6/WkGTx3+lNZgOSeh6Z60AOIGMbR6jmlxnjBzj16UwHk5ByemDTzjaDjC5oADn7u0jPSnA/Lkk4PI6frTd6jgbfxJoU7mHJbueOtACgkkqcnHGB2pCys+BgL0yATgUHPnY4GT6dKDhlIHBPOP60ARgDockA5IHFPDZU4Gc8jbxSAAEsSQB6UhIBJz+OeKAHkjkZyfWmnBxtIwOhFRk85wfT/69OUZOOQPzoAdwWCjn0FN3ELwOM84oLEEr3P8ADnFO3fMMZIz60AOxluoHtkUmSDjIGB1xS8qM7hg9e9Nc9yAOe/SgBPvYySueTjtSAnGOcDtSgjJzx+lD7dgA5Prn/OaAI5Acg4YgjPUZpq/NgYHFSFexxnP0ApMDjO7PqaAE444FNAy3IyOuTSk5OMDkevelz19qAGn0pCA2eceh2nIoXGcsc/jyaP4cnj+tAAcDofwPGKbn9RxmkJw2DxSKX6Hn8aQDzjnHQ9TTT06Y46mlJ+YgDPHPpTSRkkDjOeKYCgngZ5A60hPPQnHOKQnqNx6dcUoPynb270ANyQMc8d6QEEbQMdvpS/U5pCc9Dz0oAUnn29+tR575H0p/sTnnmozznHPqc0gFJxgE4/Ggj5toz6+lJ06MOnbvQOmOOnT1pgKPpn0ozlsZOc03duOAefSgdTx19TQA7OPm69sU0nJAx70ZYsCO/YUmTxigBCRnkc0fw4BA9qQHnAP40EjA5I/CgAyM8jp6DpSE8ZoGADz170mAecH6UANLZHHf+GlIwowPekAySQOacATk4P1NIBvucc+ppvI659accAdjSAA44J96AEyu3OSaM4Gc4oKnJ/lQMDp9eaYBjHWkzxwMUp6+360jH8PTmgAYg00kinEjGQAKYe/UUAAOO9FIevSikMsFu9GeM008AUKeaBEmQehOKMnGKaDjgCgnmgY/rjFHT0xTVBxnHendOoxQA4NxxT/ao880q43jNAEg/wDr0obA71GSd3BxS5x/9egCTcM5pOvP6Uzdk/5xThyfrQMcGwKXPYHgUg6fKOlGCRxj6UAOP16dKQFTyM5FG1icEUoAz1x7elAgGT1+pNPzlQM8U3GTkjA9O9IT8wFAEuWGOfw9KQ5ByDkUmck9B+NI2cgevrQMeCcHjrzjNC8cZ/GmkkDqSaUfdHr2oELngZyR0GTS556nHpSDAbI69jS+5HJ96AHD5eMUpOQO9NVTwcDFOzx170AKOBk0YGMjP50hIOQDx7UgJ5xjp370AO5HTp604Ek5De5xzTOcjH1zTuxyAfx6UxBzjA/Q04Pkckmmnnr/AD60gzk547jPWgCUOvACfpjFLn2/Got3beD6n1pSzZzkAdu9IZJuCnGOnof8aRmbBw3HXPTmmj7uNufUetNwc5Y89h60AOB45OfXB/nR8oHAIpm4buOvrTlbJ44B70AKTkjk89qXeQCQfxFR8gnA4Pv1p2M9cnmgALEdM5zS53OMknn86Q89+MflTASD6++elAE/y5Bx9cGmtgtgZA9hTPp06jFOVtoA569qYDvmGVx0pOQcnaM8dOfxpW5AI4PYZNRcDGDj6d6BEme3Cj3OaACTgDt1poIz644IqRfmAycg8cUAJ74wenXNByCcD5s0pPGNoBzgYOB+VMJYjkcUAAJKZ/DmlXOM5OB6daTJz1OfpxTSTu+XqetADsnO45BzxnmkDt0HSnA5XuQD9RTQR1GPp/WgBCTzycUjKCME9OvPSggEAZyaMDOcfjQAo4AJYjnPFKGO4EnvzzTcbfmPYenSjgDJHzfWgCRmHUDd7k9KZ2znnrjNIOg+7mkBDAkjAoAVcFewOe/anMSqYGBnvikO7AUA8/7WKbkA5L9vyoAUFi3X9f51IoG07+B24qMtk4UnHbinhgFKgk+ooANx42jAxyOmab8p68bj37U4sCvQ5646CgAqoIx7kHOPagAblDtUZP8AKoySFxkZPb0pzBs7WIHsP8aRwQCWwSepJAoARflzuPJHTNOJJ7kL1wT096Rs43YHSmscgZxjHYcUwHE7Rlup4z60AjB5qMjHIxnH50A4bBGPrSAl6NnceOvNNLnPByPWk3HHQgY6gUEDByCPT/GgBc5HAH0NKCM8FvrTBnbwPcc5qUnHAPT170AJ8oAAOe/JqPJzg8nrSseCd3vgU09OcUAGffOe+aaT68nqcUE5J5GcUYyw6n3JoAcuM9c+9NJLP8y9OxpxwDx9/wBc5ppBI6Y9ewxQMaeeCDxzwKYOpxz3Ip/HIHT0ph3HjtjmgQ5SuOSfTGaTgkH04yaYARgE4p25jkcY9KAAsMcnHfFBIIA68ce9NYcnIpAQpxnkd8UgHNuGM8UEjJz16/SjqTtGePwHvSZwu4cH6UwEI4IBx6U3qfmOPSlOD1yM+9Hy/wB3jt7UgDpwP5005zz+VKxPTI696TqP85oGIMj2pzDJySenOaTA78/Smj5sk9MUCFzxj+dNJwAAOfandABn8qZzg460wF6Lwc0hIZeufrSZ5GO36UoyOBj3NIA2ngDBpOdvOenX0pf4snkH9aN2Dj+XemA3Hrk0ZwcE0mewNNJOenB4oAcepB/Gm4yxpMj3oGc5zg0AOPoAaCR079OaaeO+aTnHNAC+p5pcd+g9KTgEZANIfpz1oAMAk88U3OTilJ5HP/1qYcbuDg0gFJAOMUUEgHB/WigCUD6/SilznOaTA7UALn8aXvScAUi/MTQMkBJ9qU4zTF/yadwetACgnp/WnAj0pg704AYyc4oAeCSDzSAnPPNGRt4owex5oAeevXOaMnOAc+9NA6n060/jjH40AGcY5p+fmJGPfNRZy3TA9qeOR3FAD1Kg8dc80vTgDHfrUZ6DbS/NnnJFADhn0P50hJPUHIoABPJH50pyAO9AArelOBGRnNMAz6inbgOCfbNACk+9KpJbqAPWmAZfnFKDgcD2+tAEvGOD74oB7HjvTAMnPpTww7n60ALwB1GT6UrcHpj2ppY5JHH0o6HBHHU5NADiB3/EUdPQ0ZG7gAe9GT2J/pQAHqT36nNGcjAIHsRSBjjI5I600kZzjk96YEjHOMDj68UiH5sAcfSk4K5HOaUYUYbk46UCHg98jj3phBOBjt270pfccHJ7D2o6ZAJP0pDAZB6fSlx8g3fgM0i57nGe1OwCD1NADG6EKMZNOBBbrjjvScnJGR7UD0wCO3tQA4gH/PSmnjgGlLYXKrjtzSHryc4oAOQQCBgUvUDGKbk5BGfTJFKMFiR2/KgB4AHA79iKQd+uf89KB0Pp60nJByOg70xC5B+Uknjt2oyAcEfQmmggHOc8YzUnU7ienb0oATKB/ukdjTt/bOM8Ek9qjIAPKnkUjMCM59xx1NADwykH06ZHelBG0devGKiDYyCR09Dz9KcDgHpn8TSGPPoACB2IpvUdBnpnpTSeMEk/SkHAyR9Ae9MQAYOeevrilPzKOMnPTHSkGQpB+hzTh93GcfWgA524B6e/Wm55zyOetLyRgfpim4GTzmgBcjPK89uad0HGcmheecqf0/Ck43biOcc9hQAoyFwcgE5wKViDGBk0zaFBJHPTmkPJHU0APPX5j7cUYGcj6ZpAMg54HSgY4AHPYGgBVwB0Ge9PGD94D2qPA3A9e1KSdxXsDz70AOJBGQDn+VJu+bcWJPXmkZhu2qCKaQMckE+1ACgHgBQO/Pel/hzwef1pMHPAznsKQn5Tgj8RQAAjaMj/AApCPfPr70ZyAM5x6UEnbgkjA6dQKAA4JwAA2aG7IMjvQRkEZ5GO1JzznOc80AOPIB5OKMjb29/amDg4YdOuKchHlkenTigAzngflSl/l57H8ab8vU9+emaUZPUY+gpAHU8kgfnTeAcnBPtS898jtnrim565x+I6UwFPXaewzjNC4zkAAj14FJgbd2MfhSLnGP8A9dIB+dqkZ569ajJxyAfw/nQzD+L8gKYxIByPrTAfuBDH19aiyDk9B19M0m44AOevalJ3MSe9ACqBnngD1o4OCCRjn1zSY56CgnjAOQOOtIBCT3/KjJyAen8qXOecDNJgHHB6dqYBxnp1GKOT97r70E46EkdfakPHvQAHPofbNJnn60pIHXFJjIz075pAJ6ZH4UvReRnI5FIemfWg/d6H6CgYdTjGaQD1NIQeT60KP4iTxQIUnjnFNAHIxnFHHQZOKTOB0NMAYYA5/SjgEZxnt60DqSTzj86TPPX3xQAAccdfekGMnk0vUdzik2kDOaAGkHGMD60mOeMH6dqUgnPWkIwufX9KQAAATyc0hwB60vUc/jSdD2/GgAyCc80fwkn8qO3bFHGT3NABn5eKQ9e/FB6jimk9RTAPypM980h69c+xpo+vXvSAdRSc+9FAyfOFGRzRmm5OeBQOmD+lADsZPNH0penNLnjFAADmigcDNHH/ANegB689aXJzj19KaMfhS8Z/nQA89Mc0ADsaaDk8HinY4/pQA7I7nOOKQnim/mB6elLwvIoAFOTT+SxzjFRhhuPFPBB6D6igBwzu69O/ShSS3PA9KTJx2PenckdD+FADhgZORS7uOpHvUeTx0/KjAzk84/SgB4Y596Q89BSbcjPQdqNxBwOgoAcDgDOQaUnjkYAo4Kjim9yT+GaAHnpn1pwxjByeMcVGOx/nTj8pAHJ70APyOMn5fSk3ZYHr7U3oePwpRgHrmgB545znH6UfMeoz6CkDdiPegEgf1zQAu4ggnBPvS5znk8U3sD60LjJPU5/AUAOb7wx2AGaMqTzgD6UAnnIAB54FHB6Ak0AKCvBGfbNO3HAHUehpuwY46+lNyd+Ce2KAJhyTzzjr0pDhskn29qi3ELggEUZIxkjP0oAkJ45OSenFHQ/d/OkyDjn86Tt0wfSgQ4ENIMg0mdpJ6D0HehTzk/ke1KeoOD6dOM0DEPHB69wKARuxkD1xTW5BIIOfXvRgADv/ACoAmfCrxn1wKjbpgH8fWkLksDgnnpQOT1zTEKGwxOfwNKGbnOf8aQgBcYx7GhVwmBkDoPemA48qckYzwTSFSqjcCSPSkbAwNuDilZhnj8j3pAMYHdgdM+nSlwAec9OaTq2QfxFOAJ9uOuaQwxgZxj8KTovQ5P6UHIHOMHr60cc85/pQIQHC46+2KcGx0Ax7d/xoIw2GHQZxTW5cEjHemA4NnjgnP4mj2Wmj72RwP1oHHRsc0APBHRcZ6nA6UFhyM4z700H5uCSRSE9evPagB+0n72SPrRxuODz+ZpgbHU4PqOtJuOc4I57UAP3cn1xilAJyT/hURP7zBOPYd6UNjnHGeMUASDAJz07kdMUbgoB6c00nI54yeKG+7gnFACFm7Z9qMsDzkH0obgcHkUuNoyBSAOhwGwPr1pT8vAJ/GkPXAbAPUUZUEjHQdKYAoBcgHBPc0gDZHPB6DpTs8A4PPGfWkBH8Hb86AFOdwXIz1xTTtUAAA0H5uvBHWlGM59O1ACY4x3H5Uh4UngfXpS98Zxn/AD0ppb5jt4P16UgHZABxkf1px6HJJz3PrUQJ2jAwTTuAeSMdqAFOAPlC+5HemMenB/wpSWOT+vYUwkY6g0ADMxPXPsKUsMBQVI6ZphBOTkD6Uo454OP84oGJn+VB3AcBSBxTlGW+Xg0hHGSSM96YhnQ9MUKwJ7kdKG27jjJ5pFOPXp2oAeTzyM44FNJJbJ/Ck5JIIwf5UmTk5PTrmgBRjcScewFKSPp9KaTz06Ug6jn86QDjjd6/0pp4HHHNKTluD+NIw7Zx6HFMBMngkDk4pe/PPHNJhSc4Apc8DtntnNIAYY9B7ev0puSDwQM+1Kx6D/6+aYSSQPzoAUhmPXnPejgAknrSA4GetG7270ANBbcd2eKOn/1jSkEnJP8A9ehuuKAG9zuwPegnA5HGOlKeSAP8aYc9AT70AP7D+tIeu45+lNH3cUvY+tMAzu68ikY8fMck0ZOMbe/Sky3Un8aQASc5oI5GOfQUEg5zxnsKD1J49OtADST1zzSZ+bOAfx60pA9c03GOOmKADOeooIHXP1oJ6DtRyB2oAQA80hOBjH4UvTpjmmE46dKYB+f4UUmMjpRSAnPWlXlM0UUDFXrTxwaKKAEPWmg5bmiigBy8nFPJ+b9KKKAAsVYYxUnQZHWiigEJ/FTfvMc0UUAJk5OOPpTlJINFFAx44XjilySATRRQJjiBtJ74pAx2ZOKKKAFxkU08HiiigB4JwOe1Lgbx/KiigBygHrTej4oooAdgClU4U8DrRRQAfw57mkBPLd80UUAOIAcY/OhehGBxzRRQA/Jx6nrk00/fAycGiigQoOWIwOuB7Uh+XAFFFACZ6cCjPzdBRRT6gLnJ29B7U8detFFIBCxVeABkntTgc9aKKYDT69z6U1jjA7GiigBzn94VwMDilBwcDtRRQAh6H2oBO0Ak49M0UUwHP95V7ACmb22YBxRRSYINxOO30pRyVoopAO9foKbn0wKKKYCHhS3U+9BO3J69+aKKAEUnzCKUnH8qKKAAkk4zgegpXGGoooARSSDyaQMcDpRRQgFA/ds3cU0HCgjGfWiijqApY4H1oPQnuaKKEAKe2AeM07J29aKKAEUAbm64GeaUEl8HoevvRRTACxyScHjvQWKjjFFFACKSRj1POKVlCg47CiikADllHY0yQ7TgdPeiigBCxDHv9aVWLg7uaKKAEb5c4496FwWAIGKKKEBG5Oad255OKKKAQMcYpGHyqc8miigBhAK59qYGbPWiihAP7EY/GkJwoNFFADG4IxS54oooQC9HIHSlI+YjmiigBqn58EAgc4NKehNFFIBjcZpvfFFFAwyc47ClAz1z0zRRTENySRmkPPWiigBMkCjPANFFIBjcdKAxx9aKKAQoYlqQnHQAUUUwDrQeBnueM0UUABGMYpv8JPeiikAn4mk6NxRRQCBucZppALc0UUDCiiimI//Z"
                        alt="CU NextGen Technology logo mark">
                    <div class="pixel-field"><canvas class="pixels" id="logoCanvas"></canvas></div>
                    <span class="hero-visual-caption">Innovate — Develop — Deliver</span>
                </div>
            </div>
        </section>

        <section id="services">
            <div class="services-bg" aria-hidden="true">
                <svg class="services-bg-svg" viewBox="0 0 1200 800" preserveAspectRatio="xMidYMid slice">
                    <defs>
                        <pattern id="servicesGrid" width="48" height="48" patternUnits="userSpaceOnUse">
                            <path d="M 48 0 L 0 0 0 48" fill="none" stroke="rgba(58,99,234,0.14)" stroke-width="1" />
                        </pattern>
                        <radialGradient id="servicesGlow1" cx="50%" cy="50%" r="50%">
                            <stop offset="0%" stop-color="rgba(58,99,234,0.25)" />
                            <stop offset="100%" stop-color="rgba(58,99,234,0)" />
                        </radialGradient>
                        <radialGradient id="servicesGlow2" cx="50%" cy="50%" r="50%">
                            <stop offset="0%" stop-color="rgba(123,133,147,0.18)" />
                            <stop offset="100%" stop-color="rgba(123,133,147,0)" />
                        </radialGradient>
                    </defs>
                    <rect width="1200" height="800" fill="url(#servicesGrid)" />
                    <circle cx="150" cy="120" r="260" fill="url(#servicesGlow1)" />
                    <circle cx="1080" cy="700" r="320" fill="url(#servicesGlow2)" />
                    <g stroke="rgba(58,99,234,0.35)" stroke-width="1.5" fill="none">
                        <circle cx="1030" cy="90" r="4" fill="rgba(92,133,255,0.7)" />
                        <circle cx="1030" cy="90" r="34" />
                        <circle cx="1030" cy="90" r="60" stroke-opacity="0.5" />
                    </g>
                    <g stroke="rgba(123,133,147,0.3)" stroke-width="1.5" fill="none">
                        <circle cx="90" cy="640" r="3" fill="rgba(123,133,147,0.6)" />
                        <circle cx="90" cy="640" r="26" />
                        <circle cx="90" cy="640" r="48" stroke-opacity="0.5" />
                    </g>
                </svg>
            </div>
            <div class="wrap" style="position:relative; z-index:1;">
                <div class="section-head" data-reveal>
                    <p class="eyebrow">What we build</p>
                    <h2>Full-stack capability, applied where it counts.</h2>
                    <p>Every engagement is scoped around the outcome, not the technology — we bring in the right stack
                        for the problem in front of us.</p>
                </div>
            </div>
            <div class="wrap" style="position:relative; z-index:1;">
                <div class="services-grid">
                    <div class="service-card" data-reveal style="transition-delay:0.02s">
                        <span class="service-num">01</span>
                        <div class="service-icon">◧</div>
                        <h3>Web Applications</h3>
                        <p>Responsive, high-performance web platforms built for scale — from marketing sites to full
                            SaaS products.</p>
                    </div>
                    <div class="service-card" data-reveal style="transition-delay:0.08s">
                        <span class="service-num">02</span>
                        <div class="service-icon">▤</div>
                        <h3>Mobile Development</h3>
                        <p>Native and cross-platform iOS/Android apps engineered for speed, offline reliability and
                            clean UX.</p>
                    </div>
                    <div class="service-card" data-reveal style="transition-delay:0.14s">
                        <span class="service-num">03</span>
                        <div class="service-icon">◫</div>
                        <h3>Cloud & DevOps</h3>
                        <p>Infrastructure, CI/CD and deployment pipelines that keep releases fast and systems
                            observable.</p>
                    </div>
                    <div class="service-card" data-reveal style="transition-delay:0.02s">
                        <span class="service-num">04</span>
                        <div class="service-icon">◨</div>
                        <h3>Custom Software</h3>
                        <p>Enterprise and internal tooling built around your actual workflow, not a generic template.
                        </p>
                    </div>
                    <div class="service-card" data-reveal style="transition-delay:0.08s">
                        <span class="service-num">05</span>
                        <div class="service-icon">◩</div>
                        <h3>UI / UX Design</h3>
                        <p>Interfaces designed from the end user's side of the screen — clear, consistent, easy to
                            learn.</p>
                    </div>
                    <div class="service-card" data-reveal style="transition-delay:0.14s">
                        <span class="service-num">06</span>
                        <div class="service-icon">◪</div>
                        <h3>AI & Data Systems</h3>
                        <p>Applied AI features, data pipelines and integrations that plug straight into your product.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="process" id="process">
            <div class="process-bg" aria-hidden="true">
                <svg class="process-bg-svg" viewBox="0 0 1200 700" preserveAspectRatio="xMidYMid slice">
                    <defs>
                        <pattern id="processDiag" width="40" height="40" patternTransform="rotate(45)"
                            patternUnits="userSpaceOnUse">
                            <line x1="0" y1="0" x2="0" y2="40"
                                stroke="rgba(58,99,234,0.08)" stroke-width="1" />
                        </pattern>
                    </defs>
                    <rect width="1200" height="700" fill="url(#processDiag)" />
                </svg>
            </div>
            <div class="wrap" style="position:relative; z-index:1;">
                <div class="section-head" data-reveal>
                    <p class="eyebrow">How we work</p>
                    <h2>Innovate. Develop. Deliver.</h2>
                    <p>Three stages, one continuous line from concept to a product running in production.</p>
                </div>

                <!-- Animated flow diagram: a single line runs Innovate → Develop → Deliver
           with a pulse traveling along the path. Purely code-generated SVG,
           so it's crisp at any size and fully editable (colors, timing, labels). -->
                <div class="flow-diagram" data-reveal>
                    <svg viewBox="0 0 900 140" preserveAspectRatio="xMidYMid meet" class="flow-svg">
                        <path id="flowPath" d="M 90 70 C 250 20, 350 120, 450 70 S 650 20, 810 70" fill="none"
                            stroke="var(--line)" stroke-width="2" />
                        <path d="M 90 70 C 250 20, 350 120, 450 70 S 650 20, 810 70" fill="none"
                            stroke="url(#flowGradient)" stroke-width="2" stroke-dasharray="6 10"
                            class="flow-path-anim" />
                        <defs>
                            <linearGradient id="flowGradient" x1="0" y1="0" x2="1"
                                y2="0">
                                <stop offset="0%" stop-color="#3a63ea" />
                                <stop offset="100%" stop-color="#5c85ff" />
                            </linearGradient>
                        </defs>
                        <circle class="flow-pulse" r="5" fill="var(--blue-bright)">
                            <animateMotion dur="4.5s" repeatCount="indefinite" rotate="auto">
                                <mpath href="#flowPath" />
                            </animateMotion>
                        </circle>
                        <g class="flow-node">
                            <circle cx="90" cy="70" r="9" fill="var(--bg)" stroke="var(--blue-bright)"
                                stroke-width="2" />
                        </g>
                        <g class="flow-node">
                            <circle cx="450" cy="70" r="9" fill="var(--bg)" stroke="var(--blue-bright)"
                                stroke-width="2" />
                        </g>
                        <g class="flow-node">
                            <circle cx="810" cy="70" r="9" fill="var(--bg)" stroke="var(--blue-bright)"
                                stroke-width="2" />
                        </g>
                    </svg>
                </div>

                <div class="process-steps">
                    <div class="step" data-reveal>
                        <div class="step-line"></div>
                        <div class="step-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <path
                                    d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2h5c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z" />
                            </svg>
                        </div>
                        <span class="step-index">01</span>
                        <h3>Innovate</h3>
                        <p>We dig into the problem with you, map the real workflow, and shape a technical plan before a
                            line of code is written.</p>
                    </div>
                    <div class="step" data-reveal>
                        <div class="step-line"></div>
                        <div class="step-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <path d="M8 9l-4 3 4 3M16 9l4 3-4 3M13.5 5l-3 14" />
                            </svg>
                        </div>
                        <span class="step-index">02</span>
                        <h3>Develop</h3>
                        <p>Engineering in short, visible cycles — you see working software early and often, not a single
                            reveal at the end.</p>
                    </div>
                    <div class="step" data-reveal>
                        <div class="step-line"></div>
                        <div class="step-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <path d="M4 12l6 6L20 6" />
                            </svg>
                        </div>
                        <span class="step-index">03</span>
                        <h3>Deliver</h3>
                        <p>We ship to production, hand over clean documentation, and stay on for support as the product
                            grows.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="why">
            <div class="why-bg" aria-hidden="true">
                <svg class="why-bg-svg" viewBox="0 0 1200 800" preserveAspectRatio="xMidYMid slice">
                    <defs>
                        <radialGradient id="whyGlow" cx="50%" cy="50%" r="50%">
                            <stop offset="0%" stop-color="rgba(58,99,234,0.16)" />
                            <stop offset="100%" stop-color="rgba(58,99,234,0)" />
                        </radialGradient>
                    </defs>
                    <circle cx="180" cy="700" r="360" fill="url(#whyGlow)" />
                    <circle cx="1050" cy="80" r="300" fill="url(#whyGlow)" />
                </svg>
            </div>
            <div class="wrap why" style="position:relative; z-index:1;">
                <div class="why-copy" data-reveal>
                    <p class="eyebrow">Why CU NextGen</p>
                    <h2 style="font-size:clamp(26px,3vw,34px); margin:16px 0 20px;">Engineering-led, not sales-led.
                    </h2>
                    <p>We're a technology team first. Every project is scoped, estimated and built by the engineers
                        who'll actually maintain it — so what you're quoted is what you get, and what you get keeps
                        working after launch.</p>
                    <p>No black-box handoffs. You get documented code, a clear architecture, and a team that answers the
                        phone after go-live.</p>

                    <!-- Code-editor style graphic: a small, fully code-generated "terminal card"
             with a blinking cursor and animated syntax-highlighted lines to visually
             reinforce "engineering-led". Edit the text lines directly below. -->
                    <div class="code-card">
                        <div class="code-card-bar">
                            <span class="dot dot-r"></span><span class="dot dot-y"></span><span
                                class="dot dot-g"></span>
                            <span class="code-card-title">deploy.sh</span>
                        </div>
                        <div class="code-card-body">
                            <div class="code-line"><span class="tok-com">// build, test, ship — no black box</span>
                            </div>
                            <div class="code-line"><span class="tok-kw">run</span> <span class="tok-str">tests</span>
                                <span class="tok-ok">✓ passed</span></div>
                            <div class="code-line"><span class="tok-kw">build</span> <span
                                    class="tok-str">production</span> <span class="tok-ok">✓ done</span></div>
                            <div class="code-line"><span class="tok-kw">deploy</span> <span
                                    class="tok-str">cu-nextgen/app</span> <span class="tok-cursor">▍</span></div>
                        </div>
                    </div>
                </div>
                <div class="why-list" data-reveal>
                    <div class="why-item">
                        <span class="mark">→</span>
                        <div>
                            <h4>Direct engineering access</h4>
                            <p>You talk to the people writing the code, not an account layer.</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <span class="mark">→</span>
                        <div>
                            <h4>Clear, fixed-scope estimates</h4>
                            <p>Pricing and timelines are set before work starts, and tracked openly as we go.</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <span class="mark">→</span>
                        <div>
                            <h4>Built to hand over</h4>
                            <p>Clean code, documentation and infrastructure your own team can pick up any time.</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <span class="mark">→</span>

                        <div>
                            <h4>Support after launch</h4>
                            <p>We stay on for monitoring, fixes and iteration once the product is live.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="stack" id="stack">
            <p class="stack-label">Technologies we work in</p>
            <div class="marquee">
                <div class="marquee-track">
                    <span>React</span><span>Next.js</span><span>Node.js</span><span>TypeScript</span><span>Python</span><span>PostgreSQL</span><span>AWS</span><span>Docker</span><span>Kubernetes</span><span>Flutter</span><span>GraphQL</span><span>Django</span>
                    <span aria-hidden="true">React</span><span aria-hidden="true">Next.js</span><span
                        aria-hidden="true">Node.js</span><span aria-hidden="true">TypeScript</span><span
                        aria-hidden="true">Python</span><span aria-hidden="true">PostgreSQL</span><span
                        aria-hidden="true">AWS</span><span aria-hidden="true">Docker</span><span
                        aria-hidden="true">Kubernetes</span><span aria-hidden="true">Flutter</span><span
                        aria-hidden="true">GraphQL</span><span aria-hidden="true">Django</span>
                </div>
            </div>
        </section>

        <section class="cta-band">
            <div class="pixel-field"><canvas class="pixels" id="ctaCanvas"></canvas></div>
            <div class="wrap" style="position:relative; z-index:2;">
                <p class="eyebrow" style="justify-content:center;">Let's talk</p>
                <h2>Have a product to build?</h2>
                <p>Tell us what you're trying to ship — we'll reply with next steps within one business day.</p>
                <a href="#contact" class="btn btn-primary">Start a project →</a>
            </div>
        </section>

        <section id="contact">
            <div class="wrap contact-grid">
                <div class="contact-info" data-reveal>
                    <p class="eyebrow">Contact</p>
                    <h2 style="font-size:clamp(26px,3vw,34px); margin-top:16px;">Tell us about your project.</h2>
                    <p style="color:var(--text-mute); margin-top:14px; font-size:15px;">Fill out the form or reach us
                        directly — we usually reply within one business day.</p>
                    <dl>
                        <div>
                            <dt>Email</dt>
                            <dd>hello@cunextgen.tech</dd>
                        </div>
                        <div>
                            <dt>Location</dt>
                            <dd>Add your office address here</dd>
                        </div>
                        <div>
                            <dt>Response time</dt>
                            <dd>Within 1 business day</dd>
                        </div>
                    </dl>
                </div>
                <form data-reveal
                    onsubmit="event.preventDefault(); this.querySelector('.form-note').textContent='Thanks — this is a demo form, connect it to your email or CRM to go live.';">
                    <div class="field">
                        <label for="name">Name</label>
                        <input id="name" name="name" type="text" required placeholder="Your name">
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" required placeholder="you@company.com">
                    </div>
                    <div class="field">
                        <label for="project">Project type</label>
                        <input id="project" name="project" type="text"
                            placeholder="e.g. Web app, mobile app, cloud migration">
                    </div>
                    <div class="field">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" required placeholder="What are you trying to build?"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="align-self:flex-start;">Send message
                        →</button>
                    <p class="form-note">This form is a front-end demo — connect it to your email, CRM, or a form
                        service to receive submissions.</p>
                </form>
            </div>
        </section>

    </main>

    <footer>
        <div class="wrap">
            <div class="footer-top">
                <a href="#top" class="footer-brand">
                    <img src="data:image/jpeg;base64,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"
                        alt="CU NextGen Technology logo">
                    <div>
                        <div class="brand-name">CU <span>NextGen</span> Technology</div>
                        <div class="brand-tag">Innovate · Develop · Deliver</div>
                    </div>
                </a>
                <div class="footer-links">
                    <div class="footer-col">
                        <h5>Studio</h5>
                        <a href="#services">Services</a>
                        <a href="#process">Process</a>
                        <a href="#why">Why Us</a>
                    </div>
                    <div class="footer-col">
                        <h5>Connect</h5>
                        <a href="#contact">Contact</a>
                        <a href="mailto:hello@cunextgen.tech">Email</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© 2026 CU NextGen Technology. All rights reserved.</span>
                <span>Built to ship.</span>
            </div>
        </div>
    </footer>

    <script>
        // Reveal-on-scroll
        const revealEls = document.querySelectorAll('[data-reveal]');
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    io.unobserve(e.target);
                }
            });
        }, {
            threshold: 0.15
        });
        revealEls.forEach(el => io.observe(el));

        const stepEls = document.querySelectorAll('.step');
        const stepIo = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('in-view');
                }
            });
        }, {
            threshold: 0.4
        });
        stepEls.forEach(el => stepIo.observe(el));

        // Pixel-dissolve signature canvas: squares drifting and linking,
        // echoing the cascading cubes in the logo mark. Denser + faster + networked.
        function initPixelCanvas(id, density) {
            const canvas = document.getElementById(id);
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let w, h, squares = [],
                t = 0;
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const linkDist = 90 * devicePixelRatio;

            function resize() {
                const rect = canvas.parentElement.getBoundingClientRect();
                w = canvas.width = rect.width * devicePixelRatio;
                h = canvas.height = rect.height * devicePixelRatio;
                canvas.style.width = rect.width + 'px';
                canvas.style.height = rect.height + 'px';
                const count = Math.max(26, Math.floor((rect.width * rect.height) / density));
                squares = Array.from({
                    length: count
                }).map(() => ({
                    x: Math.random() * w,
                    y: Math.random() * h,
                    s: (Math.random() * 5 + 2) * devicePixelRatio,
                    vy: (Math.random() * 0.55 + 0.25) * devicePixelRatio,
                    vx: (Math.random() - 0.5) * 0.5 * devicePixelRatio,
                    baseO: Math.random() * 0.5 + 0.25,
                    phase: Math.random() * Math.PI * 2,
                    blue: Math.random() > 0.3
                }));
            }
            resize();
            window.addEventListener('resize', resize);

            function draw() {
                ctx.clearRect(0, 0, w, h);
                t += 0.02;

                // connecting lines for a networked / circuit feel
                for (let i = 0; i < squares.length; i++) {
                    for (let j = i + 1; j < squares.length; j++) {
                        const a = squares[i],
                            b = squares[j];
                        const dx = a.x - b.x,
                            dy = a.y - b.y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < linkDist) {
                            ctx.strokeStyle = `rgba(92,133,255,${(1-dist/linkDist)*0.18})`;
                            ctx.lineWidth = 1;
                            ctx.beginPath();
                            ctx.moveTo(a.x, a.y);
                            ctx.lineTo(b.x, b.y);
                            ctx.stroke();
                        }
                    }
                }

                squares.forEach(p => {
                    const o = p.baseO + Math.sin(t * 2 + p.phase) * 0.22; // twinkle
                    ctx.fillStyle = p.blue ? `rgba(92,133,255,${Math.max(0,o)})` :
                        `rgba(123,133,147,${Math.max(0,o)})`;
                    ctx.fillRect(p.x, p.y, p.s, p.s);
                    if (!prefersReduced) {
                        p.y -= p.vy;
                        p.x += p.vx + Math.sin(t + p.phase) * 0.3 * devicePixelRatio;
                        if (p.y < -p.s) {
                            p.y = h + p.s;
                            p.x = Math.random() * w;
                        }
                        if (p.x < -p.s) p.x = w + p.s;
                        if (p.x > w + p.s) p.x = -p.s;
                    }
                });
                requestAnimationFrame(draw);
            }
            draw();
        }
        initPixelCanvas('heroCanvas', 4500);
        initPixelCanvas('logoCanvas', 1400);
        initPixelCanvas('ctaCanvas', 5500);
    </script>

</body>

</html>
