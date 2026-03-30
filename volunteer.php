<?php
$page_title = 'Volunteer Programs';
$page_desc  = 'Make a real difference in Sri Lanka — elephant conservation, turtle protection, marine research, teaching programs and more with Ceylon Adventure Volunteers.';
include 'includes/header.php';

$programs = [
  [
    'id'       => 'elephants',
    'title'    => 'Elephant Conservation',
    'tag'      => 'Wildlife',
    'img'      => 'images/elephants.png',
    'icon'     => 'fa-horse',
    'duration' => '2–8 weeks',
    'location' => 'Pinnawala & Udawalawe',
    'cost'     => 'From USD $750 / 2 weeks',
    'spots'    => '6 volunteers max per group',
    'desc'     => 'Work alongside experienced mahouts and wildlife veterinarians to care for Sri Lanka\'s endangered wild elephant population. Volunteers assist in feeding, bathing, health monitoring and habitat maintenance at our partner sanctuaries. You\'ll also help with anti-poaching awareness campaigns in surrounding communities.',
    'tasks'    => ['Daily elephant feeding and bathing', 'Health monitoring assistance', 'Habitat enrichment', 'Anti-poaching awareness', 'Data collection and research', 'Community education programs'],
    'incl'     => ['Airport transfers', 'Accommodation', 'Daily meals', 'Training and orientation', 'Project materials', 'Certificate of participation'],
    'color'    => 'green',
    'featured' => false,
  ],
  [
    'id'       => 'turtles',
    'title'    => 'Sea Turtle Conservation',
    'tag'      => 'Marine Conservation',
    'img'      => 'images/turtle.png',
    'icon'     => 'fa-water',
    'duration' => '1–4 weeks',
    'location' => 'Rekawa & Kosgoda Beach',
    'cost'     => 'From USD $550 / 1 week',
    'spots'    => '8 volunteers max per group',
    'desc'     => 'Sri Lanka is home to five of the world\'s seven sea turtle species, all of which are endangered. Join our dedicated beach teams for nightly patrols to monitor nesting sites, protect eggs from poachers, and release hatchlings safely into the ocean. This hands-on program is one of the most emotionally rewarding volunteering experiences available.',
    'tasks'    => ['Nightly beach patrols', 'Nest identification and tagging', 'Egg incubation monitoring', 'Hatchling release support', 'Turtle count surveys', 'Community outreach'],
    'incl'     => ['Airport transfers', 'Beachside accommodation', 'Daily meals', 'Snorkelling equipment', 'Training sessions', 'Conservation certificate'],
    'color'    => 'blue',
    'featured' => true,
  ],
  [
    'id'       => 'marine',
    'title'    => 'Whale & Dolphin Research',
    'tag'      => 'Marine Research',
    'img'      => 'images/whale.png',
    'icon'     => 'fa-fish',
    'duration' => '2–6 weeks',
    'location' => 'Mirissa, Southern Coast',
    'cost'     => 'From USD $850 / 2 weeks',
    'spots'    => '5 volunteers max per trip',
    'desc'     => 'Sri Lanka\'s southern waters are among the best on Earth to see blue whales, sperm whales and spinner dolphins in their natural habitat. Assist our marine biology team aboard a research vessel, recording sightings, collecting acoustic data, photo-identifying individuals and monitoring cetacean health. Your data directly contributes to international conservation databases.',
    'tasks'    => ['Daily marine survey boat work', 'Photo-ID cataloguing', 'Bioacoustic data collection', 'GPS tracking inputs', 'Marine litter surveys', 'Report writing and data entry'],
    'incl'     => ['Airport transfers', 'Coastal accommodation', 'Daily meals', 'Boat trips & equipment', 'Research training', 'Scientific report contribution'],
    'color'    => 'cyan',
    'featured' => false,
  ],
  [
    'id'       => 'teaching',
    'title'    => 'Teaching & Education',
    'tag'      => 'Education',
    'img'      => 'images/tea.png',
    'icon'     => 'fa-chalkboard-teacher',
    'duration' => '4–12 weeks',
    'location' => 'Multiple Rural Sites',
    'cost'     => 'From USD $650 / 4 weeks',
    'spots'    => '10 volunteers max per group',
    'desc'     => 'Education unlocks opportunity. Volunteer teachers in rural Sri Lanka give children access to skills that can transform their futures. You don\'t need a teaching qualification — just enthusiasm, patience and a desire to connect across cultures. Teach English, science, arts, sports and basic computer skills while experiencing authentic Sri Lankan village life.',
    'tasks'    => ['English language classes', 'Science & maths support', 'Computer skills sessions', 'Arts and sports activities', 'School garden projects', 'Community teacher training'],
    'incl'     => ['Airport transfers', 'Homestay accommodation', 'Daily meals with host family', 'Teaching materials', 'Cultural orientation', 'Language lessons'],
    'color'    => 'amber',
    'featured' => false,
  ],
  [
    'id'       => 'community',
    'title'    => 'Community Development',
    'tag'      => 'Community',
    'img'      => 'images/kandy.png',
    'icon'     => 'fa-home',
    'duration' => '2–10 weeks',
    'location' => 'Rural Villages, Central SL',
    'cost'     => 'From USD $600 / 2 weeks',
    'spots'    => '12 volunteers max per group',
    'desc'     => 'Help build schools, health centres, community facilities and women\'s empowerment programs in rural Sri Lanka. This highly flexible program suits volunteers with a wide range of skills — from builders and engineers to social workers and business mentors. Every project is community-led, ensuring the impact is sustainable and genuinely needed.',
    'tasks'    => ['Construction and renovation', 'Water and sanitation projects', 'Women\'s skills workshops', 'Microfinance assistance', 'Health awareness campaigns', 'Agricultural projects'],
    'incl'     => ['Airport transfers', 'Village accommodation', 'Daily meals', 'Tools and materials', 'Project coordinator', 'Impact report on completion'],
    'color'    => 'orange',
    'featured' => false,
  ],
];

