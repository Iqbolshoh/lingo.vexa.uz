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
            'title' => 'Salomlaşiş va tanişiş',
            'title_en' => 'Greetings and introductions',
            'icon' => 'users',
            'duration' => 6,
            'objective' => 'Özini taniştiriş: ism, qayerdan kelgani, talaba yoki sayyoh ekanini aytiş va suhbatni boşlaş.',
            'summary' => 'Yangi tanishlar bilan birinchi suhbat: ismingiz, qayerdan kelganingiz va nima qilayotganingiz. Your first small talk: your name, where you are from and why you are here.',
            'reading_uz' => "— Assalomu alaykum! Ismingiz nima?\n— Va alaykum assalom! Ismim Anna. Sizniki-çi?\n— Mening ismim Jasur. Qayerdansiz?\n— Men Germaniyadanman. Talabaman.\n— Tanişganimdan xursandman, Anna!\n— Men ham xursandman!",
            'reading_en' => "— Hello! What is your name?\n— Hello! My name is Anna. And yours?\n— My name is Jasur. Where are you from?\n— I am from Germany. I am a student.\n— Nice to meet you, Anna!\n— Nice to meet you too!",
            'culture_title' => '«Siz» — hurmat belgisi',
            'culture_note' => 'O‘zbeklar notanish odamga, ayniqsa yoshi kattaga, doim «siz» deb murojaat qilishadi; «sen» faqat yaqin do‘stlar va bolalarga aytiladi. Tanishuvdan keyin oila, sog‘liq va ish haqida so‘rash odatiy hol — bu qiziquvchanlik emas, samimiyat. Tip: always use «siz» with people you have just met.',
            'vocab' => [
                ['Ismim ...', 'My name is ...', 'Is-MIM', 'Ismim Anna.'],
                ['Ismingiz nima?', 'What is your name?', 'Is-min-GIZ ni-MA', 'Keçirasiz, ismingiz nima?'],
                ['Qayerdansiz?', 'Where are you from?', 'Qa-yer-DAN-siz', 'Siz qayerdansiz?'],
                ['...danman', 'I am from ...', 'DAN-man', 'Men Italiyadanman.'],
                ['Talabaman', 'I am a student', 'Ta-la-BA-man', 'Men talabaman, Toşkentda öqiyman.'],
                ['Tanişganimdan xursandman', 'Nice to meet you', 'Ta-nish-ga-nim-DAN khur-SAND-man', 'Tanişganimdan xursandman, Jasur!'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => 'Birovning ismini qanday söraysiz?', 'prompt_en' => 'How do you ask someone’s name?', 'options' => ['Qayerdansiz?', 'Ismingiz nima?', 'Neça pul?', 'Soat neça?'], 'correct' => 1, 'explanation' => '«Ismingiz nima?» — «What is your name?».'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning (introductions)', 'audio_text' => 'Tanişganimdan xursandman', 'options' => ['See you later', 'Nice to meet you', 'I am a student', 'Where are you from?'], 'correct' => 1, 'explanation' => '«Tanishganimdan xursandman» — «Nice to meet you».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'I am from England.', 'answer_text' => 'Men Angliyadanman', 'options' => ['talabaman', 'qayerdansiz'], 'explanation' => '«Men Angliyadanman» — «I am from England». «-dan» means «from».'],
                ['type' => 'choice', 'prompt' => '«Men talabaman» nimani bildiradi?', 'prompt_en' => 'What does «Men talabaman» mean?', 'options' => ['I am a tourist', 'I am a teacher', 'I am a student', 'I am a doctor'], 'correct' => 2, 'explanation' => '«Talaba» — «student», «-man» — «I am».'],
                ['type' => 'fill', 'prompt' => 'Böş joyni töldiring: «___ Anna» (My name is)', 'prompt_en' => 'Fill in the blank: "___ Anna" (My name is)', 'answer_text' => 'ismim', 'explanation' => '«Ismim Anna» — «My name is Anna».'],
            ],
        ],
        [
            'title' => 'Köçada yöl söraş',
            'title_en' => 'Asking the way on the street',
            'icon' => 'map-pin',
            'duration' => 6,
            'objective' => 'Joy qayerdaligini söraş, uzoq-yaqinligini biliş va oddiy yöl körsatmalarini tuşuniş.',
            'summary' => 'Şaharda adaşdingizmi? Metro, bekat yoki muzeyni qanday söraşni örganamiz. Lost in the city? Learn to ask for the metro, a bus stop or a museum.',
            'reading_uz' => "— Keçirasiz, metro qayerda?\n— Metro yaqin. Töğriga yuring.\n— Uzoqmi? Piyoda borsa böladimi?\n— Yöq, uzoq emas. Piyoda beş daqiqa.\n— Avtobus bekati-çi?\n— Bekat öng tomonda, bankning yonida.\n— Katta rahmat!",
            'reading_en' => "— Excuse me, where is the metro?\n— The metro is close. Go straight ahead.\n— Is it far? Can I walk there?\n— No, it is not far. Five minutes on foot.\n— And the bus stop?\n— The stop is on the right, next to the bank.\n— Thank you very much!",
            'culture_title' => 'Köça nomi emas, möljal',
            'culture_note' => 'Özbekistonda yöl köpinça köça nomi bilan emas, «möljal» bilan tuşuntiriladi: «bozorning yonida», «maktabning röparasida». Taksiçilar ham möljal söraydi. Toşkent metrosi bekatlari esa özining çiroyli bezaklari bilan maşhur. Tip: ask «Möljal nima?» — "What is the landmark?"',
            'vocab' => [
                ['Uzoqmi?', 'Is it far?', 'U-zoq-MI', 'Keçirasiz, bekat uzoqmi?'],
                ['Yaqin', 'Near, close', 'Ya-QIN', 'Metro juda yaqin.'],
                ['Piyoda', 'On foot', 'Pi-yo-DA', 'Piyoda ön daqiqa.'],
                ['Bekat', 'Stop, station', 'Be-KAT', 'Avtobus bekati qayerda?'],
                ['Öng tomonda', 'On the right side', 'Ohng to-mon-DA', 'Bank öng tomonda.'],
                ['Çap tomonda', 'On the left side', 'Chap to-mon-DA', 'Metro çap qöl tomonda.'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => '«Is it far?» özbekça qanday?', 'prompt_en' => 'How do you say "Is it far?"', 'options' => ['Yaqinmi?', 'Uzoqmi?', 'Qayerda?', 'Neça pul?'], 'correct' => 1, 'explanation' => '«Uzoqmi?» — «Is it far?».'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning (directions)', 'audio_text' => 'Çap tomonda', 'options' => ['On the right', 'On the left', 'Straight ahead', 'On foot'], 'correct' => 1, 'explanation' => '«Chap tomonda» — «On the left side».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'Where is the metro?', 'answer_text' => 'Metro qayerda', 'options' => ['yaqin', 'piyoda'], 'explanation' => '«Metro qayerda?» — «Where is the metro?».'],
                ['type' => 'choice', 'prompt' => 'Sizga «Piyoda beş daqiqa» deyişdi. Bu nima degani?', 'prompt_en' => 'You hear «Piyoda besh daqiqa». What does it mean?', 'options' => ['Five minutes by car', 'Five minutes on foot', 'Five stops away', 'Very far'], 'correct' => 1, 'explanation' => '«Piyoda» — «on foot», «beş daqiqa» — «five minutes».'],
                ['type' => 'fill', 'prompt' => '«Near» sözini özbekça yozing', 'prompt_en' => 'Write "near" in Uzbek', 'answer_text' => 'yaqin', 'explanation' => '«Yaqin» — «Near, close».'],
            ],
        ],
        [
            'title' => 'Samarqand, Buxoro va Xiva',
            'title_en' => 'Samarkand, Bukhara and Khiva',
            'icon' => 'landmark',
            'duration' => 7,
            'objective' => 'Şaharlar va diqqatga sazovor joylar haqida oddiy gaplaşiş, poyezd çiptasi söraş va «körmoqçiman» deyiş.',
            'summary' => 'Buyuk Ipak yölining qadimiy şaharlari: Registon, Ark, Içan qal’a. The ancient Silk Road cities and how to talk about visiting them.',
            'reading_uz' => "— Samarqandga bitta çipta bering, iltimos.\n— Afrosiyobgami?\n— Ha. Men Registonni körmoqçiman.\n— Samarqand juda çiroyli şahar!\n— Keyin Buxoroga boraman: Ark va Pöi Kalonni körmoqçiman.\n— Xivaga ham boring. Içan qal’a juda qadimiy!",
            'reading_en' => "— One ticket to Samarkand, please.\n— On the Afrosiyob?\n— Yes. I want to see the Registan.\n— Samarkand is a very beautiful city!\n— Then I'll go to Bukhara: I want to see the Ark and Poi Kalon.\n— Go to Khiva too. Itchan Kala is very ancient!",
            'culture_title' => 'Afrosiyobga pasport bilan',
            'culture_note' => 'Afrosiyob — Toşkent, Samarqand va Buxoroni boğlovçi tezyurar poyezd: Toşkentdan Samarqandgaça taxminan ikki soat. Çiptalar tez tugaydi, shuning uçun ularni oldindan sotib olgan ma’qul. Çipta olişda va poyezdga çiqişda pasport söraladi. Masjidga kirganda yelka va tizzalar yopiq bölişi kerak. Tip: book Afrosiyob tickets early and carry your passport.',
            'vocab' => [
                ['Shahar', 'City, town', 'Sha-HAR', 'Samarqand — qadimiy şahar.'],
                ['Qadimiy', 'Ancient', 'Qa-di-MIY', 'Xiva juda qadimiy şahar.'],
                ['Chiroyli', 'Beautiful', 'Chi-roy-LEE', 'Registon juda çiroyli!'],
                ['Masjid', 'Mosque', 'Mas-JID', 'Bu masjid juda katta.'],
                ['Madrasa', 'Madrasah (old Islamic school)', 'Mad-ra-SA', 'Registonda uçta madrasa bor.'],
                ['Körmoqçiman', 'I want to see', 'Kohr-moq-CHI-man', 'Men Arkni körmoqçiman.'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => 'Registon qaysi şaharda?', 'prompt_en' => 'Which city is the Registan in?', 'options' => ['Buxoro', 'Xiva', 'Samarqand', 'Toşkent'], 'correct' => 2, 'explanation' => 'Registon maydoni — Samarqandda.'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning (sights)', 'audio_text' => 'Qadimiy', 'options' => ['Beautiful', 'Ancient', 'Big', 'Expensive'], 'correct' => 1, 'explanation' => '«Qadimiy» — «Ancient».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'I want to see the Registan.', 'answer_text' => 'Men Registonni körmoqçiman', 'options' => ['chipta', 'shahar'], 'explanation' => '«Men Registonni körmoqçiman» — «I want to see the Registan».'],
                ['type' => 'choice', 'prompt' => 'Içan qal’a qaysi şaharda?', 'prompt_en' => 'Which city is Itchan Kala in?', 'options' => ['Xiva', 'Samarqand', 'Buxoro', 'Farğona'], 'correct' => 0, 'explanation' => 'Içan qal’a — Xivaning qadimiy içki şahri.'],
                ['type' => 'fill', 'prompt' => '«Beautiful» sözini özbekça yozing', 'prompt_en' => 'Write "beautiful" in Uzbek', 'answer_text' => 'chiroyli', 'explanation' => '«Çiroyli» — «Beautiful».'],
            ],
        ],
        [
            'title' => 'Yakuniy amaliy vaziyat',
            'title_en' => 'Final practice: a day of travel',
            'icon' => 'flag',
            'duration' => 8,
            'objective' => 'Bir kunlik sayohatda örganilgan iboralarni birga işlatiş: salomlaşiş, bozor, taksi, çoyxona, mehmonxona va yöl söraş.',
            'summary' => 'Bir kun — olti vaziyat. Hamma örganganlaringizni bitta suhbatda takrorlaymiz. One day, six situations: put everything you have learned together.',
            'reading_uz' => "— Assalomu alaykum! Ismim Tom, men Kanadadanman.\n— Va alaykum assalom! Xuş kelibsiz!\n— Keçirasiz, bu döppi neça pul?\n— Öttiz ming söm. Mayli, sizga yigirma beş ming.\n— Aka, Çorsu bozoriga olib boring. Qança vaqt ketadi?\n— Yigirma daqiqa. Mana, şu yerda töxtayman.\n— Bitta oş va bir çoynak çoy bering. Hisobni bering, iltimos.\n— Böş xona bormi? Bir keça uçun.\n— Keçirasiz, metro uzoqmi?\n— Yöq, yaqin. Çap tomonda.",
            'reading_en' => "— Hello! My name is Tom, I am from Canada.\n— Hello! Welcome!\n— Excuse me, how much is this doppi (skullcap)?\n— Thirty thousand sum. Okay, twenty-five thousand for you.\n— Brother, take me to Chorsu bazaar. How long does it take?\n— Twenty minutes. Here, I'll stop right here.\n— One plov and a pot of tea, please. The bill, please.\n— Do you have a free room? For one night.\n— Excuse me, is the metro far?\n— No, it is close. On the left side.",
            'culture_title' => 'Hisobda xizmat haqi',
            'culture_note' => 'Özbekistondagi köplab restoran va kafelarda hisobga odatda 10–15 foiz «xizmat haqi» qöşiladi, shuning uçun alohida çoyçaqa beriş şart emas. Oddiy çoyxonalarda esa bunday haq köpinça bölmaydi. Tip: check the bill for a service charge before you tip.',
            'vocab' => [
                ['Qança vaqt?', 'How long?', 'Qan-CHA vaqt', 'Samarqandgaça qança vaqt?'],
                ['Hisobni bering', 'The bill, please', 'Hi-sob-NI be-RING', 'Keçirasiz, hisobni bering.'],
                ['Olib boring', 'Take (me) there, please', 'O-lib bo-RING', 'Meni mehmonxonaga olib boring.'],
                ['Böş xona bormi?', 'Do you have a free room?', 'Bohsh kho-NA bor-MI', 'Bugunga böş xona bormi?'],
                ['Yana bir marta', 'Once more, again', 'Ya-NA bir mar-TA', 'Iltimos, yana bir marta ayting.'],
                ['Kelishdik', 'Deal, agreed', 'Ke-lish-DIK', 'Yigirma ming? Kelişdik!'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => 'Çoyxonada ovqatlanib böldingiz. Nima deysiz?', 'prompt_en' => 'You have finished eating in a teahouse. What do you say?', 'options' => ['Böş xona bormi?', 'Hisobni bering', 'Uzoqmi?', 'Olib boring'], 'correct' => 1, 'explanation' => '«Hisobni bering» — «The bill, please».'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning (travel day)', 'audio_text' => 'Qança vaqt ketadi?', 'options' => ['How much is it?', 'How long does it take?', 'What time is it?', 'Where is it?'], 'correct' => 1, 'explanation' => '«Qança vaqt ketadi?» — «How long does it take?».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'Take me to the hotel, please.', 'answer_text' => 'Meni mehmonxonaga olib boring', 'options' => ['bozorga', 'hisobni'], 'explanation' => '«Meni mehmonxonaga olib boring» — «Take me to the hotel».'],
                ['type' => 'choice', 'prompt' => 'Mehmonxonaga keldingiz, lekin bron qilmagansiz. Nima deysiz?', 'prompt_en' => 'You arrive at a hotel without a booking. What do you say?', 'options' => ['Böş xona bormi?', 'Neça pul?', 'Kelishdik', 'Çap tomonda'], 'correct' => 0, 'explanation' => '«Böş xona bormi?» — «Do you have a free room?».'],
                ['type' => 'fill', 'prompt' => 'Sotuvçi narxni tuşirdi va siz rozisiz. Bir söz bilan javob bering (Deal!)', 'prompt_en' => 'The seller lowered the price and you agree. Answer in one word (Deal!)', 'answer_text' => 'kelishdik', 'explanation' => '«Kelişdik!» — «Deal! / Agreed!».'],
            ],
        ],
    ];
}
