<?php
$formatExperiencePeriod = function (array $experience): string {
    $start = !empty($experience['start_date'])
        ? strtotime($experience['start_date'])
        : false;

    $end = !empty($experience['end_date'])
        ? strtotime($experience['end_date'])
        : false;

    if (!$start) {
        return 'DATE NOT SPECIFIED';
    }

    $startYear = date('Y', $start);

    if (!empty($experience['is_current'])) {
        return strtoupper(date('F Y', $start)) . ' — PRESENT';
    }

    if (!$end) {
        return $startYear;
    }

    $endYear = date('Y', $end);

    // Pendidikan atau pengalaman lintas tahun.
    if ($startYear !== $endYear) {
        return $startYear . ' — ' . $endYear;
    }

    return strtoupper(date('F Y', $start)) . ' — ' . strtoupper(date('F Y', $end));
};

$formatAchievementDate = function (?string $date): string {
    if (empty($date)) {
        return 'ACHIEVEMENT';
    }

    return strtoupper(date('F Y', strtotime($date)));
};
?>

<!-- =================================
     EXPERIENCE
================================== -->

<section id="experience" class="section-space">

    <div class="site-container">

        <div class="max-w-xl mb-14 reveal">
            <p class="eyebrow">04 — My Journey</p>

            <h2 class="section-heading mt-5">
                Experience &<br>
                <span class="gradient-text">achievements.</span>
            </h2>
        </div>

        <div class="grid md:grid-cols-2 gap-14">

            <!-- Experience -->
            <div class="reveal">

                <h3 class="text-xl font-black mb-8">
                    Experience & Education
                </h3>

                <div class="timeline-line ml-2 pl-7 space-y-10">

                    <?php foreach ($experiences as $experience): ?>

                        <div class="relative">

                            <span class="timeline-dot"></span>

                            <p class="text-xs font-black tracking-widest text-[#c084a4]">
                                <?= $escape($formatExperiencePeriod($experience)) ?>
                            </p>

                            <h4 class="font-black text-lg mt-2">
                                <?= $escape($experience['position']) ?>
                            </h4>

                            <p class="text-sm font-bold text-[#a77b95] mt-1">
                                <?= $escape($experience['organization']) ?>
                            </p>

                            <?php if (!empty($experience['description'])): ?>
                                <p class="section-description text-sm mt-3">
                                    <?= $escape($experience['description']) ?>
                                </p>
                            <?php endif; ?>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>


            <!-- Achievements -->
            <div class="reveal">

                <h3 class="text-xl font-black mb-8">
                    Achievements
                </h3>

                <div class="space-y-5">

                    <?php foreach ($achievements as $achievement): ?>

                        <div class="soft-card p-6">

                            <div class="flex items-start gap-4">

                                <div class="w-12 h-12 rounded-xl bg-[#f1dce8] flex items-center justify-center text-2xl shrink-0">
                                    🏆
                                </div>

                                <div>

                                    <p class="text-[10px] font-black tracking-widest text-[#c084a4]">
                                        <?= $escape($formatAchievementDate($achievement['achieved_at'])) ?>
                                    </p>

                                    <h4 class="font-black mt-1">
                                        <?= $escape($achievement['title']) ?>
                                    </h4>

                                    <?php if (!empty($achievement['issuer'])): ?>
                                        <p class="text-xs font-bold text-[#a77b95] mt-1">
                                            <?= $escape($achievement['issuer']) ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($achievement['description'])): ?>
                                        <p class="section-description text-sm mt-2">
                                            <?= $escape($achievement['description']) ?>
                                        </p>
                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </div>

</section>
