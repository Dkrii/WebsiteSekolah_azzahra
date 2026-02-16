@php
    $prestasiItems = $prestasiItems ?? [];
    $prestasiSlides = $prestasiSlides ?? $prestasiItems;
    $keyPrefix = $keyPrefix ?? 'prestasi';
    $size = $size ?? 'default';
    $photoOnly = $photoOnly ?? false;
    $hideArrows = $hideArrows ?? false;
    $clickNavigate = $clickNavigate ?? false;

    $isCompact = $size === 'compact';
    $trackHeightClass = $isCompact ? 'h-[92px] sm:h-[100px]' : 'h-[320px] sm:h-[360px] lg:h-[420px]';
    $titleClass = $isCompact ? 'text-[13px] sm:text-sm' : 'text-lg sm:text-xl';
    $metaClass = $isCompact ? 'text-[11px]' : 'text-sm';
    $metaClampClass = $isCompact ? 'line-clamp-1' : 'line-clamp-2';
    $floatingInsetClass = $isCompact ? 'bottom-2.5 left-2.5 right-2.5 sm:bottom-3 sm:left-3 sm:right-3' : 'bottom-4 left-4 right-4 sm:bottom-6 sm:left-6 sm:right-6';
    $floatingPaddingClass = $isCompact ? 'p-2.5 sm:p-3' : 'p-4';
    $floatingLabelClass = $isCompact ? 'text-[10px]' : 'text-[11px]';
    $iconWrapClass = $isCompact ? 'size-7' : 'size-9';
    $iconClass = $isCompact ? 'text-[16px]' : 'text-[20px]';
    $arrowButtonClass = $isCompact ? 'size-7' : 'size-10';
    $arrowIconClass = $isCompact ? 'text-[16px]' : 'text-[20px]';
    $dotMarginClass = $isCompact ? 'mt-2.5' : 'mt-5';
@endphp

