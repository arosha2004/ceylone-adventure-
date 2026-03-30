<?php
$page_title = 'Destinations';
$page_desc  = 'Explore Sri Lanka\'s most iconic destinations — Sigiriya, Kandy, Galle Fort, Ella, Mirissa and more with Ceylon Adventure Volunteers.';
include 'includes/header.php';

$destinations = [
  [
    'id'      => 'sigiriya',
    'name'    => 'Sigiriya',
    'tag'     => 'UNESCO World Heritage',
    'img'     => 'images/hero.png',
    'icon'    => 'fa-mountain',
    'region'  => 'Cultural Triangle',
    'best'    => 'January – April',
    'desc'    => 'Rising dramatically 200 metres above the surrounding jungle, Sigiriya is Sri Lanka\'s most dramatic sight. The ancient rock fortress built by King Kashyapa in the 5th century is adorned with world-famous frescoes, a mirror wall and magnificent water gardens, making it one of the best-preserved examples of ancient urban planning in the world.',
    'facts'   => ['Built in 5th century AD', 'UNESCO listed since 1982', '1,200 steps to the summit', 'Ancient frescoes of celestial maidens'],
    'color'   => 'from-amber-500',
  ],
  [
    'id'      => 'kandy',
    'name'    => 'Kandy',
    'tag'     => 'Cultural Capital',
    'img'     => 'images/kandy.png',
    'icon'    => 'fa-torii-gate',
    'region'  => 'Central Province',
    'best'    => 'Year-round',
    'desc'    => 'Nestled amidst misty hills, Kandy is Sri Lanka\'s cultural heart and the last capital of the ancient kings. The sacred Temple of the Tooth Relic (Sri Dalada Maligawa) draws pilgrims from across the Buddhist world. The city is famous for the spectacular Esala Perahera — one of Asia\'s grandest pageants — featuring decorated elephants, fire-dancers and traditional drummers.',
    'facts'   => ['Home to the Sacred Tooth Relic', 'UNESCO World Heritage Site', 'Famous Esala Perahera festival', 'Gateway to the tea highlands'],
    'color'   => 'from-purple-500',
  ],
  [
    'id'      => 'galle',
    'name'    => 'Galle Fort',
    'tag'     => 'Colonial Heritage',
    'img'     => 'images/galle.png',
    'icon'    => 'fa-fort-awesome',
    'region'  => 'Southern Province',
    'best'    => 'November – April',
    'desc'    => 'Built originally by the Portuguese in 1588 and later fortified by the Dutch, Galle Fort is a magnificent testament to colonial history on the southern tip of Sri Lanka. Within its ramparts lies a charming labyrinth of cobblestone streets, boutique hotels, art galleries, cafés and a vibrant local community. The lighthouse at sunset is one of the most photographed scenes in all of Asia.',
    'facts'   => ['Built by the Dutch in 1663', 'UNESCO World Heritage Site', 'Area: 52 hectares within walls', 'Home to 90+ historic buildings'],
    'color'   => 'from-orange-500',
  ],
  [
    'id'      => 'ella',
    'name'    => 'Ella',
    'tag'     => 'Hill Country',
    'img'     => 'images/ella.png',
    'icon'    => 'fa-train',
    'region'  => 'Uva Province',
    'best'    => 'January – March',
    'desc'    => 'Perched in the misty hills of Uva province, Ella is a traveller\'s paradise of emerald tea plantations, dramatic waterfalls and stunning mountain vistas. The iconic Nine Arches Bridge, built during British colonial rule, is one of Sri Lanka\'s most photographed landmarks. The train journey from Kandy to Ella is widely regarded as one of the most beautiful in the world.',
    'facts'   => ['Altitude: 1,041 metres', 'Nine Arches Bridge (1921)', 'World\'s most scenic train route', 'Gateway to Horton Plains'],
    'color'   => 'from-emerald-500',
  ],
  [
    'id'      => 'mirissa',
    'name'    => 'Mirissa',
    'tag'     => 'Marine Life',
    'img'     => 'images/whale.png',
    'icon'    => 'fa-water',
    'region'  => 'Southern Province',
    'best'    => 'November – April',
    'desc'    => 'Mirissa is the undisputed whale-watching capital of Sri Lanka and one of the best places in the world to spot blue whales — the largest animals on Earth. Beyond its spectacular marine life, Mirissa offers pristine golden beaches, excellent surf breaks, fresh seafood and a laid-back coastal atmosphere that makes it one of Sri Lanka\'s most beloved beach destinations.',
    'facts'   => ['Blue whale sightings year-round', 'Spinner dolphins common', 'Sea turtle nesting beach nearby', 'Top surfing destination'],
    'color'   => 'from-blue-500',
  ],
  [
    'id'      => 'yala',
    'name'    => 'Yala National Park',
    'tag'     => 'Wildlife Safari',
    'img'     => 'images/elephants.png',
    'icon'    => 'fa-paw',
    'region'  => 'Southern Province',
    'best'    => 'February – July',
    'desc'    => 'Yala National Park is Sri Lanka\'s most visited wildlife reserve and is believed to have one of the highest densities of leopards in the world. Covering over 978 sq km, Yala is home to elephants, sloth bears, crocodiles, water buffalo, spotted deer and over 215 bird species. A wildlife safari here is one of the most thrilling experiences in all of South Asia.',
    'facts'   => ['World\'s highest leopard density', '978 sq km reserve', '215+ bird species', 'Best safari at dawn'],
    'color'   => 'from-lime-500',
  ],
  [
    'id'      => 'nuwara',
    'name'    => 'Nuwara Eliya',
    'tag'     => 'Highland Experience',
    'img'     => 'images/tea.png',
    'icon'    => 'fa-leaf',
    'region'  => 'Central Province',
    'best'    => 'April & August',
    'desc'    => 'Known as "Little England," Nuwara Eliya sits at 1,868 metres above sea level amid rolling emerald tea estates that produce some of the world\'s finest Ceylon teas. The cool misty climate, colourful flower gardens, colonial bungalows and the sweeping tea estate landscapes make this the perfect highland escape — and the base for some of Sri Lanka\'s most rewarding hikes.',
    'facts'   => ['Altitude: 1,868 metres', 'Produces world-famous Ceylon Tea', 'Annual flower festival in April', 'Base for Horton Plains hike'],
    'color'   => 'from-teal-500',
  ],
];
?>

