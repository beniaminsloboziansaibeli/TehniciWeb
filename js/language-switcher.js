const LANGUAGE_STORAGE_KEY = 'noir-gold-language';
const SUPPORTED_LANGUAGES = ['en', 'ro'];

const COMMON_TRANSLATIONS = {
  navAria: {
    en: 'Primary',
    ro: 'Principal'
  },
  footer: {
    address: {
      en: 'Address: 123 Luxury Avenue, City, Country',
      ro: 'Adresa: 123 Luxury Avenue, Oras, Tara'
    },
    addressContact: {
      en: 'Address: 123 Luxury Avenue, Chisinau, Moldova',
      ro: 'Adresa: 123 Luxury Avenue, Chisinau, Moldova'
    },
    hoursTitle: {
      en: 'Hours',
      ro: 'Program'
    },
    weekdayHours: {
      en: 'Mon - Fri: 07:00 - 22:00',
      ro: 'Lun - Vin: 07:00 - 22:00'
    },
    weekendHours: {
      en: 'Sat - Sun: 08:00 - 23:00',
      ro: 'Sam - Dum: 08:00 - 23:00'
    },
    socialTitle: {
      en: 'Social',
      ro: 'Social'
    },
    copyright: {
      en: '© 2026 Noir & Gold Cafe. All rights reserved.',
      ro: '© 2026 Noir & Gold Cafe. Toate drepturile rezervate.'
    },
    instagramAria: {
      en: 'Instagram placeholder',
      ro: 'Instagram'
    },
    facebookAria: {
      en: 'Facebook placeholder',
      ro: 'Facebook'
    }
  }
};