<div x-data="{
        slides: @js($prestasiSlides),
        originalSlides: @js($prestasiItems),
        currentIndex: {{ count($prestasiItems) > 1 ? 1 : 0 }},
        autoplayTimer: null,
        clickNavigate: @js($clickNavigate),
        isAnimating: false,
        disableTransition: false,
        isHovering: false,
        touchStartX: 0,
        touchCurrentX: 0,
        init() {
            this.$nextTick(() => {
                this.startAutoplay();
            });
        },
        get realCount() {
            return this.originalSlides.length;
        },
        get activeDot() {
            if (this.realCount <= 1) return 0;
            return (this.currentIndex - 1 + this.realCount) % this.realCount;
        },
        get trackStyle() {
            return `transform: translate3d(-${this.currentIndex * 100}%, 0, 0);`;
        },
        startAutoplay() {
            this.stopAutoplay();
            if (this.realCount <= 1 || this.isHovering) return;

            this.autoplayTimer = setInterval(() => {
                this.next(false);
            }, 4500);
        },
        stopAutoplay() {
            if (this.autoplayTimer) {
                clearInterval(this.autoplayTimer);
                this.autoplayTimer = null;
            }
        },
        resetAutoplay() {
            if (this.isHovering) {
                this.stopAutoplay();
                return;
            }

            this.startAutoplay();
        },
        next(shouldResetTimer = true) {
            if (this.isAnimating || this.realCount <= 1) return;
            this.isAnimating = true;
            this.currentIndex += 1;

            if (shouldResetTimer) {
                this.resetAutoplay();
            }
        },
        prev(shouldResetTimer = true) {
            if (this.isAnimating || this.realCount <= 1) return;
            this.isAnimating = true;
            this.currentIndex -= 1;

            if (shouldResetTimer) {
                this.resetAutoplay();
            }
        },
        goTo(realIndex) {
            if (realIndex === this.activeDot) {
                this.resetAutoplay();
                return;
            }

            if (this.isAnimating || this.realCount <= 1) return;
            this.isAnimating = true;
            this.currentIndex = realIndex + 1;
            this.resetAutoplay();
        },
        onTransitionEnd() {
            if (this.realCount <= 1) {
                this.isAnimating = false;
                return;
            }

            if (this.currentIndex === this.slides.length - 1) {
                this.disableTransition = true;
                this.currentIndex = 1;
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        this.disableTransition = false;
                    });
                });
            } else if (this.currentIndex === 0) {
                this.disableTransition = true;
                this.currentIndex = this.slides.length - 2;
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        this.disableTransition = false;
                    });
                });
            }

            this.isAnimating = false;
        },
        onTouchStart(event) {
            if (!event.touches || event.touches.length !== 1) return;
            this.touchStartX = event.touches[0].clientX;
            this.touchCurrentX = this.touchStartX;
        },
        onTouchMove(event) {
            if (!event.touches || event.touches.length !== 1) return;
            this.touchCurrentX = event.touches[0].clientX;
        },
        onTouchEnd() {
            const deltaX = this.touchStartX - this.touchCurrentX;
            if (Math.abs(deltaX) < 50) return;

            if (deltaX > 0) {
                this.next(true);
            } else {
                this.prev(true);
            }
        },
        onSlideAreaClick(event) {
            if (!this.clickNavigate || this.realCount <= 1) return;
            const bounds = event.currentTarget.getBoundingClientRect();
            const clickX = event.clientX - bounds.left;
            const isRightSide = clickX > bounds.width / 2;

            if (isRightSide) {
                this.next(true);
            } else {
                this.prev(true);
            }
        }
    }"
    @mouseenter="isHovering = true; stopAutoplay()"
    @mouseleave="isHovering = false; startAutoplay()">
    @if ($isCompact)
        <div class="relative">
            <div class="overflow-hidden {{ $trackHeightClass }} rounded-full border border-white/30 bg-white/90 px-4 sm:px-5 shadow-sm backdrop-blur-sm dark:border-[#3c6671]/50 dark:bg-[#0f172a]/90 {{ $clickNavigate ? 'cursor-pointer' : '' }}"
                @touchstart.passive="onTouchStart($event)"
                @touchmove.passive="onTouchMove($event)"
                @touchend="onTouchEnd()"
                @click="onSlideAreaClick($event)">
                <div class="flex h-full will-change-transform"
                    :class="disableTransition ? 'transition-none' : 'transition-transform duration-700 ease-in-out'"
                    :style="trackStyle"
                    @transitionend="onTransitionEnd()">
                    <template x-for="(item, slideIndex) in slides" :key="'{{ $keyPrefix }}-slide-' + slideIndex">
                        <article class="w-full h-full shrink-0 flex items-center">
                            <div class="min-w-0 flex-1 pr-12 sm:pr-14">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-secondary text-[20px]">emoji_events</span>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-gray-500 dark:text-gray-400" x-text="item.label"></p>
                                </div>
                                <p class="mt-1 text-sm sm:text-[1.03rem] font-bold leading-tight text-[#24324a] dark:text-white line-clamp-1" x-text="item.title"></p>
                                <p class="mt-0.5 text-[11px] text-[#6e7891] dark:text-[#abc6cc] line-clamp-1">
                                    <span class="font-semibold" x-text="item.year"></span>
                                    <span x-text="` - ${item.meta}`"></span>
                                </p>
                            </div>
                        </article>
                    </template>
                </div>
            </div>

            @if (count($prestasiItems) > 1 && ! $hideArrows)
                <div class="absolute right-2.5 top-1/2 -translate-y-1/2 z-10 flex items-center gap-1">
                    <button type="button" @click="prev(true)"
                        data-nav-control
                        class="flex {{ $arrowButtonClass }} items-center justify-center rounded-full bg-white/95 text-[#24324a] transition hover:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30 dark:bg-[#23434c] dark:text-white"
                        aria-label="Slide prestasi sebelumnya">
                        <span class="material-symbols-outlined {{ $arrowIconClass }}">chevron_left</span>
                    </button>
                    <button type="button" @click="next(true)"
                        data-nav-control
                        class="flex {{ $arrowButtonClass }} items-center justify-center rounded-full bg-white/95 text-[#24324a] transition hover:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30 dark:bg-[#23434c] dark:text-white"
                        aria-label="Slide prestasi selanjutnya">
                        <span class="material-symbols-outlined {{ $arrowIconClass }}">chevron_right</span>
                    </button>
                </div>
            @endif
        </div>
    @else
        <div class="relative">
            <div class="overflow-hidden rounded-[28px] {{ $trackHeightClass }} {{ $clickNavigate ? 'cursor-pointer' : '' }}"
                @touchstart.passive="onTouchStart($event)"
                @touchmove.passive="onTouchMove($event)"
                @touchend="onTouchEnd()"
                @click="onSlideAreaClick($event)">
                <div class="flex h-full will-change-transform"
                    :class="disableTransition ? 'transition-none' : 'transition-transform duration-700 ease-in-out'"
                    :style="trackStyle"
                    @transitionend="onTransitionEnd()">
                    <template x-for="(item, slideIndex) in slides" :key="'{{ $keyPrefix }}-slide-' + slideIndex">
                        <article class="relative h-full w-full shrink-0 overflow-hidden rounded-[28px] shadow-[0_18px_45px_-24px_rgba(41,68,76,0.55)]">
                            <img :src="item.image" :alt="item.title" class="h-full w-full object-cover">
                            @if (! $photoOnly)
                                <div class="absolute inset-0 bg-gradient-to-t from-[#24324a]/70 via-[#24324a]/20 to-transparent"></div>

                                <div class="absolute {{ $floatingInsetClass }} rounded-[999px] border border-white/70 bg-white/95 {{ $floatingPaddingClass }} shadow-[0_14px_30px_-18px_rgba(41,68,76,0.45)] backdrop-blur-sm">
                                    <div class="flex items-start gap-3">
                                        <div class="flex {{ $iconWrapClass }} shrink-0 items-center justify-center rounded-full bg-primary/12 text-primary">
                                            <span class="material-symbols-outlined {{ $iconClass }}">emoji_events</span>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="{{ $floatingLabelClass }} font-bold uppercase tracking-[0.14em] text-[#7f9ea6]" x-text="item.label"></p>
                                            <h3 class="mt-1 text-[#24324a] {{ $titleClass }} font-black leading-tight line-clamp-2" x-text="item.title"></h3>
                                            <p class="mt-1 {{ $metaClass }} text-[#6e7891] {{ $metaClampClass }}">
                                                <span class="font-semibold" x-text="item.year"></span>
                                                <span x-text="` - ${item.meta}`"></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </article>
                    </template>
                </div>
            </div>

            @if (count($prestasiItems) > 1 && ! $hideArrows)
                <button type="button" @click="prev(true)"
                    data-nav-control
                    class="absolute left-3 top-1/2 -translate-y-1/2 z-10 flex {{ $arrowButtonClass }} items-center justify-center rounded-full bg-white/85 text-[#24324a] shadow-md transition hover:bg-white focus:outline-none focus:ring-2 focus:ring-primary/40"
                    aria-label="Slide prestasi sebelumnya">
                    <span class="material-symbols-outlined {{ $arrowIconClass }}">chevron_left</span>
                </button>
                <button type="button" @click="next(true)"
                    data-nav-control
                    class="absolute right-3 top-1/2 -translate-y-1/2 z-10 flex {{ $arrowButtonClass }} items-center justify-center rounded-full bg-white/85 text-[#24324a] shadow-md transition hover:bg-white focus:outline-none focus:ring-2 focus:ring-primary/40"
                    aria-label="Slide prestasi selanjutnya">
                    <span class="material-symbols-outlined {{ $arrowIconClass }}">chevron_right</span>
                </button>
            @endif
        </div>
    @endif

    @if (count($prestasiItems) > 1)
        <div class="{{ $dotMarginClass }} flex items-center justify-center gap-2">
            <template x-for="(item, dotIndex) in originalSlides" :key="'{{ $keyPrefix }}-dot-' + dotIndex">
                <button type="button" @click="goTo(dotIndex)"
                    :class="activeDot === dotIndex ? 'w-6 bg-primary' : 'w-2.5 bg-[#bfdde1] dark:bg-[#426f7a]'"
                    class="h-2.5 rounded-full transition-all duration-500 ease-in-out"
                    :aria-label="`Lihat slide prestasi ${dotIndex + 1}`"></button>
            </template>
        </div>
    @endif
</div>
