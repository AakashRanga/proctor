<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Proctor - Admin Dashboard</title>
    <link rel="shortcut icon" href="../images/favicon.ico" type="image/x-icon" />
    <link rel="stylesheet" href="stylesheet/style.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- tailwind -->
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;900&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#135bec",
                        "background-light": "#f6f6f8",
                        "background-dark": "#101622",
                    },
                    fontFamily: {
                        "display": ["Lexend", "sans-serif"]
                    },
                    borderRadius: { "DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px" },
                },
            },
        }
    </script>

    <style>
        body {
            background-color: #f9fafb;
            font-family: 'Roboto', sans-serif;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #fff;
            border-right: 1px solid #dee2e6;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.05);
            flex-shrink: 0;
        }

        .sidebar .nav-link.active {
            background-color: #e7f1ff;
            color: #0d6efd;
            font-weight: 600;
        }

        .sidebar .nav-link {
            color: #495057;
            border-radius: 0.5rem;
        }

        .sidebar .nav-link:hover {
            background-color: #f1f3f5;
        }

        .avatar {
            height: 80px;
            width: 80px;

            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            overflow-x: hidden;
        }

        .btn-graded {
            background: linear-gradient(rgb(140, 198, 87) 0%, rgb(111, 173, 59) 100%);
            color: white;
            box-shadow: rgba(255, 255, 255, 0.4) 0px 1px 0px inset, rgba(0, 0, 0, 0.2) 0px 1px 2px;
            border: 1px solid rgba(0, 0, 0, 0.2);
            min-width: 100px;
            text-align: center;
        }

        .student-answer-block {
            word-wrap: break-word;
            overflow-wrap: break-word;
            white-space: pre-wrap;
            background-color: #f8f9fa;
        }

        .pdf-viewer {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }

        .pdf-viewer iframe {
            width: 100%;
            height: 500px;
            border: none;
            border-radius: 8px;
        }

        .sidebar .nav-link {
            padding: 15px !important;
        }

        #content-scroll {
            height: 100%;
            max-height: 721px;
            overflow-y: scroll;
        }

        /* Responsive file list styling */
        .uploaded-file-item {
            transition: background 0.2s ease, transform 0.1s ease;
            word-break: break-word;
            flex-wrap: wrap;
        }

        .uploaded-file-item:hover {
            background: #f1f3f5;
            transform: scale(1.01);
        }

        .uploaded-file-item a {
            display: block;
            overflow-wrap: break-word;
            white-space: normal;
        }

        @media (max-width: 991.98px) {

            /* For small and medium screens */
            .uploaded-file-item {
                flex-direction: column;
                align-items: flex-start !important;
                text-align: left;
            }

            .uploaded-file-item i {
                margin-bottom: 6px;
            }

            .uploaded-file-item a {
                width: 100%;
            }
        }
    </style>
    <style>
        /* .bi-book::before {
            color: #0d6efd !important;

        }

        .bi-book {
            background: rgba(59, 130, 246, 0.15);
            padding: 7px;
            border-radius: 53%;
            font-size: medium !important;
        }

        .bi-file-earmark-text {
            background: rgba(16, 185, 129, 0.15);
            color: rgb(0, 0, 0);
            padding: 7px;
            border-radius: 53%;
            font-size: medium !important;
        }

        .bi-check2-circle {
            background: rgba(139, 92, 246, 0.15);
            color: rgb(0, 0, 0);
            padding: 7px;
            border-radius: 53%;
            font-size: medium !important;
        }

        .bi-calendar3 {
            background: rgba(249, 115, 22, 0.15);
            color: rgb(0, 0, 0);
            padding: 7px;
            border-radius: 53%;
            font-size: medium !important;
        } */

        .card-header {
            background: linear-gradient(rgb(233, 233, 233) 0%, rgb(196, 196, 196) 100%);
        }
    </style>
    <style>
        /* Section background fade */
        .content-bg {
            background: linear-gradient(180deg,
                    #ffffff 0%,
                    #f8f9fb 40%,
                    #f1f3f6 100%);
            min-height: 100vh;
        }

        /* Grid box base */
        .grid-box {
            background: linear-gradient(145deg,
                    rgba(255, 255, 255, 0.95),
                    rgba(245, 247, 250, 0.95));
            border-radius: 16px;
            padding: 24px;
            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            min-height: 180px;
            /* adjustable height */
        }

        /* Larger box */
        .grid-box-lg {
            min-height: 280px;
        }

        /* Hover effect */
        .grid-box:hover {
            transform: translateY(-6px);
            box-shadow:
                0 16px 40px rgba(0, 0, 0, 0.12);
        }

        /* Typography */
        .box-title {
            font-weight: 600;
            margin-bottom: 10px;
            color: #212529;
        }

        .box-text {
            color: #6c757d;
            font-size: 0.95rem;
        }
    </style>
    <style>
        /* Root variables */
        :root {
            --bg-main: linear-gradient(180deg, #ffffff, #f3f4f6);
            --glass-bg: rgba(255, 255, 255, 0.55);
            --glass-border: rgba(255, 255, 255, 0.3);
            --text-main: #212529;
        }

        /* Dark mode */
        .dark-mode {
            --bg-main: linear-gradient(180deg, #0f172a, #020617);
            --glass-bg: rgba(15, 23, 42, 0.6);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-main: #e5e7eb;
        }

        /* Section fade */
        .glass-section {
            background: var(--bg-main);
            min-height: 100vh;
            transition: background 0.4s ease;
        }

        /* Glass box */
        .glass-box {
            background: var(--glass-bg);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 18px;
            padding: 24px;
            border: 1px solid var(--glass-border);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            color: var(--text-main);
            transition: all 0.3s ease;
            min-height: 180px;
        }

        /* Larger box */
        .glass-box-lg {
            min-height: 300px;
        }

        /* Hover animation */
        .glass-box:hover {
            transform: translateY(-6px) scale(1.01);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.25);
        }

        .glass-box h5 {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .glass-box p {
            opacity: 0.85;
        }

        /* Status badge base */
        .status-badge {
            position: absolute;
            top: 14px;
            right: 14px;
            padding: 6px 14px;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 50px;
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            letter-spacing: 0.3px;
        }

        /* Active */
        .status-badge.active {
            background: rgba(34, 197, 94, 0.2);
            color: #16a34a;
        }

        /* Inactive */
        .status-badge.inactive {
            background: rgba(239, 68, 68, 0.2);
            color: #dc2626;
        }

        /* Dark mode support */
        .dark-mode .status-badge.active {
            background: rgba(34, 197, 94, 0.25);
            color: #4ade80;
        }

        .dark-mode .status-badge.inactive {
            background: rgba(239, 68, 68, 0.25);
            color: #f87171;
        }
    </style>

</head>

<body>
    <div class="d-flex">

        <!-- Main Content -->
        <div class="main-content d-flex flex-column flex-grow-1">

            <?php include 'header.php'; ?>

            <main
                class="flex flex-1 flex-col overflow-y-auto bg-background-light dark:bg-background-dark h-screen relative">


                <div class="w-full max-w-[1200px] mx-auto p-4 md:p-8 flex flex-col gap-6">


                    <!-- Search and Filters Bar -->
                    <div
                        class="flex flex-col lg:flex-row gap-4 items-center bg-white dark:bg-[#161e2d] p-3 rounded-2xl border border-[#dbdfe6] dark:border-gray-800 shadow-sm sticky top-0 lg:static z-10 w-full">
                        <!-- Search Input -->
                        <label
                            class="flex flex-1 items-center gap-3 px-3 py-2 bg-[#f0f2f4] dark:bg-gray-800 rounded-xl w-full">
                            <span class="material-symbols-outlined text-[#616f89]">search</span>
                            <input
                                class="w-full bg-transparent border-none focus:ring-0 text-[#111318] dark:text-white placeholder-[#616f89] text-sm"
                                placeholder="Search by name, ID, or major..." type="text" />
                        </label>

                        <!-- Filter Chips -->
                        <div class="flex gap-2 overflow-x-auto w-full lg:w-auto pb-1 lg:pb-0 scrollbar-hide">
                            <select class="h-10 rounded-xl border border-[#dbdfe6] bg-white px-4 text-sm focus:outline-none focus:ring-0 focus:border-[#dbdfe6]">
                                <option>Select Year</option>
                                <option>1st Year</option>
                                <option>2nd Year</option>
                                <option>3rd Year</option>
                                <option>4th Year</option>
                            </select>




                            <select class="h-10 rounded-xl border border-[#dbdfe6] bg-white px-4 text-sm focus:outline-none focus:ring-0 focus:border-[#dbdfe6]">
                                <option>Department</option>
                                <option>Computer Science</option>
                                <option>AI/DS</option>
                                <option>ECE</option>
                                <option>EEE</option>
                            </select>
                             <select class="h-10 rounded-xl border border-[#dbdfe6] bg-white px-4 text-sm focus:outline-none focus:ring-0 focus:border-[#dbdfe6]">
                                <option>Status</option>
                                <option>Active</option>
                                <option>Inactive</option>
                            
                            </select>
                           
                        </div>
                    </div>

                    <!-- Grid Layout (4 rows x 3 cols = 12 items) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        <!-- Student Card 1 -->
                        <div
                            class="group relative flex flex-col gap-4 rounded-2xl border border-[#dbdfe6] dark:border-gray-800 bg-white dark:bg-[#161e2d] p-5 hover:border-primary/50 hover:shadow-lg dark:hover:shadow-none hover:shadow-primary/5 transition-all duration-300">
                            <div class="flex justify-between items-start">
                                <div class="bg-center bg-no-repeat bg-cover rounded-full h-16 w-16 shadow-inner"
                                    data-alt="Portrait of Alex Johnson, male student"
                                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBHXl4MeKCgX-VGemf7t67-uvsCaGYMq4mLRup_TlTGYnb9TC1nJjacn7enQcfabDnMLITuuKTeIvW3oFIaveH0ht5ZpDNwmBgiC7Yo5sWIXcRO6rvMJcF8hRecX8G74bWmW02Y6y8EIS2L0518rzc-_4zCByj96A2SRj111XkWgkD-wLiwullcd_I3itPX7yPAK4ADDLMKaoecY2hvefMApi8kfvI5w57WI457gb5juzr6NjZoGO61oXKsPU96AfcPHarW9N8BCw");'>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full bg-green-50 dark:bg-green-900/30 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400 ring-1 ring-inset ring-green-600/20">Active</span>
                            </div>
                            <div>
                                <h3
                                    class="text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">
                                    Alex Johnson</h3>
                                <p class="text-sm text-[#616f89] dark:text-gray-400">ID: 849201</p>
                            </div>
                            <div class="flex flex-col gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Major</span>
                                    <span class="font-medium dark:text-gray-300">Computer Science</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Year</span>
                                    <span class="font-medium dark:text-gray-300">Junior</span>
                                </div>
                            </div>
                            <a href="admin_proctor.php">
                                <button
                                    class="mt-2 w-full rounded-lg bg-[#f0f2f4] dark:bg-gray-800 py-2 text-sm font-medium text-[#111318] dark:text-white hover:bg-primary hover:text-white transition-colors">View
                                    Profile</button></a>
                        </div>
                        <!-- Student Card 2 -->
                        <div
                            class="group relative flex flex-col gap-4 rounded-2xl border border-[#dbdfe6] dark:border-gray-800 bg-white dark:bg-[#161e2d] p-5 hover:border-primary/50 hover:shadow-lg dark:hover:shadow-none hover:shadow-primary/5 transition-all duration-300">
                            <div class="flex justify-between items-start">
                                <div class="bg-center bg-no-repeat bg-cover rounded-full h-16 w-16 shadow-inner"
                                    data-alt="Portrait of Sarah Williams, female student"
                                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCSLq1nPFrxo6vsoTtyONaoElFBEAYOge7Olq28C5Afzdpv_OS_hMHNjYDiL5q42cNvR8SikhZ7-KsICn_TzYFYzJahOMWMChb4RfpJn3GUR44TvBsGZ2fSnKXnXtFpyPuO_tMNqAOa9arN_Ckq0q0ehFwLIaGHVMEVPMv3mfSgnORGmL00-T7LJW9pqY0HpOBmqatixsw8IMiR9LyLdiutS3uAb6sW_Bvm8qAtGAkuKecrq1ywlvM1MhPeHES1Bn6OsgnxJ98AUg");'>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full bg-green-50 dark:bg-green-900/30 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400 ring-1 ring-inset ring-green-600/20">Active</span>
                            </div>
                            <div>
                                <h3
                                    class="text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">
                                    Sarah Williams</h3>
                                <p class="text-sm text-[#616f89] dark:text-gray-400">ID: 928312</p>
                            </div>
                            <div class="flex flex-col gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Major</span>
                                    <span class="font-medium dark:text-gray-300">Mathematics</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Year</span>
                                    <span class="font-medium dark:text-gray-300">Senior</span>
                                </div>
                            </div>
                            <button
                                class="mt-2 w-full rounded-lg bg-[#f0f2f4] dark:bg-gray-800 py-2 text-sm font-medium text-[#111318] dark:text-white hover:bg-primary hover:text-white transition-colors">View
                                Profile</button>
                        </div>
                        <!-- Student Card 3 -->
                        <div
                            class="group relative flex flex-col gap-4 rounded-2xl border border-[#dbdfe6] dark:border-gray-800 bg-white dark:bg-[#161e2d] p-5 hover:border-primary/50 hover:shadow-lg dark:hover:shadow-none hover:shadow-primary/5 transition-all duration-300">
                            <div class="flex justify-between items-start">
                                <div class="bg-center bg-no-repeat bg-cover rounded-full h-16 w-16 shadow-inner"
                                    data-alt="Portrait of Michael Brown, male student"
                                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA4R3hL8rvi-ngUO9NIIqnbe3V0VczVBFXf6gQRN9MSJGXOEKdHw6G7qqYbu8vRJ0jLSaFfLC5eYwwQShDdOUDiXqD3HpA-Y8PC3cy_cLOUG9Wzw6LW4btlM2YIUAD_VowwA9ZCQZa-sFHCZSX2KNdNDjDJRei0aZOEp1_U-CaeEHAFSsoEELNTf6KKULiryj38vp1Puo5br6ISiBJw2y5DCn9JpGIE3cPXdT49zRGdAaA3DuRkpI-JC2_ZAVLVEfV9DWqUQMyLAg");'>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full bg-yellow-50 dark:bg-yellow-900/30 px-2 py-1 text-xs font-medium text-yellow-800 dark:text-yellow-400 ring-1 ring-inset ring-yellow-600/20">Probation</span>
                            </div>
                            <div>
                                <h3
                                    class="text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">
                                    Michael Brown</h3>
                                <p class="text-sm text-[#616f89] dark:text-gray-400">ID: 102934</p>
                            </div>
                            <div class="flex flex-col gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Major</span>
                                    <span class="font-medium dark:text-gray-300">Biology</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Year</span>
                                    <span class="font-medium dark:text-gray-300">Freshman</span>
                                </div>
                            </div>
                            <button
                                class="mt-2 w-full rounded-lg bg-[#f0f2f4] dark:bg-gray-800 py-2 text-sm font-medium text-[#111318] dark:text-white hover:bg-primary hover:text-white transition-colors">View
                                Profile</button>
                        </div>
                        <!-- Student Card 4 -->
                        <div
                            class="group relative flex flex-col gap-4 rounded-2xl border border-[#dbdfe6] dark:border-gray-800 bg-white dark:bg-[#161e2d] p-5 hover:border-primary/50 hover:shadow-lg dark:hover:shadow-none hover:shadow-primary/5 transition-all duration-300">
                            <div class="flex justify-between items-start">
                                <div class="bg-center bg-no-repeat bg-cover rounded-full h-16 w-16 shadow-inner"
                                    data-alt="Portrait of Emily Davis, female student"
                                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuC3iHsGNJ98pa0NW5NvY3oCdXqvsYCMFlzWnbiElaUWtOAAKpNdWXylZ0rBVmL7cE5OHN3UKpDkFpsOnW7smZPsayfSk-e0bL33rkhN4TOfA4WXNsfEObbJlp5alJK0djnff36AW-nILCx8o9czPU6v9Y6eReXnzlejgusv4hlncA3d2xmozJYjM2XXAUxxy9UjE59r7eiFOl1qpw4YC9my0Ko0rHeHxhROyznZ73SVrq38s2pmZRtHYiITjWITT1j0obo8u87wWA");'>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full bg-green-50 dark:bg-green-900/30 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400 ring-1 ring-inset ring-green-600/20">Active</span>
                            </div>
                            <div>
                                <h3
                                    class="text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">
                                    Emily Davis</h3>
                                <p class="text-sm text-[#616f89] dark:text-gray-400">ID: 482109</p>
                            </div>
                            <div class="flex flex-col gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Major</span>
                                    <span class="font-medium dark:text-gray-300">English Lit</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Year</span>
                                    <span class="font-medium dark:text-gray-300">Sophomore</span>
                                </div>
                            </div>
                            <button
                                class="mt-2 w-full rounded-lg bg-[#f0f2f4] dark:bg-gray-800 py-2 text-sm font-medium text-[#111318] dark:text-white hover:bg-primary hover:text-white transition-colors">View
                                Profile</button>
                        </div>
                        <!-- Student Card 5 -->
                        <div
                            class="group relative flex flex-col gap-4 rounded-2xl border border-[#dbdfe6] dark:border-gray-800 bg-white dark:bg-[#161e2d] p-5 hover:border-primary/50 hover:shadow-lg dark:hover:shadow-none hover:shadow-primary/5 transition-all duration-300">
                            <div class="flex justify-between items-start">
                                <div class="bg-center bg-no-repeat bg-cover rounded-full h-16 w-16 shadow-inner"
                                    data-alt="Portrait of David Wilson, male student"
                                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBwtNB1uK-YxMW_DC_SO0N98C2BDAnLDawrgdbX59Ogd4VLbCgBhd_qAoRwHzxSlo0gJmMOfvMrIBKaiEg-kkFm8PBZEEl0weUmFcmd0nzxWllrD-K0XJGPcyzhlwCEbO7gWGGx_5gabZHiaaQDiuL41mUEYRbEZb1IcXxk0F5hEtDAeESFSJhiiKogOEvegOOuNdNmGNBB9LeLZtKVw2f1pIVIdi1z6ycaoNQggj7LOfDE_AaoHS8jNqERrhx0Ndk4KLE_5dfR1A");'>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full bg-green-50 dark:bg-green-900/30 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400 ring-1 ring-inset ring-green-600/20">Active</span>
                            </div>
                            <div>
                                <h3
                                    class="text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">
                                    David Wilson</h3>
                                <p class="text-sm text-[#616f89] dark:text-gray-400">ID: 592301</p>
                            </div>
                            <div class="flex flex-col gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Major</span>
                                    <span class="font-medium dark:text-gray-300">History</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Year</span>
                                    <span class="font-medium dark:text-gray-300">Junior</span>
                                </div>
                            </div>
                            <button
                                class="mt-2 w-full rounded-lg bg-[#f0f2f4] dark:bg-gray-800 py-2 text-sm font-medium text-[#111318] dark:text-white hover:bg-primary hover:text-white transition-colors">View
                                Profile</button>
                        </div>
                        <!-- Student Card 6 -->
                        <div
                            class="group relative flex flex-col gap-4 rounded-2xl border border-[#dbdfe6] dark:border-gray-800 bg-white dark:bg-[#161e2d] p-5 hover:border-primary/50 hover:shadow-lg dark:hover:shadow-none hover:shadow-primary/5 transition-all duration-300">
                            <div class="flex justify-between items-start">
                                <div class="bg-center bg-no-repeat bg-cover rounded-full h-16 w-16 shadow-inner"
                                    data-alt="Portrait of Jessica Garcia, female student"
                                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCIL8wt2PAaHvb4gInejc5RdHhyJO8yWUBAGX3zoW6UsUltAv5SmXFUTM7s4q1CKjfCpsJzdJFu-Fs3_aA4Xw8jP5M6jvvXSVTxi03Ko8_OVTyuFU-TK_4oejocF3bJPpI8cpahjLxZf3Cw2M0tPUitzsdYZDDj2f27pUo1TYLsrQJenA30Ta8GOU1ZTSvG-Yyv5fpKmynrWREiLPCFFx6cUU7RrC3luHBehhz4-q8o8deQ4gN2CSsdlV-ledzhPYBa_xPQcrW_4A");'>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full bg-green-50 dark:bg-green-900/30 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400 ring-1 ring-inset ring-green-600/20">Active</span>
                            </div>
                            <div>
                                <h3
                                    class="text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">
                                    Jessica Garcia</h3>
                                <p class="text-sm text-[#616f89] dark:text-gray-400">ID: 672190</p>
                            </div>
                            <div class="flex flex-col gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Major</span>
                                    <span class="font-medium dark:text-gray-300">Chemistry</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Year</span>
                                    <span class="font-medium dark:text-gray-300">Senior</span>
                                </div>
                            </div>
                            <button
                                class="mt-2 w-full rounded-lg bg-[#f0f2f4] dark:bg-gray-800 py-2 text-sm font-medium text-[#111318] dark:text-white hover:bg-primary hover:text-white transition-colors">View
                                Profile</button>
                        </div>
                        <!-- Student Card 7 -->
                        <div
                            class="group relative flex flex-col gap-4 rounded-2xl border border-[#dbdfe6] dark:border-gray-800 bg-white dark:bg-[#161e2d] p-5 hover:border-primary/50 hover:shadow-lg dark:hover:shadow-none hover:shadow-primary/5 transition-all duration-300">
                            <div class="flex justify-between items-start">
                                <div class="bg-center bg-no-repeat bg-cover rounded-full h-16 w-16 shadow-inner"
                                    data-alt="Portrait of Daniel Martinez, male student"
                                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCM7TWDmGiDMRimLX-oliDEalpsKcxfWv94YxfSnYMwdTP51vfAM_iqS-BnCd_60GplQuFNpGNYKQJz8bVekuW_j-Bz8KneCbhPFOUo507m2-3ddk9qVkwnaLGFobabvpK4uGb2mK9pR5Cu2Dgyi1JuSf5P70M1_NLh6p-6AIp8LAcg5GMc45njhOkDuQ5UlNaNoFteYy7nrpLdRMJ5X28pywGKpHVORxv-PV427setUZUeTG8GdKSeVIt1YqfHDX6Yn5bu062gLw");'>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-2 py-1 text-xs font-medium text-gray-600 dark:text-gray-300 ring-1 ring-inset ring-gray-500/10">Leave</span>
                            </div>
                            <div>
                                <h3
                                    class="text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">
                                    Daniel Martinez</h3>
                                <p class="text-sm text-[#616f89] dark:text-gray-400">ID: 382910</p>
                            </div>
                            <div class="flex flex-col gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Major</span>
                                    <span class="font-medium dark:text-gray-300">Fine Arts</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Year</span>
                                    <span class="font-medium dark:text-gray-300">Freshman</span>
                                </div>
                            </div>
                            <button
                                class="mt-2 w-full rounded-lg bg-[#f0f2f4] dark:bg-gray-800 py-2 text-sm font-medium text-[#111318] dark:text-white hover:bg-primary hover:text-white transition-colors">View
                                Profile</button>
                        </div>
                        <!-- Student Card 8 -->
                        <div
                            class="group relative flex flex-col gap-4 rounded-2xl border border-[#dbdfe6] dark:border-gray-800 bg-white dark:bg-[#161e2d] p-5 hover:border-primary/50 hover:shadow-lg dark:hover:shadow-none hover:shadow-primary/5 transition-all duration-300">
                            <div class="flex justify-between items-start">
                                <div class="bg-center bg-no-repeat bg-cover rounded-full h-16 w-16 shadow-inner"
                                    data-alt="Portrait of Lisa Rodriguez, female student"
                                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuC9ZwdsD5Z7Dqv9xf1sq-0KTfhk4OClDltVqgARvwQk5h93xOcr6LIuHW_VbxtM_FkRi-Pw4CXiqToWHjZqoW4qbI7aetUMxYjiaQPk1cnzyAbo-k6dr69F9ohlupEvWwZB5NyW0PcmTslZOf46-GAvhQ-wwFm8yzujute2O4t7W6IPUnGqUcFXk_L077yEP4MglwjpHQr9-Vs8unyvqIcdfP2z-wMsGsxbYj4ddO5dq5mF2KIPkJvlekRfVhpwwpA41cR8S8ZKsA");'>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full bg-green-50 dark:bg-green-900/30 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400 ring-1 ring-inset ring-green-600/20">Active</span>
                            </div>
                            <div>
                                <h3
                                    class="text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">
                                    Lisa Rodriguez</h3>
                                <p class="text-sm text-[#616f89] dark:text-gray-400">ID: 492021</p>
                            </div>
                            <div class="flex flex-col gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Major</span>
                                    <span class="font-medium dark:text-gray-300">Physics</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Year</span>
                                    <span class="font-medium dark:text-gray-300">Sophomore</span>
                                </div>
                            </div>
                            <button
                                class="mt-2 w-full rounded-lg bg-[#f0f2f4] dark:bg-gray-800 py-2 text-sm font-medium text-[#111318] dark:text-white hover:bg-primary hover:text-white transition-colors">View
                                Profile</button>
                        </div>
                        <!-- Student Card 9 -->
                        <div
                            class="group relative flex flex-col gap-4 rounded-2xl border border-[#dbdfe6] dark:border-gray-800 bg-white dark:bg-[#161e2d] p-5 hover:border-primary/50 hover:shadow-lg dark:hover:shadow-none hover:shadow-primary/5 transition-all duration-300">
                            <div class="flex justify-between items-start">
                                <div class="bg-center bg-no-repeat bg-cover rounded-full h-16 w-16 shadow-inner"
                                    data-alt="Portrait of James Anderson, male student"
                                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAHPMveIy7ZKW9YW6QV0cvDQm9IMF0Fk6qsHAj2C9R2mlFBDHYSW7Okrv65kC8gbht_2XEvUsTGBU-uKOGUOT8Qh3FhQifhYE0MBXsTTVqio6uozoQGG__G1Rh0zHMie8EeXJOBu2qnMGgOzz2lE072UZlgOcEeaOwdZQoHOAxM_zIe0xkU25atWM06pZ7g8jB_ilNexCeAD2TgpFLYhAYhWW_FvlZzQxCp96yRk23YwMEAHbU5EMH0fbm6_pldXfnqPyuWGnwx2A");'>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full bg-green-50 dark:bg-green-900/30 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400 ring-1 ring-inset ring-green-600/20">Active</span>
                            </div>
                            <div>
                                <h3
                                    class="text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">
                                    James Anderson</h3>
                                <p class="text-sm text-[#616f89] dark:text-gray-400">ID: 582199</p>
                            </div>
                            <div class="flex flex-col gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Major</span>
                                    <span class="font-medium dark:text-gray-300">Economics</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Year</span>
                                    <span class="font-medium dark:text-gray-300">Junior</span>
                                </div>
                            </div>
                            <button
                                class="mt-2 w-full rounded-lg bg-[#f0f2f4] dark:bg-gray-800 py-2 text-sm font-medium text-[#111318] dark:text-white hover:bg-primary hover:text-white transition-colors">View
                                Profile</button>
                        </div>
                        <!-- Student Card 10 -->
                        <div
                            class="group relative flex flex-col gap-4 rounded-2xl border border-[#dbdfe6] dark:border-gray-800 bg-white dark:bg-[#161e2d] p-5 hover:border-primary/50 hover:shadow-lg dark:hover:shadow-none hover:shadow-primary/5 transition-all duration-300">
                            <div class="flex justify-between items-start">
                                <div class="bg-center bg-no-repeat bg-cover rounded-full h-16 w-16 shadow-inner"
                                    data-alt="Portrait of Jennifer Thomas, female student"
                                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAakP1PmXYFF0zKxnTtcwc4G1GqSWoRXp_Zf7TJoutxHa3ad1byX0Nyt6uTJA7Yq8oaFZIx0GTjqkf4XZTH3T5AF-uyyeURg4Xk-OP-pMULuq9hqn2W-1yUvLRwfmcQIPYgZZNFE9dIb38IJDbx50vbPg0lkX6ALrmM33BulLlohg8lgwq8GTtvcOD_N_FfUx037bhsrxRVT2k4UguU0uEEK0yM1OEaTp7se6yGRQwiuX--_DwX3U-uGiGkMXc1U9PL5sa2AGDiPA");'>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full bg-green-50 dark:bg-green-900/30 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400 ring-1 ring-inset ring-green-600/20">Active</span>
                            </div>
                            <div>
                                <h3
                                    class="text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">
                                    Jennifer Thomas</h3>
                                <p class="text-sm text-[#616f89] dark:text-gray-400">ID: 692344</p>
                            </div>
                            <div class="flex flex-col gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Major</span>
                                    <span class="font-medium dark:text-gray-300">Psychology</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Year</span>
                                    <span class="font-medium dark:text-gray-300">Senior</span>
                                </div>
                            </div>
                            <button
                                class="mt-2 w-full rounded-lg bg-[#f0f2f4] dark:bg-gray-800 py-2 text-sm font-medium text-[#111318] dark:text-white hover:bg-primary hover:text-white transition-colors">View
                                Profile</button>
                        </div>
                        <!-- Student Card 11 -->
                        <div
                            class="group relative flex flex-col gap-4 rounded-2xl border border-[#dbdfe6] dark:border-gray-800 bg-white dark:bg-[#161e2d] p-5 hover:border-primary/50 hover:shadow-lg dark:hover:shadow-none hover:shadow-primary/5 transition-all duration-300">
                            <div class="flex justify-between items-start">
                                <div class="bg-center bg-no-repeat bg-cover rounded-full h-16 w-16 shadow-inner"
                                    data-alt="Portrait of Robert Jackson, male student"
                                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDfkNhaGQF958_H9pruQ0cFCo9B0a8h93bEEDfhLMC3yFJ-AJJ6LFaG6fQR8zOdmyW4zIixJB15aIPB7gLnZndZa8NL8z1A0oGoZOiFPIRJIdqhmz7C2GvG-Zxomg73vJw23q9ACo5XJYb9D_BqZJZKnltVDQSwc8rtkrr094XLR_AmS3smZ_8p3etk6YWZ-nEwtgvVKzmCt32xzieH8Q7WvScc22Sc_Yede5nwBLqCi7gTf2xEOczdWjkJMGH1XdGNhjlfaw9JyA");'>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full bg-red-50 dark:bg-red-900/30 px-2 py-1 text-xs font-medium text-red-700 dark:text-red-400 ring-1 ring-inset ring-red-600/10">Suspended</span>
                            </div>
                            <div>
                                <h3
                                    class="text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">
                                    Robert Jackson</h3>
                                <p class="text-sm text-[#616f89] dark:text-gray-400">ID: 710283</p>
                            </div>
                            <div class="flex flex-col gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Major</span>
                                    <span class="font-medium dark:text-gray-300">Sociology</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Year</span>
                                    <span class="font-medium dark:text-gray-300">Freshman</span>
                                </div>
                            </div>
                            <button
                                class="mt-2 w-full rounded-lg bg-[#f0f2f4] dark:bg-gray-800 py-2 text-sm font-medium text-[#111318] dark:text-white hover:bg-primary hover:text-white transition-colors">View
                                Profile</button>
                        </div>
                        <!-- Student Card 12 -->
                        <div
                            class="group relative flex flex-col gap-4 rounded-2xl border border-[#dbdfe6] dark:border-gray-800 bg-white dark:bg-[#161e2d] p-5 hover:border-primary/50 hover:shadow-lg dark:hover:shadow-none hover:shadow-primary/5 transition-all duration-300">
                            <div class="flex justify-between items-start">
                                <div class="bg-center bg-no-repeat bg-cover rounded-full h-16 w-16 shadow-inner"
                                    data-alt="Portrait of Mary White, female student"
                                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAG3d3tFmf_D47j5pZ5yHqegyfVplh0IabS6u3b7GGEhxf04JGcE00fiF0HunSX_FDNBaWlkeN_TZySXRgcBppQSV50pIQE-PKptOFYQvj8UeUe4B9XTaFv4JPfynhSgxZBXOKr-XQr913GX-2LYOJjlllmaaqZbZDNgoVHaYcUW0lT7ZfWZUXLoOshVbG-TjT1WjVkjXGvdLCtkC7-vFtnC13uSeOg8uKjmUVR5WLxPCGGLFw2GecEYQDlXvD3tieUhJOHK0fUpw");'>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full bg-green-50 dark:bg-green-900/30 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400 ring-1 ring-inset ring-green-600/20">Active</span>
                            </div>
                            <div>
                                <h3
                                    class="text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">
                                    Mary White</h3>
                                <p class="text-sm text-[#616f89] dark:text-gray-400">ID: 829104</p>
                            </div>
                            <div class="flex flex-col gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Major</span>
                                    <span class="font-medium dark:text-gray-300">Business Admin</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#616f89] dark:text-gray-500">Year</span>
                                    <span class="font-medium dark:text-gray-300">Sophomore</span>
                                </div>
                            </div>
                            <button
                                class="mt-2 w-full rounded-lg bg-[#f0f2f4] dark:bg-gray-800 py-2 text-sm font-medium text-[#111318] dark:text-white hover:bg-primary hover:text-white transition-colors">View
                                Profile</button>
                        </div>
                    </div>

                    <!-- Pagination Footer -->
                    <div
                        class="flex items-center justify-between py-6 mt-4 border-t border-[#dbdfe6] dark:border-gray-800">
                        <p class="text-sm text-[#616f89] dark:text-gray-400 hidden sm:block">
                            Showing <span class="font-medium text-[#111318] dark:text-white">1</span> to <span
                                class="font-medium text-[#111318] dark:text-white">12</span> of <span
                                class="font-medium text-[#111318] dark:text-white">48</span> students
                        </p>

                        <div class="flex items-center gap-2 w-full sm:w-auto justify-center">
                            <button
                                class="p-2 rounded-lg border border-[#dbdfe6] dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 text-[#111318] dark:text-white disabled:opacity-50 disabled:cursor-not-allowed">
                                <span class="material-symbols-outlined text-lg">chevron_left</span>
                            </button>
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-primary text-white text-sm font-medium">1</button>
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 text-[#616f89] dark:text-gray-400 text-sm font-medium transition-colors">2</button>
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 text-[#616f89] dark:text-gray-400 text-sm font-medium transition-colors">3</button>
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 text-[#616f89] dark:text-gray-400 text-sm font-medium transition-colors">4</button>
                            <button
                                class="p-2 rounded-lg border border-[#dbdfe6] dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 text-[#111318] dark:text-white transition-colors">
                                <span class="material-symbols-outlined text-lg">chevron_right</span>
                            </button>
                        </div>
                    </div>

                </div>
            </main>
        </div>


    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const dropArea = document.getElementById('drop-area');
        const fileInput = document.getElementById('fileInput');
        const preview = document.getElementById('preview');

        // Trigger file selection when 'Browse' is clicked
        fileInput.addEventListener('change', handleFiles);

        // Prevent default browser behavior
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, e => e.preventDefault(), false);
        });

        // Highlight on drag
        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.add('bg-light'), false);
        });
        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.remove('bg-light'), false);
        });

        // Handle file drop
        dropArea.addEventListener('drop', e => {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles({
                target: {
                    files
                }
            });
        });

        // Handle and preview files
        function handleFiles(e) {
            const files = e.target.files;
            preview.innerHTML = '';

            Array.from(files).forEach(file => {
                const fileType = file.type;

                // Create a preview container
                const fileContainer = document.createElement('div');
                fileContainer.classList.add('d-flex', 'align-items-center', 'gap-2', 'border', 'rounded', 'p-2');
                fileContainer.style.width = 'fit-content';

                if (fileType.startsWith('image/')) {
                    // Show thumbnail for images
                    const reader = new FileReader();
                    reader.onload = e => {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.width = '80px';
                        img.style.height = '80px';
                        img.style.objectFit = 'cover';
                        img.classList.add('rounded');
                        fileContainer.appendChild(img);

                        const span = document.createElement('span');
                        span.textContent = file.name;
                        span.classList.add('small');
                        fileContainer.appendChild(span);
                    };
                    reader.readAsDataURL(file);
                } else {
                    // Use a file icon for non-images
                    const icon = document.createElement('i');
                    icon.className = 'bi bi-file-earmark-text fs-3 text-secondary';
                    const fileName = document.createElement('span');
                    fileName.textContent = file.name;
                    fileName.classList.add('small');
                    fileContainer.appendChild(icon);
                    fileContainer.appendChild(fileName);
                }

                preview.appendChild(fileContainer);
            });
        }
    </script>
    <script>
        document.getElementById("themeToggle").addEventListener("click", () => {
            document.body.classList.toggle("dark-mode");
        });
    </script>




</body>

</html>