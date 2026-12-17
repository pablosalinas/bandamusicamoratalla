@if(!empty($celebrationPayload['items']))
    <style>
        #celebrations-container {
            position: relative;
            z-index: 40;
            padding-top: 5.5rem;
        }
        #celebrations-container #general-banner-container,
        #celebrations-container [id$="-banner-container"] {
            top: 5.5rem !important;
            z-index: 40 !important;
        }
        @media (min-width: 640px) {
            #celebrations-container {
                padding-top: 6.5rem;
            }
            #celebrations-container #general-banner-container,
            #celebrations-container [id$="-banner-container"] {
                top: 6.5rem !important;
            }
        }
    </style>
    <div id="celebrations-container">
        @foreach($celebrationPayload['items'] as $index => $celeb)
            <div class="celebration-item" id="celebration-item-{{ $index }}" style="display: {{ $index === 0 ? 'block' : 'none' }};">
                @if(!empty($celeb->css_content))
                    <style>{!! $celeb->css_content !!}</style>
                @endif
                {!! $celeb->html_content !!}
            </div>
        @endforeach
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const items = document.querySelectorAll('.celebration-item');
            const itemDurations = @json($celebrationPayload['itemDurations']);
            const itemEffectDurations = @json($celebrationPayload['itemEffectDurations']);
            const hasCustomDisplayFirst = @json($celebrationPayload['hasCustomDisplayFirst']);
            const defaultCycleTimeMs = {{ (int) ($celebrationPayload['cycleTimeMs'] ?? 5000) }};
            const cycleLimit = {{ (int) ($celebrationPayload['cycleLimit'] ?? 0) }};

            let celebIndex = 0;
            let effectsEndTimer = null;
            const celebFuncs = [];

            @foreach($celebrationPayload['items'] as $index => $celeb)
                celebFuncs[{{ $index }}] = function(effectDurationMs) {
                    document.dispatchEvent(new Event('celebrationChange'));
                    @if(!empty($celeb->js_content))
                        try {
                            (function(effectDurationMs) {
                                {!! $celeb->js_content !!}
                            })(effectDurationMs);
                        } catch (e) {
                            console.error('Error running celebration JS', e);
                        }
                    @endif
                };
            @endforeach

            function activateCelebration(idx) {
                if (effectsEndTimer) {
                    clearTimeout(effectsEndTimer);
                    effectsEndTimer = null;
                }
                items.forEach((item, i) => {
                    item.style.display = (i === idx) ? 'block' : 'none';
                });
                const effMs = itemEffectDurations[idx] || 5000;
                if (typeof celebFuncs[idx] === 'function') {
                    celebFuncs[idx](effMs);
                }
                effectsEndTimer = setTimeout(() => {
                    document.dispatchEvent(new Event('celebrationEffectsEnd'));
                }, effMs);
            }

            let cyclesCompleted = parseInt(sessionStorage.getItem('celebCyclesCompleted') || '0', 10);
            if (cycleLimit > 0 && cyclesCompleted >= cycleLimit) {
                items.forEach(item => item.style.display = 'none');
            } else {
                if (items.length > 0) {
                    activateCelebration(0);
                }
                if (items.length > 1) {
                    function scheduleNextCelebration() {
                        const waitMs = itemDurations[celebIndex] || defaultCycleTimeMs;
                        setTimeout(() => {
                            celebIndex = (celebIndex + 1) % items.length;
                            if (celebIndex === 0) {
                                cyclesCompleted++;
                                sessionStorage.setItem('celebCyclesCompleted', cyclesCompleted);
                                if (cycleLimit > 0 && cyclesCompleted >= cycleLimit) {
                                    if (effectsEndTimer) {
                                        clearTimeout(effectsEndTimer);
                                    }
                                    document.dispatchEvent(new Event('celebrationChange'));
                                    items.forEach(item => item.style.display = 'none');
                                    return;
                                }
                            }
                            activateCelebration(celebIndex);
                            scheduleNextCelebration();
                        }, waitMs);
                    }
                    scheduleNextCelebration();
                } else if (items.length === 1 && (cycleLimit > 0 || hasCustomDisplayFirst)) {
                    const singleDuration = (itemDurations[0] || defaultCycleTimeMs) * (cycleLimit > 0 ? cycleLimit : 1);
                    setTimeout(() => {
                        if (cycleLimit > 0) {
                            cyclesCompleted++;
                            sessionStorage.setItem('celebCyclesCompleted', cyclesCompleted);
                        }
                        if (effectsEndTimer) {
                            clearTimeout(effectsEndTimer);
                        }
                        document.dispatchEvent(new Event('celebrationChange'));
                        items[0].style.display = 'none';
                    }, singleDuration);
                }
            }
        });
    </script>
@endif
