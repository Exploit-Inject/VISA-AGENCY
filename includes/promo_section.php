<?php
/**
 * Reusable Responsive Promo / Ads Section Partial
 * Expects $promo_ads (array), $promo_id (string), $promo_section_classes (string)
 */
if (empty($promo_ads) || !is_array($promo_ads)) {
    return;
}
?>
<section id="<?php echo clean($promo_id); ?>" class="section-padding <?php echo clean($promo_section_classes); ?>">
    <div class="container">
        <div class="flex flex-col gap-8 lg:gap-12">
            <?php foreach ($promo_ads as $ad):
                $media_src = '';
                if (!empty($ad['media_path'])) {
                    $media_src = (strpos($ad['media_path'], 'http') === 0) ? $ad['media_path'] : BASE_URL . clean($ad['media_path']);
                }
                $has_text = !empty($ad['title']) || !empty($ad['description']) || !empty($ad['button_text']);
            ?>
                <div class="w-full">
                    <?php if ($ad['layout'] === 'full_width'): ?>
                        <?php if (!empty($media_src)): ?>
                            <?php if ($has_text): ?>
                                <!-- Full Width Media with Safe Responsive Text Overlay -->
                                <div class="relative rounded-2xl overflow-hidden shadow-sm promo-media-container bg-slate-900 min-h-[260px] sm:min-h-[340px] lg:min-h-[420px] flex items-center justify-center">
                                    <?php if ($ad['media_type'] === 'video'): ?>
                                        <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover">
                                            <source src="<?php echo $media_src; ?>" type="video/mp4">
                                        </video>
                                    <?php else: ?>
                                        <img src="<?php echo $media_src; ?>" class="absolute inset-0 w-full h-full object-cover" alt="<?php echo clean($ad['title']); ?>">
                                    <?php endif; ?>
                                    <div class="absolute inset-0 bg-black/50 z-[2]"></div>
                                    <div class="relative z-[3] text-center text-white px-4 sm:px-8 py-10 sm:py-14 max-w-3xl mx-auto">
                                        <?php if (!empty($ad['title'])): ?>
                                            <h3 class="fw-bold text-2xl sm:text-3xl lg:text-4xl mb-3 text-white leading-tight"><?php echo clean($ad['title']); ?></h3>
                                        <?php endif; ?>
                                        <?php if (!empty($ad['description'])): ?>
                                            <p class="text-sm sm:text-base lg:text-lg mb-5 text-white/90 leading-relaxed"><?php echo nl2br(clean($ad['description'])); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($ad['button_text']) && !empty($ad['button_url'])): ?>
                                            <a href="<?php echo clean($ad['button_url']); ?>" class="btn btn-primary-custom px-5 py-2.5 border-0 text-white inline-block"><?php echo clean($ad['button_text']); ?></a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- Full Width Pure Media Banner -->
                                <div class="relative rounded-2xl overflow-hidden shadow-sm promo-media-container bg-slate-50">
                                    <?php if ($ad['media_type'] === 'video'): ?>
                                        <video autoplay loop muted playsinline class="w-full max-h-[300px] sm:max-h-[400px] lg:max-h-[450px] object-contain block bg-black">
                                            <source src="<?php echo $media_src; ?>" type="video/mp4">
                                        </video>
                                    <?php else: ?>
                                        <img src="<?php echo $media_src; ?>" class="w-full max-h-[300px] sm:max-h-[400px] lg:max-h-[450px] object-contain mx-auto block" alt="<?php echo clean($ad['title']); ?>">
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <!-- Full Width Text Card (No Media) -->
                            <div class="p-6 sm:p-8 lg:p-12 rounded-2xl shadow-sm text-center bg-white border border-gray-200">
                                <?php if (!empty($ad['title'])): ?>
                                    <h3 class="fw-bold text-2xl sm:text-3xl lg:text-4xl mb-3 text-dark"><?php echo clean($ad['title']); ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($ad['description'])): ?>
                                    <p class="text-sm sm:text-base lg:text-lg mb-5 text-muted leading-relaxed max-w-3xl mx-auto"><?php echo nl2br(clean($ad['description'])); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($ad['button_text']) && !empty($ad['button_url'])): ?>
                                    <a href="<?php echo clean($ad['button_url']); ?>" class="btn btn-primary-custom px-5 py-2.5 text-white inline-block"><?php echo clean($ad['button_text']); ?></a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- Responsive Split Left/Right Layout -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-12 items-center">
                            <div class="<?php echo $ad['layout'] === 'text_left' ? 'lg:order-2' : ''; ?>">
                                <?php if (!empty($media_src)): ?>
                                    <div class="rounded-2xl overflow-hidden shadow-sm promo-media-container bg-slate-50">
                                        <?php if ($ad['media_type'] === 'video'): ?>
                                            <video controls autoplay loop muted playsinline class="w-full max-h-[280px] sm:max-h-[380px] lg:max-h-[450px] object-contain bg-black block">
                                                <source src="<?php echo $media_src; ?>" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        <?php else: ?>
                                            <img src="<?php echo $media_src; ?>" class="w-full max-h-[280px] sm:max-h-[380px] lg:max-h-[450px] object-contain mx-auto block" alt="<?php echo clean($ad['title']); ?>">
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="<?php echo $ad['layout'] === 'text_left' ? 'lg:order-1' : ''; ?>">
                                <?php if (!empty($ad['title'])): ?>
                                    <h3 class="fw-bold text-xl sm:text-2xl lg:text-3xl mb-3"><?php echo clean($ad['title']); ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($ad['description'])): ?>
                                    <p class="text-muted text-sm sm:text-base leading-relaxed mb-5"><?php echo nl2br(clean($ad['description'])); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($ad['button_text']) && !empty($ad['button_url'])): ?>
                                    <a href="<?php echo clean($ad['button_url']); ?>" class="btn btn-primary-custom px-5 py-2.5 text-white inline-block"><?php echo clean($ad['button_text']); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php
unset($promo_ads, $promo_id, $promo_section_classes);
?>
