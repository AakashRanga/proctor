<!DOCTYPE html>
<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Proctor - Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&amp;family=Noto+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#135bec",
                        "background-light": "#f6f6f8",
                        "background-dark": "#101622",
                        "surface-dark": "#1e2430",
                        "surface-light": "#ffffff",
                        "danger": "#ef4444",
                        "warning": "#f59e0b",
                        "success": "#10b981",
                    },
                    fontFamily: {
                        "display": ["Lexend", "sans-serif"],
                        "body": ["Noto Sans", "sans-serif"],
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "2xl": "1.5rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 h-screen flex flex-col overflow-hidden">
    <header class="h-16 shrink-0 flex items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-surface-light dark:bg-[#111318] px-6">
        <div class="flex items-center gap-4">
            <div class="flex items-center justify-center size-8 bg-primary rounded-lg text-white">
                <span class="material-symbols-outlined" style="font-size: 20px;">visibility</span>
            </div>
            <div>
                <h1 class="text-lg font-bold leading-tight tracking-tight">ProctorMonitor</h1>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-normal">Session #8492-AC • Computer Science 101</p>
            </div>
        </div>
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-green-500/10 border border-green-500/20">
                <div class="size-2 rounded-full bg-green-500 animate-pulse"></div>
                <span class="text-xs font-semibold text-green-600 dark:text-green-400">Exam In Progress</span>
            </div>
            <div class="flex items-center gap-4">
                <button class="p-2 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white transition-colors">
                    <span class="material-symbols-outlined">settings</span>
                </button>
                <button class="p-2 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white transition-colors">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <a href="rooms.php">
                    <button class="flex items-center justify-center h-9 px-4 rounded-lg bg-danger hover:bg-red-600 text-white text-sm font-semibold transition-colors gap-2">
                        <span class="material-symbols-outlined" style="font-size: 18px;">block</span>
                        <span>Terminate Session</span>
                    </button>
                </a>
            </div>
        </div>
    </header>
    <div class="flex-1 flex overflow-hidden">
        <main class="flex-1 flex flex-col p-4 gap-4 overflow-hidden relative">
            <div class="flex-1 bg-black rounded-xl overflow-hidden relative group border border-slate-800 shadow-2xl">
                <div class="absolute top-4 left-4 z-20 flex items-center gap-2 bg-black/60 backdrop-blur-md px-3 py-1.5 rounded-md border border-white/10">
                    <span class="material-symbols-outlined text-red-500" style="font-size: 16px;">fiber_manual_record</span>
                    <span class="text-xs font-bold text-white uppercase tracking-wider">Live Desktop</span>
                </div>
                <div class="absolute inset-0 bg-cover bg-center opacity-90" data-alt="User interface of a code editor showing python code on a dark background" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuChvtztRNPNblNTqc0dZjhZpJVgGPiwr7drlPfgfV0gqDj1ohADt-K16s8NOlKLFZIq9dxGV36InUkGIBoIa5OoGiZzKWk3_ka7Am555Ytn_FvHmilrG1pyDqmiDCGez6ra9knuthzB8r6S5AEts-YQJToHY1er2RsGXXUN5wUT2hjfVRwFGzQZdYQ9S-b3Rzvm601-lJ0Xttip5MVlZa2z4Jo3UDRRXabtiMte2Zz7X837GrCf9gISk0gtAH3c2VHt3BkNeY3ysA");'>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-black/90 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-between">
                    <div class="flex gap-3">
                        <button class="size-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white backdrop-blur-sm transition-colors">
                            <span class="material-symbols-outlined">pause</span>
                        </button>
                        <button class="size-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white backdrop-blur-sm transition-colors">
                            <span class="material-symbols-outlined">mic_off</span>
                        </button>
                        <button class="size-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white backdrop-blur-sm transition-colors">
                            <span class="material-symbols-outlined">zoom_in</span>
                        </button>
                    </div>
                    <div class="flex gap-3">
                        <button class="h-10 px-4 rounded-lg bg-warning hover:bg-yellow-500 text-black font-semibold text-sm transition-colors flex items-center gap-2">
                            <span class="material-symbols-outlined" style="font-size: 18px;">warning</span>
                            Send Warning
                        </button>
                    </div>
                </div>
            </div>
            <div class="h-12 bg-surface-light dark:bg-surface-dark rounded-lg flex items-center px-4 justify-between border border-slate-200 dark:border-slate-800 shrink-0">
                <div class="flex gap-6 text-sm text-slate-500 dark:text-slate-400">
                    <span class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">desktop_windows</span> Resolution: 1920x1080</span>
                    <span class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">speed</span> Latency: 45ms</span>
                    <span class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">browser_updated</span> Chrome v120.0</span>
                </div>
                <div class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    Connection Stable
                </div>
            </div>
        </main>
        <aside class="w-[420px] flex flex-col border-l border-slate-200 dark:border-slate-800 bg-white dark:bg-[#111318] shrink-0 h-full overflow-hidden">
            <div class="p-4 bg-slate-50 dark:bg-slate-900/30 border-b border-slate-200 dark:border-slate-800">
                <div class="flex flex-col gap-4">
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative shadow-md border border-slate-200 dark:border-slate-700">
                        <div class="absolute top-2 left-2 z-20 flex items-center gap-1.5 bg-black/60 backdrop-blur-md px-2 py-1 rounded border border-white/10">
                            <span class="material-symbols-outlined text-green-500" style="font-size: 12px;">videocam</span>
                            <span class="text-[10px] font-bold text-white uppercase tracking-wider">Live Webcam</span>
                        </div>
                        <div class="w-full h-full bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDX-oNZAwmplb8ZrkYY7xpbJoIyY3SJUDFNI_knQe-lwbOuLg7jDGUg7o_Ha-10PJnegK4vjoxqBmxL_T7PkmbUH1tUI0PsAC3DVp7kJT7tsSvllKYk3ZYf1IiaTMVrjbrmB-tpH7aqOd-RK0NMw2C6GfoF7g93XlAMryPdR-NBTz9K-iomZXo0eO1SCMIcG6_wM8-UEHsYGQ8GRq9CFhL6PeIF3k2aeIXJw0vByYlyPSuZPIgca9Y1MlKGsiYoQrPvDlQTJCjVVA");'></div>

                    </div>
                    <div class="flex justify-between items-start pt-1">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900 dark:text-white leading-tight">Alex Johnson</h2>
                            <div class="flex items-center gap-3 mt-1 text-xs text-slate-500 dark:text-slate-400">
                                <span class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">badge</span> ID: 88291022
                                </span>
                                <span class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">router</span> IP: 192.168.1.45
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded px-3 py-1.5 h-fit">
                            <span class="material-symbols-outlined text-slate-500 dark:text-slate-400" style="font-size: 18px;">timer</span>
                            <span class="text-sm font-mono font-bold text-slate-700 dark:text-slate-200">00:45:20</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex-1 flex flex-col min-h-0 bg-white dark:bg-[#111318]">
                <div class="px-5 py-3 bg-slate-50 dark:bg-[#151921] border-b border-slate-200 dark:border-slate-800 flex justify-between items-center shrink-0">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Activity Log</h3>
                    <span class="text-xs font-medium px-2 py-0.5 rounded bg-red-500/10 text-red-500">2 Critical</span>
                </div>
                <div class="overflow-y-auto p-4 space-y-3 custom-scrollbar flex-1">
                    <div class="flex gap-3 p-3 rounded-lg bg-red-50 dark:bg-red-500/5 border border-red-200 dark:border-red-500/20 group cursor-pointer hover:bg-red-100 dark:hover:bg-red-500/10 transition-colors">
                        <div class="mt-0.5 text-danger">
                            <span class="material-symbols-outlined" style="font-size: 20px;">person_alert</span>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-0.5">
                                <span class="text-sm font-bold text-red-700 dark:text-red-400">Multiple Faces Detected</span>
                                <span class="text-[10px] font-mono text-slate-400">10:12 AM</span>
                            </div>
                            <p class="text-xs text-slate-600 dark:text-slate-300 leading-snug">System detected a second person in the camera frame.</p>
                        </div>
                    </div>
                    <div class="flex gap-3 p-3 rounded-lg bg-orange-50 dark:bg-orange-500/5 border border-orange-200 dark:border-orange-500/20 group cursor-pointer hover:bg-orange-100 dark:hover:bg-orange-500/10 transition-colors">
                        <div class="mt-0.5 text-warning">
                            <span class="material-symbols-outlined" style="font-size: 20px;">visibility_off</span>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-0.5">
                                <span class="text-sm font-bold text-orange-700 dark:text-orange-400">Looking Away</span>
                                <span class="text-[10px] font-mono text-slate-400">10:05 AM</span>
                            </div>
                            <p class="text-xs text-slate-600 dark:text-slate-300 leading-snug">Student gaze diverted from screen for &gt; 15 seconds.</p>
                        </div>
                    </div>
                    <div class="flex gap-3 p-3 rounded-lg bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/50 group cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <div class="mt-0.5 text-slate-400">
                            <span class="material-symbols-outlined" style="font-size: 20px;">tab</span>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-0.5">
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Browser Focus Lost</span>
                                <span class="text-[10px] font-mono text-slate-400">09:45 AM</span>
                            </div>
                            <p class="text-xs text-slate-600 dark:text-slate-400 leading-snug">Mouse cursor left the exam window area.</p>
                        </div>
                    </div>
                    <div class="flex gap-3 p-3 rounded-lg bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/50 group cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <div class="mt-0.5 text-blue-400">
                            <span class="material-symbols-outlined" style="font-size: 20px;">login</span>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-0.5">
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Exam Started</span>
                                <span class="text-[10px] font-mono text-slate-400">09:30 AM</span>
                            </div>
                            <p class="text-xs text-slate-600 dark:text-slate-400 leading-snug">Student successfully authenticated and began session.</p>
                        </div>
                    </div>
                    <div class="flex gap-3 p-3 rounded-lg bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/50 group cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <div class="mt-0.5 text-slate-400">
                            <span class="material-symbols-outlined" style="font-size: 20px;">volume_up</span>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-0.5">
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Audio Spikes Detected</span>
                                <span class="text-[10px] font-mono text-slate-400">09:25 AM</span>
                            </div>
                            <p class="text-xs text-slate-600 dark:text-slate-400 leading-snug">Background noise levels exceeded threshold briefly.</p>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</body>

</html>