<!-- Page Hero -->
<div class="relative pt-24 pb-20 overflow-hidden bg-secondary-dark">
  <div class="absolute inset-0 opacity-20" style="background: radial-gradient(ellipse at top, #22c55e20 0%, transparent 70%);"></div>
  <div class="max-w-7xl mx-auto px-6 text-center relative z-10 pt-12">
    <div class="inline-block bg-primary/20 text-primary text-xs font-semibold uppercase tracking-widest px-4 py-2 rounded-full mb-4">Explore Sri Lanka</div>
    <h1 class="text-5xl md:text-6xl font-black text-white mb-4">Iconic Destinations</h1>
    <p class="text-gray-400 text-lg max-w-2xl mx-auto">From ancient rock fortresses to pristine marine reserves — every corner of Sri Lanka tells a story</p>
  </div>
</div>

<!-- Quick Jump Nav -->
<div class="bg-secondary-light border-b border-white/10 sticky top-[72px] z-40">
  <div class="max-w-7xl mx-auto px-6 overflow-x-auto">
    <div class="flex gap-0 min-w-max">
      <?php foreach ($destinations as $d): ?>
      <a href="#<?php echo $d['id']; ?>"
         class="px-5 py-4 text-sm font-medium text-gray-400 hover:text-primary border-b-2 border-transparent hover:border-primary transition-all duration-200 whitespace-nowrap">
        <?php echo $d['name']; ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Destination Cards -->
