        <!-- =================================
             ABOUT
        ================================== -->

        <section id="about" class="section-space bg-white/40 border-y border-[#e8d5df]/60">

            <div class="site-container">

                <div class="grid md:grid-cols-[.7fr_1.3fr] gap-12">

                    <div class="reveal">
                        <p class="eyebrow">01 — About Me</p>

                        <h2 class="section-heading mt-5">
                            A little about<br>
                            <span class="gradient-text">my journey.</span>
                        </h2>
                    </div>

                    <div class="reveal">

                        <?php foreach ($profile['about_content'] as $index => $item): ?>

                            <?php if ($item['type'] === 'heading'): ?>

                                <p class="text-xl md:text-2xl font-extrabold leading-relaxed text-[#79566d]">
                                    <?= $escape($item['content']) ?>
                                </p>

                            <?php elseif ($item['type'] === 'paragraph'): ?>

                                <p class="section-description mt-4">
                                    <?= $escape($item['content']) ?>
                                </p>

                            <?php endif; ?>

                        <?php endforeach; ?>
                       
                        <div class="grid grid-cols-2 gap-4 mt-9">
                        </div>

                    </div>

                </div>

            </div>

        </section>
