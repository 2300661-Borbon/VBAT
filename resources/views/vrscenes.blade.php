<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VBaT VR Scenes</title>
    <link rel="icon" type="image/png" href="{{ asset('images/VBAT-LOGOO1.png') }}?v=2">
    <!-- GOOGLE MATERIAL ICONS STYLESHEET -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=head_mounted_device,quiz,timeline,play_lesson" />

    @vite(['resources/css/landing_page.css', 'resources/css/user_dashboard.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#f5ebd9] min-h-screen relative text-[#2b1f19] font-body">
    <div class="flex min-h-screen">
        <!-- LEFT SIDEBAR NAVIGATION -->
        <aside class="sidebar-container">
            <div class="mb-10 px-4 text-center">
                <img src="{{ asset('images/VBaT v2.png') }}" alt="VBaT Logo" class="h-25 w-auto object-contain mx-auto mb-2">
            </div>
            <nav class="w-full flex flex-col gap-3 px-4">
                <a href="{{ route('user.dashboard') }}#timeline" class="nav-link-secondary">
                    <span class="material-symbols-outlined text-[24px]">timeline</span>
                    <span>Timeline</span>
                </a>
                <hr class="border-[#c4b5a0] mx-2 my-1">
                <a href="{{ route('user.dashboard') }}#quiz" class="nav-link-secondary">
                    <span class="material-symbols-outlined text-[24px]">quiz</span>
                    <span>Quiz</span>
                </a>
                <hr class="border-[#c4b5a0] mx-2 my-1">
                <a href="{{ route('vrscenes') }}" class="nav-link-secondary">
                    <span class="material-symbols-outlined text-[24px]">head_mounted_device</span>
                    <span>VR Scenes</span>
                </a>
                <hr class="border-[#c4b5a0] mx-2 my-1">
                <a href="{{ route('vrbox-tutorial') }}" class="nav-link-secondary">
                    <span class="material-symbols-outlined text-[24px]">play_lesson</span>
                    <span>Tutorial</span>
                </a>
                <hr class="border-[#c4b5a0] mx-2 my-1">
            </nav>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="main-content-area w-full">
            <!-- TOP HEADER BAR -->
            <header class="bg-[#48352b] text-[#ebdcd0] px-8 py-3 flex justify-between items-center shadow-md sticky top-0 z-40">
                <p class="text-sm">
                    Welcome to VBAT, {{ Auth::user()->name ?? 'User' }}!
                </p>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="btn-primary py-1.5 px-4 text-xs tracking-wider cursor-pointer">
                        Logout &rarr;
                    </button>
                </form>
            </header>

            <!-- BANNER TITLE -->
            <div class="bg-[#3b2b23] text-center py-3 border-b border-[#2b1f19]">
                <h1 class="text-xl md:text-2xl tracking-widest text-[#ebdcd0] uppercase font-bold">
                    BATANGAS HISTORY & CULTURE VR SCENES
                </h1>
            </div>

            <!-- VR SCENES: ONE COLUMN, 3 VIDEOS -->
            <section id="vr-scenes" class="px-6 py-10">
                <div class="max-w-4xl mx-auto flex flex-col gap-10">

                    @php
                        $scenes = [
                            ['title' => 'Ang Trinsera (The Trench)', 'desc' => 'This VR scene recreates the early stage of General Miguel Malvar’s resistance against American forces in Batangas during the Philippine-American War in January 1900. Players experience the challenges faced by Filipino soldiers as they attempt to defend their trench using bolt-action rifles against the advancing American troops. Through interactive rifle loading and shooting, players experience the difficulties of conventional warfare against a more powerful enemy. The scene also features nearby artillery explosions, weapon malfunctions, and intense battlefield sounds to create a sense of fear and pressure. It concludes with an officer ordering the soldiers to retreat, allowing players to experience the difficult transition from conventional fighting to survival in the jungle.', 'src' => asset('images/ang-trinsera.mp4')],
                            ['title' => 'Ang Tambangan (The Ambush)', 'desc' => 'This VR scene showcases General Miguel Malvar’s shift to guerrilla warfare after the Filipino forces experienced defeat in conventional battles. Players take the role of Filipino guerrilla fighters assigned to a small ambush team hidden within the dense jungles of Batangas. They must first use wire cutters to sabotage American communication lines before preparing an ambush along a dirt road. Through interactive actions, players pull a rope to drop a bamboo barricade, launch a surprise attack, and quickly escape through the surrounding forest. This scene highlights the strategic use of surprise, sabotage, mobility, and knowledge of the environment in the Filipino resistance against American forces.', 'src' => asset('images/ang-tambangan.mp4')],
                            ['title' => 'Sublian in Batangas', 'desc' => 'The Sublian in Batangas VR experience allows users to explore and appreciate one of the province’s traditional cultural performances through a virtual reality environment. As shown in the VR scene, users are transported to a virtual outdoor performance area where traditional dancers perform the Sublian in front of an audience. The environment features virtual representations of dancers wearing traditional Filipino clothing, a stage, and a large screen displaying an actual Sublian performance. Through the VR headset, users can experience the cultural presentation from an immersive, audience-like perspective. This project aims to promote awareness and appreciation of Batangas’ cultural heritage by introducing its traditional dances and performances through modern virtual reality technology.', 'src' => asset('images/sublian.mp4')],
                        ];
                    @endphp

                    @foreach ($scenes as $scene)
                        <article class="bg-[#fffaf0] border border-[#c4b5a0] rounded-lg shadow-md overflow-hidden">
                            <div class="aspect-video bg-black">
                                <video class="vr-video w-full h-full cursor-pointer"
                                       autoplay muted loop playsinline preload="auto">
                                    <source src="{{ $scene['src'] }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                            <div class="p-5">
                                <h2 class="text-lg font-bold uppercase tracking-wider text-[#48352b]">
                                    {{ $scene['title'] }}
                                </h2>
                                <p class="text-sm mt-1 text-[#2b1f19] text-justify">{{ $scene['desc'] }}</p>
                            </div>
                        </article>
                    @endforeach

                </div>
            </section>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const videos = document.querySelectorAll('.vr-video');

            // Keep all videos playing silently
            videos.forEach(v => {
                v.muted = true;
                v.play().catch(() => {});
            });

            // Click: unmute + fullscreen (click again to exit)
            videos.forEach(video => {
                video.addEventListener('click', () => {
                    if (document.fullscreenElement === video ||
                        document.webkitFullscreenElement === video) {
                        (document.exitFullscreen || document.webkitExitFullscreen).call(document);
                        return;
                    }

                    video.muted = false;
                    video.volume = 1;
                    video.play().catch(() => {});

                    const enterFs = video.requestFullscreen
                        || video.webkitRequestFullscreen
                        || video.webkitEnterFullscreen; // iOS Safari
                    if (enterFs) enterFs.call(video);
                });
            });

            // On leaving fullscreen: mute again and keep playing
            const onFsChange = () => {
                if (!document.fullscreenElement && !document.webkitFullscreenElement) {
                    videos.forEach(v => {
                        v.muted = true;
                        v.play().catch(() => {});
                    });
                }
            };
            document.addEventListener('fullscreenchange', onFsChange);
            document.addEventListener('webkitfullscreenchange', onFsChange);
        });
    </script>
</body>
</html>