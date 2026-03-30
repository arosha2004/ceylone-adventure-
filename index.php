<?php
$page_title = 'Home';
$page_desc  = 'Ceylon Adventure Volunteers — discover Sri Lanka through meaningful travel and volunteering. Ancient temples, lush jungles, pristine beaches — make a real difference.';
include 'includes/header.php';
?>

<!-- ===== HERO ===== -->
<section class="relative h-screen min-h-[640px] w-full overflow-hidden flex items-center justify-center" id="hero">
  <!-- Background Image -->
  <div class="absolute inset-0">
    <img src="images/hero.png"
         alt="Sigiriya Rock Fortress Sri Lanka"
         class="w-full h-full object-cover animate-kenburns" />
    <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/80"></div>
  </div>

  <!-- Content -->
  <div class="relative z-10 text-center px-6 max-w-4xl mx-auto" data-aos="fade-up">
    <!-- Badge -->
    <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur border border-white/20 text-white text-sm font-medium px-4 py-2 rounded-full mb-6" id="hero-badge">
      🇱🇰 &nbsp;Sri Lanka's Premier Volunteer Travel Experience
    </div>

    <!-- Heading -->
    <h1 class="text-5xl md:text-7xl font-black uppercase text-white leading-tight mb-4">
      PIONEERS IN<br />
      <span class="text-primary">IMPACTFUL TRAVEL</span>
    </h1>

    <p class="text-lg md:text-xl text-gray-200 max-w-2xl mx-auto leading-relaxed mb-10">
      Immersive volunteer adventures across Sri Lanka's most breathtaking destinations — making a real difference while discovering paradise.
    </p>

    <!-- Stats Row -->
    <div class="flex flex-wrap justify-center gap-0 mb-10">
      <div class="px-8 py-3 border-r border-white/20 last:border-0">
        <div class="text-2xl font-bold text-primary">500+</div>
        <div class="text-xs text-gray-300 uppercase tracking-wider">Volunteers Placed</div>
      </div>
      <div class="px-8 py-3 border-r border-white/20 last:border-0">
        <div class="text-2xl font-bold text-primary">25+</div>
        <div class="text-xs text-gray-300 uppercase tracking-wider">Destinations</div>
      </div>
      <div class="px-8 py-3">
        <div class="text-2xl font-bold text-primary">10+</div>
        <div class="text-xs text-gray-300 uppercase tracking-wider">Years Experience</div>
      </div>
    </div>

    <!-- CTA Buttons -->
    <div class="flex flex-wrap justify-center gap-4">
      <a href="destinations.php" id="hero-explore-btn"
         class="bg-primary hover:bg-primary-dark text-white font-semibold px-8 py-3.5 rounded-full transition-all duration-300 hover:shadow-xl hover:shadow-primary/40 hover:-translate-y-1 flex items-center gap-2">
        <i class="fas fa-map-marked-alt"></i> Explore Destinations
      </a>
      <a href="volunteer.php" id="hero-volunteer-btn"
         class="bg-white/10 hover:bg-white/20 backdrop-blur border border-white/30 text-white font-semibold px-8 py-3.5 rounded-full transition-all duration-300 hover:-translate-y-1 flex items-center gap-2">
        <i class="fas fa-hands-helping"></i> Volunteer Programs
      </a>
    </div>
  </div>

  <!-- Scroll Indicator -->
  <a href="#about" id="hero-scroll-btn"
     class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-white/60 hover:text-white text-xs tracking-widest uppercase transition-colors">
    <span>Scroll</span>
    <i class="fas fa-chevron-down bounce text-base text-primary"></i>
  </a>
</section>

