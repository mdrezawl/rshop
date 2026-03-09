<div class="modal fade" id="welcomePopup" tabindex="-1" aria-labelledby="welcomePopupLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered custom-popup-dialog">
        <div class="modal-content border-0 shadow-lg position-relative overflow-hidden" style="border-radius: 15px;">
            <!-- Close Button -->
            <button type="button"
                class="btn-close position-absolute top-0 end-0 m-2 bg-white p-2 rounded-circle shadow-sm opacity-100 popup-close-btn"
                aria-label="Close" onclick="closePopup()" style="z-index: 1056; font-size: 12px;"></button>
            <div class="modal-body p-0">
                @if(!empty($popup['image']))
                    @php
                        $imageUrl = (str_contains($popup['image'], 'http')) ? $popup['image'] : asset('uploads/' . $popup['image']);
                        $mobileImageUrl = !empty($popup['mobile_image']) ? ((str_contains($popup['mobile_image'], 'http')) ? $popup['mobile_image'] : asset('uploads/' . $popup['mobile_image'])) : null;
                    @endphp
                    @php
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
                    @endphp
                    @if(!empty($popup['link']) || !empty($popup['mobile_link']))
                        <a href="{{ $link }}" target="_blank" onclick="closePopup()" class="popup-link">
                            <img src="{{ $imageUrl }}" alt="Popup Image" class="w-100 popup-image"
                                style="height: auto; max-width: 100%; object-fit: cover; cursor: pointer;">
                        </a>
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                if (window.innerWidth <= 576 && '{{ $mobileLink }}' !== '#' && '{{ $mobileLink }}' !== '') {
                                    const linkEl = document.querySelector('.popup-link');
                                    if (linkEl) linkEl.href = '{{ $mobileLink }}';
                                }
                            });
                        </script>
                    @else
                        <img src="{{ $imageUrl }}" alt="Popup Image" class="w-100 popup-image"
                            style="height: auto; max-width: 100%; object-fit: cover;">
                    @endif

                    @if($mobileImageUrl)
                        <style>
                            @media (max-width: 576px) {
                                .popup-image {
                                    content: url('{{ $mobileImageUrl }}');
                                }
                            }
                        </style>
                    @endif
                @endif
                <div class="popup-content-inner p-4 text-center">
                    <h4 class="mb-2 popup-title">{{ $popup['title'] }}</h4>
                    @if(!empty($popup['description']))
                        <p class="mb-0 popup-desc">{{ $popup['description'] }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-popup-dialog {
        max-width: 450px;
        margin: 1.75rem auto;
    }

    @media (max-width: 576px) {
        .custom-popup-dialog {
            max-width: 310px !important;
            margin: 1rem auto !important;
        }

        .popup-content-inner {
            padding: 1.5rem !important;
        }

        .popup-title {
            font-size: 1.1rem !important;
            font-weight: 700;
        }

        .popup-desc {
            font-size: 0.85rem !important;
            line-height: 1.4;
        }

        .popup-close-btn {
            m-2 !important;
            padding: 6px !important;
        }
    }
</style>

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
            const popupId = {{ $popup['id'] }};

            @auth
                fetch('{{ route('popup.view') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ popup_id: popupId })
                });
            @else
                        // Set specific cookie for this popup for 24 hours
                        const d = new Date();
                d.setTime(d.getTime() + (24 * 60 * 60 * 1000));
                let expires = "expires=" + d.toUTCString();
                document.cookie = "popup_viewed_" + popupId + "=1;" + expires + ";path=/";
            @endauth
        }
    }
</script>