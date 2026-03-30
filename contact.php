<?php
$page_title = 'Contact Us';
$page_desc  = 'Get in touch with Ceylon Adventure Volunteers — we\'ll help you plan your perfect Sri Lanka travel and volunteer experience.';

// Handle form submission
$success = false;
$error   = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = htmlspecialchars(trim($_POST['name']    ?? ''));
    $email   = htmlspecialchars(trim($_POST['email']   ?? ''));
    $phone   = htmlspecialchars(trim($_POST['phone']   ?? ''));
    $program = htmlspecialchars(trim($_POST['program'] ?? ''));
    $arrival = htmlspecialchars(trim($_POST['arrival'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    if ($name && $email && $message) {
        // In production, replace this with real mail sending (e.g. PHPMailer)
        // For now just flag success
        $success = true;
    } else {
        $error = true;
    }
}

// Pre-fill program from query string
$preset_program = htmlspecialchars($_GET['program'] ?? '');

include 'includes/header.php';
?>

<!-- Hero -->
<div class="relative pt-36 pb-20 bg-secondary-dark overflow-hidden" id="contact-hero">
  <div class="absolute inset-0 opacity-10" style="background: radial-gradient(ellipse at top right, #22c55e40 0%, transparent 60%);"></div>
  <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
    <div class="inline-block bg-primary/20 text-primary text-xs font-semibold uppercase tracking-widest px-4 py-2 rounded-full mb-4">Say Hello</div>
    <h1 class="text-5xl md:text-6xl font-black text-white mb-4">Contact Us</h1>
    <p class="text-gray-400 text-lg max-w-2xl mx-auto">Ready to take the first step? Fill in the form and our team will come back to you within 24 hours — usually much sooner.</p>
  </div>
</div>

<!-- Contact Section -->
<section class="py-16 bg-secondary-dark" id="contact-section">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-start">

      <!-- Contact Info -->
      <div data-aos="fade-up">
        <h2 class="text-3xl font-black text-white mb-8">Get in Touch</h2>

        <div class="space-y-6 mb-10">
          <?php
          $contacts = [
            ['fa-map-marker-alt', 'Our Office',           '45 Galle Road, Colombo 03, Sri Lanka',  ''],
            ['fa-phone',          'Phone',                '+94 11 234 5678',                        'tel:+94112345678'],
            ['fa-envelope',       'Email',                'hello@ceylonav.lk',                     'mailto:hello@ceylonav.lk'],
            ['fa-clock',          'Office Hours',         'Mon–Fri: 8:00 AM – 6:00 PM (IST)',      ''],
            ['fa-whatsapp fab',   'WhatsApp',             '+94 77 234 5678',                       'https://wa.me/94772345678'],
          ];
          foreach ($contacts as $c):
          ?>
          <div class="flex items-start gap-4">
            <div class="w-11 h-11 bg-primary/20 rounded-xl flex items-center justify-center flex-shrink-0">
              <i class="fas <?php echo $c[0]; ?> text-primary"></i>
            </div>
            <div>
              <div class="text-xs text-gray-500 uppercase tracking-wider mb-0.5"><?php echo $c[1]; ?></div>
              <?php if ($c[3]): ?>
              <a href="<?php echo $c[3]; ?>" class="text-gray-300 hover:text-primary transition-colors font-medium"><?php echo $c[2]; ?></a>
              <?php else: ?>
              <div class="text-gray-300 font-medium"><?php echo $c[2]; ?></div>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- FAQ -->
        <div>
          <h3 class="text-xl font-bold text-white mb-5">Frequently Asked Questions</h3>
          <div class="space-y-4" id="faq-list">
            <?php
            $faqs = [
              ['Do I need experience to volunteer?',
               'No prior experience is required for most of our programs. We provide full training and orientation on arrival.'],
              ['What is included in the program fee?',
               'All programs include accommodation, daily meals, airport transfers, project training, materials and in-country support.'],
              ['Can I travel solo?',
               'Absolutely. The majority of our volunteers come solo — our small group approach means you\'ll quickly feel at home.'],
              ['How far in advance should I book?',
               'We recommend booking at least 6–8 weeks in advance, especially for popular programs like turtle conservation.'],
            ];
            foreach ($faqs as $i => $faq):
            ?>
            <div class="faq-item border border-white/10 rounded-xl overflow-hidden">
              <button class="faq-btn w-full text-left px-5 py-4 flex items-center justify-between text-white font-medium text-sm hover:bg-white/5 transition-all"
                      id="faq-btn-<?php echo $i; ?>"
                      onclick="toggleFaq(<?php echo $i; ?>)">
                <?php echo $faq[0]; ?>
                <i class="fas fa-chevron-down text-primary transition-transform duration-300 faq-icon-<?php echo $i; ?>"></i>
              </button>
              <div class="faq-answer px-5 text-gray-400 text-sm leading-relaxed overflow-hidden max-h-0 transition-all duration-300"
                   id="faq-answer-<?php echo $i; ?>">
                <div class="pb-4"><?php echo $faq[1]; ?></div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="bg-secondary-light border border-white/10 rounded-3xl p-8 shadow-2xl" data-aos="fade-up">

        <?php if ($success): ?>
        <div class="text-center py-8">
          <div class="w-20 h-20 bg-primary/20 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-check-circle text-primary text-4xl"></i>
          </div>
          <h3 class="text-2xl font-bold text-white mb-2">Message Received!</h3>
          <p class="text-gray-400">Thank you <?php echo htmlspecialchars($name); ?>! Our team will be in touch within 24 hours.</p>
          <a href="index.php" class="mt-6 inline-flex items-center gap-2 bg-primary text-white font-semibold px-6 py-3 rounded-full hover:bg-primary-dark transition-all">
            Back to Home <i class="fas fa-arrow-right"></i>
          </a>
        </div>
        <?php else: ?>

        <h3 class="text-2xl font-bold text-white mb-2">Send Us a Message</h3>
        <p class="text-gray-400 text-sm mb-7">We respond to all enquiries within 24 hours.</p>

        <?php if ($error): ?>
        <div class="bg-red-500/20 border border-red-500/40 text-red-400 rounded-xl px-5 py-3 text-sm mb-6 flex items-center gap-2">
          <i class="fas fa-exclamation-triangle"></i>
          Please fill in all required fields (Name, Email, Message).
        </div>
        <?php endif; ?>

        <form method="POST" action="contact.php" id="contact-form" novalidate>
          <div class="space-y-5">

            <!-- Name & Email -->
            <div class="grid sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2" for="name">Full Name *</label>
                <input type="text" name="name" id="name" required
                       value="<?php echo isset($name) ? $name : ''; ?>"
                       placeholder="Your full name"
                       class="w-full bg-secondary-dark border border-white/10 focus:border-primary rounded-xl px-4 py-3 text-white text-sm placeholder-gray-600 outline-none transition-all duration-200" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2" for="email">Email Address *</label>
                <input type="email" name="email" id="email" required
                       value="<?php echo isset($email) ? $email : ''; ?>"
                       placeholder="your@email.com"
                       class="w-full bg-secondary-dark border border-white/10 focus:border-primary rounded-xl px-4 py-3 text-white text-sm placeholder-gray-600 outline-none transition-all duration-200" />
              </div>
            </div>

            <!-- Phone & Program -->
            <div class="grid sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2" for="phone">Phone / WhatsApp</label>
                <input type="tel" name="phone" id="phone"
                       value="<?php echo isset($phone) ? $phone : ''; ?>"
                       placeholder="+1 234 567 8900"
                       class="w-full bg-secondary-dark border border-white/10 focus:border-primary rounded-xl px-4 py-3 text-white text-sm placeholder-gray-600 outline-none transition-all duration-200" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2" for="program">Program Interest</label>
                <select name="program" id="program"
                        class="w-full bg-secondary-dark border border-white/10 focus:border-primary rounded-xl px-4 py-3 text-white text-sm outline-none transition-all duration-200 cursor-pointer">
                  <option value="">Select a program…</option>
                  <?php
                  $program_opts = [
                    'elephants' => 'Elephant Conservation',
                    'turtles'   => 'Sea Turtle Conservation',
                    'marine'    => 'Whale & Dolphin Research',
                    'teaching'  => 'Teaching & Education',
                    'community' => 'Community Development',
                    'travel'    => 'General Travel Enquiry',
                  ];
                  foreach ($program_opts as $val => $label):
                    $sel = ($preset_program === $val || (isset($program) && $program === $val)) ? 'selected' : '';
                  ?>
                  <option value="<?php echo $val; ?>" <?php echo $sel; ?>><?php echo $label; ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <!-- Arrival -->
            <div>
              <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2" for="arrival">Planned Arrival Date</label>
              <input type="date" name="arrival" id="arrival"
                     value="<?php echo isset($arrival) ? $arrival : ''; ?>"
                     min="<?php echo date('Y-m-d'); ?>"
                     class="w-full bg-secondary-dark border border-white/10 focus:border-primary rounded-xl px-4 py-3 text-white text-sm outline-none transition-all duration-200" />
            </div>

            <!-- Message -->
            <div>
              <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2" for="message">Your Message *</label>
              <textarea name="message" id="message" required rows="5"
                        placeholder="Tell us about yourself, your interests, and any questions you have…"
                        class="w-full bg-secondary-dark border border-white/10 focus:border-primary rounded-xl px-4 py-3 text-white text-sm placeholder-gray-600 outline-none transition-all duration-200 resize-vertical"><?php echo isset($message) ? $message : ''; ?></textarea>
            </div>

            <!-- Submit -->
            <button type="submit" id="contact-submit-btn"
                    class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 rounded-xl text-base transition-all duration-300 hover:shadow-xl hover:shadow-primary/30 flex items-center justify-center gap-2">
              <i class="fas fa-paper-plane"></i> Send Message
            </button>

            <p class="text-center text-gray-600 text-xs">We respect your privacy. Your data will never be shared with third parties.</p>
          </div>
        </form>
        <?php endif; ?>
      </div>

    </div>
  </div>
</section>

<!-- Map placeholder -->
<section class="py-16 bg-secondary-light" id="map-section">
  <div class="max-w-7xl mx-auto px-6">
    <div class="rounded-3xl overflow-hidden border border-white/10 h-72 relative">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.798467179342!2d79.84994531529786!3d6.917122694993744!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25963120b1eab%3A0x2db2c18a68712863!2sGalle%20Rd%2C%20Colombo!5e0!3m2!1sen!2slk!4v1647891337026!5m2!1sen!2slk"
        width="100%" height="100%"
        style="border:0; filter: invert(90%) hue-rotate(180deg) contrast(0.9);"
        allowfullscreen="" loading="lazy"></iframe>
      <div class="absolute top-4 left-4 bg-secondary-dark/90 backdrop-blur border border-white/10 rounded-xl px-4 py-2 flex items-center gap-2">
        <i class="fas fa-map-marker-alt text-primary"></i>
        <span class="text-white text-sm font-medium">45 Galle Road, Colombo 03, Sri Lanka</span>
      </div>
    </div>
  </div>
</section>

<script>
function toggleFaq(i) {
  const answer = document.getElementById('faq-answer-' + i);
  const icon   = document.querySelector('.faq-icon-' + i);
  const open   = answer.style.maxHeight && answer.style.maxHeight !== '0px';
  document.querySelectorAll('.faq-answer').forEach(a => a.style.maxHeight = '0px');
  document.querySelectorAll('[class*="faq-icon-"]').forEach(ic => ic.style.transform = 'rotate(0deg)');
  if (!open) {
    answer.style.maxHeight = answer.scrollHeight + 'px';
    icon.style.transform   = 'rotate(180deg)';
  }
}
</script>

<?php include 'includes/footer.php'; ?>