<!-- ===== INTRO STRIP ===== -->
<section class="bg-secondary-light border-y border-white/10 py-8" id="intro-strip">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
      <?php
      $intro_items = [
        ['fa-leaf',            'Eco-Friendly',       'Sustainable practices protecting Sri Lanka\'s natural wonders'],
        ['fa-hands-helping',   'Community Impact',   'Every journey directly supports local communities'],
        ['fa-shield-alt',      'Safe & Guided',      'Expert local guides for unforgettable, safe experiences'],
        ['fa-globe-asia',      'Cultural Exchange',  'Authentic connections with Sri Lankan families'],
      ];
      foreach ($intro_items as $item):
      ?>
      <div class="flex items-start gap-4 p-4">
        <div class="w-10 h-10 bg-primary/20 rounded-xl flex items-center justify-center flex-shrink-0">
          <i class="fas <?php echo $item[0]; ?> text-primary text-sm"></i>
        </div>
        <div>
          <div class="font-semibold text-white text-sm mb-1"><?php echo $item[1]; ?></div>
          <div class="text-gray-400 text-xs leading-relaxed"><?php echo $item[2]; ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== ABOUT SECTION ===== -->
<section class="py-24 bg-secondary-dark" id="about">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-center">

      <!-- Text -->
      <div data-aos="fade-up">
        <div class="inline-block bg-primary/20 text-primary text-xs font-semibold uppercase tracking-widest px-4 py-2 rounded-full mb-4">Our Story</div>
        <h2 class="text-4xl md:text-5xl font-black text-white mb-6 leading-tight">
          Where Adventure<br />Meets <em class="text-primary font-display not-italic">Purpose</em>
        </h2>
        <p class="text-gray-400 leading-relaxed mb-4">
          Ceylon Adventure Volunteers was founded with a single vision: to create travel experiences that <strong class="text-white">give back</strong>. We believe the most meaningful journeys are those that transform both the traveller and the destination.
        </p>
        <p class="text-gray-400 leading-relaxed mb-8">
          From the misty highlands of Ella to the ancient fortresses of Sigiriya, we bridge the gap between exploration and conservation — connecting passionate volunteers with communities and wildlife that need them most.
        </p>

        <div class="space-y-3 mb-8">
          <?php
          $highlights = [
            'Vetted & transparent volunteer programs',
            'All-inclusive packages from arrival to departure',
            'Small groups for authentic, personal experiences',
            '24/7 in-country support team',
          ];
          foreach ($highlights as $h):
          ?>
          <div class="flex items-center gap-3">
            <i class="fas fa-check-circle text-primary"></i>
            <span class="text-gray-300 text-sm"><?php echo $h; ?></span>
          </div>
          <?php endforeach; ?>
        </div>

        <a href="about.php" id="about-learn-btn"
           class="inline-flex items-center gap-2 bg-primary hover:bg-primary-dark text-white font-semibold px-7 py-3 rounded-full transition-all duration-300 hover:shadow-lg hover:shadow-primary/30 hover:-translate-y-0.5">
          Learn More About Us <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <!-- Visual -->
      <div class="relative" data-aos="fade-up">
        <div class="rounded-3xl overflow-hidden shadow-2xl">
          <img src="images/elephants.png" alt="Elephant sanctuary volunteering Sri Lanka"
               class="w-full h-96 object-cover hover:scale-105 transition-transform duration-700" />
        </div>
        <!-- Badge floating -->
        <div class="absolute -bottom-5 -left-5 bg-secondary-light border border-white/10 rounded-2xl px-5 py-4 flex items-center gap-3 shadow-xl">
          <div class="w-12 h-12 bg-primary/20 rounded-xl flex items-center justify-center">
            <i class="fas fa-award text-primary text-xl"></i>
          </div>
          <div>
            <div class="text-white font-bold text-sm">#1 Rated</div>
            <div class="text-gray-400 text-xs">Volunteer Program<br/>Sri Lanka 2024</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== DESTINATIONS ===== -->