const PAGE_TRANSLATIONS = {
  'index.php': {
    title: {
      en: 'Noir & Gold Cafe | Modern-Luxury Cafe',
      ro: 'Noir & Gold Cafe | Cafenea Modern-Luxury'
    },
    description: {
      en: 'Noir & Gold Cafe - Modern luxury coffee, artisan desserts, and evening lounge atmosphere.',
      ro: 'Noir & Gold Cafe - Cafea premium moderna, deserturi artizanale si atmosfera eleganta de seara.'
    },
    texts: {
      '.hero__eyebrow': {
        en: 'Modern Luxury Cafe',
        ro: 'Cafenea Luxury Moderna'
      },
      '.hero__title': {
        en: 'Noir Nights, Golden Mornings',
        ro: 'Nopti Noir, Dimineti Aurii'
      },
      '.hero__subtitle': {
        en: 'Elevated coffee rituals, artisan creations, and an atmosphere designed for unforgettable moments.',
        ro: 'Ritualuri rafinate de cafea, creatii artizanale si o atmosfera gandita pentru momente memorabile.'
      },
      '.hero__actions .btn--primary': {
        en: 'Explore Menu',
        ro: 'Descopera Meniul'
      },
      '.hero__actions .btn--secondary': {
        en: 'Reserve a Table',
        ro: 'Rezerva o Masa'
      },
      '.hero__random-link': {
        en: 'Discover a random page',
        ro: 'Descopera o pagina aleatoare'
      },
      '.highlights__title': {
        en: 'Signature Highlights',
        ro: 'Selectii Emblematice'
      },
      '.highlights .product-card:nth-of-type(1) .product-card__desc': {
        en: 'Intense single-origin shot with dark cocoa finish.',
        ro: 'Shot intens single-origin cu final de cacao neagra.'
      },
      '.highlights .product-card:nth-of-type(2) .product-card__desc': {
        en: 'Velvety turmeric-honey latte with warm spice notes.',
        ro: 'Latte catifelat cu turmeric si miere, cu note calde de condimente.'
      },
      '.highlights .product-card:nth-of-type(3) .product-card__desc': {
        en: 'Silky chocolate mocha finished with soft cream.',
        ro: 'Mocha fin de ciocolata, finalizat cu crema delicata.'
      },
      '.atmosphere__title': {
        en: 'The Atmosphere',
        ro: 'Atmosfera'
      },
      '.atmosphere__text': {
        en: 'From polished brass details to ambient evening lighting, Noir & Gold Cafe blends refined design with intimate comfort for every visit.',
        ro: 'De la detalii din alama lustruita pana la iluminarea ambientala de seara, Noir & Gold Cafe imbina designul rafinat cu confortul intim la fiecare vizita.'
      },
      '.promise__title': {
        en: 'Craft Promise',
        ro: 'Promisiunea Noastra'
      },
      '.promise .promise-card:nth-of-type(1) .promise-card__heading': {
        en: 'Single-origin beans',
        ro: 'Boabe single-origin'
      },
      '.promise .promise-card:nth-of-type(2) .promise-card__heading': {
        en: 'Artisan desserts',
        ro: 'Deserturi artizanale'
      },
      '.promise .promise-card:nth-of-type(3) .promise-card__heading': {
        en: 'Evening lounge vibe',
        ro: 'Atmosfera de lounge seara'
      },
      '.gallery__title': {
        en: 'Mini Gallery',
        ro: 'Mini Galerie'
      }
    },
    attrs: [
      {
        selector: '.site-nav__logo',
        attr: 'aria-label',
        values: {
          en: 'Noir & Gold Cafe Home',
          ro: 'Noir & Gold Cafe Acasa'
        }
      },
      {
        selector: '.gallery__nav',
        attr: 'aria-label',
        values: {
          en: 'Gallery navigation',
          ro: 'Navigare galerie'
        }
      }
    ]
  },
  'about.php': {
    title: {
      en: 'About | Noir & Gold Cafe',
      ro: 'Despre | Noir & Gold Cafe'
    },
    description: {
      en: 'About Noir & Gold Cafe - our story, values, and origin.',
      ro: 'Despre Noir & Gold Cafe - povestea, valorile si originea noastra.'
    },
    texts: {
      '.page-hero__title': {
        en: 'Our Story in Noir & Gold',
        ro: 'Povestea Noastra in Noir & Gold'
      },
      '.page-hero__subtitle': {
        en: 'A modern-luxury cafe rooted in craft, hospitality, and timeless atmosphere.',
        ro: 'O cafenea modern-luxury bazata pe maiestrie, ospitalitate si o atmosfera atemporala.'
      },
      '.about-story__title': {
        en: 'Story',
        ro: 'Poveste'
      },
      '.about-story__text': {
        en: 'Noir & Gold Cafe began with a simple vision: pair exceptional coffee with refined design and warm service. Every cup is prepared with precision, every detail chosen to create an experience that feels both intimate and elevated.',
        ro: 'Noir & Gold Cafe a inceput cu o viziune simpla: sa imbine cafeaua exceptionala cu design rafinat si servicii calde. Fiecare ceasca este pregatita cu precizie, iar fiecare detaliu este ales pentru a crea o experienta intima si elevata.'
      },
      '.about-values__title': {
        en: 'Values',
        ro: 'Valori'
      },
      '.about-values__grid .about-values__card:nth-of-type(1) .about-values__card-title': {
        en: 'Craft First',
        ro: 'Maiestrie pe Primul Loc'
      },
      '.about-values__grid .about-values__card:nth-of-type(1) .about-values__card-text': {
        en: 'Intentional brewing and culinary precision in every service.',
        ro: 'Preparare intentionata si precizie culinara in fiecare servire.'
      },
      '.about-values__grid .about-values__card:nth-of-type(2) .about-values__card-title': {
        en: 'Guest-Centered',
        ro: 'Orientat spre Oaspete'
      },
      '.about-values__grid .about-values__card:nth-of-type(2) .about-values__card-text': {
        en: 'Personal hospitality designed around comfort and elegance.',
        ro: 'Ospitalitate personala construita in jurul confortului si elegantei.'
      },
      '.about-values__grid .about-values__card:nth-of-type(3) .about-values__card-title': {
        en: 'Quality Sourcing',
        ro: 'Selectie de Calitate'
      },
      '.about-values__grid .about-values__card:nth-of-type(3) .about-values__card-text': {
        en: 'Thoughtfully selected beans and ingredients from trusted partners.',
        ro: 'Boabe si ingrediente atent selectate de la parteneri de incredere.'
      },
      '.about-values__grid .about-values__card:nth-of-type(4) .about-values__card-title': {
        en: 'Atmosphere',
        ro: 'Atmosfera'
      },
      '.about-values__grid .about-values__card:nth-of-type(4) .about-values__card-text': {
        en: 'A distinct setting where mornings glow and evenings linger.',
        ro: 'Un cadru distinct in care diminetile stralucesc, iar serile raman memorabile.'
      },
      '.about-origin__title': {
        en: 'Origin',
        ro: 'Origine'
      },
      '.about-origin__text': {
        en: 'Our coffee program celebrates single-origin character and seasonal profiles. From origin to cup, we focus on transparency, freshness, and a flavor experience that feels both bold and balanced.',
        ro: 'Programul nostru de cafea celebreaza caracterul single-origin si profilurile sezoniere. De la origine pana in ceasca, ne concentram pe transparenta, prospetime si o experienta gustativa indrazneata si echilibrata.'
      },
      '.about-quote__text': {
        en: '"Luxury is not excess - it is intention in every detail."',
        ro: '"Luxul nu inseamna exces - inseamna intentie in fiecare detaliu."'
      },
      '.about-cta__title': {
        en: 'Discover the Menu',
        ro: 'Descopera Meniul'
      },
      '.about-cta__subtitle': {
        en: 'Explore signature coffee, elegant desserts, and seasonal favorites.',
        ro: 'Exploreaza cafeaua noastra emblematica, deserturile elegante si preferatele sezoniere.'
      },
      '.about-cta .btn': {
        en: 'Explore Menu',
        ro: 'Descopera Meniul'
      }
    },
    attrs: [
      {
        selector: '.site-nav__logo',
        attr: 'aria-label',
        values: {
          en: 'Noir & Gold Cafe Home',
          ro: 'Noir & Gold Cafe Acasa'
        }
      },
      {
        selector: '.about-story__image',
        attr: 'aria-label',
        values: {
          en: 'Story placeholder image',
          ro: 'Imagine reprezentativa poveste'
        }
      },
      {
        selector: '.about-origin__image',
        attr: 'aria-label',
        values: {
          en: 'Origin placeholder image',
          ro: 'Imagine reprezentativa origine'
        }
      },
      {
        selector: '.about-quote',
        attr: 'aria-label',
        values: {
          en: 'Brand quote',
          ro: 'Citat de brand'
        }
      }
    ]
  },
  'reserve.php': {
    title: {
      en: 'Contact | Noir & Gold Cafe',
      ro: 'Contact | Noir & Gold Cafe'
    },
    description: {
      en: 'Contact and reservations for Noir & Gold Cafe.',
      ro: 'Contact si rezervari pentru Noir & Gold Cafe.'
    },
    texts: {
      '.page-hero__title': {
        en: 'Reserve & Contact',
        ro: 'Rezervari si Contact'
      },
      '.page-hero__subtitle': {
        en: 'Book your table and let us craft your next Noir & Gold moment.',
        ro: 'Rezerva-ti masa si lasa-ne sa cream urmatorul tau moment Noir & Gold.'
      },
      '.contact-reservation__title': {
        en: 'Reservation Form',
        ro: 'Formular de Rezervare'
      },
      'label[for="name"]': {
        en: 'Full Name',
        ro: 'Nume Complet'
      },
      'label[for="phone"]': {
        en: 'Phone',
        ro: 'Telefon'
      },
      'label[for="email"]': {
        en: 'Email (optional)',
        ro: 'Email (optional)'
      },
      'label[for="date"]': {
        en: 'Date',
        ro: 'Data'
      },
      'label[for="time"]': {
        en: 'Time',
        ro: 'Ora'
      },
      'label[for="guests"]': {
        en: 'Guests',
        ro: 'Numar Oaspeti'
      },
      'label[for="area"]': {
        en: 'Preferred Area',
        ro: 'Zona Preferata'
      },
      '#area option[value=""]': {
        en: 'Select area',
        ro: 'Selecteaza zona'
      },
      '#area option[value="main-lounge"]': {
        en: 'Main Lounge',
        ro: 'Lounge Principal'
      },
      '#area option[value="window"]': {
        en: 'Window Seating',
        ro: 'La Fereastra'
      },
      '#area option[value="private-corner"]': {
        en: 'Private Corner',
        ro: 'Colt Privat'
      },
      '#area option[value="outdoor"]': {
        en: 'Outdoor Terrace',
        ro: 'Terasa Exterioara'
      },
      'label[for="note"]': {
        en: 'Message',
        ro: 'Mesaj'
      },
      '.reservation-form__submit': {
        en: 'Submit Reservation',
        ro: 'Trimite Rezervarea'
      },
      '.contact-info__title': {
        en: 'Contact Info',
        ro: 'Informatii de Contact'
      },
      '.contact-info__card:nth-of-type(1) .contact-info__card-title': {
        en: 'Call',
        ro: 'Telefon'
      },
      '.contact-info__card:nth-of-type(2) .contact-info__card-title': {
        en: 'Email',
        ro: 'Email'
      },
      '.contact-info__card:nth-of-type(3) .contact-info__card-title': {
        en: 'Visit',
        ro: 'Adresa'
      },
      '.contact-map__location': {
        en: '123 Luxury Avenue, Chisinau, Moldova',
        ro: '123 Luxury Avenue, Chisinau, Moldova'
      },
      '.contact-map__link': {
        en: 'Open in Google Maps',
        ro: 'Deschide in Google Maps'
      },
      '.contact-map__title': {
        en: 'Find Us',
        ro: 'Ne Gasesti Aici'
      }
    },
    attrs: [
      {
        selector: '.site-nav__logo',
        attr: 'aria-label',
        values: {
          en: 'Noir & Gold Cafe Home',
          ro: 'Noir & Gold Cafe Acasa'
        }
      },
      {
        selector: '.reservation-form__textarea',
        attr: 'placeholder',
        values: {
          en: 'Special requests or notes',
          ro: 'Cerinte speciale sau observatii'
        }
      },
      {
        selector: '.contact-map__frame',
        attr: 'title',
        values: {
          en: 'Google Maps location for Noir & Gold Cafe',
          ro: 'Locatia Noir & Gold Cafe in Google Maps'
        }
      }
    ],
    useContactAddress: true
  },
  'experience.php': {
    title: {
      en: 'Experience | Noir & Gold Cafe',
      ro: 'Experienta | Noir & Gold Cafe'
    },
    description: {
      en: 'Experience Noir & Gold Cafe - moments, events, and guest stories.',
      ro: 'Experienta Noir & Gold Cafe - momente, evenimente si povesti ale oaspetilor.'
    },
    texts: {
      '.page-hero__title': {
        en: 'A Day at Noir & Gold',
        ro: 'O Zi la Noir & Gold'
      },
      '.page-hero__subtitle': {
        en: 'From sunrise rituals to evening conversations, each hour has its own mood.',
        ro: 'De la ritualurile diminetii pana la conversatiile serii, fiecare ora are propria stare.'
      },
      '.experience-cards__title': {
        en: 'Signature Moments',
        ro: 'Momente Emblematice'
      },
      '.experience-card:nth-of-type(1) .experience-card__title': {
        en: 'Morning Ritual',
        ro: 'Ritual de Dimineata'
      },
      '.experience-card:nth-of-type(1) .experience-card__text': {
        en: 'Bright aromas, calm interiors, and a focused start with handcrafted coffee.',
        ro: 'Arome luminoase, interioare calme si un inceput concentrat cu cafea pregatita artizanal.'
      },
      '.experience-card:nth-of-type(2) .experience-card__title': {
        en: 'Afternoon Focus',
        ro: 'Focus de Dupa-amiaza'
      },
      '.experience-card:nth-of-type(2) .experience-card__text': {
        en: 'A refined space for work, meetings, and thoughtful midday breaks.',
        ro: 'Un spatiu rafinat pentru lucru, intalniri si pauze de pranz bine meritate.'
      },
      '.experience-card:nth-of-type(3) .experience-card__title': {
        en: 'Evening Lounge',
        ro: 'Lounge de Seara'
      },
      '.experience-card:nth-of-type(3) .experience-card__text': {
        en: 'Ambient lighting and elegant pairings for slow, memorable evenings.',
        ro: 'Iluminare ambientala si combinatii elegante pentru seri lente si memorabile.'
      },
      '.experience-gallery__title': {
        en: 'Gallery',
        ro: 'Galerie'
      },
      '.experience-events__title': {
        en: 'Events',
        ro: 'Evenimente'
      },
      '.experience-events__item:nth-of-type(1) .experience-events__item-title': {
        en: 'Coffee Tasting Evening',
        ro: 'Seara de Degustare Cafea'
      },
      '.experience-events__item:nth-of-type(1) .experience-events__item-text': {
        en: 'A guided exploration of seasonal single-origin selections.',
        ro: 'O explorare ghidata a selectiilor sezoniere single-origin.'
      },
      '.experience-events__item:nth-of-type(2) .experience-events__item-title': {
        en: 'Acoustic Lounge Nights',
        ro: 'Seri Acustice Lounge'
      },
      '.experience-events__item:nth-of-type(2) .experience-events__item-text': {
        en: 'Live soft sets paired with curated dessert and coffee menus.',
        ro: 'Seturi live relaxate, alaturi de selectie curatoriata de deserturi si cafea.'
      },
      '.experience-events__item:nth-of-type(3) .experience-events__item-title': {
        en: 'Weekend Brunch Sessions',
        ro: 'Sesiuni Brunch de Weekend'
      },
      '.experience-events__item:nth-of-type(3) .experience-events__item-text': {
        en: 'Extended brunch service with rotating chef specials.',
        ro: 'Serviciu de brunch extins cu preparate speciale rotative ale chef-ului.'
      },
      '.experience-testimonials__title': {
        en: 'Testimonials',
        ro: 'Testimoniale'
      },
      '.experience-testimonial:nth-of-type(1) .experience-testimonial__text': {
        en: '"The most elegant cafe atmosphere in the city - every detail feels intentional."',
        ro: '"Cea mai eleganta atmosfera de cafenea din oras - fiecare detaliu pare intentionat."'
      },
      '.experience-testimonial:nth-of-type(1) .experience-testimonial__author': {
        en: '- Guest A',
        ro: '- Oaspete A'
      },
      '.experience-testimonial:nth-of-type(2) .experience-testimonial__text': {
        en: '"From espresso quality to service warmth, Noir & Gold is consistently exceptional."',
        ro: '"De la calitatea espresso-ului la caldura serviciului, Noir & Gold este constant exceptional."'
      },
      '.experience-testimonial:nth-of-type(2) .experience-testimonial__author': {
        en: '- Guest B',
        ro: '- Oaspete B'
      },
      '.experience-testimonial:nth-of-type(3) .experience-testimonial__text': {
        en: '"Perfect for both focused afternoons and relaxed evening meetups."',
        ro: '"Perfect atat pentru dupa-amieze concentrate, cat si pentru intalniri relaxate de seara."'
      },
      '.experience-testimonial:nth-of-type(3) .experience-testimonial__author': {
        en: '- Guest C',
        ro: '- Oaspete C'
      },
      '.experience-cta__title': {
        en: 'Reserve Your Experience',
        ro: 'Rezerva-ti Experienta'
      },
      '.experience-cta__subtitle': {
        en: 'Let us prepare a table for your next visit.',
        ro: 'Lasa-ne sa pregatim o masa pentru urmatoarea ta vizita.'
      },
      '.experience-cta .btn': {
        en: 'Reserve a Table',
        ro: 'Rezerva o Masa'
      }
    },
    attrs: [
      {
        selector: '.site-nav__logo',
        attr: 'aria-label',
        values: {
          en: 'Noir & Gold Cafe Home',
          ro: 'Noir & Gold Cafe Acasa'
        }
      },
      {
        selector: '.experience-card:nth-of-type(1) .experience-card__image',
        attr: 'aria-label',
        values: {
          en: 'Morning Ritual placeholder image',
          ro: 'Imagine ritual de dimineata'
        }
      },
      {
        selector: '.experience-card:nth-of-type(2) .experience-card__image',
        attr: 'aria-label',
        values: {
          en: 'Afternoon Focus placeholder image',
          ro: 'Imagine focus de dupa-amiaza'
        }
      },
      {
        selector: '.experience-card:nth-of-type(3) .experience-card__image',
        attr: 'aria-label',
        values: {
          en: 'Evening Lounge placeholder image',
          ro: 'Imagine lounge de seara'
        }
      }
    ]
  },
  'menu.php': {
    title: {
      en: 'Menu | Noir & Gold Cafe',
      ro: 'Meniu | Noir & Gold Cafe'
    },
    description: {
      en: 'Menu at Noir & Gold Cafe - espresso, signature coffee, desserts, and brunch.',
      ro: 'Meniu la Noir & Gold Cafe - espresso, cafea signature, deserturi si brunch.'
    },
    texts: {
      '.page-hero__title': {
        en: 'Curated Menu',
        ro: 'Meniu Curatoriat'
      },
      '.page-hero__subtitle': {
        en: 'From refined espresso rituals to indulgent desserts and elegant brunch plates.',
        ro: 'De la ritualuri rafinate de espresso la deserturi indulgente si preparate elegante de brunch.'
      },
      '.menu-header__title': {
        en: 'Crafted for Every Moment',
        ro: 'Creat pentru Fiecare Moment'
      },
      '.menu-header__text': {
        en: 'Our offerings are balanced between classic precision and modern flavor expression.',
        ro: 'Oferta noastra echilibreaza precizia clasica cu expresia moderna a gustului.'
      },
      '.menu-featured__desc': {
        en: 'Vanilla bean gelato, double espresso, caramel dust, and gold-hued crisp.',
        ro: 'Gelato cu vanilie, espresso dublu, pudra de caramel si crocant auriu.'
      }
    },
    attrs: [
      {
        selector: '.site-nav__logo',
        attr: 'aria-label',
        values: {
          en: 'Noir & Gold Cafe Home',
          ro: 'Noir & Gold Cafe Acasa'
        }
      },
      {
        selector: '.menu-featured__image',
        attr: 'aria-label',
        values: {
          en: 'Featured item placeholder image',
          ro: 'Imagine produs recomandat'
        }
      }
    ],
    menuToggleText: {
      en: 'Description',
      ro: 'Descriere'
    },
    menuDescriptions: {
      '#desc-noir-espresso .menu-list__desc': {
        en: 'Single-origin shot with dark cocoa and toasted almond finish.',
        ro: 'Shot single-origin cu cacao neagra si final de migdale prajite.'
      },
      '#desc-ristretto-duo .menu-list__desc': {
        en: 'Short, concentrated twin pull for bold aromatic depth.',
        ro: 'Extractie dubla scurta si concentrata pentru profunzime aromatica intensa.'
      },
      '#desc-macchiato-classico .menu-list__desc': {
        en: 'Velvet microfoam over intense espresso for balanced strength.',
        ro: 'Microspuma catifelata peste espresso intens pentru un gust echilibrat.'
      },
      '#desc-golden-latte .menu-list__desc': {
        en: 'Turmeric-honey infusion with silky milk and warm spice notes.',
        ro: 'Infuzie de turmeric si miere cu lapte catifelat si note calde de condimente.'
      },
      '#desc-velvet-mocha .menu-list__desc': {
        en: 'Dark chocolate ganache blended with espresso and steamed milk.',
        ro: 'Ganache de ciocolata neagra blenduit cu espresso si lapte aburit.'
      },
      '#desc-noir-honey-flat-white .menu-list__desc': {
        en: 'Double ristretto, microfoam milk, and subtle floral honey.',
        ro: 'Ristretto dublu, lapte cu microspuma si miere florala subtila.'
      },
      '#desc-nitro-noir .menu-list__desc': {
        en: 'Creamy nitrogen-infused cold brew with velvety texture.',
        ro: 'Cold brew infuzat cu azot, cremos si cu textura catifelata.'
      },
      '#desc-amber-tonic-espresso .menu-list__desc': {
        en: 'Espresso over tonic with citrus peel and botanical lift.',
        ro: 'Espresso peste tonic cu coaja de citrice si note botanice.'
      },
      '#desc-iced-velvet-latte .menu-list__desc': {
        en: 'Chilled espresso latte layered with caramelized cream.',
        ro: 'Latte rece cu espresso, stratificat cu crema caramelizata.'
      },
      '#desc-gold-dust-tiramisu .menu-list__desc': {
        en: 'Mascarpone layers, espresso sponge, and cocoa veil.',
        ro: 'Straturi de mascarpone, blat cu espresso si voal de cacao.'
      },
      '#desc-dark-velvet-tart .menu-list__desc': {
        en: 'Bittersweet chocolate tart with toasted hazelnut praline.',
        ro: 'Tarta de ciocolata amaruie cu pralina de alune prajite.'
      },
      '#desc-citrus-creme-choux .menu-list__desc': {
        en: 'Light choux pastry filled with vanilla-citrus cream.',
        ro: 'Choux usor umplut cu crema de vanilie si citrice.'
      },
      '#desc-brioche-royale-toast .menu-list__desc': {
        en: 'Golden brioche, seasonal fruits, vanilla cream, and maple glaze.',
        ro: 'Briosa aurie, fructe de sezon, crema de vanilie si glazura de artar.'
      },
      '#desc-avocado-noir .menu-list__desc': {
        en: 'Sourdough, smashed avocado, poached egg, and chili threads.',
        ro: 'Paine sourdough, avocado zdrobit, ou posat si fire de chili.'
      },
      '#desc-smoked-salmon-croissant .menu-list__desc': {
        en: 'Buttery croissant, herb cream cheese, and cured salmon ribbons.',
        ro: 'Croissant cu unt, crema de branza cu ierburi si fasii de somon maturat.'
      }
    }
  }
};

