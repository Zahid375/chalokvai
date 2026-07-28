<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chalok Vai - Professional Driver Service</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #1a1a1a;
            overflow-x: hidden;
            background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            font-weight: 400;
        }

        /* Header */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.25rem;
            background: #ffffff;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            position: relative;
            top: 0;
            z-index: 100;
            height: 80px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            animation: headerFadeIn 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        @keyframes headerFadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            font-weight: 700;
            font-size: 1.375rem;
            color: #1a1a1a;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;

            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .logo:active {
            transform: scale(0.95);
        }

        .language-switch {
            position: absolute;
            left: 50%;
            top: 22%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(0, 0, 0, 0.5);
            font-size: 0.75rem;
            font-weight: 500;
            z-index: 2;
            background: rgba(0, 0, 0, 0.05);
            padding: 4px 12px;
            border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        .language-switch span {
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .language-switch span.active {
            color: #1a1a1a;
            font-weight: 700;
        }

        .language-switch span:hover {
            color: #1a1a1a;
            transform: translateY(-1px);
        }

        .language-switch span::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: #1a1a1a;
            transition: width 0.3s ease;
        }

        .language-switch span.active::after {
            width: 100%;
        }

        .language-switch .divider {
            height: 12px;
            width: 1px;
            background: rgba(0, 0, 0, 0.2);
            display: block;
        }

        .user-toggle {
            position: absolute;
            left: 50%;
            top: 100%;
            transform: translate(-50%, -50%);
            display: flex;
            background: #fff;
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 9999px;
            padding: 4px;
            gap: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin: 0;
            z-index: 2;
            overflow: hidden;
        }

        .user-toggle-slider {
            position: absolute;
            top: 4px;
            left: 0;
            height: calc(100% - 8px);
            width: 140px;
            /* Base width */
            background: #111;
            border-radius: 9999px;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .user-toggle button {
            padding: 0.75rem 1.5rem;
            /* Reduced horizontal padding */
            border: none;
            background: transparent !important;
            border-radius: 9999px;
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 500;
            transition: color 0.3s ease;
            color: #666;
            font-family: 'Poppins', sans-serif;
            min-width: 0;
            /* REMOVED FIXED WIDTH */
            position: relative;
            z-index: 1;
            outline: none;
            white-space: nowrap;
            /* Prevent wrapping */
        }

        .user-toggle button.active {
            color: #fff;
        }

        .header-left,
        .header-right {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            flex: 1;
        }

        .header-right {
            justify-content: flex-end;
        }

        .icon-btn {
            width: 48px;
            height: 48px;
            border: none;
            background: transparent;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #1a1a1a;
            position: relative;
        }

        .icon-btn:hover svg {
            transform: scale(1.1) rotate(5deg);
        }

        .icon-btn::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.06);
            transform: scale(0);
            transition: transform 0.3s ease;
        }

        .icon-btn:hover::after {
            transform: scale(1);
        }

        .icon-btn:active {
            transform: scale(0.92);
        }

        .icon-btn svg {
            width: 28px;
            height: 28px;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hide language button on mobile */
        .header-right .icon-btn {
            display: none;
        }

        .login-btn {
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
            color: #fff;
            text-decoration: none;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 2px 8px rgba(255, 107, 53, 0.3);
        }

        .login-btn:hover {
            background: linear-gradient(135deg, #e85a2a 0%, #e0851a 100%);
            box-shadow: 0 4px 12px rgba(255, 107, 53, 0.4);
        }

        .login-btn:active {
            transform: scale(0.96);
        }

        /* Hero Section - Mobile App Feel */
        .hero {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #1a1a1a 100%);
            background-size: 200% 200%;
            animation: gradientShift 15s ease infinite;
            color: #fff;
            padding: 2rem 1rem 2.5rem;
            min-height: calc(50vh - 64px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* User Hero Section with Background Image */
        .user-content .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url("{{ asset('assets/website/bangladeshi_driver_inside_hero.png') }}");
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            animation: none;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 107, 53, 0.1) 0%, transparent 70%);
            animation: pulse 8s ease-in-out infinite;
        }

        @keyframes gradientShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.5;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }

        .hero h1 {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 0.75rem;
            line-height: 1.2;
            letter-spacing: -0.6px;
            position: relative;
            z-index: 1;
        }

        .hero p {
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            opacity: 0.85;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.5;
            position: relative;
            z-index: 1;
        }

        .cta-buttons {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 14px;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            letter-spacing: -0.2px;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn:active::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
            color: #fff;
            box-shadow: 0 8px 24px rgba(255, 107, 53, 0.4);
            border: none;
        }

        .btn-primary:active {
            transform: scale(0.96) translateY(1px);
            box-shadow: 0 4px 16px rgba(255, 107, 53, 0.5);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary:active {
            transform: scale(0.96);
            background: rgba(255, 255, 255, 0.25);
        }

        /* Services Section - Modern Dark Theme */
        .services {
            padding: 4rem 1.25rem;
            background: #ffffff;
            color: #1a1a1a;
            position: relative;
        }



        .services h2 {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 2.5rem;
            color: #1a1a1a;
            letter-spacing: -0.5px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .service-cards {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1rem;
        }


        /* Service Card Styles */
        .service-card {
            flex: 0 1 320px;
            /* Wider cards to match screenshot */
            min-width: 280px;
            max-width: 400px;
            aspect-ratio: 16/9;
            /* Enforce wide rectangular shape */
            background: #111;
            padding: 2rem 1rem;
            border-radius: 24px;
            text-align: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 107, 53, 0.1) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-10px) scale(1.02);
            background: #000;
            border-color: rgba(255, 107, 53, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .service-card:hover::before {
            opacity: 1;
        }

        .service-card:active {
            transform: scale(0.95);
        }

        .service-card:nth-child(1),
        .service-card:nth-child(2),
        .service-card:nth-child(3) {
            background: #111;
        }

        .select-hint {
            position: absolute;
            bottom: 1rem;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            font-size: 0.625rem;
            font-weight: 700;
            color: #FF6B35;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .service-card:hover .select-hint {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        .service-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 1rem;
            background: rgba(255, 107, 53, 0.1);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            z-index: 1;
        }

        .service-card:hover .service-icon {
            background: #FF6B35;
            transform: rotate(10deg) scale(1.1);
            box-shadow: 0 0 20px rgba(255, 107, 53, 0.6);
        }

        .service-icon svg {
            width: 28px;
            height: 28px;
            transition: all 0.3s ease;
        }

        .service-card:hover .service-icon svg {
            stroke: #fff !important;
        }

        .service-card h3 {
            font-size: 0.875rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.4;
            letter-spacing: 0.2px;
            margin: 0 0 1rem;
            transition: color 0.3s ease;
        }

        .service-card:hover h3 {
            color: #fff;
        }

        /* How It Works Section - Redesigned */
        .how-it-works {
            padding: 6rem 1.5rem;
            background: #ffffff;
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
            overflow: visible;
        }

        .how-it-works h2 {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 5rem;
            color: #1a1a1a;
            letter-spacing: -1px;
            position: relative;
            z-index: 10;
        }

        .steps {
            display: flex;
            flex-direction: column;
            gap: 0;
            position: relative;
        }

        .step {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 4rem;
            margin-bottom: 6rem;
            position: relative;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }

        .step.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Alternating Steps: Even steps image on right */
        .step:nth-child(even) {
            direction: rtl;
        }

        .step:nth-child(even) .step-content-text {
            direction: ltr;
        }

        .step-content-visual {
            position: relative;
            display: flex;
            justify-content: center;
            z-index: 2;
        }

        .phone-frame-img {
            max-width: 280px;
            width: 100%;
            height: auto;
            border-radius: 40px;
            box-shadow: 0 30px 60px -10px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 2;
            transition: transform 0.5s ease;
            background: #f5f5f5;
        }

        .step:hover .phone-frame-img {
            transform: translateY(-10px);
        }

        /* SVG Connector Desktop Only */
        .desktop-only {
            display: block;
        }

        .step-content-text {
            padding-left: 2rem;
            text-align: left;
            position: relative;
            z-index: 2;
        }

        /* Reset padding for RTL layout */
        .step:nth-child(even) .step-content-text {
            padding-left: 0;
            padding-right: 2rem;
        }

        .step-badge {
            background: #222;
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 1.5rem;
            display: inline-block;
            text-transform: uppercase;
        }

        .step-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #111;
            line-height: 1.3;
        }

        .step-title span {
            display: block;
            font-size: 2rem;
            margin-top: 5px;
        }

        .step-desc {
            font-size: 1rem;
            color: #666;
            line-height: 1.6;
            max-width: 90%;
        }

        /* Mobile specific styles */
        @media (max-width: 768px) {
            .desktop-only {
                display: none;
            }

            .step,
            .step:nth-child(even) {
                display: flex;
                flex-direction: column;
                gap: 2rem;
                text-align: center;
                margin-bottom: 4rem;
                direction: ltr;
                /* Always LTR on mobile */
            }

            .step-content-visual {
                order: 1;
                /* Image always first on mobile */
                width: 100%;
            }

            .step-content-text {
                order: 2;
                /* Text always second on mobile */
                padding: 0 1rem;
                margin-top: -1rem;
                text-align: center;
            }

            .step:nth-child(even) .step-content-text {
                padding-right: 1rem;
                padding-left: 1rem;
            }

            .step-desc {
                margin: 0 auto;
            }

            .phone-frame-img {
                max-width: 220px;
                box-shadow: 0 15px 30px -5px rgba(0, 0, 0, 0.15);
            }
        }

        .connector {
            width: 2px;
            height: 0;
            background: linear-gradient(to bottom, #4CAF50, transparent);
            margin: 1rem auto;
            position: relative;
            opacity: 0;
            transition: all 1s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .step.visible .connector {
            height: 60px;
            opacity: 1;
            transition-delay: 0.6s;
        }

        .connector::after {
            content: '↓';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            color: #4CAF50;
            font-size: 1.5rem;
            opacity: 0;
            animation: bounce 2s ease-in-out infinite;
        }

        .step.visible .connector::after {
            opacity: 1;
            animation-delay: 1.2s;
        }

        /* Responsive Design */
        @media (max-width: 639px) {
            .user-toggle {
                top: calc(100% + 20px);
            }

            .header-left {
                gap: 0px;
            }

            .hero {
                padding-top: 6rem;
            }

            .language-switch {
                top: 50%;
                transform: translate(-50%, -50%);
            }

            .service-card {
                padding: 1rem 0.25rem;
                min-height: auto;
                border-radius: 16px;
            }

            .service-icon {
                width: 42px;
                height: 42px;
                margin-bottom: 0.5rem;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 12px;
            }

            .service-icon svg {
                width: 20px;
                height: 20px;
            }

            .service-card h3 {
                font-size: 0.75rem;
                margin-bottom: 0;
                line-height: 1.2;
            }

            .select-hint {
                display: none;
            }

            .services {
                padding-top: 1.5rem;
                padding-bottom: 2rem;
            }

            .services h2 {
                margin-bottom: 1.25rem;
            }
        }

        @media (min-width: 640px) {
            .hero {
                min-height: calc(50vh - 100px);
                padding: 3.5rem 2rem 4rem;
            }

            .user-content .hero {
                background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url("{{ asset('assets/website/bangladeshi_driver_inside_hero.png') }}");
                background-position: center center;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.125rem;
            }

            .services {
                padding: 2rem 1.5rem;
            }

            .services h2 {
                font-size: 1.375rem;
                margin-bottom: 1.25rem;
            }

            .service-cards {
                gap: 0.75rem;
            }

            .service-card {
                padding: 1.25rem 0.75rem;
            }

            .service-icon {
                width: 56px;
                height: 56px;
                margin-bottom: 0.75rem;
            }

            .service-icon svg {
                width: 28px;
                height: 28px;
            }

            .service-card h3 {
                font-size: 0.875rem;
            }

            .step-content {
                flex-direction: row;
                text-align: left;
            }

            .step:nth-child(even) .step-content {
                flex-direction: row-reverse;
            }

            .step:nth-child(odd) .phone-mockup {
                transform: translateX(-50px) scale(0.8);
            }

            .step.visible:nth-child(odd) .phone-mockup {
                transform: translateX(0) scale(1);
            }

            .step:nth-child(even) .phone-mockup {
                transform: translateX(50px) scale(0.8);
            }

            .step.visible:nth-child(even) .phone-mockup {
                transform: translateX(0) scale(1);
            }

            .step:nth-child(odd) .step-info {
                transform: translateX(50px) translateY(30px);
            }

            .step.visible:nth-child(odd) .step-info {
                transform: translateX(0) translateY(0);
            }

            .step:nth-child(even) .step-info {
                transform: translateX(-50px) translateY(30px);
            }

            .step.visible:nth-child(even) .step-info {
                transform: translateX(0) translateY(0);
            }
        }

        @media (min-width: 768px) {
            .hero {
                min-height: calc(55vh - 64px);
                padding: 4rem 3rem 4.5rem;
            }

            .hero h1 {
                font-size: 3rem;
            }

            .services {
                min-height: calc(45vh - 64px);
                padding: 3rem 2.5rem;
            }

            .services h2 {
                font-size: 1.5rem;
            }





            .login-btn {
                padding: 0.625rem 1.25rem;
            }

            .service-icon {
                width: 64px;
                height: 64px;
            }

            .service-icon svg {
                width: 32px;
                height: 32px;
            }

            .service-card h3 {
                font-size: 1rem;
            }
        }

        @media (min-width: 1024px) {
            .hero {
                min-height: 80vh;
                padding: 6rem 4rem 7rem;
            }

            .services {
                padding: 3.5rem 3rem;
            }

            .how-it-works {
                padding: 4rem 3rem;
            }

            .steps {
                max-width: 1200px;
                margin: 0 auto;
            }

            .service-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 12px 28px rgba(255, 107, 53, 0.5);
            }

            .btn-secondary:hover {
                background: rgba(255, 255, 255, 0.3);
                transform: translateY(-2px);
            }
        }

        /* Tab Content Visibility */
        .user-content {
            display: none;
        }

        .driver-content {
            display: none;
        }

        .user-content.active {
            display: block;
        }

        .driver-content.active {
            display: block;
        }

        /* Page Sections */
        .page-section {
            display: none;
            padding: 2rem 1.5rem 6rem;
            min-height: calc(100vh - 64px - 70px);
        }

        .page-section.active {
            display: block;
            animation: fadeIn 0.3s ease-out;
        }

        /* Home page section - no padding */
        .home-page {
            padding: 0;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Support/FAQ Section */
        .support-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .support-header h2 {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .support-header p {
            color: #666;
            font-size: 0.9375rem;
        }

        .faq-container {
            max-width: 700px;
            margin: 0 auto;
        }

        .faq-item {
            background: #fff;
            border-radius: 16px;
            padding: 1.25rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.05);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .faq-item:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .faq-question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            color: #1a1a1a;
            font-size: 0.9375rem;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease-out, margin-top 0.4s ease-out;
            margin-top: 0;
            padding-top: 0;
            color: #666;
            font-size: 0.875rem;
            line-height: 1.6;
            opacity: 0;
        }

        .faq-item.active .faq-answer {
            max-height: 500px;
            margin-top: 0.75rem;
            padding-top: 0;
            opacity: 1;
        }

        .faq-icon {
            transition: transform 0.3s ease;
            color: #FF6B35;
            flex-shrink: 0;
            width: 20px;
            height: 20px;
            margin-left: 1rem;
        }

        .faq-item.active .faq-icon {
            transform: rotate(180deg);
        }

        .support-links {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }

        .support-links h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .support-link-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .support-link-card {
            background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
        }

        .support-link-card:nth-child(2) {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .support-link-card:nth-child(3) {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .support-link-card:nth-child(4) {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            box-shadow: 0 4px 12px rgba(240, 147, 251, 0.3);
        }

        .support-link-card:active {
            transform: scale(0.96);
        }

        .support-link-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .support-link-card svg {
            width: 24px;
            height: 24px;
        }

        .support-link-card h4 {
            font-size: 0.9375rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .support-link-card p {
            font-size: 0.75rem;
            opacity: 0.9;
        }

        /* Profile Section */
        .profile-container {
            max-width: 500px;
            margin: 0 auto;
            text-align: center;
        }

        .profile-illustration {
            width: 280px;
            height: 280px;
            margin: 2rem auto 2.5rem;
            position: relative;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .profile-illustration svg {
            width: 100%;
            height: 100%;
        }

        .profile-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .profile-subtitle {
            color: #666;
            font-size: 0.9375rem;
            margin-bottom: 2.5rem;
        }

        .login-form {
            background: #fff;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .form-group {
            margin-bottom: 1.25rem;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1.5px solid rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            font-size: 0.9375rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            background: #fff;
        }

        .form-input:focus {
            outline: none;
            border-color: #FF6B35;
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            font-size: 0.8125rem;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #FF6B35;
            cursor: pointer;
        }

        .checkbox-group label {
            color: #666;
            cursor: pointer;
            margin: 0;
        }

        .forgot-link {
            color: #FF6B35;
            text-decoration: none;
            font-weight: 600;
        }

        .form-submit {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
        }

        .form-submit:active {
            transform: scale(0.98);
        }

        .signup-link {
            margin-top: 1.5rem;
            font-size: 0.875rem;
            color: #666;
        }

        .signup-link a {
            color: #FF6B35;
            text-decoration: none;
            font-weight: 600;
        }

        /* Side Drawer Menu */
        .drawer-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .drawer-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .side-drawer {
            position: fixed;
            top: 0;
            left: -100%;
            width: 280px;
            max-width: 85vw;
            height: 100vh;
            background: #fff;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .side-drawer.active {
            left: 0;
        }

        .drawer-header {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
            color: #fff;
        }

        .drawer-header h3 {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin: 0;
        }

        .drawer-close {
            width: 36px;
            height: 36px;
            border: none;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            color: #fff;
        }

        .drawer-close:active {
            transform: scale(0.9);
            background: rgba(255, 255, 255, 0.3);
        }

        .drawer-close svg {
            width: 20px;
            height: 20px;
        }

        .drawer-menu {
            flex: 1;
            padding: 1rem 0;
        }

        .drawer-menu-item {
            display: flex;
            align-items: center;
            padding: 1rem 1.25rem;
            color: #1a1a1a;
            text-decoration: none;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }

        .drawer-menu-item:active {
            background: rgba(255, 107, 53, 0.1);
            border-left-color: #FF6B35;
        }

        .drawer-menu-item svg {
            width: 22px;
            height: 22px;
            margin-right: 1rem;
            color: #666;
            transition: color 0.2s ease;
        }

        .drawer-menu-item:active svg {
            color: #FF6B35;
        }

        .drawer-menu-item span {
            font-size: 0.9375rem;
            font-weight: 500;
            flex: 1;
        }

        .drawer-divider {
            height: 1px;
            background: rgba(0, 0, 0, 0.1);
            margin: 0.5rem 0;
        }

        .drawer-footer {
            padding: 1.25rem;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            background: #f8f9fa;
        }

        .drawer-footer-button {
            width: 100%;
            padding: 0.875rem;
            background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 0.9375rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
        }

        .drawer-footer-button:active {
            transform: scale(0.98);
        }

        /* Footer */
        footer {
            background-color: #050505;
            /* Slightly lighter/richer black */
            color: #fff;
            padding: 5rem 1.5rem 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            position: relative;
            z-index: 10;
            overflow: hidden;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 10% 10%, rgba(255, 107, 53, 0.05) 0%, transparent 40%);
            pointer-events: none;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 4rem;
            position: relative;
            z-index: 1;
        }

        .footer-col h4 {
            font-size: 1.125rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: #fff;
            letter-spacing: -0.2px;
        }

        .footer-brand p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9375rem;
            line-height: 1.8;
            margin-top: 1rem;
            max-width: 300px;
        }

        .footer-links-list {
            list-style: none;
        }

        .footer-links-list li {
            margin-bottom: 0.75rem;
        }

        .footer-links-list a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 0.9375rem;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer-links-list a:hover {
            color: #FF6B35;
            transform: translateX(4px);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
        }

        .social-btn:hover {
            background: #FF6B35;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(255, 107, 53, 0.4);
        }

        .social-btn svg {
            width: 20px;
            height: 20px;
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .copyright {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.875rem;
        }

        .bottom-links {
            display: flex;
            gap: 2rem;
        }

        .bottom-links a {
            color: rgba(255, 255, 255, 0.4);
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.3s ease;
        }

        .bottom-links a:hover {
            color: #fff;
        }

        .newsletter-form {
            position: relative;
            margin-top: 1rem;
        }

        .newsletter-input {
            width: 100%;
            padding: 1rem 1.25rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }

        .newsletter-input:focus {
            outline: none;
            border-color: #FF6B35;
            background: rgba(255, 255, 255, 0.08);
        }

        .newsletter-btn {
            position: absolute;
            right: 6px;
            top: 6px;
            padding: 0.6rem 1rem;
            background: #FF6B35;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .newsletter-btn:hover {
            background: #F7931E;
        }

        @media (max-width: 768px) {
            .footer-content {
                gap: 2.5rem;
            }

            /* Mobile Header Fixes - Controls Outside */
            header {
                padding: 0.75rem 1rem;
                height: 70px;
                /* Fixed height for black bar */
                flex-wrap: nowrap;
                /* Keep single row */
                gap: 0;
                /* margin-bottom removed to let banner slide under */
                overflow: visible;
                background: #000000;
            }

            .logo img {
                width: 120px;
                height: auto;
            }

            .user-toggle {
                position: absolute;
                top: 110px;
                /* Position below language switch */
                left: 50%;
                transform: translateX(-50%);
                width: auto;
                /* Hug content */
                max-width: 90%;
                margin-top: 0;
                order: unset;
                z-index: 20;
                justify-content: center;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            }

            .language-switch {
                position: absolute;
                top: 80px;
                /* Just below header */
                left: 50%;
                transform: translateX(-50%);
                margin: 0;
                z-index: 20;
                background: rgba(255, 255, 255, 0.9);
                /* Opaque background */
                color: #333;
                border: 1px solid rgba(0, 0, 0, 0.1);
                padding: 4px 12px;
                border-radius: 20px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            }

            /* Text colors for mobile language switch */
            .language-switch span {
                color: #666;
            }

            .language-switch span.active {
                color: #000;
                font-weight: 700;
            }

            .language-switch span::after {
                background: #000;
            }

            .language-switch .divider {
                background: #ccc;
            }

            .header-right {
                gap: 0.75rem;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }

            .bottom-links {
                justify-content: center;
                gap: 1.5rem;
            }

        }

        /* --- How It Works Section Styles --- */
        .how-it-works {
            padding: 6rem 1.5rem;
            background: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .how-it-works h2 {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5rem;
            color: #1a1a1a;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        .how-it-works h2::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: #FF6B35;
            border-radius: 2px;
        }

        .steps-container {
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
        }

        .step-item {
            display: flex;
            align-items: center;
            gap: 6rem;
            /* Increased gap for larger images */
            margin-bottom: 0;
            padding-bottom: 100px;
            /* Increased vertical padding */
            position: relative;
            min-height: 600px;
            /* Increased height for 400px width images */
        }

        /* Alternating Layout */
        .step-item:nth-child(even) {
            flex-direction: row-reverse;
        }

        .step-item:last-child {
            padding-bottom: 0;
            min-height: auto;
        }

        .step-image-wrapper {
            flex: 1;
            display: flex;
            justify-content: center;
            position: relative;
        }

        .step-image {
            width: 400px;
            /* Increased from 250px */
            height: auto;
            position: relative;
            z-index: 5;
            filter: drop-shadow(0 20px 50px rgba(0, 0, 0, 0.2));
            border-radius: 45px;
            background: #fff;
        }

        .step-image img {
            width: 100%;
            display: block;
            border-radius: 45px;
        }

        .step-text {
            flex: 1;
            padding: 0 2rem;
            position: relative;
            z-index: 5;
        }

        .step-item:nth-child(even) .step-text {
            text-align: right;
        }

        /* Badges alignment */
        .step-item:nth-child(even) .step-badge {
            float: right;
            /* Or just use flex alignment if we made text flex */
            margin-left: auto;
            margin-right: 0;
            display: table;
            /* Hack to make it respect float/align in block */
        }

        .step-badge {
            background: #1a1a1a;
            color: #ffffff;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 1rem;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* Clear float for badge */
        .step-text::after {
            content: "";
            display: table;
            clear: both;
        }

        .step-text h3 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #1a1a1a;
            line-height: 1.3;
            clear: both;
        }

        .step-text p {
            font-size: 1rem;
            color: #666;
            line-height: 1.7;
            max-width: 90%;
        }

        .step-item:nth-child(even) .step-text p {
            margin-left: auto;
            /* Align paragraph to right */
            margin-right: 0;
        }


        /* SVG Connectors */
        .step-connector {
            position: absolute;
            top: 60%;
            /* Positioned based on design */
            left: 50%;
            width: 622px;
            /* Standard width for top/mdl SVGs */
            height: auto;
            pointer-events: none;
            z-index: 0;
            overflow: visible;
        }

        /* Odd Steps (1, 3): Curve Right */
        .step-item:nth-child(1) .step-connector {
            transform: translateX(-40%);
            top: 88%;
            left: 105%;
            width: 484px;
            /* Adjust to center between zig-zag */
        }

        /* Even Steps (2): Curve Left */
        .step-item:nth-child(2) .step-connector {
            top: 101%;
            left: auto;
            right: 117%;
            width: 436px;
            transform: translateX(45%);
        }

        /* Third Step Connector dimensions */
        .step-item:nth-child(3) .step-connector {
            top: 78%;
            width: 460px;
            transform: translateX(10%);
        }

        .connector-path {
            fill: none;
            stroke: #e0e0e0;
            stroke-width: 2.5;
            stroke-dasharray: 10 8;
            stroke-linecap: round;
            marker-end: url(#arrowhead);
        }

        /* Mobile Responsive adjustments to preserve desktop-like zig-zag */
        @media (max-width: 900px) {
            .how-it-works {
                padding: 3rem 0.5rem;
                /* Drastically reduced padding */
            }

            .step-item {
                gap: 0.5rem;
                /* Minimal gap */
                padding-bottom: 115px;
                min-height: auto;
            }

            .step-image {
                width: 95%;
                border-radius: 15px;
                /* Increased image width */
            }

            .step-text {
                padding: 0 0.25rem;
                /* Minimal text padding */
            }

            .step-text h3 {
                font-size: 1rem;
                /* Smaller font */
            }

            .step-text p {
                font-size: 0.7rem;
                /* Smaller font */
                max-width: 100%;
            }

            .step-connector {
                display: block;
                /* Scale connectors further to match denser mobile layout */
                transform-origin: left top;
                transform: scale(0.45) !important;
            }

            .step-item:nth-child(1) .step-connector {
                left: 124%;
                top: 102%;
                transform: translateX(-35%) scale(0.45) !important;
            }

            .step-item:nth-child(2) .step-connector {
                right: 20%;
                top: 104%;
                transform: translateX(39%) scale(0.53) !important;
            }

            .step-item:nth-child(3) .step-connector {
                left: 79%;
                top: 88%;
                transform: translateX(-15%) scale(0.5) !important;
            }
        }

        /* User Profile Header */
        .user-profile-header {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-link {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #fff;
            /* Assuming dark header based on previous file read */
            transition: opacity 0.3s;
        }

        .profile-link:hover {
            opacity: 0.8;
        }

        .header-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .header-avatar-initials {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: transparent;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 16px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            text-transform: uppercase;
        }

        .header-user-name-display {
            font-weight: 500;
            font-size: 0.95rem;
            max-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #ffffff !important;
            display: block !important;
            margin-left: 8px;
        }

        /* Profile Dropdown */
        .user-profile-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            height: 100%;
        }

        .user-profile-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 10px;
            border-radius: 30px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .user-profile-header:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        /* Ensure the initials fallback also aligns perfectly */
        .header-avatar-initials {
            /* ... existing props ... */
            flex-shrink: 0;
            /* prevent shrinking */
        }

        .header-user-name {
            font-weight: 500;
            font-size: 0.95rem;
            max-width: 150px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: normal;
            color: #fff;
            /* Ensure visibility */
        }

        .profile-dropdown-menu {
            position: absolute;
            top: calc(100% + 10px);
            /* Add spacing below header */
            right: 0;
            /* margin-top managed by top calc */
            background: #1e1e1e;
            /* Dark background */
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5);
            /* Stronger shadow */
            min-width: 180px;
            opacity: 0;
            pointer-events: none;
            transform: translateY(-10px);
            transition: all 0.2s ease;
            z-index: 1000;
            overflow: hidden;
        }

        .user-profile-wrapper.active .profile-dropdown-menu {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            color: #eee;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.2s;
        }

        .dropdown-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .dropdown-item svg {
            opacity: 0.7;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <div class="header-left">
            <button class="icon-btn" id="menu-toggle">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <line x1="3" y1="12" x2="21" y2="12" />
                    <line x1="3" y1="18" x2="21" y2="18" />
                </svg>
            </button>
            <div class="logo" id="logo-home"><img src="{{ asset('assets/website/header_logo_v2.png') }}" alt="Logo"
                    width="150" height="auto"></div>
        </div>

        <div class="language-switch">
            <span class="lang-option active" data-lang="en">EN</span>
            <span class="divider"></span>
            <span class="lang-option" data-lang="bn">BN</span>
        </div>

        @guest
            <div class="user-toggle">
                <div class="user-toggle-slider" id="user-toggle-slider"></div>
                <button class="active" data-i18n="header_for_user">For user</button>
                <button data-i18n="header_for_driver">For Driver</button>
            </div>
        @endguest

        <div class="header-right">
            @auth
                <div class="user-profile-wrapper" id="profileDropdownToggle">
                    <div class="user-profile-header" style="cursor: pointer">
                        @php
                            $user = Auth::user();
                            $userAvatar = $user->avatar;
                            $userName = $user->name ?: ($user->role === 'driver' ? 'Driver' : 'User');
                            $initials = strtoupper(substr($userName, 0, 2));

                            // Route Logic
                            $logoutRoute = match ($user->role) {
                                'driver' => route('driver.logout'),
                                'admin' => route('admin.logout'),
                                default => route('customer.logout'),
                            };
                            $dashboardRoute = match ($user->role) {
                                'driver' => route('driver.dashboard'),
                                'admin' => route('admin.dashboard'),
                                default => route('customer.dashboard'),
                            };
                        @endphp

                        @if ($userAvatar)
                            <img src="{{ asset($userAvatar) }}" alt="{{ $userName }}" class="header-avatar"
                                onerror="this.onerror=null; this.outerHTML='<div class=\'header-avatar-initials\'>{{ $initials }}</div>';">
                        @else
                            <div class="header-avatar-initials">
                                {{ $initials }}
                            </div>
                        @endif
                        <span class="header-user-name-display">{{ $userName }}</span>
                        <!-- Down Arrow Icon -->
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" style="margin-left: 8px; opacity: 0.8;">
                            <path d="M6 9l6 6 6-6" />
                        </svg>
                    </div>

                    <!-- Dropdown Menu -->
                    <div class="profile-dropdown-menu">
                        <a href="{{ $dashboardRoute }}" class="dropdown-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                            Dashboard
                        </a>
                        <a href="#" class="dropdown-item"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            Logout
                        </a>
                        <form id="logout-form" action="{{ $logoutRoute }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('customer.login') }}" class="login-btn" id="header-login-btn"
                    data-i18n="header_login">Login</a>
            @endauth
        </div>
        </div>
    </header>

    <!-- Side Drawer -->
    <div class="drawer-overlay" id="drawer-overlay"></div>
    <div class="side-drawer" id="side-drawer">
        <div class="drawer-header">
            <h3 data-i18n="menu_title">Menu</h3>
            <button class="drawer-close" id="drawer-close">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>
        <div class="drawer-menu">
            <a href="#" class="drawer-menu-item" data-page="home">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                    <polyline points="9 22 9 12 15 12 15 22" />
                </svg>
                <span data-i18n="menu_home">Home</span>
            </a>
            <a href="#" class="drawer-menu-item" data-page="support">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                </svg>
                <span data-i18n="menu_support">Support & FAQ</span>
            </a>
            <a href="#" class="drawer-menu-item" data-page="profile">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
                <span data-i18n="menu_profile">Profile</span>
            </a>
            <div class="drawer-divider"></div>
            <a href="{{ route('customer.login') }}" class="drawer-menu-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                    <polyline points="10 17 15 12 10 7" />
                    <line x1="15" y1="12" x2="3" y2="12" />
                </svg>
                <span data-i18n="header_login">Login</span>
            </a>
        </div>
        <div class="drawer-footer">
            <button class="drawer-footer-button" data-i18n="menu_get_help">Get Help</button>
        </div>
    </div>

    <!-- User Content -->
    {{-- Content Sections --}}
    @php
        $isDriver = Auth::check() && Auth::user()->role === 'driver';
        $userActive = !$isDriver ? 'active' : '';
        $driverActive = $isDriver ? 'active' : '';
    @endphp

    <div class="user-content {{ $userActive }}">
        <!-- User Home Page -->
        <div class="page-section home-page active">
            <!-- Hero Section -->
            <section class="hero">
                <h1 data-i18n="user_hero_title">Professional driver<br>at your service</h1>
                <p data-i18n="user_hero_desc">Professional drivers available 24/7 <br> for all your travel needs</p>
                <div class="cta-buttons">
                    <a href="{{ url('/booking') }}" class="btn btn-primary"
                        style="text-decoration:none; display:inline-flex; align-items:center; justify-content:center;"
                        data-i18n="btn_book_now">Book
                        now</a>
                    <button class="btn btn-secondary" data-i18n="btn_learn_more">Learn more</button>
                </div>
            </section>

            <!-- Services Section -->
            <section class="services" id="choose-service-section">
                <h2 data-i18n="user_services_title">Choose Your Service</h2>
                <div class="service-cards">
                    <div class="service-card" data-service="hourly">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#FF6B35" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                        </div>
                        <h3 data-i18n="service_hourly">Hourly<br>Driver</h3>
                        <div class="select-hint" data-i18n="hint_select_service">Select Service</div>
                    </div>
                    <div class="service-card" data-service="daily">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#FF6B35" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                        </div>
                        <h3 data-i18n="service_daily">Daily<br>Driver</h3>
                        <div class="select-hint" data-i18n="hint_select_service">Select Service</div>
                    </div>
                    <div class="service-card" data-service="outstation">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </div>
                        <h3 data-i18n="service_outstation">Out-station<br>Driver</h3>
                        <div class="select-hint" data-i18n="hint_select_service">Select Service</div>
                    </div>
                </div>
            </section>

            <!-- Trip Type Section (Hidden by Default) -->
            <section class="services" id="choose-trip-type-section" style="display: none;">
                <h2 data-i18n="user_trip_type_title">Choose Trip Type</h2>
                <div class="service-cards">
                    <div class="service-card" data-trip-type="round-trip">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#FF6B35" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12H3M3 12L7 8M3 12L7 16" /> <!-- Left Arrow -->
                                <path d="M3 4H21M21 4L17 0M21 4L17 8" transform="translate(0, 12) rotate(180, 12, 6)"
                                    style="display:none;" /> <!-- Hint for round trip usually implies back and forth -->
                                <circle cx="12" cy="12" r="10" />
                                <path d="M8 12h8m-4-4l4 4-4 4" />
                            </svg>
                            <!-- Simple refresh icon for round trip -->
                            <svg viewBox="0 0 24 24" fill="none" stroke="#FF6B35" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M23 4v6h-6"></path>
                                <path d="M1 20v-6h6"></path>
                                <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                            </svg>
                        </div>
                        <h3 data-i18n="trip_round">Round Trip</h3>
                        <div class="select-hint" data-i18n="hint_select_trip">Select Trip</div>
                    </div>
                    <div class="service-card" data-trip-type="one-way">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#FF6B35" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </div>
                        <h3 data-i18n="trip_one_way">One Way Trip</h3>
                        <div class="select-hint" data-i18n="hint_select_trip">Select Trip</div>
                    </div>
                </div>
                <!-- Back Button to Service Selection -->
                <div style="text-align: center; margin-top: 2rem;">
                    <button id="back-to-service" class="btn btn-secondary"
                        style="background: transparent; border: 1px solid #ccc; color: #666;">
                        &larr; <span data-i18n="btn_back">Back</span>
                    </button>
                </div>
            </section>


            <!-- How It Works Section -->
            <section class="how-it-works">
                <h2 data-i18n="section_how_it_works">How It Works</h2>
                <div class="steps-container">
                    <!-- Step 1 -->
                    <div class="step-item">
                        <div class="step-image-wrapper">
                            <img src="{{ asset('assets/website/img/mobile-screen-1.png') }}" alt="Select Service"
                                class="step-image">
                            <!-- External Connector: Grey Top Line -->
                            <svg class="step-connector" width="542" height="272" viewBox="0 0 542 272" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M241.463 138.813L241.716 139.781L241.463 138.813ZM612.721 271.659C613.085 272.075 613.716 272.116 614.132 271.752L620.899 265.819C621.314 265.455 621.356 264.823 620.992 264.407C620.628 263.992 619.996 263.951 619.58 264.315L613.565 269.589L608.291 263.573C607.927 263.158 607.295 263.117 606.88 263.481C606.465 263.845 606.423 264.477 606.787 264.892L612.721 271.659ZM1.51161 0.828745C1.28682 2.12197 1.08671 3.42934 0.911539 4.74962L2.89417 5.01266C3.06586 3.7186 3.26192 2.43773 3.48207 1.17126L1.51161 0.828745ZM0.168915 12.6897C0.0233179 15.3102 -0.0286485 17.9697 0.0149302 20.6595L2.01467 20.6271C1.97185 17.9843 2.02293 15.3727 2.16584 12.8007L0.168915 12.6897ZM0.417577 28.6168C0.639187 31.2353 0.949722 33.8741 1.35089 36.5258L3.32839 36.2266C2.93374 33.618 2.62835 31.0227 2.41045 28.4481L0.417577 28.6168ZM2.79377 44.3548C3.35267 46.925 3.99717 49.5004 4.7288 52.0744L6.65259 51.5276C5.93243 48.9939 5.29812 46.4591 4.7481 43.9298L2.79377 44.3548ZM7.1411 59.6567C8.01632 62.1385 8.97459 64.6129 10.0173 67.074L11.8588 66.2937C10.8323 63.8708 9.88887 61.4348 9.02725 58.9915L7.1411 59.6567ZM13.3446 74.2991C14.5184 76.6546 15.7731 78.9918 17.1097 81.3053L18.8415 80.3047C17.5255 78.027 16.2903 75.726 15.1346 73.407L13.3446 74.2991ZM21.2987 88.0658C22.7523 90.2581 24.2842 92.4229 25.8955 94.5553L27.4912 93.3495C25.9048 91.2501 24.3966 89.1188 22.9655 86.9606L21.2987 88.0658ZM30.8827 100.749C32.593 102.745 34.3787 104.705 36.2407 106.626L37.6768 105.234C35.8433 103.343 34.0852 101.413 32.4013 99.4479L30.8827 100.749ZM41.9481 112.167C43.8875 113.938 45.8986 115.669 47.9825 117.355L49.2404 115.8C47.1877 114.14 45.2069 112.435 43.297 110.69L41.9481 112.167ZM54.321 122.179C56.453 123.705 58.6525 125.186 60.9201 126.618L61.9882 124.927C59.7531 123.515 57.5856 122.056 55.4849 120.553L54.321 122.179ZM67.742 130.663C70.0265 131.933 72.3734 133.156 74.7834 134.329L75.6586 132.53C73.2811 131.373 70.9663 130.167 68.7137 128.915L67.742 130.663ZM82.0254 137.619C84.4433 138.643 86.9191 139.618 89.4534 140.542L90.1386 138.663C87.6357 137.75 85.1914 136.787 82.8049 135.777L82.0254 137.619ZM96.9393 143.067C99.4277 143.841 101.968 144.568 104.562 145.246L105.067 143.311C102.503 142.641 99.9921 141.923 97.5333 141.158L96.9393 143.067ZM112.319 147.089C114.862 147.635 117.452 148.135 120.09 148.587L120.428 146.616C117.817 146.168 115.254 145.673 112.738 145.133L112.319 147.089ZM127.914 149.769C130.518 150.11 133.165 150.407 135.856 150.656L136.041 148.665C133.375 148.417 130.752 148.124 128.174 147.786L127.914 149.769ZM143.704 151.245C146.31 151.395 148.955 151.502 151.639 151.566L151.687 149.567C149.024 149.503 146.402 149.397 143.819 149.248L143.704 151.245ZM159.573 151.628C162.169 151.607 164.799 151.546 167.466 151.445L167.39 149.447C164.743 149.547 162.132 149.607 159.557 149.628L159.573 151.628ZM175.432 151.028C178.011 150.856 180.622 150.647 183.264 150.4L183.078 148.409C180.453 148.654 177.86 148.862 175.299 149.032L175.432 151.028ZM191.218 149.552C193.778 149.246 196.367 148.906 198.985 148.529L198.701 146.549C196.098 146.924 193.525 147.262 190.981 147.567L191.218 149.552ZM206.888 147.298C209.432 146.872 212.003 146.413 214.599 145.92L214.227 143.955C211.644 144.445 209.087 144.902 206.558 145.326L206.888 147.298ZM222.42 144.351C224.953 143.816 227.51 143.249 230.092 142.65L229.64 140.702C227.071 141.298 224.526 141.862 222.006 142.394L222.42 144.351ZM237.806 140.785C239.103 140.458 240.407 140.123 241.716 139.781L241.21 137.846C239.907 138.187 238.609 138.52 237.317 138.845L237.806 140.785ZM241.716 139.781C242.984 139.449 244.254 139.119 245.526 138.791L245.026 136.855C243.753 137.183 242.481 137.514 241.21 137.846L241.716 139.781ZM253.173 136.847C255.724 136.208 258.28 135.577 260.842 134.954L260.369 133.011C257.803 133.635 255.242 134.267 252.687 134.907L253.173 136.847ZM268.514 133.119C271.075 132.516 273.64 131.923 276.208 131.338L275.765 129.388C273.191 129.974 270.622 130.568 268.056 131.172L268.514 133.119ZM283.909 129.618C286.478 129.054 289.05 128.5 291.624 127.957L291.211 126C288.632 126.544 286.055 127.099 283.48 127.664L283.909 129.618ZM299.355 126.357C301.933 125.835 304.513 125.323 307.093 124.823L306.712 122.86C304.127 123.361 301.542 123.874 298.958 124.397L299.355 126.357ZM314.852 123.354C317.44 122.875 320.027 122.409 322.614 121.955L322.268 119.985C319.676 120.44 317.082 120.908 314.488 121.387L314.852 123.354ZM330.397 120.626C332.995 120.195 335.592 119.778 338.185 119.373L337.877 117.397C335.277 117.802 332.674 118.221 330.07 118.653L330.397 120.626ZM345.988 118.197C348.597 117.817 351.203 117.452 353.804 117.101L353.537 115.119C350.929 115.471 348.316 115.837 345.7 116.218L345.988 118.197ZM361.622 116.091C364.242 115.767 366.857 115.459 369.466 115.167L369.244 113.18C366.627 113.472 364.005 113.781 361.377 114.106L361.622 116.091ZM377.296 114.338C379.927 114.076 382.551 113.83 385.167 113.603L384.994 111.611C382.369 111.839 379.737 112.085 377.098 112.348L377.296 114.338ZM393.005 112.973C395.646 112.779 398.278 112.603 400.899 112.447L400.781 110.45C398.149 110.607 395.508 110.783 392.859 110.978L393.005 112.973ZM408.744 112.037C411.392 111.918 414.03 111.82 416.655 111.743L416.597 109.744C413.961 109.821 411.313 109.92 408.654 110.039L408.744 112.037ZM424.502 111.578C427.155 111.544 429.796 111.533 432.421 111.546L432.431 109.546C429.793 109.533 427.141 109.544 424.476 109.578L424.502 111.578ZM440.265 111.655C442.92 111.717 445.558 111.804 448.178 111.917L448.264 109.919C445.63 109.805 442.979 109.718 440.312 109.656L440.265 111.655ZM456.013 112.337C458.662 112.507 461.292 112.705 463.9 112.932L464.073 110.939C461.449 110.711 458.805 110.512 456.142 110.341L456.013 112.337ZM471.715 113.706C474.349 113.999 476.96 114.323 479.547 114.68L479.82 112.699C477.215 112.34 474.587 112.013 471.936 111.718L471.715 113.706ZM487.322 115.861C489.93 116.294 492.51 116.763 495.061 117.266L495.449 115.304C492.877 114.796 490.277 114.325 487.65 113.888L487.322 115.861ZM502.767 118.916C505.331 119.51 507.864 120.142 510.363 120.813L510.882 118.882C508.359 118.204 505.804 117.567 503.218 116.968L502.767 118.916ZM517.95 123.006C520.466 123.785 522.944 124.608 525.383 125.475L526.053 123.591C523.587 122.714 521.083 121.883 518.543 121.095L517.95 123.006ZM532.737 128.273C535.182 129.267 537.584 130.31 539.94 131.403L540.781 129.588C538.395 128.482 535.964 127.426 533.49 126.42L532.737 128.273ZM546.944 134.87C549.281 136.103 551.567 137.391 553.8 138.734L554.831 137.02C552.565 135.657 550.246 134.351 547.878 133.101L546.944 134.87ZM560.389 142.964C562.552 144.445 564.658 145.985 566.706 147.586L567.938 146.01C565.856 144.383 563.716 142.818 561.52 141.314L560.389 142.964ZM572.72 152.609C574.667 154.348 576.552 156.149 578.374 158.014L579.805 156.616C577.951 154.718 576.032 152.886 574.053 151.117L572.72 152.609ZM583.648 163.803C585.327 165.781 586.941 167.823 588.490 169.932L590.102 168.748C588.525 166.602 586.882 164.523 585.173 162.509L583.648 163.803ZM592.901 176.403C594.283 178.591 595.600 180.844 596.850 183.163L598.611 182.214C597.339 179.855 595.998 177.562 594.592 175.335L592.901 176.403ZM600.321 190.15C601.399 192.511 602.412 194.935 603.360 197.423L605.229 196.711C604.266 194.183 603.236 191.720 602.141 189.319L600.321 190.15ZM605.909 204.774C606.681 207.235 607.394 209.754 608.045 212.331L609.984 211.842C609.324 209.228 608.601 206.673 607.817 204.175L605.909 204.774ZM609.760 219.984C610.256 222.502 610.697 225.072 611.081 227.695L613.060 227.405C612.671 224.750 612.225 222.148 611.723 219.598L609.760 219.984ZM612.044 235.526C612.299 238.072 612.504 240.665 612.658 243.305L614.654 243.189C614.499 240.521 614.292 237.901 614.034 235.327L612.044 235.526ZM612.961 251.206C613.010 253.768 613.013 256.371 612.969 259.018L614.969 259.051C615.013 256.381 615.010 253.754 614.961 251.168L612.961 251.206ZM612.707 266.9C612.641 268.235 612.564 269.579 612.475 270.934L614.470 271.066C614.470 269.700 614.470 268.345 614.470 267L612.707 266.9Z"
                                    fill="#A6A6A6" />
                            </svg>
                        </div>
                        <div class="step-text">
                            <div class="step-badge" data-i18n="step_badge_1">Step 1</div>
                            <h3 data-i18n="step1_title">Select Your Service</h3>
                            <p data-i18n="step1_desc">Choose between a Personal Chauffeur or Car Movement (book by the
                                minute, hour, day, week,
                                or month).</p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="step-item">
                        <div class="step-image-wrapper">
                            <img src="{{ asset('assets/website/img/mobile-screen-2.png') }}" alt="Set Location"
                                class="step-image">
                            <!-- External Connector: Grey Mdl Line -->
                            <svg class="step-connector" width="622" height="272" viewBox="0 0 622 272" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M380.537 138.813L380.284 139.781L380.537 138.813ZM9.27946 271.659C8.91537 272.075 8.28356 272.116 7.86829 271.752L1.101 265.819C0.685729 265.455 0.644241 264.823 1.00834 264.407C1.37243 263.992 2.00424 263.951 2.41951 264.315L8.43488 269.589L13.7089 263.573C14.073 263.158 14.7048 263.117 15.1201 263.481C15.5354 263.845 15.5768 264.477 15.2127 264.892L9.27946 271.659ZM620.488 0.828745C620.713 2.12197 620.913 3.42934 621.088 4.74962L619.106 5.01266C618.934 3.7186 618.738 2.43773 618.518 1.17126L620.488 0.828745ZM621.831 12.6897C621.977 15.3102 622.029 17.9697 621.985 20.6595L619.985 20.6271C620.028 17.9843 619.977 15.3727 619.834 12.8007L621.831 12.6897ZM621.582 28.6168C621.361 31.2353 621.05 33.8741 620.649 36.5258L618.672 36.2266C619.066 33.618 619.372 31.0227 619.59 28.4481L621.582 28.6168ZM619.206 44.3548C618.647 46.925 618.003 49.5004 617.271 52.0744L615.347 51.5276C616.068 48.9939 616.702 46.4591 617.252 43.9298L619.206 44.3548ZM614.859 59.6567C613.984 62.1385 613.025 64.6129 611.983 67.074L610.141 66.2937C611.168 63.8708 612.111 61.4348 612.973 58.9915L614.859 59.6567ZM608.655 74.2991C607.482 76.6546 606.227 78.9918 604.89 81.3053L603.159 80.3047C604.474 78.027 605.71 75.726 606.865 73.407L608.655 74.2991ZM600.701 88.0658C599.248 90.2581 597.716 92.4229 596.104 94.5553L594.509 93.3495C596.095 91.2501 597.603 89.1188 599.034 86.9606L600.701 88.0658ZM591.117 100.749C589.407 102.745 587.621 104.705 585.759 106.626L584.323 105.234C586.157 103.343 587.915 101.413 589.599 99.4479L591.117 100.749ZM580.052 112.167C578.113 113.938 576.101 115.669 574.017 117.355L572.76 115.8C574.812 114.14 576.793 112.435 578.703 110.69L580.052 112.167ZM567.679 122.179C565.547 123.705 563.348 125.186 561.08 126.618L560.012 124.927C562.247 123.515 564.414 122.056 566.515 120.553L567.679 122.179ZM554.258 130.663C551.974 131.933 549.627 133.156 547.217 134.329L546.341 132.53C548.719 131.373 551.034 130.167 553.286 128.915L554.258 130.663ZM539.975 137.619C537.557 138.643 535.081 139.618 532.547 140.542L531.861 138.663C534.364 137.75 536.809 136.787 539.195 135.777L539.975 137.619ZM525.061 143.067C522.572 143.841 520.032 144.568 517.438 145.246L516.933 143.311C519.497 142.641 522.008 141.923 524.467 141.158L525.061 143.067ZM509.681 147.089C507.138 147.635 504.548 148.135 501.91 148.587L501.572 146.616C504.183 146.168 506.746 145.673 509.262 145.133L509.681 147.089ZM494.086 149.769C491.482 150.11 488.835 150.407 486.144 150.656L485.959 148.665C488.625 148.417 491.248 148.124 493.826 147.786L494.086 149.769ZM478.296 151.245C475.69 151.395 473.045 151.502 470.361 151.566L470.313 149.567C472.976 149.503 475.598 149.397 478.181 149.248L478.296 151.245ZM462.427 151.628C459.831 151.607 457.201 151.546 454.534 151.445L454.61 149.447C457.257 149.547 459.868 149.607 462.443 149.628L462.427 151.628ZM446.568 151.028C443.989 150.856 441.378 150.647 438.736 150.4L438.922 148.409C441.547 148.654 444.14 148.862 446.701 149.032L446.568 151.028ZM430.782 149.552C428.222 149.246 425.633 148.906 423.015 148.529L423.299 146.549C425.902 146.924 428.475 147.262 431.019 147.567L430.782 149.552ZM415.112 147.298C412.568 146.872 409.997 146.413 407.401 145.92L407.773 143.955C410.356 144.445 412.913 144.902 415.442 145.326L415.112 147.298ZM399.58 144.351C397.047 143.816 394.49 143.249 391.908 142.65L392.36 140.702C394.929 141.298 397.474 141.862 399.994 142.394L399.58 144.351ZM384.194 140.785C382.897 140.458 381.593 140.123 380.284 139.781L380.79 137.846C382.093 138.187 383.391 138.52 384.683 138.845L384.194 140.785ZM380.284 139.781C379.016 139.449 377.746 139.119 376.474 138.791L376.974 136.855C378.247 137.183 379.519 137.514 380.79 137.846L380.284 139.781ZM368.827 136.847C366.276 136.208 363.72 135.577 361.158 134.954L361.631 133.011C364.197 133.635 366.758 134.267 369.313 134.907L368.827 136.847ZM353.486 133.119C350.925 132.516 348.36 131.923 345.792 131.338L346.235 129.388C348.809 129.974 351.378 130.568 353.944 131.172L353.486 133.119ZM338.091 129.618C335.522 129.054 332.95 128.5 330.376 127.957L330.789 126C333.368 126.544 335.945 127.099 338.520 127.664L338.091 129.618ZM322.645 126.357C320.067 125.835 317.487 125.323 314.907 124.823L315.288 122.86C317.873 123.361 320.458 123.874 323.042 124.397L322.645 126.357ZM307.148 123.354C304.56 122.875 301.973 122.409 299.386 121.955L299.732 119.985C302.324 120.44 304.918 120.908 307.512 121.387L307.148 123.354ZM291.603 120.626C289.005 120.195 286.408 119.778 283.815 119.373L284.123 117.397C286.723 117.802 289.326 118.221 291.930 118.653L291.603 120.626ZM276.012 118.197C273.403 117.817 270.797 117.452 268.196 117.101L268.463 115.119C271.071 115.471 273.684 115.837 276.300 116.218L276.012 118.197ZM260.378 116.091C257.758 115.767 255.143 115.459 252.534 115.167L252.756 113.18C255.373 113.472 257.995 113.781 260.623 114.106L260.378 116.091ZM244.704 114.338C242.073 114.076 239.449 113.83 236.833 113.603L237.006 111.611C239.631 111.839 242.263 112.085 244.902 112.348L244.704 114.338ZM228.995 112.973C226.354 112.779 223.722 112.603 221.101 112.447L221.219 110.45C223.851 110.607 226.492 110.783 229.141 110.978L228.995 112.973ZM213.256 112.037C210.608 111.918 207.97 111.82 205.345 111.743L205.403 109.744C208.039 109.821 210.687 109.92 213.346 110.039L213.256 112.037ZM197.498 111.578C194.845 111.544 192.204 111.533 189.579 111.546L189.569 109.546C192.207 109.533 194.859 109.544 197.524 109.578L197.498 111.578ZM181.735 111.655C179.08 111.717 176.442 111.804 173.822 111.917L173.736 109.919C176.37 109.805 179.021 109.718 181.688 109.656L181.735 111.655ZM165.987 112.337C163.338 112.507 160.708 112.705 158.1 112.932L157.927 110.939C160.551 110.711 163.195 110.512 165.858 110.341L165.987 112.337ZM150.285 113.706C147.651 113.999 145.04 114.323 142.453 114.68L142.18 112.699C144.785 112.34 147.413 112.013 150.064 111.718L150.285 113.706ZM134.678 115.861C132.07 116.294 129.49 116.763 126.939 117.266L126.551 115.304C129.123 114.796 131.723 114.325 134.350 113.888L134.678 115.861ZM119.233 118.916C116.669 119.51 114.136 120.142 111.637 120.813L111.118 118.882C113.641 118.204 116.196 117.567 118.782 116.968L119.233 118.916ZM104.05 123.006C101.534 123.785 99.0564 124.608 96.6173 125.475L95.9474 123.591C98.413 122.714 100.917 121.883 103.457 121.095L104.05 123.006ZM89.2634 128.273C86.8180 129.267 84.4162 130.310 82.0599 131.403L81.2186 129.588C83.6048 128.482 86.0360 127.426 88.5102 126.420L89.2634 128.273ZM75.0557 134.87C72.7193 136.103 70.4332 137.391 68.1995 138.734L67.1688 137.020C69.4352 135.657 71.7536 134.351 74.1220 133.101L75.0557 134.87ZM61.6107 142.964C59.4483 144.445 57.3420 145.985 55.2938 147.586L54.0625 146.010C56.1443 144.383 58.2843 142.818 60.4804 141.314L61.6107 142.964ZM49.2797 152.609C47.3333 154.348 45.4480 156.149 43.6260 158.014L42.1953 156.616C44.0495 154.718 45.9676 152.886 47.9474 151.117L49.2797 152.609ZM38.3521 163.803C36.6734 165.781 35.0588 167.823 33.5104 169.932L31.8985 168.748C33.4748 166.602 35.1185 164.523 36.8274 162.509L38.3521 163.803ZM29.0994 176.403C27.7172 178.591 26.4000 180.844 25.1497 183.163L23.3893 182.214C24.6612 179.855 26.0016 177.562 27.4084 175.335L29.0994 176.403ZM21.6787 190.15C20.6011 192.511 19.5875 194.935 18.6398 197.423L16.7708 196.711C17.7336 194.183 18.7636 191.720 19.8592 189.319L21.6787 190.15ZM16.0910 204.774C15.3187 207.235 14.6063 209.754 13.9555 212.331L12.0163 211.842C12.6763 209.228 13.3989 206.673 14.1828 204.175L16.0910 204.774ZM12.2396 219.984C11.7438 222.502 11.3031 225.072 10.9187 227.695L8.93982 227.405C9.32882 224.750 9.77504 222.148 10.2773 219.598L12.2396 219.984ZM9.95563 235.526C9.70064 238.072 9.49583 240.665 9.34222 243.305L7.34560 243.189C7.50078 240.521 7.70776 237.901 7.96558 235.327L9.95563 235.526ZM9.03911 251.206C8.99016 253.768 8.98704 256.371 9.03057 259.018L7.03084 259.051C6.98693 256.381 6.99007 253.754 7.03948 251.168L9.03911 251.206ZM9.29264 266.9C9.35886 268.235 9.43641 269.579 9.52539 270.934L7.52969 271.066C7.44002 269.700 7.36185 268.345 7.29510 267L9.29264 266.9Z"
                                    fill="#A6A6A6" />
                            </svg>
                        </div>
                        <div class="step-text">
                            <div class="step-badge" data-i18n="step_badge_2">Step 2</div>
                            <h3 data-i18n="step2_title">Set Pickup & Drop</h3>
                            <p data-i18n="step2_desc">Enter your location details accurately on our map for a smooth and
                                timely pickup
                                experience.</p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="step-item">
                        <div class="step-image-wrapper">
                            <img src="{{ asset('assets/website/img/mobile-screen-3.png') }}" alt="Confirm Driver"
                                class="step-image">
                            <!-- External Connector: Grey Thd Line (Dashed) -->
                            <svg class="step-connector" width="460" height="280" viewBox="0 0 460 280" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M4.3238 1C-6.60246 62.7778 3.23117 181.973 129.976 164.529C288.407 142.725 468.69 115.471 457.763 279"
                                    stroke="#A6A6A6" stroke-width="2" stroke-dasharray="7.32 7.32" />
                            </svg>
                        </div>
                        <div class="step-text">
                            <div class="step-badge" data-i18n="step_badge_3">Step 3</div>
                            <h3 data-i18n="step3_title">Confirm Booking</h3>
                            <p data-i18n="step3_desc">Review your driver's profile, vehicle details, and estimated fare
                                before confirming your
                                ride.</p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="step-item">
                        <div class="step-image-wrapper">
                            <img src="{{ asset('assets/website/img/mobile-screen-4.png') }}" alt="Enjoy Ride"
                                class="step-image">
                        </div>
                        <div class="step-text">
                            <div class="step-badge" data-i18n="step_badge_4">Step 4</div>
                            <h3 data-i18n="step4_title">Enjoy Your Ride</h3>
                            <p data-i18n="step4_desc">Sit back and relax as our professional driver takes you to your
                                destination safely and
                                comfortably.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- User Support/FAQ Page -->
        <div class="page-section support-page">
            <div class="support-header">
                <h2 data-i18n="support_title">Support & FAQ</h2>
                <p data-i18n="support_subtitle">Find answers to common questions</p>
            </div>
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <span data-i18n="faq_u_q1">How do I book a driver?</span>
                        <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                    <div class="faq-answer" data-i18n="faq_u_a1">
                        Simply select your service type (Hourly, Daily, or Out-station), choose your date and time,
                        enter your pickup location, and confirm your booking. A verified driver will be assigned to you
                        instantly.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span data-i18n="faq_u_q2">What payment methods are accepted?</span>
                        <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                    <div class="faq-answer" data-i18n="faq_u_a2">
                        We accept all major credit cards, debit cards, digital wallets, and cash payments. You can
                        choose your preferred payment method during checkout.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span data-i18n="faq_u_q3">Can I cancel my booking?</span>
                        <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                    <div class="faq-answer" data-i18n="faq_u_a3">
                        Yes, you can cancel your booking up to 2 hours before the scheduled time without any
                        cancellation charges. Cancellations made less than 2 hours before may incur a small fee.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span data-i18n="faq_u_q4">How do I track my driver?</span>
                        <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                    <div class="faq-answer" data-i18n="faq_u_a4">
                        Once your driver is assigned, you'll receive real-time GPS tracking updates. You can monitor
                        your driver's location and estimated arrival time directly in the app.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span data-i18n="faq_u_q5">Are the drivers verified and safe?</span>
                        <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                    <div class="faq-answer" data-i18n="faq_u_a5">
                        Absolutely! All our drivers undergo a thorough background check, license verification, and
                        vehicle inspection. We ensure only professional and verified drivers join our platform.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span data-i18n="faq_u_q6">What should I do if I have a complaint?</span>
                        <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                    <div class="faq-answer" data-i18n="faq_u_a6">
                        You can contact our 24/7 support team through the app, email, or phone. We take all complaints
                        seriously and will investigate and resolve any issues promptly.
                    </div>
                </div>
            </div>

            <div class="support-links">
                <h3 data-i18n="need_help_title">Need More Help?</h3>
                <div class="support-link-grid">
                    <a href="tel:+1234567890" class="support-link-card">
                        <div class="support-link-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                        </div>
                        <h4 data-i18n="contact_call">Call Us</h4>
                        <p data-i18n="contact_247">24/7 Support</p>
                    </a>

                    <a href="mailto:support@example.com" class="support-link-card">
                        <div class="support-link-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                        </div>
                        <h4 data-i18n="contact_email">Email Us</h4>
                        <p data-i18n="contact_quick">Quick Response</p>
                    </a>

                    <a href="https://wa.me/1234567890" class="support-link-card">
                        <div class="support-link-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                            </svg>
                        </div>
                        <h4 data-i18n="contact_whatsapp">WhatsApp</h4>
                        <p data-i18n="contact_chat">Chat Support</p>
                    </a>

                    <a href="#" class="support-link-card">
                        <div class="support-link-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                        </div>
                        <h4 data-i18n="contact_live">Live Chat</h4>
                        <p data-i18n="contact_instant">Instant Help</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- User Profile Page -->
        <div class="page-section profile-page">
            <div class="profile-container">
                <h2 class="profile-title" data-i18n="login_welcome">Welcome Back!</h2>
                <p class="profile-subtitle" data-i18n="login_subtitle">Sign in to continue your journey</p>

                <div class="login-form">
                    <div class="form-group">
                        <label for="user-email" data-i18n="label_email">Email Address</label>
                        <input type="email" id="user-email" class="form-input" placeholder="Enter your email"
                            data-i18n="placeholder_email">
                    </div>
                    <div class="form-group">
                        <label for="user-password" data-i18n="label_password">Password</label>
                        <input type="password" id="user-password" class="form-input" placeholder="Enter your password"
                            data-i18n="placeholder_password">
                    </div>
                    <div class="form-options">
                        <div class="checkbox-group">
                            <input type="checkbox" id="remember">
                            <label for="remember" data-i18n="label_remember">Remember me</label>
                        </div>
                        <a href="#" class="forgot-link" data-i18n="link_forgot">Forgot Password?</a>
                    </div>
                    <button class="form-submit" data-i18n="btn_signin">Sign In</button>
                    <p class="signup-link"><span data-i18n="text_no_account">Don't have an account?</span> <a href="#"
                            data-i18n="link_signup">Sign Up</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Driver Content -->
    {{-- Driver Content --}}
    <div class="driver-content {{ $driverActive }}">
        <!-- Driver Home Page -->
        <div class="page-section home-page active">
            <!-- Driver Hero Section -->
            <section class="hero">
                <h1 data-i18n="driver_hero_title">Become a Professional<br>Driver Partner</h1>
                <p data-i18n="driver_hero_desc">Join our driver community and earn flexible income on your own schedule
                </p>
                <div class="cta-buttons">
                    <a href="{{ url('/driver/login') }}" class="btn btn-primary"
                        style="text-decoration:none; display:inline-flex; align-items:center; justify-content:center;"
                        data-i18n="btn_register">Register
                        Now</a>
                    <button class="btn btn-secondary" data-i18n="btn_learn_more">Learn More</button>
                </div>
            </section>

            <!-- Driver Benefits Section -->
            <section class="services">
                <h2>Why Join Us</h2>
                <div class="service-cards">
                    <div class="service-card">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#FF6B35" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                        </div>
                        <h3>Flexible<br>Schedule</h3>
                        <div class="select-hint" data-i18n="hint_select_benefit">Select Benefit</div>
                    </div>
                    <div class="service-card">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#FF6B35" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="1" x2="12" y2="23" />
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                            </svg>
                        </div>
                        <h3>Earn<br>More</h3>
                        <div class="select-hint" data-i18n="hint_select_benefit">Select Benefit</div>
                    </div>
                    <div class="service-card">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                <polyline points="22 4 12 14.01 9 11.01" />
                            </svg>
                        </div>
                        <h3>Instant<br>Payouts</h3>
                        <div class="select-hint" data-i18n="hint_select_benefit">Select Benefit</div>
                    </div>
                </div>
            </section>

            <!-- How It Works Section -->
            <section class="how-it-works">
                <h2>How It Works</h2>
                <div class="steps-container">
                    <!-- Step 1 -->
                    <div class="step-item">
                        <div class="step-image-wrapper">
                            <img src="{{ asset('assets/website/img/mobile-screen-1.png') }}" alt="Register"
                                class="step-image">
                            <!-- External Connector: Grey Top Line -->
                            <svg class="step-connector" width="542" height="272" viewBox="0 0 542 272" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M241.463 138.813L241.716 139.781L241.463 138.813ZM612.721 271.659C613.085 272.075 613.716 272.116 614.132 271.752L620.899 265.819C621.314 265.455 621.356 264.823 620.992 264.407C620.628 263.992 619.996 263.951 619.58 264.315L613.565 269.589L608.291 263.573C607.927 263.158 607.295 263.117 606.88 263.481C606.465 263.845 606.423 264.477 606.787 264.892L612.721 271.659ZM1.51161 0.828745C1.28682 2.12197 1.08671 3.42934 0.911539 4.74962L2.89417 5.01266C3.06586 3.7186 3.26192 2.43773 3.48207 1.17126L1.51161 0.828745ZM0.168915 12.6897C0.0233179 15.3102 -0.0286485 17.9697 0.0149302 20.6595L2.01467 20.6271C1.97185 17.9843 2.02293 15.3727 2.16584 12.8007L0.168915 12.6897ZM0.417577 28.6168C0.639187 31.2353 0.949722 33.8741 1.35089 36.5258L3.32839 36.2266C2.93374 33.618 2.62835 31.0227 2.41045 28.4481L0.417577 28.6168ZM2.79377 44.3548C3.35267 46.925 3.99717 49.5004 4.7288 52.0744L6.65259 51.5276C5.93243 48.9939 5.29812 46.4591 4.7481 43.9298L2.79377 44.3548ZM7.1411 59.6567C8.01632 62.1385 8.97459 64.6129 10.0173 67.074L11.8588 66.2937C10.8323 63.8708 9.88887 61.4348 9.02725 58.9915L7.1411 59.6567ZM13.3446 74.2991C14.5184 76.6546 15.7731 78.9918 17.1097 81.3053L18.8415 80.3047C17.5255 78.027 16.2903 75.726 15.1346 73.407L13.3446 74.2991ZM21.2987 88.0658C22.7523 90.2581 24.2842 92.4229 25.8955 94.5553L27.4912 93.3495C25.9048 91.2501 24.3966 89.1188 22.9655 86.9606L21.2987 88.0658ZM30.8827 100.749C32.593 102.745 34.3787 104.705 36.2407 106.626L37.6768 105.234C35.8433 103.343 34.0852 101.413 32.4013 99.4479L30.8827 100.749ZM41.9481 112.167C43.8875 113.938 45.8986 115.669 47.9825 117.355L49.2404 115.8C47.1877 114.14 45.2069 112.435 43.297 110.69L41.9481 112.167ZM54.321 122.179C56.453 123.705 58.6525 125.186 60.9201 126.618L61.9882 124.927C59.7531 123.515 57.5856 122.056 55.4849 120.553L54.321 122.179ZM67.742 130.663C70.0265 131.933 72.3734 133.156 74.7834 134.329L75.6586 132.53C73.2811 131.373 70.9663 130.167 68.7137 128.915L67.742 130.663ZM82.0254 137.619C84.4433 138.643 86.9191 139.618 89.4534 140.542L90.1386 138.663C87.6357 137.75 85.1914 136.787 82.8049 135.777L82.0254 137.619ZM96.9393 143.067C99.4277 143.841 101.968 144.568 104.562 145.246L105.067 143.311C102.503 142.641 99.9921 141.923 97.5333 141.158L96.9393 143.067ZM112.319 147.089C114.862 147.635 117.452 148.135 120.09 148.587L120.428 146.616C117.817 146.168 115.254 145.673 112.738 145.133L112.319 147.089ZM127.914 149.769C130.518 150.11 133.165 150.407 135.856 150.656L136.041 148.665C133.375 148.417 130.752 148.124 128.174 147.786L127.914 149.769ZM143.704 151.245C146.31 151.395 148.955 151.502 151.639 151.566L151.687 149.567C149.024 149.503 146.402 149.397 143.819 149.248L143.704 151.245ZM159.573 151.628C162.169 151.607 164.799 151.546 167.466 151.445L167.39 149.447C164.743 149.547 162.132 149.607 159.557 149.628L159.573 151.628ZM175.432 151.028C178.011 150.856 180.622 150.647 183.264 150.4L183.078 148.409C180.453 148.654 177.86 148.862 175.299 149.032L175.432 151.028ZM191.218 149.552C193.778 149.246 196.367 148.906 198.985 148.529L198.701 146.549C196.098 146.924 193.525 147.262 190.981 147.567L191.218 149.552ZM206.888 147.298C209.432 146.872 212.003 146.413 214.599 145.92L214.227 143.955C211.644 144.445 209.087 144.902 206.558 145.326L206.888 147.298ZM222.42 144.351C224.953 143.816 227.51 143.249 230.092 142.65L229.64 140.702C227.071 141.298 224.526 141.862 222.006 142.394L222.42 144.351ZM237.806 140.785C239.103 140.458 240.407 140.123 241.716 139.781L241.21 137.846C239.907 138.187 238.609 138.52 237.317 138.845L237.806 140.785ZM241.716 139.781C242.984 139.449 244.254 139.119 245.526 138.791L245.026 136.855C243.753 137.183 242.481 137.514 241.21 137.846L241.716 139.781ZM253.173 136.847C255.724 136.208 258.28 135.577 260.842 134.954L260.369 133.011C257.803 133.635 255.242 134.267 252.687 134.907L253.173 136.847ZM268.514 133.119C271.075 132.516 273.64 131.923 276.208 131.338L275.765 129.388C273.191 129.974 270.622 130.568 268.056 131.172L268.514 133.119ZM283.909 129.618C286.478 129.054 289.05 128.5 291.624 127.957L291.211 126C288.632 126.544 286.055 127.099 283.48 127.664L283.909 129.618ZM299.355 126.357C301.933 125.835 304.513 125.323 307.093 124.823L306.712 122.86C304.127 123.361 301.542 123.874 298.958 124.397L299.355 126.357ZM314.852 123.354C317.44 122.875 320.027 122.409 322.614 121.955L322.268 119.985C319.676 120.44 317.082 120.908 314.488 121.387L314.852 123.354ZM330.397 120.626C332.995 120.195 335.592 119.778 338.185 119.373L337.877 117.397C335.277 117.802 332.674 118.221 330.07 118.653L330.397 120.626ZM345.988 118.197C348.597 117.817 351.203 117.452 353.804 117.101L353.537 115.119C350.929 115.471 348.316 115.837 345.7 116.218L345.988 118.197ZM361.622 116.091C364.242 115.767 366.857 115.459 369.466 115.167L369.244 113.18C366.627 113.472 364.005 113.781 361.377 114.106L361.622 116.091ZM377.296 114.338C379.927 114.076 382.551 113.83 385.167 113.603L384.994 111.611C382.369 111.839 379.737 112.085 377.098 112.348L377.296 114.338ZM393.005 112.973C395.646 112.779 398.278 112.603 400.899 112.447L400.781 110.45C398.149 110.607 395.508 110.783 392.859 110.978L393.005 112.973ZM408.744 112.037C411.392 111.918 414.03 111.82 416.655 111.743L416.597 109.744C413.961 109.821 411.313 109.92 408.654 110.039L408.744 112.037ZM424.502 111.578C427.155 111.544 429.796 111.533 432.421 111.546L432.431 109.546C429.793 109.533 427.141 109.544 424.476 109.578L424.502 111.578ZM440.265 111.655C442.92 111.717 445.558 111.804 448.178 111.917L448.264 109.919C445.63 109.805 442.979 109.718 440.312 109.656L440.265 111.655ZM456.013 112.337C458.662 112.507 461.292 112.705 463.9 112.932L464.073 110.939C461.449 110.711 458.805 110.512 456.142 110.341L456.013 112.337ZM471.715 113.706C474.349 113.999 476.96 114.323 479.547 114.68L479.82 112.699C477.215 112.34 474.587 112.013 471.936 111.718L471.715 113.706ZM487.322 115.861C489.93 116.294 492.51 116.763 495.061 117.266L495.449 115.304C492.877 114.796 490.277 114.325 487.65 113.888L487.322 115.861ZM502.767 118.916C505.331 119.51 507.864 120.142 510.363 120.813L510.882 118.882C508.359 118.204 505.804 117.567 503.218 116.968L502.767 118.916ZM517.95 123.006C520.466 123.785 522.944 124.608 525.383 125.475L526.053 123.591C523.587 122.714 521.083 121.883 518.543 121.095L517.95 123.006ZM532.737 128.273C535.182 129.267 537.584 130.31 539.94 131.403L540.781 129.588C538.395 128.482 535.964 127.426 533.49 126.42L532.737 128.273ZM546.944 134.87C549.281 136.103 551.567 137.391 553.8 138.734L554.831 137.02C552.565 135.657 550.246 134.351 547.878 133.101L546.944 134.87ZM560.389 142.964C562.552 144.445 564.658 145.985 566.706 147.586L567.938 146.01C565.856 144.383 563.716 142.818 561.52 141.314L560.389 142.964ZM572.72 152.609C574.667 154.348 576.552 156.149 578.374 158.014L579.805 156.616C577.951 154.718 576.032 152.886 574.053 151.117L572.72 152.609ZM583.648 163.803C585.327 165.781 586.941 167.823 588.490 169.932L590.102 168.748C588.525 166.602 586.882 164.523 585.173 162.509L583.648 163.803ZM592.901 176.403C594.283 178.591 595.600 180.844 596.850 183.163L598.611 182.214C597.339 179.855 595.998 177.562 594.592 175.335L592.901 176.403ZM600.321 190.15C601.399 192.511 602.412 194.935 603.360 197.423L605.229 196.711C604.266 194.183 603.236 191.720 602.141 189.319L600.321 190.15ZM605.909 204.774C606.681 207.235 607.394 209.754 608.045 212.331L609.984 211.842C609.324 209.228 608.601 206.673 607.817 204.175L605.909 204.774ZM609.760 219.984C610.256 222.502 610.697 225.072 611.081 227.695L613.060 227.405C612.671 224.750 612.225 222.148 611.723 219.598L609.760 219.984ZM612.044 235.526C612.299 238.072 612.504 240.665 612.658 243.305L614.654 243.189C614.499 240.521 614.292 237.901 614.034 235.327L612.044 235.526ZM612.961 251.206C613.010 253.768 613.013 256.371 612.969 259.018L614.969 259.051C615.013 256.381 615.010 253.754 614.961 251.168L612.961 251.206ZM612.707 266.9C612.641 268.235 612.564 269.579 612.475 270.934L614.470 271.066C614.470 269.700 614.470 268.345 614.470 267L612.707 266.9Z"
                                    fill="#A6A6A6" />
                            </svg>
                        </div>
                        <div class="step-text">
                            <div class="step-badge" data-i18n="step_badge_1">Step 1</div>
                            <h3 data-i18n="driver_step1_title">Register as Partner</h3>
                            <p data-i18n="driver_step1_desc">Complete your profile, upload your license, and provide
                                vehicle details to join our
                                network.</p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="step-item">
                        <div class="step-image-wrapper">
                            <img src="{{ asset('assets/website/img/mobile-screen-2.png') }}" alt="Get Verified"
                                class="step-image">
                            <!-- External Connector: Grey Mdl Line -->
                            <svg class="step-connector" width="622" height="272" viewBox="0 0 622 272" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M380.537 138.813L380.284 139.781L380.537 138.813ZM9.27946 271.659C8.91537 272.075 8.28356 272.116 7.86829 271.752L1.101 265.819C0.685729 265.455 0.644241 264.823 1.00834 264.407C1.37243 263.992 2.00424 263.951 2.41951 264.315L8.43488 269.589L13.7089 263.573C14.073 263.158 14.7048 263.117 15.1201 263.481C15.5354 263.845 15.5768 264.477 15.2127 264.892L9.27946 271.659ZM620.488 0.828745C620.713 2.12197 620.913 3.42934 621.088 4.74962L619.106 5.01266C618.934 3.7186 618.738 2.43773 618.518 1.17126L620.488 0.828745ZM621.831 12.6897C621.977 15.3102 622.029 17.9697 621.985 20.6595L619.985 20.6271C620.028 17.9843 619.977 15.3727 619.834 12.8007L621.831 12.6897ZM621.582 28.6168C621.361 31.2353 621.05 33.8741 620.649 36.5258L618.672 36.2266C619.066 33.618 619.372 31.0227 619.59 28.4481L621.582 28.6168ZM619.206 44.3548C618.647 46.925 618.003 49.5004 617.271 52.0744L615.347 51.5276C616.068 48.9939 616.702 46.4591 617.252 43.9298L619.206 44.3548ZM614.859 59.6567C613.984 62.1385 613.025 64.6129 611.983 67.074L610.141 66.2937C611.168 63.8708 612.111 61.4348 612.973 58.9915L614.859 59.6567ZM608.655 74.2991C607.482 76.6546 606.227 78.9918 604.89 81.3053L603.159 80.3047C604.474 78.027 605.71 75.726 606.865 73.407L608.655 74.2991ZM600.701 88.0658C599.248 90.2581 597.716 92.4229 596.104 94.5553L594.509 93.3495C596.095 91.2501 597.603 89.1188 599.034 86.9606L600.701 88.0658ZM591.117 100.749C589.407 102.745 587.621 104.705 585.759 106.626L584.323 105.234C586.157 103.343 587.915 101.413 589.599 99.4479L591.117 100.749ZM580.052 112.167C578.113 113.938 576.101 115.669 574.017 117.355L572.76 115.8C574.812 114.14 576.793 112.435 578.703 110.69L580.052 112.167ZM567.679 122.179C565.547 123.705 563.348 125.186 561.08 126.618L560.012 124.927C562.247 123.515 564.414 122.056 566.515 120.553L567.679 122.179ZM554.258 130.663C551.974 131.933 549.627 133.156 547.217 134.329L546.341 132.53C548.719 131.373 551.034 130.167 553.286 128.915L554.258 130.663ZM539.975 137.619C537.557 138.643 535.081 139.618 532.547 140.542L531.861 138.663C534.364 137.75 536.809 136.787 539.195 135.777L539.975 137.619ZM525.061 143.067C522.572 143.841 520.032 144.568 517.438 145.246L516.933 143.311C519.497 142.641 522.008 141.923 524.467 141.158L525.061 143.067ZM509.681 147.089C507.138 147.635 504.548 148.135 501.91 148.587L501.572 146.616C504.183 146.168 506.746 145.673 509.262 145.133L509.681 147.089ZM494.086 149.769C491.482 150.11 488.835 150.407 486.144 150.656L485.959 148.665C488.625 148.417 491.248 148.124 493.826 147.786L494.086 149.769ZM478.296 151.245C475.69 151.395 473.045 151.502 470.361 151.566L470.313 149.567C472.976 149.503 475.598 149.397 478.181 149.248L478.296 151.245ZM462.427 151.628C459.831 151.607 457.201 151.546 454.534 151.445L454.61 149.447C457.257 149.547 459.868 149.607 462.443 149.628L462.427 151.628ZM446.568 151.028C443.989 150.856 441.378 150.647 438.736 150.4L438.922 148.409C441.547 148.654 444.14 148.862 446.701 149.032L446.568 151.028ZM430.782 149.552C428.222 149.246 425.633 148.906 423.015 148.529L423.299 146.549C425.902 146.924 428.475 147.262 431.019 147.567L430.782 149.552ZM415.112 147.298C412.568 146.872 409.997 146.413 407.401 145.92L407.773 143.955C410.356 144.445 412.913 144.902 415.442 145.326L415.112 147.298ZM399.58 144.351C397.047 143.816 394.49 143.249 391.908 142.65L392.36 140.702C394.929 141.298 397.474 141.862 399.994 142.394L399.58 144.351ZM384.194 140.785C382.897 140.458 381.593 140.123 380.284 139.781L380.79 137.846C382.093 138.187 383.391 138.52 384.683 138.845L384.194 140.785ZM380.284 139.781C379.016 139.449 377.746 139.119 376.474 138.791L376.974 136.855C378.247 137.183 379.519 137.514 380.79 137.846L380.284 139.781ZM368.827 136.847C366.276 136.208 363.72 135.577 361.158 134.954L361.631 133.011C364.197 133.635 366.758 134.267 369.313 134.907L368.827 136.847ZM353.486 133.119C350.925 132.516 348.36 131.923 345.792 131.338L346.235 129.388C348.809 129.974 351.378 130.568 353.944 131.172L353.486 133.119ZM338.091 129.618C335.522 129.054 332.95 128.5 330.376 127.957L330.789 126C333.368 126.544 335.945 127.099 338.520 127.664L338.091 129.618ZM322.645 126.357C320.067 125.835 317.487 125.323 314.907 124.823L315.288 122.86C317.873 123.361 320.458 123.874 323.042 124.397L322.645 126.357ZM307.148 123.354C304.56 122.875 301.973 122.409 299.386 121.955L299.732 119.985C302.324 120.44 304.918 120.908 307.512 121.387L307.148 123.354ZM291.603 120.626C289.005 120.195 286.408 119.778 283.815 119.373L284.123 117.397C286.723 117.802 289.326 118.221 291.930 118.653L291.603 120.626ZM276.012 118.197C273.403 117.817 270.797 117.452 268.196 117.101L268.463 115.119C271.071 115.471 273.684 115.837 276.300 116.218L276.012 118.197ZM260.378 116.091C257.758 115.767 255.143 115.459 252.534 115.167L252.756 113.18C255.373 113.472 257.995 113.781 260.623 114.106L260.378 116.091ZM244.704 114.338C242.073 114.076 239.449 113.83 236.833 113.603L237.006 111.611C239.631 111.839 242.263 112.085 244.902 112.348L244.704 114.338ZM228.995 112.973C226.354 112.779 223.722 112.603 221.101 112.447L221.219 110.45C223.851 110.607 226.492 110.783 229.141 110.978L228.995 112.973ZM213.256 112.037C210.608 111.918 207.97 111.82 205.345 111.743L205.403 109.744C208.039 109.821 210.687 109.92 213.346 110.039L213.256 112.037ZM197.498 111.578C194.845 111.544 192.204 111.533 189.579 111.546L189.569 109.546C192.207 109.533 194.859 109.544 197.524 109.578L197.498 111.578ZM181.735 111.655C179.08 111.717 176.442 111.804 173.822 111.917L173.736 109.919C176.37 109.805 179.021 109.718 181.688 109.656L181.735 111.655ZM165.987 112.337C163.338 112.507 160.708 112.705 158.1 112.932L157.927 110.939C160.551 110.711 163.195 110.512 165.858 110.341L165.987 112.337ZM150.285 113.706C147.651 113.999 145.04 114.323 142.453 114.68L142.18 112.699C144.785 112.34 147.413 112.013 150.064 111.718L150.285 113.706ZM134.678 115.861C132.07 116.294 129.49 116.763 126.939 117.266L126.551 115.304C129.123 114.796 131.723 114.325 134.350 113.888L134.678 115.861ZM119.233 118.916C116.669 119.51 114.136 120.142 111.637 120.813L111.118 118.882C113.641 118.204 116.196 117.567 118.782 116.968L119.233 118.916ZM104.05 123.006C101.534 123.785 99.0564 124.608 96.6173 125.475L95.9474 123.591C98.413 122.714 100.917 121.883 103.457 121.095L104.05 123.006ZM89.2634 128.273C86.8180 129.267 84.4162 130.310 82.0599 131.403L81.2186 129.588C83.6048 128.482 86.0360 127.426 88.5102 126.420L89.2634 128.273ZM75.0557 134.87C72.7193 136.103 70.4332 137.391 68.1995 138.734L67.1688 137.020C69.4352 135.657 71.7536 134.351 74.1220 133.101L75.0557 134.87ZM61.6107 142.964C59.4483 144.445 57.3420 145.985 55.2938 147.586L54.0625 146.010C56.1443 144.383 58.2843 142.818 60.4804 141.314L61.6107 142.964ZM49.2797 152.609C47.3333 154.348 45.4480 156.149 43.6260 158.014L42.1953 156.616C44.0495 154.718 45.9676 152.886 47.9474 151.117L49.2797 152.609ZM38.3521 163.803C36.6734 165.781 35.0588 167.823 33.5104 169.932L31.8985 168.748C33.4748 166.602 35.1185 164.523 36.8274 162.509L38.3521 163.803ZM29.0994 176.403C27.7172 178.591 26.4000 180.844 25.1497 183.163L23.3893 182.214C24.6612 179.855 26.0016 177.562 27.4084 175.335L29.0994 176.403ZM21.6787 190.15C20.6011 192.511 19.5875 194.935 18.6398 197.423L16.7708 196.711C17.7336 194.183 18.7636 191.720 19.8592 189.319L21.6787 190.15ZM16.0910 204.774C15.3187 207.235 14.6063 209.754 13.9555 212.331L12.0163 211.842C12.6763 209.228 13.3989 206.673 14.1828 204.175L16.0910 204.774ZM12.2396 219.984C11.7438 222.502 11.3031 225.072 10.9187 227.695L8.93982 227.405C9.32882 224.750 9.77504 222.148 10.2773 219.598L12.2396 219.984ZM9.95563 235.526C9.70064 238.072 9.49583 240.665 9.34222 243.305L7.34560 243.189C7.50078 240.521 7.70776 237.901 7.96558 235.327L9.95563 235.526ZM9.03911 251.206C8.99016 253.768 8.98704 256.371 9.03057 259.018L7.03084 259.051C6.98693 256.381 6.99007 253.754 7.03948 251.168L9.03911 251.206ZM9.29264 266.9C9.35886 268.235 9.43641 269.579 9.52539 270.934L7.52969 271.066C7.44002 269.700 7.36185 268.345 7.29510 267L9.29264 266.9Z"
                                    fill="#A6A6A6" />
                            </svg>
                        </div>
                        <div class="step-text">
                            <div class="step-badge" data-i18n="step_badge_2">Step 2</div>
                            <h3 data-i18n="driver_step2_title">Get Verified</h3>
                            <p data-i18n="driver_step2_desc">Wait for our team to review and verify your documents to
                                ensure the highest safety
                                standards.</p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="step-item">
                        <div class="step-image-wrapper">
                            <img src="{{ asset('assets/website/img/mobile-screen-3.png') }}" alt="Accept Bookings"
                                class="step-image">
                            <!-- External Connector: Grey Thd Line (Dashed) -->
                            <svg class="step-connector" width="460" height="280" viewBox="0 0 460 280" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M4.3238 1C-6.60246 62.7778 3.23117 181.973 129.976 164.529C288.407 142.725 468.69 115.471 457.763 279"
                                    stroke="#A6A6A6" stroke-width="2" stroke-dasharray="7.32 7.32" />
                            </svg>
                        </div>
                        <div class="step-text">
                            <div class="step-badge" data-i18n="step_badge_3">Step 3</div>
                            <h3 data-i18n="driver_step3_title">Accept Bookings</h3>
                            <p data-i18n="driver_step3_desc">Once verified, start receiving and accepting ride requests
                                directly on your driver
                                dashboard.</p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="step-item">
                        <div class="step-image-wrapper">
                            <img src="{{ asset('assets/website/img/mobile-screen-4.png') }}" alt="Earn Revenue"
                                class="step-image">
                        </div>
                        <div class="step-text">
                            <div class="step-badge" data-i18n="step_badge_4">Step 4</div>
                            <h3 data-i18n="driver_step4_title">Earn Revenue</h3>
                            <p data-i18n="driver_step4_desc">Complete trips, provide excellent service, and track your
                                daily or weekly earnings with
                                instant payouts.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Driver Support/FAQ Page -->
        <div class="page-section support-page">
            <div class="support-header">
                <h2 data-i18n="driver_support_title">Driver Support & FAQ</h2>
                <p data-i18n="support_subtitle">Find answers to common questions</p>
            </div>
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <span data-i18n="faq_d_q1">How do I become a driver partner?</span>
                        <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                    <div class="faq-answer" data-i18n="faq_d_a1">
                        Register through our app, complete your profile, upload required documents (license, vehicle
                        registration, insurance), and wait for verification. Once approved, you can start accepting ride
                        requests.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span data-i18n="faq_d_q2">How much can I earn as a driver?</span>
                        <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                    <div class="faq-answer" data-i18n="faq_d_a2">
                        Earnings vary based on hours worked, location, and demand. Our drivers typically earn
                        competitive rates with flexible schedules. You can track your earnings in real-time through the
                        driver app.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span data-i18n="faq_d_q3">When do I get paid?</span>
                        <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                    <div class="faq-answer" data-i18n="faq_d_a3">
                        Payments are processed weekly via direct bank transfer. You can also opt for instant payouts
                        (subject to fees) to access your earnings immediately after completing trips.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span data-i18n="faq_d_q4">What documents do I need?</span>
                        <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                    <div class="faq-answer" data-i18n="faq_d_a4">
                        You'll need a valid driver's license, vehicle registration certificate, insurance papers, and
                        background check clearance. All documents are verified during the registration process.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span data-i18n="faq_d_q5">Can I work flexible hours?</span>
                        <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                    <div class="faq-answer" data-i18n="faq_d_a5">
                        Yes! One of the biggest advantages is flexible scheduling. You can go online or offline anytime
                        you want. Work full-time or part-time - the choice is yours.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span data-i18n="faq_d_q6">What if I have issues with a passenger?</span>
                        <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                    <div class="faq-answer" data-i18n="faq_d_a6">
                        Our 24/7 support team is always available to assist. Report any issues through the app, and
                        we'll investigate promptly. We prioritize driver safety and satisfaction.
                    </div>
                </div>
            </div>

            <div class="support-links">
                <h3 data-i18n="need_help_title">Need More Help?</h3>
                <div class="support-link-grid">
                    <a href="tel:+1234567890" class="support-link-card">
                        <div class="support-link-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                        </div>
                        <h4 data-i18n="contact_hotline">Driver Hotline</h4>
                        <p data-i18n="contact_247">24/7 Support</p>
                    </a>

                    <a href="mailto:drivers@example.com" class="support-link-card">
                        <div class="support-link-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                        </div>
                        <h4 data-i18n="contact_email_support">Email Support</h4>
                        <p data-i18n="contact_quick">Quick Response</p>
                    </a>

                    <a href="https://wa.me/1234567890" class="support-link-card">
                        <div class="support-link-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                            </svg>
                        </div>
                        <h4 data-i18n="contact_whatsapp">WhatsApp</h4>
                        <p data-i18n="contact_chat">Chat Support</p>
                    </a>

                    <a href="#" class="support-link-card">
                        <div class="support-link-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                        </div>
                        <h4 data-i18n="contact_live">Live Chat</h4>
                        <p data-i18n="contact_instant">Instant Help</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- Driver Profile Page -->
        <div class="page-section profile-page">
            <div class="profile-container">
                <h2 class="profile-title" data-i18n="driver_portal_title">Driver Portal</h2>
                <p class="profile-subtitle" data-i18n="driver_portal_subtitle">Sign in to access your driver dashboard
                </p>

                <div class="login-form">
                    <div class="form-group">
                        <label for="driver-email" data-i18n="label_email">Email Address</label>
                        <input type="email" id="driver-email" class="form-input" placeholder="Enter your email"
                            data-i18n="placeholder_email">
                    </div>
                    <div class="form-group">
                        <label for="driver-password" data-i18n="label_password">Password</label>
                        <input type="password" id="driver-password" class="form-input" placeholder="Enter your password"
                            data-i18n="placeholder_password">
                    </div>
                    <div class="form-options">
                        <div class="checkbox-group">
                            <input type="checkbox" id="remember-driver">
                            <label for="remember-driver" data-i18n="label_remember">Remember me</label>
                        </div>
                        <a href="#" class="forgot-link" data-i18n="link_forgot">Forgot Password?</a>
                    </div>
                    <button class="form-submit" data-i18n="btn_signin">Sign In</button>
                    <p class="signup-link"><span data-i18n="text_new_driver">New driver?</span> <a href="#"
                            data-i18n="link_apply">Apply Now</a></p>
                </div>
            </div>
        </div>
    </div>



    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <!-- Brand Column -->
            <div class="footer-col footer-brand">
                <div class="logo"><img src="{{ asset('assets/website/header_logo_v2.png') }}" alt="Logo" width="200"
                        height="auto" style="margin-bottom: 0;"></div>
                <p>Connecting you with professional drivers for a seamless travel experience. Safe, reliable, and
                    premium service 24/7.</p>
                <div class="social-links">
                    <a href="#" class="social-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                        </svg>
                    </a>
                    <a href="#" class="social-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                    <a href="#" class="social-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z">
                            </path>
                        </svg>
                    </a>
                    <a href="#" class="social-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z">
                            </path>
                            <rect x="2" y="9" width="4" height="12"></rect>
                            <circle cx="4" cy="4" r="2"></circle>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Links Column -->
            <div class="footer-col">
                <h4 data-i18n="footer_company">Company</h4>
                <ul class="footer-links-list">
                    <li><a href="#" data-i18n="footer_about">About Us</a></li>
                    <li><a href="#" data-i18n="footer_services">Our Services</a></li>
                    <li><a href="#" data-i18n="footer_careers">Careers</a></li>
                    <li><a href="#" data-i18n="footer_press">Press & Media</a></li>
                    <li><a href="#" data-i18n="footer_contact">Contact Us</a></li>
                </ul>
            </div>

            <!-- Links Column -->
            <div class="footer-col">
                <h4 data-i18n="footer_support">Support</h4>
                <ul class="footer-links-list">
                    <li><a href="#" data-i18n="footer_help">Help Center</a></li>
                    <li><a href="#" data-i18n="footer_trust">Trust & Safety</a></li>
                    <li><a href="#" data-i18n="footer_privacy_policy">Privacy Policy</a></li>
                    <li><a href="#" data-i18n="footer_terms">Terms of Service</a></li>
                    <li><a href="#" data-i18n="footer_rules">Driver Rules</a></li>
                </ul>
            </div>

            <!-- Newsletter Column -->
            <div class="footer-col">
                <h4>Stay Updated</h4>
                <p style="margin-bottom: 1rem;">Subscribe to our newsletter for latest updates and offers.</p>
                <form class="newsletter-form" onsubmit="event.preventDefault();">
                    <input type="email" class="newsletter-input" placeholder="Enter your email"
                        data-i18n="footer_placeholder_email">
                    <button type="submit" class="newsletter-btn" data-i18n="footer_join">Join</button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="copyright">
                &copy; 2025 Chalok Vai. All rights reserved.
            </div>
            <div class="bottom-links">
                <a href="#" data-i18n="link_privacy">Privacy</a>
                <a href="#" data-i18n="link_terms">Terms</a>
                <a href="#" data-i18n="link_sitemap">Sitemap</a>
            </div>
        </div>
    </footer>

    <script>
        // Tab switching functionality
        // Tab switching functionality
        const userToggle = document.querySelector('.user-toggle');
        const userButtons = userToggle ? userToggle.querySelectorAll('button') : [];
        const userContent = document.querySelector('.user-content');
        const driverContent = document.querySelector('.driver-content');
        const loginBtn = document.getElementById('header-login-btn');
        const langOptions = document.querySelectorAll('.lang-option');
        const userToggleSlider = document.getElementById('user-toggle-slider');

        // Translations Data
        const translations = {
            en: {
                // Header & Menu
                header_login: "Login",
                header_for_user: "For User",
                header_for_driver: "For Driver",
                menu_title: "Menu",
                menu_home: "Home",
                menu_support: "Support & FAQ",
                menu_profile: "Profile",
                menu_logout: "Logout",
                menu_get_help: "Get Help",

                // User Hero
                user_hero_title: "Professional driver<br>at your service",
                user_hero_desc: "Professional drivers available 24/7 <br> for all your travel needs",
                btn_book_now: "Book now",
                btn_learn_more: "Learn more",

                // User Services
                user_services_title: "Choose Your Service",
                service_hourly: "Hourly<br>Driver",
                service_daily: "Daily<br>Driver",
                service_outstation: "Out-station<br>Driver",
                hint_select_service: "Select Service",

                // User Steps
                section_how_it_works: "How it Works",
                step_badge_1: "STEP 1",
                step_badge_2: "STEP 2",
                step_badge_3: "STEP 3",
                step_badge_4: "STEP 4",
                step1_title: "Book Your Driver",
                step1_desc: "Choose your service type, select date, time, and pickup location",
                step2_title: "Get Verified Driver",
                step2_desc: "We assign a verified and professional driver to your booking",
                step3_title: "Track in Real-time",
                step3_desc: "Monitor your driver's arrival with live GPS tracking",
                step4_title: "Enjoy Your Ride",
                step4_desc: "Sit back and enjoy a safe, comfortable journey",

                // User Support
                support_title: "Support & FAQ",
                support_subtitle: "Find answers to common questions",
                faq_u_q1: "How do I book a driver?",
                faq_u_a1: "Simply select your service type (Hourly, Daily, or Out-station), choose your date and time, enter your pickup location, and confirm your booking. A verified driver will be assigned to you instantly.",
                faq_u_q2: "What payment methods are accepted?",
                faq_u_a2: "We accept all major credit cards, debit cards, digital wallets, and cash payments. You can choose your preferred payment method during checkout.",
                faq_u_q3: "Can I cancel my booking?",
                faq_u_a3: "Yes, you can cancel your booking up to 2 hours before the scheduled time without any cancellation charges. Cancellations made less than 2 hours before may incur a small fee.",
                faq_u_q4: "How do I track my driver?",
                faq_u_a4: "Once your driver is assigned, you'll receive real-time GPS tracking updates. You can monitor your driver's location and estimated arrival time directly in the app.",
                faq_u_q5: "Are the drivers verified and safe?",
                faq_u_a5: "Absolutely! All our drivers undergo a thorough background check, license verification, and vehicle inspection. We ensure only professional and verified drivers join our platform.",
                faq_u_q6: "What should I do if I have a complaint?",
                faq_u_a6: "You can contact our 24/7 support team through the app, email, or phone. We take all complaints seriously and will investigate and resolve any issues promptly.",

                // Support Links
                need_help_title: "Need More Help?",
                contact_call: "Call Us",
                contact_247: "24/7 Support",
                contact_email: "Email Us",
                contact_quick: "Quick Response",
                contact_whatsapp: "WhatsApp",
                contact_chat: "Chat Support",
                contact_live: "Live Chat",
                contact_instant: "Instant Help",

                // User Login
                login_welcome: "Welcome Back!",
                login_subtitle: "Sign in to continue your journey",
                label_email: "Email Address",
                placeholder_email: "Enter your email",
                label_password: "Password",
                placeholder_password: "Enter your password",
                label_remember: "Remember me",
                link_forgot: "Forgot Password?",
                btn_signin: "Sign In",
                text_no_account: "Don't have an account?",
                link_signup: "Sign Up",

                // Driver Content
                driver_hero_title: "Become a Professional<br>Driver Partner",
                driver_hero_desc: "Join our driver community and earn flexible income on your own schedule",
                btn_register: "Register Now",

                driver_benefits_title: "Why Join Us",
                benefit_flexible: "Flexible<br>Schedule",
                benefit_earn: "Earn<br>More",
                benefit_instant: "Instant<br>Payouts",
                hint_select_benefit: "Select Benefit",

                driver_step1_title: "Complete Your Registration",
                driver_step1_desc: "Sign up with your details, upload required documents, and verify your driver's license and vehicle information.",
                driver_step2_title: "Get Approved & Go Online",
                driver_step2_desc: "Once your profile is verified and approved, you can go online and start receiving ride requests from customers.",
                driver_step3_title: "Start Earning",
                driver_step3_desc: "Accept ride requests, complete trips, and earn money. Track your earnings and get paid instantly via secure payment methods.",

                driver_support_title: "Driver Support & FAQ",
                faq_d_q1: "How do I become a driver partner?",
                faq_d_a1: "Register through our app, complete your profile, upload required documents (license, vehicle registration, insurance), and wait for verification. Once approved, you can start accepting ride requests.",
                faq_d_q2: "How much can I earn as a driver?",
                faq_d_a2: "Earnings vary based on hours worked, location, and demand. Our drivers typically earn competitive rates with flexible schedules. You can track your earnings in real-time through the driver app.",
                faq_d_q3: "When do I get paid?",
                faq_d_a3: "Payments are processed weekly via direct bank transfer. You can also opt for instant payouts (subject to fees) to access your earnings immediately after completing trips.",
                faq_d_q4: "What documents do I need?",
                faq_d_a4: "You'll need a valid driver's license, vehicle registration certificate, insurance papers, and background check clearance. All documents are verified during the registration process.",
                faq_d_q5: "Can I work flexible hours?",
                faq_d_a5: "Yes! One of the biggest advantages is flexible scheduling. You can go online or offline anytime you want. Work full-time or part-time - the choice is yours.",
                faq_d_q6: "What if I have issues with a passenger?",
                faq_d_a6: "Our 24/7 support team is always available to assist. Report any issues through the app, and we'll investigate promptly. We prioritize driver safety and satisfaction.",

                contact_hotline: "Driver Hotline",
                contact_email_support: "Email Support",

                driver_portal_title: "Driver Portal",
                driver_portal_subtitle: "Sign in to access your driver dashboard",
                text_new_driver: "New driver?",
                link_apply: "Apply Now",

                // Footer
                footer_desc: "Connecting you with professional drivers for a seamless travel experience. Safe, reliable, and premium service 24/7.",
                footer_company: "Company",
                footer_about: "About Us",
                footer_services: "Our Services",
                footer_careers: "Careers",
                footer_press: "Press & Media",
                footer_contact: "Contact Us",
                footer_support: "Support",
                footer_help: "Help Center",
                footer_trust: "Trust & Safety",
                footer_privacy_policy: "Privacy Policy",
                footer_terms: "Terms of Service",
                footer_rules: "Driver Rules",
                footer_stay_updated: "Stay Updated",
                footer_subscribe: "Subscribe to our newsletter for latest updates and offers.",
                footer_join: "Join",
                footer_copyright: "© 2025 Chalok Vai. All rights reserved.",
                link_privacy: "Privacy",
                link_terms: "Terms",
                link_sitemap: "Sitemap",
                footer_placeholder_email: "Enter your email",
            },
            bn: {
                // ... (start of bn)
                // Header & Menu
                header_login: "লগইন",
                header_for_user: "ব্যবহারকারীর জন্য",
                header_for_driver: "ড্রাইভারের জন্য",
                menu_title: "মেনু",
                menu_home: "হোম",
                menu_support: "সহায়তা এবং প্রশ্নাবলী",
                menu_profile: "প্রোফাইল",
                menu_logout: "লগ আউট",
                menu_get_help: "সাহায্য নিন",

                // User Hero
                user_hero_title: "পেশাদার ড্রাইভার<br>আপনার সেবায়",
                user_hero_desc: "আপনার সমস্ত ভ্রমণের জন্য দিনরাত্রি ২৪ ঘন্টা<br>পেশাদার ড্রাইভার প্রস্তুত",
                btn_book_now: "বুক করুন",
                btn_learn_more: "আরও জানুন",

                // User Services
                user_services_title: "আপনার সেবা নির্বাচন করুন",
                service_hourly: "ঘণ্টা হিসেবে<br>ড্রাইভার",
                service_daily: "দৈনিক<br>ড্রাইভার",
                service_outstation: "আউট-স্টেশন<br>ড্রাইভার",
                hint_select_service: "সেবা নির্বাচন করুন",

                // User Steps
                section_how_it_works: "কিভাবে কাজ করে",
                step_badge_1: "ধাপ ১",
                step_badge_2: "ধাপ ২",
                step_badge_3: "ধাপ ৩",
                step_badge_4: "ধাপ ৪",
                step1_title: "ড্রাইভার বুক করুন",
                step1_desc: "সেবার ধরন, তারিখ, সময় এবং স্থান নির্বাচন করুন",
                step2_title: "যাচাইকৃত ড্রাইভার পান",
                step2_desc: "আমরা আপনার জন্য একজন যাচাইকৃত এবং পেশাদার ড্রাইভার নিয়োগ করব",
                step3_title: "লাইভ ট্র্যাকিং",
                step3_desc: "লাইভ জিপিএস ট্র্যাকিংয়ের মাধ্যমে আপনার ড্রাইভারের অবস্থান দেখুন",
                step4_title: "যাত্রা উপভোগ করুন",
                step4_desc: "নিরাপদ এবং আরামদায়ক যাত্রা উপভোগ করুন",

                // User Support
                support_title: "সহায়তা এবং প্রশ্নাবলী",
                support_subtitle: "সাধারণ প্রশ্নের উত্তর খুঁজুন",
                faq_u_q1: "আমি কিভাবে ড্রাইভার বুক করব?",
                faq_u_a1: "সহজেই আপনার সেবার ধরন নির্বাচন করুন (ঘণ্টা, দৈনিক বা আউট-স্টেশন), তারিখ ও সময় দিন, পিকআপ লোকেশন দিন এবং নিশ্চিত করুন।",
                faq_u_q2: "কি কি পেমেন্ট পদ্ধতি গ্রহণ করা হয়?",
                faq_u_a2: "আমরা সমস্ত প্রধান ক্রেডিট কার্ড, ডেবিট কার্ড, ডিজিটাল ওয়ালেট এবং নগদ পেমেন্ট গ্রহণ করি।",
                faq_u_q3: "আমি কি বুকিং বাতিল করতে পারি?",
                faq_u_a3: "হ্যাঁ, নির্ধারিত সময়ের ২ ঘণ্টা আগে পর্যন্ত কোনো চার্জ ছাড়াই বাতিল করতে পারেন।",
                faq_u_q4: "আমি কিভাবে ড্রাইভার ট্র্যাক করব?",
                faq_u_a4: "ড্রাইভার অ্যাসাইন হওয়ার পর আপনি অ্যাপে রিয়েল-টাইম জিপিএস ট্র্যাকিং দেখতে পাবেন।",
                faq_u_q5: "ড্রাইভাররা কি যাচাইকৃত এবং নিরাপদ?",
                faq_u_a5: "অবশ্যই! আমাদের সকল ড্রাইভারের ব্যাকগ্রাউন্ড চেক, লাইসেন্স ভেরিফিকেশন এবং গাড়ি পরিদর্শন করা হয়।",
                faq_u_q6: "আমার কোনো অভিযোগ থাকলে কি করব?",
                faq_u_a6: "আপনি অ্যাপ, ইমেল বা ফোনের মাধ্যমে আমাদের ২৪/৭ সাপোর্ট টিমে যোগাযোগ করতে পারেন।",

                // Support Links
                need_help_title: "আরও সাহায্য প্রয়োজন?",
                contact_call: "কল করুন",
                contact_247: "২৪/৭ সহায়তা",
                contact_email: "ইমেল করুন",
                contact_quick: "দ্রুত উত্তর",
                contact_whatsapp: "হোয়াটসঅ্যাপ",
                contact_chat: "চ্যাট সাপোর্ট",
                contact_live: "লাইভ চ্যাট",
                contact_instant: "তাৎক্ষণিক সাহায্য",

                // User Login
                login_welcome: "স্বাগতম!",
                login_subtitle: "আপনার যাত্রা শুরু করতে সাইন ইন করুন",
                label_email: "ইমেল ঠিকানা",
                placeholder_email: "আপনার ইমেল দিন",
                label_password: "পাসওয়ার্ড",
                placeholder_password: "আপনার পাসওয়ার্ড দিন",
                label_remember: "আমাকে মনে রাখুন",
                link_forgot: "পাসওয়ার্ড ভুলে গেছেন?",
                btn_signin: "সাইন ইন",
                text_no_account: "অ্যাকাউন্ট নেই?",
                link_signup: "সাইন আপ",

                // Driver Content
                driver_hero_title: "পেশাদার ড্রাইভার<br>পার্টনার হোন",
                driver_hero_desc: "আমাদের ড্রাইভার কমিউনিটিতে যোগ দিন এবং নিজের সময়ে আয় করুন",
                btn_register: "রেজিস্টার করুন",

                driver_benefits_title: "কেন আমাদের সাথে যোগ দেবেন",
                benefit_flexible: "ফ্লেক্সিবল<br>সময়সূচী",
                benefit_earn: "বেশি<br>উপার্জন",
                benefit_instant: "তাৎক্ষণিক<br>পেমেন্ট",
                hint_select_benefit: "সুবিধা নির্বাচন",

                driver_step1_title: "রেজিস্ট্রেশন সম্পন্ন করুন",
                driver_step1_desc: "আপনার বিবরণ দিয়ে সাইন আপ করুন, প্রয়োজনীয় কাগজপত্র আপলোড করুন।",
                driver_step2_title: "অনুমোদন পান",
                driver_step2_desc: "প্রোফাইল যাচাই এবং অনুমোদনের পর আপনি রাইড রিকোয়েস্ট পেতে শুরু করবেন।",
                driver_step3_title: "উপার্জন শুরু করুন",
                driver_step3_desc: "ট্রিপ সম্পন্ন করুন এবং আয় করুন। নিরাপদ পেমেন্ট মেথডে তাৎক্ষণিক টাকা পান।",

                driver_support_title: "ড্রাইভার সহায়তা",
                faq_d_q1: "আমি কিভাবে ড্রাইভার পার্টনার হব?",
                faq_d_a1: "অ্যাপের মাধ্যমে রেজিস্টার করুন, প্রোফাইল সম্পন্ন করুন এবং ভেরিফিকেশনের জন্য অপেক্ষা করুন।",
                faq_d_q2: "আমি কত আয় করতে পারি?",
                faq_d_a2: "আয় আপনার কাজের সময় এবং চাহিদার উপর নির্ভর করে। আমাদের ড্রাইভাররা প্রতিযোগিতামূলক রেট পায়।",
                faq_d_q3: "কখন পেমেন্ট পাব?",
                faq_d_a3: "সরাসরি ব্যাংক ট্রান্সফারের মাধ্যমে সাপ্তাহিক পেমেন্ট করা হয়। ইনস্ট্যান্ট পেআউট অপশনও আছে।",
                faq_d_q4: "কি কি কাগজপত্র লাগবে?",
                faq_d_a4: "বৈধ ড্রাইভিং লাইসেন্স, গাড়ির রেজিস্ট্রেশন এবং ইন্স্যুরেন্স এর কাগজপত্র প্রয়োজন।",
                faq_d_q5: "আমি কি ফ্লেক্সিবল সময়ে কাজ করতে পারি?",
                faq_d_a5: "হ্যাঁ! আপনি যখন খুশি অনলাইন বা অফলাইন হতে পারেন।",
                faq_d_q6: "যাত্রীর সাথে সমস্যা হলে কি করব?",
                faq_d_a6: "আমাদের ২৪/৭ সাপোর্ট টিম সর্বদা সাহায্যের জন্য প্রস্তুত। অ্যাপের মাধ্যমে রিপোর্ট করুন।",

                contact_hotline: "ড্রাইভার হটলাইন",
                contact_email_support: "ইমেল সাপোর্ট",

                driver_portal_title: "ড্রাইভার পোর্টাল",
                driver_portal_subtitle: "ড্যাশবোর্ডে প্রবেশ করতে সাইন ইন করুন",
                text_new_driver: "নতুন ড্রাইভার?",
                link_apply: "আবেদন করুন",

                // Footer
                footer_desc: "আপনার ভ্রমণের জন্য পেশাদার ড্রাইভারের সাথে সংযোগ স্থাপন। নিরাপদ, নির্ভরযোগ্য এবং ২৪/৭ সেবা।",
                footer_company: "কোম্পানি",
                footer_about: "আমাদের সম্পর্কে",
                footer_services: "আমাদের সেবা",
                footer_careers: "ক্যারিয়ার",
                footer_press: "প্রেস ও মিডিয়া",
                footer_contact: "যোগাযোগ",
                footer_support: "সহায়তা",
                footer_help: "হেল্প সেন্টার",
                footer_trust: "Trust & Safety",
                footer_privacy_policy: "গোপনীয়তা নীতি",
                footer_terms: "ব্যবহারের শর্তাবলী",
                footer_rules: "ড্রাইভার নিয়মাবলী",
                footer_stay_updated: "আপডেট থাকুন",
                footer_subscribe: "সর্বশেষ অফার পেতে আমাদের নিউজলেটারে সাবস্ক্রাইব করুন।",
                footer_join: "যোগ দিন",
                footer_copyright: "&copy; 2025 Chalok Vai। সর্বস্বত্ব সংরক্ষিত।",
                link_privacy: "গোপনীয়তা",
                link_terms: "শর্তাবলী",
                link_sitemap: "সাইটম্যাপ",
                footer_placeholder_email: "আপনার ইমেল দিন"
            }
        };

        function translatePage(lang) {
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (translations[lang] && translations[lang][key]) {
                    if (el.tagName === 'INPUT' && el.getAttribute('placeholder')) {
                        el.placeholder = translations[lang][key];
                    } else {
                        // Keep HTML tags (like <br>) if specific keys have them, otherwise textContent
                        if (['user_hero_title', 'user_hero_desc', 'service_hourly', 'service_daily', 'service_outstation', 'driver_hero_title', 'benefit_flexible', 'benefit_earn', 'benefit_instant'].includes(key)) {
                            el.innerHTML = translations[lang][key];
                        } else {
                            el.textContent = translations[lang][key];
                        }
                    }
                }
            });
            // Update HTML lang attribute
            document.documentElement.lang = lang === 'bn' ? 'bn' : 'en';
        }

        // Tab switching functionality

        let currentTab = 'user'; // Track current tab

        // Update Slider position

        function updateSlider(index) {
            // Safety check if elements exist (might be hidden for auth users)
            if (!userButtons || userButtons.length === 0 || !userToggleSlider) return;

            const targetBtn = userButtons[index];
            if (targetBtn) {
                const width = targetBtn.offsetWidth;
                const left = targetBtn.offsetLeft;

                userToggleSlider.style.width = width + 'px';
                userToggleSlider.style.transform = `translateX(${left}px)`;
            }
        }

        // Initialize slider
        // setTimeout to ensure fonts/styles loaded
        setTimeout(() => updateSlider(0), 50);

        // Language toggle functionality
        langOptions.forEach(option => {
            option.addEventListener('click', () => {
                langOptions.forEach(opt => opt.classList.remove('active'));
                option.classList.add('active');

                const lang = option.getAttribute('data-lang');
                translatePage(lang);
                localStorage.setItem('selectedLang', lang); // Save preference
                // Update slider after text change
                setTimeout(() => {
                    const activeIndex = currentTab === 'user' ? 0 : 1;
                    updateSlider(activeIndex);
                }, 0);
            });
        });

        // Initialize language from localStorage or default
        const savedLang = localStorage.getItem('selectedLang') || 'en';
        document.querySelector(`.lang-option[data-lang="${savedLang}"]`).click();

        // Helper to update login link
        // Helper to update login link
        // Helper to update login link
        function updateLoginLink(tab) {
            if (!loginBtn) return;

            if (tab === 'user') {
                loginBtn.href = "{{ url('/customer/login') }}";
            } else {
                loginBtn.href = "{{ url('/driver/login') }}";
            }

            // Respect current language preference
            const currentLang = localStorage.getItem('selectedLang') || 'en';
            if (translations[currentLang] && translations[currentLang]['header_login']) {
                loginBtn.textContent = translations[currentLang]['header_login'];
            }
        }

        // Initialize login link
        updateLoginLink('user');

        function setActiveTab(index) {
            // Update button active states if they exist
            if (userButtons && userButtons.length > 0) {
                userButtons.forEach(btn => btn.classList.remove('active'));
                if (userButtons[index]) {
                    userButtons[index].classList.add('active');
                }
                updateSlider(index);
            }

            // Update content visibility
            if (index === 0) {
                // User tab
                userContent.classList.add('active');
                driverContent.classList.remove('active');
                currentTab = 'user';
                updateLoginLink('user');
            } else {
                // Driver tab
                driverContent.classList.add('active');
                userContent.classList.remove('active');
                currentTab = 'driver';
                updateLoginLink('driver');
            }
        }

        if (userButtons) {
            userButtons.forEach((button, index) => {
                button.addEventListener('click', () => {
                    setActiveTab(index);

                    // Show home page when switching tabs
                    showPage('home');

                    // Re-trigger animations when switching tabs
                    setTimeout(() => {
                        animateSteps();
                    }, 100);
                });
            });
        }

        // Navigation functionality
        function showPage(page) {
            const activeContent = currentTab === 'user' ? userContent : driverContent;
            const pages = activeContent.querySelectorAll('.page-section');

            pages.forEach(p => p.classList.remove('active'));

            if (page === 'home') {
                activeContent.querySelector('.home-page').classList.add('active');
            } else if (page === 'support') {
                activeContent.querySelector('.support-page').classList.add('active');
                // Initialize FAQ when support page is shown
                setTimeout(() => {
                    initFAQ();
                }, 150);
            } else if (page === 'profile') {
                activeContent.querySelector('.profile-page').classList.add('active');
            }
        }

        // Initialize FAQ on page load
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                initFAQ();
            }, 300);
        });

        // Logo click to home
        const logoHome = document.getElementById('logo-home');
        if (logoHome) {
            logoHome.addEventListener('click', () => {
                setActiveTab(0);
                // Show home page
                showPage('home');
            });
        }

        // Side Drawer functionality
        const menuToggle = document.getElementById('menu-toggle');
        const drawerOverlay = document.getElementById('drawer-overlay');
        const sideDrawer = document.getElementById('side-drawer');
        const drawerClose = document.getElementById('drawer-close');
        const drawerMenuItems = document.querySelectorAll('.drawer-menu-item[data-page]');

        function openDrawer() {
            if (drawerOverlay && sideDrawer) {
                drawerOverlay.classList.add('active');
                sideDrawer.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeDrawer() {
            if (drawerOverlay && sideDrawer) {
                drawerOverlay.classList.remove('active');
                sideDrawer.classList.remove('active');
                document.body.style.overflow = '';
            }
        }

        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                openDrawer();
            });
        }

        if (drawerClose) {
            drawerClose.addEventListener('click', () => {
                closeDrawer();
            });
        }

        if (drawerOverlay) {
            drawerOverlay.addEventListener('click', () => {
                closeDrawer();
            });
        }

        // Handle drawer menu item clicks
        if (drawerMenuItems.length > 0) {
            drawerMenuItems.forEach(item => {
                item.addEventListener('click', (e) => {
                    e.preventDefault();
                    const page = item.dataset.page;



                    // Show the selected page
                    showPage(page);

                    // Close drawer
                    closeDrawer();
                });
            });
        }

        // Close drawer on swipe right (mobile)
        if (sideDrawer) {
            let touchStartX = 0;
            let touchEndX = 0;

            sideDrawer.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            });

            sideDrawer.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                if (touchStartX - touchEndX > 100 && sideDrawer.classList.contains('active')) {
                    closeDrawer();
                }
            });
        }



        // FAQ Toggle functionality
        function initFAQ() {
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                // Check if already has listener
                if (item.dataset.faqInitialized === 'true') {
                    return;
                }

                const question = item.querySelector('.faq-question');
                if (!question) return;

                question.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    const isActive = item.classList.contains('active');

                    // Close all other items
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            otherItem.classList.remove('active');
                        }
                    });

                    // Toggle current item
                    if (isActive) {
                        item.classList.remove('active');
                    } else {
                        item.classList.add('active');
                    }
                });

                // Mark as initialized
                item.dataset.faqInitialized = 'true';
            });
        }

        // Scroll-triggered animations for steps
        function animateSteps() {
            const steps = document.querySelectorAll('.step');

            const observerOptions = {
                threshold: 0.2,
                rootMargin: '0px 0px -100px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, observerOptions);

            steps.forEach(step => {
                observer.observe(step);
            });
        }

        // Initialize animations on page load
        window.addEventListener('DOMContentLoaded', () => {
            animateSteps();
        });

        if (userContent.classList.contains('active')) {
            animateSteps();
        }

        // --- Service & Trip Type Selection Logic ---
        document.addEventListener('DOMContentLoaded', () => {
            const serviceSection = document.getElementById('choose-service-section');
            const tripTypeSection = document.getElementById('choose-trip-type-section');
            const backButton = document.getElementById('back-to-service');
            const serviceCards = serviceSection.querySelectorAll('.service-card');
            const tripTypeCards = tripTypeSection.querySelectorAll('.service-card');

            // Handle Service Selection
            serviceCards.forEach(card => {
                card.addEventListener('click', () => {
                    const serviceType = card.getAttribute('data-service');

                    // Save to local storage
                    localStorage.setItem('selected_service', serviceType);
                    console.log('Selected service:', serviceType);

                    // Switch sections
                    serviceSection.style.display = 'none';
                    tripTypeSection.style.display = 'block';

                    // Re-trigger scroll animations if needed for the new section
                    // (animateSteps function handles elements with .step, so we might want to ensure visibility)
                    tripTypeSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            // Handle Back Button
            if (backButton) {
                backButton.addEventListener('click', () => {
                    tripTypeSection.style.display = 'none';
                    serviceSection.style.display = 'block';
                    // Clear selection or keep it? Keeping it is usually better UX, but let's just go back.
                });
            }

            // Handle Trip Type Selection (Optional placeholder for next steps)
            tripTypeCards.forEach(card => {
                card.addEventListener('click', () => {
                    const tripType = card.getAttribute('data-trip-type');
                    // Save to local storage or proceed to next step
                    localStorage.setItem('selected_trip_type', tripType);
                    console.log('Selected trip type:', tripType);

                    // Redirect to booking page
                    window.location.href = "{{ url('/booking') }}";
                });
            });

        });



        // Profile Dropdown Toggle
        document.addEventListener('DOMContentLoaded', () => {
            const profileToggle = document.getElementById('profileDropdownToggle');
            if (profileToggle) {
                profileToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    profileToggle.classList.toggle('active');
                });

                // Close on click outside
                document.addEventListener('click', (e) => {
                    if (!profileToggle.contains(e.target)) {
                        profileToggle.classList.remove('active');
                    }
                });
            }
        });
    </script>
</body>

</html>