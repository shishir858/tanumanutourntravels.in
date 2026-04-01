<?php
/* ============================================================
   TANU MANU TOUR N TRAVELS — Site Configuration
   ============================================================ */

define('SITE_NAME',    'Tanu Manu Tour N Travels');
define('SITE_TAGLINE', 'Your Trusted Travel Partner Across India');
define('SITE_URL',     'http://localhost/tanu-manu-tour-and-travels');
define('SITE_EMAIL',   'contact@tanumanutravel.com');
define('SITE_PHONE_1', '9783333284');
define('SITE_PHONE_2', '9079105129');
define('SITE_ADDRESS', '75, Ramnivas Sain, Godo Ka Bass, Near Shiv Temple, Teetriya, Rajasthan 303903');
define('SITE_WHATSAPP','9784413267');
define('CONTACT_RECIPIENT', 'tanumanutoursntravels@gmail.com');

/* Social Links */
define('SOCIAL_FACEBOOK',  'https://facebook.com/tanumanutravel');
define('SOCIAL_INSTAGRAM', 'https://instagram.com/tanumanutravel');
define('SOCIAL_TWITTER',   'https://twitter.com/tanumanutravel');
define('SOCIAL_YOUTUBE',   'https://youtube.com/@tanumanutravel');

/* Services list */
$services = [
  ['icon'=>'bi-car-front-fill',   'title'=>'Car Rental',                    'desc'=>'Comfortable, clean and well-maintained vehicles for your every need, available 24/7 across Rajasthan.', 'img'=>'assets/images/Car-Rental-276x183.jpg'],
  ['icon'=>'bi-person-badge-fill','title'=>'Travel Agents',                 'desc'=>'Expert travel agents who craft personalised itineraries to make your dream trip a seamless reality.', 'img'=>'assets/images/Travel-Agent-1328x490.webp'],
  ['icon'=>'bi-map-fill',         'title'=>'Tour Operators',                'desc'=>'End-to-end tour management from bookings to on-ground support, so you travel without any worries.', 'img'=>'assets/images/Tour-Operator-1000x741.jpg'],
  ['icon'=>'bi-briefcase-fill',   'title'=>'Tour Packages',                 'desc'=>'Curated holiday packages covering heritage forts, desert dunes, lakes and much more across India.', 'img'=>'assets/images/Tour-Packages-304x166.jpg'],
  ['icon'=>'bi-house-fill',       'title'=>'Domestic Travel Agents',        'desc'=>'Specialising in domestic travel across every state in India—from the Himalayas to Kerala backwaters.', 'img'=>'assets/images/Car-on-highway-600x400.webp'],
  ['icon'=>'bi-tree-fill',        'title'=>'Resort Booking for Adventure',  'desc'=>'Adventure resort bookings including trekking camps, desert glamping and wildlife safari lodges.', 'img'=>'assets/images/Car-near-mountains-6008x3549.jpg'],
  ['icon'=>'bi-arrow-right-circle-fill','title'=>'Jaipur → Udaipur Taxi',  'desc'=>'Comfortable taxi service from the Pink City to the City of Lakes with experienced drivers.', 'img'=>'assets/images/Taxi-Routes/Udaipur-960x495.jpg'],
  ['icon'=>'bi-arrow-right-circle-fill','title'=>'Jaipur → Delhi Taxi',    'desc'=>'Reliable point-to-point cab service between Jaipur and the national capital, on time, every time.', 'img'=>'assets/images/Taxi-Routes/Delhi-275x183.jpg'],
  ['icon'=>'bi-arrow-right-circle-fill','title'=>'Jaipur → Mumbai Taxi',   'desc'=>'Long-distance taxi service with comfortable vehicles and transparent pricing to Mumbai.', 'img'=>'assets/images/Taxi-Routes/Mumbai-1600x1067.webp'],
  ['icon'=>'bi-arrow-right-circle-fill','title'=>'Jaipur → Jaisalmer Taxi','desc'=>'Desert-bound taxi rides to the Golden City of Jaisalmer with knowledgeable local drivers.', 'img'=>'assets/images/Taxi-Routes/Jaisalmer-800x450.jpg'],
];

