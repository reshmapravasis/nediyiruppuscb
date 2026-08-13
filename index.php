<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nediyiruppu SCB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="tailwind-config.js"></script>
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
</head>

<body class="bg-gray-50 font-sans text-gray-900">

    <div id="header-placeholder"></div>

    <main>
        <section class="relative h-[500px] overflow-hidden">
            <div id="slider" class="relative h-full w-full">
                <div class="slide absolute inset-0 transition-opacity duration-1000 opacity-100">
                    <img src="images/banner1.png" class="w-full h-full object-cover">
                    <div
                        class="absolute inset-0 bg-white/20 flex items-center justify-start text-left text-blue-900 px-10 md:px-20">
                        <div class="drop-shadow-[0_2px_10px_rgba(255,255,255,0.8)] max-w-3xl">
                            <!-- <h1 class="text-white text-3xl md:text-5xl font-bold mb-4">Empowering the Community</h1>
                            <p class="text-white text-lg opacity-90 font-medium">Providing trusted financial services since
                                1965.</p> -->
                        </div>
                    </div>
                </div>
                <div class="slide absolute inset-0 transition-opacity duration-1000 opacity-0">
                    <img src="images/banner2.png" class="w-full h-full object-cover">
                    <div
                        class="absolute inset-0 bg-white/20 flex items-center justify-start text-left text-blue-900 px-10 md:px-20">
                        <div class="drop-shadow-[0_2px_10px_rgba(255,255,255,0.8)] max-w-3xl">
                            <!-- <h1 class="text-4xl md:text-6xl font-extrabold mb-4">Secure Gold Loans</h1>
                            <p class="text-lg opacity-90 font-medium">Get instant cash with the lowest interest
                                rates.</p> -->
                        </div>
                    </div>
                </div>
                <div class="slide absolute inset-0 transition-opacity duration-1000 opacity-0">
                    <img src="images/banner3.jpg" class="w-full h-full object-cover">
                    <div
                        class="absolute inset-0 bg-white/20 flex items-center justify-start text-left text-blue-900 px-10 md:px-20">
                        <div class="drop-shadow-[0_2px_10px_rgba(255,255,255,0.8)] max-w-3xl">
                            <!-- <h1 class="text-4xl md:text-6xl font-extrabold mb-4">Modern Savings</h1>
                            <p class="text-lg opacity-90 font-medium">Grow your wealth with our Fixed & Recurring
                                Deposits.</p> -->
                        </div>
                    </div>
                </div>
                <div class="slide absolute inset-0 transition-opacity duration-1000 opacity-0">
                    <img src="images/banner4.jpg" class="w-full h-full object-cover">
                    <div
                        class="absolute inset-0 bg-white/20 flex items-center justify-start text-left text-blue-900 px-10 md:px-20">
                        <div class="drop-shadow-[0_2px_10px_rgba(255,255,255,0.8)] max-w-3xl">
                            <!-- <h1 class="text-4xl md:text-6xl font-extrabold mb-4">Agricultural Support</h1>
                            <p class="text-lg opacity-90 font-medium">Empowering local farmers with specialized
                                loan products.</p> -->
                        </div>
                    </div>
                </div>
                <div class="slide absolute inset-0 transition-opacity duration-1000 opacity-0">
                    <img src="images/banner5.jpg" class="w-full h-full object-cover">
                    <div
                        class="absolute inset-0 bg-white/20 flex items-center justify-start text-left text-blue-900 px-10 md:px-20">
                        <div class="drop-shadow-[0_2px_10px_rgba(255,255,255,0.8)] max-w-3xl">
                            <!-- <h1 class="text-4xl md:text-6xl font-extrabold mb-4">Digital Banking</h1>
                            <p class="text-lg opacity-90 font-medium">Experience seamless banking with our portal
                                login.</p> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="bg-yellow-50 border-y border-yellow-200 flex items-center">
            <div class="bg-[#0d4d6e] text-white px-4 py-4 text-xs font-bold rounded-r-lg z-10 shrink-0 whitespace-nowrap">LATEST NEWS</div>
            <marquee id="news-marquee" class="text-blue-900 font-medium text-sm ml-2" scrollamount="6">
                Loading news...
            </marquee>
        </div>

        <section id="about" class="py-16 px-10 max-w-7xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-extrabold text-center mb-16 text-transparent bg-clip-text bg-gradient-to-r from-blue-900 to-green-600">
                Who are We??
            </h2>
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="relative rounded-[2rem] overflow-hidden shadow-2xl group">
                    <img src="images/banner3.jpg" class="w-full h-[400px] object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute bottom-0 left-0 bg-gradient-to-r from-blue-900 to-green-600 text-white px-8 py-4 rounded-tr-3xl shadow-lg">
                        <span class="text-4xl font-extrabold">50+</span>
                        <span class="block text-sm font-semibold opacity-90 tracking-wider uppercase mt-1">Years of Trust</span>
                    </div>
                </div>
                <div class="space-y-6">
                    <h3 class="text-2xl md:text-3xl font-bold text-blue-900 leading-tight">
                        Nediyiruppu Service Co-Operative Bank Ltd. (D-1934)
                    </h3>
                    <div class="w-24 h-1.5 bg-gradient-to-r from-green-500 to-blue-900 rounded-full"></div>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        Established on <strong class="text-gray-800">May 14, 1965</strong>, we are a Class 1 Special Grade Service
                        Co-operative Bank headquartered in Kodangad P.O., Kondotty, Malappuram District, Kerala.
                    </p>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        Registered under the Kerala Co-operative Societies Act, we have been a pillar of financial stability and growth for the local community, offering trusted financial services and empowering our members.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12 max-w-4xl mx-auto">
                <div class="text-center group">
                    <div
                        class="relative w-32 h-32 mx-auto mb-4 overflow-hidden rounded-full border-4 border-white shadow-lg ring-2 ring-gray-100 group-hover:ring-green-500 transition-all duration-300">
                        <img src="directors/president.png" alt="President"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    </div>
                    <h3 class="text-lg font-bold text-blue-900">Sri. VPA Sidheeque</h3>
                    <p class="text-sm text-green-600 font-medium">President</p>
                </div>
                <div class="text-center group">
                    <div
                        class="relative w-32 h-32 mx-auto mb-4 overflow-hidden rounded-full border-4 border-white shadow-lg ring-2 ring-gray-100 group-hover:ring-green-500 transition-all duration-300">
                        <img src="directors/shabr.png" alt="Vice President"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    </div>
                    <h3 class="text-lg font-bold text-blue-900">Sri. Shabeerali.C.P</h3>
                    <p class="text-sm text-green-600 font-medium">Vice President</p>
                </div>
                <div class="text-center group">
                    <div
                        class="relative w-32 h-32 mx-auto mb-4 overflow-hidden rounded-full border-4 border-white shadow-lg ring-2 ring-gray-100 group-hover:ring-green-500 transition-all duration-300">
                        <img src="directors/Suhair.png" alt="Secretary"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    </div>
                    <h3 class="text-lg font-bold text-blue-900">Sri. Suhairudheen.C</h3>
                    <p class="text-sm text-green-600 font-medium">Secretary</p>
                </div>
            </div>
            <div class="text-center mt-12">
                <a href="about.php"
                    class="inline-flex items-center bg-blue-900 text-white px-8 py-3 rounded-full font-bold hover:bg-green-700 transition-colors shadow-lg">Read
                    More</a>
            </div>
        </section>

        <section class="bg-gray-900 py-16 text-white overflow-hidden">
            <div class="max-w-6xl mx-auto px-6">
                <div class="grid grid-cols-2 md:grid-cols-5 gap-8 text-center">
                    <div class="space-y-2 border-r border-gray-700 last:border-0">
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white"><span class="counter"
                                data-target="1500">0</span>+</h2>
                        <p class="text-sm font-semibold uppercase tracking-wider text-gray-400">A Class Member</p>
                    </div>
                    <div class="space-y-2 border-r border-gray-700 last:border-0">
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white"><span class="counter"
                                data-target="250">0</span>+</h2>
                        <p class="text-sm font-semibold uppercase tracking-wider text-gray-400">C Class Member</p>
                    </div>
                    <div class="space-y-2 border-r border-gray-700 last:border-0">
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white"><span class="counter"
                                data-target="50">0</span>+</h2>
                        <p class="text-sm font-semibold uppercase tracking-wider text-gray-400">D Class Member</p>
                    </div>
                    <div class="space-y-2 border-r border-gray-700 last:border-0">
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white"><span class="counter"
                                data-target="50">0</span> Cr+</h2>
                        <p class="text-sm font-semibold uppercase tracking-wider text-gray-400">Deposits</p>
                    </div>
                    <div class="space-y-2">
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white"><span class="counter"
                                data-target="50">0</span> Cr+</h2>
                        <p class="text-sm font-semibold uppercase tracking-wider text-gray-400">Loans</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="py-20 px-6 sm:px-10 bg-gradient-to-b from-gray-50 via-slate-50 to-blue-50/20 relative overflow-hidden">
            <!-- Background Ambient Glow -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-blue-100/40 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto relative z-10">
                <!-- Section Header -->
                <h2 class="text-3xl font-bold text-center text-blue-900 mb-12">Our Services</h2>

                <!-- 4 Column Modern Icon Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

                    <!-- Card 1: Gold Loan -->
                    <div class="group relative bg-white/90 backdrop-blur-sm rounded-3xl p-8 border border-gray-100 shadow-[0_10px_30px_-15px_rgba(0,0,0,0.07)] hover:shadow-2xl hover:shadow-yellow-500/15 hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between overflow-hidden">
                        <!-- Top Glowing Accent -->
                        <div class="absolute -top-12 -right-12 w-28 h-28 bg-yellow-400/20 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>

                        <div>
                            <!-- Icon Box -->
                            <div class="relative mb-6">
                                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-yellow-400 to-amber-200 flex items-center justify-center shadow-lg shadow-yellow-500/20 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                    <svg class="w-8 h-8 text-yellow-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <span class="absolute -top-1 -right-1 text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-300/50 px-2.5 py-0.5 rounded-full shadow-sm">
                                    Instant Cash
                                </span>
                            </div>

                            <h3 class="text-2xl font-bold text-blue-900 mb-3 group-hover:text-yellow-600 transition-colors">
                                Gold Loan
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6">
                                Highest per-gram rate with minimum documentation for your immediate needs.
                            </p>
                        </div>

                        <!-- Card Footer / Link -->
                        <a href="gold-loan.php" class="inline-flex items-center gap-2 text-yellow-600 font-bold text-sm group-hover:gap-3 transition-all pt-4 border-t border-gray-100">
                            <span>Explore Details</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                        <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-yellow-400 to-amber-500 scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                    </div>

                    <!-- Card 2: Deposits -->
                    <div class="group relative bg-white/90 backdrop-blur-sm rounded-3xl p-8 border border-gray-100 shadow-[0_10px_30px_-15px_rgba(0,0,0,0.07)] hover:shadow-2xl hover:shadow-green-500/15 hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between overflow-hidden">
                        <!-- Top Glowing Accent -->
                        <div class="absolute -top-12 -right-12 w-28 h-28 bg-green-500/20 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>

                        <div>
                            <!-- Icon Box -->
                            <div class="relative mb-6">
                                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-green-500 to-emerald-200 flex items-center justify-center shadow-lg shadow-green-500/20 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                    <svg class="w-8 h-8 text-green-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                    </svg>
                                </div>
                                <span class="absolute -top-1 -right-1 text-xs font-bold bg-green-100 text-green-800 border border-green-300/50 px-2.5 py-0.5 rounded-full shadow-sm">
                                    High Returns
                                </span>
                            </div>

                            <h3 class="text-2xl font-bold text-blue-900 mb-3 group-hover:text-green-600 transition-colors">
                                Deposits
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6">
                                Secure your future with our various saving and fixed deposit schemes.
                            </p>
                        </div>

                        <!-- Card Footer / Link -->
                        <a href="deposits.php" class="inline-flex items-center gap-2 text-green-600 font-bold text-sm group-hover:gap-3 transition-all pt-4 border-t border-gray-100">
                            <span>Explore Details</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                        <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-green-500 to-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                    </div>

                    <!-- Card 3: Loans & Advances -->
                    <div class="group relative bg-white/90 backdrop-blur-sm rounded-3xl p-8 border border-gray-100 shadow-[0_10px_30px_-15px_rgba(0,0,0,0.07)] hover:shadow-2xl hover:shadow-blue-500/15 hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between overflow-hidden">
                        <!-- Top Glowing Accent -->
                        <div class="absolute -top-12 -right-12 w-28 h-28 bg-blue-500/20 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>

                        <div>
                            <!-- Icon Box -->
                            <div class="relative mb-6">
                                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-blue-600 to-cyan-200 flex items-center justify-center shadow-lg shadow-blue-500/20 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                    <svg class="w-8 h-8 text-blue-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                </div>
                                <span class="absolute -top-1 -right-1 text-xs font-bold bg-blue-100 text-blue-800 border border-blue-300/50 px-2.5 py-0.5 rounded-full shadow-sm">
                                    Easy Processing
                                </span>
                            </div>

                            <h3 class="text-2xl font-bold text-blue-900 mb-3 group-hover:text-blue-600 transition-colors">
                                Loans & Advances
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6">
                                Low interest rates and flexible repayment options for your personal dreams.
                            </p>
                        </div>

                        <!-- Card Footer / Link -->
                        <a href="loans.php" class="inline-flex items-center gap-2 text-blue-600 font-bold text-sm group-hover:gap-3 transition-all pt-4 border-t border-gray-100">
                            <span>Explore Details</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                        <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 to-cyan-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                    </div>

                    <!-- Card 4: Non Banking Services -->
                    <div class="group relative bg-white/90 backdrop-blur-sm rounded-3xl p-8 border border-gray-100 shadow-[0_10px_30px_-15px_rgba(0,0,0,0.07)] hover:shadow-2xl hover:shadow-purple-500/15 hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between overflow-hidden">
                        <!-- Top Glowing Accent -->
                        <div class="absolute -top-12 -right-12 w-28 h-28 bg-purple-500/20 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>

                        <div>
                            <!-- Icon Box -->
                            <div class="relative mb-6">
                                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-200 flex items-center justify-center shadow-lg shadow-purple-500/20 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                    <svg class="w-8 h-8 text-purple-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span class="absolute -top-1 -right-1 text-xs font-bold bg-purple-100 text-purple-800 border border-purple-300/50 px-2.5 py-0.5 rounded-full shadow-sm">
                                    Value Added
                                </span>
                            </div>

                            <h3 class="text-2xl font-bold text-blue-900 mb-3 group-hover:text-purple-600 transition-colors">
                                Non Banking Services
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6">
                                Utility bill payments, insurance, digital services and more under one roof.
                            </p>
                        </div>

                        <!-- Card Footer / Link -->
                        <a href="non-banking.php" class="inline-flex items-center gap-2 text-purple-600 font-bold text-sm group-hover:gap-3 transition-all pt-4 border-t border-gray-100">
                            <span>Explore Details</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                        <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-purple-500 to-indigo-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                    </div>

                </div>

                <!-- Bottom CTA Button -->
                <div class="text-center mt-14">
                    <a href="services.php" class="inline-flex items-center gap-3 bg-gradient-to-r from-blue-900 to-green-700 text-white font-bold px-8 py-3.5 rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 group">
                        <span>View All Services</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    </main>
    <div id="footer-placeholder"></div>

    <script>
        // Slideshow Logic
        let currentSlide = 0;
        const slides = document.querySelectorAll(".slide");
        function showNextSlide() {
            slides[currentSlide].classList.replace("opacity-100", "opacity-0");
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.replace("opacity-0", "opacity-100");
        }
        setInterval(showNextSlide, 5000);

        // Counter Logic
        const counters = document.querySelectorAll('.counter');
        const speed = 200;
        const startCounters = () => {
            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute('data-target');
                    const count = +counter.innerText;
                    const inc = target / speed;
                    if (count < target) {
                        counter.innerText = Math.ceil(count + inc);
                        setTimeout(updateCount, 15);
                    } else { counter.innerText = target; }
                };
                updateCount();
            });
        };
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) { startCounters(); observer.disconnect(); }
        }, { threshold: 0.5 });
        observer.observe(document.querySelector('.counter').parentElement.parentElement.parentElement);

        // COMPONENT LOADER LOGIC
        function loadComponent(id, file) {
            fetch(file)
                .then(response => response.text())
                .then(data => {
                    document.getElementById(id).innerHTML = data;
                    if (id === 'header-placeholder') highlightActiveLink();
                });
        }
        function highlightActiveLink() {
            const currentFile = window.location.pathname.split('/').pop() || 'index.html';
            const links = document.querySelectorAll('#header-placeholder nav ul li a');
            links.forEach(link => {
                if (link.getAttribute('href') === currentFile) {
                    link.classList.add('text-green-600', 'font-bold', 'border-b-2', 'border-green-600');
                }
            });
        }
        loadComponent('header-placeholder', 'header.php');
        loadComponent('footer-placeholder', 'footer.php');

        // Load News Logic
        fetch('data/news.json')
            .then(response => response.json())
            .then(data => {
                const marquee = document.getElementById('news-marquee');
                if (data.length > 0) {
                    const content = data.map(item => {
                        if (typeof item === 'string') {
                            return item;
                        } else {
                            let html = `<span>${item.text}</span>`;
                            if (item.image) {
                                html = `<img src="${item.image}" class="h-6 w-auto inline-block mx-2 align-middle border border-gray-300 rounded-sm"> ` + html;
                            }
                            return `<div class="inline-flex items-center">${html}</div>`;
                        }
                    }).join(" &nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp; ");
                    marquee.innerHTML = content;
                } else {
                    marquee.innerHTML = "Welcome to Nediyiruppu Service Co-Operative Bank";
                }
            })
            .catch(error => console.error('Error loading news:', error));
    </script>
</body>

</html>