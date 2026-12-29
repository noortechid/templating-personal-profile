    <!-- =================================
         NAVBAR
    ================================== -->

    <header class="fixed top-0 left-0 right-0 z-50 pt-4">
        <div class="site-container">

            <nav class="glass-nav rounded-2xl px-5 md:px-7 py-3 flex items-center justify-between">

                <a href="#home" class="flex items-center gap-2">
                      <img src="/assets/img/profile.jpeg" class="rounded-xl w-9 h-9 rounded-xl bg-[#f3dce8] flex items-center justify-center text-[#a86c8c] font-black text-lg" width="" height="" alt="">

                    <span class="font-black tracking-tight text-lg">
                        <?= $escape($profile['brand_name']) ?><span class="text-[#df91b8]"> ||  نور</span>
                    </span>
                </a>

                <!-- Desktop navigation -->
                <div class="hidden md:flex items-center gap-7 text-xs font-extrabold text-[#94768b]">

                    <a href="#home" class="hover:text-[#d88ab5] transition">Home</a>
                    <a href="#about" class="hover:text-[#d88ab5] transition">About</a>
                    <a href="#skills" class="hover:text-[#d88ab5] transition">Skills</a>
                    <a href="#projects" class="hover:text-[#d88ab5] transition">Projects</a>
                    <a href="#experience" class="hover:text-[#d88ab5] transition">Experience</a>

                </div>

                <div class="hidden md:block">
                    <a href="#contact" class="soft-button primary-button">
                        Let's Talk ↗
                    </a>
                </div>

    </header>
