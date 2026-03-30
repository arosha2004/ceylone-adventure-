<?php
$page_title = 'About Us';
$page_desc  = 'Discover the story behind Ceylon Adventure Volunteers — our mission, team and impact across Sri Lanka since 2014.';
include 'includes/header.php';
?>

<!-- Hero -->
<div class="relative pt-36 pb-24 overflow-hidden bg-secondary-dark" id="about-hero">
  <div class="absolute inset-0 opacity-10" style="background: radial-gradient(ellipse at center, #22c55e40 0%, transparent 70%);"></div>
  <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
    <div class="inline-block bg-primary/20 text-primary text-xs font-semibold uppercase tracking-widest px-4 py-2 rounded-full mb-4">Our Story</div>
    <h1 class="text-5xl md:text-6xl font-black text-white mb-6">We Are Ceylon<br /><span class="text-primary">Adventure Volunteers</span></h1>
    <p class="text-gray-400 text-lg max-w-2xl mx-auto leading-relaxed">
      Born from a love for Sri Lanka and a belief that travel can be a force for good. We've been connecting passionate volunteers with meaningful causes since 2014.
    </p>
  </div>
</div>

<!-- Mission -->
<section class="py-20 bg-secondary-light" id="mission">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <div data-aos="fade-up">
        <div class="inline-block bg-primary/20 text-primary text-xs font-semibold uppercase tracking-widest px-4 py-2 rounded-full mb-4">Our Mission</div>
        <h2 class="text-4xl font-black text-white mb-6">Travel That<br /><em class="text-primary font-display not-italic">Gives Back</em></h2>
        <p class="text-gray-400 leading-relaxed mb-6">
          Ceylon Adventure Volunteers was founded in 2014 by a group of conservation scientists, travel enthusiasts and community workers who shared one conviction: that tourism, when done right, can be one of the most powerful tools for positive change.
        </p>
        <p class="text-gray-400 leading-relaxed mb-6">
          Over a decade later, we've placed over 500 volunteers from 40+ countries into meaningful programs that have protected thousands of sea turtles, supported dozens of rural schools and helped sustain communities across Sri Lanka's most beautiful regions.
        </p>
        <p class="text-gray-400 leading-relaxed">
          We are proud to be founded and majority-run by Sri Lankans — because we believe that the people who know this island best should be the ones leading its conservation.
        </p>
      </div>
      <div class="relative" data-aos="fade-up">
        <div class="grid grid-cols-2 gap-4">
          <img src="images/elephants.png" alt="Volunteer with elephants" class="rounded-2xl w-full h-52 object-cover" />
          <img src="images/turtle.png"    alt="Turtle conservation"     class="rounded-2xl w-full h-52 object-cover mt-8" />
          <img src="images/tea.png"       alt="Tea plantation"          class="rounded-2xl w-full h-52 object-cover -mt-4" />
          <img src="images/kandy.png"     alt="Kandy temple"            class="rounded-2xl w-full h-52 object-cover mt-4" />
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Values -->
<section class="py-20 bg-secondary-dark" id="values">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-12" data-aos="fade-up">
      <div class="inline-block bg-primary/20 text-primary text-xs font-semibold uppercase tracking-widest px-4 py-2 rounded-full mb-4">What We Stand For</div>
      <h2 class="text-4xl font-black text-white">Our Core Values</h2>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php
      $values = [
        ['fa-heart',            'Community First',  'Every program is designed with community needs at the centre. We never run a project without genuine local buy-in and leadership.'],
        ['fa-leaf',             'Sustainability',   'We follow the "leave no trace" philosophy — building systems and skills that last long after volunteers have returned home.'],
        ['fa-handshake',        'Transparency',     'We publish our impact data annually. You can see exactly where your fees go and what your time achieves.'],
        ['fa-shield-alt',       'Integrity',        'We never overstate conservation impact or create volunteer-dependent projects. Real change takes honesty.'],
        ['fa-globe-asia',       'Cultural Respect', 'We train all volunteers in cultural sensitivity and Sri Lankan customs before they begin their programs.'],
        ['fa-user-friends',     'People Matter',    'Beyond the animals and environment, we care deeply about the humans — local staff, volunteers and community members alike.'],
      ];
      foreach ($values as $i => $v):
      ?>
      <div class="bg-secondary-light border border-white/10 rounded-2xl p-7 hover:border-primary/40 transition-all duration-300 hover:-translate-y-1"
           data-aos="fade-up" data-delay="<?php echo $i * 80; ?>">
        <div class="w-12 h-12 bg-primary/20 rounded-xl flex items-center justify-center mb-4">
          <i class="fas <?php echo $v[0]; ?> text-primary text-lg"></i>
        </div>
        <h3 class="text-white font-bold mb-2"><?php echo $v[1]; ?></h3>
        <p class="text-gray-400 text-sm leading-relaxed"><?php echo $v[2]; ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Team -->