$color_classes = [
  'green' => ['bg-green-500/20',  'text-green-400',  'border-green-500/40'],
  'blue'  => ['bg-blue-500/20',   'text-blue-400',   'border-blue-500/40'],
  'cyan'  => ['bg-cyan-500/20',   'text-cyan-400',   'border-cyan-500/40'],
  'amber' => ['bg-amber-500/20',  'text-amber-400',  'border-amber-500/40'],
  'orange'=> ['bg-orange-500/20', 'text-orange-400', 'border-orange-500/40'],
];
?>

<!-- Page Hero -->
<div class="relative pt-36 pb-20 overflow-hidden" id="volunteer-hero">
  <div class="absolute inset-0">
    <img src="images/turtle.png" alt="Turtle conservation Sri Lanka" class="w-full h-full object-cover" />
    <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/60 to-secondary-dark"></div>
  </div>
  <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
    <div class="inline-block bg-primary/30 backdrop-blur text-primary text-xs font-semibold uppercase tracking-widest px-4 py-2 rounded-full mb-4 border border-primary/30">Make a Difference</div>
    <h1 class="text-5xl md:text-6xl font-black text-white mb-4">Volunteer in Sri Lanka</h1>
    <p class="text-gray-300 text-lg max-w-2xl mx-auto">Choose your cause, set your timeline and join us in creating lasting positive change across Sri Lanka's most precious ecosystems and communities.</p>
  </div>
</div>

<!-- Why Volunteer Section -->
<section class="py-16 bg-secondary-dark" id="why-volunteer">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid md:grid-cols-3 gap-6">
      <?php
      $why = [
        ['fa-heart', 'Real Impact',    'Your work directly benefits wildlife and communities — not just a feel-good checkbox. Every hour counts.'],
        ['fa-users', 'Small Groups',   'We keep groups small (max 12) to ensure authentic, deeply personal volunteering experiences.'],
        ['fa-star',  'Expert Support', 'Our in-country coordinators are on-hand 24/7, so you can focus entirely on making a difference.'],
      ];
      foreach ($why as $w):
      ?>
      <div class="bg-secondary-light border border-white/10 rounded-2xl p-7 text-center hover:border-primary/50 transition-all duration-300 hover:-translate-y-1" data-aos="fade-up">
        <div class="w-14 h-14 bg-primary/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
          <i class="fas <?php echo $w[0]; ?> text-primary text-xl"></i>
        </div>
        <h3 class="text-white font-bold mb-2"><?php echo $w[1]; ?></h3>
        <p class="text-gray-400 text-sm leading-relaxed"><?php echo $w[2]; ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Program Cards -->
