<div class="modal fade" id="welcomePopup" tabindex="-1" aria-labelledby="welcomePopupLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 450px;">
        <div class="modal-content border-0 shadow-lg position-relative">
            <!-- Close Button -->
            <button type="button"
                class="btn-close position-absolute top-0 end-0 m-3 bg-white p-2 rounded-circle shadow-sm opacity-100"
                aria-label="Close" onclick="closePopup()" style="z-index: 1056;"></button>
            <div class="modal-body p-0">
                <?php if(!empty($popup['image'])): ?>
                    <?php
                        $imageUrl = (str_contains($popup['image'], 'http')) ? $popup['image'] : asset('uploads/' . $popup['image']);
                        $mobileImageUrl = !empty($popup['mobile_image']) ? ((str_contains($popup['mobile_image'], 'http')) ? $popup['mobile_image'] : asset('uploads/' . $popup['mobile_image'])) : null;
                    ?>
                    <?php
                        $rawLink = $popup['link'] ?? '#';
                        if ($rawLink !== '#' && !preg_match("~^(?:f|ht)tps?://~i", $rawLink)) {
                            $link = 'https://' . $rawLink;
                        } else {
                            $link = $rawLink;
                        }
                        
                        $rawMobileLink = $popup['mobile_link'] ?? $link;
                        if ($rawMobileLink !== '#' && $rawMobileLink !== '' && !preg_match("~^(?:f|ht)tps?://~i", $rawMobileLink)) {
                            $mobileLink = 'https://' . $rawMobileLink;
                        } else {
                            $mobileLink = $rawMobileLink;
                        }
                    ?>
                    <?php if(!empty($popup['link']) || !empty($popup['mobile_link'])): ?>
                        <a href="<?php echo e($link); ?>" target="_blank" onclick="closePopup()" class="popup-link">
                            <img src="<?php echo e($imageUrl); ?>" alt="Popup Image" class="w-100 rounded-top popup-image"
                                style="height: auto; max-width: 100%; object-fit: cover; cursor: pointer;">
                        </a>
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                if (window.innerWidth <= 576 && '<?php echo e($mobileLink); ?>' !== '#' && '<?php echo e($mobileLink); ?>' !== '') {
                                    const linkEl = document.querySelector('.popup-link');
                                    if(linkEl) linkEl.href = '<?php echo e($mobileLink); ?>';
                                }
                            });
                        </script>
                    <?php else: ?>
                        <img src="<?php echo e($imageUrl); ?>" alt="Popup Image" class="w-100 rounded-top popup-image"
                            style="height: auto; max-width: 100%; object-fit: cover;">
                    <?php endif; ?>

                    <?php if($mobileImageUrl): ?>
                        <style>
                            @media (max-width: 576px) {
                                .popup-image {
                                    content: url('<?php echo e($mobileImageUrl); ?>');
                                }
                            }
                        </style>
                    <?php endif; ?>
                <?php endif; ?>
                <div class="p-4 text-center">
                    <h4 class="mb-3"><?php echo e($popup['title']); ?></h4>
                    <?php if(!empty($popup['description'])): ?>
                        <p class="mb-0"><?php echo e($popup['description']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const popupEl = document.getElementById('welcomePopup');
        if (popupEl) {
            const popup = new bootstrap.Modal(popupEl);
            popup.show();
        }
    });

    function closePopup() {
        const popupEl = document.getElementById('welcomePopup');
        const popup = bootstrap.Modal.getInstance(popupEl);
        if (popup) {
            popup.hide();

            // Record view
            const popupId = <?php echo e($popup['id']); ?>;

            <?php if(auth()->guard()->check()): ?>
                fetch('<?php echo e(route('popup.view')); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({ popup_id: popupId })
                });
            <?php else: ?>
                    // Set specific cookie for this popup for 24 hours
                    const d = new Date();
                d.setTime(d.getTime() + (24 * 60 * 60 * 1000));
                let expires = "expires=" + d.toUTCString();
                document.cookie = "popup_viewed_" + popupId + "=1;" + expires + ";path=/";
            <?php endif; ?>
        }
    }
</script><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/components/popup.blade.php ENDPATH**/ ?>