<?php

/*
|--------------------------------------------------------------------------
| Long-form copy for listing hubs, the luxury collection and location pages
|--------------------------------------------------------------------------
| Added 2026-12-10 (docs/seo.md). Rendered below the tour cards by
| resources/views/front/partials/_seo-content.blade.php, on page 1 only.
|
| Every fact comes from the live product pages (routes, overnight stops, camel
| ride times, what is included) or from well-established geography. Do not add
| claims the business has not confirmed (prices, camp facilities, hotel stars).
|
| Markup allowed inside strings: [anchor](/relative/path) and **bold**.
| Everything else is escaped. 'faq' entries also feed FAQPage JSON-LD, so they
| must stay visible on the page (they are, in the accordion).
*/

return [

    /* ------------------------------------------------------------- LISTINGS
     | Same keys as config('seo_pages.listings'): "{type}|{location_slug}". */
    'listings' => [

        // /tours — primary "morocco tours" (+ "tours in morocco", "morocco guided tours")
        '|' => [
            'sections' => [
                [
                    'h2' => 'How our Morocco tours work',
                    'p'  => [
                        'Every one of our Morocco tours is private. You travel in your own air-conditioned vehicle with a local driver-guide, we collect you from your hotel, riad or the airport, and nobody else joins the group. That makes the pace yours: longer at the kasbah you love, a shorter stop where you would rather keep moving, and photo stops whenever the light is right.',
                        'The programs below are starting points. If you want an extra night in the desert, a different finishing city or a day added in Fes, tell us when you enquire and we build the itinerary around you.',
                    ],
                ],
                [
                    'h2'   => 'Choose your Morocco tour by trip length',
                    'list' => [
                        '**One day:** [private day trips](/tours/day-trips) from Marrakech, Fes and Casablanca, to the Agafay desert, the Ourika Valley, Ouzoud waterfalls, Essaouira, Chefchaouen, Volubilis or Rabat, back at your hotel the same evening.',
                        '**Two to five days:** [Morocco desert tours](/tours/multi-day) to the Sahara. Zagora is reachable in two days from Marrakech; the Merzouga and Erg Chigaga dunes are best with three days or more.',
                        '**One to two weeks:** grand tours such as the [11-day](/tours/11-days-grand-morocco-tour) and [14-day Grand Morocco Tour](/tours/14-days-grand-morocco-tour) from Casablanca, which combine the imperial cities, Chefchaouen and the Sahara, or the [15-day Spain and Morocco tour](/tours/15-day-spain-morocco-private-tour).',
                        '**In and around Marrakech:** [Marrakech activities](/activities) such as a sunrise hot-air balloon flight, a hammam or a cooking class, and [Atlas Mountain treks](/trekking) to Toubkal and the Berber villages.',
                        '**Something special:** our [luxury Morocco tours](/tours/luxury) bring together the private journeys with the best desert nights.',
                    ],
                ],
                [
                    'h2' => 'What a guided tour of Morocco includes',
                    'p'  => [
                        'Each tour page lists exactly what is included. As a rule, multi-day tours include hotel or airport pick-up, private transport in an air-conditioned vehicle, your driver-guide, overnight stays in riads, hotels or kasbahs, and dinners and breakfasts. Desert tours add the camel trek and a night in a desert camp. Local guides are arranged for the big medinas and sites such as Aït Benhaddou.',
                    ],
                ],
            ],
            'faq' => [
                ['q' => 'Are your Morocco tours private or shared?',
                 'a' => 'Private. Each booking travels alone with its own vehicle and driver-guide, whether you are two people or a family group.'],
                ['q' => 'Can I change a tour itinerary?',
                 'a' => 'Yes. The programs on this page are templates: we can add nights, change the start or end city, or combine two tours. Tell us your dates and interests when you enquire.'],
                ['q' => 'Do you pick up from the airport?',
                 'a' => 'Yes. Airport transfers can be arranged in any major Moroccan city, including Marrakech, Casablanca, Fes and Tangier.'],
                ['q' => 'When is the best time for a tour of Morocco?',
                 'a' => 'Spring (March to May) and autumn (September to November) are the most comfortable for touring and the desert. Summer is very hot in the south, and winter nights in the Sahara and the Atlas are cold, although the days are often clear and sunny.'],
            ],
        ],

        // /tours/multi-day — primary "sahara desert tours" (+ "morocco desert tours", "morocco desert tour")
        // (reverted 2026-12-23, proposal P-4: "morocco desert tours" is LMT's primary on its own hub)
        'multi_day|' => [
            'sections' => [
                [
                    'h2' => 'Morocco desert tours by starting city',
                    'p'  => [
                        'Most Morocco desert tours start in Marrakech or Fes, but you can begin wherever your flight lands. The Sahara is on the far side of the Atlas from almost every city, so the starting point mainly decides how long the drive is and which sights you see on the way.',
                    ],
                    'list' => [
                        '**Marrakech:** the widest choice, from a 2-day Zagora trip to the Merzouga and Erg Chigaga dunes. See all [desert tours from Marrakech](/tours/multi-day/from/marrakech-morocco).',
                        '**Fes:** the shortest road to Merzouga, through the Middle Atlas cedar forests and the Ziz Valley, with the option to finish in Marrakech. See [desert tours from Fes](/tours/multi-day/from/fes-morocco).',
                        '**Casablanca and Tangier:** longer circuits that add Rabat, Chefchaouen and Fes before the desert. See [tours from Casablanca](/tours/multi-day/from/casablanca-morocco) and [tours from Tangier](/tours/multi-day/from/tangier-morocco).',
                        '**Ouarzazate, Agadir and Chefchaouen:** Ouarzazate is the closest city to the dunes; from Agadir the routes run through Taroudant to Zagora, Erg Chigaga or Merzouga; from [Chefchaouen](/locations/chefchaouen-morocco) the road goes via Fes.',
                    ],
                ],
                [
                    'h2' => 'Merzouga, Erg Chigaga or Zagora?',
                    'p'  => [
                        '**Merzouga** sits beside Erg Chebbi, the high orange dunes most people picture when they think of the Sahara, and it is the most visited. **Erg Chigaga**, beyond M\'hamid, is wilder: the last stretch is off-road by 4x4 and the camps are far from any village. **Zagora** has smaller dunes, but it is close enough for a 2-day trip and the road runs through the Draa Valley, the largest palm-grove valley in Morocco.',
                    ],
                ],
                [
                    'h2' => 'How many days for a Sahara desert tour?',
                    'list' => [
                        '**2 days:** Zagora from Marrakech, or Merzouga from Ouarzazate or Fes. From Marrakech, Merzouga in two days means two very long driving days.',
                        '**3 to 4 days:** the classic Sahara desert tour, with a night in the Dades Valley on the way, a sunset camel ride and a night in a desert camp.',
                        '**5 days or more:** time for a full day in the dunes, or a one-way route that continues to Fes, Chefchaouen or the Atlantic coast.',
                    ],
                ],
            ],
            'faq' => [
                ['q' => 'Which is the best desert in Morocco for a first visit?',
                 'a' => 'Merzouga (Erg Chebbi) for the classic high dunes and the easiest logistics; Erg Chigaga if you want a remoter camp and do not mind a 4x4 stretch; Zagora if you only have two days from Marrakech.'],
                ['q' => 'How do you get to the desert camp?',
                 'a' => 'On most tours by camel: about an hour and a half across the dunes at Merzouga and about an hour at Zagora, timed for the sunset. At Erg Chigaga part of the route is by 4x4.'],
                ['q' => 'Can a desert tour start in one city and end in another?',
                 'a' => 'Yes. Several tours run one way, for example Marrakech to Fes via the Sahara, or Fes to Marrakech via Merzouga, so you do not drive the same road twice.'],
                ['q' => 'What is included on a Morocco desert tour?',
                 'a' => 'Private transport with a driver-guide, hotel pick-up, overnight stays, dinners and breakfasts, the camel trek and a night in a desert camp. Each tour page lists the details.'],
            ],
        ],

        // /tours/multi-day/from/marrakech-morocco — primary "marrakech desert tours"
        // (+ "sahara desert tour from marrakech", "marrakech desert tour", "desert tour from marrakech")
        'multi_day|marrakech-morocco' => [
            'sections' => [
                [
                    'h2' => 'Choosing a desert tour from Marrakech',
                    'p'  => [
                        'Every desert tour from Marrakech starts the same way: a morning pick-up at your riad or hotel, the climb over the High Atlas on the Tizi n\'Tichka pass (2,260 m) and a guided visit of the UNESCO-listed ksar of Aït Benhaddou. After Ouarzazate the routes split, and the right one depends on two things: how many days you have, and how big you want the dunes to be.',
                    ],
                    'list' => [
                        '**Zagora, 2 days.** The shortest Sahara desert tour from Marrakech. The road follows the Draa Valley palm groves to Zagora, where a camel ride of about an hour takes you to the camp, and you can choose the style of camp you sleep in. The dunes are smaller than at Merzouga, but you are back in Marrakech the next evening. [2-day Zagora desert tour](/tours/2-day-sahara-desert-tour-from-marrakech-to-zagora).',
                        '**Merzouga, 3 days.** The classic Marrakech desert tour. Day one ends in the Dades Valley after Ouarzazate and Skoura; day two takes in the Todra Gorge and reaches the Erg Chebbi dunes for a sunset camel ride and a night in a nomad-style tent; day three returns via the Draa Valley. [3-day desert tour from Marrakech to Merzouga](/tours/3-day-desert-tour-from-marrakech-to-merzouga-dunes).',
                        '**Erg Chigaga, 3 days.** For a remoter desert: through Zagora and Tamegroute to M\'hamid, then a 4x4 crossing and a camel ride to the camp, with the return via Foum Zguid and Taznakht. [3-day Erg Chigaga desert tour](/tours/3-day-sahara-desert-tour-from-marrakech-to-chigaga).',
                        '**Marrakech to Fes, 3 days.** A one-way route through the Dades and Todra gorges to Merzouga, then north to Fes, so you never drive the same road twice. [Marrakech to Fes desert tour](/tours/3-day-desert-tour-from-marrakech-to-fes-via-sahara).',
                        '**4 to 5 days.** More time on the road means fewer hours in the car each day: the [4-day Merzouga tour](/tours/4-day-desert-tour-from-marrakech-to-merzouga) returns through Rissani, N\'kob and Zagora, and the [5-day luxury Sahara tour](/tours/5-day-luxury-sahara-desert-tour-from-marrakech) adds a full day in the Erg Chebbi dunes.',
                    ],
                ],
                [
                    'h2' => 'Is a 2-day Merzouga trip from Marrakech worth it?',
                    'p'  => [
                        'It is possible, and we run it, but Merzouga is roughly nine to ten hours of driving from Marrakech each way before any stops. On a 2-day trip most of your time is spent in the vehicle. If Merzouga\'s big dunes are the goal, three days is the comfortable minimum; if you only have two days, Zagora gives you a real desert night with far less driving.',
                    ],
                ],
                [
                    'h2' => 'A night in the Sahara, step by step',
                    'p'  => [
                        'You arrive at the edge of the dunes in the late afternoon and meet the camel guide. The ride to camp is timed for the sunset. Dinner is served at the camp, often followed by Berber drumming around the fire, then a night in a tent under a sky with very little light pollution. Early risers climb a dune for the sunrise before the camel ride back and breakfast, and the drive continues.',
                        'Camps vary from simple nomad-style tents to more comfortable tented camps. If the standard of the camp matters to you, ask us when you enquire, or look at the [luxury Morocco tours](/tours/luxury).',
                    ],
                ],
                [
                    'h2' => 'When to take a desert tour from Marrakech',
                    'p'  => [
                        'October to April gives warm, comfortable days in the desert. From December to February the nights at the camp and on the Tizi n\'Tichka pass are cold, so bring warm layers. From June to August the Sahara is very hot in the middle of the day, which is why summer tours start early and plan the camel ride for the evening.',
                    ],
                ],
                [
                    // 2026-12-23, proposal P-1: comparison block from the existing product facts above.
                    'h2'   => 'Compare Marrakech desert tours at a glance',
                    'list' => [
                        '**2-day Zagora:** 1 night in camp · Draa Valley to the Zagora dunes · the shortest trip, back in Marrakech the next evening.',
                        '**3-day Merzouga:** 1 night in camp · Dades Valley, Todra Gorge, Erg Chebbi dunes · the classic Sahara desert tour from Marrakech.',
                        '**3-day Erg Chigaga:** 1 night in camp · Zagora, Tamegroute, M\'hamid, a 4x4 crossing, back via Foum Zguid · the remoter dunes.',
                        '**3-day Marrakech to Fes:** 1 night in camp · Dades and Todra gorges, Merzouga, on to Fes · one-way, no repeated roads.',
                        '**4-day Merzouga:** 1 night in camp · Dades Valley, Merzouga, Rissani, then N\'kob and Zagora on the way back · a gentler pace.',
                        '**5-day luxury:** 1 night in camp plus a full day around the dunes · Tizi n\'Tichka, Aït Benhaddou, Dades and Todra gorges, Erg Chebbi · the unhurried route.',
                    ],
                ],
            ],
            'faq' => [
                ['q' => 'Can I do a Sahara desert tour from Marrakech in 2 days?',
                 'a' => 'Yes, to Zagora: a real desert night with far less driving than Merzouga or Erg Chigaga, which need three days or more. The Zagora dunes are smaller, but you still get a camel ride and a night in camp before returning to Marrakech the next evening.'],
                ['q' => 'How many days do I need for a Sahara desert tour from Marrakech?',
                 'a' => 'Three days is the comfortable minimum for Merzouga or Erg Chigaga. With two days, choose Zagora. With four or five days you get shorter driving days or a full day in the dunes.'],
                ['q' => 'How long is the drive from Marrakech to Merzouga?',
                 'a' => 'Roughly nine to ten hours of driving without stops. On our tours it is split over a day and a half, with a night in the Dades Valley and stops at Aït Benhaddou, Ouarzazate and the Todra Gorge.'],
                ['q' => 'Merzouga or Erg Chigaga: which desert should I choose?',
                 'a' => 'Merzouga has the higher, more famous Erg Chebbi dunes and an easier road. Erg Chigaga is remoter and quieter, with a 4x4 section after M\'hamid. Both are 3-day trips from Marrakech.'],
                ['q' => 'Can I end my desert tour in Fes instead of returning to Marrakech?',
                 'a' => 'Yes. The 3-day Marrakech to Fes tour crosses the Sahara at Merzouga and finishes in Fes, and longer routes continue to Chefchaouen.'],
                ['q' => 'Is the desert tour private?',
                 'a' => 'Yes. You travel with your own driver-guide and vehicle, with hotel pick-up and drop-off in Marrakech.'],
            ],
        ],

        // /tours/day-trips — primary "morocco private excursions" (+ "day trips in morocco")
        'day_trip|' => [
            'sections' => [
                [
                    'h2' => 'How our private day trips work',
                    'p'  => [
                        'Each day trip is private: we collect you from your hotel or riad in the morning, you travel in an air-conditioned vehicle with your own driver-guide, and you are back the same evening. Nobody else joins, so you choose how long to stay at each stop and where to have lunch.',
                    ],
                ],
                [
                    'h2'   => 'Day trips from Marrakech',
                    'list' => [
                        'The [Agafay desert](/tours/agafay-desert-tour-from-marrakech): Lalla Takerkoust lake, the Kik plateau and Moulay Brahim village, with a Berber lunch. The closest desert landscape to the city.',
                        'The [Ourika Valley](/tours/marrakech-to-ourika-valley-day-trip) in the Atlas Mountains, about an hour from Marrakech.',
                        'The [Ouzoud waterfalls](/tours/marrakech-to-ouzoud-waterfalls-day-trip) in the Middle Atlas, the highest falls in Morocco.',
                        '[Aït Benhaddou](/tours/marrakech-to-ait-benhaddou-day-trip) over the Tizi n\'Tichka pass, with the Kasbah of Telouet and the Ouarzazate film studios. A long but spectacular day.',
                        '[Essaouira](/tours/marrakech-to-essaouira-day-trip) on the Atlantic coast: the Portuguese fort, the fishing harbour, the UNESCO-listed medina and a camel ride on the beach.',
                    ],
                    'p_after' => 'See all [private excursions from Marrakech](/tours/day-trips/from/marrakech-morocco).',
                ],
                [
                    'h2'   => 'Day trips from Fes and Casablanca',
                    'list' => [
                        '**From Fes:** the [Roman ruins of Volubilis and Meknes](/tours/meknes-volubilis-day-trip-from-fes), the Blue City on a [Chefchaouen day trip](/tours/fes-to-chefchaouen-day-trip), Ifrane and the Azrou cedar forest in the [Middle Atlas](/tours/fes-to-atlas-mountains-day-trip), [Rabat](/tours/rabat-day-trip-from-fes), or a [guided Fes medina tour](/tours/guided-medina-tour-in-fes). All [day trips from Fes](/tours/day-trips/from/fes-morocco).',
                        '**From Casablanca:** a day in [Marrakech](/tours/casablanca-to-marrakech-day-trip), [Fes](/tours/casablanca-to-fes-day-trip) or the capital, [Rabat](/tours/casablanca-to-rabat-day-trip). All [day trips from Casablanca](/tours/day-trips/from/casablanca-morocco).',
                    ],
                ],
            ],
            'faq' => [
                ['q' => 'Is hotel pick-up included?',
                 'a' => 'Yes. Every day trip starts and ends at your hotel or riad. If you are staying inside a medina, where cars cannot go, we agree the meeting point when you book.'],
                ['q' => 'Which day trips are long days?',
                 'a' => 'Aït Benhaddou from Marrakech, Chefchaouen and Rabat from Fes, and Marrakech or Fes from Casablanca all involve several hours of driving each way. Agafay, the Ourika Valley and the Fes medina tour are the easiest options.'],
                ['q' => 'Can a day trip become an overnight trip?',
                 'a' => 'Yes. If one day feels short, we can add a night, for example in the Agafay desert, or turn the trip into one of our [Morocco desert tours](/tours/multi-day).'],
            ],
        ],

        // /tours/day-trips/from/marrakech-morocco — co-primaries "marrakech excursions" (UK 880)
        // and "day trips from marrakech" (UK 1,000) (2026-12-23, proposal P-2)
        'day_trip|marrakech-morocco' => [
            'sections' => [
                [
                    'h2' => 'Choosing an excursion from Marrakech',
                    'p'  => [
                        'All our Marrakech excursions are private, with hotel pick-up, an air-conditioned vehicle and a local driver-guide, and you are back in the city the same evening. The right one depends on how much time you want to spend on the road and what you want to see.',
                    ],
                    'list' => [
                        '**Desert, close by:** the [Agafay desert day trip](/tours/agafay-desert-tour-from-marrakech) is the shortest drive. It combines the stone desert with Lalla Takerkoust lake, the Kik plateau, Moulay Brahim village and a Berber lunch.',
                        '**Mountains:** the [Ourika Valley](/tours/marrakech-to-ourika-valley-day-trip) is about an hour away, with Berber villages and river walks in the Atlas.',
                        '**Waterfalls:** the [Ouzoud falls](/tours/marrakech-to-ouzoud-waterfalls-day-trip) in the Middle Atlas are a longer drive, about three hours each way.',
                        '**Kasbahs and film sets:** the [Aït Benhaddou day trip](/tours/marrakech-to-ait-benhaddou-day-trip) crosses the Tizi n\'Tichka pass and visits the Kasbah of Telouet, the UNESCO ksar and the Ouarzazate film studios. It is the longest day of the five.',
                        '**The coast:** [Essaouira](/tours/marrakech-to-essaouira-day-trip), about three hours away, for the Portuguese fort, the fishing harbour, the UNESCO medina and a camel ride on the beach.',
                    ],
                ],
                [
                    'h2' => 'Half-day activities and longer trips',
                    'p'  => [
                        'If you would rather stay close to the city, [Marrakech activities](/activities) such as a [sunrise balloon flight](/activities/marrakech-hot-air-balloon), [quad biking](/activities/marrakech-quad-biking-buggy-ride) or a [camel ride in the Palmeraie](/activities/marrakech-camel-ride-palmeraie) take two to four hours. To sleep in the Sahara, look at our [desert tours from Marrakech](/tours/multi-day/from/marrakech-morocco), from two days to Zagora to three or more to Merzouga and Erg Chigaga.',
                    ],
                ],
            ],
            'faq' => [
                ['q' => 'What is the best day trip from Marrakech?',
                 'a' => 'For a first visit, the Agafay desert or the Ourika Valley give the biggest change of scenery for the least driving. If you have time for a long day, Aït Benhaddou and Essaouira are the most memorable.'],
                ['q' => 'Can I visit the Sahara on a day trip from Marrakech?',
                 'a' => 'Not the big dunes: Merzouga and Erg Chigaga are too far for one day. Agafay is a stone desert about 40 km from the city and is the desert option for a day trip. For sand dunes, choose a desert tour of two days or more.'],
                ['q' => 'What time do excursions leave?',
                 'a' => 'Usually in the morning, after breakfast; the longer trips start earlier. We confirm the pick-up time when you book.'],
            ],
        ],
    ],

    /* ----------------------------------------------------- LUXURY COLLECTION
     | /tours/luxury — primary "morocco luxury tours" (+ "luxury morocco tours",
     | "luxury tours morocco", "morocco luxury holidays", "morocco luxury travel"). */
    'luxury' => [
        // Production slugs, in display order. Old slugs in seo_pages.aliases.tours are resolved too.
        // Chosen because the product itself offers a luxury element (luxury tour, luxury tent)
        // or is one of the long private grand tours. Edit freely; a missing slug is skipped.
        'tour_slugs' => [
            '5-day-luxury-sahara-desert-tour-from-marrakech',
            '3-day-sahara-desert-tour-from-marrakech-to-chigaga',
            '14-days-grand-morocco-tour',
            '11-days-grand-morocco-tour',
            '15-day-spain-morocco-private-tour',
        ],
        'sections' => [
            [
                'h2' => 'What luxury means on a Morocco tour',
                'p'  => [
                    'In Morocco the difference between a good trip and an exceptional one is rarely the thread count. It is privacy, pace and the places you stop. Our luxury Morocco tours are private from start to finish: your own vehicle and driver-guide, no group to wait for, and an itinerary shaped around how you like to travel. Days are planned so that the long drives are broken up, the best sights are seen at the best time of day, and the desert night is the highlight it should be.',
                    'Below are the tours we recommend for a luxury trip, together with the experiences around Marrakech that pair well with them. Every itinerary can be adjusted, so treat them as a starting point.',
                ],
            ],
            [
                'h2' => 'Luxury desert nights: Merzouga, Erg Chigaga or Agafay',
                'list' => [
                    '**Merzouga, over five days.** The [5-day luxury Sahara desert tour from Marrakech](/tours/5-day-luxury-sahara-desert-tour-from-marrakech) is the unhurried way to see Erg Chebbi: a night in a kasbah in the Dades Valley, a full day around the dunes with a nomad family, Gnawa music in Khamlia and the Nomad Museum in Hassi Labied, then a sunset camel ride to the camp. The return is split with a night in Ouarzazate instead of one long drive.',
                    '**Erg Chigaga, the remote option.** On the [3-day Erg Chigaga tour](/tours/3-day-sahara-desert-tour-from-marrakech-to-chigaga) you cross the dunes by 4x4 from M\'hamid and sleep in a luxury tent far from any village. It suits travellers who value quiet over convenience.',
                    '**Agafay, one night from Marrakech.** If you have little time, the [Agafay luxury camp](/activities/agafay-desert-tour-from-marrakech-luxury-camp) gives you a desert sunset over the stone plateau and the Atlas without the long road south.',
                ],
                'p_after' => [
                    'Desert camps range from simple nomad tents to comfortable tented camps. When you compare options, it is worth asking whether tents have a private bathroom, how the camp is heated in winter and how you reach it, by camel or by 4x4. Tell us what matters to you and we will confirm what is available on your dates before you book.',
                ],
            ],
            [
                'h2' => 'Don\'t rush the Sahara',
                'p'  => [
                    'Merzouga is roughly nine to ten hours of driving from Marrakech each way. Short tours make that work, but a luxury trip should not feel like a transfer. Five days to Merzouga, or three days to the closer Erg Chigaga, gives you time for the gorges, the kasbahs and the dunes themselves, with evenings that end at a kasbah or a camp instead of in the car.',
                ],
            ],
            [
                'h2'   => 'A sample luxury week in Morocco',
                'p'    => [
                    'A week is enough for Marrakech and the Sahara without rushing either. One way to shape it, using tours on this page:',
                ],
                'list' => [
                    '**Days 1 and 2, Marrakech.** Arrive, settle into your riad and see the medina with a private guide. Keep the second afternoon for the Majorelle Garden and a hammam.',
                    '**Days 3 to 7, the Sahara.** The 5-day luxury Sahara tour: the Atlas and Aït Benhaddou, a kasbah night in the Dades Valley, a full day around the Erg Chebbi dunes, the desert camp and a final night in Ouarzazate before the drive back over the Atlas.',
                    '**Prefer to finish in Fes?** Swap the second half for a one-way [Marrakech to Fes desert tour](/tours/3-day-desert-tour-from-marrakech-to-fes-via-sahara) and end with a [guided Fes medina tour](/tours/guided-medina-tour-in-fes).',
                    '**Short on time?** Replace the Sahara with a night at the Agafay luxury camp and a [sunrise balloon flight](/activities/marrakech-hot-air-balloon).',
                ],
            ],
            [
                'h2' => 'Riads, kasbahs and desert camps',
                'p'  => [
                    'A riad is a traditional house built around an inner courtyard or garden, usually inside the medina, with only a handful of rooms. Staying in one puts you within walking distance of the souks while keeping the noise of the city outside its walls. In the south, kasbahs are fortified earthen houses, and several in the Dades Valley and around Ouarzazate now welcome guests. In the desert itself, you sleep in a tented camp among the dunes. Our tours combine all three, and the standard of each can be discussed when you plan your trip.',
                ],
            ],
            [
                'h2' => 'Grand tours of Morocco, privately',
                'p'  => [
                    'For one to two weeks, the [14-day](/tours/14-days-grand-morocco-tour) and [11-day Grand Morocco Tours](/tours/11-days-grand-morocco-tour) start in Casablanca and link Rabat, Chefchaouen, Fes, the Sahara and Marrakech, with nights in riads, hotels and a desert camp. The [15-day Spain and Morocco tour](/tours/15-day-spain-morocco-private-tour) begins in Madrid and Andalusia before crossing to Morocco. All of them run privately, with your own vehicle and driver-guide, which is what makes a long journey feel effortless.',
                ],
            ],
            [
                'h2' => 'Add a few days in Marrakech',
                'p'  => [
                    'Marrakech is the natural start or finish for a luxury Morocco holiday. Popular private experiences include a [hot-air balloon flight at sunrise](/activities/marrakech-hot-air-balloon), a [traditional hammam and massage](/activities/marrakech-hammam-moroccan-massage), a [Moroccan cooking class](/activities/marrakech-cooking-class), a [private medina tour](/activities/marrakech-medina-tour-half-day) and the [Majorelle and Menara gardens](/activities/marrakech-gardens-tour-majorelle-menara).',
                ],
            ],
            [
                // Renamed 2026-12-23 (proposal P-3) to carry "luxury morocco holidays" (UK 480);
                // copy unchanged.
                'h2' => 'Planning a luxury Morocco holiday',
                'p'  => [
                    'Spring and autumn are the most comfortable seasons for the desert and the cities alike. Winter brings clear days and cold desert nights, so a heated camp matters more. In summer, plan the south for the early mornings and evenings, and spend the middle of the day at a riad or by a pool.',
                ],
            ],
        ],
        'faq' => [
            ['q' => 'Are your luxury Morocco tours private?',
             'a' => 'Yes. Every tour runs privately with your own vehicle and driver-guide, and the itinerary can be adjusted to your dates and interests.'],
            ['q' => 'Can I choose the standard of hotels, riads and desert camps?',
             'a' => 'Tell us the standard you are looking for when you enquire. We will confirm which riads and camps are available on your dates, and what that means for the price, before you book.'],
            ['q' => 'Which is the best luxury desert experience in Morocco?',
             'a' => 'For the classic Sahara, Merzouga over five days with a full day in the Erg Chebbi dunes. For solitude, a luxury tent at Erg Chigaga. With only one night to spare, the Agafay luxury camp near Marrakech.'],
            ['q' => 'How much does a luxury Morocco tour cost?',
             'a' => 'It depends on the season, the length of the trip and the accommodation you choose. Send us an enquiry from any tour page and we will reply with a quote for your dates.'],
        ],
    ],

    /* -------------------------------------------------------------- LOCATIONS
     | Slug => copy shown below the tour cards on /locations/{slug}. */
    'locations' => [

        'marrakech-morocco' => [
            'sections' => [
                [
                    'h2' => 'Things to do in Marrakech',
                    'p'  => [
                        'Marrakech is the busiest and most rewarding base in Morocco. Start in the medina: the Jemaa el-Fna square, the souks behind it and the Koutoubia minaret are all within walking distance, and a [half-day medina tour](/activities/marrakech-medina-tour-half-day) with a local guide makes the maze far easier. Beyond the old city, the [Majorelle and Menara gardens](/activities/marrakech-gardens-tour-majorelle-menara) are the classic escape from the crowds.',
                        'For something more active, try a [hot-air balloon flight at sunrise](/activities/marrakech-hot-air-balloon), a [camel ride in the Palmeraie](/activities/marrakech-camel-ride-palmeraie) or [quad biking](/activities/marrakech-quad-biking-buggy-ride); to slow down, book a [hammam](/activities/marrakech-hammam-moroccan-massage), a [cooking class](/activities/marrakech-cooking-class) or a [street-food tour of the medina](/activities/marrakech-food-tour-medina-street-food). All [Marrakech activities](/activities) are on one page.',
                    ],
                ],
                [
                    'h2' => 'Tours and day trips from Marrakech',
                    'p'  => [
                        'Marrakech is also the main starting point for the Sahara. Our [desert tours from Marrakech](/tours/multi-day/from/marrakech-morocco) run from two days to Zagora to three days to the Merzouga and Erg Chigaga dunes, and longer routes finish in Fes or Chefchaouen. Closer to the city, [private excursions from Marrakech](/tours/day-trips/from/marrakech-morocco) go to the Agafay desert, the Ourika Valley, the Ouzoud waterfalls, Aït Benhaddou and Essaouira on the Atlantic coast, back the same evening.',
                    ],
                ],
                [
                    'h2' => 'How many days in Marrakech?',
                    'p'  => [
                        'Two full days cover the medina, the gardens and an activity or two. Add a day trip to the mountains or the coast, and allow at least three more days if you want to see the Sahara.',
                    ],
                ],
            ],
        ],

        'fes-morocco' => [
            'sections' => [
                [
                    'h2' => 'Things to do in Fez',
                    'p'  => [
                        'Fez el-Bali, the old medina, is a UNESCO World Heritage site and one of the largest car-free urban areas in the world. Its lanes hold the Chouara tannery, the Al-Qarawiyyin mosque and university, medersas and centuries-old craft workshops. It is easy to get lost, which is why most visitors take a [guided Fes medina tour](/tours/guided-medina-tour-in-fes) on their first day.',
                    ],
                ],
                [
                    'h2' => 'Day trips and desert tours from Fes',
                    'p'  => [
                        'Fes is well placed for day trips: the blue town of [Chefchaouen](/tours/fes-to-chefchaouen-day-trip), the Roman ruins of [Volubilis and the imperial city of Meknes](/tours/meknes-volubilis-day-trip-from-fes), the capital [Rabat](/tours/rabat-day-trip-from-fes) and the cedar forests of the [Middle Atlas](/tours/fes-to-atlas-mountains-day-trip). See all [day trips from Fes](/tours/day-trips/from/fes-morocco).',
                        'It is also the shortest road to the Merzouga dunes. Our [desert tours from Fes](/tours/multi-day/from/fes-morocco) go to Merzouga and back in two or three days, or cross the Sahara and finish in Marrakech.',
                    ],
                ],
                [
                    'h2' => 'How many days in Fez?',
                    'p'  => [
                        'Two days: one for the medina with a guide and one for a day trip. Add two to three days for the desert.',
                    ],
                ],
            ],
        ],

        'casablanca-morocco' => [
            'sections' => [
                [
                    'h2' => 'Things to do in Casablanca',
                    'p'  => [
                        'Casablanca is Morocco\'s largest city and, for many travellers, the arrival point. Its landmark is the Hassan II Mosque on the edge of the Atlantic, one of the few mosques in Morocco that non-Muslims can visit on a guided tour. The seafront Corniche, the Habous quarter and the city\'s Art Deco buildings fill the rest of a day.',
                    ],
                ],
                [
                    'h2' => 'Tours and day trips from Casablanca',
                    'p'  => [
                        'From Casablanca you can reach [Rabat](/tours/casablanca-to-rabat-day-trip), [Marrakech](/tours/casablanca-to-marrakech-day-trip) or [Fes](/tours/casablanca-to-fes-day-trip) in a day. See all [day trips from Casablanca](/tours/day-trips/from/casablanca-morocco).',
                        'It is also the classic starting point for a grand tour. The [11-day](/tours/11-days-grand-morocco-tour) and [14-day Grand Morocco Tours](/tours/14-days-grand-morocco-tour) and the [7-day Sahara and imperial cities tour](/tours/7-days-sahara-imperial-cities) link Rabat, Chefchaouen, Fes, the Sahara and Marrakech. See all [tours from Casablanca](/tours/multi-day/from/casablanca-morocco).',
                    ],
                ],
                [
                    'h2' => 'How long to stay in Casablanca',
                    'p'  => [
                        'Mohammed V International Airport, about 30 km south of the city, is Morocco\'s main international gateway, so many trips begin here. One day is enough for the Hassan II Mosque and the Corniche. Rabat, the capital, is about an hour away by road, which is why most of our grand tours spend their first afternoon or second day there before heading north to Chefchaouen or east to Fes.',
                    ],
                ],
            ],
        ],

        'tangier-morocco' => [
            'sections' => [
                [
                    'h2' => 'Things to do in Tangier',
                    'p'  => [
                        'Tangier faces Spain across the Strait of Gibraltar, and many travellers arrive here by ferry. The kasbah and the medina climb the hill above the port, and just outside the city Cap Spartel and the Caves of Hercules mark the point where the Mediterranean meets the Atlantic.',
                    ],
                ],
                [
                    'h2' => 'Tours from Tangier',
                    'p'  => [
                        'Tangier is the natural start for a route south. The [2-day tour to Chefchaouen](/tours/2-day-morocco-desert-tour-from-tangier-to-chefchaouen) is the shortest; the [3-day tour via Chefchaouen to Fes](/tours/3-day-morocco-desert-tour-from-tangier-to-chefchaouen-fes) and the [4-day tour along the Atlantic coast](/tours/4-day-morocco-desert-tour-from-tangier-to-fes-via-atlantic-coast) add the imperial cities, and the longer tours continue to the Merzouga dunes and Marrakech. See all [tours from Tangier](/tours/multi-day/from/tangier-morocco).',
                    ],
                ],
                [
                    'h2' => 'Getting to Tangier and how long to stay',
                    'p'  => [
                        'Fast ferries cross from Tarifa in southern Spain in about an hour, and Tangier also has an international airport and the high-speed train to Rabat and Casablanca. One or two days covers the medina, the kasbah and Cap Spartel. Chefchaouen is roughly two and a half hours away by road, so it makes a natural first stop on any route south, as on our [15-day Spain and Morocco tour](/tours/15-day-spain-morocco-private-tour).',
                    ],
                ],
            ],
        ],

        'chefchaouen-morocco' => [
            'sections' => [
                [
                    'h2' => 'Things to do in Chefchaouen',
                    'p'  => [
                        'Chefchaouen, the Blue City, sits in the Rif Mountains in the north of Morocco. Its blue-washed lanes are best explored on foot, early in the morning before the day visitors arrive. Walk up to the Ras El Ma spring at the top of the medina, and in the late afternoon climb to the Spanish Mosque on the hillside for the view over the town at sunset.',
                    ],
                ],
                [
                    'h2' => 'Tours from Chefchaouen',
                    'p'  => [
                        'From Chefchaouen the road to the Sahara runs through Fes and the Middle Atlas. The [5-day tour to the Sahara](/tours/5-day-morocco-desert-tour-from-chefchaouen-to-sahara), the [6-day tour from Chefchaouen to Marrakech](/tours/6-day-morocco-desert-tour-from-chefchaouen-to-marrakech) and the [7-day tour around Morocco](/tours/7-day-morocco-desert-tour-from-chefchaouen-around-morocco) all reach the Sahara at Merzouga. If you are based in Fes, the [Chefchaouen day trip from Fes](/tours/fes-to-chefchaouen-day-trip) is the quickest way to see the town.',
                    ],
                ],
                [
                    'h2' => 'How to get to Chefchaouen and how long to stay',
                    'p'  => [
                        'Chefchaouen has no airport or railway, so you arrive by road: roughly two and a half hours from Tangier and about four hours from Fes. One night is enough to see the medina at its quietest, in the evening and early morning; two nights leave time for a walk in the surrounding Rif hills. Most of our northern routes, including the tours from [Tangier](/tours/multi-day/from/tangier-morocco) and [Casablanca](/tours/multi-day/from/casablanca-morocco), stop here before continuing to Fes.',
                    ],
                ],
            ],
        ],

        'ouarzazate-morocco' => [
            'sections' => [
                [
                    'h2' => 'Things to do in Ouarzazate',
                    'p'  => [
                        'Ouarzazate is called the gateway to the desert. It is home to film studios that have served many international productions, and to the Taourirt Kasbah in the centre of town. The UNESCO-listed ksar of Aït Benhaddou is a short drive away, and to the east the Skoura palm grove opens the Road of a Thousand Kasbahs towards the Dades and Todra gorges.',
                    ],
                ],
                [
                    'h2' => 'Desert tours from Ouarzazate',
                    'p'  => [
                        'Ouarzazate is the closest major town to the dunes, so even a short trip reaches the Sahara. The [2-day tour to Merzouga and back](/tours/2-days-ouarzazate-to-merzouga) and the [3-day Merzouga desert tour](/tours/3-days-ouarzazate-to-merzouga-desert) pass through the Dades Valley and the Todra Gorge, and the [3-day tour from Ouarzazate to Fes](/tours/3-days-ouarzazate-merzouga-fes) crosses the desert and continues north. Coming from Marrakech? See our [desert tours from Marrakech](/tours/multi-day/from/marrakech-morocco), which all pass through Ouarzazate.',
                    ],
                ],
                [
                    'h2' => 'Getting to Ouarzazate',
                    'p'  => [
                        'Ouarzazate is about four hours from Marrakech by road over the Tizi n\'Tichka pass (2,260 m), one of the most scenic drives in Morocco, and it also has a small airport. A night here, or in a kasbah at Aït Benhaddou or Skoura, breaks the long journey between Marrakech and the dunes, which is why so many desert routes are built around it.',
                    ],
                ],
            ],
        ],

        'agadir-morocco' => [
            'sections' => [
                [
                    'h2' => 'Things to do in Agadir',
                    'p'  => [
                        'Agadir is Morocco\'s main beach resort, with a long sandy bay and a seafront promenade. Above the town, the ruins of the Agadir Oufella kasbah give the best view over the bay, and the Souk El Had is one of the largest markets in the region.',
                    ],
                ],
                [
                    'h2' => 'Desert tours from Agadir',
                    'p'  => [
                        'From Agadir the desert routes head east through the walled town of Taroudant. The [2-day tour to Zagora](/tours/2-days-agadir-to-zagora-desert) is the shortest; the [3-day tour to Erg Chigaga](/tours/3-days-agadir-to-chigaga-desert) reaches the remoter dunes; and the [4-day tour to Merzouga](/tours/4-days-agadir-to-merzouga-desert) goes to the Erg Chebbi dunes via the Draa Valley and Aït Benhaddou.',
                    ],
                ],
                [
                    'h2' => 'Getting to Agadir and how long to stay',
                    'p'  => [
                        'Agadir has an international airport with many direct flights from Europe, and it is about three hours from Marrakech by motorway. Most visitors come for the beach; a 2- to 4-day desert tour is the easiest way to add the Sahara to a coastal holiday without travelling back to Marrakech first. In the opposite direction, Essaouira, further up the Atlantic coast, can be visited on a [day trip from Marrakech](/tours/marrakech-to-essaouira-day-trip).',
                    ],
                ],
            ],
        ],
    ],
    /* ------------------------------------------------- STATIC LISTING PAGES
     | /activities and /trekking. Shown when the page has no query string. */
    'pages' => [

        // /activities — primary "marrakech activities"
        'activities' => [
            'sections' => [
                [
                    'h2'   => 'Marrakech activities by time of day',
                    'list' => [
                        '**At sunrise:** a [hot-air balloon flight](/activities/marrakech-hot-air-balloon) over the plains with the Atlas on the horizon, about three hours in total with hotel pick-up.',
                        '**In the morning:** a [half-day medina tour](/activities/marrakech-medina-tour-half-day) of the souks, palaces and squares, or the [Majorelle and Menara gardens](/activities/marrakech-gardens-tour-majorelle-menara) with entry fees included.',
                        '**In the afternoon:** two hours of [quad biking](/activities/marrakech-quad-biking-buggy-ride), a [camel ride in the Palmeraie](/activities/marrakech-camel-ride-palmeraie) followed by mint tea, or a [horse ride](/activities/marrakech-horse-riding-tour) through the palm groves, open to all levels.',
                        '**To slow down:** a [traditional hammam](/activities/marrakech-hammam-moroccan-massage) with a black soap scrub and a massage, about two hours.',
                        '**In the evening:** a [street-food tour of the medina](/activities/marrakech-food-tour-medina-street-food), or dinner and the horse-riding spectacle at the [Chez Ali fantasia show](/activities/chez-ali-fantasia-show).',
                    ],
                ],
                [
                    'h2' => 'Full days and nights out of the city',
                    'p'  => [
                        'For a deeper look at the city, the [Jewish heritage tour](/activities/marrakech-jewish-heritage-tour-full-day) spends a full day in the Mellah with a local guide, and a four-hour [Moroccan cooking class](/activities/marrakech-cooking-class) ends with the meal you made. To leave the city lights behind, spend a night at the [Agafay luxury camp](/activities/agafay-desert-tour-from-marrakech-luxury-camp), with a private transfer, dinner, breakfast and sunset over the stone desert and the Atlas.',
                        'For whole-day trips to the mountains, the coast or the desert, see our [private excursions from Marrakech](/tours/day-trips/from/marrakech-morocco).',
                    ],
                ],
            ],
            'faq' => [
                ['q' => 'Can I combine two activities on the same day?',
                 'a' => 'Yes. A sunrise balloon flight leaves the afternoon free for a hammam or a quad ride, and a medina tour fits well before a cooking class or a food tour. Tell us which activities you want and we plan the timings.'],
                ['q' => 'Is hotel pick-up included?',
                 'a' => 'Many activities include pick-up from your hotel or riad, and each activity page says exactly what is included. If pick-up is not listed, ask us when you enquire.'],
                ['q' => 'Which activities suit families with children?',
                 'a' => 'The camel ride, the horse ride, the gardens tour and the cooking class are the most relaxed. Ask us before booking quad biking or the balloon flight for young children.'],
            ],
        ],

        // /trekking — primary "atlas mountain trekking" (+ "trekking in morocco", "morocco hiking tours")
        'trekking' => [
            'sections' => [
                [
                    'h2' => 'Atlas Mountain trekking from Imlil',
                    'p'  => [
                        'All our treks start in Imlil (1,740 m), the village at the foot of Mount Toubkal, about an hour and a half from Marrakech. Each trek includes a mountain guide, a cook and all meals on the trail, so you only carry a day pack.',
                    ],
                    'list' => [
                        '**[2-day Toubkal trek](/trekking/2-days-toubkal-trekking):** up to the refuge on day one, then the summit of Mount Toubkal (4,167 m), the highest peak in North Africa, and down to Imlil on day two. Fast and demanding.',
                        '**[3-day Toubkal summit trek](/trekking/3-days-toubkal-summit-trek):** a longer approach via Tamsoult before the refuge and the summit. Better for acclimatising and for seeing more of the valleys.',
                        '**[3-day Berber villages trek](/trekking/3-days-berber-villages-trek):** no summit, but a loop through Atlas villages via Tinerhourhine and the Mazik pass (2,500 m), with time in the villages along the way.',
                    ],
                ],
                [
                    'h2' => 'Which trek suits you?',
                    'p'  => [
                        'Toubkal needs no climbing technique in the warmer months, but it is a long, steep walk at altitude, so you should be used to hiking for six hours or more. If the summit matters less than the landscape and village life, the Berber villages trek is the gentler choice. In winter the high Atlas is usually under snow and the summit needs winter equipment, so ask us about conditions before you book.',
                        'Short on time? The Atlas is also part of our [private excursions from Marrakech](/tours/day-trips/from/marrakech-morocco) and of the [Morocco desert tours](/tours/multi-day) that cross the Tizi n\'Tichka pass.',
                    ],
                ],
            ],
            'faq' => [
                ['q' => 'Do I need experience to climb Toubkal?',
                 'a' => 'Not technical experience: outside the snow season the route is a trail. You do need good fitness, because summit day is long and the altitude makes it harder.'],
                ['q' => 'Where do we sleep on the Toubkal trek?',
                 'a' => 'At the refuge below the summit, which is the usual base for the climb. The trek pages list each night.'],
                ['q' => 'Is transport from Marrakech included?',
                 'a' => 'Each trek page lists exactly what is included. Ask us when you enquire if you need a transfer between Marrakech and Imlil.'],
            ],
        ],
    ],

];