const getPageName = () => {
  const path = window.location.pathname;
  const file = path.substring(path.lastIndexOf('/') + 1);
  // Static snapshot pages (.html) share the translations of their PHP sources.
  return (file || 'index.php').replace(/\.html$/, '.php');
};

const getStoredLanguage = () => {
  try {
    const stored = window.localStorage.getItem(LANGUAGE_STORAGE_KEY);
    if (stored && SUPPORTED_LANGUAGES.includes(stored)) {
      return stored;
    }
  } catch (error) {
  }
  return 'en';
};

const storeLanguage = (language) => {
  try {
    window.localStorage.setItem(LANGUAGE_STORAGE_KEY, language);
  } catch (error) {
  }
};

const setText = (selector, value) => {
  const element = document.querySelector(selector);
  if (element && typeof value === 'string') {
    element.textContent = value;
  }
};

const setAttr = (selector, attr, value) => {
  const element = document.querySelector(selector);
  if (element && typeof value === 'string') {
    element.setAttribute(attr, value);
  }
};

const applyCommonTranslations = (language, pageName) => {
  const footerAddressSelector = '.site-footer__address';
  const addressValues = pageName === 'reserve.php'
    ? COMMON_TRANSLATIONS.footer.addressContact
    : COMMON_TRANSLATIONS.footer.address;

  setText(footerAddressSelector, addressValues[language]);
  setText('.site-footer__hours-block .site-footer__heading', COMMON_TRANSLATIONS.footer.hoursTitle[language]);
  setText('.site-footer__hours-block .site-footer__text:nth-of-type(1)', COMMON_TRANSLATIONS.footer.weekdayHours[language]);
  setText('.site-footer__hours-block .site-footer__text:nth-of-type(2)', COMMON_TRANSLATIONS.footer.weekendHours[language]);
  setText('.site-footer__social-block .site-footer__heading', COMMON_TRANSLATIONS.footer.socialTitle[language]);
  setText('.site-footer__copyright', COMMON_TRANSLATIONS.footer.copyright[language]);
  setAttr('.site-footer__social-item:nth-of-type(1) .site-footer__social-link', 'aria-label', COMMON_TRANSLATIONS.footer.instagramAria[language]);
  setAttr('.site-footer__social-item:nth-of-type(2) .site-footer__social-link', 'aria-label', COMMON_TRANSLATIONS.footer.facebookAria[language]);
  setAttr('.site-nav', 'aria-label', COMMON_TRANSLATIONS.navAria[language]);
};

