<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saurabh Pandey | Full Stack Developer & Digital Marketer in Delhi</title>
    <meta name="description" content="Saurabh Pandey is an elite Full-Stack Developer specializing in PHP, MySQL, and Digital Marketing. Building robust web solutions and creative content in Delhi.">
    <meta name="keywords" content="Saurabh Pandey, Full Stack Developer Delhi, PHP Developer, Digital Marketer Delhi, Web Designer, Digital Marketing Expert">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Saurabh Pandey | Elite Full-Stack Developer">
    <meta property="og:description" content="Innovative web solutions and digital marketing strategies by Saurabh Pandey.">
    <meta property="og:image" content="images/01.jpg">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Syncopate:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        :root { --bg: #ffffff; --text: #0a0a0a; --accent: #3b82f6; }
        .dark { --bg: #0a0a0a; --text: #f5f5f5; }
        body { 
            background-color: var(--bg); 
            color: var(--text); 
            font-family: 'Outfit', sans-serif;
            transition: background-color 0.5s ease;
            overflow-x: hidden;
        }
        .syncopate { font-family: 'Syncopate', sans-serif; }
        .glass-text {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @keyframes text-shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }

        @keyframes letter-spread {
            0% { letter-spacing: -0.1em; opacity: 0; }
            100% { letter-spacing: normal; opacity: 1; }
        }

        .animate-pande {
            background: linear-gradient(120deg, #3b82f6 20%, #8b5cf6 40%, #ffffff 50%, #8b5cf6 60%, #3b82f6 80%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: text-shimmer 3s linear infinite, letter-spread 1.5s ease-out forwards;
            display: inline-block;
        }

        .btn-magnetic { transition: transform 0.2s cubic-bezier(0.23, 1, 0.32, 1); }

        #cursor {
            width: 20px; height: 20px;
            background: #3b82f6;
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            mix-blend-mode: difference;
            transition: transform 0.1s;
        }

        .pro-card {
            background: rgba(150, 150, 150, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(150, 150, 150, 0.1);
            transition: all 0.4s ease;
        }
        .pro-card:hover { border-color: #3b82f6; transform: translateY(-10px); }

        .noise {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: url('https://grainy-gradients.vercel.app/noise.svg');
            opacity: 0.05; pointer-events: none; z-index: 50;
        }

        @keyframes bright-glow {
          0%, 100% { filter: brightness(100%); transform: scale(1); }
          50% { filter: brightness(1.5); transform: scale(1.02); }
        }

        .animate-bright-glow { display: inline-block; animation: bright-glow 2s infinite ease-in-out; }

        @media (max-width: 768px) {
            .syncopate { font-size: 1.1rem !important; }
            h1.syncopate { font-size: 3rem !important; line-height: 1.1 !important; }
            #cursor { display: none; }
        }

        #mobile-menu {
            clip-path: circle(0% at 90% 5%);
            transition: all 0.6s cubic-bezier(0.77, 0, 0.175, 1);
            visibility: hidden;
        }
        #mobile-menu.active { clip-path: circle(150% at 90% 5%); visibility: visible; }
    </style>
</head>
<body class="selection:bg-blue-500 selection:text-white">
    <div id="cursor" class="hidden md:block"></div>
    <div class="noise"></div>
    
    <nav class="fixed top-0 w-full z-[100] px-4 md:px-6 py-6">
        <div class="container mx-auto flex justify-between items-center bg-white/10 dark:bg-black/10 backdrop-blur-xl rounded-2xl px-6 py-4 border border-white/10 shadow-2xl">
            <a href="#" class="text-xl font-extrabold tracking-tighter syncopate uppercase">SAURABH PANDEY<span class="text-blue-600">.</span></a>
            
            <div class="hidden md:flex space-x-10 text-xs font-bold uppercase tracking-widest">
                <a href="#about" class="hover:text-blue-500 transition">About</a>
                <a href="#work" class="hover:text-blue-500 transition">Work</a>
                <a href="#contact" class="hover:text-blue-500 transition">Contact</a>
            </div>

            <div class="flex items-center gap-3">
                <button onclick="toggleDarkMode()" class="p-2 rounded-full border border-gray-200 dark:border-gray-800 transition">
                    <svg id="sun" class="w-5 h-5 hidden dark:block text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"></path></svg>
                    <svg id="moon" class="w-5 h-5 block dark:hidden text-gray-700" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                </button>
                <button onclick="toggleMenu()" class="md:hidden p-2 text-blue-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path></svg>
                </button>
            </div>
        </div>
    </nav>

    <div id="mobile-menu" class="fixed inset-0 bg-white dark:bg-black z-[150] md:hidden flex flex-col items-center justify-center space-y-8 text-2xl font-bold syncopate">
        <button onclick="toggleMenu()" class="absolute top-10 right-10 text-blue-600 font-extrabold text-3xl">&times;</button>
        <a href="#about" onclick="toggleMenu()" class="hover:text-blue-500 transition">ABOUT</a>
        <a href="#work" onclick="toggleMenu()" class="hover:text-blue-500 transition">WORK</a>
        <a href="#contact" onclick="toggleMenu()" class="hover:text-blue-500 transition">CONTACT</a>
    </div>

   <section id="about" class="min-h-screen flex items-center px-6 pt-40 md:pt-56 mb-20 md:mb-0">
    <div class="container mx-auto flex flex-col md:flex-row items-center justify-between gap-12">
        <div class="md:w-3/5 text-center md:text-left" data-aos="fade-right">
            <h2 class="text-blue-600 font-bold tracking-[0.4em] uppercase text-xs mb-4">Full Stack Website Designer</h2>
            <h1 class="text-5xl md:text-8xl font-extrabold syncopate leading-[0.9] tracking-tighter mb-8">
                SAURABH <br/> <span class="animate-pande">PANDEY.</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-500 max-w-xl font-light leading-relaxed mb-10">
                Based in Delhi. Building robust backends and pixel-perfect frontends. I turn complex problems into 
                <span class="relative group cursor-pointer inline-block">
                    <span class="animate-bright-glow text-blue-600 dark:text-blue-400 font-black underline decoration-blue-600 dark:decoration-blue-400 decoration-2 underline-offset-4">
                        elegant solutions.
                    </span>
                </span>
            </p>
            <div class="flex flex-col md:flex-row items-center gap-8">
                <a href="#contact" class="btn-magnetic bg-black dark:bg-white text-white dark:text-black px-12 py-5 rounded-full font-bold hover:shadow-[0_20px_50px_rgba(59,130,246,0.4)] transition-all">Start a project</a>
                <a href="#work" class="group flex items-center gap-2 text-xs font-black uppercase tracking-widest">View Work <span class="group-hover:translate-x-2 transition-transform">&rarr;</span></a>
            </div>
        </div>

        <div class="md:w-2/5 relative" data-aos="fade-left">
            <div class="absolute -top-10 -right-10 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="relative z-10 w-72 h-72 md:w-96 md:h-96 mx-auto group">
                <div class="absolute inset-0 border-2 border-dashed border-blue-500/30 rounded-[3rem] rotate-6 group-hover:rotate-12 transition-transform duration-700"></div>
                <div class="absolute inset-0 overflow-hidden rounded-[3rem] border-8 border-white dark:border-zinc-900 shadow-2xl transition-transform duration-500 group-hover:-rotate-3 group-hover:scale-105">
                    <img src="01.jpg" alt="Saurabh Pandey" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700">
                </div>
                <div class="absolute -bottom-4 -right-4 bg-white dark:bg-zinc-900 p-4 rounded-2xl shadow-2xl z-20 border border-gray-100 dark:border-zinc-800">
                    <div class="flex items-center gap-3">
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                        </span>
                        <span class="text-[10px] font-black uppercase tracking-tighter text-zinc-800 dark:text-zinc-100">Available for Hire</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="stats" class="py-20 md:py-32 mt-24 md:mt-0 bg-zinc-50 dark:bg-zinc-950 border-y border-gray-100 dark:border-zinc-900">
    <div class="container mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-x-10 gap-y-20 md:gap-y-10 text-center">
        <div data-aos="fade-up" class="group">
            <h3 class="text-5xl md:text-6xl font-extrabold mb-2 bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent group-hover:scale-110 transition-transform duration-300">
                <span class="counter" data-target="3">0</span>+
            </h3>
            <p class="text-gray-500 text-[10px] md:text-sm uppercase tracking-[0.2em] font-bold dark:text-zinc-400">Years Experience</p>
        </div>
        <div data-aos="fade-up" data-aos-delay="100" class="group">
            <h3 class="text-5xl md:text-6xl font-extrabold mb-2 bg-gradient-to-r from-purple-600 to-pink-500 bg-clip-text text-transparent group-hover:scale-110 transition-transform duration-300">
                <span class="counter" data-target="15">0</span>+
            </h3>
            <p class="text-gray-500 text-[10px] md:text-sm uppercase tracking-[0.2em] font-bold dark:text-zinc-400">Successful Projects</p>
        </div>
        <div data-aos="fade-up" data-aos-delay="200" class="group">
            <h3 class="text-5xl md:text-6xl font-extrabold mb-2 bg-gradient-to-r from-orange-500 to-yellow-400 bg-clip-text text-transparent group-hover:scale-110 transition-transform duration-300">
                <span class="counter" data-target="100">0</span>%
            </h3>
            <p class="text-gray-500 text-[10px] md:text-sm uppercase tracking-[0.2em] font-bold dark:text-zinc-400">Client Satisfaction</p>
        </div>
        <div data-aos="fade-up" data-aos-delay="300" class="group">
            <h3 class="text-5xl md:text-6xl font-extrabold mb-2 bg-gradient-to-r from-emerald-500 to-teal-400 bg-clip-text text-transparent group-hover:scale-110 transition-transform duration-300">
                24/7
            </h3>
            <p class="text-gray-500 text-[10px] md:text-sm uppercase tracking-[0.2em] font-bold dark:text-zinc-400">System Support</p>
        </div>
    </div>
</section>

    <section id="work" class="py-32 px-6">
        <div class="container mx-auto">
            <h2 class="text-xs font-black tracking-[0.5em] uppercase text-blue-600 mb-12 text-center md:text-left">What I Do</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="pro-card p-10 rounded-[2.5rem]" data-aos="fade-up">
                    <div class="w-14 h-14 bg-blue-500/10 flex items-center justify-center rounded-2xl mb-8">
                        <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Backend Mastery</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Scaling applications with PHP, Laravel, and optimized MySQL databases.</p>
                </div>
                <div class="pro-card p-10 rounded-[2.5rem]" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 bg-purple-500/10 flex items-center justify-center rounded-2xl mb-8">
                        <svg class="w-7 h-7 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Frontend Art</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Immersive HTML, JS, PHP, Bootstrap and Tailwind CSS design.</p>
                </div>
                <div class="pro-card p-10 rounded-[2.5rem]" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 bg-orange-500/10 flex items-center justify-center rounded-2xl mb-8">
                        <svg class="w-7 h-7 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Graphic Designer</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Adobe Creative Suite and CorelDraw expert for professional efficiency.</p>
                </div>
                <div class="pro-card p-10 rounded-[2.5rem]" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-14 h-14 bg-cyan-500/10 flex items-center justify-center rounded-2xl mb-8">
                        <svg class="w-7 h-7 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Digital Marketing</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Google Ads and YouTube SEO expert for growth and lead generation.</p>
                </div>
            </div> 
        </div>
    </section>

    <div class="max-w-4xl mx-auto my-12 p-6 md:p-10 bg-white dark:bg-zinc-900 rounded-[2rem] border border-gray-100 dark:border-zinc-800 shadow-xl overflow-hidden" data-aos="zoom-in">
      <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 pb-6 border-b border-gray-100 dark:border-zinc-800 gap-6">
        <div class="w-full">
          <span class="text-blue-600 dark:text-blue-400 font-bold tracking-[0.2em] uppercase text-[10px] mb-2 block text-center md:text-left">My Creations</span>
          <h3 class="text-3xl md:text-4xl font-black text-black dark:text-white tracking-tighter mb-2 text-center md:text-left">
            Dynamic Quiz <span class="bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent">System.</span>
          </h3>
          <div class="flex items-center justify-center md:justify-start gap-2">
            <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
            <p class="text-zinc-500 dark:text-zinc-400 font-semibold tracking-wide uppercase text-[10px] md:text-[11px]">
              Full-Stack PHP (OOP) • MySQL • PHPMailer • JS (AJAX)
            </p>
          </div>
        </div>
        <div class="w-full md:w-auto flex justify-center">
            <a href="http://quizsystem.xo.je/?i=1" target="_blank" class="w-full md:w-auto px-7 py-3 bg-zinc-950 dark:bg-white text-white dark:text-black rounded-full font-bold text-sm hover:scale-105 active:scale-95 transition-all flex items-center justify-center gap-2.5 shadow-lg">
                <span>Live Demo</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="opacity-80">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                    <polyline points="15 3 21 3 21 9"></polyline>
                    <line x1="10" y1="14" x2="21" y2="3"></line>
                </svg>
            </a>
        </div>
      </div>

      <p class="text-gray-700 dark:text-gray-300 leading-relaxed mb-10 text-center md:text-left text-[1rem] md:text-[1.15rem]">
        Architected and developed a comprehensive assessment engine. I focused on building a scalable backend with secure data handling and real-time feedback loops. 
        <span class="text-black dark:text-white font-black underline decoration-blue-600 decoration-2 underline-offset-4">elegant solutions.</span>
      </p>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
        <div class="p-6 bg-zinc-50/50 dark:bg-zinc-800/40 rounded-xl border border-gray-100 dark:border-zinc-800 hover:bg-white dark:hover:bg-zinc-800/60 transition-all">
          <div class="flex items-center gap-3.5 mb-3">
            <span class="text-2xl">🎓</span>
            <h4 class="font-bold text-black dark:text-white text-lg">Automated Scoring</h4>
          </div>
          <p class="text-sm text-gray-600 dark:text-gray-400">Developed a sophisticated PHP & MySQL backend validation engine.</p>
        </div>
        <div class="p-6 bg-zinc-50/50 dark:bg-zinc-800/40 rounded-xl border border-gray-100 dark:border-zinc-800 hover:bg-white dark:hover:bg-zinc-800/60 transition-all">
          <div class="flex items-center gap-3.5 mb-3">
            <span class="text-2xl">📩</span>
            <h4 class="font-bold text-black dark:text-white text-lg">PDF Certification</h4>
          </div>
          <p class="text-sm text-gray-600 dark:text-gray-400">Secure automated workflow using PHPMailer for dynamic certificates.</p>
        </div>
        <div class="p-6 bg-zinc-50/50 dark:bg-zinc-800/40 rounded-xl border border-gray-100 dark:border-zinc-800 hover:bg-white dark:hover:bg-zinc-800/60 transition-all">
          <div class="flex items-center gap-3.5 mb-3">
            <span class="text-2xl">📊</span>
            <h4 class="font-bold text-black dark:text-white text-lg">Dynamic Leaderboard</h4>
          </div>
          <p class="text-sm text-gray-600 dark:text-gray-400">Optimized MySQL database for real-time rank calculation.</p>
        </div>
        <div class="p-6 bg-zinc-50/50 dark:bg-zinc-800/40 rounded-xl border border-gray-100 dark:border-zinc-800 hover:bg-white dark:hover:bg-zinc-800/60 transition-all">
          <div class="flex items-center gap-3.5 mb-3">
            <span class="text-2xl">🛠️</span>
            <h4 class="font-bold text-black dark:text-white text-lg">Robust Admin Suite</h4>
          </div>
          <p class="text-sm text-gray-600 dark:text-gray-400">Custom dashboard to manage users, categories, and bulk imports.</p>
        </div>
      </div>
    </div>

    <section id="contact" class="py-32 px-6 bg-black text-white rounded-[3rem] mx-4 mb-4">
        <div class="container mx-auto max-w-6xl flex flex-col md:flex-row gap-20">
            <div class="md:w-1/2" data-aos="fade-right">
                <h2 class="text-6xl font-extrabold mb-8 syncopate leading-tight">LET'S <br/> COLLAB.</h2>
                <p class="text-gray-400 text-xl mb-12">I’m available for freelance work and full-time opportunities.</p>
                <div class="space-y-6">
                    <div>
                        <p class="text-xs font-black uppercase text-blue-500 mb-2">Location</p>
                        <p class="text-xl">Delhi, India</p>
                    </div>
                    <div>
                        <p class="text-xs font-black uppercase text-blue-500 mb-2">Email</p>
                        <p class="text-xl text-wrap break-all">digitalmarketinginfosys@gmail.com</p>
                    </div>
                </div>
            </div>

            <div class="md:w-1/2" data-aos="fade-left">
                <form id="portfolioForm" class="space-y-10">
                    <input type="text" name="name" placeholder="Full Name" required class="w-full bg-transparent border-b border-zinc-800 py-4 outline-none focus:border-blue-500 transition-colors text-xl">
                    <input type="tel" name="phone" placeholder="Phone Number" required class="w-full bg-transparent border-b border-zinc-800 py-4 outline-none focus:border-blue-500 transition-colors text-xl">
                    <input type="email" name="email" placeholder="Email Address" required class="w-full bg-transparent border-b border-zinc-800 py-4 outline-none focus:border-blue-500 transition-colors text-xl">
                    <textarea name="message" placeholder="Project Description" rows="3" required class="w-full bg-transparent border-b border-zinc-800 py-4 outline-none focus:border-blue-500 transition-colors text-xl"></textarea>
                    <button type="submit" id="submitBtn" class="w-full bg-white text-black py-6 rounded-2xl font-black text-lg hover:bg-blue-500 hover:text-white transition-all transform active:scale-95">
                        Send Message &rarr;
                    </button>
                    <div id="status" class="text-center font-bold"></div>
                </form>
            </div>
        </div>
    </section>

    <footer class="py-12 text-center">
        <p class="text-[10px] font-black tracking-[1em] text-gray-400 uppercase opacity-50">&copy; 2026 Saurabh Pandey | Stated Simply.</p>
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        // --- UPDATED LIVE COUNTER LOGIC ---
        const counters = document.querySelectorAll('.counter');
        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = +counter.getAttribute('data-target');
                    let count = 0;
                    const speed = target / 50; 

                    const update = () => {
                        if (count < target) {
                            count += speed;
                            counter.innerText = Math.ceil(count);
                            setTimeout(update, 20);
                        } else {
                            counter.innerText = target;
                        }
                    };
                    update();
                    observer.unobserve(counter);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(c => counterObserver.observe(c));

        function toggleMenu() { document.getElementById('mobile-menu').classList.toggle('active'); }
        function toggleDarkMode() { document.documentElement.classList.toggle('dark'); }

        const cursor = document.getElementById('cursor');
        document.addEventListener('mousemove', e => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
        });

        const magBtns = document.querySelectorAll('.btn-magnetic');
        magBtns.forEach(btn => {
            btn.addEventListener('mousemove', (e) => {
                const rect = btn.getBoundingClientRect();
                btn.style.transform = `translate(${(e.clientX - rect.left - rect.width / 2) * 0.3}px, ${(e.clientY - rect.top - rect.height / 2) * 0.3}px)`;
            });
            btn.addEventListener('mouseleave', () => btn.style.transform = `translate(0,0)`);
        });

        const form = document.getElementById('portfolioForm');
        if(form) {
            form.onsubmit = async (e) => {
                e.preventDefault();
                const btn = document.getElementById('submitBtn');
                const status = document.getElementById('status');
                btn.innerHTML = "SENDING...";
                btn.disabled = true;
                const formData = new FormData(form);
                try {
                    const response = await fetch('submit.php', { method: 'POST', body: formData });
                    const result = await response.text();
                    if (result.trim() === "SUCCESS") {
                        status.innerHTML = "✓ MESSAGE RECEIVED!";
                        status.className = "mt-6 text-blue-500 uppercase text-xs tracking-widest";
                        btn.innerHTML = "MESSAGE SENT!";
                        form.reset(); 
                    } else {
                        status.innerHTML = "X ERROR OCCURRED";
                        status.className = "mt-6 text-red-500 uppercase text-xs tracking-widest";
                        btn.disabled = false;
                        btn.innerHTML = "TRY AGAIN";
                    }
                } catch (error) {
                    status.innerHTML = "X CONNECTION ERROR";
                }
            };
        }
    </script>
</body>
</html>