<?php
$skillGroups = [
    'backend' => [
        'title' => 'Backend Development',
        'description' => 'Application logic, server-side development, and database operations.',
        'icon' => '⌘',
    ],
    'frontend' => [
        'title' => 'Frontend Development',
        'description' => 'Responsive interfaces and modern web presentation.',
        'icon' => '◇',
    ],
    'tools' => [
        'title' => 'Tools & Environment',
        'description' => 'Development environment, version control, and operating systems.',
        'icon' => '⚙',
    ],
];

$groupedSkills = [];

foreach ($skills as $skill) {
    $groupedSkills[$skill['category']][] = $skill;
}
?>

<!-- =================================
     SKILLS
================================== -->

<section id="skills" class="section-space">

    <div class="site-container">

        <div class="max-w-xl mb-12 reveal">
            <p class="eyebrow">02 — Technical Skills</p>

            <h2 class="section-heading mt-5">
                Technologies I<br>
                <span class="gradient-text">work with.</span>
            </h2>

            <p class="section-description mt-5">
                Tools and technologies I use while exploring
                and building software applications.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-5">

            <?php foreach ($skillGroups as $category => $group): ?>

                <div class="soft-card p-7 reveal">

                    <div class="w-12 h-12 rounded-2xl bg-[#f2dce8] flex items-center justify-center text-2xl">
                        <?= $escape($group['icon']) ?>
                    </div>

                    <h3 class="text-xl font-black mt-5">
                        <?= $escape($group['title']) ?>
                    </h3>

                    <p class="text-xs text-[#997d91] mt-2 leading-6">
                        <?= $escape($group['description']) ?>
                    </p>

                    <div class="flex flex-wrap gap-2 mt-5">

                        <?php foreach ($groupedSkills[$category] ?? [] as $skill): ?>

                            <span class="skill-tag">
                                <?= $escape($skill['name']) ?>
                            </span>

                        <?php endforeach; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>
