window.SQ = {};
SQ.config = { museum: {
    name_en: "Children's Museum Jordan", name_ar: 'متحف الأطفال الأردني',
    phone: '+962 6 541 1479', phoneHref: 'tel:+96265411479',
    address_en: 'King Abdullah II St, C208, Amman, Jordan',
    address_ar: 'شارع الملك عبدالله الثاني، C208، عمّان، الأردن',
    website: 'https://cmj.jo/',
    visitPage: 'https://cmj.jo/visit-us/',
    ticketsPortal: 'https://cmjportal.com/',
    maps: 'https://www.google.com/maps/search/?api=1&query=Children%27s+Museum+Jordan+Amman',
    social: {
      facebook: 'https://www.facebook.com/ChildrensMuseumJO/',
      instagram: 'https://www.instagram.com/childrenmuseum/',
      x: 'https://twitter.com/childrenmuseum',
      youtube: 'https://www.youtube.com/childrensmuseumjo',
      linkedin: "https://www.linkedin.com/company/children's-museum-jordan/",
    },
    hours: [
      { k: 'hours_winter', range: '1 Sep – 31 May', rows: [['hours_sun_wed', '9:00 – 17:00'], ['hours_thu_sat', '10:00 – 18:00'], ['hours_tue', 'closed']] },
      { k: 'hours_summer', range: '1 Jun – 31 Aug', rows: [['hours_daily', '10:00 – 19:00']] },
      { k: 'hours_ramadan', range: '', rows: [['hours_daily', '9:30 – 15:30']] },
      { k: 'hours_openday', range: '', rows: [['hours_first_sat', '10:15 – 17:30']] },
    ],
}, media: {
    /* Story plates (landing) */
    arrivalVideo: { source: 'Needed: official exterior / arrival footage' },
    exterior: { remote: 'https://cmj.jo/wp-content/uploads/2026/10/Thmbnails_Outdoor-Play-Area.png', label: 'Museum exterior', label_ar: 'واجهة المتحف', tone: 'sky', source: 'Needed: assets/images/exterior.jpg (official). Fallback: cmj.jo Outdoor Play Area' },
    entrance: { label: 'Museum entrance', label_ar: 'مدخل المتحف', tone: 'sun', source: 'Needed: assets/images/entrance.jpg (official, front-facing, landscape)' },
    interior: { remote: 'https://cmj.jo/wp-content/uploads/2021/01/Exhibits-1-scaled.jpg', label: 'Museum interior', label_ar: 'داخل المتحف', tone: 'mint', source: 'cmj.jo homepage' },
    /* Discovery + pages */
    exhibits: { remote: 'https://cmj.jo/wp-content/uploads/2021/01/Exhibits-1-scaled.jpg', label: 'Exhibition halls', label_ar: 'قاعات العرض', tone: 'mint', source: 'cmj.jo homepage' },
    outdoor: { remote: 'https://cmj.jo/wp-content/uploads/2026/10/Thmbnails_Outdoor-Play-Area.png', label: 'Outdoor Play Area', label_ar: 'منطقة اللعب الخارجية', tone: 'sky', source: 'cmj.jo homepage' },
    mobile: { remote: 'https://cmj.jo/wp-content/uploads/elementor/thumbs/MM-2019-scaled-p49tcrmimkba7nkxl61zgwg7nbmdgxatauuhzope0w.jpg', label: 'Mobile Children’s Museum', label_ar: 'متحف الأطفال المتنقل', tone: 'coral', source: 'cmj.jo homepage' },
    energy: { remote: 'https://cmj.jo/wp-content/uploads/2021/03/energy-2.jpg', label: 'Energy Around Us', label_ar: 'الطاقة من حولنا', tone: 'sun', source: 'cmj.jo/exhibits' },
    family: { label: 'Families exploring', label_ar: 'عائلات تستكشف', tone: 'coral', source: 'Needed: assets/images/family-visit.jpg (official, with consent)' },
    logo: { remote: 'https://cmj.jo/wp-content/uploads/2021/03/image.png', source: 'cmj.jo header logo' },
  } };