<section class="py-16 bg-secondary-dark" id="programs-list">
  <div class="max-w-7xl mx-auto px-6 space-y-16">
    <?php foreach ($programs as $index => $prog):
      $cc = $color_classes[$prog['color']];
    ?>
    <div id="<?php echo $prog['id']; ?>" class="scroll-mt-32 grid lg:grid-cols-2 gap-12 items-start <?php echo $index % 2 !== 0 ? 'lg:grid-flow-dense' : ''; ?>"
         data-aos="fade-up">

      <!-- Image Column -->
      <div class="relative <?php echo $index % 2 !== 0 ? 'lg:col-start-2' : ''; ?>">
        <div class="rounded-3xl overflow-hidden shadow-2xl">
          <img src="<?php echo $prog['img']; ?>" alt="<?php echo $prog['title']; ?>"
               class="w-full h-72 object-cover hover:scale-105 transition-transform duration-700" />
        </div>
        <?php if ($prog['featured']): ?>
        <div class="absolute top-4 left-4 bg-primary text-white text-xs font-bold px-4 py-2 rounded-full shadow-lg">
          ⭐ Most Popular
        </div>
        <?php endif; ?>

        <!-- Quick Info Card -->
        <div class="mt-4 bg-secondary-light border border-white/10 rounded-2xl p-5 grid grid-cols-2 gap-4">
          <div>
            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">Duration</div>
            <div class="text-white font-semibold text-sm"><?php echo $prog['duration']; ?></div>
          </div>
          <div>
            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">Location</div>
            <div class="text-white font-semibold text-sm"><?php echo $prog['location']; ?></div>
          </div>
          <div>
            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">Starting From</div>
            <div class="text-primary font-bold text-sm"><?php echo $prog['cost']; ?></div>
          </div>
          <div>
            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">Group Size</div>
            <div class="text-white font-semibold text-sm"><?php echo $prog['spots']; ?></div>
          </div>
        </div>
      </div>

      <!-- Text Column -->
      <div class="<?php echo $index % 2 !== 0 ? 'lg:col-start-1 lg:row-start-1' : ''; ?>">
        <div class="flex items-center gap-3 mb-4">
          <div class="w-10 h-10 <?php echo $cc[0]; ?> rounded-xl flex items-center justify-center">
            <i class="fas <?php echo $prog['icon']; ?> <?php echo $cc[1]; ?>"></i>
          </div>
          <span class="<?php echo $cc[0]; ?> <?php echo $cc[1]; ?> text-xs font-semibold px-3 py-1 rounded-full border <?php echo $cc[2]; ?>"><?php echo $prog['tag']; ?></span>
        </div>
        <h2 class="text-3xl md:text-4xl font-black text-white mb-4"><?php echo $prog['title']; ?></h2>
        <p class="text-gray-400 leading-relaxed mb-6"><?php echo $prog['desc']; ?></p>

        <!-- Tasks & Includes grid -->
        <div class="grid md:grid-cols-2 gap-6 mb-6">
          <div>
            <h4 class="text-white font-semibold text-sm mb-3 flex items-center gap-2">
              <i class="fas fa-tasks text-primary"></i> What You'll Do
            </h4>
            <ul class="space-y-2">
              <?php foreach ($prog['tasks'] as $task): ?>
              <li class="flex items-start gap-2 text-gray-400 text-sm">
                <i class="fas fa-check-circle text-primary mt-0.5 text-xs"></i> <?php echo $task; ?>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div>
            <h4 class="text-white font-semibold text-sm mb-3 flex items-center gap-2">
              <i class="fas fa-check-double text-primary"></i> What's Included
            </h4>
            <ul class="space-y-2">
              <?php foreach ($prog['incl'] as $incl): ?>
              <li class="flex items-start gap-2 text-gray-400 text-sm">
                <i class="fas fa-check-circle text-primary mt-0.5 text-xs"></i> <?php echo $incl; ?>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>

        <a href="contact.php?program=<?php echo $prog['id']; ?>" id="vol-<?php echo $prog['id']; ?>-apply-btn"
           class="inline-flex items-center gap-2 bg-primary hover:bg-primary-dark text-white font-semibold px-7 py-3.5 rounded-full transition-all duration-300 hover:shadow-xl hover:shadow-primary/30 hover:-translate-y-0.5">
          Apply for This Program <i class="fas fa-arrow-right"></i>
        </a>
      </div>
    </div>

    <?php if ($index < count($programs) - 1): ?>
    <div class="border-t border-white/10"></div>
    <?php endif; ?>
    <?php endforeach; ?>
  </div>
</section>

<!-- CTA Strip -->
<section class="py-20 bg-gradient-to-r from-primary-dark to-primary" id="vol-cta">
  <div class="max-w-3xl mx-auto px-6 text-center" data-aos="fade-up">
    <h2 class="text-4xl font-black text-white mb-4">Not Sure Which Program Is Right for You?</h2>
    <p class="text-white/80 text-lg mb-8">Our volunteer coordinators will help you find your perfect match. We'll match your skills, interests and timeframe to the most impactful program.</p>
    <a href="contact.php" id="vol-cta-contact-btn"
       class="inline-flex items-center gap-2 bg-white text-primary font-bold px-9 py-4 rounded-full text-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
      Talk to Our Team <i class="fas fa-comment-dots"></i>
    </a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
