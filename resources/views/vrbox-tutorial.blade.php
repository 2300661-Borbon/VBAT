<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VBaT - VR Box Tutorial</title>
    <link rel="icon" type="image/png" href="{{ asset('images/VBAT-LOGOO1.png') }}?v=2">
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
                    HOW TO MAKE A HOMEMADE VR BOX
                </h1>
            </div>

            <!-- TUTORIAL VIDEO -->
            <section class="px-6 py-10 flex flex-col items-center">
                <p class="text-center max-w-2xl mb-6 text-[#48352b]">
                    Follow this video to build your own VR box so you can experience the VBaT scenes.
                    Click the video to watch it fullscreen with sound. Credits to Creative fest for the tutorial video.
                </p>

                <div class="w-full max-w-4xl rounded-xl overflow-hidden shadow-xl border-4 border-[#48352b] bg-black">
                    <video
                        class="vr-video w-full h-auto cursor-pointer block"
                        src="{{ asset('images/VR_Box.mp4') }}"
                        autoplay
                        muted
                        loop
                        playsinline
                        preload="auto">
                        Your browser does not support the video tag.
                    </video>
                </div>

                <p class="mt-4 text-sm text-[#6b5848] italic">
                    Click the video for fullscreen and sound. Click again to exit.
                </p>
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