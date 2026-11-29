<?php

declare(strict_types=1);

/**
 * Track 1 "Sayohatchilar va xalqaro talabalar": four more lessons for the
 * "Sayohatchilar uchun o‘zbek tili" course, same shape as travel_course_lessons().
 * Data only; seeding is done elsewhere.
 */
function travel_v6_lessons(): array
{
    return [
        [
            'title' => 'Salomlashish va tanishish',
            'title_en' => 'Greetings and introductions',
            'icon' => 'users',
            'duration' => 6,
            'objective' => 'O‘zini tanishtirish: ism, qayerdan kelgani, talaba yoki sayyoh ekanini aytish va suhbatni boshlash.',
            'summary' => 'Yangi tanishlar bilan birinchi suhbat: ismingiz, qayerdan kelganingiz va nima qilayotganingiz. Your first small talk: your name, where you are from and why you are here.',
            'reading_uz' => "— Assalomu alaykum! Ismingiz nima?\n— Va alaykum assalom! Ismim Anna. Sizniki-chi?\n— Mening ismim Jasur. Qayerdansiz?\n— Men Germaniyadanman. Talabaman.\n— Tanishganimdan xursandman, Anna!\n— Men ham xursandman!",
            'reading_en' => "— Hello! What is your name?\n— Hello! My name is Anna. And yours?\n— My name is Jasur. Where are you from?\n— I am from Germany. I am a student.\n— Nice to meet you, Anna!\n— Nice to meet you too!",
            'culture_title' => '«Siz» — hurmat belgisi',
            'culture_note' => 'O‘zbeklar notanish odamga, ayniqsa yoshi kattaga, doim «siz» deb murojaat qilishadi; «sen» faqat yaqin do‘stlar va bolalarga aytiladi. Tanishuvdan keyin oila, sog‘liq va ish haqida so‘rash odatiy hol — bu qiziquvchanlik emas, samimiyat. Tip: always use «siz» with people you have just met.',
            'vocab' => [
                ['Ismim ...', 'My name is ...', 'Is-MIM', 'Ismim Anna.'],
                ['Ismingiz nima?', 'What is your name?', 'Is-min-GIZ ni-MA', 'Kechirasiz, ismingiz nima?'],
                ['Qayerdansiz?', 'Where are you from?', 'Qa-yer-DAN-siz', 'Siz qayerdansiz?'],
                ['...danman', 'I am from ...', 'DAN-man', 'Men Italiyadanman.'],
                ['Talabaman', 'I am a student', 'Ta-la-BA-man', 'Men talabaman, Toshkentda o‘qiyman.'],
                ['Tanishganimdan xursandman', 'Nice to meet you', 'Ta-nish-ga-nim-DAN khur-SAND-man', 'Tanishganimdan xursandman, Jasur!'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => 'Birovning ismini qanday so‘raysiz?', 'prompt_en' => 'How do you ask someone’s name?', 'options' => ['Qayerdansiz?', 'Ismingiz nima?', 'Necha pul?', 'Soat necha?'], 'correct' => 1, 'explanation' => '«Ismingiz nima?» — «What is your name?».'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning (introductions)', 'audio_text' => 'Tanishganimdan xursandman', 'options' => ['See you later', 'Nice to meet you', 'I am a student', 'Where are you from?'], 'correct' => 1, 'explanation' => '«Tanishganimdan xursandman» — «Nice to meet you».'],
                ['type' => 'build', 'prompt' => 'Gapni o‘zbekcha tuzing', 'prompt_en' => 'I am from England.', 'answer_text' => 'Men Angliyadanman', 'options' => ['talabaman', 'qayerdansiz'], 'explanation' => '«Men Angliyadanman» — «I am from England». «-dan» means «from».'],
                ['type' => 'choice', 'prompt' => '«Men talabaman» nimani bildiradi?', 'prompt_en' => 'What does «Men talabaman» mean?', 'options' => ['I am a tourist', 'I am a teacher', 'I am a student', 'I am a doctor'], 'correct' => 2, 'explanation' => '«Talaba» — «student», «-man» — «I am».'],
                ['type' => 'fill', 'prompt' => 'Bo‘sh joyni to‘ldiring: «___ Anna» (My name is)', 'prompt_en' => 'Fill in the blank: "___ Anna" (My name is)', 'answer_text' => 'ismim', 'explanation' => '«Ismim Anna» — «My name is Anna».'],
            ],
        ],
        [
            'title' => 'Ko‘chada yo‘l so‘rash',
            'title_en' => 'Asking the way on the street',
            'icon' => 'map-pin',
            'duration' => 6,
            'objective' => 'Joy qayerdaligini so‘rash, uzoq-yaqinligini bilish va oddiy yo‘l ko‘rsatmalarini tushunish.',
            'summary' => 'Shaharda adashdingizmi? Metro, bekat yoki muzeyni qanday so‘rashni o‘rganamiz. Lost in the city? Learn to ask for the metro, a bus stop or a museum.',
            'reading_uz' => "— Kechirasiz, metro qayerda?\n— Metro yaqin. To‘g‘riga yuring.\n— Uzoqmi? Piyoda borsa bo‘ladimi?\n— Yo‘q, uzoq emas. Piyoda besh daqiqa.\n— Avtobus bekati-chi?\n— Bekat o‘ng tomonda, bankning yonida.\n— Katta rahmat!",
            'reading_en' => "— Excuse me, where is the metro?\n— The metro is close. Go straight ahead.\n— Is it far? Can I walk there?\n— No, it is not far. Five minutes on foot.\n— And the bus stop?\n— The stop is on the right, next to the bank.\n— Thank you very much!",
            'culture_title' => 'Ko‘cha nomi emas, mo‘ljal',
            'culture_note' => 'O‘zbekistonda yo‘l ko‘pincha ko‘cha nomi bilan emas, «mo‘ljal» bilan tushuntiriladi: «bozorning yonida», «maktabning ro‘parasida». Taksichilar ham mo‘ljal so‘raydi. Toshkent metrosi bekatlari esa o‘zining chiroyli bezaklari bilan mashhur. Tip: ask «Mo‘ljal nima?» — "What is the landmark?"',
            'vocab' => [
                ['Uzoqmi?', 'Is it far?', 'U-zoq-MI', 'Kechirasiz, bekat uzoqmi?'],
                ['Yaqin', 'Near, close', 'Ya-QIN', 'Metro juda yaqin.'],
                ['Piyoda', 'On foot', 'Pi-yo-DA', 'Piyoda o‘n daqiqa.'],
                ['Bekat', 'Stop, station', 'Be-KAT', 'Avtobus bekati qayerda?'],
                ['O‘ng tomonda', 'On the right side', 'Ohng to-mon-DA', 'Bank o‘ng tomonda.'],
                ['Chap tomonda', 'On the left side', 'Chap to-mon-DA', 'Metro chap qo‘l tomonda.'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => '«Is it far?» o‘zbekcha qanday?', 'prompt_en' => 'How do you say "Is it far?"', 'options' => ['Yaqinmi?', 'Uzoqmi?', 'Qayerda?', 'Necha pul?'], 'correct' => 1, 'explanation' => '«Uzoqmi?» — «Is it far?».'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning (directions)', 'audio_text' => 'Chap tomonda', 'options' => ['On the right', 'On the left', 'Straight ahead', 'On foot'], 'correct' => 1, 'explanation' => '«Chap tomonda» — «On the left side».'],
                ['type' => 'build', 'prompt' => 'Gapni o‘zbekcha tuzing', 'prompt_en' => 'Where is the metro?', 'answer_text' => 'Metro qayerda', 'options' => ['yaqin', 'piyoda'], 'explanation' => '«Metro qayerda?» — «Where is the metro?».'],
                ['type' => 'choice', 'prompt' => 'Sizga «Piyoda besh daqiqa» deyishdi. Bu nima degani?', 'prompt_en' => 'You hear «Piyoda besh daqiqa». What does it mean?', 'options' => ['Five minutes by car', 'Five minutes on foot', 'Five stops away', 'Very far'], 'correct' => 1, 'explanation' => '«Piyoda» — «on foot», «besh daqiqa» — «five minutes».'],
                ['type' => 'fill', 'prompt' => '«Near» so‘zini o‘zbekcha yozing', 'prompt_en' => 'Write "near" in Uzbek', 'answer_text' => 'yaqin', 'explanation' => '«Yaqin» — «Near, close».'],
            ],
        ],
        [
            'title' => 'Samarqand, Buxoro va Xiva',
            'title_en' => 'Samarkand, Bukhara and Khiva',
            'icon' => 'landmark',
            'duration' => 7,
            'objective' => 'Shaharlar va diqqatga sazovor joylar haqida oddiy gaplashish, poyezd chiptasi so‘rash va «ko‘rmoqchiman» deyish.',
            'summary' => 'Buyuk Ipak yo‘lining qadimiy shaharlari: Registon, Ark, Ichan qal’a. The ancient Silk Road cities and how to talk about visiting them.',
            'reading_uz' => "— Samarqandga bitta chipta bering, iltimos.\n— Afrosiyobgami?\n— Ha. Men Registonni ko‘rmoqchiman.\n— Samarqand juda chiroyli shahar!\n— Keyin Buxoroga boraman: Ark va Po‘i Kalonni ko‘rmoqchiman.\n— Xivaga ham boring. Ichan qal’a juda qadimiy!",
            'reading_en' => "— One ticket to Samarkand, please.\n— On the Afrosiyob?\n— Yes. I want to see the Registan.\n— Samarkand is a very beautiful city!\n— Then I'll go to Bukhara: I want to see the Ark and Poi Kalon.\n— Go to Khiva too. Itchan Kala is very ancient!",
            'culture_title' => 'Afrosiyobga pasport bilan',
            'culture_note' => 'Afrosiyob — Toshkent, Samarqand va Buxoroni bog‘lovchi tezyurar poyezd: Toshkentdan Samarqandgacha taxminan ikki soat. Chiptalar tez tugaydi, shuning uchun ularni oldindan sotib olgan ma’qul. Chipta olishda va poyezdga chiqishda pasport so‘raladi. Masjidga kirganda yelka va tizzalar yopiq bo‘lishi kerak. Tip: book Afrosiyob tickets early and carry your passport.',
            'vocab' => [
                ['Shahar', 'City, town', 'Sha-HAR', 'Samarqand — qadimiy shahar.'],
                ['Qadimiy', 'Ancient', 'Qa-di-MIY', 'Xiva juda qadimiy shahar.'],
                ['Chiroyli', 'Beautiful', 'Chi-roy-LEE', 'Registon juda chiroyli!'],
                ['Masjid', 'Mosque', 'Mas-JID', 'Bu masjid juda katta.'],
                ['Madrasa', 'Madrasah (old Islamic school)', 'Mad-ra-SA', 'Registonda uchta madrasa bor.'],
                ['Ko‘rmoqchiman', 'I want to see', 'Kohr-moq-CHI-man', 'Men Arkni ko‘rmoqchiman.'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => 'Registon qaysi shaharda?', 'prompt_en' => 'Which city is the Registan in?', 'options' => ['Buxoro', 'Xiva', 'Samarqand', 'Toshkent'], 'correct' => 2, 'explanation' => 'Registon maydoni — Samarqandda.'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning (sights)', 'audio_text' => 'Qadimiy', 'options' => ['Beautiful', 'Ancient', 'Big', 'Expensive'], 'correct' => 1, 'explanation' => '«Qadimiy» — «Ancient».'],
                ['type' => 'build', 'prompt' => 'Gapni o‘zbekcha tuzing', 'prompt_en' => 'I want to see the Registan.', 'answer_text' => 'Men Registonni ko‘rmoqchiman', 'options' => ['chipta', 'shahar'], 'explanation' => '«Men Registonni ko‘rmoqchiman» — «I want to see the Registan».'],
                ['type' => 'choice', 'prompt' => 'Ichan qal’a qaysi shaharda?', 'prompt_en' => 'Which city is Itchan Kala in?', 'options' => ['Xiva', 'Samarqand', 'Buxoro', 'Farg‘ona'], 'correct' => 0, 'explanation' => 'Ichan qal’a — Xivaning qadimiy ichki shahri.'],
                ['type' => 'fill', 'prompt' => '«Beautiful» so‘zini o‘zbekcha yozing', 'prompt_en' => 'Write "beautiful" in Uzbek', 'answer_text' => 'chiroyli', 'explanation' => '«Chiroyli» — «Beautiful».'],
            ],
        ],
        [
            'title' => 'Yakuniy amaliy vaziyat',
            'title_en' => 'Final practice: a day of travel',
            'icon' => 'flag',
            'duration' => 8,
            'objective' => 'Bir kunlik sayohatda o‘rganilgan iboralarni birga ishlatish: salomlashish, bozor, taksi, choyxona, mehmonxona va yo‘l so‘rash.',
            'summary' => 'Bir kun — olti vaziyat. Hamma o‘rganganlaringizni bitta suhbatda takrorlaymiz. One day, six situations: put everything you have learned together.',
            'reading_uz' => "— Assalomu alaykum! Ismim Tom, men Kanadadanman.\n— Va alaykum assalom! Xush kelibsiz!\n— Kechirasiz, bu do‘ppi necha pul?\n— O‘ttiz ming so‘m. Mayli, sizga yigirma besh ming.\n— Aka, Chorsu bozoriga olib boring. Qancha vaqt ketadi?\n— Yigirma daqiqa. Mana, shu yerda to‘xtayman.\n— Bitta osh va bir choynak choy bering. Hisobni bering, iltimos.\n— Bo‘sh xona bormi? Bir kecha uchun.\n— Kechirasiz, metro uzoqmi?\n— Yo‘q, yaqin. Chap tomonda.",
            'reading_en' => "— Hello! My name is Tom, I am from Canada.\n— Hello! Welcome!\n— Excuse me, how much is this doppi (skullcap)?\n— Thirty thousand sum. Okay, twenty-five thousand for you.\n— Brother, take me to Chorsu bazaar. How long does it take?\n— Twenty minutes. Here, I'll stop right here.\n— One plov and a pot of tea, please. The bill, please.\n— Do you have a free room? For one night.\n— Excuse me, is the metro far?\n— No, it is close. On the left side.",
            'culture_title' => 'Hisobda xizmat haqi',
            'culture_note' => 'O‘zbekistondagi ko‘plab restoran va kafelarda hisobga odatda 10–15 foiz «xizmat haqi» qo‘shiladi, shuning uchun alohida choychaqa berish shart emas. Oddiy choyxonalarda esa bunday haq ko‘pincha bo‘lmaydi. Tip: check the bill for a service charge before you tip.',
            'vocab' => [
                ['Qancha vaqt?', 'How long?', 'Qan-CHA vaqt', 'Samarqandgacha qancha vaqt?'],
                ['Hisobni bering', 'The bill, please', 'Hi-sob-NI be-RING', 'Kechirasiz, hisobni bering.'],
                ['Olib boring', 'Take (me) there, please', 'O-lib bo-RING', 'Meni mehmonxonaga olib boring.'],
                ['Bo‘sh xona bormi?', 'Do you have a free room?', 'Bohsh kho-NA bor-MI', 'Bugunga bo‘sh xona bormi?'],
                ['Yana bir marta', 'Once more, again', 'Ya-NA bir mar-TA', 'Iltimos, yana bir marta ayting.'],
                ['Kelishdik', 'Deal, agreed', 'Ke-lish-DIK', 'Yigirma ming? Kelishdik!'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => 'Choyxonada ovqatlanib bo‘ldingiz. Nima deysiz?', 'prompt_en' => 'You have finished eating in a teahouse. What do you say?', 'options' => ['Bo‘sh xona bormi?', 'Hisobni bering', 'Uzoqmi?', 'Olib boring'], 'correct' => 1, 'explanation' => '«Hisobni bering» — «The bill, please».'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning (travel day)', 'audio_text' => 'Qancha vaqt ketadi?', 'options' => ['How much is it?', 'How long does it take?', 'What time is it?', 'Where is it?'], 'correct' => 1, 'explanation' => '«Qancha vaqt ketadi?» — «How long does it take?».'],
                ['type' => 'build', 'prompt' => 'Gapni o‘zbekcha tuzing', 'prompt_en' => 'Take me to the hotel, please.', 'answer_text' => 'Meni mehmonxonaga olib boring', 'options' => ['bozorga', 'hisobni'], 'explanation' => '«Meni mehmonxonaga olib boring» — «Take me to the hotel».'],
                ['type' => 'choice', 'prompt' => 'Mehmonxonaga keldingiz, lekin bron qilmagansiz. Nima deysiz?', 'prompt_en' => 'You arrive at a hotel without a booking. What do you say?', 'options' => ['Bo‘sh xona bormi?', 'Necha pul?', 'Kelishdik', 'Chap tomonda'], 'correct' => 0, 'explanation' => '«Bo‘sh xona bormi?» — «Do you have a free room?».'],
                ['type' => 'fill', 'prompt' => 'Sotuvchi narxni tushirdi va siz rozisiz. Bir so‘z bilan javob bering (Deal!)', 'prompt_en' => 'The seller lowered the price and you agree. Answer in one word (Deal!)', 'answer_text' => 'kelishdik', 'explanation' => '«Kelishdik!» — «Deal! / Agreed!».'],
            ],
        ],
    ];
}
