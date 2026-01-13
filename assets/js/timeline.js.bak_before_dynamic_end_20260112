document.addEventListener('DOMContentLoaded', function () {
    var timelines = document.querySelectorAll('.bts-timeline');
    if (!timelines.length) {
        return;
    }

    if (window.gsap && typeof gsap.registerPlugin === 'function') {
        var gsapPlugins = [];
        if (typeof ScrollTrigger !== 'undefined') {
            gsapPlugins.push(ScrollTrigger);
        }
        if (typeof ScrollToPlugin !== 'undefined') {
            gsapPlugins.push(ScrollToPlugin);
        }
        if (gsapPlugins.length) {
            gsap.registerPlugin.apply(gsap, gsapPlugins);
        }
    }

    timelines.forEach(function (timeline) {
        var payload = timeline.getAttribute('data-items');
        var defaultImage = timeline.getAttribute('data-default-image') || '';
        var yearMode = timeline.getAttribute('data-year-mode') || 'horizontal';

        if (!payload) {
            return;
        }

        var items;
        try {
            items = JSON.parse(payload);
        } catch (err) {
            return;
        }

        if (!items || !items.length) {
            return;
        }

        if ('memory' === yearMode) {
            initMemoryLane(timeline, items, defaultImage);
            return;
        }

        initClassicTimeline(timeline, items, defaultImage, yearMode);
    });

    function initClassicTimeline(timeline, items, defaultImage, mode) {
        var yearEl = timeline.querySelector('.bts-year-value');
        var wheelTrack = timeline.querySelector('.bts-year-wheel-track');
        var wheelContainer = timeline.querySelector('.bts-year-wheel');
        var imgEl = timeline.querySelector('.bts-image');
        var descEl = timeline.querySelector('.bts-description');
        var upBtn = timeline.querySelector('.bts-btn-up');
        var downBtn = timeline.querySelector('.bts-btn-down');
        var currentIndex = 0;
        var autoTimer = null;
        var scrambleTimer = null;
        var wheelItems = [];

        function scrambleYear(target) {
            if (!yearEl) {
                return;
            }

            var value = String(target || '');
            var frame = 0;
            var total = Math.max(14, value.length * 4);

            if (scrambleTimer) {
                clearInterval(scrambleTimer);
            }

            scrambleTimer = setInterval(function () {
                frame += 1;
                var scrambled = '';
                for (var i = 0; i < value.length; i += 1) {
                    if (frame >= total - 3) {
                        scrambled += value.charAt(i);
                    } else {
                        scrambled += Math.floor(Math.random() * 10);
                    }
                }
                yearEl.textContent = scrambled;
                if (frame >= total) {
                    clearInterval(scrambleTimer);
                    yearEl.textContent = value;
                }
            }, 28);
        }

        function render(index) {
            var item = items[index];
            if (!item) {
                return;
            }

            scrambleYear(item.year || '');

            if (imgEl) {
                var imageUrl = item.image || defaultImage || '';
                imgEl.src = imageUrl;
                imgEl.alt = item.headline || item.year || 'Timeline image';
            }

            if (descEl) {
                descEl.innerHTML = item.description || '';
            }

            if ('wheel' === mode || 'line' === mode) {
                updateWheel();
            }

            timeline.classList.remove('bts-animate');
            void timeline.offsetWidth;
            timeline.classList.add('bts-animate');
        }

        function update(delta, skipAuto) {
            currentIndex = (currentIndex + delta + items.length) % items.length;
            render(currentIndex);
            if (!skipAuto) {
                resetAuto();
            }
        }

        function resetAuto() {
            if (autoTimer) {
                clearInterval(autoTimer);
            }
            autoTimer = setInterval(function () {
                update(1, true);
            }, 8000);
        }

        function updateWheel() {
            if (!wheelTrack || !wheelContainer) {
                return;
            }

            if (!wheelItems.length) {
                wheelItems = wheelTrack.querySelectorAll('.bts-year-wheel-item');
            }

            if (!wheelItems.length) {
                return;
            }

            var itemHeight = wheelItems[0].offsetHeight || 46;
            var containerHeight = wheelContainer.offsetHeight || 200;
            var destination = -currentIndex * itemHeight + (containerHeight / 2 - itemHeight / 2);

            if (window.gsap && typeof window.gsap.to === 'function') {
                window.gsap.to(wheelTrack, {
                    y: destination,
                    duration: 0.6,
                    ease: 'power3.out',
                });
            } else {
                wheelTrack.style.transform = 'translateY(' + destination + 'px)';
            }

            wheelItems.forEach(function (el, idx) {
                el.classList.toggle('is-active', idx === currentIndex);
            });
        }

        if (upBtn) {
            upBtn.addEventListener('click', function () {
                update(-1);
            });
        }

        if (downBtn) {
            downBtn.addEventListener('click', function () {
                update(1);
            });
        }

        if ('line' === mode) {
            timeline.addEventListener('wheel', function (event) {
                event.preventDefault();
                update(event.deltaY > 0 ? 1 : -1);
            });
        }

        render(currentIndex);
        resetAuto();
    }

    function initMemoryLane(timeline, items, defaultImage) {
        if (!window.gsap) {
            return;
        }

        var memoriesSection = timeline.querySelector('.memories');
        if (!memoriesSection) {
            return;
        }

        var years = gsap.utils.toArray('.list-years li a', timeline);
        var yearItems = gsap.utils.toArray('.list-years li', timeline);
        var cards = gsap.utils.toArray('.memory-card', timeline);
        if (!years.length || !cards.length) {
            return;
        }

        var yearsList = timeline.querySelector('.list-years');
        var yearsContainer = yearsList ? yearsList.parentElement : null;

        var enableSummaryScroll = false;
        if (timeline.dataset && timeline.dataset.summaryScroll === 'true') {
            enableSummaryScroll = true;
        } else if (timeline.classList.contains('bts-summary-scroll-trigger')) {
            enableSummaryScroll = true;
        } else if (timeline.closest && timeline.closest('.bts-summary-scroll-trigger')) {
            enableSummaryScroll = true;
        }

        var isClicking = false;

        var getActiveCardIndex = function (progress) {
            if (!years.length || progress === undefined || Number.isNaN(progress)) {
                return 0;
            }
            var maxIndex = years.length - 1;
            var index = Math.round(progress * maxIndex);
            return Math.min(maxIndex, Math.max(0, index));
        };

        var setMemoriesBackground = function (card) {
            if (!memoriesSection || !card) {
                return;
            }
            var source = card.querySelector('.img-get, .img-set');
            var imageValue = source ? (source.value || source.dataset.bg || '').trim() : '';
            if (imageValue) {
                memoriesSection.style.backgroundImage = "url('" + imageValue + "')";
            } else {
                memoriesSection.style.backgroundImage = '';
            }
        };

        var centerActiveYear = function (index) {
            if (!yearsList || !yearsContainer) {
                return;
            }
            if (window.matchMedia && window.matchMedia('(max-width: 991px)').matches) {
                gsap.set(yearsList, { y: 0 });
                return;
            }
            var activeItem = yearItems[index] || (years[index] ? years[index].closest('li') : null);
            if (!activeItem) {
                return;
            }
            var containerHeight = yearsContainer.clientHeight;
            if (!containerHeight) {
                return;
            }
            var activeCenter = activeItem.offsetTop + activeItem.offsetHeight / 2;
            var targetY = containerHeight / 2 - activeCenter;
            var firstItem = yearItems[0] || (years[0] ? years[0].closest('li') : null);
            var lastItem = yearItems[yearItems.length - 1] || (years[years.length - 1] ? years[years.length - 1].closest('li') : null);
            if (firstItem && lastItem) {
                var maxY = containerHeight / 2 - (firstItem.offsetTop + firstItem.offsetHeight / 2);
                var minY = containerHeight / 2 - (lastItem.offsetTop + lastItem.offsetHeight / 2);
                if (targetY > maxY) {
                    targetY = maxY;
                }
                if (targetY < minY) {
                    targetY = minY;
                }
            }
            gsap.to(yearsList, {
                y: targetY,
                duration: 0.35,
                ease: 'power2.out',
                overwrite: true,
            });
        };

        var getStepBounds = function (index) {
            var start = tl.labels['step' + index];
            var next = tl.labels['step' + (index + 1)];
            if (typeof start !== 'number') {
                start = 0;
            }
            if (typeof next !== 'number') {
                next = tl.duration();
            }
            if (next < start) {
                next = tl.duration();
            }
            return { start: start, end: next };
        };

        var updateSummaryScroll = function (index) {
            if (!enableSummaryScroll) {
                return;
            }
            var card = cards[index];
            if (!card) {
                return;
            }
            var summary = card.querySelector('.memory-card__summary');
            if (!summary) {
                return;
            }
            var maxScroll = summary.scrollHeight - summary.clientHeight;
            if (maxScroll <= 0) {
                summary.scrollTop = 0;
                return;
            }
            var bounds = getStepBounds(index);
            var range = Math.max(0.0001, bounds.end - bounds.start);
            var stepProgress = (tl.time() - bounds.start) / range;
            if (stepProgress < 0) {
                stepProgress = 0;
            } else if (stepProgress > 1) {
                stepProgress = 1;
            }
            summary.scrollTop = stepProgress * maxScroll;
        };

        var tl = gsap.timeline({
            scrollTrigger: {
                trigger: memoriesSection,
                pin: true,
                pinSpacing: true,
                start: 'top top',
                end: '+=500',
                scrub: 1,
                snap: {
                    snapTo: function (progress) {
                        if (isClicking) {
                            return progress;
                        }
                        var duration = Math.max(0.0001, tl.duration());
                        var points = Object.values(tl.labels)
                            .map(function (value) {
                                return Math.max(0, Math.min(1, value / duration));
                            })
                            .filter(function (value) {
                                return Number.isFinite(value);
                            })
                            .sort(function (a, b) {
                                return a - b;
                            });
                        if (!points.length) {
                            return progress;
                        }
                        var closest = points[0];
                        var minDiff = Math.abs(progress - closest);
                        points.forEach(function (value) {
                            var diff = Math.abs(progress - value);
                            if (diff < minDiff) {
                                minDiff = diff;
                                closest = value;
                            }
                        });
                        return closest;
                    },
                    duration: { min: 0.5, max: 1.2 },
                    delay: 0.9,
                    ease: 'power1.inOut',
                },
                onUpdate: function (self) {
                    var index = getActiveCardIndex(self.progress);
                    setMemoriesBackground(cards[index]);
                    updateSummaryScroll(index);
                    centerActiveYear(index);
                },
                onSnapComplete: function (self) {
                    var index = getActiveCardIndex(self.progress);
                    setMemoriesBackground(cards[index]);
                    updateSummaryScroll(index);
                    centerActiveYear(index);
                },
            },
        });

        gsap.set(cards, { opacity: 0, yPercent: -300 });

        var scrollTriggerInstance = tl.scrollTrigger;

        years.forEach(function (button, index) {
            var label = 'step' + index;
            var card = cards[index];

            tl.addLabel(label);

            tl.to(button, { fontSize: 39, duration: 0.8, fontWeight: 700 }, label);
            if (card) {
                tl.to(card, { opacity: 1, yPercent: 0, duration: 0.8 }, label);
            }

            if (index > 0) {
                var prevYear = years[index - 1];
                if (prevYear) {
                    tl.to(prevYear, { fontSize: 24, duration: 0.4, fontWeight: 100 }, label);
                }
                var prevCard = cards[index - 1];
                if (prevCard) {
                    tl.to(prevCard, { opacity: 0, yPercent: -75, duration: 0.8 }, label);
                }
            }
        });

        setMemoriesBackground(cards[0]);
        centerActiveYear(0);

        if (scrollTriggerInstance) {
            years.forEach(function (button, index) {
                button.addEventListener('click', function (event) {
                    event.preventDefault();
                    isClicking = true;
                    var labelName = 'step' + index;
                    var labelTime = tl.labels[labelName];
                    if (labelTime === undefined || tl.duration() === 0) {
                        isClicking = false;
                        return;
                    }
                    var normalizedProgress = Math.max(0, Math.min(1, labelTime / tl.duration()));
                    var scrollDelta = scrollTriggerInstance.end - scrollTriggerInstance.start;
                    var targetScroll = scrollTriggerInstance.start + normalizedProgress * scrollDelta;
                    gsap.to(window, {
                        scrollTo: { y: targetScroll },
                        duration: 1,
                        onComplete: function () {
                            isClicking = false;
                        },
                    });
                });
            });
        }
    }
});