<section class="py-20 bg-secondary-light" id="team">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-12" data-aos="fade-up">
      <div class="inline-block bg-primary/20 text-primary text-xs font-semibold uppercase tracking-widest px-4 py-2 rounded-full mb-4">The People Behind Us</div>
      <h2 class="text-4xl font-black text-white">Meet Our Team</h2>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php
      $team = [
        ['NP', 'Nimal Perera',      'Founder & CEO',                 'Marine biologist and passionate conservationist with 18 years of experience in Sri Lankan wildlife programs.'],
        ['DW', 'Dinusha Wijeratne', 'Head of Volunteer Programs',    'Former Peace Corps volunteer turned program director — she\'s personally trained over 300 international volunteers.'],
        ['RB', 'Roshani Bandara',   'Conservation Lead',             'Wildlife veterinarian and Sea Turtle specialist with a decade of hands-on experience at Rekawa Beach.'],
        ['KF', 'Kasun Fernando',    'Community Development Manager', 'Architect turned community builder — Kasun has overseen construction of 15 schools and 8 health clinics.'],
      ];
      foreach ($team as $i => $member):
      $colors = ['bg-primary/20 text-primary', 'bg-blue-500/20 text-blue-400', 'bg-amber-500/20 text-amber-400', 'bg-purple-500/20 text-purple-400'];
      ?>
      <div class="text-center" data-aos="fade-up" data-delay="<?php echo $i * 80; ?>">
        <div class="w-24 h-24 <?php echo $colors[$i % count($colors)]; ?> rounded-full flex items-center justify-center text-3xl font-black mx-auto mb-4 border-2 border-white/10">
          <?php echo $member[0]; ?>
        </div>
        <h3 class="text-white font-bold"><?php echo $member[1]; ?></h3>
        <p class="text-primary text-sm font-medium mb-3"><?php echo $member[2]; ?></p>
        <p class="text-gray-400 text-xs leading-relaxed"><?php echo $member[3]; ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Stats Banner -->
<section class="py-16 bg-primary" id="stats-banner">
  <div class="max-w-5xl mx-auto px-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
      <?php
      $stats = [['500', 'Volunteers', 'fa-users'], ['1200', 'Turtles Released', 'fa-water'], ['40', 'Countries Represented', 'fa-globe'], ['10', 'Years Serving Sri Lanka', 'fa-calendar']];
      foreach ($stats as $s):
      ?>
      <div data-aos="fade-up">
        <i class="fas <?php echo $s[2]; ?> text-white/60 text-2xl mb-2"></i>
        <div class="text-4xl font-black text-white" data-target="<?php echo $s[0]; ?>">0</div>
        <div class="text-white/70 text-sm"><?php echo $s[1]; ?>+</div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-20 bg-secondary-dark" id="about-cta">
  <div class="max-w-3xl mx-auto px-6 text-center" data-aos="fade-up">
    <h2 class="text-4xl font-black text-white mb-4">Join Our Growing Community</h2>
    <p class="text-gray-400 text-lg mb-8">Whether you're a solo adventurer, a group or a corporation looking for an impactful CSR program — we have a place for you in Sri Lanka.</p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="volunteer.php" id="about-vol-btn"
         class="bg-primary hover:bg-primary-dark text-white font-bold px-9 py-4 rounded-full text-lg transition-all hover:shadow-xl hover:shadow-primary/30 hover:-translate-y-1">
        View Programs
      </a>
      <a href="contact.php" id="about-contact-btn"
         class="border-2 border-white/30 hover:border-primary text-white hover:text-primary font-bold px-9 py-4 rounded-full text-lg transition-all hover:-translate-y-1">
        Get in Touch
      </a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
