(function(){
  const addDays = (d, n) => { const x = new Date(d); x.setDate(x.getDate() + n); return x; };
SQ.util = {addDays};
  SQ.hoursFor = function (date) {
    const m = date.getMonth() + 1, wd = date.getDay();
    if (m >= 6 && m <= 8) return [10, 19];
    if (wd === 2) return null;                      // Tuesday closed (winter)
    return (wd === 0 || wd === 1 || wd === 3) ? [9, 17] : [10, 18];
  };

  const G = (slug, name, name_ar, cat, icon, hue) => ({ slug, name, name_ar, cat, icon, hue });
  SQ.exhibitions = [
    G('air-flight', 'Air and Flight', 'الجو والطيران', 'science', 'plane', 200),
    G('math', 'Math', 'الرياضيات', 'science', 'shapes', 265),
    G('electricity', 'Electricity and Magnets', 'الكهرباء والمغناطيس', 'science', 'zap', 45),
    G('stars-space', 'Stars and Space', 'النجوم والفضاء', 'science', 'star', 240),
    G('light-optics', 'Light and Optics', 'الضوء والعدسات', 'science', 'sun', 30),
    G('tech', 'Tech & Communications', 'التكنولوجيا', 'science', 'cpu', 190),
    G('fitness', 'Fitness', 'اللياقة البدنية', 'body', 'heart', 350),
    G('machines', 'Machines', 'الآلات', 'science', 'cog', 20),
    G('human-body', 'The Human Body', 'جسم الإنسان', 'body', 'heart', 5),
    G('ancient-times', 'Ancient Times', 'العصور القديمة', 'heritage', 'landmark', 35),
    G('water-energy', 'Water & Energy', 'المياه والطاقة', 'science', 'drop', 195),
    G('express', 'Express Yourself', 'عبّر عن نفسك', 'creativity', 'palette', 320),
    G('biodiversity', 'Biodiversity in Jordan', 'التنوع الحيوي في الأردن', 'heritage', 'leaf', 120),
    G('construction', 'Construction', 'البناء', 'life', 'blocks', 28),
    G('garage', 'Garage', 'المرآب', 'life', 'cog', 210),
    G('police', 'The Police Station', 'الشرطة', 'life', 'shield', 220),
    G('bank', 'The Bank', 'البنك', 'life', 'coins', 150),
    G('supermarket', 'The Supermarket', 'السوبرماركت', 'life', 'cart', 95),
    G('once-upon', 'Once Upon a Shape', 'كان يا مكان', 'little', 'shapes', 300),
    G('tinkering', 'The Tinkering Studio', 'استديو التنكرة', 'creativity', 'cog', 15),
    G('climbing', 'Climbing', 'التسلّق', 'body', 'mountain', 140),
    G('library', 'Library', 'المكتبة', 'creativity', 'book', 260),
    G('secret-garden', 'The Secret Garden', 'الحديقة السرية', 'heritage', 'leaf', 110),
    G('art-studio', 'The Art Studio', 'استديو الفن', 'creativity', 'palette', 330),
    G('tiny-tots', 'Tiny Tots Space', 'زاوية الصغار الصغار', 'little', 'star', 50),
  ];
  SQ.galleryCats = {
    science: ['Science & discovery', 'العلوم والاكتشاف'], body: ['Body & movement', 'الجسم والحركة'],
    life: ['Everyday life', 'الحياة اليومية'], creativity: ['Creativity', 'الإبداع'],
    heritage: ['Nature & heritage', 'الطبيعة والتراث'], little: ['Little ones', 'للصغار'],
  };
  SQ.programs = [
    ['Families and schools', 'زيارات العائلات والمدارس'], ['Outreach', 'البرامج المجتمعية'], ['CMJ Academy', 'أكاديمية المتحف'],
    ['Online learning platform', 'منصة التعلم التفاعلي'], ['Birthdays and rentals', 'أعياد الميلاد والتأجيرات'],
    ['Mobile Children’s Museum', 'متحف الأطفال المتنقل'], ['CMJ Experts consultancy', 'الخدمات الاستشارية'],
    ['World Children’s Month', 'شهر الطفل العالمي'],
  ];
  SQ.rules = [
    ['Children must be accompanied by a parent or authorised adult at all times.', 'يجب أن يرافق الأطفالَ أحدُ الوالدين أو شخص بالغ مخوّل طوال الوقت.'],
    ['Running in exhibit halls is not allowed.', 'يُمنع الركض في قاعات العرض.'],
    ['Food and drinks only in designated areas, such as the restaurant.', 'الطعام والشراب في الأماكن المخصصة فقط كالمطعم.'],
    ['Smoking is prohibited everywhere, including outdoor areas.', 'يُمنع التدخين في كل مكان بما فيه المناطق الخارجية.'],
    ['Please respect other visitors and take care of the exhibits.', 'يُرجى احترام الزوار الآخرين والمحافظة على المعروضات.'],
    ['Avoid bringing personal belongings; the museum is not responsible for lost items.', 'يُفضّل عدم إحضار مقتنيات شخصية، والمتحف غير مسؤول عن المفقودات.'],
  ];
  SQ.faq = [
    ['Do I need to book in advance?', 'هل أحتاج إلى الحجز مسبقًا؟', 'In the Smart Queue proposal, booking a time slot guarantees your place and lets you skip the line at the entrance. Today, the museum sells tickets through its official ticket portal.', 'في مقترح الطابور الذكي، يضمن حجز الفترة مكانك ويجنّبك الانتظار عند المدخل. حاليًا يبيع المتحف التذاكر عبر بوابته الرسمية.'],
    ['Does one booking cover my whole family?', 'هل يغطي حجز واحد كل العائلة؟', 'Yes. One booking number and one QR code cover the whole group. Capacity is counted by visitors, so a family of four uses four places.', 'نعم. رقم حجز واحد ورمز QR واحد يغطيان المجموعة كلها. تُحسب السعة بعدد الزوار، فالعائلة المكونة من أربعة تشغل أربعة أماكن.'],
    ['When is the museum closed?', 'متى يُغلق المتحف؟', 'In winter (1 September – 31 May) the museum is closed on Tuesdays. Check the opening hours page, as hours can change.', 'في الشتاء (1 أيلول – 31 أيار) يُغلق المتحف أيام الثلاثاء. راجع صفحة ساعات العمل لأنها قد تتغيّر.'],
    ['Do children under one need a ticket?', 'هل يحتاج الأطفال دون السنة إلى تذكرة؟', 'They enter free, but in Smart Queue they still count as a visitor for slot capacity.', 'يدخلون مجانًا، لكنهم يُحتسبون ضمن سعة الفترة في الطابور الذكي.'],
    ['What happens to my children’s passport points?', 'ماذا يحدث لنقاط جواز أطفالي؟', 'Points keep adding up across visits and are never spent. Rewards unlock automatically when a child reaches each milestone.', 'تتراكم النقاط عبر الزيارات ولا تُصرف أبدًا، وتُمنح المكافآت تلقائيًا عند وصول الطفل إلى كل مرحلة.'],
    ['Is this the museum’s official booking system?', 'هل هذا نظام الحجز الرسمي للمتحف؟', 'No. Smart Queue is a proposed graduation project. For real tickets, use the museum’s official channels.', 'لا. الطابور الذكي مشروع تخرج مقترح. للتذاكر الحقيقية استخدم القنوات الرسمية للمتحف.'],
  ];
})();