<div class="bg-secondary-dark py-16">
  <div class="max-w-7xl mx-auto px-6 space-y-32">
    <?php foreach ($destinations as $index => $d): ?>
    <div id="<?php echo $d['id']; ?>" class="scroll-mt-40 grid lg:grid-cols-2 gap-16 items-center <?php echo $index % 2 !== 0 ? 'lg:grid-flow-dense' : ''; ?>" data-aos="fade-up">

      <!-- Image -->
      <div class="relative <?php echo $index % 2 !== 0 ? 'lg:col-start-2' : ''; ?>">
        <div class="rounded-3xl overflow-hidden shadow-2xl">
          <img src="<?php echo $d['img']; ?>" alt="<?php echo $d['name']; ?> Sri Lanka"
               class="w-full h-80 object-cover hover:scale-105 transition-transform duration-700" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent rounded-3xl"></div>
        </div>
        <div class="absolute -bottom-4 -right-4 w-20 h-20 bg-gradient-to-br <?php echo $d['color']; ?> to-transparent opacity-60 rounded-full blur-2xl"></div>
      </div>

      <!-- Text -->
      <div class="<?php echo $index % 2 !== 0 ? 'lg:col-start-1 lg:row-start-1' : ''; ?>">
        <div class="flex items-center gap-3 mb-4">
          <div class="w-10 h-10 bg-primary/20 rounded-xl flex items-center justify-center">
            <i class="fas <?php echo $d['icon']; ?> text-primary"></i>
          </div>
          <span class="bg-primary/20 text-primary text-xs font-semibold px-3 py-1 rounded-full"><?php echo $d['tag']; ?></span>
        </div>
        <h2 class="text-4xl font-black text-white mb-2"><?php echo $d['name']; ?></h2>
        <div class="flex gap-6 text-sm text-gray-400 mb-5">
          <span><i class="fas fa-map-marker-alt text-primary mr-2"></i><?php echo $d['region']; ?></span>
          <span><i class="fas fa-sun text-primary mr-2"></i>Best: <?php echo $d['best']; ?></span>
        </div>
        <p class="text-gray-400 leading-relaxed mb-6"><?php echo $d['desc']; ?></p>

        <!-- Key Facts -->
        <div class="grid grid-cols-2 gap-3 mb-6">
          <?php foreach ($d['facts'] as $fact): ?>
          <div class="flex items-center gap-2 bg-secondary-light border border-white/10 rounded-xl px-4 py-3">
            <i class="fas fa-check-circle text-primary text-xs"></i>
            <span class="text-gray-300 text-xs"><?php echo $fact; ?></span>
          </div>
          <?php endforeach; ?>
        </div>

        <a href="contact.php" id="dest-<?php echo $d['id']; ?>-enquire-btn"
           class="inline-flex items-center gap-2 bg-primary hover:bg-primary-dark text-white font-semibold px-7 py-3 rounded-full transition-all duration-300 hover:shadow-lg hover:shadow-primary/30 hover:-translate-y-0.5">
          Enquire About <?php echo $d['name']; ?> <i class="fas fa-arrow-right"></i>
        </a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- CTA -->
<section class="py-20 bg-primary">
  <div class="max-w-3xl mx-auto px-6 text-center" data-aos="fade-up">
    <h2 class="text-4xl font-black text-white mb-4">Can't Decide? Let Us Help!</h2>
    <p class="text-white/80 text-lg mb-8">Our Sri Lanka travel experts will craft the perfect itinerary tailored to your interests, budget and timeframe.</p>
    <a href="contact.php" id="dest-contact-cta-btn"
       class="inline-flex items-center gap-2 bg-white text-primary font-bold px-9 py-4 rounded-full text-lg transition-all duration-300 hover:shadow-2xl hover:-translate-y-1">
      Get a Free Itinerary <i class="fas fa-arrow-right"></i>
    </a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