<section class="py-24 bg-secondary-light" id="destinations">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-14" data-aos="fade-up">
      <div class="inline-block bg-primary/20 text-primary text-xs font-semibold uppercase tracking-widest px-4 py-2 rounded-full mb-4">Explore</div>
      <h2 class="text-4xl md:text-5xl font-black text-white mb-4">Iconic Destinations</h2>
      <p class="text-gray-400 max-w-2xl mx-auto">From ancient kingdoms to pristine coastlines — discover Sri Lanka's most breathtaking places</p>
    </div>

    <!-- Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="destinations-grid">
      <?php
      $destinations = [
        ['Sigiriya',      'images/hero.png',    'sigiriya',  'UNESCO World Heritage', 'The ancient rock fortress rising 200m above the jungle, adorned with stunning frescoes and royal gardens', 'lg:col-span-2 lg:row-span-2'],
        ['Kandy',         'images/kandy.png',   'kandy',     'Cultural Capital',      'Sacred city of the Temple of the Tooth Relic, vibrant Kandyan culture and misty highland scenery', ''],
        ['Galle Fort',    'images/galle.png',   'galle',     'Colonial Heritage',     'A 17th-century Dutch colonial fortification where history meets the Indian Ocean', ''],
        ['Ella',          'images/ella.png',    'ella',      'Hill Country',          'Mist-wrapped mountains, the iconic Nine Arch Bridge and cascading waterfalls in the tea highlands', ''],
        ['Mirissa',       'images/whale.png',   'mirissa',   'Marine Life',           'World-class whale watching, golden beaches and vibrant coral reefs on the southern coast', ''],
        ['Nuwara Eliya',  'images/tea.png',     'nuwara',    'Highland Experience',   'Rolling emerald tea estates, colonial charm and the iconic tea picking experience', ''],
      ];
      foreach ($destinations as $index => $dest):
      $imgH = ($index === 0) ? 'h-full min-h-[460px]' : 'h-56';
      ?>
      <div class="<?php echo $dest[5]; ?> group relative rounded-2xl overflow-hidden cursor-pointer dest-card" data-aos="fade-up" data-delay="<?php echo $index * 80; ?>">
        <img src="<?php echo $dest[1]; ?>" alt="<?php echo $dest[0]; ?>"
             class="w-full <?php echo $imgH; ?> object-cover transition-transform duration-700" />
        <!-- Overlay -->
        <div class="dest-overlay absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-400 flex flex-col justify-end p-6">
          <span class="inline-block bg-primary text-white text-xs font-semibold px-3 py-1 rounded-full mb-2 w-fit"><?php echo $dest[3]; ?></span>
          <h3 class="text-2xl font-bold text-white mb-2"><?php echo $dest[0]; ?></h3>
          <p class="text-gray-300 text-sm leading-relaxed mb-4"><?php echo $dest[4]; ?></p>
          <a href="destinations.php#<?php echo $dest[2]; ?>" id="dest-<?php echo $dest[2]; ?>-btn"
             class="inline-flex items-center gap-2 text-primary text-sm font-semibold hover:gap-3 transition-all">
            Explore <i class="fas fa-arrow-right"></i>
          </a>
        </div>
        <!-- Always-visible label -->
        <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/80 to-transparent group-hover:opacity-0 transition-opacity duration-300">
          <h3 class="text-white font-bold text-lg"><?php echo $dest[0]; ?></h3>
          <span class="text-primary text-xs"><?php echo $dest[3]; ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-10" data-aos="fade-up">
      <a href="destinations.php" id="all-destinations-btn"
         class="inline-flex items-center gap-2 bg-primary hover:bg-primary-dark text-white font-semibold px-8 py-3.5 rounded-full transition-all duration-300 hover:shadow-xl hover:shadow-primary/30 hover:-translate-y-1">
        View All Destinations <i class="fas fa-map-marked-alt"></i>
      </a>
    </div>
  </div>
</section>