const applyPageTranslations = (language, pageName) => {
  const config = PAGE_TRANSLATIONS[pageName];
  if (!config) {
    return;
  }

  if (config.title && config.title[language]) {
    document.title = config.title[language];
  }

  const metaDescription = document.querySelector('meta[name="description"]');
  if (metaDescription && config.description && config.description[language]) {
    metaDescription.setAttribute('content', config.description[language]);
  }

  if (config.texts) {
    Object.entries(config.texts).forEach(([selector, values]) => {
      setText(selector, values[language]);
    });
  }

  if (config.attrs) {
    config.attrs.forEach((entry) => {
      setAttr(entry.selector, entry.attr, entry.values[language]);
    });
  }

  if (config.menuDescriptions) {
    Object.entries(config.menuDescriptions).forEach(([selector, values]) => {
      setText(selector, values[language]);
    });
  }

  if (config.menuToggleText) {
    document.querySelectorAll('.menu-product__toggle-text').forEach((toggleText) => {
      toggleText.textContent = config.menuToggleText[language];
    });
  }
};

const updateLanguageButton = (language) => {
  const button = document.querySelector('[data-language-toggle]');
  if (!button) {
    return;
  }

  const isEnglish = language === 'en';
  button.textContent = isEnglish ? 'RO' : 'EN';
  button.setAttribute('aria-label', isEnglish ? 'Switch language to Romanian' : 'Comuta limba in engleza');
};

const applyLanguage = (language) => {
  const pageName = getPageName();
  document.documentElement.lang = language;
  applyCommonTranslations(language, pageName);
  applyPageTranslations(language, pageName);
  updateLanguageButton(language);
  document.dispatchEvent(new CustomEvent('languagechange', { detail: { language } }));
};

document.addEventListener('DOMContentLoaded', () => {
  let activeLanguage = getStoredLanguage();
  applyLanguage(activeLanguage);

  const button = document.querySelector('[data-language-toggle]');
  if (!button) {
    return;
  }

  button.addEventListener('click', () => {
    activeLanguage = activeLanguage === 'en' ? 'ro' : 'en';
    storeLanguage(activeLanguage);
    applyLanguage(activeLanguage);
  });
});