/* Fleet */
$fleet = [
  ['name'=>'Sedan Cars',          'desc'=>'Swift Dzire, Toyota Etios & similar — ideal for couples and small families.', 'img'=>'assets/images/vehicle/SEDAN-CARS-600x337.avif',        'tags'=>['4 Seater','AC','GPS']],
  ['name'=>'SUV / MUV',           'desc'=>'Innova, Kia Carens & similar — perfect for family groups and longer trips.', 'img'=>'assets/images/vehicle/SUV-MUV-360x240.avif',           'tags'=>['7 Seater','AC','Luggage Space']],
  ['name'=>'12-Seater Tempo',     'desc'=>'Ideal for group travel, corporate outings, and pilgrimages.', 'img'=>'assets/images/vehicle/12-Seater-Tempo-Traveller-874x667.jpg', 'tags'=>['12 Seater','AC','Recliner Seats']],
  ['name'=>'17-Seater Tempo',     'desc'=>'Spacious tempo traveller for large groups and event transfers.', 'img'=>'assets/images/vehicle/17-Seater-Tempo-Traveller-648x400.jpg','tags'=>['17 Seater','AC','Music System']],
  ['name'=>'Innova Crysta',       'desc'=>'Premium MPV for a smooth, luxurious travel experience.', 'img'=>'assets/images/vehicle/Innova-Crysta-728x482.avif',           'tags'=>['7 Seater','AC','Premium']],
  ['name'=>'SUV / MUV',           'desc'=>'Innova, Kia Carens & similar — perfect for family groups and longer trips.', 'img'=>'assets/images/vehicle/SUV-MUV-360x240.avif',           'tags'=>['7 Seater','AC','Luggage Space']],
  
];

/* Popular Routes */
$routes = [
  ['from'=>'Jaipur','to'=>'Udaipur',    'img'=>'assets/images/Taxi-Routes/Udaipur-960x495.jpg',      'km'=>'393 km','time'=>'~6 hrs',  'via'=>'NH 48'],
  ['from'=>'Jaipur','to'=>'Delhi',      'img'=>'assets/images/Taxi-Routes/Delhi-275x183.jpg',         'km'=>'282 km','time'=>'~5 hrs',  'via'=>'NH 48'],
  ['from'=>'Jaipur','to'=>'Mumbai',     'img'=>'assets/images/Taxi-Routes/Mumbai-1600x1067.webp',     'km'=>'1,155 km','time'=>'~18 hrs','via'=>'NH 48'],
  ['from'=>'Jaipur','to'=>'Jaisalmer', 'img'=>'assets/images/Taxi-Routes/Jaisalmer-800x450.jpg',     'km'=>'575 km','time'=>'~8 hrs',  'via'=>'NH 62'],
];

/* Testimonials */
$testimonials = [
  ['name'=>'Ramesh Gupta',     'location'=>'Jaipur, Rajasthan',   'rating'=>5, 'text'=>'Outstanding service! Our Jaipur to Udaipur trip was absolutely wonderful. The driver was professional, the car was clean, and we reached on time. Highly recommended for anyone travelling in Rajasthan.'],
  ['name'=>'Priya Sharma',     'location'=>'Delhi, India',        'rating'=>5, 'text'=>'Booked a tour package for our family vacation. Tanu Manu Tour N Travels organised everything perfectly — hotels, sightseeing, and transport. We had no worries at all throughout our trip!'],
  ['name'=>'Ankit Verma',      'location'=>'Mumbai, Maharashtra', 'rating'=>5, 'text'=>'Used their Jaipur to Mumbai taxi service. The Innova Crysta was extremely comfortable for our long journey. Driver was polite and helpful. Will definitely book again next time.'],
  ['name'=>'Sunita Agarwal',   'location'=>'Jodhpur, Rajasthan',  'rating'=>5, 'text'=>'Booked the Tempo Traveller for our group trip to Jaisalmer. 15 of us had a blast! The vehicle was spacious, well-maintained, and the driver knew all the best stops along the way.'],
  ['name'=>'Vikash Meena',     'location'=>'Kota, Rajasthan',     'rating'=>5, 'text'=>'Excellent car rental experience. The Swift Dzire was perfectly maintained and the fare was very reasonable. Customer support responded instantly when I had questions. 5 stars without hesitation!'],
  ['name'=>'Deepika Joshi',    'location'=>'Udaipur, Rajasthan',  'rating'=>5, 'text'=>'Resort booking for adventure camp near Pushkar was seamlessly arranged by the team. Everything was exactly as promised. The attention to detail and personalised service really stood out.'],
];

/* Why choose us items */
$whyUs = [  
  ['icon'=>'bi-clock-fill',           'title'=>'24/7 Availability',         'desc'=>'We are available round the clock, 365 days a year. Emergency support is always just a call away.'],  
  ['icon'=>'bi-geo-alt-fill',         'title'=>'All India Coverage',        'desc'=>'From Rajasthan to Kerala, from Gujarat to West Bengal — we operate across the entire country.'],
  ['icon'=>'bi-star-fill',            'title'=>'Expert Local Knowledge',    'desc'=>'Our team has deep roots in Rajasthan tourism and can guide you to hidden gems beyond the usual tourist trail.'],
  ['icon'=>'bi-headset',              'title'=>'Dedicated Support',         'desc'=>'A dedicated travel coordinator is assigned to every booking for a personalised and stress-free experience.'],
];