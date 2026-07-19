<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>RayLang — Secure Banking Language</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        /* ───── RESET & BASE ───── */
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg-primary: #f5f7fa;
            --bg-secondary: #eef2f6;
            --bg-card: #ffffff;
            --bg-card-hover: #f8fafc;
            --text-primary: #1a202c;
            --text-secondary: #2d3748;
            --text-muted: #4a5568;
            --accent-1: #00b894;
            --accent-2: #00a67e;
            --accent-3: #008b6e;
            --gradient: linear-gradient(135deg, #00b894, #00a67e);
            --gradient-soft: linear-gradient(135deg, rgba(0, 184, 148, 0.08), rgba(0, 166, 126, 0.08));
            --border-color: rgba(0, 184, 148, 0.15);
            --radius: 16px;
            --radius-sm: 10px;
            --shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
            --shadow-hover: 0 16px 48px rgba(0, 0, 0, 0.08);
            --transition: 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
        }

        ::selection {
            background: var(--accent-1);
            color: #fff;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ───── SCROLLBAR ───── */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--accent-1);
            border-radius: 10px;
        }

        /* ───── GLOW ORB ───── */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            pointer-events: none;
            z-index: 0;
            opacity: 0.12;
        }
        .orb--1 {
            width: 500px;
            height: 500px;
            top: -150px;
            right: -150px;
            background: var(--accent-1);
        }
        .orb--2 {
            width: 400px;
            height: 400px;
            bottom: -100px;
            left: -100px;
            background: var(--accent-2);
        }
        .orb--3 {
            width: 300px;
            height: 300px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: var(--accent-3);
            opacity: 0.04;
        }

        /* ───── NAVBAR ───── */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 16px 0;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px) saturate(1.2);
            border-bottom: 1px solid rgba(0, 184, 148, 0.08);
            transition: var(--transition);
        }
        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        }

        .navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: -0.5px;
            flex-shrink: 0;
        }
        .nav-logo .logo-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: #fff;
            box-shadow: 0 4px 12px rgba(0, 184, 148, 0.25);
        }
        .nav-logo span {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
        }
        .nav-links a,
        .dropdown-toggle {
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-secondary);
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            user-select: none;
            background: none;
            border: none;
            font-family: inherit;
        }
        .nav-links a:hover,
        .dropdown-toggle:hover {
            color: var(--text-primary);
            background: rgba(0, 184, 148, 0.06);
        }
        .nav-links a.active {
            color: #fff;
            background: var(--gradient);
        }
        .nav-links a .badge {
            background: var(--accent-3);
            color: #fff;
            font-size: 0.6rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            margin-left: 4px;
            vertical-align: top;
        }

        /* ───── DROPDOWN ───── */
        .dropdown {
            position: relative;
        }
        .dropdown-toggle i {
            font-size: 0.65rem;
            transition: transform 0.3s ease;
            margin-left: 2px;
        }
        .dropdown:hover .dropdown-toggle i {
            transform: rotate(180deg);
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            min-width: 180px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            box-shadow: var(--shadow-hover);
            padding: 8px 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(4px);
            transition: var(--transition);
            z-index: 100;
            list-style: none;
        }
        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .dropdown-menu li a {
            display: block;
            padding: 8px 20px;
            border-radius: 0;
            font-weight: 500;
            font-size: 0.85rem;
        }
        .dropdown-menu li a:hover {
            background: rgba(0, 184, 148, 0.06);
            color: var(--text-primary);
        }

        /* ───── NAV ACTIONS ───── */
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            background: transparent;
            color: var(--text-primary);
        }
        .btn--primary {
            background: var(--gradient);
            color: #fff;
            box-shadow: 0 4px 16px rgba(0, 184, 148, 0.25);
        }
        .btn--primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(0, 184, 148, 0.3);
        }
        .btn--ghost {
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
        }
        .btn--ghost:hover {
            border-color: var(--accent-1);
            color: var(--text-primary);
            background: rgba(0, 184, 148, 0.04);
        }
        .btn--small {
            padding: 6px 16px;
            font-size: 0.8rem;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
        }
        .hamburger span {
            display: block;
            width: 26px;
            height: 2.5px;
            background: var(--text-primary);
            border-radius: 4px;
            transition: var(--transition);
        }
        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }
        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }
        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg) translate(5px, -5px);
        }

        /* ───── HERO ───── */
        .hero {
            position: relative;
            z-index: 1;
            padding: 140px 0 80px;
            text-align: center;
            overflow: hidden;
        }
        .hero .container {
            position: relative;
            z-index: 2;
        }

        .hero-tag {
            display: inline-block;
            padding: 6px 20px;
            border-radius: 40px;
            background: rgba(0, 184, 148, 0.06);
            border: 1px solid rgba(0, 184, 148, 0.12);
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--accent-1);
            letter-spacing: 0.3px;
            margin-bottom: 28px;
            backdrop-filter: blur(4px);
        }
        .hero-tag i {
            margin-right: 6px;
        }

        .hero h1 {
            font-size: clamp(3rem, 8vw, 5.2rem);
            font-weight: 900;
            line-height: 1.05;
            letter-spacing: -2px;
            margin-bottom: 20px;
        }
        .hero h1 .highlight {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            max-width: 640px;
            margin: 0 auto 40px;
            font-size: 1.2rem;
            color: var(--text-secondary);
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 14px;
        }
        .hero-actions .btn {
            padding: 14px 34px;
            font-size: 1rem;
        }

        .hero-stats {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 48px;
            margin-top: 56px;
            padding-top: 40px;
            border-top: 1px solid var(--border-color);
        }
        .hero-stats .stat {
            text-align: center;
        }
        .hero-stats .stat .num {
            font-size: 2rem;
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-stats .stat .label {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* ───── CODE SHOWCASE ───── */
        .code-showcase {
            position: relative;
            z-index: 1;
            padding: 20px 0 80px;
        }
        .code-showcase .container {
            position: relative;
            z-index: 2;
        }

        .code-block {
            background: var(--bg-secondary);
            border-radius: var(--radius);
            border: 1px solid var(--border-color);
            overflow: hidden;
            box-shadow: var(--shadow);
            max-width: 820px;
            margin: 0 auto;
        }
        .code-block .code-header {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 14px 20px;
            background: rgba(0, 0, 0, 0.02);
            border-bottom: 1px solid var(--border-color);
        }
        .code-block .code-header .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        .code-block .code-header .dot--red {
            background: #ff5f5f;
        }
        .code-block .code-header .dot--yellow {
            background: #ffbd2e;
        }
        .code-block .code-header .dot--green {
            background: #28c840;
        }
        .code-block .code-header .file-name {
            margin-left: 12px;
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .code-block pre {
            padding: 24px 28px;
            overflow-x: auto;
            font-family: 'JetBrains Mono', 'Fira Code', monospace;
            font-size: 0.9rem;
            line-height: 1.8;
            color: var(--text-secondary);
        }
        .code-block pre .kw {
            color: #d63384;
        }
        .code-block pre .fn {
            color: #0d6efd;
        }
        .code-block pre .str {
            color: #198754;
        }
        .code-block pre .num {
            color: #fd7e14;
        }
        .code-block pre .cmt {
            color: #6c757d;
            font-style: italic;
        }
        .code-block pre .op {
            color: #0dcaf0;
        }
        .code-block pre .type {
            color: #6f42c1;
        }

        /* ───── SECTION COMMON ───── */
        .section {
            position: relative;
            z-index: 1;
            padding: 80px 0;
        }
        .section .container {
            position: relative;
            z-index: 2;
        }

        .section-label {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--accent-1);
            margin-bottom: 12px;
        }

        .section-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 16px;
        }
        .section-title .highlight {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-desc {
            max-width: 600px;
            color: var(--text-secondary);
            font-size: 1.1rem;
            line-height: 1.7;
        }

        .text-center {
            text-align: center;
        }
        .mx-auto {
            margin-left: auto;
            margin-right: auto;
        }

        /* ───── FEATURES / GRID ───── */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin-top: 48px;
        }
        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 32px 28px;
            transition: var(--transition);
            cursor: default;
            box-shadow: var(--shadow);
        }
        .feature-card:hover {
            transform: translateY(-6px);
            background: var(--bg-card-hover);
            border-color: rgba(0, 184, 148, 0.2);
            box-shadow: var(--shadow-hover);
        }
        .feature-card .icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: var(--gradient-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--accent-1);
            margin-bottom: 18px;
        }
        .feature-card h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .feature-card p {
            font-size: 0.95rem;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* ───── DOWNLOAD ───── */
        .download-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        .download-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 28px 24px;
            text-align: center;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }
        .download-card:hover {
            background: var(--bg-card-hover);
            border-color: rgba(0, 184, 148, 0.2);
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }
        .download-card .os-icon {
            font-size: 2.4rem;
            margin-bottom: 12px;
            color: var(--accent-2);
        }
        .download-card h4 {
            font-weight: 700;
            margin-bottom: 4px;
        }
        .download-card .ver {
            font-size: 0.8rem;
            color: var(--text-muted);
        }
        .download-card .btn {
            margin-top: 14px;
        }

        /* ───── PLAYGROUND ───── */
        .playground-box {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 40px;
            margin-top: 40px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            box-shadow: var(--shadow);
        }
        .playground-box .info h3 {
            font-size: 1.4rem;
            font-weight: 700;
        }
        .playground-box .info p {
            color: var(--text-secondary);
            margin-top: 6px;
        }
        .playground-box .btn {
            flex-shrink: 0;
        }

        /* ───── EXAMPLES ───── */
        .examples-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin-top: 40px;
        }
        .example-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 24px 28px;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }
        .example-card:hover {
            background: var(--bg-card-hover);
            border-color: rgba(0, 184, 148, 0.2);
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }
        .example-card .title {
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .example-card .title i {
            color: var(--accent-1);
        }
        .example-card .desc {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin: 8px 0 12px;
        }
        .example-card .tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .example-card .tags span {
            font-size: 0.7rem;
            font-weight: 600;
            padding: 3px 12px;
            border-radius: 20px;
            background: rgba(0, 184, 148, 0.06);
            color: var(--accent-1);
            border: 1px solid rgba(0, 184, 148, 0.08);
        }

        /* ───── ROADMAP ───── */
        .roadmap-timeline {
            margin-top: 48px;
            display: flex;
            flex-direction: column;
            gap: 0;
            position: relative;
            padding-left: 32px;
        }
        .roadmap-timeline::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 12px;
            bottom: 12px;
            width: 2px;
            background: var(--border-color);
        }
        .roadmap-item {
            position: relative;
            padding: 20px 0 20px 32px;
            border-left: 2px solid transparent;
            transition: var(--transition);
        }
        .roadmap-item::before {
            content: '';
            position: absolute;
            left: -30px;
            top: 26px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--bg-primary);
            border: 2px solid var(--accent-1);
        }
        .roadmap-item.done::before {
            background: var(--accent-1);
        }
        .roadmap-item .tag {
            display: inline-block;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 2px 14px;
            border-radius: 20px;
            background: rgba(0, 184, 148, 0.06);
            color: var(--accent-1);
            margin-bottom: 4px;
        }
        .roadmap-item .tag.done {
            background: rgba(0, 184, 148, 0.1);
            color: var(--accent-3);
        }
        .roadmap-item h4 {
            font-weight: 700;
            font-size: 1.05rem;
        }
        .roadmap-item p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* ───── BLOG ───── */
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin-top: 40px;
        }
        .blog-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 28px;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }
        .blog-card:hover {
            background: var(--bg-card-hover);
            border-color: rgba(0, 184, 148, 0.2);
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }
        .blog-card .date {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .blog-card h4 {
            font-weight: 700;
            font-size: 1.1rem;
            margin: 8px 0 6px;
        }
        .blog-card p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        .blog-card .read-more {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 14px;
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--accent-1);
            transition: var(--transition);
        }
        .blog-card .read-more:hover {
            gap: 12px;
        }

        /* ───── COMMUNITY ───── */
        .community-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        .community-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 28px 20px;
            text-align: center;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }
        .community-card:hover {
            background: var(--bg-card-hover);
            border-color: rgba(0, 184, 148, 0.2);
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }
        .community-card .icon {
            font-size: 2.2rem;
            margin-bottom: 10px;
            color: var(--accent-2);
        }
        .community-card h4 {
            font-weight: 700;
            font-size: 1rem;
        }
        .community-card .handle {
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        /* ───── GITHUB CTA ───── */
        .github-cta {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 48px 40px;
            margin-top: 40px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            box-shadow: var(--shadow);
        }
        .github-cta .info h3 {
            font-size: 1.4rem;
            font-weight: 700;
        }
        .github-cta .info p {
            color: var(--text-secondary);
            margin-top: 4px;
        }
        .github-cta .stars {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .github-cta .stars .count {
            font-size: 1.6rem;
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ───── FOOTER ───── */
        .footer {
            position: relative;
            z-index: 1;
            padding: 48px 0 32px;
            border-top: 1px solid var(--border-color);
            margin-top: 20px;
        }
        .footer .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
        }
        .footer .copy {
            color: var(--text-muted);
            font-size: 0.85rem;
        }
        .footer .socials {
            display: flex;
            gap: 16px;
        }
        .footer .socials a {
            color: var(--text-muted);
            font-size: 1.2rem;
            transition: var(--transition);
        }
        .footer .socials a:hover {
            color: var(--text-primary);
        }

        /* ───── RESPONSIVE ───── */
        @media (max-width: 992px) {
            .nav-links {
                position: fixed;
                top: 0;
                right: -320px;
                width: 300px;
                height: 100vh;
                background: var(--bg-card);
                flex-direction: column;
                padding: 80px 24px 40px;
                gap: 2px;
                border-left: 1px solid var(--border-color);
                transition: var(--transition);
                overflow-y: auto;
                align-items: stretch;
                box-shadow: var(--shadow);
            }
            .nav-links.open {
                right: 0;
            }
            .nav-links a,
            .dropdown-toggle {
                padding: 14px 18px;
                font-size: 1rem;
                justify-content: flex-start;
                width: 100%;
                border-radius: 8px;
            }
            .dropdown {
                width: 100%;
            }
            .dropdown-menu {
                position: static;
                box-shadow: none;
                border: none;
                border-radius: 0;
                padding: 0 0 0 20px;
                opacity: 1;
                visibility: visible;
                transform: none;
                display: none;
                background: transparent;
                width: 100%;
            }
            .dropdown.open .dropdown-menu {
                display: block;
            }
            .dropdown-menu li a {
                padding: 10px 16px;
                font-size: 0.95rem;
                border-radius: 8px;
            }
            .hamburger {
                display: flex;
            }
            .nav-actions .btn--ghost {
                display: none;
            }
            .hero {
                padding: 120px 0 60px;
            }
            .hero-stats {
                gap: 28px;
            }
            .github-cta {
                flex-direction: column;
                text-align: center;
            }
            .github-cta .stars {
                justify-content: center;
            }
        }

        @media (max-width: 600px) {
            .hero h1 {
                font-size: 2.6rem;
            }
            .hero p {
                font-size: 1rem;
            }
            .hero-actions .btn {
                width: 100%;
                justify-content: center;
            }
            .section {
                padding: 60px 0;
            }
            .playground-box {
                flex-direction: column;
                text-align: center;
            }
            .code-block pre {
                font-size: 0.75rem;
                padding: 16px;
            }
            .footer .container {
                flex-direction: column;
                text-align: center;
            }
        }

        /* ───── UTILITIES ───── */
        .gap-8 {
            gap: 8px;
        }
        .mt-8 {
            margin-top: 8px;
        }
        .mt-16 {
            margin-top: 16px;
        }
        .mt-24 {
            margin-top: 24px;
        }
        .mt-40 {
            margin-top: 40px;
        }
        .flex-center {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .inline-flex {
            display: inline-flex;
            align-items: center;
        }
        .text-gradient {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body>

    <!-- ─── ORBS ─── -->
    <div class="orb orb--1"></div>
    <div class="orb orb--2"></div>
    <div class="orb orb--3"></div>

    <!-- ─── NAVBAR ─── -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="#" class="nav-logo">
                <span class="logo-icon"><i class="fas fa-shield-alt"></i></span>
                <span>RayLang</span>
            </a>

            <ul class="nav-links" id="navLinks">
                <li><a href="#home" class="active">Home</a></li>

                <!-- Learn Dropdown -->
                <li class="dropdown">
                    <span class="dropdown-toggle" role="button" tabindex="0">
                        Learn <i class="fas fa-chevron-down"></i>
                    </span>
                    <ul class="dropdown-menu">
                        <li><a href="#docs">Documentation</a></li>
                        <li><a href="#examples">Examples</a></li>
                        <li><a href="#roadmap">Roadmap</a></li>
                    </ul>
                </li>

                <!-- Tools Dropdown -->
                <li class="dropdown">
                    <span class="dropdown-toggle" role="button" tabindex="0">
                        Tools <i class="fas fa-chevron-down"></i>
                    </span>
                    <ul class="dropdown-menu">
                        <li><a href="#download">Download</a></li>
                        <li><a href="#playground">Playground</a></li>
                    </ul>
                </li>

                <!-- Community Dropdown -->
                <li class="dropdown">
                    <span class="dropdown-toggle" role="button" tabindex="0">
                        Community <i class="fas fa-chevron-down"></i>
                    </span>
                    <ul class="dropdown-menu">
                        <li><a href="#blog">Blog</a></li>
                        <li><a href="#community">Community</a></li>
                    </ul>
                </li>

                <li><a href="#github">GitHub <span class="badge">v2.0</span></a></li>
            </ul>

            <div class="nav-actions">
                <a href="#" class="btn btn--ghost btn--small">Sign In</a>
                <button class="hamburger" id="hamburger" aria-label="Toggle menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- ─── HOME / HERO ─── -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-tag">
                <i class="fas fa-lock"></i> Built for Banking — v2.0.0 Released July 2026
            </div>
            <h1>
                Secure, <br /><span class="highlight">Object‑Oriented</span> Banking Language
            </h1>
            <p>
                RayLang is a statically‑typed language designed for financial systems.
                With built‑in security, full OOP support, and zero‑cost abstractions,
                it helps you write reliable, auditable, and high‑performance code.
            </p>
            <div class="hero-actions">
                <a href="#download" class="btn btn--primary">
                    <i class="fas fa-download"></i> Download v2.0
                </a>
                <a href="#playground" class="btn btn--ghost">
                    <i class="fas fa-play"></i> Try Playground
                </a>
                <a href="#docs" class="btn btn--ghost">
                    <i class="fas fa-book"></i> Read Docs
                </a>
            </div>

            <div class="hero-stats">
                <div class="stat">
                    <div class="num">2.0</div>
                    <div class="label">Latest Version</div>
                </div>
                <div class="stat">
                    <div class="num">8.4k</div>
                    <div class="label">GitHub Stars</div>
                </div>
                <div class="stat">
                    <div class="num">180+</div>
                    <div class="label">Banks &amp; Fintechs</div>
                </div>
                <div class="stat">
                    <div class="num">5.2k</div>
                    <div class="label">Community Members</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── CODE SHOWCASE ─── -->
    <div class="code-showcase">
        <div class="container">
            <div class="code-block">
                <div class="code-header">
                    <span class="dot dot--red"></span>
                    <span class="dot dot--yellow"></span>
                    <span class="dot dot--green"></span>
                    <span class="file-name">account.ray</span>
                </div>
                <pre>
                    <span class="cmt">// OOP example: Bank Account with transaction safety</span>
                    <span class="kw">import</span> <span class="type">Security</span>, <span class="type">Logger</span>

                    <span class="kw">class</span> <span class="type">BankAccount</span> {
                    <span class="kw">private</span> <span class="type">Decimal</span> balance
                    <span class="kw">private</span> <span class="type">String</span>   accountId

                    <span class="kw">fn</span> <span class="fn">new</span>(id: <span class="type">String</span>, initial: <span class="type">Decimal</span>) {
                    <span class="kw">self</span>.accountId = id
                    <span class="kw">self</span>.balance   = <span class="fn">Security</span>::<span class="fn">validate</span>(initial)
                    }

                    <span class="kw">fn</span> <span class="fn">deposit</span>(amount: <span class="type">Decimal</span>) -> <span class="type">Result</span>&lt;<span class="type">Decimal</span>&gt; {
                    <span class="kw">if</span> amount <= <span class="num">0</span> { <span class="kw">return</span> <span class="fn">Err</span>(<span class="str">"Invalid amount"</span>) }
                    <span class="kw">let</span> newBalance = <span class="kw">self</span>.balance + amount
                    <span class="kw">self</span>.balance = <span class="fn">Security</span>::<span class="fn">audit</span>(newBalance)
                    <span class="fn">Logger</span>::<span class="fn">info</span>(<span class="str">"Deposit "</span> + amount.<span class="fn">to_string</span>())
                    <span class="kw">return</span> <span class="fn">Ok</span>(<span class="kw">self</span>.balance)
                    }

                    <span class="kw">fn</span> <span class="fn">withdraw</span>(amount: <span class="type">Decimal</span>) -> <span class="type">Result</span>&lt;<span class="type">Decimal</span>&gt; {
                    <span class="kw">if</span> amount > <span class="kw">self</span>.balance { <span class="kw">return</span> <span class="fn">Err</span>(<span class="str">"Insufficient funds"</span>) }
                    <span class="kw">let</span> newBalance = <span class="kw">self</span>.balance - amount
                    <span class="kw">self</span>.balance = <span class="fn">Security</span>::<span class="fn">audit</span>(newBalance)
                    <span class="fn">Logger</span>::<span class="fn">info</span>(<span class="str">"Withdrawal "</span> + amount.<span class="fn">to_string</span>())
                    <span class="kw">return</span> <span class="fn">Ok</span>(<span class="kw">self</span>.balance)
                    }
                    }

                    <span class="kw">fn</span> <span class="fn">main</span>() {
                    <span class="kw">let</span> account = <span class="fn">BankAccount</span>::<span class="fn">new</span>(<span class="str">"CH-12345"</span>, <span class="num">1000.00</span>)
                    <span class="kw">let</span> _ = account.<span class="fn">deposit</span>(<span class="num">250.00</span>)
                    <span class="kw">let</span> _ = account.<span class="fn">withdraw</span>(<span class="num">75.00</span>)
                    <span class="fn">println</span>(<span class="str">"Final balance: "</span> + account.balance.<span class="fn">to_string</span>())
                    }
                </pre>
            </div>
        </div>
    </section>

    <!-- ─── FEATURES ─── -->
    <section class="section">
        <div class="container">
            <div class="text-center">
                <span class="section-label">Why RayLang</span>
                <h2 class="section-title">Built for <span class="highlight">Banking &amp; Finance</span></h2>
                <p class="section-desc mx-auto">
                    RayLang combines rigorous security, full OOP, and performance
                    to meet the strict demands of modern financial systems.
                </p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Security First</h3>
                    <p>Built‑in cryptography, input validation, and audit trails. Memory safety without garbage collection.</p>
                </div>
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-cubes"></i></div>
                    <h3>Full OOP Support</h3>
                    <p>Classes, inheritance, interfaces, and encapsulation — write clean, reusable banking logic.</p>
                </div>
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-check-double"></i></div>
                    <h3>Formal Verification</h3>
                    <p>Optional contract‑based design with pre/post‑conditions to ensure correctness.</p>
                </div>
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-code"></i></div>
                    <h3>Expressive &amp; Safe</h3>
                    <p>Pattern matching, algebraic types, and async/await — all with zero runtime overhead.</p>
                </div>
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-database"></i></div>
                    <h3>Financial Primitives</h3>
                    <p>Decimal, currency, and transaction types with built‑in rounding and precision handling.</p>
                </div>
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-link"></i></div>
                    <h3>Interoperability</h3>
                    <p>Seamless C/C++ and Swift interop — integrate with legacy banking systems.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── DOCUMENTATION ─── -->
    <section id="docs" class="section" style="padding-top: 40px;">
        <div class="container">
            <div class="text-center">
                <span class="section-label">Learn</span>
                <h2 class="section-title">Documentation</h2>
                <p class="section-desc mx-auto">
                    Everything you need to build secure banking applications with RayLang.
                </p>
            </div>
            <div class="features-grid" style="margin-top: 32px;">
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-rocket"></i></div>
                    <h3>Getting Started</h3>
                    <p>Install RayLang, set up your project, and write your first OOP banking module.</p>
                </div>
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-book-open"></i></div>
                    <h3>Language Guide</h3>
                    <p>Classes, inheritance, generics, async, security APIs, and financial types.</p>
                </div>
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-cog"></i></div>
                    <h3>Standard Library</h3>
                    <p>Full reference for security, cryptography, logging, and financial operations.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── DOWNLOAD ─── -->
    <section id="download" class="section">
        <div class="container">
            <div class="text-center">
                <span class="section-label">Install</span>
                <h2 class="section-title">Download <span class="highlight">RayLang</span></h2>
                <p class="section-desc mx-auto">
                    Choose your platform and start building secure financial systems.
                </p>
            </div>
            <div class="download-grid">
                <div class="download-card">
                    <div class="os-icon"><i class="fab fa-windows"></i></div>
                    <h4>Windows</h4>
                    <div class="ver">v2.0.0 · x64</div>
                    <a href="#" class="btn btn--primary btn--small"><i class="fas fa-download"></i> Download</a>
                </div>
                <div class="download-card">
                    <div class="os-icon"><i class="fab fa-apple"></i></div>
                    <h4>macOS</h4>
                    <div class="ver">v2.0.0 · ARM64 / x64</div>
                    <a href="#" class="btn btn--primary btn--small"><i class="fas fa-download"></i> Download</a>
                </div>
                <div class="download-card">
                    <div class="os-icon"><i class="fab fa-linux"></i></div>
                    <h4>Linux</h4>
                    <div class="ver">v2.0.0 · x64 / ARM</div>
                    <a href="#" class="btn btn--primary btn--small"><i class="fas fa-download"></i> Download</a>
                </div>
                <div class="download-card">
                    <div class="os-icon"><i class="fas fa-code"></i></div>
                    <h4>Source</h4>
                    <div class="ver">v2.0.0 · GitHub</div>
                    <a href="#" class="btn btn--primary btn--small"><i class="fab fa-github"></i> Clone</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── PLAYGROUND ─── -->
    <section id="playground" class="section">
        <div class="container">
            <div class="playground-box">
                <div class="info">
                    <span class="section-label" style="margin-bottom: 4px;">Interactive</span>
                    <h3>RayLang Playground</h3>
                    <p>Write, run, and share OOP banking code directly in your browser.</p>
                </div>
                <a href="#" class="btn btn--primary"><i class="fas fa-play"></i> Open Playground</a>
            </div>
        </div>
    </section>

    <!-- ─── EXAMPLES ─── -->
    <section id="examples" class="section">
        <div class="container">
            <div class="text-center">
                <span class="section-label">Showcase</span>
                <h2 class="section-title">Example <span class="highlight">Programs</span></h2>
                <p class="section-desc mx-auto">
                    See how RayLang models real‑world banking and financial scenarios.
                </p>
            </div>
            <div class="examples-grid">
                <div class="example-card">
                    <div class="title"><i class="fas fa-university"></i> Account Management</div>
                    <div class="desc">Full account lifecycle with deposits, withdrawals, interest, and audit logging.</div>
                    <div class="tags"><span>OOP</span><span>Security</span></div>
                </div>
                <div class="example-card">
                    <div class="title"><i class="fas fa-exchange-alt"></i> Payment Processing</div>
                    <div class="desc">Async payment routing with retries, idempotency, and fraud detection.</div>
                    <div class="tags"><span>Async</span><span>Fraud</span></div>
                </div>
                <div class="example-card">
                    <div class="title"><i class="fas fa-chart-pie"></i> Portfolio Risk</div>
                    <div class="desc">Real‑time risk analysis using immutable financial instruments.</div>
                    <div class="tags"><span>Data</span><span>Risk</span></div>
                </div>
                <div class="example-card">
                    <div class="title"><i class="fas fa-shield"></i> KYC / AML</div>
                    <div class="desc">Customer verification workflow with secure document handling.</div>
                    <div class="tags"><span>Compliance</span><span>Security</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── ROADMAP ─── -->
    <section id="roadmap" class="section">
        <div class="container">
            <div class="text-center">
                <span class="section-label">Progress</span>
                <h2 class="section-title">Roadmap</h2>
                <p class="section-desc mx-auto">
                    Our journey to make RayLang the gold standard for banking languages.
                </p>
            </div>
            <div class="roadmap-timeline">
                <div class="roadmap-item done">
                    <span class="tag done"><i class="fas fa-check"></i> Done</span>
                    <h4>v1.0 — Core OOP &amp; Security</h4>
                    <p>Classes, inheritance, memory safety, and basic cryptography.</p>
                </div>
                <div class="roadmap-item done">
                    <span class="tag done"><i class="fas fa-check"></i> Done</span>
                    <h4>v1.5 — Financial Primitives</h4>
                    <p>Decimal, currency, transaction types, and audit logging.</p>
                </div>
                <div class="roadmap-item">
                    <span class="tag">In Progress</span>
                    <h4>v2.0 — Formal Verification</h4>
                    <p>Contract‑based design, pre/post‑conditions, and proof assistants.</p>
                </div>
                <div class="roadmap-item">
                    <span class="tag">Planned</span>
                    <h4>v2.5 — Distributed Ledger</h4>
                    <p>Built‑in blockchain and distributed consensus for settlement.</p>
                </div>
                <div class="roadmap-item">
                    <span class="tag">Planned</span>
                    <h4>v3.0 — AI Fraud Detection</h4>
                    <p>Integrated ML pipelines for real‑time anomaly detection.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── BLOG ─── -->
    <section id="blog" class="section">
        <div class="container">
            <div class="text-center">
                <span class="section-label">Updates</span>
                <h2 class="section-title">From the <span class="highlight">Blog</span></h2>
                <p class="section-desc mx-auto">
                    News, tutorials, and insights from the RayLang team and community.
                </p>
            </div>
            <div class="blog-grid">
                <div class="blog-card">
                    <div class="date">July 15, 2026</div>
                    <h4>RayLang v2.0: Formal Verification</h4>
                    <p>Write correct banking code with compile‑time contract checking.</p>
                    <a href="#" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="blog-card">
                    <div class="date">June 30, 2026</div>
                    <h4>Building a Payment Gateway in 50 Lines</h4>
                    <p>Use async and OOP to build a resilient payment router.</p>
                    <a href="#" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="blog-card">
                    <div class="date">June 12, 2026</div>
                    <h4>Security Patterns in RayLang</h4>
                    <p>Encryption, secure logging, and audit trails for financial apps.</p>
                    <a href="#" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── COMMUNITY ─── -->
    <section id="community" class="section">
        <div class="container">
            <div class="text-center">
                <span class="section-label">Connect</span>
                <h2 class="section-title">Join the <span class="highlight">Community</span></h2>
                <p class="section-desc mx-auto">
                    Meet other developers building the future of banking with RayLang.
                </p>
            </div>
            <div class="community-grid">
                <a href="#" class="community-card">
                    <div class="icon"><i class="fab fa-discord"></i></div>
                    <h4>Discord</h4>
                    <div class="handle">5.2k members</div>
                </a>
                <a href="#" class="community-card">
                    <div class="icon"><i class="fab fa-reddit-alien"></i></div>
                    <h4>Reddit</h4>
                    <div class="handle">r/raylang</div>
                </a>
                <a href="#" class="community-card">
                    <div class="icon"><i class="fab fa-twitter"></i></div>
                    <h4>Twitter</h4>
                    <div class="handle">@raylang</div>
                </a>
                <a href="#" class="community-card">
                    <div class="icon"><i class="fab fa-youtube"></i></div>
                    <h4>YouTube</h4>
                    <div class="handle">RayLang Finance</div>
                </a>
                <a href="#" class="community-card">
                    <div class="icon"><i class="fas fa-comments"></i></div>
                    <h4>Forum</h4>
                    <div class="handle">discuss.raylang.dev</div>
                </a>
            </div>
        </div>
    </section>

    <!-- ─── GITHUB ─── -->
    <section id="github" class="section" style="padding-top: 20px;">
        <div class="container">
            <div class="github-cta">
                <div class="info">
                    <span class="section-label" style="margin-bottom: 2px;">Open Source</span>
                    <h3>RayLang on GitHub</h3>
                    <p>Contribute, report issues, or star the repository.</p>
                </div>
                <div class="stars">
                    <span class="count">⭐ 8.4k</span>
                    <a href="#" class="btn btn--primary"><i class="fab fa-github"></i> View on GitHub</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── FOOTER ─── -->
    <footer class="footer">
        <div class="container">
            <div class="copy">
                &copy; 2026 RayLang Foundation. MIT Licensed.
            </div>
            <div class="socials">
                <a href="#" aria-label="GitHub"><i class="fab fa-github"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="Discord"><i class="fab fa-discord"></i></a>
                <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="#" aria-label="Mastodon"><i class="fab fa-mastodon"></i></a>
            </div>
        </div>
    </footer>

    <!-- ─── SCRIPTS ─── -->
    <script>
        // Hamburger toggle
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('open');
        });

        // Close menu on link click (mobile)
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navLinks.classList.remove('open');
            });
        });

        // Dropdown toggle for mobile
        const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.closest('.dropdown');
                if (window.innerWidth <= 992) {
                    parent.classList.toggle('open');
                }
            });
        });

        // Close dropdowns when a sub-link is clicked (mobile)
        document.querySelectorAll('.dropdown-menu li a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 992) {
                    const parent = link.closest('.dropdown');
                    parent.classList.remove('open');
                    hamburger.classList.remove('active');
                    navLinks.classList.remove('open');
                }
            });
        });

        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        let lastScroll = 0;

        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            if (currentScroll > 30) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            lastScroll = currentScroll;
        });

        // Active nav link highlighting on scroll
        const sections = document.querySelectorAll('section[id]');
        const navLinksArray = document.querySelectorAll('.nav-links a');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 120;
                if (window.pageYOffset >= sectionTop) {
                    current = section.getAttribute('id');
                }
            });

            navLinksArray.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });

        // Smooth anchor scroll (no-jump)
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>

</body>
</html>