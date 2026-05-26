<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO -->
    <title>Ozaan | Frontend Developer Portfolio</title>

    <meta name="description"
        content="Modern portfolio website of Ozaan — Frontend Developer, UI Designer, and Laravel Enthusiast creating premium digital experiences.">

    <meta name="keywords"
        content="Frontend Developer, Laravel Developer, Portfolio Website, UI Designer, Tailwind CSS, Web Developer">

    <meta name="author" content="Ozaan">

    <!-- Open Graph -->
    <meta property="og:title" content="Ozaan Portfolio">
    <meta property="og:description"
        content="Modern futuristic portfolio website built with Laravel and Tailwind CSS.">

    <meta property="og:type" content="website">

    <meta property="og:image"
        content="https://images.unsplash.com/photo-1498050108023-c5249f4df085">

    <meta property="og:url"
        content="https://yourdomain.com">

    <!-- Theme Color -->
    <meta name="theme-color" content="#0B0F19">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Ozaan Portfolio</title>
    <link rel="icon" type="image/png" href="/favicon.png">
</head>

<body class="bg-[#0B0F19] text-white min-h-screen cursor-none transition-all duration-500">
    <!-- Loading Screen -->
<div id="loader"
    class="fixed inset-0 z-[9999]
    bg-[#0B0F19]
    flex items-center justify-center
    flex-col gap-6
    transition-all duration-1000">

    <!-- Logo -->
    <h1 class="text-5xl font-bold tracking-widest animate-pulse">

        Ozaan<span class="text-cyan-400">.</span>

    </h1>

    <!-- Loading Bar -->
    <div class="w-64 h-2 bg-white/10 rounded-full overflow-hidden">

        <div id="loadingBar"
            class="h-full w-0 bg-cyan-400 rounded-full transition-all duration-300">
        </div>

    </div>

    <!-- Loading Text -->
    <p class="text-gray-400 tracking-[0.3em] text-sm uppercase">

        Loading Experience

    </p>

</div>
    <div class="fixed inset-0 -z-10">

    <div class="absolute top-0 left-0 w-[600px] h-[600px]
        bg-cyan-500/20 blur-[150px] rounded-full">
    </div>

    <div class="absolute bottom-0 right-0 w-[600px] h-[600px]
        bg-fuchsia-500/20 blur-[150px] rounded-full">
    </div>

</div>
    <!-- Particles Background -->
    <div
    id="particles-js"
    class="fixed inset-0 pointer-events-none"
    style="z-index:1;">
    </div>
    <!-- Mouse Glow -->
    <div id="mouseGlow"
        class="fixed top-0 left-0 w-[500px] h-[500px]
        bg-gradient-to-r from-cyan-500/20 to-fuchsia-500/20
        rounded-full
        blur-[140px]
        pointer-events-none
        z-[2]
        transition-transform duration-200 ease-out">
    </div>
    <!-- Custom Cursor -->
<div id="cursor"
    class="fixed top-0 left-0
    w-6 h-6
    rounded-full
    border border-cyan-400
    pointer-events-none
    z-[999]
    -translate-x-1/2 -translate-y-1/2
    transition-transform duration-150">
</div>

<!-- Cursor Blur -->
<div id="cursorBlur"
    class="fixed top-0 left-0
    w-32 h-32
    rounded-full
    bg-cyan-400/20
    blur-3xl
    pointer-events-none
    z-[998]
    -translate-x-1/2 -translate-y-1/2">
</div>
    <!-- Background Glow -->
    <div class="absolute top-0 left-0 w-72 h-72 bg-cyan-500/20 blur-[120px] rounded-full"></div>
    <div class="absolute bottom-0 right-0 w-72 h-72 bg-fuchsia-500/20 blur-[120px] rounded-full"></div>

    <!-- Navbar -->
    <nav class="fixed top-5 left-1/2 -translate-x-1/2 z-50
        w-[90%] max-w-6xl
        bg-white/5
        backdrop-blur-xl
        border border-white/10
        rounded-2xl
        px-8 py-4
        shadow-[0_8px_32px_rgba(0,0,0,0.37)]">

        <div class="flex items-center justify-between">

            <!-- Logo -->
            <h1 class="text-2xl font-bold tracking-wide">
                Ozaan<span class="text-cyan-400">.</span>
            </h1>

            <!-- Menu -->
            <ul class="hidden md:flex items-center gap-8 text-sm text-gray-300">

                <li>
                    <a href="#home" class="hover:text-cyan-400 transition duration-300">
                        Home
                    </a>
                </li>

                <li>
                    <a href="#about" class="hover:text-cyan-400 transition duration-300">
                        About
                    </a>
                </li>

                <li>
                    <a href="#projects" class="hover:text-cyan-400 transition duration-300">
                        Projects
                    </a>
                </li>

                <li>
                    <a href="#skills" class="hover:text-cyan-400 transition duration-300">
                        Skills
                    </a>
                </li>

                <li>
                    <a href="#contact" class="hover:text-cyan-400 transition duration-300">
                        Contact
                    </a>
                </li>

            </ul>
            <!-- Mobile Button -->
            <button
                id="menuBtn"
                class="md:hidden text-white text-3xl">

                ☰

            </button>
            <!-- Theme Toggle -->
            <button
                id="themeToggle"
                class="w-12 h-12 rounded-2xl
                bg-white/5 border border-white/10
                flex items-center justify-center
                hover:bg-white/10
                transition duration-300">

                🌙

            </button>
            <!-- Button -->
            <a href="#"
                class="bg-cyan-400 text-black font-semibold px-5 py-2 rounded-xl hover:scale-105 transition duration-300 shadow-lg shadow-cyan-500/20">

                Hire Me
            </a>

        </div>

    </nav>
    <!-- Mobile Menu -->
<div
    id="mobileMenu"
    class="fixed top-24 left-1/2 -translate-x-1/2
    w-[90%]
    bg-[#111827]/90
    backdrop-blur-2xl
    border border-white/10
    rounded-3xl
    p-6
    hidden
    z-50
    transition-all duration-500">

    <ul class="flex flex-col gap-6 text-center text-lg">

        <li>
            <a href="#" class="hover:text-cyan-400 transition">
                Home
            </a>
        </li>

        <li>
            <a href="#" class="hover:text-cyan-400 transition">
                About
            </a>
        </li>

        <li>
            <a href="#" class="hover:text-cyan-400 transition">
                Projects
            </a>
        </li>

        <li>
            <a href="#" class="hover:text-cyan-400 transition">
                Skills
            </a>
        </li>

        <li>
            <a href="#" class="hover:text-cyan-400 transition">
                Contact
            </a>
        </li>

    </ul>

</div>
    <!-- Hero Section -->
<section
    id="home"
    data-aos="fade-up"
    class="relative z-[5] min-h-screen pt-32 flex items-center justify-center px-6">
    <div class="max-w-7xl w-full grid md:grid-cols-2 gap-16 items-center">

        <!-- Left Content -->
        <div>

            <!-- Small Badge -->
            <div class="inline-flex items-center gap-2
                bg-white/5 border border-white/10
                rounded-full px-4 py-2 mb-6
                backdrop-blur-xl">

                <div class="w-2 h-2 bg-cyan-400 rounded-full animate-pulse"></div>

                <p class="text-sm text-gray-300">
                    Available for Freelance
                </p>
            </div>

            <!-- Heading -->
            <h1 class="text-5xl md:text-7xl font-bold leading-tight mb-6">

                Hi, I'm

                <span class="text-cyan-400">
                    Ozaan
                </span>

                <br>

                <span id="typing" class="text-white"></span>
            </h1>

            <!-- Description -->
            <p class="text-gray-400 text-lg leading-relaxed max-w-xl mb-8">

                I build modern, responsive, and premium web experiences
                with clean design and smooth interactions.

            </p>

            <!-- Buttons -->
            <div class="flex flex-wrap items-center gap-4">

                <!-- Primary -->
                <a href="#"
                    class="bg-cyan-400 text-black
                    px-7 py-4 rounded-2xl
                    font-semibold
                    hover:scale-105
                    transition duration-300
                    shadow-lg shadow-cyan-500/30">

                    View Projects
                </a>

                <!-- Secondary -->
                <a href="#"
                    class="bg-white/5 border border-white/10
                    px-7 py-4 rounded-2xl
                    font-semibold
                    hover:bg-white/10
                    transition duration-300">

                    Download CV
                </a>

            </div>

        </div>

        <!-- Right Content -->
        <div class="relative flex justify-center">

            <!-- Glow -->
            <div class="absolute w-72 h-72 bg-cyan-500/20 blur-[120px] rounded-full"></div>

            <!-- Profile Card -->
            <div class="relative
                bg-white/5
                border border-white/10
                backdrop-blur-2xl
                rounded-[32px]
                p-8
                shadow-[0_20px_80px_rgba(0,0,0,0.45)]
                w-full max-w-md">

                <!-- Image -->
                <div class="relative mb-6">

                    <img
                        loading="lazy"
                        src="/images/profile.png"
                        alt="profile"
                        class="rounded-3xl w-full h-[350px] object-cover border border-white/10"
                    >

                </div>

                <!-- Card Content -->
                <div class="space-y-4">

                    <div class="flex items-center justify-between">

                        <div>
                            <h2 class="text-2xl font-bold">
                                Ozaan
                            </h2>

                            <p class="text-gray-400">
                                Frontend Developer
                            </p>
                        </div>

                        <div class="bg-cyan-400/20 text-cyan-400
                            px-4 py-2 rounded-xl text-sm">

                            Online
                        </div>

                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 gap-4 pt-4">

                        <div class="bg-white/5 rounded-2xl p-4 border border-white/10">

                            <h3 class="text-2xl font-bold text-cyan-400">
                                10+
                            </h3>

                            <p class="text-gray-400 text-sm">
                                Projects
                            </p>

                        </div>

                        <div class="bg-white/5 rounded-2xl p-4 border border-white/10">

                            <h3 class="text-2xl font-bold text-cyan-400">
                                2+
                            </h3>

                            <p class="text-gray-400 text-sm">
                                Years Learning
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
<!-- Bento Grid Section -->
<section
    id="about"
    data-aos="fade-up"
    class="relative z-[5] py-24 px-6">

    <div id="skills"
    class="max-w-7xl mx-auto">

        <!-- Heading -->
        <div class="mb-14">

            <p class="text-cyan-400 mb-3 font-medium">
                About Me
            </p>

            <h2 class="text-4xl md:text-5xl font-bold">
                My Digital Space
            </h2>

        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

            <!-- About -->
            <div class="md:col-span-2
                bg-white/5
                border border-white/10
                rounded-[32px]
                p-8
                backdrop-blur-2xl
                hover:-translate-y-2
                transition duration-500">

                <h3 class="text-2xl font-bold mb-4">
                    About Me
                </h3>

                <p class="text-gray-400 leading-relaxed">

                    I'm a passionate frontend developer who loves building
                    modern interfaces with smooth interactions and clean UI.
                    I enjoy creating digital experiences that feel premium
                    and professional.

                </p>

            </div>

            <!-- Skills -->
            <div 
                class="bg-white/5
                border border-white/10
                rounded-[32px]
                p-8
                backdrop-blur-2xl
                hover:-translate-y-2
                transition duration-500">

                <h3 class="text-2xl font-bold mb-6">
                    Skills
                </h3>

                <div class="flex flex-wrap gap-3">

                    <span class="bg-cyan-400/10 text-cyan-400 px-4 py-2 rounded-xl">
                        HTML
                    </span>

                    <span class="bg-cyan-400/10 text-cyan-400 px-4 py-2 rounded-xl">
                        CSS
                    </span>

                    <span class="bg-cyan-400/10 text-cyan-400 px-4 py-2 rounded-xl">
                        Laravel
                    </span>

                    <span class="bg-cyan-400/10 text-cyan-400 px-4 py-2 rounded-xl">
                        Tailwind
                    </span>

                    <span class="bg-cyan-400/10 text-cyan-400 px-4 py-2 rounded-xl">
                        JavaScript
                    </span>

                </div>

            </div>

            <!-- Quote -->
            <div class="bg-gradient-to-br
                from-cyan-500/20
                to-fuchsia-500/20
                border border-white/10
                rounded-[32px]
                p-8
                backdrop-blur-2xl
                hover:-translate-y-2
                transition duration-500
                flex flex-col justify-between">

                <div class="text-5xl mb-6">
                    ✦
                </div>

                <p class="text-xl leading-relaxed font-medium">

                    “Design is not just what it looks like and feels like.
                    Design is how it works.”

                </p>

            </div>

            <!-- Experience -->
            <div class="md:col-span-2
                bg-white/5
                border border-white/10
                rounded-[32px]
                p-8
                backdrop-blur-2xl
                hover:-translate-y-2
                transition duration-500">

                <div class="flex items-center justify-between mb-8">

                    <h3 class="text-2xl font-bold">
                        Experience
                    </h3>

                    <span class="text-cyan-400 text-sm">
                        2024 - Now
                    </span>

                </div>

                <div class="space-y-6">

                    <div class="border-l border-cyan-400 pl-4">

                        <h4 class="font-semibold text-lg">
                            Frontend Development
                        </h4>

                        <p class="text-gray-400 text-sm mt-1">
                            Building responsive and modern web interfaces.
                        </p>

                    </div>

                    <div class="border-l border-fuchsia-400 pl-4">

                        <h4 class="font-semibold text-lg">
                            UI/UX Exploration
                        </h4>

                        <p class="text-gray-400 text-sm mt-1">
                            Learning premium modern interface design.
                        </p>

                    </div>

                </div>

            </div>

            <!-- GitHub Card -->
            <div class="bg-white/5
                border border-white/10
                rounded-[32px]
                p-8
                backdrop-blur-2xl
                hover:-translate-y-2
                transition duration-500
                flex flex-col justify-between">

                <div>

                    <p class="text-gray-400 mb-2">
                        GitHub
                    </p>

                    <h3 class="text-5xl font-bold text-cyan-400">
                        20+
                    </h3>

                    <p class="text-gray-400 mt-2">
                        Repositories
                    </p>

                </div>

                <a href="#"
                    class="mt-8 inline-flex items-center gap-2 text-cyan-400">

                    Visit Profile →
                </a>

            </div>

            <!-- Tech Stack -->
            <div class="md:col-span-1
                bg-white/5
                border border-white/10
                rounded-[32px]
                p-8
                backdrop-blur-2xl
                hover:-translate-y-2
                transition duration-500">

                <h3 class="text-2xl font-bold mb-6">
                    Stack
                </h3>

                <div class="space-y-4">

                    <div class="flex items-center justify-between">
                        <span>Laravel</span>
                        <span class="text-cyan-400">95%</span>
                    </div>

                    <div class="w-full h-2 bg-white/10 rounded-full overflow-hidden">
                        <div class="w-[95%] h-full bg-cyan-400 rounded-full"></div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span>Tailwind</span>
                        <span class="text-cyan-400">90%</span>
                    </div>

                    <div class="w-full h-2 bg-white/10 rounded-full overflow-hidden">
                        <div class="w-[90%] h-full bg-fuchsia-400 rounded-full"></div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
<!-- Project Showcase -->
<section 
id="projects"
data-aos="zoom-in"
class="relative z-[5] py-24 px-6">


    <div class="max-w-7xl mx-auto">

        <!-- Heading -->
        <div class="mb-14 flex items-end justify-between flex-wrap gap-6">

            <div>

                <p class="text-cyan-400 mb-3 font-medium">
                    Featured Projects
                </p>

                <h2 class="text-4xl md:text-5xl font-bold">
                    Selected Works
                </h2>

            </div>

            <a href="#"
                class="text-gray-400 hover:text-cyan-400 transition">

                View All Projects →
            </a>

        </div>

        <!-- Project Grid -->
        <div class="grid md:grid-cols-2 gap-8">

            <!-- Project 1 -->
            <div class="group
                bg-white/5
                border border-white/10
                rounded-[32px]
                overflow-hidden
                backdrop-blur-2xl
                hover:-translate-y-3
                transition duration-500">

                <!-- Image -->
                <div class="relative overflow-hidden">

                    <img
                        loading="lazy"
                        src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=1200&auto=format&fit=crop"
                        alt="project"
                        class="w-full h-[280px] object-cover
                        group-hover:scale-110
                        transition duration-700"
                    >

                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>

                    <!-- Badge -->
                    <div class="absolute top-5 left-5
                        bg-cyan-400 text-black
                        px-4 py-2 rounded-xl text-sm font-semibold">

                        Featured
                    </div>

                </div>

                <!-- Content -->
                <div class="p-8">

                    <div class="flex items-center justify-between mb-4">

                        <h3 class="text-2xl font-bold">
                            Payroll App
                        </h3>

                        <span class="text-cyan-400 text-sm">
                            2026
                        </span>

                    </div>

                    <p class="text-gray-400 leading-relaxed mb-6">

                        A modern payroll management system built with
                        Laravel and Tailwind CSS featuring responsive UI
                        and dashboard analytics.

                    </p>

                    <!-- Tech -->
                    <div class="flex flex-wrap gap-3 mb-8">

                        <span class="bg-white/5 border border-white/10 px-4 py-2 rounded-xl text-sm">
                            Laravel
                        </span>

                        <span class="bg-white/5 border border-white/10 px-4 py-2 rounded-xl text-sm">
                            Tailwind
                        </span>

                        <span class="bg-white/5 border border-white/10 px-4 py-2 rounded-xl text-sm">
                            MySQL
                        </span>

                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-4">

                        <a href="#"
                            class="bg-cyan-400 text-black
                            px-5 py-3 rounded-xl font-semibold
                            hover:scale-105 transition">

                            Live Demo
                        </a>

                        <a href="#"
                            class="bg-white/5 border border-white/10
                            px-5 py-3 rounded-xl font-semibold
                            hover:bg-white/10 transition">

                            GitHub
                        </a>

                    </div>

                </div>

            </div>

            <!-- Project 2 -->
            <div class="group
                bg-white/5
                border border-white/10
                rounded-[32px]
                overflow-hidden
                backdrop-blur-2xl
                hover:-translate-y-3
                transition duration-500">

                <!-- Image -->
                <div class="relative overflow-hidden">

                    <img
                        loading="lazy"
                        src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?q=80&w=1200&auto=format&fit=crop"
                        alt="project"
                        class="w-full h-[280px] object-cover
                        group-hover:scale-110
                        transition duration-700"
                    >

                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>

                </div>

                <!-- Content -->
                <div class="p-8">

                    <div class="flex items-center justify-between mb-4">

                        <h3 class="text-2xl font-bold">
                            Portfolio Website
                        </h3>

                        <span class="text-fuchsia-400 text-sm">
                            Personal
                        </span>

                    </div>

                    <p class="text-gray-400 leading-relaxed mb-6">

                        A futuristic personal portfolio website with
                        glassmorphism UI, smooth animation, and modern
                        responsive layouts.

                    </p>

                    <!-- Tech -->
                    <div class="flex flex-wrap gap-3 mb-8">

                        <span class="bg-white/5 border border-white/10 px-4 py-2 rounded-xl text-sm">
                            HTML
                        </span>

                        <span class="bg-white/5 border border-white/10 px-4 py-2 rounded-xl text-sm">
                            Tailwind
                        </span>

                        <span class="bg-white/5 border border-white/10 px-4 py-2 rounded-xl text-sm">
                            JavaScript
                        </span>

                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-4">

                        <a href="#"
                            class="bg-fuchsia-400 text-black
                            px-5 py-3 rounded-xl font-semibold
                            hover:scale-105 transition">

                            Preview
                        </a>

                        <a href="#"
                            class="bg-white/5 border border-white/10
                            px-5 py-3 rounded-xl font-semibold
                            hover:bg-white/10 transition">

                            Source Code
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
<!-- GitHub Stats -->
<section
    id="github"
    data-aos="fade-up"
    class="relative z-10 py-24 px-6">

    <div class="max-w-7xl mx-auto">

        <!-- Heading -->
        <div class="mb-14 text-center">

            <p class="text-cyan-400 mb-3 font-medium">
                GitHub Activity
            </p>

            <h2 class="text-4xl md:text-5xl font-bold">
                Coding Statistics
            </h2>

        </div>

        <!-- Stats Grid -->
        <div class="grid md:grid-cols-2 gap-8">

            <!-- GitHub Stats -->
            <div class="bg-white/5
                border border-white/10
                rounded-[32px]
                p-6
                backdrop-blur-2xl
                hover:-translate-y-2
                transition duration-500">

                <img
                    loading="lazy"
                    class="w-full rounded-2xl"
                    src="https://github-readme-stats.vercel.app/api?username=Ozaan-glitch&show_icons=true&theme=tokyonight&hide_border=true&bg_color=00000000"
                    alt="GitHub Stats"
                >

            </div>

            <!-- Top Languages -->
            <div class="bg-white/5
                border border-white/10
                rounded-[32px]
                p-6
                backdrop-blur-2xl
                hover:-translate-y-2
                transition duration-500">

                <img
                    loading="lazy"
                    class="w-full rounded-2xl"
                    src="https://github-readme-stats.vercel.app/api/top-langs/?username=Ozaan-glitch&layout=compact&theme=tokyonight&hide_border=true&bg_color=00000000"
                    alt="Top Languages"
                >

            </div>

        </div>

        <div class="mt-8
    bg-white/5
    border border-white/10
    rounded-[32px]
    p-6
    backdrop-blur-2xl">

    <img
        loading="lazy"
        class="w-full rounded-2xl"
        src="https://streak-stats.demolab.com?user=YOUR_USERNAME&theme=tokyonight&hide_border=true&background=00000000"
        alt="GitHub Streak"
    >

</div>

    </div>

</section>
<!-- Contact Section -->
<section
    id="contact"
    data-aos="fade-up"
    class="relative z-[5] py-24 px-6">

    <div class="max-w-7xl mx-auto">

        <!-- Heading -->
        <div class="text-center mb-16">

            <p class="text-cyan-400 font-medium mb-4">
                Contact
            </p>

            <h2 class="text-4xl md:text-6xl font-bold mb-6">
                Let’s Work Together
            </h2>

            <p class="text-gray-400 max-w-2xl mx-auto text-lg leading-relaxed">

                Have a project idea or just want to say hello?
                Feel free to reach out and let’s create something amazing.

            </p>

        </div>

        <!-- Contact Box -->
        <div class="grid md:grid-cols-2 gap-8">

            <!-- Left -->
            <div class="bg-white/5
                border border-white/10
                rounded-[32px]
                p-10
                backdrop-blur-2xl">

                <h3 class="text-3xl font-bold mb-8">
                    Contact Info
                </h3>

                <div class="space-y-6">

                    <!-- Email -->
                    <div class="flex items-center gap-4">

                        <div class="w-14 h-14 rounded-2xl
                            bg-cyan-400/10
                            flex items-center justify-center
                            text-cyan-400 text-2xl">

                            ✉
                        </div>

                        <div>

                            <p class="text-gray-400 text-sm">
                                Email
                            </p>

                            <h4 class="font-semibold text-lg">
                                ozaan@example.com
                            </h4>

                        </div>

                    </div>

                    <!-- Github -->
                    <div class="flex items-center gap-4">

                        <div class="w-14 h-14 rounded-2xl
                            bg-fuchsia-400/10
                            flex items-center justify-center
                            text-fuchsia-400 text-2xl">

                            ⌘
                        </div>

                        <div>

                            <p class="text-gray-400 text-sm">
                                GitHub
                            </p>

                            <h4 class="font-semibold text-lg">
                                github.com/ozaan
                            </h4>

                        </div>

                    </div>

                    <!-- Instagram -->
                    <div class="flex items-center gap-4">

                        <div class="w-14 h-14 rounded-2xl
                            bg-pink-400/10
                            flex items-center justify-center
                            text-pink-400 text-2xl">

                            ◎
                        </div>

                        <div>

                            <p class="text-gray-400 text-sm">
                                Instagram
                            </p>

                            <h4 class="font-semibold text-lg">
                                @ozaan.dev
                            </h4>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Right -->
            <div class="bg-white/5
                border border-white/10
                rounded-[32px]
                p-10
                backdrop-blur-2xl">

                <form class="space-y-6">

                    <!-- Name -->
                    <div>

                        <label class="text-sm text-gray-400 mb-2 block">
                            Your Name
                        </label>

                        <input
                            type="text"
                            placeholder="Enter your name"
                            class="w-full bg-white/5 border border-white/10
                            rounded-2xl px-5 py-4
                            focus:outline-none focus:border-cyan-400
                            transition duration-300"
                        >

                    </div>

                    <!-- Email -->
                    <div>

                        <label class="text-sm text-gray-400 mb-2 block">
                            Email Address
                        </label>

                        <input
                            type="email"
                            placeholder="Enter your email"
                            class="w-full bg-white/5 border border-white/10
                            rounded-2xl px-5 py-4
                            focus:outline-none focus:border-cyan-400
                            transition duration-300"
                        >

                    </div>

                    <!-- Message -->
                    <div>

                        <label class="text-sm text-gray-400 mb-2 block">
                            Message
                        </label>

                        <textarea
                            rows="5"
                            placeholder="Write your message..."
                            class="w-full bg-white/5 border border-white/10
                            rounded-2xl px-5 py-4
                            focus:outline-none focus:border-cyan-400
                            transition duration-300 resize-none"></textarea>

                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="w-full bg-cyan-400 text-black
                        py-4 rounded-2xl font-semibold
                        hover:scale-[1.02]
                        transition duration-300
                        shadow-lg shadow-cyan-500/20">

                        Send Message
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>
<!-- Footer -->
<footer
    data-aos="fade-up"
    class="relative z-[5] px-6 pb-10 pt-24">

    <div class="max-w-7xl mx-auto">

        <!-- Top Line -->
        <div class="w-full h-px bg-gradient-to-r
            from-transparent
            via-white/20
            to-transparent
            mb-10">
        </div>

        <!-- Footer Content -->
        <div class="flex flex-col md:flex-row
            items-center justify-between gap-8">

            <!-- Logo -->
            <div>

                <h2 class="text-3xl font-bold">
                    Ozaan<span class="text-cyan-400">.</span>
                </h2>

                <p class="text-gray-400 mt-2">
                    Building modern digital experiences.
                </p>

            </div>

            <!-- Social -->
            <div class="flex items-center gap-4">

                <a href="#"
                    class="w-12 h-12 rounded-2xl
                    bg-white/5 border border-white/10
                    flex items-center justify-center
                    hover:bg-cyan-400 hover:text-black
                    transition duration-300">

                    ⌘
                </a>

                <a href="#"
                    class="w-12 h-12 rounded-2xl
                    bg-white/5 border border-white/10
                    flex items-center justify-center
                    hover:bg-pink-400 hover:text-black
                    transition duration-300">

                    ◎
                </a>

                <a href="#"
                    class="w-12 h-12 rounded-2xl
                    bg-white/5 border border-white/10
                    flex items-center justify-center
                    hover:bg-fuchsia-400 hover:text-black
                    transition duration-300">

                    ✦
                </a>

            </div>

        </div>

        <!-- Bottom -->
        <div class="mt-12 flex flex-col md:flex-row
            items-center justify-between gap-4">

            <p class="text-gray-500 text-sm">
                © 2026 Ozaan. All rights reserved.
            </p>

            <!-- Back To Top -->
            <a href="#"
                class="bg-white/5 border border-white/10
                px-5 py-3 rounded-2xl
                hover:bg-white/10
                transition duration-300">

                Back to Top ↑
            </a>

        </div>

    </div>

</footer>
<script>
    // Loading Screen
window.addEventListener('load', () => {

    const loader = document.getElementById('loader')
    const loadingBar = document.getElementById('loadingBar')

    let progress = 0

    const interval = setInterval(() => {

        progress += 10

        loadingBar.style.width = progress + '%'

        if (progress >= 100) {

            clearInterval(interval)

            setTimeout(() => {

                loader.classList.add(
                    'opacity-0',
                    'pointer-events-none'
                )

            }, 300)

        }

    }, 100)

})

    // Mouse Glow
    const glow = document.getElementById('mouseGlow')

    document.addEventListener('mousemove', (e) => {

        const x = e.clientX - 250
        const y = e.clientY - 250

        glow.style.transform = `translate(${x}px, ${y}px)`

    })

    // Mobile Menu
    const menuBtn = document.getElementById('menuBtn')
    const mobileMenu = document.getElementById('mobileMenu')

    menuBtn.addEventListener('click', () => {

        mobileMenu.classList.toggle('hidden')

    })

    // Custom Cursor
    const cursor = document.getElementById('cursor')
    const cursorBlur = document.getElementById('cursorBlur')

    document.addEventListener('mousemove', (e) => {

    cursor.style.left = e.clientX + 'px'
    cursor.style.top = e.clientY + 'px'

    cursorBlur.style.left = e.clientX + 'px'
    cursorBlur.style.top = e.clientY + 'px'

    })

    // Hover Effect
    const links = document.querySelectorAll('a, button')

    links.forEach(link => {

    link.addEventListener('mouseenter', () => {

        cursor.classList.add('scale-150', 'bg-cyan-400/20')

    })

    link.addEventListener('mouseleave', () => {

        cursor.classList.remove('scale-150', 'bg-cyan-400/20')

    })

    })

    // Theme Toggle
const themeToggle = document.getElementById('themeToggle')

let darkMode = true

themeToggle.addEventListener('click', () => {

    darkMode = !darkMode

    if (darkMode) {

        document.body.classList.remove(
            'bg-white',
            'text-black'
        )

        document.body.classList.add(
            'bg-[#0B0F19]',
            'text-white'
        )

        themeToggle.innerHTML = '🌙'

    } else {

        document.body.classList.remove(
            'bg-[#0B0F19]',
            'text-white'
        )

        document.body.classList.add(
            'bg-white',
            'text-black'
        )

        themeToggle.innerHTML = '☀️'

    }

})
</script>
</body>
</html>