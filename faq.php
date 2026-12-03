<?php
/**
 * Detailed FAQ Page - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
$page_title = "Frequently Asked Questions";
$active_page = "faq";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Banner -->
<section class="py-8 sm:py-12 lg:py-14 text-center bg-soft border-bottom">
    <div class="container px-3 sm:px-4 py-2">
        <span class="text-primary-color uppercase fw-bold small tracking-widest d-block mb-2">FAQ Hub</span>
        <h1 class="fw-bold text-2xl sm:text-4xl lg:text-5xl mb-3">Frequently Asked Questions</h1>
        <p class="text-muted max-w-lg mx-auto mb-0 text-sm sm:text-base">Got questions? Find immediate clarifications regarding our booking guidelines and visa file preparation.</p>
    </div>
</section>

<!-- FAQ Accordion List -->
<section class="section-padding">
    <div class="container px-3 sm:px-4">
        <div class="max-w-4xl mx-auto">
            <div>
                
                <?php
                $faq_categories = [
                    'visa' => [
                        'title' => 'VISA Processing & Consular Services',
                        'icon' => 'bi-passport',
                        'items' => [
                            [
                                'q' => 'Do I need to supply original bank statements?',
                                'a' => 'Yes. Consulates and embassies standardly demand original paper bank statements with original bank ink stamps and signatures. Scanned copies are only permitted for digital application portals (e.g. Canadian or UK portals).'
                            ],
                            [
                                'q' => 'What happens if my VISA is rejected? Are agency fees refundable?',
                                'a' => 'Embassy fees are strictly non-refundable once the file is submitted for review. Agency handling and coordination fees cover file curation, translations, and booking mapping work, hence they are also non-refundable.'
                            ],
                            [
                                'q' => 'Do you guarantee visa approval?',
                                'a' => 'No agency can guarantee visa approval, as the decision rests solely with the immigration officers of the respective embassy or consulate. Our role is to optimize your documentation, file representation, and schedules to maximize approval possibilities.'
                            ],
                            [
                                'q' => 'How much bank balance is required for a tourist visa?',
                                'a' => 'The minimum balance varies by country. Generally, you should show enough funds to cover your flights, hotels, and daily expenses (e.g., $100-$150 per day), with a comfortable surplus. It is vital that your bank statements show steady, genuine transactions rather than sudden large deposits.'
                            ],
                            [
                                'q' => 'How long does visa processing take?',
                                'a' => 'Processing times depend on the destination country and embassy queues. For example, Southeast Asian visas (Thailand, Malaysia) take 3-7 working days, while Schengen, UK, and USA visa processing can take 15-30 working days. We recommend applying at least 4-6 weeks before your intended travel date.'
                            ],
                            [
                                'q' => 'Can I apply for a visa with a blank passport?',
                                'a' => 'Yes, you can apply for visas (like Thailand, Malaysia, or Egypt) with a blank passport. However, for countries like Schengen, UK, USA, or Canada, having a positive travel history (visiting other countries first) significantly improves your chances of approval.'
                            ],
                            [
                                'q' => 'What is an eVisa, and how does it work?',
                                'a' => 'An eVisa (Electronic Visa) is an official document issued digitally by a government\'s immigration department. Instead of visiting an embassy or getting a physical sticker in your passport, you apply online and receive a PDF copy to print and carry when traveling.'
                            ]
                        ]
                    ],
                    'flight' => [
                        'title' => 'Flight Bookings & Ticketing',
                        'icon' => 'bi-airplane-engines',
                        'items' => [
                            [
                                'q' => 'Can I change or cancel my flights after ticket issue?',
                                'a' => 'Cancellation and modification parameters depend on the airline\'s fare rules (e.g., promo vs flex fares). Airlines charge modification penalties, and our agency charges a standard coordination fee for executing changes.'
                            ],
                            [
                                'q' => 'When is the best time to book international flight tickets?',
                                'a' => 'To get the best airfare deals, we recommend booking international flights at least 45 to 60 days in advance. Last-minute bookings are usually significantly more expensive, especially during peak holiday seasons.'
                            ],
                            [
                                'q' => 'What is the baggage allowance for standard economy tickets?',
                                'a' => 'Baggage allowance varies by airline and route. Most international carriers allow 7kg to 10kg of cabin baggage and 20kg to 30kg of checked baggage. Budget airlines may require you to purchase baggage allowance separately.'
                            ],
                            [
                                'q' => 'Do I need a transit visa if I have a layover in another country?',
                                'a' => 'Transit visa requirements depend on your nationality, the transit country, layover duration, and whether you need to exit the airport transit area to change terminals or re-check baggage. Our ticketing experts will verify this for you during booking.'
                            ],
                            [
                                'q' => 'What should I do if my flight is delayed or cancelled?',
                                'a' => 'If your flight is delayed or cancelled by the airline, you should contact the airline desk at the airport immediately or get in touch with our 24/7 flight coordination team. We will help you check for re-routing options or coordinate hotel/meal vouchers if applicable.'
                            ],
                            [
                                'q' => 'Can I pre-book specific seats and inflight meals?',
                                'a' => 'Yes, seat selection and special meal requests (e.g., Halal, vegetarian, child meal) can be configured during the booking process. Depending on the airline and fare class, seat selection may incur an additional charge.'
                            ]
                        ]
                    ],
                    'hotel' => [
                        'title' => 'Hotel Bookings & Tour Packages',
                        'icon' => 'bi-building',
                        'items' => [
                            [
                                'q' => 'What is included in my hotel reservation fee?',
                                'a' => 'Your voucher fee standardly covers room charge and applicable hotel taxes. Meal plans (e.g. breakfast) and local city/resort tourist taxes are specified on the voucher and may need to be cleared directly at check-in.'
                            ],
                            [
                                'q' => 'Are hotel reservations refundable if my travel plans change?',
                                'a' => 'Refund eligibility depends on the booking terms. "Free Cancellation" rates can be refunded if cancelled before the hotel\'s deadline (usually 24-48 hours before check-in). "Non-refundable" promo rates cannot be refunded under any circumstances.'
                            ],
                            [
                                'q' => 'What is a "dummy booking" for visa applications?',
                                'a' => 'A dummy booking is a flight itinerary and hotel reservation held temporarily without full payment. Most embassies require these tentative bookings to verify your travel dates and stay arrangements. We provide verifiable flight and hotel itineraries for your visa file.'
                            ],
                            [
                                'q' => 'Can you customize tour packages for families or corporate groups?',
                                'a' => 'Yes, we specialize in curating tailored holiday experiences. We customize itineraries, select hotels, arrange local transportation (private cars/guides), and plan sightseeing activities based on your group\'s budget and interests.'
                            ],
                            [
                                'q' => 'What is the standard check-in and check-out time at hotels?',
                                'a' => 'Standard hotel check-in time is usually between 2:00 PM and 3:00 PM, and check-out time is between 11:00 AM and 12:00 PM. Early check-in or late check-out is subject to room availability and may incur extra fees.'
                            ]
                        ]
                    ]
                ];
                
                $is_first = true;
                foreach ($faq_categories as $cat_key => $category):
                ?>
                    <h2 class="fw-bold mb-4 border-bottom pb-2 text-primary-color fs-4 <?php echo !$is_first ? 'mt-5' : ''; ?>">
                        <i class="bi <?php echo $category['icon']; ?> me-2"></i><?php echo clean($category['title']); ?>
                    </h2>
                    <div class="accordion faq-accordion mb-4" id="accordion-<?php echo $cat_key; ?>">
                        <?php foreach ($category['items'] as $index => $item): 
                            $item_id = "faq-" . $cat_key . "-" . $index;
                            // Keep only the absolute first FAQ open by default
                            $show_class = ($is_first && $index === 0) ? 'show' : '';
                            $collapsed_class = ($is_first && $index === 0) ? '' : 'collapsed';
                            $aria_expanded = ($is_first && $index === 0) ? 'true' : 'false';
                        ?>
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="heading-<?php echo $item_id; ?>">
                                    <button class="accordion-button <?php echo $collapsed_class; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo $item_id; ?>" aria-expanded="<?php echo $aria_expanded; ?>" aria-controls="collapse-<?php echo $item_id; ?>">
                                        <?php echo clean($item['q']); ?>
                                    </button>
                                </h3>
                                <div id="collapse-<?php echo $item_id; ?>" class="accordion-collapse collapse <?php echo $show_class; ?>" aria-labelledby="heading-<?php echo $item_id; ?>" data-bs-parent="#accordion-<?php echo $cat_key; ?>">
                                    <div class="accordion-body">
                                        <?php echo clean($item['a']); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php 
                    $is_first = false;
                endforeach; 
                ?>

            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