<!-- ===== VOLUNTEER PROGRAMS ===== -->
<section class="py-24 relative overflow-hidden" id="programs">
  <div class="absolute inset-0 bg-gradient-to-br from-secondary-dark via-secondary-light to-secondary-dark"></div>
  <div class="absolute inset-0 opacity-10"
       style="background-image: url('images/hero.png'); background-size:cover; background-position:center; filter: blur(4px);"></div>
  <div class="relative z-10 max-w-7xl mx-auto px-6">

    <div class="text-center mb-14" data-aos="fade-up">
      <div class="inline-block bg-primary/20 text-primary text-xs font-semibold uppercase tracking-widest px-4 py-2 rounded-full mb-4">Make a Difference</div>
      <h2 class="text-4xl md:text-5xl font-black text-white mb-4">Volunteer Programs</h2>
      <p class="text-gray-400 max-w-2xl mx-auto">Choose your cause and create meaningful impact across Sri Lanka's communities and ecosystems</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6" id="programs-grid">
      <?php
      $programs = [
        ['Elephant Conservation', 'images/elephants.png', 'elephants', 'Wildlife',       'fa-elephant',              '2–8 weeks', 'Pinnawala',    false, 'Work alongside mahouts and wildlife experts to protect Sri Lanka\'s endangered elephant population.'],
        ['Sea Turtle Conservation','images/turtle.png',   'turtles',   'Marine',         'fa-water',                 '1–4 weeks', 'Rekawa Beach', true,  'Join beach patrols, monitor nesting sites and help release hatchlings to give endangered sea turtles a fighting chance.'],
        ['Whale & Dolphin Research','images/whale.png',   'marine',    'Marine Research','fa-fish',                  '2–6 weeks', 'Mirissa',      false, 'Assist marine biologists recording blue whale migration patterns off the southern coast.'],
        ['Teaching & Education',   'images/tea.png',      'teaching',  'Education',      'fa-chalkboard-teacher',    '4–12 wks',  'Multiple',     false, 'Empower rural Sri Lankan children with English, science and computer skills.'],
      ];
      foreach ($programs as $prog):
      $featured = $prog[7];
      ?>
      <div class="program-card bg-secondary-light border <?php echo $featured ? 'border-primary' : 'border-white/10'; ?> rounded-2xl overflow-hidden flex flex-col transition-all duration-300"
           id="prog-<?php echo $prog[2]; ?>"
           data-aos="fade-up">
        <!-- Image -->
        <div class="relative h-44 overflow-hidden">
          <img src="<?php echo $prog[1]; ?>" alt="<?php echo $prog[0]; ?>"
               class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" />
          <?php if ($featured): ?>
          <div class="absolute top-3 right-3 bg-primary text-white text-xs font-bold px-3 py-1 rounded-full">Most Popular</div>
          <?php endif; ?>
          <div class="absolute inset-0 bg-gradient-to-t from-secondary-light to-transparent"></div>
        </div>
        <!-- Content -->
        <div class="p-5 flex flex-col flex-1">
          <div class="flex items-center gap-2 mb-3">
            <div class="w-8 h-8 bg-primary/20 rounded-lg flex items-center justify-center">
              <i class="fas <?php echo $prog[4]; ?> text-primary text-xs"></i>
            </div>
            <span class="text-primary text-xs font-semibold uppercase tracking-wide"><?php echo $prog[3]; ?></span>
          </div>
          <h3 class="text-white font-bold text-base mb-2"><?php echo $prog[0]; ?></h3>
          <p class="text-gray-400 text-sm leading-relaxed mb-4 flex-1"><?php echo $prog[8]; ?></p>
          <div class="flex gap-4 text-xs text-gray-500 mb-4">
            <span><i class="fas fa-calendar text-primary mr-1"></i><?php echo $prog[5]; ?></span>
            <span><i class="fas fa-map-marker-alt text-primary mr-1"></i><?php echo $prog[6]; ?></span>
          </div>
          <a href="volunteer.php#<?php echo $prog[2]; ?>" id="prog-<?php echo $prog[2]; ?>-btn"
             class="<?php echo $featured ? 'bg-primary hover:bg-primary-dark text-white' : 'border border-primary text-primary hover:bg-primary hover:text-white'; ?> text-sm font-semibold px-5 py-2.5 rounded-full text-center transition-all duration-300">
            Learn More
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="py-24 bg-secondary-dark" id="testimonials">
  <div class="max-w-3xl mx-auto px-6">
    <div class="text-center mb-14" data-aos="fade-up">
      <div class="inline-block bg-primary/20 text-primary text-xs font-semibold uppercase tracking-widest px-4 py-2 rounded-full mb-4">Stories</div>
      <h2 class="text-4xl font-black text-white">Voices From the Field</h2>
    </div>

    <div class="relative" id="testimonials-slider" data-aos="fade-up">
      <?php
      $testimonials = [
        ['SE', 'Sarah Evans',   'Elephant Conservation, UK',
         '"Working with the elephant sanctuary changed my life. The team was incredibly supportive, and the experience of caring for these magnificent animals in the wild was beyond anything I could have imagined."'],
        ['MK', 'Marcus Klein',  'Turtle Conservation, Germany',
         '"The turtle conservation program was incredibly well-organised. Watching hatchlings make their first journey to the ocean was the most emotional moment of my life. Ceylon AV made it all possible."'],
        ['AL', 'Aiko Lemieux',  'Teaching Program, Canada',
         '"Sri Lanka stole my heart. From Sigiriya at dawn to the nine-arch bridge at sunset. The volunteer work with local schools gave this trip a depth and purpose I\'ll never forget."'],
      ];
      foreach ($testimonials as $i => $t):
      ?>
      <div class="testimonial-card bg-secondary-light border border-white/10 rounded-2xl p-8 text-center transition-all duration-500"
           id="testi-<?php echo $i+1; ?>"
           style="display: none; opacity: 0; transform: translateY(20px);">
        <div class="text-primary text-xl mb-4">★★★★★</div>
        <p class="text-gray-300 text-base leading-relaxed mb-6 italic"><?php echo $t[3]; ?></p>
        <div class="flex items-center justify-center gap-4">
          <div class="w-12 h-12 bg-primary/30 rounded-full flex items-center justify-center text-primary font-bold"><?php echo $t[0]; ?></div>
          <div class="text-left">
            <div class="text-white font-semibold"><?php echo $t[1]; ?></div>
            <div class="text-gray-400 text-sm"><?php echo $t[2]; ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Dots -->
    <div class="flex justify-center gap-2 mt-6" id="testimonial-dots">
      <?php for ($i = 0; $i < count($testimonials); $i++): ?>
      <button class="dot h-2 w-2 rounded-full bg-white/30 transition-all duration-300"
              data-index="<?php echo $i; ?>" id="dot-<?php echo $i; ?>">
      </button>
      <?php endfor; ?>
    </div>
  </div>
</section>

<!-- ===== IMPACT COUNTERS ===== -->
<section class="py-20 bg-primary" id="impact">
  <div class="max-w-5xl mx-auto px-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
      <?php
      $stats = [
        ['500',  'Volunteers Placed',      'fa-users'],
        ['1200', 'Turtles Released',       'fa-water'],
        ['85',   'Schools Supported',      'fa-school'],
        ['30',   'Conservation Partners',  'fa-hands-helping'],
      ];
      foreach ($stats as $s):
      ?>
      <div data-aos="fade-up">
        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
          <i class="fas <?php echo $s[2]; ?> text-white text-xl"></i>
        </div>
        <div class="flex items-end justify-center gap-0.5">
          <span class="text-4xl font-black text-white" data-target="<?php echo $s[0]; ?>">0</span>
          <span class="text-2xl font-black text-white/70 mb-0.5">+</span>
        </div>
        <div class="text-white/70 text-sm mt-1"><?php echo $s[1]; ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== CTA BAND ===== -->
<section class="relative py-28 overflow-hidden" id="cta">
  <div class="absolute inset-0">
    <img src="images/galle.png" alt="Galle Fort Sri Lanka" class="w-full h-full object-cover" />
    <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/70 to-black/50"></div>
  </div>
  <div class="relative z-10 max-w-3xl mx-auto px-6 text-center" data-aos="fade-up">
    <h2 class="text-4xl md:text-5xl font-black text-white mb-4">
      Ready to Create Your<br /><em class="text-primary font-display not-italic">Sri Lanka Story?</em>
    </h2>
    <p class="text-gray-300 text-lg leading-relaxed mb-10">
      Join hundreds of volunteers who've made a lasting impact while exploring one of Asia's most stunning islands.
    </p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="contact.php" id="cta-contact-btn"
         class="bg-primary hover:bg-primary-dark text-white font-bold px-9 py-4 rounded-full text-lg transition-all duration-300 hover:shadow-2xl hover:shadow-primary/40 hover:-translate-y-1">
        Get in Touch
      </a>
      <a href="volunteer.php" id="cta-volunteer-btn"
         class="border-2 border-white text-white hover:bg-white hover:text-secondary-dark font-bold px-9 py-4 rounded-full text-lg transition-all duration-300 hover:-translate-y-1">
        Browse Programs
      </a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
